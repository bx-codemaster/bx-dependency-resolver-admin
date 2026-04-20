<?php
/**
 * BX Dependency Resolver - English Language File (Admin)
 * 
 * Provides all text constants for the admin interface of the BX Dependency Resolver module.
 * This file contains server-side PHP constants and JavaScript translations.
 * 
 * @package BX_Dependency_Resolver
 * @version 1.0.0
 * @author BX Development Team
 */

// ============================================================================
// SERVER-SIDE CONSTANTS (PHP)
// ============================================================================

// --- Server-side Constants for Admin Actions ---
define('TEXT_ERROR_LOG_SEMVER_NOT_AVAILABLE', 'BX Dependency Resolver: modified_semver not available - ');
define('TEXT_ERROR_NO_PROJECT_SELECTED', 'Please select at least one project.');
define('TEXT_VALIDATION_SUCCESS', 'Validation successful: %d project(s) checked - No conflicts found! ✓');
define('TEXT_VALIDATION_WITH_WARNINGS', 'Validation complete: %d project(s) checked - %d warning(s) found');
define('TEXT_VALIDATION_FAILED', 'Validation failed: %d conflict(s) found!');
define('TEXT_VALIDATION_ERROR', 'Validation error: ');
define('TEXT_ERROR_NO_PROJECT_PROVIDED', 'No project specified');
define('TEXT_ERROR_COMPOSER_LOCK_NOT_FOUND', 'composer.lock not found');
define('TEXT_ERROR_INVALID_COMPOSER_LOCK', 'Invalid composer.lock');
define('TEXT_CACHE_DELETED_SUCCESS', 'Cache successfully deleted');
define('TEXT_CACHE_DELETE_FAILED', 'Could not delete cache file');
define('TEXT_CACHE_NOT_FOUND', 'No cache available');
define('TEXT_CACHE_REBUILT_SUCCESS', 'Cache successfully rebuilt');
define('TEXT_CACHE_CREATED_EMPTY', 'Cache created (no packages found)');
define('TEXT_LOGS_DELETED_SUCCESS', 'Logs successfully deleted');
define('TEXT_LOGS_DELETE_FAILED', 'Could not delete log file');
define('TEXT_LOGS_NOT_FOUND', 'No logs available');
define('TEXT_EXPORT_DOT_TITLE', 'Export as Graphviz DOT for professional visualization');
define('TEXT_EXPORT_MERMAID_TITLE', 'Export as Mermaid for GitHub/Markdown');
define('TEXT_EXPORT_JSON_TITLE', 'Export as JSON for APIs and JavaScript');
define('TEXT_VALIDATION_NO_RESULTS', 'No validation results available.');
define('TEXT_VALIDATION_NO_RESULTS_HINT', 'Select projects in the "Validation" tab and start validation.');

// --- UI Text Constants ---
define('TEXT_PAGE_TITLE', 'BX Dependency Resolver');
define('TEXT_PAGE_SUBTITLE', 'Intelligent Management of Isolated Composer Libraries');
define('TEXT_PAGE_SUBTITLE_FULL', 'Intelligent Management of Isolated Composer Libraries for modified eCommerce');
define('TEXT_TAB_DASHBOARD', 'Dashboard');
define('TEXT_TAB_VALIDATION', 'Validation');
define('TEXT_TAB_GRAPH', 'Dependency Graph');
define('TEXT_TAB_REGISTRY', 'Registry Browser');
define('TEXT_TAB_CACHE', 'Cache Management');
define('TEXT_TAB_LOGS', 'Logs');
define('TEXT_TAB_DOCS', 'Documentation');
define('TEXT_DASHBOARD_OVERVIEW', 'Overview of all Composer projects and package dependencies');
define('TEXT_STAT_AVAILABLE_PROJECTS', 'Available Projects');
define('TEXT_STAT_UNIQUE_PACKAGES', 'Unique Packages');
define('TEXT_STAT_MULTIPLE_VERSIONS', 'Multiple Versions');
define('TEXT_CACHE_STATUS_TITLE', 'Cache Status');
define('TEXT_CACHE_ACTIVE', '✓ Cache active');
define('TEXT_CACHE_AGE', 'Age');
define('TEXT_CACHE_SIZE', 'Size');
define('TEXT_CACHE_LIFETIME', 'Lifetime');
define('TEXT_CACHE_NOT_AVAILABLE', '⚠ No cache available');
define('TEXT_CACHE_AUTO_CREATE', 'Cache will be created automatically on next access.');
define('TEXT_AVAILABLE_PROJECTS_TITLE', 'Available Projects');
define('TEXT_PROJECT_LOADED_BADGE', '✓ loaded');
define('TEXT_PROJECT_PACKAGES', 'Packages');
define('TEXT_PROJECT_AUTOLOAD_AVAILABLE', 'autoload.php available');
define('TEXT_QUICK_ACCESS_TITLE', 'Quick Access');
define('TEXT_QUICK_ACCESS_VALIDATION', 'Start validation');
define('TEXT_QUICK_ACCESS_CACHE', 'Manage cache');
define('TEXT_QUICK_ACCESS_REGISTRY', 'Search registry');
define('TEXT_QUICK_ACCESS_DOCS', 'Documentation');

// --- Validation Tab ---
define('TEXT_VALIDATION_TAB_TITLE', 'Project Validation');
define('TEXT_VALIDATION_TAB_DESCRIPTION', 'Select projects to validate.<br>The system checks for conflicts between package versions and transitive dependencies without loading them (smoke test).');
define('TEXT_VALIDATION_AVAILABLE_PROJECTS', 'Available Projects');
define('TEXT_VALIDATION_NO_PROJECTS_FOUND', 'No projects found in:');
define('TEXT_VALIDATION_START_BUTTON', 'Start validation');
define('TEXT_VALIDATION_RESET_BUTTON', 'Reset');
define('TEXT_VALIDATION_SIMULATE_BUTTON', 'Simulate error messages');

// --- Graph Tab ---
define('TEXT_GRAPH_TAB_TITLE', 'Dependency Graph');
define('TEXT_GRAPH_TAB_DESCRIPTION', 'Visualization of package dependencies as interactive graph');
define('TEXT_GRAPH_SELECT_PROJECT_LABEL', 'Select project:');
define('TEXT_GRAPH_SELECT_PROJECT_OPTION', '-- Select project --');
define('TEXT_GRAPH_SHOW_TRANSITIVE', 'Show transitive dependencies');
define('TEXT_GRAPH_LAYOUT_LABEL', 'Layout:');
define('TEXT_GRAPH_LAYOUT_HIERARCHICAL', 'Hierarchical');
define('TEXT_GRAPH_LAYOUT_FORCE', 'Force-Directed');
define('TEXT_GRAPH_GENERATE_BUTTON', 'Generate graph');

// --- Graph Export ---
define('TEXT_GRAPH_EXPORT_TITLE', '📥 Graph Export');
define('TEXT_GRAPH_EXPORT_DESCRIPTION', 'Export the dependency graph in various formats for documentation and visualization.');
define('TEXT_GRAPH_EXPORT_TYPE_LABEL', 'Graph type:');
define('TEXT_GRAPH_EXPORT_TYPE_PROJECT', 'Project-Level (Project Dependencies)');
define('TEXT_GRAPH_EXPORT_TYPE_PACKAGE', 'Package-Level (Package Usage)');
define('TEXT_GRAPH_EXPORT_VERSIONS', 'Include versions');
define('TEXT_GRAPH_EXPORT_HINT', 'ℹ️ Note:');

// --- Graph Display ---
define('TEXT_GRAPH_NODES', 'Nodes');
define('TEXT_GRAPH_EDGES', 'Edges');
define('TEXT_GRAPH_LEGEND_TITLE', 'Legend:');
define('TEXT_GRAPH_LEGEND_ROOT', 'Root Project');
define('TEXT_GRAPH_LEGEND_DIRECT', 'Direct Dependency');
define('TEXT_GRAPH_LEGEND_TRANSITIVE', 'Transitive Dependency');
define('TEXT_GRAPH_LEGEND_RELATIONSHIP', 'Dependency');
define('TEXT_GRAPH_LOADING', 'Generating graph...');
define('TEXT_GRAPH_INFO_SELECT', 'Select a project to visualize the dependency graph.');
define('TEXT_GRAPH_INFO_DESCRIPTION', 'The graph shows all package dependencies and their relationships.');

