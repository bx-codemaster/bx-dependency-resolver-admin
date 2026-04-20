<?php 
  defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

  if (basename($_SERVER['PHP_SELF']) == 'bx_dependency_resolver_admin.php') {
?>
<style>
  /* BX Dependency Resolver Admin Styles */
  .SumoSelect.format,
  .SumoSelect.main_font_type,
  .SumoSelect.header_font_type,
  .SumoSelect.footer_font_type {
      display: block;
  }

  .SumoSelect.customer_group_id > p.SlectBox,
  .SumoSelect.language_id > p.SlectBox,
  .SumoSelect.categories_id > p.SlectBox {
    margin-top: -26px;
  }

    .tabs .tab-nav {
      list-style: none; 
      padding: 0;
      display: flex;
      gap: 6px;
      margin:0;
    }
    .tabs .tab-nav li a {
      padding: 6px 10px;
      background: #f1f1f1;
      border: 1px solid #ccc;
      border-bottom: none;
      display: inline-block;
      border-radius: 4px 4px 0 0;
      text-decoration: none;
      color: #222;
    }
    .tabs .tab-nav li a.active {
      background: #AF417E;
      color: #fff;
      font-weight: bold;
    }
    .tabs .tab-content {
      border-top: 1px solid #ccc;
    }
    .tabs .tab-content > div {
      display: none;
      padding: 0;
      border: 1px solid #ccc;
      background: #fff;
      border-top: none;
      overflow: visible;
    }
    .tabs .tab-content > div.active {
      display: block;
    }

    .boxRight .contentTable {
      border: 1px solid #ccc;
    }

    .boxRight .contentTable:nth-child(even) {
      margin-bottom: 5px;
      border-top: none;
    }

    .fixed_messageStack {
      /* 1. Aus dem Dokumentenfluss nehmen */
      position: fixed; 
      /* 2. Oben zentrieren */
      top: 88px; 
      left: 50%;
      transform: translateX(-50%); /* Zentriert den Container horizontal */
      /* 3. Über allen anderen Elementen anzeigen */
      z-index: 1000; 
      /* 4. Aussehen und Breite festlegen */
      width: 80%; /* Beispiel: Volle Breite */
      /* max-width: 800px; Optional: Maximale Breite für bessere Lesbarkeit */
      padding: 10px 0;
      text-align: center;    
      /* Wichtig: Standardmäßig ausgeblendet */
      display: none;
    }
    
    .error_message,
    .warning_message,
    .info_message,
    .success_message {
      margin-bottom: 2px;
      display: inline-block;
      width: 100%;
    }

    td.boxRight.test_results td.infoBoxContent {
      font-size: 12px;
    }

    ul.validation_results {
      list-style: none; 
      padding: 0; 
      margin: 10px 0;
    }
    
    ul.validation_results li {
      padding: 8px 0;
      border-bottom: 1px solid rgba(0,0,0,0.08);
      line-height: 1.6;
    }
    
    ul.validation_results li:last-child {
      border-bottom: none;
    }
    
    ul.validation_results li strong {
      display: inline-block;
      min-width: 180px;
      color: #555;
      font-weight: 600;
    }
    
    .validation_result_box {
      padding: 5px 10px;
      border-radius: 4px;
      border-left: 4px solid;
    }
    
    .validation_result_box.valid {
      background: #e8f5e9;
      border-left-color: #4caf50;
    }
    
    .validation_result_box.invalid {
      background: #ffebee;
      border-left-color: #f44336;
    }
    
    .validation_result_box h3 {
      margin-top: 0;
    }
    
    .validation_result_box.info {
      background: #e3f2fd;
      border-left-color: #2196f3;
    }
    
    .validation_result_box p {
      margin: 8px 0;
    }
    
    .validation_detail_box {
      margin-top: 15px;
      padding: 12px 15px;
      border-radius: 4px;
      border-left: 4px solid;
      background: #fff;
    }
    
    .validation_detail_box.conflicts {
      border-left-color: #f44336;
      background: #ffebee;
    }
    
    .validation_detail_box.warnings {
      border-left-color: #AF417E;
      background: #f3e5f5;
    }
    
    .validation_detail_box h4 {
      margin: 0 0 12px 0;
      font-size: 1.1em;
    }
    
    .validation_detail_box.conflicts h4 {
      color: #f44336;
    }
    
    .validation_detail_box.warnings h4 {
      color: #AF417E;
    }
    
    .validation_items {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    
    .validation_item {
      background: #fff;
      padding: 12px 15px;
      border-radius: 4px;
      border: 1px solid rgba(0, 0, 0, 0.1);
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    
    .validation_item .item_header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 8px;
      font-size: 1.05em;
    }
    
    .validation_item .item_badge {
      display: inline-block;
      padding: 3px 8px;
      background: #f44336;
      color: #fff;
      border-radius: 3px;
      font-size: 0.85em;
      font-weight: 600;
      text-transform: uppercase;
    }
    
    .validation_item .item_badge.secondary {
      background: #AF417E;
    }
    
    .validation_item .item_message {
      color: #555;
      line-height: 1.6;
      padding-left: 5px;
    }
    
    .validation_item .item_requirement {
      color: #555;
      margin: 6px 0;
      padding-left: 5px;
      line-height: 1.6;
    }
    
    .validation_item .item_requirement code {
      background: rgba(0, 0, 0, 0.05);
      padding: 2px 6px;
      border-radius: 3px;
      font-family: 'Courier New', monospace;
      font-size: 0.95em;
      color: #d32f2f;
    }
    
    .validation_item .item_loaded {
      color: #666;
      font-size: 0.95em;
      padding-left: 5px;
      margin-top: 4px;
    }
    
    /* Dashboard Styles */
    .dashboard_stats {
      display: flex;
      gap: 15px;
      margin: 20px 0;
      flex-wrap: wrap;
    }
    
    .stat_box {
      flex: 1;
      min-width: 150px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .stat_box .stat_icon {
      font-size: 32px;
      margin-bottom: 10px;
    }
    
    .stat_box .stat_value {
      font-size: 28px;
      font-weight: bold;
      color: #AF417E;
      margin-bottom: 5px;
    }
    
    .stat_box .stat_label {
      font-size: 11px;
      color: #666;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .stat_box.warning {
      border: 2px solid #ff9800;
      background: #fff3e0;
    }
    
    .stat_box.warning .stat_value {
      color: #f57c00;
    }
    
    .dashboard_info_box {
      padding: 15px;
      border-radius: 4px;
      border-left: 4px solid;
      margin: 10px 0;
      line-height: 1.8;
    }
    
    .dashboard_info_box.valid {
      background: #e8f5e9;
      border-left-color: #4caf50;
    }
    
    .dashboard_info_box.info {
      background: #e3f2fd;
      border-left-color: #2196f3;
    }
    
    .project_list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 15px;
    }
    
    .project_item {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 12px 15px;
      transition: all 0.2s;
    }
    
    .project_item:hover {
      border-color: #AF417E;
      box-shadow: 0 2px 4px rgba(175, 65, 126, 0.1);
    }
    
    .project_item.loaded {
      border-left: 4px solid #4caf50;
      background: #f9fff9;
    }
    
    .project_item.selectable {
      display: flex;
      align-items: center;
      gap: 10px;
      transition: all 0.2s;
    }
    
    .project_item.selectable:hover {
      background: #f0f0f0;
      transform: translateY(-1px);
    }
    
    .project_item.selectable input[type="checkbox"] {
      width: auto;
      margin: 0;
    }
    
    .project_header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 5px;
    }
    
    .project_badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 3px;
      font-size: 0.85em;
      font-weight: 600;
    }
    
    .project_badge.loaded {
      background: #4caf50;
      color: #fff;
    }
    
    .project_meta {
      font-size: 0.9em;
      color: #666;
    }
    
    .dashboard_actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 15px;
    }
    
    .dashboard_action_btn {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 15px;
      background: #fff;
      border: 2px solid #ddd;
      border-radius: 4px;
      text-decoration: none;
      transition: all 0.2s;
      cursor: pointer;
    }
    
    .dashboard_action_btn:hover {
      border-color: #AF417E;
      background: #f9f9f9;
      text-decoration: none;
    }
    
    .dashboard_action_btn .action_icon {
      font-size: 24px;
      line-height: 1;
    }
    
    .dashboard_action_btn .action_label {
      font-size: 12px;
      font-weight: 600;
      color: #333;
    }
    
    div.magenta_bar {
      display: flex; 
      flex-direction: row; 
      justify-content: flex-start; 
      align-items: center; 
      background: #AF417E; 
      color: #ffffff; 
      border-radius: 4px; 
      margin: 0 0 5px 0; 
      padding: 4px 0 2px 0;
    }
    
    /* Graph Tab Styles */
    .graph_controls {
      display: flex;
      gap: 20px;
      align-items: flex-end;
      padding: 20px;
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 4px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    
    .control_group {
      display: flex;
      flex-direction: row;
      gap: 5px;
    }
    
    .control_group label {
      font-size: 0.9em;
    }

    .control_group button {
      margin: 0;
    }

    .graph_select {
      padding: 6px 10px;
      border: 1px solid #ccc;
      border-radius: 3px;
      font-size: 0.95em;
      min-width: 200px;
    }
    
    #graph_container {
      margin-top: 20px;
    }
    
    .graph_header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      padding-bottom: 10px;
      border-bottom: 2px solid #AF417E;
    }
    
    .graph_header h3 {
      margin: 0;
      color: #AF417E;
    }
    
    .graph_stats {
      font-size: 0.9em;
      color: #666;
    }
    
    #graph_network {
      border-radius: 4px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .graph_legend {
      margin-top: 20px;
      padding: 15px;
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    
    .legend_title {
      margin-bottom: 10px;
    }
    
    .legend_items {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    
    .legend_item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.9em;
    }
    
    .legend_node {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      display: inline-block;
      border: 2px solid #333;
    }
    
    .legend_node.root {
      background: #AF417E;
      border-color: #7d2e59;
    }
    
    .legend_node.direct {
      background: #4caf50;
      border-color: #2e7d32;
    }
    
    .legend_node.transitive {
      background: #2196f3;
      border-color: #1565c0;
    }
    
    .legend_edge {
      width: 40px;
      height: 2px;
      background: #999;
      display: inline-block;
      position: relative;
    }
    
    .legend_edge::after {
      content: '▶';
      position: absolute;
      right: -8px;
      top: -9px;
      font-size: 12px;
      color: #999;
    }
    
    /* Registry Browser Styles */
    .registry_controls {
      display: flex;
      gap: 15px;
      padding: 20px;
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 4px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    
    .registry_input {
      width: 100%;
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 3px;
      font-size: 0.95em;
    }
    
    .registry_package {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 15px;
      margin-bottom: 10px;
      transition: box-shadow 0.2s;
    }
    
    .registry_package:hover {
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .registry_package.has_duplicates {
      border-left: 4px solid #ff9800;
    }
    
    .registry_package_header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 10px;
    }
    
    .registry_package_name {
      font-weight: bold;
      font-size: 1.1em;
      color: #AF417E;
    }
    
    .registry_package_actions {
      display: flex;
      gap: 8px;
    }
    
    .registry_action_btn {
      padding: 4px 10px;
      background: #f1f1f1;
      border: 1px solid #ccc;
      border-radius: 3px;
      text-decoration: none;
      font-size: 0.85em;
      color: #333;
      cursor: pointer;
      transition: background 0.2s;
    }
    
    .registry_action_btn:hover {
      background: #AF417E;
      color: #fff;
      border-color: #AF417E;
      text-decoration: none;
    }
    
    .registry_package_description {
      color: #666;
      font-size: 0.9em;
      margin-bottom: 10px;
      line-height: 1.4;
    }
    
    .registry_package_versions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: 10px;
    }
    
    .registry_version {
      padding: 5px 10px;
      background: #e8f5e9;
      border: 1px solid #4caf50;
      border-radius: 3px;
      font-size: 0.85em;
    }
    
    .registry_version.duplicate {
      background: #fff3e0;
      border-color: #ff9800;
    }
    
    .registry_version_label {
      font-weight: bold;
      color: #333;
    }
    
    .registry_version_projects {
      color: #666;
      font-size: 0.9em;
      margin-left: 5px;
    }
    
    .registry_package_meta {
      display: flex;
      gap: 15px;
      margin-top: 10px;
      font-size: 0.85em;
      color: #999;
    }
    
    /* Cache Management Styles */
    .cache_status_box {
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 20px;
      margin-top: 20px;
    }
    
    .cache_status_box h3 {
      margin-top: 0;
      margin-bottom: 15px;
      color: #AF417E;
    }
    
    .cache_info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
    }
    
    .cache_info_item {
      display: flex;
      justify-content: space-between;
      padding: 10px;
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 3px;
    }
    
    .cache_label {
      font-weight: bold;
      color: #666;
    }
    
    .cache_value {
      color: #333;
    }
    
    .cache_actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    
    .cache_actions .button {
      padding: 10px 20px;
      font-size: 1em;
    }
    
    /* Logs Styles */
    .log_controls {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      margin: 20px 0;
      padding: 15px;
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    
    .log_entry {
      padding: 12px 15px;
      margin-bottom: 10px;
      background: #fff;
      border-left: 4px solid #ddd;
      border-radius: 4px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      transition: box-shadow 0.2s;
    }
    
    .log_entry:hover {
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    }
    
    .log_entry.level-DEBUG {
      border-left-color: #999;
    }
    
    .log_entry.level-INFO {
      border-left-color: #2196f3;
    }
    
    .log_entry.level-WARNING {
      border-left-color: #ff9800;
    }
    
    .log_entry.level-ERROR {
      border-left-color: #f44336;
      background: #ffebee;
    }
    
    .log_header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
    }
    
    .log_timestamp {
      font-size: 0.9em;
      color: #666;
      font-family: monospace;
    }
    
    .log_level {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 3px;
      font-size: 0.85em;
      font-weight: bold;
      text-transform: uppercase;
    }
    
    .log_level.DEBUG {
      background: #e0e0e0;
      color: #666;
    }
    
    .log_level.INFO {
      background: #e3f2fd;
      color: #1976d2;
    }
    
    .log_level.WARNING {
      background: #fff3e0;
      color: #f57c00;
    }
    
    .log_level.ERROR {
      background: #ffcdd2;
      color: #c62828;
    }
    
    .log_project {
      display: inline-block;
      padding: 2px 8px;
      background: #f5f5f5;
      border-radius: 3px;
      font-size: 0.85em;
      color: #666;
      margin-left: 10px;
    }
    
    .log_message {
      color: #333;
      line-height: 1.5;
      word-break: break-word;
    }

