<?php
/**
 * BX Dependency Resolver - Deutsche Sprachdatei (Admin)
 * 
 * Enthält alle deutschen Texte für die Admin-UI und JavaScript-Funktionen.
 * 
 * @package    BX_Tools
 * @subpackage DependencyManagement
 * @version    1.0
 * @author     benax
 * @since      2026-01-26
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');


// Server-seitige Konstanten für Admin-Actions
define('TEXT_ERROR_LOG_SEMVER_NOT_AVAILABLE', 'BX Dependency Resolver: modified_semver nicht verfügbar - ');
define('TEXT_ERROR_NO_PROJECT_SELECTED', 'Bitte wählen Sie mindestens ein Projekt aus.');
define('TEXT_VALIDATION_SUCCESS', 'Validierung erfolgreich: %d Projekt(e) geprüft - Keine Konflikte gefunden! ✓');
define('TEXT_VALIDATION_WITH_WARNINGS', 'Validierung abgeschlossen: %d Projekt(e) geprüft - %d Warnung(en) gefunden');
define('TEXT_VALIDATION_FAILED', 'Validierung fehlgeschlagen: %d Konflikt(e) gefunden!');
define('TEXT_VALIDATION_ERROR', 'Fehler bei der Validierung: ');
define('TEXT_ERROR_NO_PROJECT_PROVIDED', 'Kein Projekt angegeben');
define('TEXT_ERROR_COMPOSER_LOCK_NOT_FOUND', 'composer.lock nicht gefunden');
define('TEXT_ERROR_INVALID_COMPOSER_LOCK', 'Ungültige composer.lock');
define('TEXT_CACHE_DELETED_SUCCESS', 'Cache erfolgreich gelöscht');
define('TEXT_CACHE_DELETE_FAILED', 'Cache-Datei konnte nicht gelöscht werden');
define('TEXT_CACHE_NOT_FOUND', 'Kein Cache vorhanden');
define('TEXT_CACHE_REBUILT_SUCCESS', 'Cache erfolgreich neu aufgebaut');
define('TEXT_CACHE_CREATED_EMPTY', 'Cache erstellt (keine Packages gefunden)');
define('TEXT_LOGS_DELETED_SUCCESS', 'Logs erfolgreich gelöscht');
define('TEXT_LOGS_DELETE_FAILED', 'Log-Datei konnte nicht gelöscht werden');
define('TEXT_LOGS_NOT_FOUND', 'Keine Logs vorhanden');
define('TEXT_EXPORT_DOT_TITLE', 'Export als Graphviz DOT für professionelle Visualisierung');
define('TEXT_EXPORT_MERMAID_TITLE', 'Export als Mermaid für GitHub/Markdown');
define('TEXT_EXPORT_JSON_TITLE', 'Export als JSON für APIs und JavaScript');
define('TEXT_VALIDATION_NO_RESULTS', 'Keine Validierungs-Ergebnisse vorhanden.');
define('TEXT_VALIDATION_NO_RESULTS_HINT', 'Wählen Sie im Tab "Validierung" Projekte aus und starten Sie die Validierung.');

// UI-Texte
define('TEXT_PAGE_TITLE', 'BX Dependency Resolver');
define('TEXT_PAGE_SUBTITLE', 'Intelligente Verwaltung isolierter Composer-Bibliotheken');
define('TEXT_PAGE_SUBTITLE_FULL', 'Intelligente Verwaltung isolierter Composer-Bibliotheken für modified eCommerce');
define('TEXT_TAB_DASHBOARD', 'Dashboard');
define('TEXT_TAB_VALIDATION', 'Validierung');
define('TEXT_TAB_GRAPH', 'Dependency Graph');
define('TEXT_TAB_REGISTRY', 'Registry-Browser');
define('TEXT_TAB_CACHE', 'Cache-Management');
define('TEXT_TAB_LOGS', 'Logs');
define('TEXT_TAB_DOCS', 'Dokumentation');
define('TEXT_DASHBOARD_OVERVIEW', 'Übersicht über alle Composer-Projekte und Package-Dependencies');
define('TEXT_STAT_AVAILABLE_PROJECTS', 'Verfügbare Projekte');
define('TEXT_STAT_UNIQUE_PACKAGES', 'Unique Packages');
define('TEXT_STAT_MULTIPLE_VERSIONS', 'Mehrfach-Versionen');
define('TEXT_CACHE_STATUS_TITLE', 'Cache-Status');
define('TEXT_CACHE_ACTIVE', '✓ Cache aktiv');
define('TEXT_CACHE_AGE', 'Alter');
define('TEXT_CACHE_SIZE', 'Größe');
define('TEXT_CACHE_LIFETIME', 'Lifetime');
define('TEXT_CACHE_NOT_AVAILABLE', '⚠ Kein Cache vorhanden');
define('TEXT_CACHE_AUTO_CREATE', 'Der Cache wird beim nächsten Zugriff automatisch erstellt.');
define('TEXT_AVAILABLE_PROJECTS_TITLE', 'Verfügbare Projekte');
define('TEXT_PROJECT_LOADED_BADGE', '✓ geladen');
define('TEXT_PROJECT_PACKAGES', 'Packages');
define('TEXT_PROJECT_AUTOLOAD_AVAILABLE', 'autoload.php vorhanden');
define('TEXT_QUICK_ACCESS_TITLE', 'Schnellzugriffe');
define('TEXT_QUICK_ACCESS_VALIDATION', 'Validierung starten');
define('TEXT_QUICK_ACCESS_CACHE', 'Cache verwalten');
define('TEXT_QUICK_ACCESS_REGISTRY', 'Registry durchsuchen');
define('TEXT_QUICK_ACCESS_DOCS', 'Dokumentation');

// Validierungs-Tab
define('TEXT_VALIDATION_TAB_TITLE', 'Projekt-Validierung');
define('TEXT_VALIDATION_TAB_DESCRIPTION', 'Wählen Sie die zu validierenden Projekte aus.<br>Das System prüft auf Konflikte zwischen Package-Versionen und transitive Dependencies ohne sie zu laden (Smoke-Test).');
define('TEXT_VALIDATION_AVAILABLE_PROJECTS', 'Verfügbare Projekte');
define('TEXT_VALIDATION_NO_PROJECTS_FOUND', 'Keine Projekte gefunden in:');
define('TEXT_VALIDATION_START_BUTTON', 'Validierung starten');
define('TEXT_VALIDATION_RESET_BUTTON', 'Zurücksetzen');
define('TEXT_VALIDATION_SIMULATE_BUTTON', 'Simulation Fehlermeldungen');

// Graph-Tab
define('TEXT_GRAPH_TAB_TITLE', 'Dependency Graph');
define('TEXT_GRAPH_TAB_DESCRIPTION', 'Visualisierung der Package-Abhängigkeiten als interaktiver Graph');
define('TEXT_GRAPH_SELECT_PROJECT_LABEL', 'Projekt auswählen:');
define('TEXT_GRAPH_SELECT_PROJECT_OPTION', '-- Projekt wählen --');
define('TEXT_GRAPH_SHOW_TRANSITIVE', 'Transitive Dependencies anzeigen');
define('TEXT_GRAPH_LAYOUT_LABEL', 'Layout:');
define('TEXT_GRAPH_LAYOUT_HIERARCHICAL', 'Hierarchisch');
define('TEXT_GRAPH_LAYOUT_FORCE', 'Force-Directed');
define('TEXT_GRAPH_GENERATE_BUTTON', 'Graph generieren');

// Graph Export
define('TEXT_GRAPH_EXPORT_TITLE', '📥 Graph Export');
define('TEXT_GRAPH_EXPORT_DESCRIPTION', 'Exportieren Sie den Dependency-Graph in verschiedenen Formaten für Dokumentation und Visualisierung.');
define('TEXT_GRAPH_EXPORT_TYPE_LABEL', 'Graph-Typ:');
define('TEXT_GRAPH_EXPORT_TYPE_PROJECT', 'Project-Level (Projekt-Dependencies)');
define('TEXT_GRAPH_EXPORT_TYPE_PACKAGE', 'Package-Level (Package-Usage)');
define('TEXT_GRAPH_EXPORT_VERSIONS', 'Versionen einschließen');
define('TEXT_GRAPH_EXPORT_HINT', 'ℹ️ Hinweis:');

// Graph Display
define('TEXT_GRAPH_NODES', 'Nodes');
define('TEXT_GRAPH_EDGES', 'Edges');
define('TEXT_GRAPH_LEGEND_TITLE', 'Legende:');
define('TEXT_GRAPH_LEGEND_ROOT', 'Root-Projekt');
define('TEXT_GRAPH_LEGEND_DIRECT', 'Direkte Dependency');
define('TEXT_GRAPH_LEGEND_TRANSITIVE', 'Transitive Dependency');
define('TEXT_GRAPH_LEGEND_RELATIONSHIP', 'Abhängigkeit');
define('TEXT_GRAPH_LOADING', 'Graph wird generiert...');
define('TEXT_GRAPH_INFO_SELECT', 'Wählen Sie ein Projekt aus, um den Dependency-Graph zu visualisieren.');
define('TEXT_GRAPH_INFO_DESCRIPTION', 'Der Graph zeigt alle Package-Abhängigkeiten und deren Beziehungen.');

// Registry-Browser Tab
define('TEXT_REGISTRY_TAB_TITLE', 'Registry-Browser');
define('TEXT_REGISTRY_TAB_DESCRIPTION', 'Durchsuchen Sie alle registrierten Packages aus allen Projekten');
define('TEXT_REGISTRY_SEARCH_LABEL', 'Suche:');
define('TEXT_REGISTRY_SEARCH_PLACEHOLDER', 'Package-Name eingeben...');
define('TEXT_REGISTRY_PROJECT_FILTER_LABEL', 'Projekt-Filter:');
define('TEXT_REGISTRY_PROJECT_FILTER_ALL', '-- Alle Projekte --');
define('TEXT_REGISTRY_SORT_LABEL', 'Sortierung:');
define('TEXT_REGISTRY_SORT_NAME', 'Name (A-Z)');
define('TEXT_REGISTRY_SORT_USAGE', 'Verwendungen');
define('TEXT_REGISTRY_SORT_VERSIONS', 'Versionen');
define('TEXT_REGISTRY_SHOW_DUPLICATES', 'Nur Mehrfach-Versionen');

// Registry Stats und Display
define('TEXT_REGISTRY_STATS_TITLE', 'Registry-Statistiken:');
define('TEXT_REGISTRY_STATS_PACKAGES', 'Packages');
define('TEXT_REGISTRY_STATS_DISPLAYED', 'angezeigt');
define('TEXT_REGISTRY_STATS_MULTIPLE_VERSIONS', 'mit mehreren Versionen');
define('TEXT_REGISTRY_LOADING', 'Lade Package-Registry...');
define('TEXT_REGISTRY_NO_RESULTS', 'Keine Packages gefunden');

// Cache-Management Tab
define('TEXT_CACHE_TAB_TITLE', 'Cache-Management');
define('TEXT_CACHE_TAB_DESCRIPTION', 'Verwalten Sie den Package-Registry Cache');
define('TEXT_CACHE_STATUS_LABEL_AGE', '⏰ Alter:');
define('TEXT_CACHE_STATUS_LABEL_SIZE', '💾 Größe:');
define('TEXT_CACHE_STATUS_LABEL_CREATED', '📅 Erstellt:');
define('TEXT_CACHE_STATUS_LABEL_LIFETIME', '⌛ Lifetime:');
define('TEXT_CACHE_STATUS_LABEL_STATUS', '✅ Status:');
define('TEXT_CACHE_STATUS_MINUTES', 'Minuten');
define('TEXT_CACHE_STATUS_ACTIVE', 'Aktiv');
define('TEXT_CACHE_NOT_CREATED', 'Der Cache wurde noch nicht erstellt oder wurde gelöscht.');
define('TEXT_CACHE_ACTIONS_TITLE', 'Aktionen');
define('TEXT_CACHE_BUTTON_DELETE', '🗑️ Cache löschen');
define('TEXT_CACHE_BUTTON_REBUILD', '🔄 Cache neu aufbauen');
define('TEXT_CACHE_BUTTON_CREATE', '➕ Cache erstellen');
define('TEXT_CACHE_INFO_TITLE', 'ℹ️ Information');
define('TEXT_CACHE_INFO_WHAT_IS', 'Was ist der Cache?');
define('TEXT_CACHE_INFO_WHAT_IS_TEXT', 'Der Package-Registry Cache speichert alle Informationen über verfügbare Packages aus allen Projekten.<br>Dies beschleunigt den Zugriff erheblich, da nicht jedes Mal alle composer.lock Dateien gelesen werden müssen.');
define('TEXT_CACHE_INFO_WHEN_DELETE', 'Wann sollte der Cache gelöscht werden?');
define('TEXT_CACHE_INFO_WHEN_DELETE_1', '• Nach Installation neuer Packages');
define('TEXT_CACHE_INFO_WHEN_DELETE_2', '• Nach Update von Package-Versionen');
define('TEXT_CACHE_INFO_WHEN_DELETE_3', '• Bei Problemen mit der Package-Anzeige');
define('TEXT_CACHE_INFO_WHEN_DELETE_4', '• Der Cache wird automatisch nach 60 Minuten neu aufgebaut');

// Logs Tab
define('TEXT_LOGS_TAB_TITLE', 'Logs');
define('TEXT_LOGS_TAB_DESCRIPTION', 'System-Logs und Debug-Informationen des BX Dependency Resolver');
define('TEXT_LOGS_LEVEL_FILTER_LABEL', 'Level-Filter:');
define('TEXT_LOGS_LEVEL_FILTER_ALL', '-- Alle Level --');
define('TEXT_LOGS_BUTTON_REFRESH', '🔄 Aktualisieren');
define('TEXT_LOGS_BUTTON_DELETE', '🗑️ Logs löschen');
define('TEXT_LOGS_STATS_TITLE', 'Log-Statistiken:');
define('TEXT_LOGS_STATS_ENTRIES', 'Einträge');
define('TEXT_LOGS_STATS_DISPLAYED', 'angezeigt');
define('TEXT_LOGS_STATS_SIZE', 'Größe:');
define('TEXT_LOGS_LOADING', 'Lade Logs...');
define('TEXT_LOGS_NO_LOGS_TITLE', 'Keine Logs vorhanden');
define('TEXT_LOGS_NO_LOGS_INFO', 'Logs werden automatisch erstellt sobald das System verwendet wird.');
define('TEXT_LOGS_INFO_TITLE', 'ℹ️ Information');
define('TEXT_LOGS_INFO_WHAT_LOGGED', 'Was wird geloggt?');
define('TEXT_LOGS_INFO_WHAT_LOGGED_1', '• Package-Lade-Vorgänge (requireSingle, requireMultiple)');
define('TEXT_LOGS_INFO_WHAT_LOGGED_2', '• Validierungs-Ergebnisse');
define('TEXT_LOGS_INFO_WHAT_LOGGED_3', '• Cache-Operationen (Erstellen, Laden, Invalidierung)');
define('TEXT_LOGS_INFO_WHAT_LOGGED_4', '• Fehler und Warnungen bei Package-Konflikten');
define('TEXT_LOGS_INFO_LEVEL_TITLE', 'Log-Level:');
define('TEXT_LOGS_INFO_LEVEL_DEBUG', '• <span style="color: #999;"><strong>DEBUG</strong></span> - Detaillierte Entwickler-Informationen');
define('TEXT_LOGS_INFO_LEVEL_INFO', '• <span style="color: #2196f3;"><strong>INFO</strong></span> - Allgemeine Informationen');
define('TEXT_LOGS_INFO_LEVEL_WARNING', '• <span style="color: #ff9800;"><strong>WARNING</strong></span> - Warnungen (z.B. transitive Konflikte)');
define('TEXT_LOGS_INFO_LEVEL_ERROR', '• <span style="color: #f44336;"><strong>ERROR</strong></span> - Fehler die Funktionalität beeinträchtigen');
define('TEXT_LOGS_INFO_HINT', '<strong>Hinweis:</strong> Die Anzeige zeigt die letzten 100 Log-Einträge. Ältere Einträge bleiben in der Log-Datei gespeichert.');

// JavaScript-Konstanten für Client-seitige Meldungen
$bx_dependency_resolver_js_lang = [
    // Graph-Fehler
    'ERROR_INVALID_SERVER_RESPONSE' => 'Ungültige Antwort vom Server',
    'ERROR_GRAPH_DATA_LOADING' => 'Fehler beim Laden der Graph-Daten',
    'ERROR_VIS_JS_NOT_LOADED' => 'vis.js Bibliothek nicht geladen',
    'ERROR_VIS_JS_INSTRUCTIONS' => 'Bitte fügen Sie die vis.js Bibliothek ein:',
    
    // Graph-Labels
    'GRAPH_TITLE_PREFIX' => 'Dependency Graph: ',
    'GRAPH_NODE_PACKAGE' => 'Package: ',
    'GRAPH_CONFIRM_OPEN_URL' => 'Möchten Sie die Projekt-URL öffnen?',
    'GRAPH_ALERT_VIEW_FOR' => 'Graph-Ansicht für ',
    
    // Registry-Fehler
    'ERROR_HTTP_STATUS' => 'HTTP ',
    'ERROR_INVALID_DATA' => 'Ungültige Daten vom Server',
    'ERROR_REGISTRY_LOADING' => 'Fehler beim Laden',
    'BUTTON_RELOAD_PAGE' => 'Seite neu laden',
    'ERROR_RENDER' => 'Fehler beim Rendern: ',
    
    // Cache-Management
    'CONFIRM_CLEAR_CACHE' => 'Möchten Sie den Cache wirklich löschen?',
    'CACHE_CLEARING' => 'Lösche Cache...',
    'CACHE_BUILDING' => 'Baue Cache auf...',
    'CACHE_DELETE_BUTTON' => 'Cache löschen',
    'CACHE_REBUILD_BUTTON' => 'Cache neu aufbauen',
    'CACHE_PACKAGES_SUFFIX' => ' Packages)',
    'ERROR_PREFIX' => 'Fehler: ',
    
    // Logs-Management
    'CONFIRM_CLEAR_LOGS' => 'Möchten Sie alle Logs wirklich löschen?\n\nDieser Vorgang kann nicht rückgängig gemacht werden.',
    'LOGS_CLEARING' => 'Lösche...',
    'LOGS_DELETE_BUTTON' => 'Logs löschen',
    'SUCCESS_PREFIX' => '✅ ',
    'ERROR_LOGS_LOADING' => 'Fehler beim Laden: ',
    
    // Export-Meldungen
    'EXPORT_DOT_INFO' => 'DOT-Datei wird heruntergeladen. Visualisieren Sie den Graph mit Graphviz (https://graphviz.org) oder online mit GraphvizOnline.',
    'EXPORT_MERMAID_INFO' => 'Mermaid-Datei wird heruntergeladen. Fügen Sie den Inhalt in GitHub/GitLab Markdown ein oder nutzen Sie https://mermaid.live',
    'EXPORT_JSON_INFO' => 'JSON-Datei wird heruntergeladen. Nutzen Sie die Daten für APIs, Custom-Visualisierungen oder weitere Analysen.',
    'EXPORT_STARTING' => 'Export wird gestartet...',
];

// Sidebar - Validierungs-Ergebnis  
define('TEXT_SIDEBAR_VALIDATION_RESULT_TITLE', 'Validierungs-Ergebnis');
define('TEXT_SIDEBAR_VALIDATION_PROJECTS_CHECKED', 'Geprüfte Projekte:');
define('TEXT_SIDEBAR_VALIDATION_CONFLICTS', 'Konflikte:');
define('TEXT_SIDEBAR_VALIDATION_TRANSITIVE_WARNINGS', 'Transitive Warnungen:');
define('TEXT_SIDEBAR_VALIDATION_STATUS', 'Status:');
define('TEXT_SIDEBAR_VALIDATION_STATUS_VALID', '✓ VALID');
define('TEXT_SIDEBAR_VALIDATION_STATUS_VALID_WITH_WARNINGS', '⚠ VALID MIT WARNUNGEN');
define('TEXT_SIDEBAR_VALIDATION_STATUS_CONFLICTS_FOUND', '✗ KONFLIKTE GEFUNDEN');

// Sidebar - Konflikt Details
define('TEXT_SIDEBAR_CONFLICTS_TITLE', '🚫 Konflikte');

// Sidebar - Warnungen Details  
define('TEXT_SIDEBAR_WARNINGS_TITLE', '⚠ Transitive Dependency Warnungen');
define('TEXT_SIDEBAR_WARNINGS_REQUIRES_BADGE', 'benötigt');
define('TEXT_SIDEBAR_WARNINGS_LOADED_PREFIX', 'Geladen:');
define('TEXT_SIDEBAR_WARNINGS_LOADED_BY', 'von');

// Sidebar - No Results
define('TEXT_SIDEBAR_NO_RESULTS_TITLE', 'Information');

// Sidebar - System Info
define('TEXT_SIDEBAR_SYSTEM_INFO_TITLE', 'System-Info');
define('TEXT_SIDEBAR_SYSTEM_INFO_MODULE_TITLE', 'BX Dependency Resolver');
define('TEXT_SIDEBAR_SYSTEM_INFO_VERSION', 'Version:');
define('TEXT_SIDEBAR_SYSTEM_INFO_CACHE_PATH', 'Cache-Pfad:');
define('TEXT_SIDEBAR_SYSTEM_INFO_BASE_PATH', 'Basis-Pfad:');
define('TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME', 'Cache-Lifetime:');
define('TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME_VALUE', '60 Minuten');

// Dokumentation Tab
define('TEXT_DOCS_TAB_TITLE', 'Dokumentation');
define('TEXT_DOCS_TAB_SUBTITLE', 'Vollständige Anleitung für die Verwendung des BX Dependency Resolver');
define('TEXT_DOCS_EXPAND_ALL', 'Alle öffnen');
define('TEXT_DOCS_COLLAPSE_ALL', 'Alle schließen');

// Doku Abschnitt 1: Neue Bibliothek hinzufügen
define('TEXT_DOCS_SECTION1_TITLE', '1. Neue Bibliothek hinzufügen und validieren');
define('TEXT_DOCS_SECTION1_CONTENT', '
<h4>Workflow: Neue Composer-Bibliothek integrieren</h4>

<p><strong>Schritt 1: Projekt-Ordner erstellen</strong></p>
<p>Erstellen Sie einen neuen Ordner in <code>includes/external/bx_composer_libs/</code>:</p>
<pre><code>includes/external/bx_composer_libs/
├── modified_barcode/          <span style="color: #4caf50;">← NEU</span>
├── modified_etsy/
└── modified_tcpdf/</code></pre>

<p><strong>Schritt 2: Composer installieren</strong></p>
<p>Navigieren Sie in den neuen Ordner und führen Sie aus:</p>
<pre><code>cd includes/external/bx_composer_libs/modified_barcode
composer init
composer require picqer/php-barcode-generator</code></pre>

<p><strong>Schritt 3: Projekt-Struktur prüfen</strong></p>
<p>Nach der Installation sollte folgende Struktur vorhanden sein:</p>
<pre><code>modified_barcode/
├── composer.json      <span style="color: #4caf50;">✓ Erforderlich</span>
├── composer.lock      <span style="color: #4caf50;">✓ Erforderlich</span>
└── vendor/
    └── autoload.php   <span style="color: #4caf50;">✓ Erforderlich</span></code></pre>

<p><strong>Schritt 4: Validierung durchführen</strong></p>
<ol>
<li>Öffnen Sie <code>admin/bx_dependency_resolver_admin.php</code></li>
<li>Wechseln Sie zum Tab <strong>"Validierung"</strong></li>
<li>Wählen Sie <strong>alle Projekte</strong> aus (inkl. des neuen)</li>
<li>Klicken Sie auf <strong>"Validierung starten"</strong></li>
</ol>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>💡 Tipp:</strong> Die Validierung prüft auf Version-Konflikte <u>ohne</u> die Packages zu laden (Smoke-Test).
</div>

<p><strong>Mögliche Validierungs-Ergebnisse:</strong></p>
<ul>
<li><strong style="color: #4caf50;">✓ VALID</strong> - Keine Konflikte gefunden, alle Versionen kompatibel</li>
<li><strong style="color: #ff9800;">⚠ VALID MIT WARNUNGEN</strong> - Transitive Dependencies haben Warnings, aber kein Konflikt</li>
<li><strong style="color: #f44336;">✗ KONFLIKTE GEFUNDEN</strong> - Major-Versionen inkompatibel, erfordert Anpassung</li>
</ul>

<p><strong>Schritt 5: Konflikte beheben (falls nötig)</strong></p>
<p>Bei Konflikten haben Sie drei Optionen:</p>
<ol>
<li><strong>Version anpassen:</strong> <code>composer require package:^2.0</code> (statt ^3.0)</li>
<li><strong>Projekt-Isolation:</strong> Akzeptieren Sie den Konflikt, nutzen Sie unterschiedliche Versionen</li>
<li><strong>Dependency entfernen:</strong> Entfernen Sie das konfliktverursachende Package</li>
</ol>
');

// Doku Abschnitt 2: Integration in eigene Projekte
define('TEXT_DOCS_SECTION2_TITLE', '2. Bibliotheken in eigene Projekte integrieren');
define('TEXT_DOCS_SECTION2_CONTENT', '
<h4>Code-Beispiele: Packages in PHP laden</h4>

<p><strong>Beispiel 1: Einzelnes Projekt laden (require)</strong></p>
<pre><code>// Barcode-Generator laden
try {
    bx_dependency_resolver::require(\'modified_barcode\');
    
    // Jetzt können Sie die Klassen nutzen
    $generator = new Picqer\\Barcode\\BarcodeGeneratorPNG();
    $barcode = $generator->getBarcode(\'123456789\', $generator::TYPE_CODE_128);
    
    // Barcode als PNG ausgeben
    header(\'Content-Type: image/png\');
    echo $barcode;
    
} catch (BxDependencyException $e) {
    // Projekt nicht gefunden oder Konflikt
    error_log(\'Fehler: \' . $e->getMessage());
}
</code></pre>

<p><strong>Beispiel 2: Mehrere Projekte gleichzeitig (requireMultiple)</strong></p>
<pre><code>// Mehrere Projekte auf einmal laden
try {
    bx_dependency_resolver::requireMultiple([
        \'modified_barcode\',
        \'modified_qrcode\',
        \'modified_tcpdf\'
    ]);
    
    // Alle drei Projekte sind jetzt verfügbar
    $barcode = new Picqer\\Barcode\\BarcodeGeneratorPNG();
    $qrcode = new Endroid\\QrCode\\QrCode(\'https://example.com\');
    $pdf = new TCPDF();
    
} catch (BxDependencyException $e) {
    // Einer der Projekte fehlt oder Konflikt
    error_log(\'Fehler: \' . $e->getMessage());
}
</code></pre>

<p><strong>Beispiel 3: In modified-Modulen verwenden</strong></p>
<pre><code>// In einem modified-Modul (z.B. shipping/payment)
class barcode_shipping {
    function __construct() {
        // Lade benötigte Bibliothek
        try {
            require_once(DIR_FS_CATALOG . \'includes/classes/bx_dependency_resolver.php\');
            bx_dependency_resolver::require(\'modified_barcode\');
            $this->enabled = true;
        } catch (Exception $e) {
            $this->enabled = false;
            error_log(\'Barcode Modul: \' . $e->getMessage());
        }
    }
    
    function generate_label($order_id) {
        if (!$this->enabled) return false;
        
        $generator = new Picqer\\Barcode\\BarcodeGeneratorPNG();
        return $generator->getBarcode($order_id, $generator::TYPE_CODE_128);
    }
}
</code></pre>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>🔒 Wichtig:</strong> Jedes Projekt ist isoliert (eigenes vendor/) - physisch können mehrere Versionen existieren. Pro Request wird aber nur <strong>eine Version geladen</strong> (First-Come-First-Serve). Nachfolgende Projekte müssen damit kompatibel sein oder dürfen nicht gleichzeitig geladen werden.
</div>

<p><strong>Beispiel 4: Bedingte Lade-Strategie</strong></p>
<pre><code>// Prüfen ob Projekt verfügbar ist, bevor geladen wird
if (bx_dependency_resolver::isProjectAvailable(\'modified_barcode\')) {
    bx_dependency_resolver::require(\'modified_barcode\');
    $barcode_enabled = true;
} else {
    // Fallback-Lösung ohne Barcode
    $barcode_enabled = false;
}
</code></pre>
');

// Doku Abschnitt 3: API-Funktionen
define('TEXT_DOCS_SECTION3_TITLE', '3. Wichtige API-Funktionen der Klasse');
define('TEXT_DOCS_SECTION3_CONTENT', '
<h4>bx_dependency_resolver - Public API Referenz</h4>

<p><strong>require(string $project) : void</strong></p>
<p>Lädt ein einzelnes Projekt und dessen Autoloader.</p>
<pre><code>// Syntax
bx_dependency_resolver::require(\'project_name\');

// Beispiel
bx_dependency_resolver::require(\'modified_etsy\');

// Wirft Exception bei:
// - Projekt nicht gefunden
// - composer.lock fehlt
// - Version-Konflikt mit bereits geladenem Projekt
</code></pre>

<p><strong>requireMultiple(array $projects) : void</strong></p>
<p>Lädt mehrere Projekte gleichzeitig.</p>
<pre><code>// Syntax
bx_dependency_resolver::requireMultiple([\'project1\', \'project2\']);

// Beispiel
bx_dependency_resolver::requireMultiple([
    \'modified_barcode\',
    \'modified_tcpdf\'
]);

// Vorteil: Validiert alle Projekte VOR dem Laden
// Bei Konflikt wird KEINES geladen (Atomic-Operation)
</code></pre>

<p><strong>isProjectAvailable(string $project) : bool</strong></p>
<p>Prüft ob ein Projekt verfügbar ist.</p>
<pre><code>// Syntax
if (bx_dependency_resolver::isProjectAvailable(\'project_name\')) {
    // Projekt kann geladen werden
}

// Beispiel
if (bx_dependency_resolver::isProjectAvailable(\'modified_barcode\')) {
    bx_dependency_resolver::require(\'modified_barcode\');
} else {
    echo \'Barcode-Modul nicht installiert\';
}

// Prüft auf:
// - Ordner existiert
// - composer.lock vorhanden
// - vendor/autoload.php vorhanden
</code></pre>

<p><strong>getLoadedProjects() : array</strong></p>
<p>Gibt Array mit allen bereits geladenen Projekten zurück.</p>
<pre><code>// Syntax
$loaded = bx_dependency_resolver::getLoadedProjects();

// Beispiel
$loaded = bx_dependency_resolver::getLoadedProjects();
// Returns: [\'modified_etsy\', \'modified_tcpdf\']

if (in_array(\'modified_barcode\', $loaded)) {
    echo \'Barcode bereits geladen\';
}
</code></pre>

<p><strong>validateProjects(array $projects) : array</strong></p>
<p>Validiert Projekte auf Konflikte (Smoke-Test).</p>
<pre><code>// Syntax
$result = bx_dependency_resolver::validateProjects([\'project1\', \'project2\']);

// Beispiel
$result = bx_dependency_resolver::validateProjects([
    \'modified_barcode\',
    \'modified_etsy\'
]);

// Result-Struktur:
[
    \'valid\' => true,              // bool: Keine Konflikte?
    \'projects_checked\' => 2,      // int: Anzahl geprüfte Projekte
    \'conflicts\' => [],            // array: Konflikt-Details
    \'transitive_warnings\' => []  // array: Sub-Dependency Warnungen
]
</code></pre>

<p><strong>getRegistry() : array</strong></p>
<p>Gibt komplette Package-Registry zurück.</p>
<pre><code>// Syntax
$registry = bx_dependency_resolver::getRegistry();

// Returns: Array mit allen Packages aus allen Projekten
// Cache: 60 Minuten (auto-rebuild)
</code></pre>

<p><strong>exportDependencyGraphDOT(string $type, bool $versions) : string</strong></p>
<p>Exportiert Graph als Graphviz DOT-Format.</p>
<pre><code>// Syntax
$dot = bx_dependency_resolver::exportDependencyGraphDOT(\'project\', true);

// $type: \'project\' oder \'package\'
// $versions: true = Versionen im Label anzeigen

// Verwendung: Datei speichern und mit Graphviz rendern
file_put_contents(\'deps.dot\', $dot);
// Dann: dot -Tpng deps.dot -o deps.png
</code></pre>
');

// Doku Abschnitt 4: Cache-Management
define('TEXT_DOCS_SECTION4_TITLE', '4. Cache-Management verstehen');
define('TEXT_DOCS_SECTION4_CONTENT', '
<h4>Package-Registry Cache</h4>

<p><strong>Was ist der Cache?</strong></p>
<p>Der Cache speichert die komplette Package-Registry (alle composer.lock Daten) in einer JSON-Datei:</p>
<ul>
<li><strong>Datei:</strong> <code>cache/bx_dependency_resolver/registry.cache</code></li>
<li><strong>Format:</strong> JSON mit registry + project_index + expires</li>
<li><strong>Lifetime:</strong> 60 Minuten (3600 Sekunden)</li>
<li><strong>Größe:</strong> ~5-50 KB je nach Anzahl Packages</li>
</ul>

<p><strong>Vorteile des Caches:</strong></p>
<ul>
<li>⚡ <strong>Performance:</strong> 50-100x schneller als composer.lock parsen</li>
<li>📦 <strong>Konsistenz:</strong> Alle Projekte in einem Objekt</li>
<li>🔍 <strong>Schnelle Suche:</strong> Registry-Browser lädt sofort</li>
</ul>

<p><strong>Wann Cache löschen?</strong></p>
<ol>
<li><strong>Nach composer install/update:</strong> Neue Packages verfügbar</li>
<li><strong>Nach Version-Änderungen:</strong> composer.lock wurde geändert</li>
<li><strong>Bei Anzeige-Problemen:</strong> Registry zeigt falsche Daten</li>
<li><strong>Nach Projekt-Löschung:</strong> Projekt aus bx_composer_libs/ entfernt</li>
</ol>

<p><strong>Cache löschen (3 Methoden):</strong></p>

<p><strong>Methode 1: Backend (empfohlen)</strong></p>
<pre><code>1. Hilfsprogramme → BX Dependency Resolver → Tab "Cache-Management" öffnen
2. Button "🗑️ Cache löschen" klicken
3. Cache wird beim nächsten require() automatisch neu aufgebaut
</code></pre>

<p><strong>Methode 2: Manuell via FTP/SSH</strong></p>
<pre><code>// Datei löschen
rm cache/bx_dependency_resolver/registry.cache

// Oder Ordner leeren
rm -rf cache/bx_dependency_resolver/*
</code></pre>

<p><strong>Methode 3: Programmatisch</strong></p>
<pre><code>// Cache invalidieren im Code
$cache_file = DIR_FS_CATALOG . \'cache/bx_dependency_resolver/registry.cache\';
if (file_exists($cache_file)) {
    unlink($cache_file);
}

// Cache sofort neu aufbauen
bx_dependency_resolver::getRegistry(); // rebuilds cache
</code></pre>

<p><strong>Cache neu aufbauen (sofort):</strong></p>
<pre><code>1. Hilfsprogramme → BX Dependency Resolver → Tab "Cache-Management" öffnen
2. Button "🔄 Cache neu aufbauen" klicken
3. Registry wird sofort gescannt und Cache erstellt
</code></pre>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>⚙️ Automatik:</strong> Der Cache wird automatisch neu aufgebaut wenn er abgelaufen ist (>60 Min) oder fehlt.
</div>

<p><strong>Performance-Vergleich:</strong></p>
<pre><code>Ohne Cache:  ~150-300ms  (10 Projekte, je 50 Packages)
Mit Cache:   ~2-5ms      (50-100x schneller!)
</code></pre>
');

// Doku Abschnitt 5: Troubleshooting
define('TEXT_DOCS_SECTION5_TITLE', '5. Troubleshooting - Häufige Probleme lösen');
define('TEXT_DOCS_SECTION5_CONTENT', '
<h4>Fehlersuche und Lösungen</h4>

<p><strong>Problem 1: "Project not found"</strong></p>
<pre><code>// Fehlermeldung
BxProjectNotFoundException: Project \'modified_xyz\' not found in bx_composer_libs/

// Ursachen:
1. Ordner existiert nicht
2. Tippfehler im Projekt-Namen
3. Falscher Pfad

// Lösung:
- Prüfen: ls includes/external/bx_composer_libs/
- Projekt-Namen exakt verwenden (case-sensitive)
- composer.lock muss vorhanden sein
</code></pre>

<p><strong>Problem 2: "Version conflict detected"</strong></p>
<pre><code>// Fehlermeldung
BxVersionConflictException: Package \'guzzlehttp/guzzle\' version conflict:
Project \'modified_barcode\' requires version 7.5.0,
but version 7.8.1 is already loaded from \'modified_etsy\'

// Ursache:
Zwei Projekte benötigen inkompatible Major-Versionen desselben Packages.

// Lösungen:
Option 1: Version anpassen (empfohlen)
cd includes/external/bx_composer_libs/modified_barcode
composer require guzzlehttp/guzzle:^7.8

Option 2: Projekt-Isolation akzeptieren
// Beide Projekte NICHT gleichzeitig laden
// Nur eins davon pro Request nutzen

Option 3: Package aus einem Projekt entfernen
composer remove guzzlehttp/guzzle
// Wenn Package nicht direkt benötigt wird
</code></pre>

<p><strong>Problem 3: "Autoload file not found"</strong></p>
<pre><code>// Fehlermeldung
BxProjectNotFoundException: Autoload file not found for project \'modified_xyz\'

// Ursache:
composer install wurde nicht ausgeführt

// Lösung:
cd includes/external/bx_composer_libs/modified_xyz
composer install

// Oder falls composer.lock fehlt:
composer update
</code></pre>

<p><strong>Problem 4: Klasse nicht gefunden trotz require()</strong></p>
<pre><code>// Fehlermeldung
Fatal error: Class \'Picqer\\Barcode\\BarcodeGeneratorPNG\' not found

// Mögliche Ursachen:
1. Namespace falsch geschrieben
2. Package nicht in composer.json
3. Cache veraltet

// Debug-Schritte:
// 1. Prüfen ob Projekt geladen
$loaded = bx_dependency_resolver::getLoadedProjects();
var_dump($loaded); // Sollte \'modified_barcode\' enthalten

// 2. Autoload manuell prüfen
$autoload = DIR_FS_CATALOG . \'includes/external/bx_composer_libs/modified_barcode/vendor/autoload.php\';
var_dump(file_exists($autoload)); // Sollte true sein

// 3. Composer-Dateien prüfen
cat includes/external/bx_composer_libs/modified_barcode/composer.json
// Sollte "picqer/php-barcode-generator" enthalten
</code></pre>

<p><strong>Log-Auswertung nutzen:</strong></p>
<pre><code>// Hilfsprogramme → BX Dependency Resolver → Tab "Logs" öffnen
// Zeigt alle require()-Vorgänge, Fehler und Validierungen

// Log-Level:
[DEBUG]   - Detaillierte Lade-Vorgänge
[INFO]    - Package erfolgreich geladen
[WARNING] - Transitive Konflikte (nicht kritisch)
[ERROR]   - Kritische Fehler (Konflikt, nicht gefunden)

// Log-Datei direkt lesen:
tail -f cache/bx_dependency_resolver/dependency_resolver.log

// Beispiel-Eintrag:
[2026-01-26 10:30:45] [ERROR] [modified_barcode] Version conflict: guzzlehttp/guzzle...
</code></pre>

<p><strong>Problem 5: Registry zeigt veraltete Daten</strong></p>
<pre><code>// Symptom:
Registry-Browser zeigt gelöschtes Projekt oder alte Versionen

// Lösung:
Hilfsprogramme → BX Dependency Resolver → Tab "Cache-Management" → Button "🗑️ Cache löschen"
// Cache wird beim nächsten Zugriff neu aufgebaut
</code></pre>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>💡 Tipp:</strong> Aktivieren Sie DEBUG-Logging über das Systemmodul im Admin-Backend unter <strong>Module → System → BX Dependency Resolver</strong>.
</div>
');

// Doku Abschnitt 6: Best Practices
define('TEXT_DOCS_SECTION6_TITLE', '6. Best Practices für Modul-Entwickler');
define('TEXT_DOCS_SECTION6_CONTENT', '
<h4>Empfehlungen für professionelle Integration</h4>

<p><strong>1. Fehlerbehandlung implementieren</strong></p>
<pre><code>// ✅ GUT: Graceful Degradation
function send_email_with_template() {
    try {
        bx_dependency_resolver::require(\'modified_twig\');
        // Nutze Twig für Templates
        return render_with_twig();
    } catch (BxDependencyException $e) {
        // Fallback auf einfache Templates
        error_log(\'Twig nicht verfügbar: \' . $e->getMessage());
        return render_with_php();
    }
}

// ❌ SCHLECHT: Keine Fehlerbehandlung
function send_email_with_template() {
    bx_dependency_resolver::require(\'modified_twig\');
    return render_with_twig(); // Crash wenn nicht verfügbar!
}
</code></pre>

<p><strong>2. Lazy Loading nutzen</strong></p>
<pre><code>// ✅ GUT: Laden nur wenn benötigt
class invoice_pdf {
    private $pdf_available = false;
    
    function generate_pdf($order_id) {
        // Lade erst beim ersten Aufruf
        if (!$this->pdf_available) {
            try {
                bx_dependency_resolver::require(\'modified_tcpdf\');
                $this->pdf_available = true;
            } catch (BxDependencyException $e) {
                throw new Exception(\'PDF-Generation nicht verfügbar\');
            }
        }
        
        // PDF generieren
        $pdf = new TCPDF();
        // ...
    }
}

// ❌ SCHLECHT: Laden im Constructor (immer)
class invoice_pdf {
    function __construct() {
        // Wird geladen auch wenn generate_pdf() nie aufgerufen wird
        bx_dependency_resolver::require(\'modified_tcpdf\');
    }
}
</code></pre>

<p><strong>3. Projekt-Isolation vs. Shared Dependencies</strong></p>
<pre><code>// Wann Isolation?
✅ Verschiedene Major-Versionen nötig
✅ Unabhängige Module die nicht interagieren
✅ Testing mit verschiedenen Versionen

// Beispiel:
Projekt A: guzzlehttp/guzzle ^6.0
Projekt B: guzzlehttp/guzzle ^7.0
→ OK, beide isoliert lauffähig

// Wann Shared Dependencies?
✅ Gleiche Major-Version
✅ Module müssen Daten austauschen
✅ Performance-kritisch (weniger Autoloader)

// Beispiel:
Beide nutzen: symfony/console ^5.4
→ Besser: Ein gemeinsames Projekt erstellen
</code></pre>

<p><strong>4. Validierung in Entwicklung</strong></p>
<pre><code>// Entwicklungs-Workflow:

1. Neue Bibliothek installieren
   composer require vendor/package

2. Sofort validieren
   Hilfsprogramme → BX Dependency Resolver → Tab "Validierung" → Alle Projekte prüfen

3. Bei Konflikten SOFORT beheben
   - Nicht in Production deployen mit Konflikten!
   
4. Cache löschen
   Tab "Cache-Management" → Cache löschen

5. Testen
   Modul ausführen und Logs prüfen

// Automatisierung (optional):
// Post-Install Hook in composer.json:
{
    "scripts": {
        "post-install-cmd": [
            "php -r \\"require \\\'../../classes/bx_dependency_resolver.php\\\'; bx_dependency_resolver::validateProjects([\\\'modified_xyz\\\']);\\"
        ]
    }
}
</code></pre>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>🎯 Goldene Regel:</strong> Validieren Sie IMMER vor Production-Deployment!
<code>Hilfsprogramme → BX Dependency Resolver → Validierung → Alle Projekte</code>
</div>
');

// Doku Abschnitt 7: System-Überblick
define('TEXT_DOCS_SECTION7_TITLE', '7. System-Überblick und Funktionsweise');
define('TEXT_DOCS_SECTION7_CONTENT', '
<h4>Wie funktioniert das Registry-System?</h4>

<p><strong>Architektur-Überblick:</strong></p>
<pre><code>┌───────────────────────────────────────────┐
│ bx_dependency_resolver (Singleton-Klasse) │
├───────────────────────────────────────────┤
│                                           │
│  ┌──────────────┐     ┌──────────────┐    │
│  │  Registry    │────▶│  Cache       │    │
│  │  (in-memory) │     │  (JSON-Datei)│    │
│  └──────────────┘     └──────────────┘    │
│         │                                 │
│         ▼                                 │
│  ┌─────────────────────────────────┐      │
│  │ Project Scanner                 │      │
│  │ - composer.lock Parser          │      │
│  │ - SemVer Constraint Resolver    │      │
│  │ - Conflict Detector             │      │
│  └─────────────────────────────────┘      │
│                                           │
└───────────────────────────────────────────┘
           │
           ▼
┌─────────────────────────────────────────────┐
│ includes/external/bx_composer_libs/         │
├─────────────────────────────────────────────┤
│  modified_project_1/                        │
│  ├── composer.json                          │
│  ├── composer.lock  ◀── Parser liest diese │
│  └── vendor/autoload.php ◀── Wird geladen  │
│                                             │
│  modified_project_2/                        │
│  ├── composer.json                          │
│  ├── composer.lock                          │
│  └── vendor/autoload.php                    │
└─────────────────────────────────────────────┘
</code></pre>

<p><strong>1. Registry-Aufbau (beim ersten require()):</strong></p>
<ol>
<li>Scanne <code>bx_composer_libs/</code> nach Ordnern</li>
<li>Für jeden Ordner: Parse <code>composer.lock</code></li>
<li>Extrahiere alle Packages mit Versionen</li>
<li>Baue Index: <code>package_name → [projects_using_it]</code></li>
<li>Speichere in Cache (JSON) mit 60min Expiry</li>
</ol>

<p><strong>2. Version-Auflösung (SemVer):</strong></p>
<pre><code>// Projekt A benötigt: guzzlehttp/guzzle ^7.5
// Projekt B hat geladen: guzzlehttp/guzzle 7.8.1

// Check:
1. Parse Constraint: ^7.5 → >=7.5.0 <8.0.0
2. Vergleiche mit geladener Version: 7.8.1
3. 7.8.1 liegt in Range [7.5.0, 8.0.0) → ✓ OK

// Konflikt-Beispiel:
// Projekt A benötigt: guzzlehttp/guzzle ^6.0
// Projekt B hat geladen: guzzlehttp/guzzle 7.8.1

// Check:
1. Parse Constraint: ^6.0 → >=6.0.0 <7.0.0
2. Vergleiche: 7.8.1
3. 7.8.1 NICHT in Range [6.0.0, 7.0.0) → ✗ KONFLIKT
</code></pre>

<p><strong>3. Unterschied zu klassischem Composer:</strong></p>

<table class="comparison_table" style="width: 100%; border-collapse: collapse; margin-top: 15px;">
<thead>
<tr style="background: #f5f5f5;">
  <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Feature</th>
  <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Klassischer Composer</th>
  <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">BX Dependency Resolver</th>
</tr>
</thead>
<tbody>
<tr>
  <td style="padding: 8px; border: 1px solid #ddd;"><strong>Installation</strong></td>
  <td style="padding: 8px; border: 1px solid #ddd;">Ein globales vendor/</td>
  <td style="padding: 8px; border: 1px solid #ddd;">Mehrere isolierte vendor/</td>
</tr>
<tr style="background: #fafafa;">
  <td style="padding: 8px; border: 1px solid #ddd;"><strong>Versionen</strong></td>
  <td style="padding: 8px; border: 1px solid #ddd;">NUR eine Version pro Package</td>
  <td style="padding: 8px; border: 1px solid #ddd;">Mehrere Versionen möglich</td>
</tr>
<tr>
  <td style="padding: 8px; border: 1px solid #ddd;"><strong>Konflikte</strong></td>
  <td style="padding: 8px; border: 1px solid #ddd;">Composer löst automatisch</td>
  <td style="padding: 8px; border: 1px solid #ddd;">Warnung, aber kein Zwang</td>
</tr>
<tr style="background: #fafafa;">
  <td style="padding: 8px; border: 1px solid #ddd;"><strong>Autoloading</strong></td>
  <td style="padding: 8px; border: 1px solid #ddd;">Ein Autoloader</td>
  <td style="padding: 8px; border: 1px solid #ddd;">Mehrere Autoloader (isoliert)</td>
</tr>
<tr>
  <td style="padding: 8px; border: 1px solid #ddd;"><strong>Updates</strong></td>
  <td style="padding: 8px; border: 1px solid #ddd;">Betrifft alle Packages</td>
  <td style="padding: 8px; border: 1px solid #ddd;">Pro Projekt unabhängig</td>
</tr>
</tbody>
</table>

<p style="margin-top: 15px;"><strong>4. Load-Order und Priorität:</strong></p>
<pre><code>// Regel: "First-Come-First-Serve"

1. require(\'modified_project_a\')
   → Lädt guzzlehttp/guzzle 7.5.0

2. require(\'modified_project_b\')
   → Benötigt guzzlehttp/guzzle ^7.0
   → Check: 7.5.0 erfüllt ^7.0 → ✓ OK
   → Nutzt DIESELBE Version (7.5.0)

3. require(\'modified_project_c\')
   → Benötigt guzzlehttp/guzzle ^6.0
   → Check: 7.5.0 erfüllt NICHT ^6.0 → ✗ KONFLIKT
   → Exception wird geworfen
</code></pre>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>🔑 Kern-Konzept:</strong> Jedes Projekt ist ein isoliertes "Mini-Composer-Projekt" mit eigenem vendor/.
Der Resolver prüft nur auf <u>kritische Konflikte</u>, erlaubt aber bewusst Mehrfach-Versionen.
</div>
');

// Doku Abschnitt 8: Graph-Analyse
define('TEXT_DOCS_SECTION8_TITLE', '8. Grafische Dependency-Analyse nutzen');
define('TEXT_DOCS_SECTION8_CONTENT', '
<h4>Dependency Graph visualisieren und exportieren</h4>

<p><strong>Graph-Tab verwenden:</strong></p>
<ol>
<li>Öffnen Sie Tab <strong>"Dependency Graph"</strong></li>
<li>Wählen Sie ein Projekt aus dem Dropdown</li>
<li>Optional: Aktivieren Sie "Transitive Dependencies anzeigen"</li>
<li>Wählen Sie Layout: Hierarchical oder Force-Directed</li>
<li>Klicken Sie <strong>"Graph generieren"</strong></li>
</ol>

<p><strong>Graph-Elemente verstehen:</strong></p>
<ul>
<li><strong style="color: #AF417E;">■ Lila Box:</strong> Root-Projekt (Ihr ausgewähltes Projekt)</li>
<li><strong style="color: #4caf50;">● Grün:</strong> Direkte Dependencies (in composer.json)</li>
<li><strong style="color: #2196f3;">● Blau:</strong> Transitive Dependencies (Sub-Dependencies)</li>
<li><strong>→ Durchgezogen:</strong> Direkte Abhängigkeit</li>
<li><strong>⇢ Gestrichelt:</strong> Transitive Abhängigkeit</li>
</ul>

<p><strong>Interaktive Features:</strong></p>
<pre><code>// Node-Klick
→ Öffnet Package-Homepage (wenn verfügbar)

// Zoom & Pan
→ Mausrad: Zoom
→ Drag: Verschieben

// Hover
→ Zeigt Package-Name + Version
</code></pre>

<p><strong>Export-Formate:</strong></p>

<p><strong>1. DOT Export (Graphviz)</strong></p>
<pre><code>// Verwendung:
1. Button "📊 DOT Export" klicken
2. Datei wird heruntergeladen: dependencies_project_2026-01-26_103045.dot

// Visualisieren mit Graphviz:
dot -Tpng dependencies_project_*.dot -o graph.png
dot -Tsvg dependencies_project_*.dot -o graph.svg

// Oder online:
https://dreampuf.github.io/GraphvizOnline/
→ DOT-Code einfügen

// Features:
- Farbcodierung (Root, Direct, Transitive)
- Clustering nach Vendor
- Tooltips mit Version-Info
- Professionelle Layouts
</code></pre>

<p><strong>2. Mermaid Export (Markdown)</strong></p>
<pre><code>// Verwendung:
1. Button "📝 Mermaid Export" klicken
2. Datei wird heruntergeladen: dependencies_project_*.mmd

// In GitHub/GitLab Markdown einfügen:
```mermaid
graph TD
  root["modified_barcode"]
  pkg_1["picqer/php-barcode-generator<br/>2.3.0"]
  root --> pkg_1
```

// Oder online Preview:
https://mermaid.live
→ Mermaid-Code einfügen

// Features:
- GitHub/GitLab native Unterstützung
- Live-Preview in VSCode (Mermaid Extension)
- Einfache Syntax für Dokumentation
</code></pre>

<p><strong>3. JSON Export (Daten)</strong></p>
<pre><code>// Verwendung:
1. Button "📦 JSON Export" klicken
2. Datei wird heruntergeladen: dependencies_project_*.json

// Struktur:
{
  "type": "project",  // oder "package"
  "generated_at": "2026-01-26T10:30:45+01:00",
  "nodes": [
    {
      "id": "modified_barcode",
      "type": "project",
      "label": "modified_barcode"
    },
    {
      "id": "picqer/php-barcode-generator",
      "type": "package",
      "label": "picqer/php-barcode-generator",
      "version": "2.3.0"
    }
  ],
  "edges": [
    {
      "from": "modified_barcode",
      "to": "picqer/php-barcode-generator",
      "type": "requires"
    }
  ]
}

// Verwendung:
- Custom Visualisierungen (D3.js, Chart.js)
- API-Integration
- Automatisierte Analysen
- CI/CD Pipeline-Checks
</code></pre>

<p><strong>Export-Typen:</strong></p>
<ul>
<li><strong>Project-Level:</strong> Zeigt Beziehungen zwischen Projekten (modified_xyz → modified_abc)</li>
<li><strong>Package-Level:</strong> Zeigt welche Projekte welche Packages nutzen</li>
</ul>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>💡 Praxis-Tipp:</strong> Nutzen Sie DOT-Export für Dokumentation (PNG/SVG) und Mermaid für README.md in Git-Repositories.
</div>
');

// Doku Abschnitt 9: Registry-Browser
define('TEXT_DOCS_SECTION9_TITLE', '9. Registry-Browser für Package-Recherche');
define('TEXT_DOCS_SECTION9_CONTENT', '
<h4>Packages suchen und analysieren</h4>

<p><strong>Registry-Browser öffnen:</strong></p>
<ol>
<li>Öffnen Sie Tab <strong>"Registry-Browser"</strong></li>
<li>Warten Sie bis Registry geladen ist (~1-3 Sekunden)</li>
<li>Nutzen Sie die Such- und Filter-Funktionen</li>
</ol>

<p><strong>Such-Funktionen:</strong></p>

<p><strong>1. Echtzeit-Suche</strong></p>
<pre><code>// Suche nach Package-Name
Eingabe: "guzzle"
→ Zeigt: guzzlehttp/guzzle, guzzlehttp/psr7, guzzlehttp/promises

// Suche ist case-insensitive
Eingabe: "SYMFONY"
→ Zeigt: symfony/console, symfony/process, etc.

// Suche nach Vendor
Eingabe: "symfony/"
→ Zeigt alle Symfony-Packages
</code></pre>

<p><strong>2. Projekt-Filter</strong></p>
<pre><code>// Zeige nur Packages aus einem Projekt
Dropdown: "modified_etsy" auswählen
→ Zeigt nur Packages die in modified_etsy installiert sind

// Kombinierbar mit Suche
Projekt: "modified_barcode" + Suche: "picqer"
→ Zeigt picqer-Packages in modified_barcode
</code></pre>

<p><strong>3. Sortierung</strong></p>
<pre><code>// Sortierung: Name (A-Z)
→ Alphabetisch sortiert

// Sortierung: Verwendungen
→ Packages mit höchstem Usage-Count zuerst
→ Zeigt welche Packages am häufigsten verwendet werden

// Sortierung: Versionen
→ Packages mit meisten verschiedenen Versionen zuerst
→ Hilfreich zum Finden von Konflikt-Kandidaten
</code></pre>

<p><strong>4. Mehrfach-Versionen Filter</strong></p>
<pre><code>// Checkbox: "Nur Mehrfach-Versionen"
→ Zeigt NUR Packages die in >1 Version existieren
→ Potenzielle Konflikt-Kandidaten
→ Kandidaten für Version-Harmonisierung

// Beispiel-Output:
guzzlehttp/guzzle
  • Version 6.5.8 in: modified_legacy
  • Version 7.8.1 in: modified_etsy, modified_barcode
  → WARNUNG: Major-Versions-Unterschied!
</code></pre>

<p><strong>Package-Details anzeigen:</strong></p>
<pre><code>// Klick auf Package-Card
→ Card expandiert und zeigt Details:

┌──────────────────────────────────────────────────┐
│ guzzlehttp/guzzle                      [3x] ▼    │
├──────────────────────────────────────────────────┤
│ HTTP client for PHP                              │
│ 🏠 https://github.com/guzzle/guzzle              │
│                                                  │
│ Versionen:                                       │
│   • 7.8.1                                        │
│     Verwendet in: modified_etsy, modified_barcode│
│   • 6.5.8                                        │
│     Verwendet in: modified_legacy                │
└──────────────────────────────────────────────────┘
</code></pre>

<p><strong>Registry-Statistiken interpretieren:</strong></p>
<pre><code>// Beispiel-Anzeige:
"Registry-Statistiken: 147 Packages · 142 angezeigt · 5 mit mehreren Versionen"

147 Packages         → Total Unique Packages über alle Projekte
142 angezeigt        → Nach Filter/Suche sichtbar
5 mehrere Versionen  → Konflikt-Kandidaten (verschiedene Versionen)
</code></pre>

<p><strong>Use-Cases:</strong></p>

<p><strong>Use-Case 1: Welche Projekte nutzen Package X?</strong></p>
<pre><code>1. Registry-Browser öffnen
2. Suche: "guzzlehttp/guzzle"
3. Package-Card aufklappen
4. Liste "Verwendet in" zeigt alle Projekte
</code></pre>

<p><strong>Use-Case 2: Konflikt-Kandidaten finden</strong></p>
<pre><code>1. Registry-Browser öffnen
2. Checkbox "Nur Mehrfach-Versionen" aktivieren
3. Sortierung: "Versionen"
4. Packages mit >1 Version werden angezeigt
5. Prüfen ob Major-Versions-Unterschied existiert
</code></pre>

<p><strong>Use-Case 3: Package-Homepage finden</strong></p>
<pre><code>1. Registry-Browser öffnen
2. Package suchen und aufklappen
3. 🏠-Link klicken → GitHub/Packagist öffnet
</code></pre>

<p><strong>Use-Case 4: Unused Packages finden</strong></p>
<pre><code>1. Registry-Browser öffnen
2. Sortierung: "Verwendungen"
3. Nach unten scrollen
4. Packages mit "1x" sind nur in einem Projekt
5. Prüfen ob Package wirklich benötigt wird
</code></pre>

<div class="dashboard_info_box info" style="margin-top: 15px;">
<strong>⚡ Performance-Tipp:</strong> Registry-Daten werden gecacht. Nach Projekt-Änderungen Cache löschen:
<code>Hilfsprogramme → BX Dependency Resolver → Tab "Cache-Management" → Cache löschen</code>
</div>
');

// Für JavaScript verfügbar machen
define('BX_DEPENDENCY_RESOLVER_JS_LANG', json_encode($bx_dependency_resolver_js_lang, JSON_UNESCAPED_UNICODE));