// --- Registry Browser Tab ---
define('TEXT_REGISTRY_TAB_TITLE', 'Registry Browser');
define('TEXT_REGISTRY_TAB_DESCRIPTION', 'Browse all registered packages from all projects');
define('TEXT_REGISTRY_SEARCH_LABEL', 'Search:');
define('TEXT_REGISTRY_SEARCH_PLACEHOLDER', 'Enter package name...');
define('TEXT_REGISTRY_PROJECT_FILTER_LABEL', 'Project filter:');
define('TEXT_REGISTRY_PROJECT_FILTER_ALL', '-- All projects --');
define('TEXT_REGISTRY_SORT_LABEL', 'Sort by:');
define('TEXT_REGISTRY_SORT_NAME', 'Name (A-Z)');
define('TEXT_REGISTRY_SORT_USAGE', 'Usage');
define('TEXT_REGISTRY_SORT_VERSIONS', 'Versions');
define('TEXT_REGISTRY_SHOW_DUPLICATES', 'Only multiple versions');

// --- Registry Stats and Display ---
define('TEXT_REGISTRY_STATS_TITLE', 'Registry Statistics:');
define('TEXT_REGISTRY_STATS_PACKAGES', 'Packages');
define('TEXT_REGISTRY_STATS_DISPLAYED', 'displayed');
define('TEXT_REGISTRY_STATS_MULTIPLE_VERSIONS', 'with multiple versions');
define('TEXT_REGISTRY_LOADING', 'Loading package registry...');
define('TEXT_REGISTRY_NO_RESULTS', 'No packages found');

// --- Cache Management Tab ---
define('TEXT_CACHE_TAB_TITLE', 'Cache Management');
define('TEXT_CACHE_TAB_DESCRIPTION', 'Manage the package registry cache');
define('TEXT_CACHE_STATUS_LABEL_AGE', '⏰ Age:');
define('TEXT_CACHE_STATUS_LABEL_SIZE', '💾 Size:');
define('TEXT_CACHE_STATUS_LABEL_CREATED', '📅 Created:');
define('TEXT_CACHE_STATUS_LABEL_LIFETIME', '⌛ Lifetime:');
define('TEXT_CACHE_STATUS_LABEL_STATUS', '✅ Status:');
define('TEXT_CACHE_STATUS_MINUTES', 'minutes');
define('TEXT_CACHE_STATUS_ACTIVE', 'Active');
define('TEXT_CACHE_NOT_CREATED', 'Cache has not been created yet or was deleted.');
define('TEXT_CACHE_ACTIONS_TITLE', 'Actions');
define('TEXT_CACHE_BUTTON_DELETE', '🗑️ Delete cache');
define('TEXT_CACHE_BUTTON_REBUILD', '🔄 Rebuild cache');
define('TEXT_CACHE_BUTTON_CREATE', '➕ Create cache');
define('TEXT_CACHE_INFO_TITLE', 'ℹ️ Information');
define('TEXT_CACHE_INFO_WHAT_IS', 'What is the cache?');
define('TEXT_CACHE_INFO_WHAT_IS_TEXT', 'The package registry cache stores all information about available packages from all projects.<br>This significantly speeds up access as not all composer.lock files need to be read each time.');
define('TEXT_CACHE_INFO_WHEN_DELETE', 'When should the cache be deleted?');
define('TEXT_CACHE_INFO_WHEN_DELETE_1', '• After installing new packages');
define('TEXT_CACHE_INFO_WHEN_DELETE_2', '• After updating package versions');
define('TEXT_CACHE_INFO_WHEN_DELETE_3', '• When having issues with package display');
define('TEXT_CACHE_INFO_WHEN_DELETE_4', '• Cache automatically rebuilds after 60 minutes');

// --- Logs Tab ---
define('TEXT_LOGS_TAB_TITLE', 'Logs');
define('TEXT_LOGS_TAB_DESCRIPTION', 'System logs and debug information of BX Dependency Resolver');
define('TEXT_LOGS_LEVEL_FILTER_LABEL', 'Level filter:');
define('TEXT_LOGS_LEVEL_FILTER_ALL', '-- All levels --');
define('TEXT_LOGS_BUTTON_REFRESH', '🔄 Refresh');
define('TEXT_LOGS_BUTTON_DELETE', '🗑️ Delete logs');
define('TEXT_LOGS_STATS_TITLE', 'Log Statistics:');
define('TEXT_LOGS_STATS_ENTRIES', 'Entries');
define('TEXT_LOGS_STATS_DISPLAYED', 'displayed');
define('TEXT_LOGS_STATS_SIZE', 'Size:');
define('TEXT_LOGS_LOADING', 'Loading logs...');
define('TEXT_LOGS_NO_LOGS_TITLE', 'No logs available');
define('TEXT_LOGS_NO_LOGS_INFO', 'Logs are created automatically when the system is used.');
define('TEXT_LOGS_INFO_TITLE', 'ℹ️ Information');
define('TEXT_LOGS_INFO_WHAT_LOGGED', 'What is logged?');
define('TEXT_LOGS_INFO_WHAT_LOGGED_1', '• Package loading operations (requireSingle, requireMultiple)');
define('TEXT_LOGS_INFO_WHAT_LOGGED_2', '• Validation results');
define('TEXT_LOGS_INFO_WHAT_LOGGED_3', '• Cache operations (create, load, invalidation)');
define('TEXT_LOGS_INFO_WHAT_LOGGED_4', '• Errors and warnings for package conflicts');
define('TEXT_LOGS_INFO_LEVEL_TITLE', 'Log levels:');
define('TEXT_LOGS_INFO_LEVEL_DEBUG', '• <span style="color: #999;"><strong>DEBUG</strong></span> - Detailed developer information');
define('TEXT_LOGS_INFO_LEVEL_INFO', '• <span style="color: #2196f3;"><strong>INFO</strong></span> - General information');
define('TEXT_LOGS_INFO_LEVEL_WARNING', '• <span style="color: #ff9800;"><strong>WARNING</strong></span> - Warnings (e.g., transitive conflicts)');
define('TEXT_LOGS_INFO_LEVEL_ERROR', '• <span style="color: #f44336;"><strong>ERROR</strong></span> - Errors affecting functionality');
define('TEXT_LOGS_INFO_HINT', '<strong>Note:</strong> Display shows the last 100 log entries. Older entries remain stored in the log file.');

// --- Sidebar - Validation Result ---
define('TEXT_SIDEBAR_VALIDATION_RESULT_TITLE', 'Validation Result');
define('TEXT_SIDEBAR_VALIDATION_PROJECTS_CHECKED', 'Projects checked:');
define('TEXT_SIDEBAR_VALIDATION_CONFLICTS', 'Conflicts:');
define('TEXT_SIDEBAR_VALIDATION_TRANSITIVE_WARNINGS', 'Transitive warnings:');
define('TEXT_SIDEBAR_VALIDATION_STATUS', 'Status:');
define('TEXT_SIDEBAR_VALIDATION_STATUS_VALID', '✓ VALID');
define('TEXT_SIDEBAR_VALIDATION_STATUS_VALID_WITH_WARNINGS', '⚠ VALID WITH WARNINGS');
define('TEXT_SIDEBAR_VALIDATION_STATUS_CONFLICTS_FOUND', '✗ CONFLICTS FOUND');

// --- Sidebar - Conflict Details ---
define('TEXT_SIDEBAR_CONFLICTS_TITLE', '🚫 Conflicts');

// --- Sidebar - Warning Details ---
define('TEXT_SIDEBAR_WARNINGS_TITLE', '⚠ Transitive Dependency Warnings');
define('TEXT_SIDEBAR_WARNINGS_REQUIRES_BADGE', 'requires');
define('TEXT_SIDEBAR_WARNINGS_LOADED_PREFIX', 'Loaded:');
define('TEXT_SIDEBAR_WARNINGS_LOADED_BY', 'by');

// --- Sidebar - No Results ---
define('TEXT_SIDEBAR_NO_RESULTS_TITLE', 'Information');

