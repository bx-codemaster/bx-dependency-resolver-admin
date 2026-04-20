<?php
/** --------------------------------------------------------------
 * $Id: admin/bx_dependency_resolver_admin.php 16358 2026-01-25 12:00:00Z benax $
 * BX Dependency Resolver - Intelligente Verwaltung isolierter Composer-Bibliotheken
 * 
 * modified eCommerce Shopsoftware
 * http://www.modified-shop.org
 * 
 * Copyright (c) 2009 - 2013 [www.modified-shop.org]
 * --------------------------------------------------------------
 * based on:
 * (c) 2000-2001 The Exchange Project  (earlier name of osCommerce)
 * (c) 2002-2003 osCommercecoding standards www.oscommerce.com
 * (c) 2003	nextcommerce www.nextcommerce.org
 * (c) 2003 XT-Commerce
 * 
 * Released under the GNU General Public License

 * --------------------------------------------------------------
 */

require ('includes/application_top.php');

require_once(DIR_FS_CATALOG . 'includes/classes/bx_dependency_resolver.php');

// Verfügbarkeits-Check: modified_semver Projekt laden
// Wird in der Admin-UI selbst nicht benötigt, aber ermöglicht:
// 1. Prüfung ob das Projekt verfügbar und ladefähig ist
// 2. Status-Anzeige im Dashboard (Semver-Library verfügbar: Ja/Nein)
// 3. Verwendung in bx_dependency_resolver::satisfiesConstraint() bei validateProjects()
$semver_available = false;
try {
    bx_dependency_resolver::require('modified_semver');
    $semver_available = true;
} catch (Exception $e) {
    error_log(TEXT_ERROR_LOG_SEMVER_NOT_AVAILABLE . $e->getMessage());
}