/* Dokumentations-Accordion */
.docs_accordion {
    margin: 20px 0;
}

.docs_section {
    margin-bottom: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    overflow: hidden;
}

.docs_header {
    display: flex;
    align-items: center;
    padding: 15px;
    background-color: #f9f9f9;
    cursor: pointer;
    user-select: none;
    transition: background-color 0.2s ease;
}

.docs_header:hover {
    background-color: #f5f5f5;
}

.docs_section.active .docs_header {
    background-color: #e8f4f8;
}

.docs_icon {
    flex-shrink: 0;
    width: 20px;
    font-size: 14px;
    margin-right: 12px;
    transition: transform 0.2s ease;
    display: inline-block;
}

.docs_section.active .docs_icon {
    transform: rotate(90deg);
}

.docs_header h3 {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}

.docs_content {
    padding: 20px;
    background-color: #fff;
    border-top: 1px solid #eee;
    display: none;
}

.docs_section.active .docs_content {
    display: block;
}

.docs_content h4 {
    margin-top: 0;
    color: #2196f3;
}

.docs_content pre {
    background-color: #f5f5f5;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 12px;
    overflow-x: auto;
}

.docs_content code {
    background-color: #f5f5f5;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: 'Courier New', Courier, monospace;
    font-size: 13px;
}

.docs_content pre code {
    background-color: transparent;
    padding: 0;
}

.docs_content ul, 
.docs_content ol {
    margin-left: 20px;
}

.docs_content li {
    margin-bottom: 8px;
}

.docs_content table {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
}

.docs_content table th,
.docs_content table td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}

.docs_content table th {
    background-color: #f5f5f5;
    font-weight: 600;
}

.docs_content table tr:nth-child(even) {
    background-color: #fafafa;
}

.dashboard_info_box {
    padding: 15px;
    border-radius: 4px;
    margin: 10px 0;
}

.dashboard_info_box.info {
    background-color: #e3f2fd;
    border-left: 4px solid #2196f3;
}

.dashboard_info_box.valid {
    background-color: #e8f5e9;
    border-left: 4px solid #4caf50;
}

.dashboard_info_box.warning {
    background-color: #fff3e0;
    border-left: 4px solid #ff9800;
}
</style>
<?php } ?>