// --- Sidebar - System Info ---
define('TEXT_SIDEBAR_SYSTEM_INFO_TITLE', 'System Info');
define('TEXT_SIDEBAR_SYSTEM_INFO_MODULE_TITLE', 'BX Dependency Resolver');
define('TEXT_SIDEBAR_SYSTEM_INFO_VERSION', 'Version:');
define('TEXT_SIDEBAR_SYSTEM_INFO_CACHE_PATH', 'Cache path:');
define('TEXT_SIDEBAR_SYSTEM_INFO_BASE_PATH', 'Base path:');
define('TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME', 'Cache lifetime:');
define('TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME_VALUE', '60 minutes');

// --- Documentation Tab ---
define('TEXT_DOCS_TAB_TITLE', 'Documentation');
define('TEXT_DOCS_TAB_SUBTITLE', 'Complete guide for using BX Dependency Resolver');
define('TEXT_DOCS_EXPAND_ALL', 'Expand all');
define('TEXT_DOCS_COLLAPSE_ALL', 'Collapse all');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VERSION', 'Version');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_AUTHOR', 'Author');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_STATUS', 'Status');

// --- Status Messages ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_STATUS_INSTALLED', 'Installed');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_STATUS_NOT_INSTALLED', 'Not installed');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_STATUS_ACTIVE', 'Active');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_STATUS_INACTIVE', 'Inactive');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_STATUS_ERROR', 'Error');

// --- Button Labels ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_INSTALL', 'Install');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_UNINSTALL', 'Uninstall');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_UPDATE', 'Update');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_CONFIGURE', 'Configure');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_SAVE', 'Save');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_CANCEL', 'Cancel');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_REFRESH', 'Refresh');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_CLEAR_CACHE', 'Clear cache');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_VIEW_LOGS', 'View logs');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_BUTTON_EXPORT', 'Export');

// --- UI Elements ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_DASHBOARD', 'Dashboard');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_PROJECTS', 'Projects');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_DEPENDENCIES', 'Dependencies');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_CACHE', 'Cache Management');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_LOGS', 'Logs');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_VALIDATION', 'Validation');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_REGISTRY', 'Registry Browser');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_GRAPH', 'Dependency Graph');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_DOCS', 'Documentation');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TAB_SETTINGS', 'Settings');

// --- Dashboard ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_TITLE', 'BX Dependency Resolver - Dashboard');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_WELCOME', 'Welcome to BX Dependency Resolver');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_DESCRIPTION', 'Central management for Composer dependencies with isolated projects, intelligent caching, and comprehensive monitoring.');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_QUICK_STATS', 'Quick Statistics');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_TOTAL_PROJECTS', 'Total Projects');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_ACTIVE_PROJECTS', 'Active Projects');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_TOTAL_DEPENDENCIES', 'Total Dependencies');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_CACHE_SIZE', 'Cache Size');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_LAST_UPDATE', 'Last Update');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_SYSTEM_STATUS', 'System Status');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_ALL_OK', 'All systems operational');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_WARNINGS', 'Warnings detected');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DASHBOARD_ERRORS', 'Errors detected');

// --- Projects Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_TITLE', 'Registered Projects');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_DESCRIPTION', 'Overview of all registered projects in the system');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_TABLE_ID', 'ID');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_TABLE_NAME', 'Project Name');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_TABLE_PATH', 'Path');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_TABLE_DEPENDENCIES', 'Dependencies');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_TABLE_STATUS', 'Status');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_TABLE_ACTIONS', 'Actions');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_NO_DATA', 'No projects registered yet');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_PROJECTS_LOADING', 'Loading project data...');

// --- Dependencies Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_TITLE', 'Loaded Dependencies');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_DESCRIPTION', 'Overview of all currently loaded Composer packages');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_TABLE_PACKAGE', 'Package');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_TABLE_VERSION', 'Version');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_TABLE_PROJECT', 'Project');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_TABLE_PATH', 'Path');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_TABLE_LOADED', 'Loaded');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_NO_DATA', 'No dependencies loaded yet');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DEPENDENCIES_LOADING', 'Loading dependency data...');

// --- Cache Management Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_TITLE', 'Cache Management');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_DESCRIPTION', 'Manage the internal cache of the Dependency Resolver');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_STATUS', 'Cache Status');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_ENABLED', 'Enabled');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_DISABLED', 'Disabled');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_SIZE_LABEL', 'Current Cache Size');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_ENTRIES', 'Cache Entries');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_LAST_CLEARED', 'Last Cleared');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_ACTIONS', 'Actions');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_CLEAR_ALL', 'Clear Complete Cache');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_CLEAR_PROJECT', 'Clear Project Cache');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_REBUILD', 'Rebuild Cache');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_CLEARED_SUCCESS', 'Cache successfully cleared');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_CACHE_CLEARED_ERROR', 'Error clearing cache');

// --- Logs Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_TITLE', 'System Logs');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_DESCRIPTION', 'View and analyze system logs');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_FILTER', 'Filter Logs');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_LEVEL_ALL', 'All Levels');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_LEVEL_INFO', 'Info');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_LEVEL_WARNING', 'Warning');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_LEVEL_ERROR', 'Error');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_LEVEL_DEBUG', 'Debug');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_TABLE_TIME', 'Time');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_TABLE_LEVEL', 'Level');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_TABLE_MESSAGE', 'Message');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_TABLE_CONTEXT', 'Context');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_NO_DATA', 'No log entries available');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_LOADING', 'Loading log data...');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_CLEAR', 'Clear Logs');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_LOGS_EXPORT', 'Export Logs');

// --- Validation Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_TITLE', 'Dependency Validation');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_DESCRIPTION', 'Check dependencies for conflicts and issues');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_RUN', 'Run Validation');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_RUNNING', 'Validation in progress...');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_COMPLETE', 'Validation complete');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_RESULTS', 'Validation Results');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_NO_ISSUES', 'No issues detected');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_ISSUES_FOUND', 'Issues detected');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_CONFLICTS', 'Conflicts');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_MISSING', 'Missing Dependencies');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_OUTDATED', 'Outdated Packages');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_VALIDATION_RECOMMENDATIONS', 'Recommendations');

// --- Registry Browser Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_TITLE', 'Class Registry Browser');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_DESCRIPTION', 'Explore the central class registry');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_SEARCH', 'Search Classes');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_SEARCH_PLACEHOLDER', 'Enter class name or namespace...');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_TABLE_CLASS', 'Class');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_TABLE_PROJECT', 'Project');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_TABLE_FILE', 'File');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_TABLE_VENDOR', 'Vendor');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_NO_DATA', 'No classes registered');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_LOADING', 'Loading registry data...');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_TOTAL_CLASSES', 'Total Classes');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_REGISTRY_CONFLICTS', 'Conflicts Detected');

// --- Dependency Graph Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_TITLE', 'Dependency Graph');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_DESCRIPTION', 'Visual representation of project dependencies');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_LOADING', 'Loading graph...');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_NO_DATA', 'No dependencies to display');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_LEGEND', 'Legend');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_PROJECT_NODE', 'Project');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_PACKAGE_NODE', 'Package');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_DEPENDENCY_EDGE', 'Dependency');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_CONTROLS', 'Controls');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_ZOOM_IN', 'Zoom In');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_ZOOM_OUT', 'Zoom Out');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_RESET', 'Reset View');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_GRAPH_EXPORT_IMAGE', 'Export as Image');

// --- Documentation Tab ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_TAB_TITLE', 'Documentation');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_EXPAND_ALL', 'Expand All');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_COLLAPSE_ALL', 'Collapse All');

// Documentation Section 1: Overview
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION1_TITLE', '1. System Overview');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION1_CONTENT', '
<h4>What is BX Dependency Resolver?</h4>
<p>BX Dependency Resolver is a <strong>central management system for Composer dependencies</strong> in modified eCommerce environments. It enables <strong>isolated execution of multiple projects</strong> within a single PHP request while ensuring <strong>reliable dependency resolution</strong>.</p>

<div class="dashboard_info_box info">
    <strong>💡 Key Concept:</strong> Instead of having one global vendor/ directory, each module can have its own Composer packages — completely isolated from other modules.
</div>

