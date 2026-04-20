<?php
/**
 * BX Dependency Resolver - Admin-UI JavaScript
 * 
 * Client-seitige Funktionalität für die BX Dependency Resolver Admin-Oberfläche.
 * Dieses Script wird automatisch in bx_dependency_resolver_admin.php geladen.
 * 
 * Funktionalität:
 * - Tab-Navigation mit localStorage-Persistenz (1h TTL)
 * - Dashboard-Schnellzugriff-Buttons
 * - Interaktiver Dependency Graph (vis.js Integration)
 * - Package-Registry Browser mit Suche und Filtern
 * - Cache-Management (Clear/Rebuild mit AJAX)
 * - Log-Anzeige mit Level- und Projekt-Filter
 * - Graph-Export-Funktionalität (DOT, Mermaid, JSON)
 * 
 * Dependencies:
 * - vis-network@9.1.6 (CDN) - Für interaktive Graph-Visualisierung
 * - jQuery (modified-shop Standard) - Für MessageStack-Handling
 * 
 * AJAX-Endpoints:
 * - ?action=get_graph_data - Lädt Graph-Daten für ein Projekt
 * - ?action=get_registry_data - Lädt komplette Package-Registry
 * - ?action=clear_cache - Löscht Registry-Cache
 * - ?action=rebuild_cache - Baut Cache neu auf
 * - ?action=get_logs - Lädt Log-Einträge
 * - ?action=clear_logs - Löscht Log-Datei
 * - ?action=export_graph - Exportiert Graph in verschiedenen Formaten
 * 
 * @package    BX_Tools
 * @subpackage DependencyManagement
 * @version    1.0
 * @author     benax
 * @since      2026-01-26
 * @link       https://www.modified-shop.org
 */

 defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

 if (basename($_SERVER['PHP_SELF']) == 'bx_dependency_resolver_admin.php') {
?>
<script>
"use strict";

// Sprachkonstanten (vom PHP-Backend)
const LANG = <?php echo defined('BX_DEPENDENCY_RESOLVER_JS_LANG') ? BX_DEPENDENCY_RESOLVER_JS_LANG : '{}'; ?>;

document.addEventListener('DOMContentLoaded', function () {
  const tabs     = document.querySelectorAll('.tabs .tab-nav a');
  const contents = document.querySelectorAll('.tabs .tab-content > div');

  const STORAGE_KEY   = 'bxDependencyResolverActiveTab';
  const EXPIRATION_MS = 1000 * 60 * 60; // 1 Stunde

  // Funktion zum Aktivieren eines Tabs
  function activateTab(tabId) {
    // Navigation
    tabs.forEach(t => t.classList.remove('active'));
    const activeTab = document.querySelector(`.tabs .tab-nav a[href="${tabId}"]`);
    if (activeTab) activeTab.classList.add('active');

    // Inhalte
    contents.forEach(c => c.classList.remove('active'));
    const target = document.querySelector(tabId);
    if (target) target.classList.add('active');
  }

  // Klick-Handler für Tab-Navigation
  tabs.forEach(tab => {
    tab.addEventListener('click', function (e) {
      e.preventDefault();
      const tabId = this.getAttribute('href');
      activateTab(tabId);

      // Tab + Timestamp speichern
      const data = {
        tabId: tabId,
        timestamp: Date.now()
      };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    });
  });

  // Event-Handler für Dashboard-Action-Buttons
  document.querySelectorAll('.dashboard_action_btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const tabId = this.getAttribute('href');
      activateTab(tabId);

      // Tab + Timestamp speichern
      const data = {
        tabId: tabId,
        timestamp: Date.now()
      };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
      
      // Nach oben scrollen
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  // Letzten Tab beim Laden wiederherstellen (nur wenn noch gültig)
  const stored = localStorage.getItem(STORAGE_KEY);
  if (stored) {
    try {
      const data = JSON.parse(stored);
      if (Date.now() - data.timestamp < EXPIRATION_MS) {
        // noch gültig
        activateTab(data.tabId);
      } else {
        // abgelaufen -> löschen und ersten Tab aktivieren
        localStorage.removeItem(STORAGE_KEY);
        if (tabs.length > 0) {
          activateTab(tabs[0].getAttribute('href'));
        }
      }
    } catch (e) {
      // falls JSON ungültig -> reset
      localStorage.removeItem(STORAGE_KEY);
      if (tabs.length > 0) {
        activateTab(tabs[0].getAttribute('href'));
      }
    }
  } else if (tabs.length > 0) {
    // Standard: Ersten aktivieren
    activateTab(tabs[0].getAttribute('href'));
  }
  
  // === Dependency Graph Funktionalität ===
  const graphProjectSelect  = document.getElementById('graph_project');
  const graphGenerateBtn    = document.getElementById('graph_generate');
  const graphContainer      = document.getElementById('graph_container');
  const graphLoading        = document.getElementById('graph_loading');
  const graphInfo           = document.getElementById('graph_info');
  const graphShowTransitive = document.getElementById('graph_show_transitive');
  const graphLayout         = document.getElementById('graph_layout');
  
  let networkInstance = null;
  
  // Projekt-Auswahl aktiviert Button
  if (graphProjectSelect) {
    graphProjectSelect.addEventListener('change', function() {
      graphGenerateBtn.disabled = !this.value;
    });
  }
  
  // Graph generieren
  if (graphGenerateBtn) {
    graphGenerateBtn.addEventListener('click', function() {
      const project = graphProjectSelect.value;
      if (!project) return;
      
      generateDependencyGraph(project);
    });
  }
  
  // Graph-Generierung
  function generateDependencyGraph(project) {
    // Loading-State
    graphContainer.style.display = 'none';
    graphLoading.style.display   = 'block';
    graphInfo.style.display      = 'none';
    
    // AJAX-Call zu Backend für echte Daten
    const showTransitive = graphShowTransitive.checked;
    const url = window.location.pathname + '?action=get_graph_data&project=' + 
                encodeURIComponent(project) + '&show_transitive=' + showTransitive;
    
    fetch(url)
      .then(response => response.json())
      .then(data => {
        if (data.error) {
          throw new Error(data.error);
        }
        
        if (!data.success || !data.nodes || !data.edges) {
          throw new Error(LANG.ERROR_INVALID_SERVER_RESPONSE || 'Invalid server response');
        }
        
        const graphData = {
          nodes: data.nodes,
          edges: data.edges
        };
        
        renderGraph(graphData, data.project);
        
        // Zeige Graph
        graphLoading.style.display   = 'none';
        graphContainer.style.display = 'block';
      })
      .catch(error => {
        graphLoading.style.display  = 'none';
        graphInfo.style.display     = 'block';
        graphInfo.className         = 'dashboard_info_box';
        graphInfo.style.borderColor = '#f44336';
        graphInfo.style.background  = '#ffebee';
        graphInfo.innerHTML         = '<strong>⚠️ ' + (LANG.ERROR_GRAPH_DATA_LOADING || 'Error loading graph data') + '</strong><br>' + error.message;
      });
  }
  
  // Mock-Daten generieren (in Produktion durch Backend ersetzen)
  function generateMockGraphData(project) {
    const showTransitive = graphShowTransitive.checked;
    
    const nodes = [
      { id: 'root', label: project, level: 0, color: '#AF417E', shape: 'box' },
      { id: 'guzzle', label: 'guzzlehttp/guzzle\\n7.8.1', level: 1, color: '#4caf50' },
      { id: 'psr7', label: 'guzzlehttp/psr7\\n2.6.2', level: showTransitive ? 2 : 1, color: showTransitive ? '#2196f3' : '#4caf50' },
      { id: 'symfony-console', label: 'symfony/console\\n6.4.2', level: 1, color: '#4caf50' },
      { id: 'monolog', label: 'monolog/monolog\\n3.5.0', level: 1, color: '#4caf50' }
    ];
    
    const edges = [
      { from: 'root', to: 'guzzle', arrows: 'to' },
      { from: 'root', to: 'symfony-console', arrows: 'to' },
      { from: 'root', to: 'monolog', arrows: 'to' },
      { from: 'guzzle', to: 'psr7', arrows: 'to', dashes: showTransitive }
    ];
    
    if (showTransitive) {
      nodes.push(
        { id: 'psr-http', label: 'psr/http-message\\n2.0', level: 3, color: '#2196f3' },
        { id: 'psr-log', label: 'psr/log\\n3.0.0', level: 2, color: '#2196f3' }
      );
      edges.push(
        { from: 'psr7', to: 'psr-http', arrows: 'to', dashes: true },
        { from: 'monolog', to: 'psr-log', arrows: 'to', dashes: true }
      );
    }
    
    return { nodes, edges };
  }
  
  // Graph mit vis.js rendern
  function renderGraph(data, project) {
    const container = document.getElementById('graph_network');
    const layout = graphLayout.value;
    
    // vis.js Optionen
    const options = {
      layout: {
        hierarchical: layout === 'hierarchical' ? {
          direction: 'UD',
          sortMethod: 'directed',
          levelSeparation: 150,
          nodeSpacing: 200
        } : false
      },
      physics: {
        enabled: layout === 'force',
        stabilization: {
          iterations: 200
        }
      },
      nodes: {
        shape: 'ellipse',
        font: {
          size: 14,
          face: 'Arial',
          multi: 'html'
        },
        borderWidth: 2,
        shadow: true,
        margin: 10
      },
      edges: {
        width: 2,
        color: { color: '#999', highlight: '#AF417E' },
        smooth: {
          type: 'cubicBezier',
          roundness: 0.5
        }
      },
      interaction: {
        hover: true,
        navigationButtons: true,
        keyboard: true
      }
    };
    
    // Prüfe ob vis.js verfügbar ist
    if (typeof vis === 'undefined') {
      container.innerHTML = '<div style="padding: 40px; text-align: center; color: #f44336;">' +
        '<strong>⚠️ ' + (LANG.ERROR_VIS_JS_NOT_LOADED || 'vis.js library not loaded') + '</strong><br>' +
        '<p style="margin-top: 10px; color: #666;">' + (LANG.ERROR_VIS_JS_INSTRUCTIONS || 'Please include vis.js:') + '<br>' +
        '<code>&lt;script src="https://unpkg.com/vis-network@9.1.6/dist/vis-network.min.js"&gt;&lt;/script&gt;</code></p>' +
        '</div>';
      return;
    }
    
    networkInstance = new vis.Network(container, data, options);
    
    // Zentriere Graph nach Stabilisierung
    networkInstance.once('stabilizationIterationsDone', function() {
      networkInstance.fit({
        animation: {
          duration: 500,
          easingFunction: 'easeInOutQuad'
        }
      });
    });
    
    // Sofort-Zentrierung für hierarchical Layout (ohne Physics)
    if (layout === 'hierarchical') {
      setTimeout(() => {
        networkInstance.fit({
          animation: {
            duration: 500,
            easingFunction: 'easeInOutQuad'
          }
        });
      }, 100);
    }
    
    // Update Stats
    document.getElementById('graph_title').textContent = (LANG.GRAPH_TITLE_PREFIX || 'Dependency Graph: ') + project;
    document.getElementById('graph_nodes_count').textContent = data.nodes.length + ' Nodes';
    document.getElementById('graph_edges_count').textContent = data.edges.length + ' Edges';
    
    // Click-Event für Nodes
    networkInstance.on('click', function(params) {
      if (params.nodes.length > 0) {
        const nodeId = params.nodes[0];
        const node = data.nodes.find(n => n.id === nodeId);
        if (node && node.id !== 'root' && node.url) {
          // Extrahiere Package-Name (vor dem Zeilenumbruch)
          const packageName = node.label.split('\n')[0];
          const message = (LANG.GRAPH_NODE_PACKAGE || 'Package: ') + packageName + '\n\n' + (LANG.GRAPH_CONFIRM_OPEN_URL || 'Open URL?') + '\n' + node.url;
          
          if (confirm(message)) {
            // Öffne URL in neuem Tab
            window.open(node.url, '_blank');
          }
        }
      }
    });
  }
  
  // Layout-Änderung neu rendern
  if (graphLayout) {
    graphLayout.addEventListener('change', function() {
      const project = graphProjectSelect.value;
      if (project && networkInstance) {
        generateDependencyGraph(project);
      }
    });
  }
  
  // Transitive Dependencies Toggle
  if (graphShowTransitive) {
    graphShowTransitive.addEventListener('change', function() {
      const project = graphProjectSelect.value;
      if (project && networkInstance) {
        generateDependencyGraph(project);
      }
    });
  }
  
  // === Registry Browser Funktionalität ===
  let registryData = [];
  let filteredData = [];
  
  const registrySearch         = document.getElementById('registry_search');
  const registryProjectFilter  = document.getElementById('registry_project_filter');
  const registrySort           = document.getElementById('registry_sort');
  const registryShowDuplicates = document.getElementById('registry_show_duplicates');
  const registryList           = document.getElementById('registry_list');
  const registryLoading        = document.getElementById('registry_loading');
  const registryStats          = document.getElementById('registry_stats');
  const registryNoResults      = document.getElementById('registry_no_results');
  
  // Lade Registry-Daten beim Tab-Wechsel
  const registryTab = document.querySelector('a[href="#tab-registry"]');
  
  if (registryTab) {
    registryTab.addEventListener('click', function() {
      setTimeout(function() {
        if (registryData.length === 0) {
          loadRegistryData();
        }
      }, 100);
    });
  }
  
  // Prüfe ob Registry-Tab bereits aktiv ist
  setTimeout(function() {
    const registryTabContent = document.getElementById('tab-registry');
    if (registryTabContent && registryTabContent.classList.contains('active')) {
      if (registryData.length === 0) {
        loadRegistryData();
      }
    }
  }, 500);
  
  // Lade Registry-Daten
  function loadRegistryData() {
    registryLoading.style.display = 'block';
    registryList.style.display = 'none';
    registryStats.style.display = 'none';
    
    const url = window.location.pathname + '?action=get_registry_data';
    
    fetch(url)
      .then(response => {
        if (!response.ok) {
          throw new Error((LANG.ERROR_HTTP_STATUS || 'HTTP ') + response.status + ': ' + response.statusText);
        }
        return response.json();
      })
      .then(data => {
        if (data.error) {
          throw new Error(data.error);
        }
        
        if (!data.success || !data.packages) {
          throw new Error(LANG.ERROR_INVALID_DATA || 'Invalid data from server');
        }
        
        registryData = data.packages;
        filteredData = registryData;
        
        updateRegistryStats();
        renderRegistry();
        
        registryLoading.style.display = 'none';
        registryStats.style.display = 'block';
        registryList.style.display = 'block';
      })
      .catch(error => {
        registryLoading.innerHTML = '<div style="color: #f44336; padding: 20px;"><strong>⚠️ ' + (LANG.ERROR_REGISTRY_LOADING || 'Error loading') + '</strong><br>' + 
                                    error.message + '<br><br>' +
                                    '<button class="button" onclick="location.reload()">' + (LANG.BUTTON_RELOAD_PAGE || 'Reload page') + '</button></div>';
      });
  }
  
  // Filter & Suche
  function applyFilters() {
    const searchTerm         = registrySearch.value.toLowerCase();
    const projectFilter      = registryProjectFilter.value;
    const showDuplicatesOnly = registryShowDuplicates.checked;
    
    filteredData = registryData.filter(pkg => {
      // Suche
      if (searchTerm && !pkg.name.toLowerCase().includes(searchTerm)) {
        return false;
      }
      
      // Projekt-Filter
      if (projectFilter && !pkg.projects.includes(projectFilter)) {
        return false;
      }
      
      // Nur Duplikate
      if (showDuplicatesOnly && Object.keys(pkg.versions).length <= 1) {
        return false;
      }
      
      return true;
    });
    
    // Sortierung
    const sortBy = registrySort.value;
    filteredData.sort((a, b) => {
      if (sortBy === 'name') {
        return a.name.localeCompare(b.name);
      } else if (sortBy === 'usage') {
        return b.total_usage - a.total_usage;
      } else if (sortBy === 'versions') {
        return Object.keys(b.versions).length - Object.keys(a.versions).length;
      }
      return 0;
    });
    
    updateRegistryStats();
    renderRegistry();
  }
  
  // Event-Listener
  if (registrySearch) {
    registrySearch.addEventListener('input', applyFilters);
  }
  if (registryProjectFilter) {
    registryProjectFilter.addEventListener('change', applyFilters);
  }
  if (registrySort) {
    registrySort.addEventListener('change', applyFilters);
  }
  if (registryShowDuplicates) {
    registryShowDuplicates.addEventListener('change', applyFilters);
  }
  
  // Update Statistiken
  function updateRegistryStats() {
    const duplicateCount = registryData.filter(pkg => Object.keys(pkg.versions).length > 1).length;
    
    const totalEl     = document.getElementById('registry_total_packages');
    const filteredEl  = document.getElementById('registry_filtered_count');
    const duplicateEl = document.getElementById('registry_duplicate_count');
    
    if (totalEl) totalEl.textContent = registryData.length;
    if (filteredEl) filteredEl.textContent = filteredData.length;
    if (duplicateEl) duplicateEl.textContent = duplicateCount;
  }
  
  // Render Registry-Liste
  function renderRegistry() {
    if (filteredData.length === 0) {
      registryList.style.display = 'none';
      registryNoResults.style.display = 'block';
      return;
    }
    registryNoResults.style.display = 'none';
    registryList.style.display = 'block';
    
    try {
      const html = filteredData.map(pkg => {
      const versionCount = Object.keys(pkg.versions).length;
      const hasDuplicates = versionCount > 1;
      
      let versionsHtml = '';
      Object.values(pkg.versions).forEach(ver => {
        const isDuplicate = versionCount > 1;
        versionsHtml += `
          <div class="registry_version ${isDuplicate ? 'duplicate' : ''}">
            <span class="registry_version_label">${ver.version}</span>
            <span class="registry_version_projects">(${ver.projects.join(', ')})</span>
          </div>
        `;
      });
      
      return `
        <div class="registry_package ${hasDuplicates ? 'has_duplicates' : ''}">
          <div class="registry_package_header">
            <div class="registry_package_name">${pkg.name}</div>
            <div class="registry_package_actions">
              ${pkg.homepage ? `<a href="${pkg.homepage}" target="_blank" class="registry_action_btn">🔗 Homepage</a>` : ''}
              <button class="registry_action_btn" style="margin:0;" onclick="alert('Graph-Ansicht für ${pkg.name}');">📊 Graph</button>
            </div>
          </div>
          ${pkg.description ? `<div class="registry_package_description">${pkg.description}</div>` : ''}
          <div class="registry_package_versions">${versionsHtml}</div>
          <div class="registry_package_meta">
            <span>📦 ${versionCount} Version(en)</span>
            <span>🎯 ${pkg.total_usage} Projekt(e)</span>
          </div>
        </div>
      `;
      }).join('');
      
      registryList.innerHTML = html;
      
    } catch (error) {
      registryList.innerHTML = '<div style="color: #f44336; padding: 20px;">' + (LANG.ERROR_RENDER || 'Render error: ') + error.message + '</div>';
    }
  }
  
  // === Cache Management Funktionalität ===
  const cacheClearBtn     = document.getElementById('cache_clear_btn');
  const cacheRebuildBtn   = document.getElementById('cache_rebuild_btn');
  const cacheActionResult = document.getElementById('cache_action_result');
  
  // Cache löschen
  if (cacheClearBtn) {
    cacheClearBtn.addEventListener('click', function() {
      if (!confirm(LANG.CONFIRM_CLEAR_CACHE || 'Delete cache?')) {
        return;
      }
      
      this.disabled = true;
      this.textContent = '⏳ ' + (LANG.CACHE_CLEARING || 'Clearing cache...');
      
      fetch(window.location.pathname + '?action=clear_cache')
        .then(response => response.json())
        .then(data => {
          if (data.error) {
            throw new Error(data.error);
          }
          
          showCacheResult(data.message, 'success');
          setTimeout(() => location.reload(), 1500);
        })
        .catch(error => {
          showCacheResult((LANG.ERROR_PREFIX || 'Error: ') + error.message, 'error');
          cacheClearBtn.disabled = false;
          cacheClearBtn.textContent = '🗑️ ' + (LANG.CACHE_DELETE_BUTTON || 'Delete cache');
        });
    });
  }
  
  // Cache neu aufbauen
  if (cacheRebuildBtn) {
    cacheRebuildBtn.addEventListener('click', function() {
      this.disabled = true;
      this.textContent = '⏳ ' + (LANG.CACHE_BUILDING || 'Building cache...');
      
      fetch(window.location.pathname + '?action=rebuild_cache')
        .then(response => response.json())
        .then(data => {
          if (data.error) {
            throw new Error(data.error);
          }
          
          const message = data.message + (data.packages_count ? ' (' + data.packages_count + (LANG.CACHE_PACKAGES_SUFFIX || ' packages)') : '');
          showCacheResult(message, 'success');
          setTimeout(() => location.reload(), 1500);
        })
        .catch(error => {
          showCacheResult((LANG.ERROR_PREFIX || 'Error: ') + error.message, 'error');
          cacheRebuildBtn.disabled = false;
          cacheRebuildBtn.textContent = '🔄 ' + (LANG.CACHE_REBUILD_BUTTON || 'Rebuild cache');
        });
    });
  }
  
  // Zeige Cache-Aktion Ergebnis
  function showCacheResult(message, type) {
    if (!cacheActionResult) return;
    
    const color = type === 'success' ? '#4caf50' : '#f44336';
    const icon = type === 'success' ? '✅' : '⚠️';
    
    cacheActionResult.innerHTML = '<div style="padding: 15px; background: ' + (type === 'success' ? '#e8f5e9' : '#ffebee') + 
                                  '; border: 1px solid ' + color + '; border-radius: 4px; color: ' + color + ';">' +
                                  '<strong>' + icon + ' ' + message + '</strong></div>';
    cacheActionResult.style.display = 'block';
  }
  
  // ===== Logs-Tab Funktionalität =====
  
  let logsData = [];
  
  // Logs laden beim Tab-Wechsel
  const logTab = document.querySelector('a[href="#tab-logs"]');
  if (logTab) {
    logTab.addEventListener('click', function() {
      setTimeout(() => {
        const tabContent = document.getElementById('tab-logs');
        if (tabContent && tabContent.classList.contains('active')) {
          loadLogs();
        }
      }, 500);
    });
  }
  
  // Prüfe ob Logs-Tab bereits aktiv ist (beim Seitenload/Reload)
  setTimeout(function() {
    const logTabContent = document.getElementById('tab-logs');
    if (logTabContent && logTabContent.classList.contains('active')) {
      loadLogs();
    }
  }, 500);
  
  // Refresh Button
  const logRefreshBtn = document.getElementById('log_refresh_btn');
  if (logRefreshBtn) {
    logRefreshBtn.addEventListener('click', loadLogs);
  }
  
  // Clear Button
  const logClearBtn = document.getElementById('log_clear_btn');
  if (logClearBtn) {
    logClearBtn.addEventListener('click', function() {
      if (confirm(LANG.CONFIRM_CLEAR_LOGS || 'Delete all logs?\n\nThis action cannot be undone.')) {
        this.disabled = true;
        this.textContent = '⏳ ' + (LANG.LOGS_CLEARING || 'Clearing...');
        
        fetch(window.location.pathname + '?action=clear_logs')
          .then(response => response.json())
          .then(data => {
            if (data.error) {
              throw new Error(data.error);
            }
            alert((LANG.SUCCESS_PREFIX || '✅ ') + data.message);
            loadLogs();
            this.disabled = false;
            this.textContent = '🗑️ ' + (LANG.LOGS_DELETE_BUTTON || 'Delete logs');
          })
          .catch(error => {
            alert((LANG.ERROR_PREFIX || '⚠️ Error: ') + error.message);
            this.disabled = false;
            this.textContent = '🗑️ ' + (LANG.LOGS_DELETE_BUTTON || 'Delete logs');
          });
      }
    });
  }
  
  // Filter Event Listeners
  const logLevelFilter = document.getElementById('log_level_filter');
  const logProjectFilter = document.getElementById('log_project_filter');
  
  if (logLevelFilter) {
    logLevelFilter.addEventListener('change', applyLogFilters);
  }
  if (logProjectFilter) {
    logProjectFilter.addEventListener('change', applyLogFilters);
  }
  
  function loadLogs() {
    const loading = document.getElementById('log_loading');
    const list    = document.getElementById('log_list');
    const noLogs  = document.getElementById('log_no_logs');
    const stats   = document.getElementById('log_stats');
    
    if (loading) loading.style.display = 'block';
    if (list) list.style.display       = 'none';
    if (noLogs) noLogs.style.display   = 'none';
    if (stats) stats.style.display     = 'none';
    
    fetch(window.location.pathname + '?action=get_logs')
      .then(response => response.json())
      .then(data => {
        if (loading) loading.style.display = 'none';
        
        if (data.error) {
          throw new Error(data.error);
        }
        
        logsData = data.logs || [];
        
        if (logsData.length === 0) {
          if (noLogs) noLogs.style.display = 'block';
        } else {
          updateLogStats(data.total, data.file_size);
          applyLogFilters();
        }
      })
      .catch(error => {
        if (loading) loading.style.display = 'none';
        alert((LANG.ERROR_LOGS_LOADING || '⚠️ Error loading: ') + error.message);
      });
  }
  
  function applyLogFilters() {
    const levelFilter   = document.getElementById('log_level_filter')?.value || '';
    const projectFilter = document.getElementById('log_project_filter')?.value || '';
    
    let filteredData = logsData;
    
    // Level Filter
    if (levelFilter) {
      filteredData = filteredData.filter(log => log.level === levelFilter);
    }
    
    // Project Filter
    if (projectFilter) {
      filteredData = filteredData.filter(log => log.project === projectFilter);
    }
    
    renderLogs(filteredData);
  }
  
  function renderLogs(logs) {
    const list          = document.getElementById('log_list');
    const noLogs        = document.getElementById('log_no_logs');
    const stats         = document.getElementById('log_stats');
    const filteredCount = document.getElementById('log_filtered_count');
    
    if (!list) return;
    
    if (logs.length === 0) {
      list.style.display = 'none';
      if (noLogs) noLogs.style.display = 'block';
      return;
    }
    
    if (noLogs) noLogs.style.display = 'none';
    if (stats) stats.style.display = 'block';
    if (filteredCount) filteredCount.textContent = logs.length;
    
    let html = '';
    logs.forEach(log => {
      html += `
        <div class="log_entry level-${log.level}">
          <div class="log_header">
            <div>
              <span class="log_timestamp">${log.timestamp}</span>
              <span class="log_level ${log.level}">${log.level}</span>
              ${log.project ? `<span class="log_project">${log.project}</span>` : ''}
            </div>
          </div>
          <div class="log_message">${log.message}</div>
        </div>
      `;
    });
    
    list.innerHTML = html;
    list.style.display = 'block';
  }
  
  function updateLogStats(total, fileSize) {
    const totalEntries  = document.getElementById('log_total_entries');
    const filteredCount = document.getElementById('log_filtered_count');
    const fileSizeSpan  = document.getElementById('log_file_size');
    
    if (totalEntries) totalEntries.textContent = total;
    if (filteredCount) filteredCount.textContent = total;
    if (fileSizeSpan) fileSizeSpan.textContent = (fileSize / 1024).toFixed(2);
  }
});

$(document).ready(function() {
  $(".fixed_messageStack").slideDown("slow", function() {
    setTimeout(function() { $(".fixed_messageStack").slideUp("slow"); }, 1500); 
  });
});

// === Graph-Export Funktionalität ===
(function() {
  'use strict';
  
  // Export-Button Event-Handler
  function initExportButtons() {
    const exportDot      = document.getElementById('export_dot');
    const exportMermaid  = document.getElementById('export_mermaid');
    const exportJson     = document.getElementById('export_json');
    const exportType     = document.getElementById('export_type');
    const exportVersions = document.getElementById('export_versions');
    const exportInfo     = document.getElementById('export_info');
    const exportInfoText = document.getElementById('export_info_text');
    
    if (!exportDot || !exportMermaid || !exportJson) {
      return;
    }
    
    // Export-Info anzeigen
    function showExportInfo(format, type) {
      const messages = {
        'dot': LANG.EXPORT_DOT_INFO || 'DOT file will be downloaded. Visualize the graph with Graphviz (https://graphviz.org) or online with GraphvizOnline.',
        'mermaid': LANG.EXPORT_MERMAID_INFO || 'Mermaid file will be downloaded. Insert the content into GitHub/GitLab Markdown or use https://mermaid.live',
        'json': LANG.EXPORT_JSON_INFO || 'JSON file will be downloaded. Use the data for APIs, custom visualizations or further analysis.'
      };
      
      exportInfoText.textContent = messages[format] || (LANG.EXPORT_STARTING || 'Starting export...');
      exportInfo.style.display = 'block';
      
      setTimeout(function() {
        exportInfo.style.display = 'none';
      }, 8000);
    }
    
    // Export durchführen
    function performExport(format) {
      const type = exportType.value;
      const versions = exportVersions.checked ? '1' : '0';
      
      // Info anzeigen
      showExportInfo(format, type);
      
      // Download via URL
      const url = 'bx_dependency_resolver_admin.php?action=export_graph&format=' + format + '&type=' + type + '&versions=' + versions;
      window.location.href = url;
    }
    
    // Event-Listener für Export-Buttons
    exportDot.addEventListener('click', function() {
      performExport('dot');
    });
    
    exportMermaid.addEventListener('click', function() {
      performExport('mermaid');
    });
    
    exportJson.addEventListener('click', function() {
      performExport('json');
    });
    
    // Graph-Typ Änderung
    exportType.addEventListener('change', function() {
      const type = exportType.value;
      if (type === 'package') {
        exportVersions.checked = false;
        exportVersions.disabled = true;
        exportVersions.parentElement.style.opacity = '0.5';
      } else {
        exportVersions.disabled = false;
        exportVersions.parentElement.style.opacity = '1';
      }
    });
  }
  
  // Init nach DOM-Load
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initExportButtons);
  } else {
    initExportButtons();
  }

  /**
   * Dokumentations-Accordion
   * 
   * Funktionalität:
   * - Click auf Header öffnet/schließt Section
   * - Icon-Rotation (▶ / ▼)
   * - 'Alle öffnen/schließen' Buttons
   */

  function initDocsAccordion() {
    const sections = document.querySelectorAll('.docs_section');
    const expandAllBtn = document.getElementById('docs_expand_all');
    const collapseAllBtn = document.getElementById('docs_collapse_all');
    
    if (sections.length === 0) return;
    
    sections.forEach(function(section) {
      const header = section.querySelector('.docs_header');
      const content = section.querySelector('.docs_content');
      const icon = section.querySelector('.docs_icon');
      
      if (!header || !content || !icon) return;
      
      content.style.display = 'none';
      
      header.addEventListener('click', function() {
        const isActive = section.classList.contains('active');
        
        if (isActive) {
          section.classList.remove('active');
          content.style.display = 'none';
          icon.textContent = '▶';
        } else {
          section.classList.add('active');
          content.style.display = 'block';
          icon.textContent = '▼';
        }
      });
      
      header.style.cursor = 'pointer';
      header.addEventListener('mouseenter', function() {
        header.style.backgroundColor = '#f5f5f5';
      });
      header.addEventListener('mouseleave', function() {
        header.style.backgroundColor = '';
      });
    });
    
    if (expandAllBtn) {
      expandAllBtn.addEventListener('click', function() {
        sections.forEach(function(section) {
          section.classList.add('active');
          section.querySelector('.docs_content').style.display = 'block';
          section.querySelector('.docs_icon').textContent = '▼';
        });
      });
    }
    
    if (collapseAllBtn) {
      collapseAllBtn.addEventListener('click', function() {
        sections.forEach(function(section) {
          section.classList.remove('active');
          section.querySelector('.docs_content').style.display = 'none';
          section.querySelector('.docs_icon').textContent = '▶';
        });
      });
    }
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDocsAccordion);
  } else {
    initDocsAccordion();
  }
})();













</script>
<?php
 }
?>
