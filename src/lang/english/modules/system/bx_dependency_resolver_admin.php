<?php
/**
 * BX Dependency Resolver - English Language File (System Module)
 * 
 * Defines all English text constants for the system module managing Composer dependencies in Modified eCommerce.
 * 
 * Contains:
 * - Module title and description for the admin backend
 * - Installation and configuration texts
 * - Help and information texts
 * 
 * @package    BX Dependency Resolver
 * @subpackage Language
 * @category   System Module
 * @language   English (EN)
 * @author     Axel Benkert
 * @version    1.0.0
 * @date       2026-01-25
 * @copyright  2020-2026 Axel Benkert
 * @license    GNU General Public License
 */

  define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TITLE', 'BX Dependency Resolver');
  define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DESCRIPTION', '<h3 style="margin-top:0; display:flex; align-items:center; gap:8px;">' . xtc_image(DIR_WS_ICONS.'heading/bx_depres.png', 'BX Dependency Resolver', '', '', 'style="max-height: 32px;"') . ' BX Dependency Resolver</h3><p>is a professional management tool for Modified eCommerce Shopsofware that detects dependencies between modules and automatically resolves conflicts.</p>');
  define('MODULE_BX_DEPENDENCY_RESOLVER_SORT_ORDER_TITLE', 'Sort Order');
  define('MODULE_BX_DEPENDENCY_RESOLVER_SORT_ORDER_DESC', 'The sort order of the module in the admin system module area (lowest number is displayed first).');
  define('MODULE_BX_DEPENDENCY_RESOLVER_STATUS_TITLE', 'Module Active?');
  define('MODULE_BX_DEPENDENCY_RESOLVER_STATUS_DESC', 'Should the module be displayed in the admin system module area?');
  define('MODULE_BX_DEPENDENCY_LOGGING_TITLE', 'Enable Logging');
  define('MODULE_BX_DEPENDENCY_LOGGING_DESC', 'Enable logging for the BX Dependency Resolver to record dependency resolutions and errors.');
  define('MODULE_BX_DEPENDENCY_DEBUG_TITLE', 'Enable Debug Mode');
  define('MODULE_BX_DEPENDENCY_DEBUG_DESC', 'Enable debug mode for more detailed logs and troubleshooting.'); 