// Action-Handler
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Graph-Export-Handler (muss VOR HTML-Output sein)
if ($action === 'export_graph') {
    $format           = isset($_GET['format']) ? $_GET['format'] : 'dot';
    $type             = isset($_GET['type']) ? $_GET['type'] : 'project';
    $include_versions = isset($_GET['versions']) && $_GET['versions'] === '1';
    
    // Content-Type und Dateiname basierend auf Format
    $filename = 'dependencies_' . $type . '_' . date('Y-m-d_His');
    
    try {
        if ($format === 'dot') {
            header('Content-Type: text/vnd.graphviz; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '.dot"');
            echo bx_dependency_resolver::exportDependencyGraphDOT($type, $include_versions);
            
        } elseif ($format === 'mermaid') {
            header('Content-Type: text/plain; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '.mmd"');
            echo bx_dependency_resolver::exportDependencyGraphMermaid($type);
            
        } elseif ($format === 'json') {
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '.json"');
            echo bx_dependency_resolver::exportDependencyGraphJSON(true);
            
        } else {
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(['error' => 'Invalid format. Use: dot, mermaid, or json']);
        }
        
    } catch (Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Export failed: ' . $e->getMessage()]);
    }
    
    exit;
}

// Initialisiere Daten-Arrays
$validation_results = null;
$available_projects = [];

// Statistiken für Dashboard
$stats = [
    'total_projects' => 0,
    'unique_packages' => 0,
    'packages_multiple_versions' => 0,
    'avg_packages_per_project' => 0,
    'cache_exists' => false,
    'cache_age' => 0,
    'cache_size' => 0
];

// Lade Validierungs-Ergebnisse aus Session (falls vorhanden)
// Session wird nach Validierungs-Action gefüllt und hier konsumiert (Single-Use Pattern)
if (isset($_SESSION['bx_dependency_validation_results'])) {
    $validation_results = $_SESSION['bx_dependency_validation_results'];
    // Lösche aus Session nach dem Auslesen (Single-Use)
    unset($_SESSION['bx_dependency_validation_results']);
}

/**
 * Development-Simulation für UI-Testing
 * 
 * Aktivierung: ?action=validation&simulate=1
 * 
 * Simuliert verschiedene Konflikt-Szenarien ohne echte Validierung:
 * - Version-Konflikte zwischen Projekten
 * - Fehlende Packages
 * - Transitive Dependency Warnings
 * 
 * WICHTIG: Nur für Development - in Production entfernen!
 */
if (isset($_GET['simulate']) && $_GET['simulate'] == '1' && $action === 'validation') {
    $validation_results = [
        'valid' => false, // false = Konflikte, true = nur Warnungen oder OK
        'projects_checked' => 3,
        'conflicts' => [
            [
                'type'    => 'version_conflict',
                'project' => 'modified_barcode',
                'message' => 'Package \'guzzlehttp/guzzle\' version conflict:<br>Project \'modified_barcode\' requires version 7.5.0,<br>but version 7.8.1 is already loaded from \'modified_etsy\''
            ],
            [
                'type'    => 'missing_package',
                'project' => 'modified_qrcode',
                'message' => 'Required package \'symfony/console\' not found in any loaded project'
            ]
        ],
        'transitive_warnings' => [
            [
                'type' => 'transitive_conflict',
                'package' => 'guzzlehttp/psr7',
                'requires' => 'psr/http-message',
                'constraint' => '^1.1 || ^2.0',
                'loaded_version' => '2.0.0',
                'loaded_by' => 'modified_etsy',
                'message' => 'Transitive dependency mismatch'
            ],
            [
                'type' => 'transitive_conflict',
                'package' => 'symfony/http-foundation',
                'requires' => 'psr/log',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'loaded_version' => '1.1.4',
                'loaded_by' => 'modified_tcpdf',
                'message' => 'Transitive dependency mismatch'
            ]
        ]
    ];
}

try {
    // Hole verfügbare Projekte
    $projects_path = DIR_FS_CATALOG . 'includes/external/bx_composer_libs/';
    if (is_dir($projects_path)) {
        $dirs = scandir($projects_path);
        foreach ($dirs as $dir) {
            if ($dir != '.' && $dir != '..' && is_dir($projects_path . $dir)) {
                $available_projects[] = $dir;
            }
        }
    }
    $stats['total_projects'] = count($available_projects);
    
    // Cache-Statistiken sammeln
    $cache_file = DIR_FS_CATALOG . 'cache/bx_dependency_resolver/registry.cache';
    if (file_exists($cache_file)) {
        $stats['cache_exists'] = true;
        $stats['cache_age'] = time() - filemtime($cache_file);
        $stats['cache_size'] = filesize($cache_file);
    }
    
    /**
     * Package-Statistiken aus composer.lock Dateien sammeln
     * 
     * Analysiert alle verfügbaren Projekte und extrahiert:
     * - Unique Packages (über alle Projekte)
     * - Packages mit multiplen Versionen (Konflikt-Kandidaten)
     * - Durchschnittliche Package-Anzahl pro Projekt
     * 
     * Diese Daten werden im Dashboard angezeigt.
     */
    $all_packages = [];  // package_name => [versions]
    $total_packages_count = 0;
    $projects_with_packages = 0;
    
    foreach ($available_projects as $project) {
        $lock_file = $projects_path . $project . '/composer.lock';
        if (file_exists($lock_file)) {
            $lock_data = json_decode(file_get_contents($lock_file), true);
            if ($lock_data && isset($lock_data['packages'])) {
                $package_count = count($lock_data['packages']);
                if ($package_count > 0) {
                    $total_packages_count += $package_count;
                    $projects_with_packages++;
                }
                
                foreach ($lock_data['packages'] as $pkg) {
                    if (isset($pkg['name']) && isset($pkg['version'])) {
                        if (!isset($all_packages[$pkg['name']])) {
                            $all_packages[$pkg['name']] = [];
                        }
                        $all_packages[$pkg['name']][$pkg['version']] = true;
                    }
                }
            }
        }
    }
    
    // Unique Packages
    $stats['unique_packages'] = count($all_packages);
    
    // Packages mit mehreren Versionen
    $stats['packages_multiple_versions'] = 0;
    foreach ($all_packages as $versions) {
        if (count($versions) > 1) {
            $stats['packages_multiple_versions']++;
        }
    }
    
    // Durchschnitt Packages pro Projekt
    if ($projects_with_packages > 0) {
        $stats['avg_packages_per_project'] = round($total_packages_count / $projects_with_packages, 1);
    }
    
    // Action-Verarbeitung
    if ($action) {
      switch ($action) {
        /**
         * Action: validate
         * 
         * Validiert ausgewählte Projekte auf Version-Konflikte.
         * 
         * POST-Parameter:
         * - projects[]: Array mit Projekt-Namen
         * 
         * Ablauf:
         * 1. Projekte aus POST auslesen
         * 2. Validierung via bx_dependency_resolver::validateProjects()
         * 3. Ergebnisse in Session speichern (für Anzeige nach Redirect)
         * 4. Redirect zu ?action=validation (PRG-Pattern)
         */
        case 'validate':
          $selected_projects = isset($_POST['projects']) ? $_POST['projects'] : [];
          
          if (empty($selected_projects)) {
            $messageStack->add_session(TEXT_ERROR_NO_PROJECT_SELECTED, 'error');
          } else {
            try {
              $validation_results = bx_dependency_resolver::validateProjects($selected_projects);
              
              // Ergebnisse in Session speichern für Anzeige nach Redirect
              $_SESSION['bx_dependency_validation_results'] = $validation_results;
              
              if ($validation_results['valid'] && empty($validation_results['transitive_warnings'])) {
                $messageStack->add_session(
                    sprintf(TEXT_VALIDATION_SUCCESS, 
                        $validation_results['projects_checked']),
                    'success'
                );
              } elseif ($validation_results['valid'] && !empty($validation_results['transitive_warnings'])) {
                $messageStack->add_session(
                    sprintf(TEXT_VALIDATION_WITH_WARNINGS, 
                        $validation_results['projects_checked'],
                        count($validation_results['transitive_warnings'])),
                    'warning'
                );
              } else {
                $messageStack->add_session(
                    sprintf(TEXT_VALIDATION_FAILED, 
                        count($validation_results['conflicts'])),
                    'error'
                );
              }
                
            } catch (Exception $e) {
              $messageStack->add_session(TEXT_VALIDATION_ERROR . $e->getMessage(), 'error');
            }
          }
          
          xtc_redirect(xtc_href_link(basename(__FILE__), 'action=validation'));
          break;
          
        /**
         * Action: get_graph_data
         * 
         * AJAX-Endpoint: Liefert Graph-Daten für vis.js Visualisierung
         * 
         * GET-Parameter:
         * - project: Projekt-Name (required)
         * - show_transitive: 'true'|'false' (optional, default: true)
         * 
         * Response (JSON):
         * - nodes: Array mit Graph-Nodes (Packages)
         * - edges: Array mit Dependencies (Pfeile)
         * - project: Projekt-Name
         * 
         * Node-Typen:
         * - root: Projekt-Root (lila, Box)
         * - pkg_*: Direct Dependencies (grün)
         * - transitive: Sub-Dependencies (blau, gestrichelt)
         */
        case 'get_graph_data':
          $project = isset($_GET['project']) ? $_GET['project'] : '';
          $show_transitive = isset($_GET['show_transitive']) ? $_GET['show_transitive'] === 'true' : true;
          
          header('Content-Type: application/json');
          
          if (empty($project)) {
            echo json_encode(['error' => TEXT_ERROR_NO_PROJECT_PROVIDED]);
            exit;
          }
          
          try {
            $lock_file = $projects_path . $project . '/composer.lock';
            
            if (!file_exists($lock_file)) {
              echo json_encode(['error' => TEXT_ERROR_COMPOSER_LOCK_NOT_FOUND]);
              exit;
            }
            
            $lock_data = json_decode(file_get_contents($lock_file), true);
            
            if (!$lock_data || !isset($lock_data['packages'])) {
              echo json_encode(['error' => TEXT_ERROR_INVALID_COMPOSER_LOCK]);
              exit;
            }
            
            // Baue Graph-Daten
            $nodes = [];
            $edges = [];
            $package_map = []; // package_name => node_id
            
            // Root-Node
            $nodes[] = [
              'id' => 'root',
              'label' => $project,
              'level' => 0,
              'color' => '#AF417E',
              'shape' => 'box'
            ];
            
            // Direkte Dependencies (aus packages)
            $node_counter = 1;
            foreach ($lock_data['packages'] as $pkg) {
              if (!isset($pkg['name'])) continue;
              
              $node_id = 'pkg_' . $node_counter++;
              $package_map[$pkg['name']] = $node_id;
              
              $label = $pkg['name'];
              if (isset($pkg['version'])) {
                $label .= "\n" . $pkg['version'];
              }
              
              // URL extrahieren (Priorität: homepage > source.url)
              $url = null;
              if (isset($pkg['homepage']) && !empty($pkg['homepage'])) {
                $url = $pkg['homepage'];
              } elseif (isset($pkg['source']['url']) && !empty($pkg['source']['url'])) {
                $url = $pkg['source']['url'];
              }
              
              $node_data = [
                'id' => $node_id,
                'label' => $label,
                'level' => 1,
                'color' => '#4caf50',
                'title' => $pkg['name'] . ' (' . ($pkg['version'] ?? 'unknown') . ')'
              ];
              
              // URL hinzufügen wenn vorhanden
              if ($url) {
                $node_data['url'] = $url;
              }
              
              $nodes[] = $node_data;
              
              // Edge vom Root zu diesem Package
              $edges[] = [
                'from' => 'root',
                'to' => $node_id,
                'arrows' => 'to'
              ];
            }
            
            // Transitive Dependencies (require von jedem Package)
            if ($show_transitive) {
              foreach ($lock_data['packages'] as $pkg) {
                if (!isset($pkg['name']) || !isset($pkg['require'])) continue;
                
                $from_id = $package_map[$pkg['name']] ?? null;
                if (!$from_id) continue;
                
                foreach ($pkg['require'] as $req_name => $req_version) {
                  // Skip PHP selbst
                  if ($req_name === 'php' || strpos($req_name, 'ext-') === 0) continue;
                  
                  $to_id = $package_map[$req_name] ?? null;
                  
                  if ($to_id) {
                    // Edge zu bestehendem Node
                    $edges[] = [
                      'from' => $from_id,
                      'to' => $to_id,
                      'arrows' => 'to',
                      'dashes' => true,
                      'color' => ['color' => '#2196f3', 'opacity' => 0.5]
                    ];
                    
                    // Update Node-Farbe zu transitiv (blau)
                    foreach ($nodes as &$node) {
                      if ($node['id'] === $to_id && $node['color'] === '#4caf50') {
                        $node['color'] = '#2196f3';
                        $node['level'] = 2;
                      }
                    }
                    unset($node);
                  }
                }
              }
            }
            
            echo json_encode([
              'success' => true,
              'nodes'   => $nodes,
              'edges'   => $edges,
              'project' => $project
            ]);
            
          } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
          }
          exit;
          
        /**
         * Action: get_registry_data
         * 
         * AJAX-Endpoint: Liefert komplette Package-Registry
         * 
         * Sammelt alle Packages aus allen verfügbaren Projekten
         * und aggregiert Informationen:
         * - Package-Name und Beschreibung
         * - Alle Versionen mit Projekten die sie nutzen
         * - Homepage/Repository-URL
         * - Gesamt-Usage-Count
         * 
         * Response (JSON):
         * - packages[]: Array mit Package-Objekten
         * - total: Anzahl Unique Packages
         */
        case 'get_registry_data':
          header('Content-Type: application/json');
          
          try {
            $registry = [];
            
            // Sammle alle Packages aus allen Projekten
            foreach ($available_projects as $project) {
              $lock_file = $projects_path . $project . '/composer.lock';
              
              if (!file_exists($lock_file)) continue;
              
              $lock_data = json_decode(file_get_contents($lock_file), true);
              if (!$lock_data || !isset($lock_data['packages'])) continue;
              
              foreach ($lock_data['packages'] as $pkg) {
                if (!isset($pkg['name'])) continue;
                
                $pkg_name = $pkg['name'];
                $pkg_version = $pkg['version'] ?? 'unknown';
                
                // Initialisiere Package-Eintrag
                if (!isset($registry[$pkg_name])) {
                  $registry[$pkg_name] = [
                    'name' => $pkg_name,
                    'description' => $pkg['description'] ?? '',
                    'homepage' => $pkg['homepage'] ?? ($pkg['source']['url'] ?? ''),
                    'versions' => [],
                    'projects' => [],
                    'total_usage' => 0
                  ];
                }
                
                // Version hinzufügen
                if (!isset($registry[$pkg_name]['versions'][$pkg_version])) {
                  $registry[$pkg_name]['versions'][$pkg_version] = [
                    'version' => $pkg_version,
                    'projects' => []
                  ];
                }
                
                // Projekt zu Version hinzufügen
                if (!in_array($project, $registry[$pkg_name]['versions'][$pkg_version]['projects'])) {
                  $registry[$pkg_name]['versions'][$pkg_version]['projects'][] = $project;
                }
                
                // Projekt zu Package hinzufügen
                if (!in_array($project, $registry[$pkg_name]['projects'])) {
                  $registry[$pkg_name]['projects'][] = $project;
                  $registry[$pkg_name]['total_usage']++;
                }
              }
            }
            
            // Konvertiere zu Array
            $registry_array = array_values($registry);
            
            echo json_encode([
              'success' => true,
              'packages' => $registry_array,
              'total' => count($registry_array)
            ]);
            
          } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
          }
          exit;
          
        /**
         * Action: clear_cache
         * 
         * AJAX-Endpoint: Löscht den Package-Registry Cache
         * 
         * Entfernt die Datei cache/bx_dependency_resolver/registry.cache.
         * Der Cache wird beim nächsten require() automatisch neu aufgebaut.
         * 
         * Wann nötig:
         * - Nach composer install/update in einem Projekt
         * - Bei Package-Version-Änderungen
         * - Bei Debugging-Problemen
         */
        case 'clear_cache':
          header('Content-Type: application/json');
          
          try {
            $cache_file = DIR_FS_CATALOG . 'cache/bx_dependency_resolver/registry.cache';
            
            if (file_exists($cache_file)) {
              if (unlink($cache_file)) {
                echo json_encode([
                  'success' => true,
                  'message' => TEXT_CACHE_DELETED_SUCCESS
                ]);
              } else {
                throw new Exception(TEXT_CACHE_DELETE_FAILED);
              }
            } else {
              echo json_encode([
                'success' => true,
                'message' => TEXT_CACHE_NOT_FOUND
              ]);
            }
          } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
          }
          exit;
          
        /**
         * Action: rebuild_cache
         * 
         * AJAX-Endpoint: Löscht und erstellt Cache neu
         * 
         * Ablauf:
         * 1. Lösche alten Cache (falls vorhanden)
         * 2. Rufe bx_dependency_resolver::getRegistry() auf
         * 3. Registry scannt alle Projekte und erstellt neuen Cache
         * 
         * Unterschied zu clear_cache:
         * - clear_cache: Löscht nur (lazy rebuild)
         * - rebuild_cache: Sofortiger Neuaufbau
         */
        case 'rebuild_cache':
          header('Content-Type: application/json');
          
          try {
            // Lösche alten Cache
            $cache_file = DIR_FS_CATALOG . 'cache/bx_dependency_resolver/registry.cache';
            if (file_exists($cache_file)) {
              unlink($cache_file);
            }
            
            // Baue Registry neu auf
            $registry = bx_dependency_resolver::getRegistry();
            
            if ($registry && count($registry) > 0) {
              echo json_encode([
                'success' => true,
                'message' => TEXT_CACHE_REBUILT_SUCCESS,
                'packages_count' => count($registry)
              ]);
            } else {
              echo json_encode([
                'success' => true,
                'message' => TEXT_CACHE_CREATED_EMPTY,
                'packages_count' => 0
              ]);
            }
          } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
          }
          exit;
          
        /**
         * Action: get_logs
         * 
         * AJAX-Endpoint: Liefert Log-Einträge aus dependency_resolver.log
         * 
         * Liest die letzten 100 Log-Zeilen und parst sie:
         * 
         * Log-Format:
         * [2026-01-26 10:30:45] [INFO] [project_name] Message
         * 
         * Parsed zu:
         * - timestamp: Datum/Zeit
         * - level: DEBUG, INFO, WARNING, ERROR
         * - project: Projekt-Name (optional)
         * - message: Log-Nachricht
         * 
         * Response: Logs in umgekehrter Reihenfolge (neueste zuerst)
         */
        case 'get_logs':
          header('Content-Type: application/json');
          
          try {
            $log_file = DIR_FS_CATALOG . 'cache/bx_dependency_resolver/dependency_resolver.log';
            $logs = [];
            
            if (file_exists($log_file)) {
              $lines = file($log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
              
              // Lese letzte 100 Zeilen (oder alle wenn weniger)
              $lines = array_slice($lines, -100);
              
              foreach ($lines as $line) {
                // Parse Log-Zeile: [2026-01-26 10:30:45] [INFO] [project_name] Message
                if (preg_match('/^\[(.*?)\]\s*\[(.*?)\]\s*(?:\[(.*?)\]\s*)?(.*)$/', $line, $matches)) {
                  $logs[] = [
                    'timestamp' => $matches[1],
                    'level' => $matches[2],
                    'project' => $matches[3] ?? '',
                    'message' => $matches[4]
                  ];
                }
              }
            }
            
            echo json_encode([
              'success'     => true,
              'logs'        => array_reverse($logs), // Neueste zuerst
              'total'       => count($logs),
              'file_exists' => file_exists($log_file),
              'file_size'   => file_exists($log_file) ? filesize($log_file) : 0
            ]);
          } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
          }
          exit;
          
        /**
         * Action: clear_logs
         * 
         * AJAX-Endpoint: Löscht die Log-Datei
         * 
         * Entfernt dependency_resolver.log komplett.
         * Eine neue Log-Datei wird beim nächsten Log-Event automatisch erstellt.
         * 
         * Log-Rotation:
         * Die Klasse hat automatische Log-Rotation (10MB max, 30 Tage Retention).
         * Manuelles Löschen ist nur bei Bedarf nötig (z.B. nach Debugging).
         */
        case 'clear_logs':
          header('Content-Type: application/json');
          
          try {
            $log_file = DIR_FS_CATALOG . 'cache/bx_dependency_resolver/dependency_resolver.log';
            
            if (file_exists($log_file)) {
              if (unlink($log_file)) {
                echo json_encode([
                  'success' => true,
                  'message' => TEXT_LOGS_DELETED_SUCCESS
                ]);
              } else {
                throw new Exception(TEXT_LOGS_DELETE_FAILED);
              }
            } else {
              echo json_encode([
                'success' => true,
                'message' => TEXT_LOGS_NOT_FOUND
              ]);
            }
          } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
          }
          exit;
        }
    }
    
} catch (Exception $e) {
    $messageStack->add('Fehler: ' . $e->getMessage(), 'error');
}