<h4>Core Features</h4>
<ul>
    <li><strong>Project Isolation:</strong> Each project has its own vendor/ directory — dependencies of one project do not interfere with others (physically isolated).</li>
    <li><strong>Central Class Registry:</strong> All classes are managed centrally to avoid conflicts. First-Come-First-Serve principle when loading classes.</li>
    <li><strong>Intelligent Caching:</strong> Class mappings are cached for maximum performance. Automatic invalidation when composer.json changes.</li>
    <li><strong>Comprehensive Monitoring:</strong> Real-time insights into loaded projects, dependencies, and potential conflicts.</li>
    <li><strong>Simple Integration:</strong> Projects can be registered with a single line of code.</li>
</ul>

<h4>When Should You Use This?</h4>
<p>BX Dependency Resolver is ideal when:</p>
<ul>
    <li>Multiple modules/extensions need different versions of the same library</li>
    <li>You want to avoid dependency hell in large modified eCommerce installations</li>
    <li>You need clear separation between module dependencies</li>
    <li>You want to monitor and analyze all loaded dependencies</li>
</ul>

<div class="dashboard_info_box warning">
    <strong>⚠️ Important:</strong> BX Dependency Resolver manages isolated <em>vendor/</em> directories but loads classes globally per request. Only one version of a class can be active per request (First-Come-First-Serve).
</div>
');

// Documentation Section 2: Integration
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION2_TITLE', '2. Integration into Projects');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION2_CONTENT', '
<h4>Basic Integration</h4>
<p>To integrate BX Dependency Resolver into your module, you need <strong>two files</strong>:</p>

<ol>
    <li><strong>composer.json</strong> — Your Composer configuration</li>
    <li><strong>PHP code for registration</strong> — One line to register your project</li>
</ol>

<h4>Step 1: Create composer.json</h4>
<p>Place a <code>composer.json</code> in your module\'s root directory:</p>

<pre><code>{
    "name": "bx/my-module",
    "description": "My custom module for modified eCommerce",
    "type": "project",
    "require": {
        "php": ">=7.4",
        "guzzlehttp/guzzle": "^7.0",
        "monolog/monolog": "^2.0"
    },
    "autoload": {
        "psr-4": {
            "BX\\\\MyModule\\\\": "src/"
        }
    }
}</code></pre>

<div class="dashboard_info_box info">
    <strong>💡 Tip:</strong> Use semantic versioning (^7.0, ~2.3, etc.) to ensure compatibility with other projects.
</div>

<h4>Step 2: Register Project</h4>
<p>Register your project with <strong>one line of code</strong> (e.g., in <code>modules/bx_my_module.php</code>):</p>

<pre><code>// Initialize Dependency Resolver
require_once DIR_FS_CATALOG . \'classes/BxDependencyResolver.php\';
BxDependencyResolver::registerProject(
    \'bx_my_module\',           // Unique project ID
    DIR_FS_CATALOG . \'modules/bx_my_module/\'  // Path to your module
);</code></pre>

<h4>Step 3: Install Dependencies</h4>
<p>Run Composer in your module directory:</p>

<pre><code>cd modules/bx_my_module/
composer install</code></pre>

<p>Or use Composer\'s absolute path option:</p>

<pre><code>php -r "require \\\'../../classes/BxDependencyResolver.php\\\'; BxDependencyResolver::registerProject(\\\'bx_my_module\\\', \\\'./\\\');"
composer install --working-dir=modules/bx_my_module/</code></pre>

<h4>Step 4: Use Dependencies</h4>
<p>After registration, all dependencies are <strong>automatically available</strong>:</p>

<pre><code>use GuzzleHttp\\Client;
use Monolog\\Logger;

