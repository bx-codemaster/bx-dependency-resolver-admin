<?php
/**
 * BX Dependency Resolver - Deutsche Sprachdatei (System Module)
 * 
 * Definiert alle deutschen Textkonstanten für das Systemmodul zur
 * Verwaltung von Composer-Dependencies in Modified eCommerce.
 * 
 * Enthält:
 * - Modul-Titel und Beschreibung für Admin-Backend
 * - Installations- und Konfigurationstexte
 * - Hilfe- und Informationstexte
 * 
 * @package    BX Dependency Resolver
 * @subpackage Language
 * @category   System Module
 * @language   Deutsch (DE)
 * @author     Axel Benkert
 * @version    1.0.0
 * @date       2026-01-25
 * @copyright  2020-2026 Axel Benkert
 * @license    GNU General Public License
 */

  define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TITLE', 'BX Dependency Resolver');

  define('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DESCRIPTION', '
<details class="bxac-card">
  <summary class="bxac-summary" style="list-style: none;">
  <span class="bxac-arrow">▸</span>
  <span class="bxac-title">' . xtc_image(DIR_WS_ICONS.'heading/bx_depres.png', 'BX Dependency Resolver', '', '', 'style="max-height: 32px; vertical-align: middle; margin-right: 8px;"') . 'BX Dependency Resolver</span>
</summary>
  <div class="bxac-body">
    <h3 style="margin-top: 0;">Professionelles Verwaltungstool</h3>
    <p>Ein professionelles Verwaltungstool für Modified eCommerce Shopsofware, das Abhängigkeiten zwischen Modulen erkennt und Konflikte automatisch löst.</p>
    </div>
</details>');

  define('MODULE_BX_DEPENDENCY_RESOLVER_SORT_ORDER_TITLE', 'Sortierreihenfolge');
  define('MODULE_BX_DEPENDENCY_RESOLVER_SORT_ORDER_DESC', 'Die Sortierreihenfolge des Moduls im Admin-Systemmodul-Bereich (niedrigste Nummer wird zuerst angezeigt).');
  define('MODULE_BX_DEPENDENCY_RESOLVER_STATUS_TITLE', 'Modul aktiv?');
  define('MODULE_BX_DEPENDENCY_RESOLVER_STATUS_DESC', 'Soll das Modul im Admin-Systemmodul-Bereich angezeigt werden?');
  define('MODULE_BX_DEPENDENCY_LOGGING_TITLE', 'Logging aktivieren');
  define('MODULE_BX_DEPENDENCY_LOGGING_DESC', 'Aktivieren Sie das Logging für den BX Dependency Resolver, um Abhängigkeitsauflösungen und Fehler zu protokollieren.');
  define('MODULE_BX_DEPENDENCY_DEBUG_TITLE', 'Debug-Modus aktivieren');
  define('MODULE_BX_DEPENDENCY_DEBUG_DESC', 'Aktivieren Sie den Debug-Modus für detailliertere Logs und Fehlersuche.');
    