require_once (DIR_WS_INCLUDES.'head.php');

$messageStack->output();
?>
<!-- vis.js für Dependency Graph -->
<script type="text/javascript" src="https://unpkg.com/vis-network@9.1.6/dist/vis-network.min.js"></script>
</head>
<!-- header //-->
<?php require(DIR_WS_INCLUDES.'header.php'); ?>

<!-- header_eof //-->
<!-- body //-->
<table class="tableBody">
  <tr>
    <?php //left_navigation
    if (USE_ADMIN_TOP_MENU == 'false') {
      echo '<td class="columnLeft2">'.PHP_EOL;
      echo '<!-- left_navigation //-->'.PHP_EOL;
      require_once(DIR_WS_INCLUDES.'column_left.php');
      echo '<!-- left_navigation eof //-->'.PHP_EOL;
      echo '</td>'.PHP_EOL;
    }
    ?>
    <!-- body_text //-->
    <td class="boxCenter">
      <div class="pageHeadingImage" style="width: 45px;">
        <?php echo xtc_image(DIR_WS_ICONS.'heading/bx_depres.png', 'BX Dependency Resolver', '', '', 'style="height: 32px;"'); ?>
      </div>
      <div class="pageHeading flt-l">
        <?php echo TEXT_PAGE_TITLE; ?>
        <div class="main pdg2">
          <?php echo TEXT_PAGE_SUBTITLE; ?>
        </div>
      </div>
      <div class="clear"></div>

      <table class="tableCenter" style="margin-top: 5px;">
        <tr>
          <td class="boxCenterLeft" style="width: 70%;">
            <div class="main magenta_bar">
              <div class="main" style="margin: 5px 10px;"><strong>🚀 <?php echo TEXT_PAGE_TITLE; ?></strong></div>
              <div class="main" style="margin: 5px 10px;"><?php echo TEXT_PAGE_SUBTITLE_FULL; ?></div>
            </div>
            
            <!-- Tab-Navigation
                 7 Tabs für verschiedene Funktionen:
                 1. Dashboard - Übersicht und Statistiken
                 2. Validierung - Smoke-Tests für Konflikte
                 3. Dependency Graph - Interaktive vis.js Visualisierung
                 4. Registry-Browser - Package-Suche und -Details
                 5. Cache-Management - Cache löschen/neu aufbauen
                 6. Logs - Log-Anzeige und -Verwaltung
                 7. Dokumentation - Hilfe und Beispiele
                 
                 JavaScript in includes/extra/javascript/bx_dependency_resolver_admin.php
                 handelt Tab-Switching mit localStorage-Persistenz
            //-->
            <div class="tabs">
              <ul class="tab-nav">
                <li><a href="#tab-dashboard"><?php echo TEXT_TAB_DASHBOARD; ?></a></li>
                <li><a href="#tab-validation"><?php echo TEXT_TAB_VALIDATION; ?></a></li>
                <li><a href="#tab-graph"><?php echo TEXT_TAB_GRAPH; ?></a></li>
                <li><a href="#tab-registry"><?php echo TEXT_TAB_REGISTRY; ?></a></li>
                <li><a href="#tab-cache"><?php echo TEXT_TAB_CACHE; ?></a></li>
                <li><a href="#tab-logs"><?php echo TEXT_TAB_LOGS; ?></a></li>
                <li><a href="#tab-docs"><?php echo TEXT_TAB_DOCS; ?></a></li>
              </ul>

              <div class="tab-content">

                <div id="tab-dashboard">
                  <div class="main" style="padding: 20px;">
                    <h2><?php echo TEXT_TAB_DASHBOARD; ?></h2>
                    <p><?php echo TEXT_DASHBOARD_OVERVIEW; ?></p>
                    
                    <!-- Statistik-Kacheln
                         Zeigt aggregierte Daten aus allen composer.lock Dateien:
                         - Total Projects: Anzahl Ordner in bx_composer_libs/
                         - Unique Packages: Distinct Package-Namen über alle Projekte
                         - Mehrfach-Versionen: Packages die in >1 Version existieren (Konflikt-Kandidaten)
                         - Ø Packages/Projekt: Durchschnittliche Package-Anzahl pro Projekt
                    //-->
                    <div class="dashboard_stats">
                      <div class="stat_box">
                        <div class="stat_icon">📦</div>
                        <div class="stat_value"><?php echo $stats['total_projects']; ?></div>
                        <div class="stat_label"><?php echo TEXT_STAT_AVAILABLE_PROJECTS; ?></div>
                      </div>
                      
                      <div class="stat_box">
                        <div class="stat_icon">🏷️</div>
                        <div class="stat_value"><?php echo $stats['unique_packages']; ?></div>
                        <div class="stat_label"><?php echo TEXT_STAT_UNIQUE_PACKAGES; ?></div>
                      </div>
                      
                      <div class="stat_box<?php echo $stats['packages_multiple_versions'] > 0 ? ' warning' : ''; ?>">
                        <div class="stat_icon">⚠️</div>
                        <div class="stat_value"><?php echo $stats['packages_multiple_versions']; ?></div>
                        <div class="stat_label"><?php echo TEXT_STAT_MULTIPLE_VERSIONS; ?></div>
                      </div>
                      
                      <div class="stat_box">
                        <div class="stat_icon">📊</div>
                        <div class="stat_value"><?php echo $stats['avg_packages_per_project']; ?></div>
                        <div class="stat_label">Ø Packages/Projekt</div>
                      </div>
                    </div>
                    
                    <!-- Cache-Status //-->
                    <div style="margin-top: 30px;">
                      <h3><?php echo TEXT_CACHE_STATUS_TITLE; ?></h3>
                      <?php if ($stats['cache_exists']) { ?>
                        <div class="dashboard_info_box valid">
                          <strong><?php echo TEXT_CACHE_ACTIVE; ?></strong>
                          <div style="margin-top: 8px; color: #555; font-size: 0.95em;">
                            <?php echo TEXT_CACHE_AGE; ?>: <strong><?php echo round($stats['cache_age'] / 60, 1); ?></strong> Min
                            · <?php echo TEXT_CACHE_SIZE; ?>: <strong><?php echo round($stats['cache_size'] / 1024, 2); ?></strong> KB
                            · <?php echo TEXT_CACHE_LIFETIME; ?>: <strong>60</strong> Min
                          </div>
                        </div>
                      <?php } else { ?>
                        <div class="dashboard_info_box info">
                          <strong><?php echo TEXT_CACHE_NOT_AVAILABLE; ?></strong><br>
                          <?php echo TEXT_CACHE_AUTO_CREATE; ?>
                        </div>
                      <?php } ?>
                    </div>
                    
                    <!-- Projekt-Liste
                         Zeigt alle verfügbaren Projekte mit:
                         - Projekt-Name
                         - Package-Count (aus composer.lock)
                         - Autoload-Status (vendor/autoload.php vorhanden?)
                         - Lade-Status (✓ geladen Badge wenn in bx_dependency_resolver::getLoadedProjects())
                         
                         "Geladen" bedeutet: require() wurde für dieses Projekt aufgerufen
                    //-->
                    <?php if (!empty($available_projects)) { ?>
                      <div style="margin-top: 30px;">
                        <h3><?php echo TEXT_AVAILABLE_PROJECTS_TITLE; ?> (<?php echo count($available_projects); ?>)</h3>
                        <div class="project_list">
                          <?php foreach ($available_projects as $project) {
                            try {
                              // Lese composer.lock direkt für Package-Count
                              $lock_file = $projects_path . $project . '/composer.lock';
                              $package_count = 0;
                              $has_autoload = false;
                              
                              if (file_exists($lock_file)) {
                                $lock_data = json_decode(file_get_contents($lock_file), true);
                                if ($lock_data && isset($lock_data['packages'])) {
                                  $package_count = count($lock_data['packages']);
                                }
                              }
                              
                              $autoload_file = $projects_path . $project . '/vendor/autoload.php';
                              $has_autoload = file_exists($autoload_file);
                              
                              $is_loaded = in_array($project, bx_dependency_resolver::getLoadedProjects());
                          ?>
                            <div class="project_item<?php echo $is_loaded ? ' loaded' : ''; ?>">
                              <div class="project_header">
                                <strong><?php echo htmlspecialchars($project); ?></strong>
                                <?php if ($is_loaded) { ?>
                                  <span class="project_badge loaded"><?php echo TEXT_PROJECT_LOADED_BADGE; ?></span>
                                <?php } ?>
                              </div>
                              <div class="project_meta">
                                <?php echo $package_count; ?> <?php echo TEXT_PROJECT_PACKAGES; ?>
                                <?php if ($has_autoload) { ?>
                                  · <span style="color: #999;"><?php echo TEXT_PROJECT_AUTOLOAD_AVAILABLE; ?></span>
                                <?php } ?>
                              </div>
                            </div>
                          <?php 
                            } catch (Exception $e) {
                              // Skip fehlerhaftes Projekt
                            }
                          } // foreach ?>
                        </div>
                      </div>
                    <?php } // if available_projects ?>
                    
                    <!-- Schnellzugriffe //-->
                    <div style="margin-top: 30px;">
                      <h3><?php echo TEXT_QUICK_ACCESS_TITLE; ?></h3>
                      <div class="dashboard_actions">
                        <a href="#tab-validation" class="dashboard_action_btn">
                          <span class="action_icon">🔍</span>
                          <span class="action_label"><?php echo TEXT_QUICK_ACCESS_VALIDATION; ?></span>
                        </a>
                        <a href="#tab-cache" class="dashboard_action_btn">
                          <span class="action_icon">🗑️</span>
                          <span class="action_label"><?php echo TEXT_QUICK_ACCESS_CACHE; ?></span>
                        </a>
                        <a href="#tab-registry" class="dashboard_action_btn">
                          <span class="action_icon">📖</span>
                          <span class="action_label"><?php echo TEXT_QUICK_ACCESS_REGISTRY; ?></span>
                        </a>
                        <a href="#tab-docs" class="dashboard_action_btn">
                          <span class="action_icon">📚</span>
                          <span class="action_label"><?php echo TEXT_QUICK_ACCESS_DOCS; ?></span>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- end tab-dashboard //-->

                <!-- Tab: Validierung
                     Smoke-Test für Projekt-Konflikte OHNE sie zu laden.
                     
                     Ablauf:
                     1. Benutzer wählt Projekte via Checkboxen
                     2. POST zu ?action=validate
                     3. bx_dependency_resolver::validateProjects() simuliert Laden
                     4. Ergebnisse in Session speichern
                     5. Redirect zu ?action=validation (PRG-Pattern)
                     6. Session-Daten auslesen und anzeigen
                     
                     Konflikt-Typen:
                     - major_conflict: Kritische Major-Version-Konflikte
                     - version_too_low: Geladene Version niedriger als benötigte
                     - transitive_conflict: Sub-Dependency Mismatches (Warnings)
                //-->
                <div id="tab-validation">
                  <div class="main" style="padding: 20px;">
                    <h2><?php echo TEXT_VALIDATION_TAB_TITLE; ?></h2>
                    <p><?php echo TEXT_VALIDATION_TAB_DESCRIPTION; ?></p>
                    
                    <?php echo xtc_draw_form('validation_form', basename(__FILE__), 'action=validate', 'post'); ?>
                      
                      <div style="margin: 20px 0;">
                        <strong><?php echo TEXT_VALIDATION_AVAILABLE_PROJECTS; ?> (<?php echo count($available_projects); ?>):</strong>
                        <div class="project_list" style="margin-top: 10px;">
                          <?php if (empty($available_projects)) { ?>
                            <p style="color: #999;"><?php echo TEXT_VALIDATION_NO_PROJECTS_FOUND; ?> <?php echo $projects_path; ?></p>
                          <?php } else { ?>
                            <?php foreach ($available_projects as $project) { ?>
                              <label class="project_item selectable" style="cursor: pointer;">
                                <input type="checkbox" name="projects[]" value="<?php echo htmlspecialchars($project); ?>" 
                                       <?php echo (isset($_POST['projects']) && in_array($project, $_POST['projects'])) ? 'checked' : ''; ?>>
                                <strong><?php echo htmlspecialchars($project); ?></strong>
                              </label>
                            <?php } // foreach $available_projects ?>
                          <?php } // if empty($available_projects) ?>
                        </div>
                      </div>
                      
                      <?php if (!empty($available_projects)) { ?>
                        <div style="margin: 20px 0;">
                          <button type="submit" class="button">
                            <?php echo TEXT_VALIDATION_START_BUTTON; ?>
                          </button>
                          <a href="<?php echo xtc_href_link(basename(__FILE__)); ?>" class="button">
                            <?php echo TEXT_VALIDATION_RESET_BUTTON; ?>
                          </a>
                          <a href="<?php echo xtc_href_link(basename(__FILE__), 'action=validation&simulate=1'); ?>" class="button but_red">
                            <?php echo TEXT_VALIDATION_SIMULATE_BUTTON; ?>
                          </a>
                        </div>
                      <?php } // if !empty($available_projects) ?>                      
                    </form>
                  </div>
                </div>
                <!-- end tab-validation //-->

                <!-- Tab: Dependency Graph
                     Interaktive Visualisierung der Package-Dependencies mit vis.js
                     
                     Features:
                     - Projekt-Auswahl via Dropdown
                     - Toggle für transitive Dependencies
                     - Layout-Optionen (hierarchical/force-directed)
                     - Klickbare Nodes mit Package-URLs
                     - Farb-Codierung:
                       * Lila (Box): Root-Projekt
                       * Grün: Direkte Dependencies
                       * Blau: Transitive Dependencies (gestrichelt)
                     
                     Daten-Source: AJAX-Request zu ?action=get_graph_data
                     Library: vis-network@9.1.6 (unpkg CDN)
                     JavaScript: includes/extra/javascript/bx_dependency_resolver_admin.php
                //-->
                <div id="tab-graph">
                  <div class="main" style="padding: 20px;">
                    <h2><?php echo TEXT_GRAPH_TAB_TITLE; ?></h2>
                    <p><?php echo TEXT_GRAPH_TAB_DESCRIPTION; ?></p>
                    
                    <!-- Graph-Controls //-->
                    <div class="graph_controls">
                      <div class="control_group">
                        <label for="graph_project"><strong><?php echo TEXT_GRAPH_SELECT_PROJECT_LABEL; ?></strong>
                          <select id="graph_project" class="graph_select">
                            <option value=""><?php echo TEXT_GRAPH_SELECT_PROJECT_OPTION; ?></option>
                            <?php foreach ($available_projects as $project) { ?>
                              <option value="<?php echo htmlspecialchars($project); ?>"><?php echo htmlspecialchars($project); ?></option>
                            <?php } ?>
                          </select>
                        </label>
                      </div>
                      
                      <div class="control_group">
                        <label>
                          <input type="checkbox" id="graph_show_transitive" checked>
                          <span><?php echo TEXT_GRAPH_SHOW_TRANSITIVE; ?></span>
                        </label>
                      </div>
                      
                      <div class="control_group">
                        <label for="graph_layout"><strong><?php echo TEXT_GRAPH_LAYOUT_LABEL; ?></strong>
                          <select id="graph_layout" class="graph_select">
                            <option value="hierarchical"><?php echo TEXT_GRAPH_LAYOUT_HIERARCHICAL; ?></option>
                            <option value="force"><?php echo TEXT_GRAPH_LAYOUT_FORCE; ?></option>
                          </select>
                        </label>
                      </div>
                      
                      <button id="graph_generate" class="button" disabled><?php echo TEXT_GRAPH_GENERATE_BUTTON; ?></button>
                    </div>
                    
                    <!-- Export-Controls
                         Exportiert Dependency-Graph in verschiedenen Formaten:
                         
                         Graph-Typen:
                         - project: Zeigt Projekt-zu-Projekt Dependencies
                         - package: Zeigt Package-Usage über alle Projekte
                         
                         Export-Formate:
                         1. DOT (Graphviz):
                            - Format: text/vnd.graphviz
                            - Verwendung: Graphviz Tools, GraphvizOnline
                            - Features: Farbcodierung, Clustering, Tooltips
                            - Datei: dependencies_{type}_{timestamp}.dot
                         
                         2. Mermaid:
                            - Format: text/plain
                            - Verwendung: GitHub/GitLab Markdown, mermaid.live
                            - Features: CSS-Klassen für Styling
                            - Datei: dependencies_{type}_{timestamp}.mmd
                         
                         3. JSON:
                            - Format: application/json
                            - Verwendung: APIs, Custom-Visualisierungen
                            - Features: Strukturierte Metadaten, Pretty-Print
                            - Datei: dependencies_{type}_{timestamp}.json
                         
                         Backend: ?action=export_graph&format={format}&type={type}&versions={0|1}
                         JavaScript: includes/extra/javascript/bx_dependency_resolver_admin.php
                    //-->
                    <div class="export_controls" style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px; border-left: 4px solid #AF417E;">
                      <h3 style="margin-top: 0; color: #AF417E;"><?php echo TEXT_GRAPH_EXPORT_TITLE; ?></h3>
                      <p style="margin-bottom: 15px; color: #666;"><?php echo TEXT_GRAPH_EXPORT_DESCRIPTION; ?></p>
                      
                      <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                        <div class="control_group">
                          <label for="export_type"><strong><?php echo TEXT_GRAPH_EXPORT_TYPE_LABEL; ?></strong>
                            <select id="export_type" class="graph_select">
                              <option value="project"><?php echo TEXT_GRAPH_EXPORT_TYPE_PROJECT; ?></option>
                              <option value="package"><?php echo TEXT_GRAPH_EXPORT_TYPE_PACKAGE; ?></option>
                            </select>
                          </label>
                        </div>
                        
                        <div class="control_group">
                          <label>
                            <input type="checkbox" id="export_versions" checked>
                            <span><?php echo TEXT_GRAPH_EXPORT_VERSIONS; ?></span>
                          </label>
                        </div>
                        
                        <div style="display: flex; gap: 10px;">
                          <button id="export_dot" class="button" title="<?php echo TEXT_EXPORT_DOT_TITLE; ?>">
                            📊 DOT Export
                          </button>
                          <button id="export_mermaid" class="button" title="<?php echo TEXT_EXPORT_MERMAID_TITLE; ?>">
                            📝 Mermaid Export
                          </button>
                          <button id="export_json" class="button" title="<?php echo TEXT_EXPORT_JSON_TITLE; ?>">
                            📦 JSON Export
                          </button>
                        </div>
                      </div>
                      
                      <div id="export_info" style="margin-top: 12px; padding: 10px; background: #e3f2fd; border-radius: 3px; display: none;">
                        <strong><?php echo TEXT_GRAPH_EXPORT_HINT; ?></strong> <span id="export_info_text"></span>
                      </div>
                    </div>
                    
                    <!-- Graph-Container //-->
                    <div id="graph_container" style="display: none;">
                      <div class="graph_header">
                        <h3 id="graph_title">Dependency Graph</h3>
                        <div class="graph_stats">
                          <span id="graph_nodes_count">0 <?php echo TEXT_GRAPH_NODES; ?></span> · 
                          <span id="graph_edges_count">0 <?php echo TEXT_GRAPH_EDGES; ?></span>
                        </div>
                      </div>
                      
                      <div id="graph_network" style="width: 100%; height: 600px; border: 1px solid #ddd; background: #fafafa;"></div>
                      
                      <!-- Legende //-->
                      <div class="graph_legend">
                        <div class="legend_title"><strong><?php echo TEXT_GRAPH_LEGEND_TITLE; ?></strong></div>
                        <div class="legend_items">
                          <div class="legend_item">
                            <span class="legend_node root"></span>
                            <span><?php echo TEXT_GRAPH_LEGEND_ROOT; ?></span>
                          </div>
                          <div class="legend_item">
                            <span class="legend_node direct"></span>
                            <span><?php echo TEXT_GRAPH_LEGEND_DIRECT; ?></span>
                          </div>
                          <div class="legend_item">
                            <span class="legend_node transitive"></span>
                            <span><?php echo TEXT_GRAPH_LEGEND_TRANSITIVE; ?></span>
                          </div>
                          <div class="legend_item">
                            <span class="legend_edge"></span>
                            <span><?php echo TEXT_GRAPH_LEGEND_RELATIONSHIP; ?></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Loading-Spinner //-->
                    <div id="graph_loading" style="display: none; text-align: center; padding: 40px;">
                      <div style="font-size: 24px; color: #AF417E;">⏳</div>
                      <div style="margin-top: 10px; color: #666;"><?php echo TEXT_GRAPH_LOADING; ?></div>
                    </div>
                    
                    <!-- Info-Box //-->
                    <div id="graph_info" class="dashboard_info_box info" style="margin-top: 20px;">
                      <strong><?php echo TEXT_GRAPH_EXPORT_HINT; ?></strong><br>
                      <?php echo TEXT_GRAPH_INFO_SELECT; ?><br>
                      <?php echo TEXT_GRAPH_INFO_DESCRIPTION; ?>
                    </div>
                  </div>
                </div>
                <!-- end tab-graph //-->

                <!-- Tab: Registry-Browser
                     Durchsuchbare Package-Registry mit Filter- und Sortier-Funktionen
                     
                     Features:
                     - Echtzeit-Suche nach Package-Namen
                     - Filter nach Projekt
                     - Sortierung: Name, Verwendungen, Versionen
                     - "Nur Mehrfach-Versionen" Toggle (zeigt Konflikt-Kandidaten)
                     - Expandable Package-Details mit:
                       * Package-Beschreibung
                       * Homepage/Repository-Link
                       * Alle Versionen und deren Projekte
                       * Verwendungs-Count
                     
                     Daten-Source: AJAX-Request zu ?action=get_registry_data
                     JavaScript: includes/extra/javascript/bx_dependency_resolver_admin.php
                //-->
                <div id="tab-registry">
                  <div class="main" style="padding: 20px;">
                    <h2><?php echo TEXT_REGISTRY_TAB_TITLE; ?></h2>
                    <p><?php echo TEXT_REGISTRY_TAB_DESCRIPTION; ?></p>
                    
                    <!-- Search & Filter //-->
                    <div class="registry_controls">
                      <div class="control_group" style="flex: 1;">
                        <label for="registry_search"><strong><?php echo TEXT_REGISTRY_SEARCH_LABEL; ?></strong>
                          <input type="text" id="registry_search" class="registry_input" placeholder="<?php echo TEXT_REGISTRY_SEARCH_PLACEHOLDER; ?>">
                        </label>
                      </div>
                      
                      <div class="control_group">
                        <label for="registry_project_filter"><strong><?php echo TEXT_REGISTRY_PROJECT_FILTER_LABEL; ?></strong>
                          <select id="registry_project_filter" class="graph_select">
                            <option value=""><?php echo TEXT_REGISTRY_PROJECT_FILTER_ALL; ?></option>
                            <?php foreach ($available_projects as $project) { ?>
                              <option value="<?php echo htmlspecialchars($project); ?>"><?php echo htmlspecialchars($project); ?></option>
                            <?php } ?>
                          </select>
                        </label>
                      </div>
                      
                      <div class="control_group">
                        <label for="registry_sort"><strong><?php echo TEXT_REGISTRY_SORT_LABEL; ?></strong>
                          <select id="registry_sort" class="graph_select">
                            <option value="name"><?php echo TEXT_REGISTRY_SORT_NAME; ?></option>
                            <option value="usage"><?php echo TEXT_REGISTRY_SORT_USAGE; ?></option>
                            <option value="versions"><?php echo TEXT_REGISTRY_SORT_VERSIONS; ?></option>
                          </select>
                        </label>
                      </div>
                      
                      <div class="control_group" style="align-self: flex-end;">
                        <label>
                          <input type="checkbox" id="registry_show_duplicates">
                          <span><?php echo TEXT_REGISTRY_SHOW_DUPLICATES; ?></span>
                        </label>
                      </div>
                    </div>
                    
                    <!-- Stats //-->
                    <div id="registry_stats" style="display: none; margin: 20px 0; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                      <strong><?php echo TEXT_REGISTRY_STATS_TITLE; ?></strong>
                      <span id="registry_total_packages">0</span> <?php echo TEXT_REGISTRY_STATS_PACKAGES; ?>
                      · <span id="registry_filtered_count">0</span> <?php echo TEXT_REGISTRY_STATS_DISPLAYED; ?>
                      · <span id="registry_duplicate_count">0</span> <?php echo TEXT_REGISTRY_STATS_MULTIPLE_VERSIONS; ?>
                    </div>
                    
                    <!-- Loading //-->
                    <div id="registry_loading" style="text-align: center; padding: 40px;">
                      <div style="font-size: 24px; color: #AF417E;">⏳</div>
                      <div style="margin-top: 10px; color: #666;"><?php echo TEXT_REGISTRY_LOADING; ?></div>
                    </div>
                    
                    <!-- Package-Liste //-->
                    <div id="registry_list" style="display: none;"></div>
                    
                    <!-- No Results //-->
                    <div id="registry_no_results" style="display: none; text-align: center; padding: 40px; color: #999;">
                      <div style="font-size: 48px;">🔍</div>
                      <div style="margin-top: 10px;"><?php echo TEXT_REGISTRY_NO_RESULTS; ?></div>
                    </div>
                  </div>
                </div>
                <!-- end tab-registry //-->

                <!-- Tab: Cache-Management
                     Verwaltung des Package-Registry Caches
                     
                     Cache-Info:
                     - Datei: cache/bx_dependency_resolver/registry.cache
                     - Format: JSON (registry + project_index + expires)
                     - Lifetime: 60 Minuten (3600 Sekunden)
                     - Auto-Rebuild: Bei Ablauf beim nächsten require()
                     
                     Angezeigt:
                     - Alter (in Minuten)
                     - Größe (in KB)
                     - Erstellungs-Timestamp
                     - Lifetime (fix: 60 Min)
                     - Status (Aktiv/Nicht vorhanden)
                     
                     Aktionen:
                     - Cache löschen: Entfernt Datei (lazy rebuild)
                     - Cache neu aufbauen: Sofortiger Neuaufbau via getRegistry()
                     
                     Wann Cache löschen?
                     - Nach composer install/update in Projekten
                     - Bei Package-Version-Änderungen
                     - Bei unerwünschtem Verhalten
                //-->
                <div id="tab-cache">
                  <div class="main" style="padding: 20px;">
                    <h2><?php echo TEXT_CACHE_TAB_TITLE; ?></h2>
                    <p><?php echo TEXT_CACHE_TAB_DESCRIPTION; ?></p>
                    
                    <!-- Cache-Status //-->
                    <div class="cache_status_box">
                      <h3>Cache-Status</h3>
                      <?php if ($stats['cache_exists']) { ?>
                        <div class="cache_info">
                          <div class="cache_info_item">
                            <span class="cache_label"><?php echo TEXT_CACHE_STATUS_LABEL_AGE; ?></span>
                            <span class="cache_value"><?php echo round($stats['cache_age'] / 60, 1); ?> <?php echo TEXT_CACHE_STATUS_MINUTES; ?></span>
                          </div>
                          <div class="cache_info_item">
                            <span class="cache_label"><?php echo TEXT_CACHE_STATUS_LABEL_SIZE; ?></span>
                            <span class="cache_value"><?php echo round($stats['cache_size'] / 1024, 2); ?> KB</span>
                          </div>
                          <div class="cache_info_item">
                            <span class="cache_label"><?php echo TEXT_CACHE_STATUS_LABEL_CREATED; ?></span>
                            <span class="cache_value"><?php echo date('d.m.Y H:i:s', filemtime(DIR_FS_CATALOG . 'cache/bx_dependency_resolver/registry.cache')); ?></span>
                          </div>
                          <div class="cache_info_item">
                            <span class="cache_label"><?php echo TEXT_CACHE_STATUS_LABEL_LIFETIME; ?></span>
                            <span class="cache_value">60 <?php echo TEXT_CACHE_STATUS_MINUTES; ?></span>
                          </div>
                          <div class="cache_info_item">
                            <span class="cache_label"><?php echo TEXT_CACHE_STATUS_LABEL_STATUS; ?></span>
                            <span class="cache_value" style="color: #4caf50; font-weight: bold;"><?php echo TEXT_CACHE_STATUS_ACTIVE; ?></span>
                          </div>
                        </div>
                      <?php } else { ?>
                        <div class="dashboard_info_box info">
                          <strong><?php echo TEXT_CACHE_NOT_AVAILABLE; ?></strong><br>
                          <?php echo TEXT_CACHE_NOT_CREATED; ?>
                        </div>
                      <?php } ?>
                    </div>
                    
                    <!-- Cache-Aktionen //-->
                    <div style="margin-top: 30px;">
                      <h3><?php echo TEXT_CACHE_ACTIONS_TITLE; ?></h3>
                      <div class="cache_actions">
                        <?php if ($stats['cache_exists']) { ?>
                          <button id="cache_clear_btn" class="button" style="background: #f44336; color: #fff;">
                            <?php echo TEXT_CACHE_BUTTON_DELETE; ?>
                          </button>
                          <button id="cache_rebuild_btn" class="button">
                            <?php echo TEXT_CACHE_BUTTON_REBUILD; ?>
                          </button>
                        <?php } else { ?>
                          <button id="cache_rebuild_btn" class="button">
                            <?php echo TEXT_CACHE_BUTTON_CREATE; ?>
                          </button>
                        <?php } ?>
                      </div>
                      
                      <div id="cache_action_result" style="margin-top: 15px; display: none;"></div>
                    </div>
                    
                    <!-- Cache-Info //-->
                    <div style="margin-top: 30px;">
                      <h3><?php echo TEXT_CACHE_INFO_TITLE; ?></h3>
                      <div class="dashboard_info_box info">
                        <strong><?php echo TEXT_CACHE_INFO_WHAT_IS; ?></strong><br>
                        <?php echo TEXT_CACHE_INFO_WHAT_IS_TEXT; ?><br><br>
                        <strong><?php echo TEXT_CACHE_INFO_WHEN_DELETE; ?></strong><br>
                        <?php echo TEXT_CACHE_INFO_WHEN_DELETE_1; ?><br>
                        <?php echo TEXT_CACHE_INFO_WHEN_DELETE_2; ?><br>
                        <?php echo TEXT_CACHE_INFO_WHEN_DELETE_3; ?><br>
                        <?php echo TEXT_CACHE_INFO_WHEN_DELETE_4; ?>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- end tab-cache //-->

                <!-- Tab: Logs
                     Log-Anzeige und -Verwaltung für dependency_resolver.log
                     
                     Features:
                     - Echtzeit-Laden der letzten 100 Log-Einträge
                     - Filter nach Log-Level (DEBUG, INFO, WARNING, ERROR)
                     - Filter nach Projekt
                     - Aktualisieren-Button (AJAX-Reload)
                     - Löschen-Button (entfernt komplette Log-Datei)
                     - Farb-Codierung nach Level:
                       * DEBUG: Grau
                       * INFO: Blau
                       * WARNING: Orange
                       * ERROR: Rot
                     
                     Log-Format:
                     [YYYY-MM-DD HH:MM:SS] [LEVEL] [PROJECT] Message
                     
                     Daten-Source:
                     - AJAX GET zu ?action=get_logs
                     - AJAX POST zu ?action=clear_logs
                     
                     Log-Rotation:
                     Automatisch durch bx_dependency_resolver::rotateLogIfNeeded()
                     - Max Size: 10MB
                     - Backups: dependency_resolver.log.YYYY-MM-DD-HHmmss
                     - Retention: 30 Tage
                     
                     JavaScript: includes/extra/javascript/bx_dependency_resolver_admin.php
                //-->
                <div id="tab-logs">
                  <div class="main" style="padding: 20px;">
                    <h2><?php echo TEXT_LOGS_TAB_TITLE; ?></h2>
                    <p><?php echo TEXT_LOGS_TAB_DESCRIPTION; ?></p>
                    
                    <!-- Log-Controls //-->
                    <div class="log_controls">
                      <div class="control_group">
                        <label for="log_level_filter"><strong><?php echo TEXT_LOGS_LEVEL_FILTER_LABEL; ?></strong>
                          <select id="log_level_filter" class="graph_select">
                            <option value=""><?php echo TEXT_LOGS_LEVEL_FILTER_ALL; ?></option>
                            <option value="DEBUG">DEBUG</option>
                            <option value="INFO">INFO</option>
                            <option value="WARNING">WARNING</option>
                            <option value="ERROR">ERROR</option>
                          </select>
                        </label>
                      </div>
                      
                      <div class="control_group">
                        <label for="log_project_filter"><strong><?php echo TEXT_REGISTRY_PROJECT_FILTER_LABEL; ?></strong>
                          <select id="log_project_filter" class="graph_select">
                            <option value=""><?php echo TEXT_REGISTRY_PROJECT_FILTER_ALL; ?></option>
                            <?php foreach ($available_projects as $project) { ?>
                              <option value="<?php echo htmlspecialchars($project); ?>"><?php echo htmlspecialchars($project); ?></option>
                            <?php } ?>
                          </select>
                        </label>
                      </div>
                      
                      <div class="control_group" style="align-self: flex-end;">
                        <button id="log_refresh_btn" class="button"><?php echo TEXT_LOGS_BUTTON_REFRESH; ?></button>
                        <button id="log_clear_btn" class="button" style="background: #f44336; color: #fff;"><?php echo TEXT_LOGS_BUTTON_DELETE; ?></button>
                      </div>
                    </div>
                    
                    <!-- Log-Stats //-->
                    <div id="log_stats" style="display: none; margin: 20px 0; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                      <strong><?php echo TEXT_LOGS_STATS_TITLE; ?></strong>
                      <span id="log_total_entries">0</span> <?php echo TEXT_LOGS_STATS_ENTRIES; ?>
                      · <span id="log_filtered_count">0</span> <?php echo TEXT_LOGS_STATS_DISPLAYED; ?>
                      · <?php echo TEXT_LOGS_STATS_SIZE; ?> <span id="log_file_size">0</span> KB
                    </div>
                    
                    <!-- Loading //-->
                    <div id="log_loading" style="text-align: center; padding: 40px;">
                      <div style="font-size: 24px; color: #AF417E;">⏳</div>
                      <div style="margin-top: 10px; color: #666;"><?php echo TEXT_LOGS_LOADING; ?></div>
                    </div>
                    
                    <!-- Log-Liste //-->
                    <div id="log_list" style="display: none;"></div>
                    
                    <!-- No Logs //-->
                    <div id="log_no_logs" style="display: none; text-align: center; padding: 40px; color: #999;">
                      <div style="font-size: 48px;">📄</div>
                      <div style="margin-top: 10px;"><?php echo TEXT_LOGS_NO_LOGS_TITLE; ?></div>
                      <div style="margin-top: 5px; font-size: 0.9em;"><?php echo TEXT_LOGS_NO_LOGS_INFO; ?></div>
                    </div>
                    
                    <!-- Info-Box //-->
                    <div style="margin-top: 30px;">
                      <h3><?php echo TEXT_LOGS_INFO_TITLE; ?></h3>
                      <div class="dashboard_info_box info">
                        <strong><?php echo TEXT_LOGS_INFO_WHAT_LOGGED; ?></strong><br>
                        <?php echo TEXT_LOGS_INFO_WHAT_LOGGED_1; ?><br>
                        <?php echo TEXT_LOGS_INFO_WHAT_LOGGED_2; ?><br>
                        <?php echo TEXT_LOGS_INFO_WHAT_LOGGED_3; ?><br>
                        <?php echo TEXT_LOGS_INFO_WHAT_LOGGED_4; ?><br><br>
                        <strong><?php echo TEXT_LOGS_INFO_LEVEL_TITLE; ?></strong><br>
                        <?php echo TEXT_LOGS_INFO_LEVEL_DEBUG; ?><br>
                        <?php echo TEXT_LOGS_INFO_LEVEL_INFO; ?><br>
                        <?php echo TEXT_LOGS_INFO_LEVEL_WARNING; ?><br>
                        <?php echo TEXT_LOGS_INFO_LEVEL_ERROR; ?><br><br>
                        <?php echo TEXT_LOGS_INFO_HINT; ?>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- end tab-logs //-->
                 
                <!-- Tab: Dokumentation
                     Vollständige Dokumentation mit JavaScript-Accordion
                     
                     9 Abschnitte:
                     1. Neue Bibliothek hinzufügen + validieren
                     2. Integration in eigene Projekte
                     3. API-Funktionen
                     4. Cache-Management
                     5. Troubleshooting
                     6. Best Practices
                     7. System-Überblick
                     8. Graph-Analyse
                     9. Registry-Browser
                     
                     Accordion ermöglicht übersichtliche Navigation.
                     JavaScript in includes/extra/javascript/bx_dependency_resolver_admin.php
                //-->
                <div id="tab-docs">
                  <div class="main" style="padding: 20px;">
                    <h2><?php echo TEXT_DOCS_TAB_TITLE; ?></h2>
                    <p><?php echo TEXT_DOCS_TAB_SUBTITLE; ?></p>
                    
                    <!-- Accordion-Controls //-->
                    <div style="margin: 20px 0; text-align: right;">
                      <button id="docs_expand_all" class="button" style="margin-right: 5px;"><?php echo TEXT_DOCS_EXPAND_ALL; ?></button>
                      <button id="docs_collapse_all" class="button"><?php echo TEXT_DOCS_COLLAPSE_ALL; ?></button>
                    </div>
                    
                    <!-- Dokumentations-Accordion //-->
                    <div class="docs_accordion">
                      
                      <!-- Section 1: Neue Bibliothek hinzufügen //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION1_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION1_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 2: Integration //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION2_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION2_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 3: API-Funktionen //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION3_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION3_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 4: Cache-Management //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION4_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION4_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 5: Troubleshooting //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION5_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION5_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 6: Best Practices //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION6_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION6_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 7: System-Überblick //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION7_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION7_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 8: Graph-Analyse //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION8_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION8_CONTENT; ?>
                        </div>
                      </div>
                      
                      <!-- Section 9: Registry-Browser //-->
                      <div class="docs_section">
                        <div class="docs_header">
                          <span class="docs_icon">▶</span>
                          <h3><?php echo TEXT_DOCS_SECTION9_TITLE; ?></h3>
                        </div>
                        <div class="docs_content">
                          <?php echo TEXT_DOCS_SECTION9_CONTENT; ?>
                        </div>
                      </div>
                      
                    </div><!-- end docs_accordion //-->
                    
                  </div>
                </div>
                <!-- end tab-docs //-->

              </div>
            </div>

          </td>
          <!-- Rechte Sidebar: Kontext-abhängige Informationen
               
               Zeigt je nach aktiver Action zusätzliche Details:
               
               - action=validation:
                 * Validierungs-Ergebnis-Box mit Status-Übersicht
                 * Detaillierte Konflikt-Liste (expandable)
                 * Transitive Dependency Warnings (expandable)
                 
               - action=next_action:
                 * (Aktuell leer - für zukünftige Features reserviert)
                 
               - default:
                 * System-Info Box mit:
                   - Version
                   - Cache-Pfad
                   - Basis-Pfad
                   - Cache-Lifetime
               
               Hinweis: In erster Implementation wurde "rechte Sidebar für Graph-Export"
               bewusst ausgelassen - Export-Funktionen sind direkt im Graph-Tab integriert.
          //-->
          <td class="boxRight test_results" style="width: 30%;">
