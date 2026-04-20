<?php
/** 
 * BX Dependency Resolver - System Module
 * 
 * Modified eCommerce Systemmodul für Installation/Deinstallation des
 * BX Dependency Resolver Systems.
 * 
 * Features:
 * - Standard install()/remove() für Datenbank-Konfiguration
 * - Admin-Access-Rights Management (bx_dependency_resolver_admin)
 * - Drei Konfigurationsoptionen:
 *   * MODULE_BX_DEPENDENCY_RESOLVER_STATUS - Aktivierung (true/false)
 *   * MODULE_BX_DEPENDENCY_LOGGING - Logging aktivieren (true/false)
 *   * MODULE_BX_DEPENDENCY_DEBUG - Debug-Modus (true/false)
 * - Automatische Gruppen-ID-Verwaltung
 * 
 * Hinweis:
 * Das Modul erstellt KEINE benutzerdefinierten Dateien bei der Installation.
 * Alle Dateien (Admin-UI, Core-Klasse, JavaScript, etc.) müssen manuell
 * in die entsprechenden Verzeichnisse kopiert werden.
 * 
 * Die Deinstallation entfernt nur Datenbank-Einträge, NICHT die Dateien.
 * Dateien müssen manuell gelöscht werden.
 * 
 * @package    BX_Tools
 * @subpackage DependencyManagement
 * @category   System Module
 * @author     Axel Benkert
 * @version    1.0
 * @since      2026-01-25
 * @date       2026-04-20
 * @copyright  2020-2026 Axel Benkert
 * @license    GNU General Public License
 * @link       https://www.modified-shop.org
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

class bx_dependency_resolver_admin 
{
    /** @var string Modulcode */
    public string $code;
    
    /** @var string Modul-Titel */
    public string $title;
    
    /** @var string Modul-Beschreibung */
    public string $description;
    
    /** @var int Sortierreihenfolge */
    public int $sort_order;
    
    /** @var bool Modul aktiviert/deaktiviert */
    public bool $enabled;
    
    /** @var string Modul-Version */
    public string $version; 
    
    /** @var int|null Check-Status Cache */
    private ?int $_check = null;

    /** @var string Entwicklungsstatus */
    public string $development_status;

    /** Konstruktor - Initialisiert Modul-Properties */
    public function __construct() {
        $this->code        = 'bx_dependency_resolver_admin';
        $this->version     = '1.5.1';
        $this->title       = defined('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TITLE') ? MODULE_BX_DEPENDENCY_RESOLVER_TEXT_TITLE : '';
        $this->description = defined('MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DESCRIPTION') ? MODULE_BX_DEPENDENCY_RESOLVER_TEXT_DESCRIPTION : '';
        $this->sort_order  = defined('MODULE_BX_DEPENDENCY_RESOLVER_SORT_ORDER') ? (int)MODULE_BX_DEPENDENCY_RESOLVER_SORT_ORDER : 0;
        $this->enabled     = (defined('MODULE_BX_DEPENDENCY_RESOLVER_STATUS') && MODULE_BX_DEPENDENCY_RESOLVER_STATUS == 'true');
        $this->development_status = 'p'; // p = production ready
    }

    /**
     * Verarbeitet Modul-Datei
     * 
     * @param string $file Dateiname
     * @return bool
     */
    public function process(string $file): bool {
    return true;
    }

    /**
     * Zeigt Modul-Display an
     * 
     * @return array<string, string> Display-Array
     */
    public function display(): array {
        return [
            'text' => '<div style="text-align: center;">' . 
                      xtc_button(BUTTON_SAVE) . 
                      xtc_button_link(BUTTON_CANCEL, xtc_href_link(FILENAME_MODULE_EXPORT, 'set=' . $_GET['set'] . '&module=' . $this->code)) . 
                      '</div>'
        ];
    }

    /**
     * Prüft ob Modul installiert ist
     * 
     * @return int Anzahl der Konfigurationseinträge
     */
    public function check(): int {
        if ($this->_check === null) {
            $check_query = xtc_db_query(
                "SELECT configuration_value 
                   FROM " . TABLE_CONFIGURATION . "
                  WHERE configuration_key = 'MODULE_BX_DEPENDENCY_RESOLVER_STATUS'"
            );
            $this->_check = xtc_db_num_rows($check_query);
        }
        return $this->_check;
    }
    
    /**
     * Installiert das Modul
     * 
     * Erstellt Datenbank-Einträge:
     * - Admin Access Rights
     * - Konfigurationswerte
     * 
     * @return void
     */
    public function install(): void {
        // Admin Access Rights hinzufügen
        xtc_db_query("ALTER TABLE " . TABLE_ADMIN_ACCESS . " ADD bx_dependency_resolver_admin INTEGER(1)");
        xtc_db_query("UPDATE " . TABLE_ADMIN_ACCESS . " SET bx_dependency_resolver_admin = 1");
        
        // Freie Konfigurations-Gruppen-ID ermitteln
        $freeId_query = xtc_db_query(
            "SELECT (configuration_group_id+1) AS id 
               FROM " . TABLE_CONFIGURATION . " 
              WHERE (configuration_group_id+1) NOT IN (SELECT configuration_group_id FROM " . TABLE_CONFIGURATION . ") 
              LIMIT 1"
        );
        $freeId = xtc_db_fetch_array($freeId_query);
        
        // Konfigurationseintrag erstellen
        xtc_db_query(
            "INSERT INTO " . TABLE_CONFIGURATION . " (
                configuration_id, 
                configuration_key, 
                configuration_value, 
                configuration_group_id, 
                sort_order, 
                set_function, 
                date_added
            ) VALUES (
                '', 
                'MODULE_BX_DEPENDENCY_RESOLVER_STATUS', 
                'true',  
                '" . (int)$freeId["id"] . "', 
                '1', 
                'xtc_cfg_select_option(array(\'true\', \'false\'), ',
                now()
            )"
        );

        xtc_db_query(
            "INSERT INTO " . TABLE_CONFIGURATION . " (
                configuration_id, 
                configuration_key, 
                configuration_value, 
                configuration_group_id, 
                sort_order, 
                set_function, 
                date_added
            ) VALUES (
                '', 
                'MODULE_BX_DEPENDENCY_LOGGING', 
                'false',  
                '" . (int)$freeId["id"] . "', 
                '2', 
                'xtc_cfg_select_option(array(\'true\', \'false\'), ',
                now()
            )"
        );

        xtc_db_query(
            "INSERT INTO " . TABLE_CONFIGURATION . " (
                configuration_id, 
                configuration_key, 
                configuration_value, 
                configuration_group_id, 
                sort_order, 
                set_function, 
                date_added
            ) VALUES (
                '', 
                'MODULE_BX_DEPENDENCY_DEBUG', 
                'false',  
                '" . (int)$freeId["id"] . "', 
                '3', 
                'xtc_cfg_select_option(array(\'true\', \'false\'), ',
                now()
            )"
        );
    }

    /**
     * Deinstalliert das Modul
     * 
     * Entfernt:
     * - Admin Access Rights
     * - Alle Konfigurationswerte
     * 
     * @return void
     */
    public function remove(): void {
        xtc_db_query("ALTER TABLE " . TABLE_ADMIN_ACCESS . " DROP bx_dependency_resolver_admin");
        xtc_db_query("DELETE FROM " . TABLE_CONFIGURATION . " WHERE configuration_key IN ('" . implode("', '", $this->keys()) . "')");
    }

    /**
     * Gibt alle Konfigurations-Keys zurück
     * 
     * @return array<string> Array mit Configuration Keys
     */
    public function keys(): array {
        return array('MODULE_BX_DEPENDENCY_RESOLVER_STATUS', 
                     'MODULE_BX_DEPENDENCY_LOGGING', 
                     'MODULE_BX_DEPENDENCY_DEBUG');
    }

}