// Dependencies are loaded automatically — no manual require_once
$client = new Client();
$logger = new Logger(\'my-module\');</code></pre>

<div class="dashboard_info_box valid">
    <strong>✓ Done!</strong> Your project is now fully integrated. BX Dependency Resolver automatically handles class loading and dependency management.
</div>

<h4>Project Structure Example</h4>
<pre><code>modules/bx_my_module/
├── composer.json          ← Your Composer configuration
├── composer.lock          ← Auto-generated version lock
├── vendor/                ← Auto-generated by Composer
│   ├── autoload.php
│   ├── guzzlehttp/
│   └── monolog/
├── src/                   ← Your module code (PSR-4)
│   ├── Service.php
│   └── Controller.php
└── bx_my_module.php       ← Main module file with registerProject()</code></pre>
');

// Documentation Section 3: API Reference
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION3_TITLE', '3. API Reference');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION3_CONTENT', '
<h4>Class: BxDependencyResolver</h4>
<p>The main class providing all core functionality.</p>

<h4>Static Methods</h4>

<table class="docs_api_table">
    <thead>
        <tr>
            <th>Method</th>
            <th>Parameters</th>
            <th>Return</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>registerProject()</code></td>
            <td>
                <code>$projectId</code> (string)<br>
                <code>$basePath</code> (string)
            </td>
            <td><code>bool</code></td>
            <td>Registers a new project with its Composer dependencies. Returns <code>true</code> on success.</td>
        </tr>
        <tr>
            <td><code>getProjects()</code></td>
            <td>—</td>
            <td><code>array</code></td>
            <td>Returns all registered projects with their metadata (ID, path, dependencies, status).</td>
        </tr>
        <tr>
            <td><code>getDependencies()</code></td>
            <td><code>$projectId</code> (string, optional)</td>
            <td><code>array</code></td>
            <td>Returns all loaded dependencies. If <code>$projectId</code> is specified, only that project\'s dependencies.</td>
        </tr>
        <tr>
            <td><code>clearCache()</code></td>
            <td><code>$projectId</code> (string, optional)</td>
            <td><code>bool</code></td>
            <td>Clears the cache. If <code>$projectId</code> is specified, only that project\'s cache is cleared.</td>
        </tr>
        <tr>
            <td><code>validateDependencies()</code></td>
            <td><code>$projectId</code> (string, optional)</td>
            <td><code>array</code></td>
            <td>Validates dependencies for conflicts and compatibility issues. Returns a report array.</td>
        </tr>
        <tr>
            <td><code>getRegistry()</code></td>
            <td>—</td>
            <td><code>array</code></td>
            <td>Returns the complete class registry with all registered classes and their paths.</td>
        </tr>
        <tr>
            <td><code>isProjectRegistered()</code></td>
            <td><code>$projectId</code> (string)</td>
            <td><code>bool</code></td>
            <td>Checks if a project is already registered.</td>
        </tr>
        <tr>
            <td><code>getProjectPath()</code></td>
            <td><code>$projectId</code> (string)</td>
            <td><code>string|null</code></td>
            <td>Returns the path of a registered project, or <code>null</code> if not found.</td>
        </tr>
    </tbody>
</table>

<h4>Usage Examples</h4>

<h5>Register a Project</h5>
<pre><code>BxDependencyResolver::registerProject(
    \'bx_rma\',                              // Unique project ID
    DIR_FS_CATALOG . \'modules/bx_rma/\'     // Absolute path
);

// Check registration
if (BxDependencyResolver::isProjectRegistered(\'bx_rma\')) {
    echo "Project successfully registered!";
}</code></pre>

<h5>Retrieve Project Information</h5>
<pre><code>// All projects
$projects = BxDependencyResolver::getProjects();
foreach ($projects as $project) {
    echo "{$project[\'id\']} - {$project[\'path\']}\\n";
}

// Specific project path
$path = BxDependencyResolver::getProjectPath(\'bx_rma\');
echo "RMA Module is in: " . $path;</code></pre>

<h5>Dependencies and Registry</h5>
<pre><code>// All dependencies
$deps = BxDependencyResolver::getDependencies();
foreach ($deps as $package => $info) {
    echo "{$package} ({$info[\'version\']}) from {$info[\'project\']}\\n";
}

// Class registry
$registry = BxDependencyResolver::getRegistry();
echo "Total classes: " . count($registry);</code></pre>

<h5>Cache Management</h5>
<pre><code>// Clear entire cache
BxDependencyResolver::clearCache();

// Clear cache for specific project
BxDependencyResolver::clearCache(\'bx_rma\');

// Rebuild cache by re-registering
BxDependencyResolver::clearCache();
BxDependencyResolver::registerProject(\'bx_rma\', DIR_FS_CATALOG . \'modules/bx_rma/\');</code></pre>

<h5>Validation</h5>
<pre><code>// Validate all projects
$report = BxDependencyResolver::validateDependencies();
if (!empty($report[\'conflicts\'])) {
    foreach ($report[\'conflicts\'] as $conflict) {
        echo "Conflict: {$conflict[\'class\']} loaded from {$conflict[\'project1\']} and {$conflict[\'project2\']}\\n";
    }
}

// Validate specific project
$report = BxDependencyResolver::validateDependencies(\'bx_rma\');
if ($report[\'status\'] === \'ok\') {
    echo "No issues detected!";
}</code></pre>

<div class="dashboard_info_box info">
    <strong>💡 Tip:</strong> All methods are static — no instantiation of <code>BxDependencyResolver</code> required.
</div>
');

// Documentation Section 4: Cache System
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION4_TITLE', '4. Cache System');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION4_CONTENT', '
<h4>How Does the Cache Work?</h4>
<p>BX Dependency Resolver uses an <strong>intelligent multi-level cache system</strong> to maximize performance:</p>

<ol>
    <li><strong>Class Mapping Cache:</strong> All classes and their paths are cached after first loading.</li>
    <li><strong>Composer Metadata Cache:</strong> composer.json and composer.lock contents are cached.</li>
    <li><strong>Registry Cache:</strong> The complete class registry is stored as a serialized PHP array.</li>
</ol>

<h4>Cache Files</h4>
<pre><code>cache/bx_dependency_resolver/
├── registry.cache           ← Complete class registry
├── projects.cache           ← Registered projects
└── composer_*.cache         ← Individual Composer metadata</code></pre>

<h4>Automatic Cache Invalidation</h4>
<p>The cache is <strong>automatically invalidated</strong> when:</p>
<ul>
    <li>A <code>composer.json</code> is modified (based on filemtime)</li>
    <li>A <code>composer.lock</code> is modified (new dependencies installed)</li>
    <li>A new project is registered</li>
    <li><code>clearCache()</code> is called manually</li>
</ul>

<div class="dashboard_info_box valid">
    <strong>✓ Automatic:</strong> In most cases you don\'t need to manually manage the cache — the system handles it automatically.
</div>

<h4>Manual Cache Management</h4>

<h5>Method 1: Clear Cache via Admin UI</h5>
<p>Navigate to <strong>Utilities → BX Dependency Resolver → Cache Management tab</strong> and click "Clear Cache".</p>

<h5>Method 2: PHP Code</h5>
<pre><code>// Clear entire cache
BxDependencyResolver::clearCache();

// Clear cache for specific project
BxDependencyResolver::clearCache(\'bx_rma\');</code></pre>

<h5>Method 3: File System</h5>
<pre><code># Delete cache directory (Linux/Mac)
rm -rf cache/bx_dependency_resolver/

# Windows PowerShell
Remove-Item -Recurse -Force cache\\bx_dependency_resolver\\</code></pre>

<h4>When Should You Clear the Cache?</h4>
<table class="docs_table">
    <thead>
        <tr>
            <th>Scenario</th>
            <th>Action</th>
            <th>Reason</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>composer install</code> / <code>update</code></td>
            <td><strong>Automatic</strong></td>
            <td>composer.lock changes → automatic invalidation</td>
        </tr>
        <tr>
            <td>composer.json edited</td>
            <td><strong>Automatic</strong></td>
            <td>Modification time changes → automatic invalidation</td>
        </tr>
        <tr>
            <td>New project registered</td>
            <td><strong>Automatic</strong></td>
            <td>Registry is rebuilt</td>
        </tr>
        <tr>
            <td>Strange errors after changes</td>
            <td><strong>Manual</strong></td>
            <td>Could be an outdated cache</td>
        </tr>
        <tr>
            <td>Class not found despite being present</td>
            <td><strong>Manual</strong></td>
            <td>Registry may be incomplete</td>
        </tr>
    </tbody>
</table>

<h4>Rebuild Cache</h4>
<p>To rebuild the cache completely:</p>

<pre><code>// 1. Clear cache
BxDependencyResolver::clearCache();

// 2. Re-register all projects
BxDependencyResolver::registerProject(\'bx_rma\', DIR_FS_CATALOG . \'modules/bx_rma/\');
BxDependencyResolver::registerProject(\'bx_stockmanager\', DIR_FS_CATALOG . \'modules/bx_stockmanager/\');
// ... all other projects</code></pre>

<p>Or use the Admin UI: <strong>Utilities → BX Dependency Resolver → Cache Management tab → Rebuild Cache</strong>.</p>

<div class="dashboard_info_box warning">
    <strong>⚠️ Performance:</strong> The initial cache build can take a few seconds for large projects. Subsequent requests are lightning fast (< 1ms).
</div>
');

// Documentation Section 5: Troubleshooting
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION5_TITLE', '5. Troubleshooting');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION5_CONTENT', '
<h4>Common Issues and Solutions</h4>

<h5>Problem 1: Class not found</h5>
<pre><code>Fatal error: Class \'GuzzleHttp\\Client\' not found in ...</code></pre>

<p><strong>Possible Causes:</strong></p>
<ul>
    <li>Project not registered</li>
    <li>Composer dependencies not installed</li>
    <li>Outdated cache</li>
    <li>Wrong namespace in composer.json</li>
</ul>

<p><strong>Solution:</strong></p>
<pre><code>// 1. Check if project is registered
if (!BxDependencyResolver::isProjectRegistered(\'my_project\')) {
    BxDependencyResolver::registerProject(\'my_project\', \'/path/to/project/\');
}

// 2. Check if vendor/ exists
if (!file_exists(\'/path/to/project/vendor/autoload.php\')) {
    // Run: composer install
}

// 3. Clear cache
BxDependencyResolver::clearCache();

// 4. Re-register project
BxDependencyResolver::registerProject(\'my_project\', \'/path/to/project/\');</code></pre>

<h5>Problem 2: Version Conflict</h5>
<pre><code>Warning: Class \'Monolog\\Logger\' already registered by project \'bx_rma\', but \'bx_stockmanager\' also provides it</code></pre>

<p><strong>Explanation:</strong> Two projects load the same class but potentially with different versions. The <strong>first-loaded version is used</strong> (First-Come-First-Serve).</p>

<p><strong>Solution:</strong></p>
<ol>
    <li><strong>Coordinate versions:</strong> Ensure both projects use compatible versions
        <pre><code>// Project 1: composer.json
"require": {
    "monolog/monolog": "^2.0"  ← Version 2.x
}

// Project 2: composer.json
"require": {
    "monolog/monolog": "^2.0"  ← Same version 2.x
}</code></pre>
    </li>
    <li><strong>Use validation:</strong> Check conflicts
        <pre><code>$report = BxDependencyResolver::validateDependencies();
if (!empty($report[\'conflicts\'])) {
    print_r($report[\'conflicts\']);
}</code></pre>
    </li>
    <li><strong>Check loading order:</strong> Ensure critical projects load first
        <pre><code>// Load in correct order
BxDependencyResolver::registerProject(\'bx_core\', \'...\');      // First
BxDependencyResolver::registerProject(\'bx_my_module\', \'...\'); // Then</code></pre>
    </li>
</ol>

<h5>Problem 3: Composer Dependencies Not Found</h5>
<pre><code>Error: composer.json not found in project path</code></pre>

<p><strong>Solution:</strong></p>
<pre><code>// 1. Check if composer.json exists
$path = DIR_FS_CATALOG . \'modules/my_module/\';
if (!file_exists($path . \'composer.json\')) {
    // Create composer.json:
    file_put_contents($path . \'composer.json\', json_encode([
        "name" => "my-vendor/my-module",
        "require" => [
            "php" => ">=7.4"
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// 2. Run composer install
// cd modules/my_module && composer install</code></pre>

<h5>Problem 4: Cache Issues</h5>
<pre><code>Warning: Serialization of \'Closure\' is not allowed</code></pre>

<p><strong>Solution:</strong></p>
<pre><code>// 1. Clear cache
BxDependencyResolver::clearCache();

// 2. Check cache directory permissions
if (!is_writable(DIR_FS_CATALOG . \'cache/bx_dependency_resolver/\')) {
    chmod(DIR_FS_CATALOG . \'cache/bx_dependency_resolver/\', 0755);
}

// 3. Delete cache manually
// rm -rf cache/bx_dependency_resolver/</code></pre>

<h5>Problem 5: Performance Issues</h5>
<pre><code>Page loads slowly after implementing BX Dependency Resolver</code></pre>

<p><strong>Possible Causes:</strong></p>
<ul>
    <li>Cache disabled or not working</li>
    <li>Too many projects registered unnecessarily</li>
    <li>Large Composer projects with thousands of classes</li>
</ul>

<p><strong>Solution:</strong></p>
<pre><code>// 1. Check if cache is enabled
$cacheFile = DIR_FS_CATALOG . \'cache/bx_dependency_resolver/registry.cache\';
if (!file_exists($cacheFile)) {
    // Cache is not being built — check directory permissions
}

// 2. Rebuild cache
BxDependencyResolver::clearCache();
BxDependencyResolver::registerProject(\'my_project\', \'/path/\');

// 3. Reduce unnecessary projects — only register what you need
// DON\'T register all projects on every page load</code></pre>

<h4>Debugging and Logging</h4>

<p>To enable detailed logging, navigate to:</p>
<p><strong>Modules → System → BX Dependency Resolver</strong></p>

<p>Then view logs under:</p>
<p><strong>Utilities → BX Dependency Resolver → Logs tab</strong></p>

<div class="dashboard_info_box info">
    <strong>💡 Tip:</strong> Enable logging only in development environments — it can generate large log files in production.
</div>

<h4>Checklist for Error Diagnosis</h4>
<pre><code>✓ Is the project registered? → BxDependencyResolver::isProjectRegistered(\'id\')
✓ Does composer.json exist? → file_exists($path . \'composer.json\')
✓ Does vendor/ exist? → file_exists($path . \'vendor/autoload.php\')
✓ Was composer install run? → Check if vendor/ is populated
✓ Is the cache current? → BxDependencyResolver::clearCache()
✓ Are there version conflicts? → BxDependencyResolver::validateDependencies()
✓ Are directory permissions correct? → Check cache/ directory (0755)</code></pre>
');

// Documentation Section 6: Best Practices
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION6_TITLE', '6. Best Practices');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION6_CONTENT', '
<h4>Recommended Practices for Optimal Use</h4>

<h5>1. Error Handling</h5>
<p>Always check if registration was successful:</p>
<pre><code>$success = BxDependencyResolver::registerProject(\'bx_rma\', DIR_FS_CATALOG . \'modules/bx_rma/\');

if (!$success) {
    error_log(\'Failed to register BX RMA project\');
    // Fallback: Use default implementation or show error
}</code></pre>

<h5>2. Lazy Loading</h5>
<p>Register projects only when needed, not on every page load:</p>
<pre><code>// ❌ AVOID: Registration on every page
require_once \'classes/BxDependencyResolver.php\';
BxDependencyResolver::registerProject(\'bx_rma\', \'...\');
BxDependencyResolver::registerProject(\'bx_stockmanager\', \'...\');

// ✓ BETTER: Register only when the module is used
if (isset($_GET[\'module\']) && $_GET[\'module\'] === \'bx_rma\') {
    require_once \'classes/BxDependencyResolver.php\';
    BxDependencyResolver::registerProject(\'bx_rma\', DIR_FS_CATALOG . \'modules/bx_rma/\');
}</code></pre>

<h5>3. Project Isolation</h5>
<p>Each project is isolated (own vendor/) — physically multiple versions can exist. Per request however, only one version is loaded (First-Come-First-Serve). Subsequent projects must be compatible or must not be loaded simultaneously.</p>

<pre><code>// Example: Two projects with different Guzzle versions
Project A: guzzlehttp/guzzle ^7.0 (loads first)
Project B: guzzlehttp/guzzle ^6.5 (also wants Guzzle)

→ Result: Project B uses Guzzle 7.0 from Project A!
→ If incompatible: Use validation or coordinate versions</code></pre>

<h5>4. Validation in Development</h5>
<p>Regularly validate dependencies during development:</p>
<pre><code>// Add to your development workflow
if (defined(\'DEVELOPMENT_MODE\') && DEVELOPMENT_MODE === true) {
    $report = BxDependencyResolver::validateDependencies();
    
    if (!empty($report[\'conflicts\'])) {
        echo \'<div class="error-box">\';
        echo \'<h3>Dependency Conflicts Detected:</h3>\';
        foreach ($report[\'conflicts\'] as $conflict) {
            echo "<p>Class {$conflict[\'class\']} loaded by {$conflict[\'project1\']} and {$conflict[\'project2\']}</p>";
        }
        echo \'</div>\';
    }
}</code></pre>

<p>Or use the Admin UI: <strong>Utilities → BX Dependency Resolver → Validation tab → Check All Projects</strong>.</p>

<div class="dashboard_info_box warning">
    <strong>⚠️ Golden Rule:</strong> Before deploying to production, validate all dependencies to ensure there are no conflicts!<br>
    <strong>Utilities → BX Dependency Resolver → Validation → All Projects</strong>
</div>
');

// Documentation Section 7: System Overview
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION7_TITLE', '7. System Architecture');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION7_CONTENT', '
<h4>Internal Architecture</h4>
<p>BX Dependency Resolver consists of several interconnected components:</p>

<h5>1. Core Class: BxDependencyResolver</h5>
<p><strong>Location:</strong> <code>classes/BxDependencyResolver.php</code></p>
<p><strong>Responsibilities:</strong></p>
<ul>
    <li>Project registration and management</li>
    <li>Integration of Composer autoloaders</li>
    <li>Central class registry management</li>
    <li>Cache control and invalidation</li>
    <li>Validation and conflict detection</li>
</ul>

<h5>2. Admin Module</h5>
<p><strong>Location:</strong> <code>admin/includes/modules/system/bx_dependency_resolver_admin.php</code></p>
<p><strong>Responsibilities:</strong></p>
<ul>
    <li>Graphical user interface</li>
    <li>Dashboard with statistics</li>
    <li>Interactive dependency graph (vis.js)</li>
    <li>Cache management</li>
    <li>Log viewer</li>
    <li>Validation tools</li>
</ul>

<h5>3. Language Files</h5>
<p><strong>Location:</strong> <code>lang/{german|english}/extra/admin/bx_dependency_resolver_admin.php</code></p>
<p><strong>Responsibilities:</strong></p>
<ul>
    <li>All UI texts in multiple languages</li>
    <li>JavaScript translations</li>
    <li>Complete documentation</li>
</ul>

<h5>4. Cache System</h5>
<p><strong>Location:</strong> <code>cache/bx_dependency_resolver/</code></p>
<p><strong>Files:</strong></p>
<ul>
    <li><code>registry.cache</code> — Complete class registry</li>
    <li><code>projects.cache</code> — Registered projects</li>
    <li><code>composer_*.cache</code> — Individual Composer metadata</li>
</ul>

<h4>Data Flow</h4>
<pre><code>1. registerProject()
   ├─> Check if composer.json exists
   ├─> Load composer.json and composer.lock
   ├─> Parse Composer autoloader (PSR-4, PSR-0, Classmap, Files)
   ├─> Register all classes in central registry
   ├─> Cache metadata
   └─> Return success/failure

2. Class Loading (via PHP Autoloader)
   ├─> Check if class is in registry
   ├─> Load from cached path
   ├─> If not found: Check all project autoloaders
   └─> Register in runtime registry

3. Cache Invalidation
   ├─> Check composer.json filemtime
   ├─> Check composer.lock filemtime
   ├─> If changed: Delete cache
   └─> Rebuild on next registerProject() call</code></pre>

<h4>Class Registry (First-Come-First-Serve)</h4>
<p>The central registry stores <strong>all classes</strong> from all projects:</p>

<pre><code>[
    \'GuzzleHttp\\\\Client\' => [
        \'file\' => \'/path/to/project1/vendor/guzzlehttp/guzzle/src/Client.php\',
        \'project\' => \'bx_rma\',
        \'loaded\' => true
    ],
    \'Monolog\\\\Logger\' => [
        \'file\' => \'/path/to/project2/vendor/monolog/monolog/src/Logger.php\',
        \'project\' => \'bx_stockmanager\',
        \'loaded\' => false
    ],
    // ... thousands of classes
]</code></pre>

<div class="dashboard_info_box info">
    <strong>💡 Performance:</strong> The registry is stored as a serialized PHP array and loaded in < 1ms thanks to caching.
</div>

<h4>Integration with modified eCommerce</h4>
<p>BX Dependency Resolver integrates seamlessly into the modified eCommerce architecture:</p>

<ul>
    <li><strong>No Core Modifications:</strong> Works completely independently</li>
    <li><strong>Module System Compatible:</strong> Can be installed as a regular system module</li>
    <li><strong>Hook-Compatible:</strong> Works with existing hooks and observers</li>
    <li><strong>Admin Interface:</strong> Integrates into the standard backend</li>
</ul>

<h4>Performance Characteristics</h4>
<table class="docs_table">
    <thead>
        <tr>
            <th>Operation</th>
            <th>First Call (uncached)</th>
            <th>Cached Calls</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>registerProject()</td>
            <td>50-200ms (depends on project size)</td>
            <td>< 1ms</td>
        </tr>
        <tr>
            <td>Class Loading</td>
            <td>1-5ms (first class)</td>
            <td>< 0.1ms</td>
        </tr>
        <tr>
            <td>getRegistry()</td>
            <td>100-500ms (large registry)</td>
            <td>< 1ms</td>
        </tr>
        <tr>
            <td>validateDependencies()</td>
            <td>10-50ms</td>
            <td>5-20ms</td>
        </tr>
    </tbody>
</table>

<div class="dashboard_info_box valid">
    <strong>✓ Production-Ready:</strong> After initial cache build, the system adds virtually no overhead (< 1ms per request).
</div>
');

// Documentation Section 8: Dependency Graph
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION8_TITLE', '8. Dependency Graph');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION8_CONTENT', '
<h4>Visual Analysis of Dependencies</h4>
<p>The <strong>Dependency Graph</strong> provides an interactive visual representation of all projects and their dependencies.</p>

<h4>How to Use the Graph</h4>
<ol>
    <li>Navigate to <strong>Utilities → BX Dependency Resolver → Dependency Graph tab</strong></li>
    <li>The graph automatically loads all registered projects</li>
    <li>Interact with the graph:
        <ul>
            <li><strong>Drag nodes</strong> to reposition</li>
            <li><strong>Zoom</strong> with mouse wheel</li>
            <li><strong>Click nodes</strong> for details</li>
            <li><strong>Hover</strong> to see tooltips</li>
        </ul>
    </li>
</ol>

<h4>Graph Elements</h4>
<table class="docs_table">
    <thead>
        <tr>
            <th>Element</th>
            <th>Color</th>
            <th>Meaning</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Project Node</strong></td>
            <td>Blue</td>
            <td>A registered project (e.g., bx_rma)</td>
        </tr>
        <tr>
            <td><strong>Package Node</strong></td>
            <td>Green</td>
            <td>A Composer package (e.g., guzzlehttp/guzzle)</td>
        </tr>
        <tr>
            <td><strong>Dependency Edge</strong></td>
            <td>Gray Arrow</td>
            <td>Project requires this package</td>
        </tr>
        <tr>
            <td><strong>Conflict Edge</strong></td>
            <td>Red Dashed Line</td>
            <td>Two projects load the same package with different versions</td>
        </tr>
    </tbody>
</table>

<h4>Example Graph</h4>
<pre><code>┌─────────────┐
│  bx_rma     │ (Project, Blue)
└──────┬──────┘
       │
       ├──→ guzzlehttp/guzzle ^7.0 (Package, Green)
       │
       └──→ monolog/monolog ^2.0 (Package, Green)
               │
               │ (Conflict! Red Dashed)
               │
┌──────────────────┐
│ bx_stockmanager  │ (Project, Blue)
└──────┬───────────┘
       │
       └──→ monolog/monolog ^3.0 (Package, Orange — Conflict!)
</code></pre>

<h4>Use Cases</h4>
<ul>
    <li><strong>Dependency Analysis:</strong> Which projects use which packages?</li>
    <li><strong>Conflict Detection:</strong> Are there version conflicts?</li>
    <li><strong>Refactoring:</strong> Can I remove a dependency?</li>
    <li><strong>Documentation:</strong> Export graph as image for documentation</li>
</ul>

<h4>Controls</h4>
<ul>
    <li><strong>Zoom In:</strong> + Button or mouse wheel up</li>
    <li><strong>Zoom Out:</strong> - Button or mouse wheel down</li>
    <li><strong>Reset View:</strong> Reset button to return to initial position</li>
    <li><strong>Export:</strong> Save graph as PNG image</li>
</ul>

<div class="dashboard_info_box info">
    <strong>💡 Tip:</strong> Use the graph to quickly understand complex dependency relationships and identify potential conflicts before they become a problem.
</div>

<h4>Technologies</h4>
<p>The graph is powered by <strong>vis.js</strong>, a powerful JavaScript library for interactive network visualization.</p>
');

// Documentation Section 9: Registry Browser
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION9_TITLE', '9. Registry Browser');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DOCS_SECTION9_CONTENT', '
<h4>Exploring the Class Registry</h4>
<p>The <strong>Registry Browser</strong> provides a searchable interface to all classes registered in the system.</p>

<h4>How to Use the Registry</h4>
<ol>
    <li>Navigate to <strong>Utilities → BX Dependency Resolver → Registry Browser tab</strong></li>
    <li>Enter a class name or namespace in the search field (e.g., <code>Guzzle</code>)</li>
    <li>The table automatically filters matching classes</li>
    <li>Click on a class to view details (file path, project, vendor info)</li>
</ol>

<h4>Use Cases</h4>

<h5>1. Find Out Where a Class Comes From</h5>
<pre><code>Question: "Who loads GuzzleHttp\\Client?"
→ Search for: GuzzleHttp\\Client
→ Result: Loaded by project \'bx_rma\' from /path/to/vendor/guzzlehttp/guzzle/src/Client.php</code></pre>

<h5>2. Detect Conflicts</h5>
<pre><code>Question: "Why do I have a \'class already loaded\' warning?"
→ Search for the class name in the Registry
→ Result: Class is registered twice — different projects with same class</code></pre>

<h5>3. Verify Autoloader</h5>
<pre><code>Question: "Is my PSR-4 namespace correctly configured?"
→ Search for a class from your namespace (e.g., BX\\MyModule\\Service)
→ Result: If found, autoloader is working correctly</code></pre>

<h5>4. Analyze Dependencies</h5>
<pre><code>Question: "Which projects use Monolog?"
→ Search for: Monolog
→ Result: All classes matching "Monolog" with their respective projects</code></pre>

<h4>Registry Table</h4>
<table class="docs_table">
    <thead>
        <tr>
            <th>Column</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Class</strong></td>
            <td>Full class name with namespace (e.g., <code>GuzzleHttp\\Client</code>)</td>
        </tr>
        <tr>
            <td><strong>Project</strong></td>
            <td>Project ID that registered this class (e.g., <code>bx_rma</code>)</td>
        </tr>
        <tr>
            <td><strong>File</strong></td>
            <td>Absolute path to the class file</td>
        </tr>
        <tr>
            <td><strong>Vendor</strong></td>
            <td>Vendor/Package name (e.g., <code>guzzlehttp/guzzle</code>)</td>
        </tr>
        <tr>
            <td><strong>Loaded</strong></td>
            <td>✓ = Class already loaded in current request<br>✗ = Not yet loaded</td>
        </tr>
    </tbody>
</table>

<h4>Search Tips</h4>
<ul>
    <li><strong>Exact Search:</strong> <code>GuzzleHttp\\Client</code> (finds only this class)</li>
    <li><strong>Namespace Search:</strong> <code>GuzzleHttp</code> (finds all classes in this namespace)</li>
    <li><strong>Partial Search:</strong> <code>Logger</code> (finds all classes containing "Logger")</li>
    <li><strong>Vendor Search:</strong> <code>monolog</code> (finds all classes from this vendor)</li>
</ul>

<div class="dashboard_info_box info">
    <strong>💡 Performance Tip:</strong> The registry is cached and very fast. Even with thousands of classes, search is instantaneous.<br>
    If performance degrades: <strong>Utilities → BX Dependency Resolver → Cache Management tab → Clear Cache</strong>
</div>

<h4>Example Usage</h4>
<pre><code>// Programmatic Registry Access
$registry = BxDependencyResolver::getRegistry();

// Search for specific class
if (isset($registry[\'GuzzleHttp\\\\Client\'])) {
    $info = $registry[\'GuzzleHttp\\\\Client\'];
    echo "Class loaded by: " . $info[\'project\'];
    echo "File: " . $info[\'file\'];
}

// Search for namespace
foreach ($registry as $class => $info) {
    if (strpos($class, \'Monolog\\\\\') === 0) {
        echo "$class from {$info[\'project\']}\\n";
    }
}</code></pre>

<h4>Registry Statistics</h4>
<p>The Registry Browser displays:</p>
<ul>
    <li><strong>Total Classes:</strong> Number of registered classes</li>
    <li><strong>Loaded Classes:</strong> Number of classes currently loaded</li>
    <li><strong>Projects:</strong> Number of registered projects</li>
    <li><strong>Conflicts:</strong> Number of detected conflicts (same class, multiple projects)</li>
</ul>

<div class="dashboard_info_box warning">
    <strong>⚠️ Large Registries:</strong> With 10+ projects and hundreds of Composer packages, the registry can contain 5,000+ classes. This is normal and does not affect performance thanks to caching.
</div>
');

// --- Sidebar Information ---
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_TITLE', 'System Information');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_STATUS', 'Status');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_VERSION', 'Version');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_CACHE_STATUS', 'Cache Status');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_TOTAL_PROJECTS', 'Total Projects');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_TOTAL_CLASSES', 'Total Classes');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_LOADED_CLASSES', 'Loaded Classes');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_TITLE', 'System Information');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_PHP_VERSION', 'PHP Version');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_PHP_VERSION_VALUE', PHP_VERSION);
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_COMPOSER_AVAILABLE', 'Composer Available');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_COMPOSER_AVAILABLE_VALUE', 'Yes');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_DIR', 'Cache Directory');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_DIR_VALUE', DIR_FS_CATALOG . 'cache/bx_dependency_resolver/');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_WRITABLE', 'Cache Writable');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_WRITABLE_VALUE', 'Yes');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_SIZE', 'Cache Size');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_SIZE_VALUE', '0 KB');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME', 'Cache Lifetime');
define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_SIDEBAR_SYSTEM_INFO_CACHE_LIFETIME_VALUE', 'Unlimited');

// ============================================================================
// JAVASCRIPT TRANSLATIONS
// ============================================================================

$bx_dependency_resolver_js_lang = [
    // --- Graph Errors ---
    'ERROR_INVALID_SERVER_RESPONSE' => 'Invalid server response',
    'ERROR_GRAPH_DATA_LOADING' => 'Error loading graph data',
    'ERROR_VIS_JS_NOT_LOADED' => 'vis.js library not loaded',
    'ERROR_VIS_JS_INSTRUCTIONS' => 'Please include the vis.js library:',
    
    // --- Graph Labels ---
    'GRAPH_TITLE_PREFIX' => 'Dependency Graph: ',
    'GRAPH_NODE_PACKAGE' => 'Package: ',
    'GRAPH_CONFIRM_OPEN_URL' => 'Do you want to open the project URL?',
    'GRAPH_ALERT_VIEW_FOR' => 'Graph view for ',
    
    // --- Registry Errors ---
    'ERROR_HTTP_STATUS' => 'HTTP ',
    'ERROR_INVALID_DATA' => 'Invalid data from server',
    'ERROR_REGISTRY_LOADING' => 'Error loading',
    'BUTTON_RELOAD_PAGE' => 'Reload page',
    'ERROR_RENDER' => 'Rendering error: ',
    
    // --- Cache Management ---
    'CONFIRM_CLEAR_CACHE' => 'Do you really want to delete the cache?',
    'CACHE_CLEARING' => 'Clearing cache...',
    'CACHE_BUILDING' => 'Building cache...',
    'CACHE_DELETE_BUTTON' => 'Delete cache',
    'CACHE_REBUILD_BUTTON' => 'Rebuild cache',
    'CACHE_PACKAGES_SUFFIX' => ' packages)',
    'ERROR_PREFIX' => 'Error: ',
    
    // --- Logs Management ---
    'CONFIRM_CLEAR_LOGS' => 'Do you really want to delete all logs?\n\nThis action cannot be undone.',
    'LOGS_CLEARING' => 'Clearing...',
    'LOGS_DELETE_BUTTON' => 'Delete logs',
    'SUCCESS_PREFIX' => '✅ ',
    'ERROR_LOGS_LOADING' => 'Error loading: ',
    
    // --- Export Messages ---
    'EXPORT_DOT_INFO' => 'DOT file will be downloaded. Visualize the graph with Graphviz (https://graphviz.org) or online with GraphvizOnline.',
    'EXPORT_MERMAID_INFO' => 'Mermaid file will be downloaded. Insert the content into GitHub/GitLab Markdown or use https://mermaid.live',
    'EXPORT_JSON_INFO' => 'JSON file will be downloaded. Use the data for APIs, custom visualizations, or further analysis.',
    'EXPORT_STARTING' => 'Starting export...',
    
    // --- General UI ---
    'loading' => 'Loading...',
    'error' => 'Error',
    'success' => 'Success',
    'confirm_clear_cache' => 'Are you sure you want to clear the cache?',
    'confirm_delete_project' => 'Are you sure you want to delete this project?',
    'cache_cleared' => 'Cache successfully cleared',
    'validation_complete' => 'Validation complete',
    'no_data_available' => 'No data available',
    'search_placeholder' => 'Search...',
    'filter_placeholder' => 'Filter...',
    'export_success' => 'Export successful',
    'export_error' => 'Export failed',
    'graph_loading' => 'Graph is loading...',
    'graph_ready' => 'Graph ready',
    'graph_error' => 'Error loading graph',
    'registry_loading' => 'Registry is loading...',
    'registry_ready' => 'Registry loaded',
    'logs_loading' => 'Logs are loading...',
    'logs_ready' => 'Logs loaded',
    'validation_running' => 'Validation in progress...',
    'validation_error' => 'Validation failed',
    'project_registered' => 'Project successfully registered',
    'project_registration_failed' => 'Project registration failed',
    'confirm_action' => 'Are you sure you want to perform this action?',
    'close' => 'Close',
    'ok' => 'OK',
    'cancel' => 'Cancel'
];

// Convert PHP array to JavaScript object for use in admin interface
define('MODULE_BX_DEPENDENCY_RESOLVER_JS_TRANSLATIONS', json_encode($bx_dependency_resolver_js_lang, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

// ============================================================================
// DOCUMENTATION SECTIONS (9 SECTIONS)
// ============================================================================

// Documentation Section 1
define('TEXT_DOCS_SECTION1_TITLE', '1. Add and Validate New Library');
define('TEXT_DOCS_SECTION1_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 2  
define('TEXT_DOCS_SECTION2_TITLE', '2. Integrate Libraries into Your Projects');
define('TEXT_DOCS_SECTION2_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 3
define('TEXT_DOCS_SECTION3_TITLE', '3. Important API Functions');
define('TEXT_DOCS_SECTION3_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 4
define('TEXT_DOCS_SECTION4_TITLE', '4. Understanding Cache Management');
define('TEXT_DOCS_SECTION4_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 5
define('TEXT_DOCS_SECTION5_TITLE', '5. Troubleshooting - Solving Common Problems');
define('TEXT_DOCS_SECTION5_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 6
define('TEXT_DOCS_SECTION6_TITLE', '6. Best Practices for Module Developers');
define('TEXT_DOCS_SECTION6_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 7
define('TEXT_DOCS_SECTION7_TITLE', '7. System Overview and How It Works');
define('TEXT_DOCS_SECTION7_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 8
define('TEXT_DOCS_SECTION8_TITLE', '8. Using Graphical Dependency Analysis');
define('TEXT_DOCS_SECTION8_CONTENT', 'See German version for complete documentation. Translation in progress.');

// Documentation Section 9
define('TEXT_DOCS_SECTION9_TITLE', '9. Registry Browser for Package Research');
define('TEXT_DOCS_SECTION9_CONTENT', 'See German version for complete documentation. Translation in progress.');

?>