<?php
  $heading  = array();
  $contents = array();

  switch ($action) {
    case 'validation':
      $heading[]  = array('text' => '<strong>' . TEXT_SIDEBAR_VALIDATION_RESULT_TITLE . '</strong>');
      $results_text = '';
      if ($validation_results !== null) {
        $results_text .= '<div class="validation_result_box '.($validation_results['valid'] ? 'valid' : 'invalid').'">
          <h3>'.TEXT_SIDEBAR_VALIDATION_RESULT_TITLE.'</h3>
          <ul class="validation_results">
            <li><strong>'.TEXT_SIDEBAR_VALIDATION_PROJECTS_CHECKED.'</strong>'.$validation_results['projects_checked'].'</li>
            <li><strong>'.TEXT_SIDEBAR_VALIDATION_CONFLICTS.'</strong> '.count($validation_results['conflicts']).'</li>
            <li><strong>'.TEXT_SIDEBAR_VALIDATION_TRANSITIVE_WARNINGS.'</strong> '.count($validation_results['transitive_warnings']).'</li>
            <li><strong>'.TEXT_SIDEBAR_VALIDATION_STATUS.'</strong> 
            ' . (($validation_results['valid'] && empty($validation_results['transitive_warnings'])) 
              ? '<span style="color: #4caf50; font-weight: bold;">'.TEXT_SIDEBAR_VALIDATION_STATUS_VALID.'</span>' 
              : ($validation_results['valid'] 
                ? '<span style="color: #ff9800; font-weight: bold;">'.TEXT_SIDEBAR_VALIDATION_STATUS_VALID_WITH_WARNINGS.'</span>' 
                : '<span style="color: #f44336; font-weight: bold;">'.TEXT_SIDEBAR_VALIDATION_STATUS_CONFLICTS_FOUND.'</span>')) . '
            </li>
          </ul>
        </div>';
      
        $contents[] = array('text' => $results_text);

        // Konflikte Details
        if (!empty($validation_results['conflicts'])) {
          $conflicts_text = '<div class="validation_detail_box conflicts">
            <h4>'.TEXT_SIDEBAR_CONFLICTS_TITLE.'</h4>
            <div class="validation_items">';
          foreach ($validation_results['conflicts'] as $conflict) {
            // Projekt-Name: Nutze 'project' (für project_not_found etc.) oder 'required_by' (für Versions-Konflikte)
            $project_display = isset($conflict['project']) ? $conflict['project'] 
                             : (isset($conflict['required_by']) ? $conflict['required_by'] : 'Unknown');
            
            $conflicts_text .= '<div class="validation_item">
                  <div class="item_header">
                    <span class="item_badge">'.htmlspecialchars($conflict['type']).'</span>
                    <strong>'.htmlspecialchars($project_display).'</strong>
                  </div>
                  <div class="item_message">'.strip_tags($conflict['message'], '<br>').'</div>
                </div>';
          } // foreach conflicts
          $conflicts_text .= '</div>
          </div>';
          $contents[] = array('text' => $conflicts_text);
        } // if conflicts

        // Warnungen Details
        if (!empty($validation_results['transitive_warnings'])) {
          $warnings_text = '<div class="validation_detail_box warnings">
            <h4>'.TEXT_SIDEBAR_WARNINGS_TITLE.'</h4>
            <div class="validation_items">';
          foreach ($validation_results['transitive_warnings'] as $warning) {
            $warnings_text .= '<div class="validation_item">
                  <div class="item_header">
                    <strong>'.htmlspecialchars($warning['package']).'</strong>
                    <span class="item_badge secondary">'.TEXT_SIDEBAR_WARNINGS_REQUIRES_BADGE.'</span>
                  </div>
                  <div class="item_requirement">'.htmlspecialchars($warning['requires']).' <code>'.htmlspecialchars($warning['constraint']).'</code></div>
                  <div class="item_loaded">'.TEXT_SIDEBAR_WARNINGS_LOADED_PREFIX.' <strong>'.$warning['loaded_version'].'</strong> '.TEXT_SIDEBAR_WARNINGS_LOADED_BY.' '.htmlspecialchars($warning['loaded_by']).'</div>
                </div>';
          } // foreach warnings
          $warnings_text .= '</div>
          </div>';
          $contents[] = array('text' => $warnings_text);
        } // if warnings
        
      } else {
        $contents[] = array('text' => '<div class="validation_result_box info">
          <h3>'.TEXT_SIDEBAR_NO_RESULTS_TITLE.'</h3>
          <p>' . TEXT_VALIDATION_NO_RESULTS . '</p>
          <p style="color: #666; font-size: 0.9em;">' . TEXT_VALIDATION_NO_RESULTS_HINT . '</p>
        </div>');
      } // if $validation_results !== null

      break;
    case 'next_action':
      // Reserve for future features
      break;
    default:
      $heading[]  = array('text' => '<strong>'.TEXT_SIDEBAR_SYSTEM_INFO_TITLE.'</strong>');
      $contents[] = array('text' => '<div class="validation_result_box info">
        <h3>'.TEXT_SIDEBAR_SYSTEM_INFO_MODULE_TITLE.'</h3>
        <ul class="validation_results">
          <li><strong>'.TEXT_SIDEBAR_SYSTEM_INFO_VERSION.'</strong> 1.0</li>
          <li><strong>'.TEXT_SIDEBAR_SYSTEM_INFO_CACHE_PATH.'</strong><br><small>cache/bx_dependency_resolver/</small></li>
          <li><strong>'.TEXT_SIDEBAR_SYSTEM_INFO_BASE_PATH.'</strong><br><small>includes/external/bx_composer_libs/</small></li>
          <li><strong>'.TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME.'</strong> '.TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME_VALUE.'</li>
        </ul>
      </div>');
      break;
  }

  if ( (xtc_not_null($heading)) && (xtc_not_null($contents)) ) {
    $box = new box;
    echo $box->infoBox($heading, $contents);
  }
?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
<!-- body_eof //-->
<!-- footer //-->
<?php require(DIR_WS_INCLUDES.'footer.php'); ?>
<!-- footer_eof //-->

</body>
</html>
<?php require(DIR_WS_INCLUDES.'application_bottom.php'); ?>