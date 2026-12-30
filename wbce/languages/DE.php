<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright Ryan Djurovich (2004-2009)
 * @copyright WebsiteBaker Org. e.V. (2009-2015)
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 *
 * Made whith help of Automated Language File tool Copyright heimsath.org
 */

//no direct file access
if (count(get_included_files()) ==1) {
    $z="HTTP/1.0 404 Not Found";
    header($z);
    die($z);
}

// Set the language information
$language_code     = 'DE';
$language_name     = 'German'; 
$native_name       = 'Deutsch';
$language_version  = '4.0';
$language_platform = '1.7.0';
$language_author   = 'Stefan Braunewell, Matthias Gallas, Florian Meerwinck, Christian M. Stefan';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Benutzerverwaltung';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Erweiterungen';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Sie sind hier: ';
$MENU['FORGOT'] = 'Anmelde-Details anfordern';
$MENU['GROUP'] = 'Gruppe';
$MENU['GROUPS'] = 'Gruppen';
$MENU['HELP'] = 'Hilfe';
$MENU['LANGUAGES'] = 'Sprachen';
$MENU['LOGIN'] = 'Anmeldung';
$MENU['LOGOUT'] = 'Abmelden';
$MENU['MEDIA'] = 'Medien';
$MENU['MODULES'] = 'Module';
$MENU['PAGES'] = 'Seiten';
$MENU['PREFERENCES'] = 'Meine Daten';
$MENU['SETTINGS'] = 'Grundeinstellungen';
$MENU['START'] = 'Dashboard';
$MENU['TEMPLATES'] = 'Templates';
$MENU['USERS'] = 'Benutzer';
$MENU['VIEW'] = 'Ansicht';


$TEXT['ACTIONS'] = 'Aktionen';
$TEXT['ACTIVE'] = 'Aktiv';
$TEXT['ADD'] = 'Hinzufügen';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Abschnitt hinzufügen';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Verwaltung';
$TEXT['ADMINISTRATION_TOOL'] = 'Verwaltungsprogramme';
$TEXT['ADMINISTRATORS'] = 'Seite bearbeiten (Backend)';
$TEXT['ADVANCED'] = 'Erweitert';
$TEXT['ALLOWED_VIEWERS'] = 'Seite sehen (Frontend)';
$TEXT['ANCHOR'] = 'Anker';
$TEXT['APP_NAME'] = 'Verwaltungswerkzeuge';
$TEXT['ARE_YOU_SURE'] = 'Aktion wirklich durchführen?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Zurück';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Sichern';
$TEXT['BASIC'] = 'Einfach';
$TEXT['BLOCK'] = 'Block';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Testmail wird gesendet …';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'E-Mail-Konfiguration testen';
$TEXT['CALENDAR'] = 'Kalender';
$TEXT['CANCEL'] = 'Abbrechen';
$TEXT['CAP_EDIT_CSS'] = 'Stylesheet bearbeiten';
$TEXT['CHANGE'] = 'Ändern';
$TEXT['CHANGES'] = 'Änderungen';
$TEXT['CHANGE_SETTINGS'] = 'Einstellungen ändern';
$TEXT['CHARACTERS'] = 'Zeichen';
$TEXT['CHARSET'] = 'Zeichensatz';
$TEXT['CLOSE'] = 'Schließen';
$TEXT['CODE'] = 'Code';
$TEXT['CODE_SNIPPET'] = 'Snippet';
$TEXT['COLLAPSE'] = 'Ausblenden';
$TEXT['COMMENT'] = 'Kommentar';
$TEXT['COMMENTS'] = 'Kommentare';
$TEXT['CREATE_FOLDER'] = 'Ordner anlegen';
$TEXT['CURRENT'] = 'Aktuell';
$TEXT['CURRENT_PAGE'] = 'Aktuelle Seite';
$TEXT['CURRENT_PASSWORD'] = 'Bisheriges Passwort';
$TEXT['CUSTOM'] = 'Benutzerdefiniert';
$TEXT['DATABASE'] = 'Datenbank';
$TEXT['DATE'] = 'Datum';
$TEXT['DATE_FORMAT'] = 'Datumsformat';
$TEXT['DEFAULT'] = 'Standard';
$TEXT['DEFAULT_CHARSET'] = 'Standard-Zeichensatz';
$TEXT['DELETE'] = 'Löschen';
$TEXT['DELETED'] = 'Gelöscht';
$TEXT['DELETE_DATE'] = 'Datum löschen';
$TEXT['DESCRIPTION'] = 'Beschreibung';
$TEXT['DESIGNED_FOR'] = 'Entworfen für';
$TEXT['DIRECTORIES'] = 'Verzeichnisse';
$TEXT['DISABLED'] = 'Deaktiviert';
$TEXT['DISPLAY_NAME'] = 'Angezeigter Name';
$TEXT['EMAIL'] = 'E-Mail';
$TEXT['ENABLED'] = 'Aktiviert';
$TEXT['END'] = 'Ende';
$TEXT['ERROR'] = 'Fehler';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Verwende Systemeinstellung (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Fehler und Warnungen unterdrücken (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Fehler und Warnungen anzeigen (Entwicklung)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Nur Fehler, keine Warnungen anzeigen';
$TEXT['EXECUTE'] = 'Ausführen';
$TEXT['EXPAND'] = 'Ausklappen';
$TEXT['EXTEND_SESSION'] = 'Sitzung verlängern';
$TEXT['EXTENSION'] = 'Erweiterung';
$TEXT['FIELD'] = 'Feld';
$TEXT['FILE'] = 'Datei';
$TEXT['FILENAME'] = 'Dateiname';
$TEXT['FILES'] = 'Dateien';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Zugriffsrechte';
$TEXT['FOLDER'] = 'Ordner';
$TEXT['FOOTER'] = 'Fußzeile';
$TEXT['FORGOTTEN_DETAILS'] = 'Haben Sie Ihre Zugangsdaten vergessen?';
$TEXT['FORGOT_DETAILS'] = 'Haben Sie Ihre Zugangsdaten vergessen?';
$TEXT['FROM'] = 'von';
$TEXT['FRONTEND'] = 'Frontend';
$TEXT['FUNCTION'] = 'Funktion';
$TEXT['GO_TO_NEW_PAGE'] = 'Zur neu erstellten Seite gehen';
$TEXT['GROUP'] = 'Gruppe';
$TEXT['HEADER'] = 'Kopfzeile';
$TEXT['HEADING'] = 'Überschrift';
$TEXT['HEADING_ADD_USER'] = 'Benutzer hinzufügen';
$TEXT['HEADING_MODIFY_USER'] = 'Benutzer bearbeiten';
$TEXT['HEADING_CSS_FILE'] = 'Aktuelle Moduldatei: ';
$TEXT['HEIGHT'] = 'Höhe';
$TEXT['HIDDEN'] = 'Versteckt';
$TEXT['HIDE'] = 'Verstecken';
$TEXT['HIDE_ADVANCED'] = 'Erweiterte Optionen ausblenden';
$TEXT['HOME'] = 'Home';
$TEXT['HOMEPAGE_REDIRECTION'] = 'URL-Umleitung zur ersten Seite';
$TEXT['HOME_FOLDER'] = 'Persönlicher Ordner';
$TEXT['HOME_FOLDERS'] = 'Persönliche Ordner';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Bild';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Um eine Sprache zu installieren oder zu aktualisieren, Sprachdatei (z.B. DE.php) und Flaggenicon (z.B. DE.svg) <strong>via FTP</strong> nach /languages kopieren. Dann auf den "Neu laden"-Button klicken.';
$TEXT['INLINE'] = 'Integriert';
$TEXT['INSTALL'] = 'Installieren';
$TEXT['INSTALLATION'] = 'Installation';
$TEXT['INSTALLATION_URL'] = 'Installationsadresse(URL)';
$TEXT['INSTALLED'] = 'installiert';
$TEXT['INTRO'] = 'Eingangs';
$TEXT['INTRO_PAGE'] = 'Vorschaltseite';
$TEXT['KEYWORDS'] = 'Schlüsselwörter';
$TEXT['LANGUAGE'] = 'Sprache';
$TEXT['LENGTH'] = 'Länge';
$TEXT['LEVEL'] = 'Ebene';
$TEXT['LICENSE'] = 'Lizenz';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix-basierend';
$TEXT['LIST_OPTIONS'] = 'Auswahlliste';
$TEXT['LOGGED_IN'] = 'Angemeldet';
$TEXT['LOGIN'] = 'Anmeldung';
$TEXT['LONG'] = 'Lang';
$TEXT['LOOP'] = 'Schleife';
$TEXT['MAIN'] = 'Hauptblock';
$TEXT['MANAGE'] = 'Verwalten:';
$TEXT['MEDIA_DIRECTORY'] = 'Medienverzeichnis';
$TEXT['MENU'] = 'Menü';
$TEXT['MENU_TITLE'] = 'Menütitel';
$TEXT['MESSAGE'] = 'Nachricht';
$TEXT['MODIFY'] = 'Ändern';
$TEXT['MODIFY_CONTENT'] = 'Inhalt ändern';
$TEXT['MODIFY_SETTINGS'] = 'Einstellungen ändern';
$TEXT['MODULE_PERMISSIONS'] = 'Modulberechtigungen';
$TEXT['MOVE_DOWN'] = 'Abwärts verschieben';
$TEXT['MOVE_UP'] = 'Aufwärts verschieben';
$TEXT['MULTIPLE_MENUS'] = 'Mehrere Menüs';
$TEXT['MULTISELECT'] = 'Mehrfachauswahl';
$TEXT['NAME'] = 'Name';
$TEXT['NEED_CURRENT_PASSWORD'] = 'Bitte vor dem Absenden des Formulars die Änderungen mit dem aktuellem Passwort bestätigen';
$TEXT['NEED_TO_LOGIN'] = 'Wollen Sie sich anmelden?';
$TEXT['NEW_PASSWORD'] = 'Neues Passwort';
$TEXT['NEW_WINDOW'] = 'Neues Fenster';
$TEXT['NEXT'] = 'nächste';
$TEXT['NEXT_PAGE'] = 'nächste Seite';
$TEXT['NO'] = 'Nein';
$TEXT['NONE'] = 'Keine';
$TEXT['NONE_FOUND'] = 'Nichts gefunden';
$TEXT['NOT_FOUND'] = 'Nicht gefunden';
$TEXT['NOT_INSTALLED'] = 'nicht installiert';
$TEXT['NO_RESULTS'] = 'Keine Ergebnisse';
$TEXT['OF'] = 'von';
$TEXT['OLDWBCE'] = '<b style="color:red">WBCE CMS-Aktualisierung verfügbar, bitte updaten auf Version  </b>';
$TEXT['ON'] = 'am';
$TEXT['OPEN'] = 'öffnen';
$TEXT['OPTION'] = 'Option';
$TEXT['OTHERS'] = 'Alle';
$TEXT['OUT_OF'] = 'von';
$TEXT['PAGE'] = 'Seite';
$TEXT['PAGES_DIRECTORY'] = 'Seitenverzeichnis';
$TEXT['PAGES_PERMISSIONS'] = 'Seitenberechtigungen';
$TEXT['PAGE_EXTENSION'] = 'Dateiendungen';
$TEXT['PAGE_LANGUAGES'] = 'Mehrsprachige Webseite';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Limit der Seitenebenen';
$TEXT['PAGE_SPACER'] = 'Leerzeichen';
$TEXT['PAGE_TITLE'] = 'Seitentitel';
$TEXT['PAGE_TRASH'] = 'Papierkorb';
$TEXT['PARENT'] = 'Übergeordnete Seite';
$TEXT['PASSWORD'] = 'Passwort';
$TEXT['PATH'] = 'Pfad';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP-Fehlermeldungen';
$TEXT['PLEASE_LOGIN'] = 'Bitte anmelden';
$TEXT['PLEASE_SELECT'] = 'Bitte auswählen';
$TEXT['POST'] = 'Beitrag';
$TEXT['POSTS_PER_PAGE'] = 'Nachrichten pro Seite';
$TEXT['POST_FOOTER'] = 'Nachrichten-Fußzeile';
$TEXT['POST_HEADER'] = 'Nachrichten-Kopfzeile';
$TEXT['PREVIOUS'] = 'vorherige';
$TEXT['PREVIOUS_PAGE'] = 'vorherige Seite';
$TEXT['PRIVATE'] = 'Privat';
$TEXT['PUBLIC'] = 'öffentlich';
$TEXT['PUBL_END_DATE'] = 'Ablaufdatum';
$TEXT['PUBL_START_DATE'] = 'Startdatum';
$TEXT['READ'] = 'Lesen';
$TEXT['READ_MORE'] = 'Weiterlesen';
$TEXT['REDIRECT_AFTER'] = 'Weiterleitung nach (ms)';
$TEXT['REGISTERED'] = 'Registriert';
$TEXT['RELOAD'] = 'Neu laden';
$TEXT['RELOAD_PAGE'] = 'Seite neu laden';
$TEXT['RENAME'] = 'Umbenennen';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Diese Dateitypen nicht hochladen';
$TEXT['REQUIRED'] = 'Erforderlich';
$TEXT['REQUIREMENT'] = 'Voraussetzung';
$TEXT['RESET'] = 'Zurücksetzen';
$TEXT['RESIZE'] = 'Größe ändern';
$TEXT['RESTORE'] = 'Wiederherstellen';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Neues Passwort wiederholen';
$TEXT['RETYPE_PASSWORD'] = 'Neues Passwort wiederholen';
$TEXT['SAME_WINDOW'] = 'Gleiches Fenster';
$TEXT['SAVE'] = 'Speichern';
$TEXT['SEARCH'] = 'Suche';
$TEXT['SEARCHING'] = 'Suchen';
$TEXT['SECTION'] = 'Abschnitt';
$TEXT['SECTION_BLOCKS'] = 'Blöcke';
$TEXT['SEC_ANCHOR'] = 'Text Abschnitts-Anker';
$TEXT['SEND_DETAILS'] = 'Anmeldedaten senden';
$TEXT['SERVER_EMAIL'] = 'Server-E-Mail';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Server-Betriebssystem';
$TEXT['SESSION_IDENTIFIER'] = 'Sitzungs-ID';
$TEXT['SETTINGS'] = 'Optionen';
$TEXT['SHORT'] = 'Kurz';
$TEXT['SHOW'] = 'Zeigen';
$TEXT['SHOW_ADVANCED'] = 'Erweiterte Optionen anzeigen';
$TEXT['SIGNUP'] = 'Registrierung';
$TEXT['SIZE'] = 'Größe';
$TEXT['SMART_LOGIN'] = 'Intelligente Anmeldung';
$TEXT['START'] = 'Start';
$TEXT['SUBJECT'] = 'Betreff';
$TEXT['SUBMISSION_ID'] = 'Eintragungs-ID';
$TEXT['SUBMITTED'] = 'eingetragen';
$TEXT['SUCCESS'] = 'Erfolgreich';
$TEXT['SYSTEM_DEFAULT'] = 'Standardeinstellung';
$TEXT['SYSTEM_PERMISSIONS'] = 'Zugangsberechtigungen';
$TEXT['TABLE_PREFIX'] = 'Tabellenpräfix';
$TEXT['TARGET'] = 'Ziel';
$TEXT['TARGET_FOLDER'] = 'Zielordner';
$TEXT['TEMPLATE'] = 'Template';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Zugriffsrechte für Templates';
$TEXT['TEXT'] = 'Text';
$TEXT['TEXTAREA'] = 'Langtext';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Zeit';
$TEXT['TIMEZONE'] = 'Zeitzone';
$TEXT['TIME_FORMAT'] = 'Zeitformat';
$TEXT['COLOR_MODE_CVD'] = 'Rot-Grün-Schwäche';
$TEXT['VISIBILITY_ICONS'] = 'Seitenbaum-Symbole';
$TEXT['TITLE'] = 'Titel';
$TEXT['TO'] = 'zu';
$TEXT['TOP_FRAME'] = 'Frameset sprengen';
$TEXT['TRASH_EMPTIED'] = 'Papierkorb geleert';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Styleangaben bearbeiten';
$TEXT['TYPE'] = 'Art';
$TEXT['UNINSTALL'] = 'Deinstallieren';
$TEXT['UNKNOWN'] = 'Unbekannt';
$TEXT['UNLIMITED'] = 'Unbegrenzt';
$TEXT['UP'] = 'Aufwärts';
$TEXT['UPGRADE'] = 'Aktualisieren';
$TEXT['UPLOAD_FILES'] = 'Datei(en) übertragen';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Benutzer';
$TEXT['USERNAME'] = 'Benutzername';
$TEXT['USERS_DELETED'] = 'Benutzer ist als gelöscht markiert';
$TEXT['VERIFICATION'] = 'Prüfziffer';
$TEXT['VERSION'] = 'Version';
$TEXT['VIEW'] = 'Ansicht';
$TEXT['VIEW_DETAILS'] = 'Details';
$TEXT['VISIBILITY'] = 'Sichtbarkeit';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Standard-Absenderadresse';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Standard-Absendername';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Bitte geben Sie eine Standard-Absenderadresse und einen Absendernamen an. Als Absender-E-Mail-Adresse empfiehlt sich ein Format wie: <strong>existierendespostfach@ihredomain.tld</strong>. Die Standardwerte werden nur verwendet, wenn keine anderen Werte von WBCE CMS bzw. installierten Modulen gesetzt wurden.';
$TEXT['WBMAILER_FUNCTION'] = 'E-Mail-Versandmethode';
$TEXT['WBMAILER_PHP'] = 'sendmail (PHP)';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP-Authentifizierung';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP-Host';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP-Passwort';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP-Loginname';
$TEXT['WEBSITE_DESCRIPTION'] = 'Website-Beschreibung';
$TEXT['WEBSITE_FOOTER'] = 'Fußzeile';
$TEXT['WEBSITE_HEADER'] = 'Kopfzeile';
$TEXT['WEBSITE_KEYWORDS'] = 'Schlüsselwörter';
$TEXT['WEBSITE_TITLE'] = 'Website-Titel';
$TEXT['WELCOME_BACK'] = 'Willkommen zurück';
$TEXT['WIDTH'] = 'Breite';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Einstellungen für Schreibrechte';
$TEXT['WRITE'] = 'Schreiben';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG-Editor';
$TEXT['YES'] = 'Ja';
$TEXT['SELECT_ALL'] = 'alle auswählen';
$TEXT['DESELECT_ALL'] = 'alle abwählen';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Add-On Voraussetzungen nicht erfüllt';
$HEADING['ADD_CHILD_PAGE'] = 'Unterseite hinzufügen';
$HEADING['ADD_GROUP'] = 'Gruppe hinzufügen';
$HEADING['ADD_PAGE'] = 'Seite hinzufügen';
$HEADING['ADD_USER'] = 'Benutzer hinzufügen';
$HEADING['ADMINISTRATION_TOOLS'] = 'Admin-Tools';
$HEADING['CREATE_FOLDER'] = 'Ordner erstellen';
$HEADING['DEFAULT_SETTINGS'] = 'Standardeinstellungen';
$HEADING['GENERAL_SETTINGS'] = 'Allgemeine Optionen';
$HEADING['INSTALL_LANGUAGE'] = 'Sprache hinzufügen';
$HEADING['INSTALL_MODULE'] = 'Modul installieren';
$HEADING['INSTALL_TEMPLATE'] = 'Template installieren';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Sprachdateien manuell ausführen';
$HEADING['INVOKE_MODULE_FILES'] = 'Moduldateien manuell ausführen';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Templatedateien manuell ausführen';
$HEADING['LANGUAGE_DETAILS'] = 'Details zur Sprache';
$HEADING['MANAGE_SECTIONS'] = 'Abschnitte verwalten';
$HEADING['MODIFY_GROUP'] = 'Gruppe ändern';
$HEADING['MODIFY_INTRO_PAGE'] = 'Vorschaltseite ändern';
$HEADING['MODIFY_PAGE'] = 'Seite ändern';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Seiteneinstellungen ändern';
$HEADING['MODIFY_USER'] = 'Benutzer ändern';
$HEADING['MODULE_DETAILS'] = 'Details zum Modul';
$HEADING['MY_SETTINGS'] = 'Einstellungen';
$HEADING['SEO_SETTINGS'] = 'SEO-Einstellungen';
$HEADING['SERVER_SETTINGS'] = 'Servereinstellungen';
$HEADING['TEMPLATE_DETAILS'] = 'Details zum Template';
$HEADING['UNINSTALL_LANGUAGE'] = 'Sprache deinstallieren';
$HEADING['UNINSTALL_MODULE'] = 'Modul deinstallieren';
$HEADING['UNINSTALL_TEMPLATE'] = 'Template deinstallieren';
$HEADING['UPLOAD_FILES'] = 'Datei(en) übertragen';
$HEADING['WBMAILER_SETTINGS'] = 'Maileinstellungen';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>BITTE BEACHTEN:</b> die unten aufgeführten '.$HEADING['WBMAILER_SETTINGS'].' werden momentan mit den Einstellungen aus der Datei <code>[WB_PATH]/include/PHPMailer/config_mail.php</code> überschrieben.<br />'
                                        . 'Um die HIER DRUNTER aufgeführten '.$HEADING['WBMAILER_SETTINGS'].' zu verwenden müssen die Einstellungen in der genannten Datei entfernt werden.';

/* NEW DIRECTORY REMOVAL STRINGS SINCE WBCE 1.7.0 */
/* END:NEW DIRECTORY REMOVAL STRINGS SINCE WBCE 1.7.0 */

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Fehler beim Abgleich der Add-On-Informationen.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Sprachen erfolgreich geladen';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Beim Hochladen oder Löschen von Modulen per FTP werden Modulfunktionen wie <code>install</code>, <code>upgrade</code> oder <code>uninstall</code> nicht automatisch ausgeführt. Solche Module funktionieren daher meist nicht richtig bzw. hinterlassen Datenbankeinträge beim Löschen per FTP.<br /><br /> Nachfolgend können die Modulfunktionen von per FTP hochgeladenen Modulen manuell ausgeführt werden.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Warnung: Eventuell vorhandene Datenbankeinträge eines Moduls gehen verloren. Bitte nur bei Problemen mit per FTP hochgeladenen Modulen verwenden.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Module erfolgreich geladen';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Überschreibe neuere Dateien';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Installation fehlgeschlagen. Ihr System erfüllt nicht alle Voraussetzungen für diese Erweiterung. Um diese Erweiterung nutzen zu können, müssen nachfolgende Updates durchgeführt werden.';
$MESSAGE['ADDON_RELOAD'] = 'Abgleich der Datenbank mit den Informationen aus den Add-On-Dateien (z.B. nach FTP Upload).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Templates erfolgreich geladen';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Ungenügende Zugangsberechtigungen';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Das Passwort kann nur einmal pro Stunde zurückgesetzt werden';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Das Passwort konnte nicht versendet werden, bitte kontaktieren Sie den Systemadministrator';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Die angegebene E-Mail-Adresse ist nicht registriert';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Das Passwort dieses Kontos kann hier nicht zurückgesetzt werden. Bitte wenden Sie sich an den Administrator.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Bitte geben Sie Ihre E-Mail-Adresse an';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Ihr Benutzername und Ihr Passwort wurden an Ihre E-Mail-Adresse gesendet';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Kein aktiver Inhalt auf dieser Seite vorhanden';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Sie haben keine Leserechte für diese Inhalte';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Kann im Zielverzeichnis nicht schreiben';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Deinstallation fehlgeschlagen';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Deinstallation verweigert!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Deinstallation nicht möglich: Erweiterung wird noch benutzt.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => 'Das {{type}} <strong>{{type_name}}</strong> kann nicht deinstalliert werden, weil es auf %d Seite benutzt wird:',
    'other' => 'Das {{type}} <strong>{{type_name}}</strong> kann nicht deinstalliert werden, weil es auf %d Seiten benutzt wird:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Das Template <strong>{{name}}</strong> kann nicht deinstalliert werden, weil es als Standard-Template hinterlegt ist.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Das Template <strong>{{name}}</strong> kann nicht deinstalliert werden, weil es das derzeit verwendete Backend-Theme ist.';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Bitte beachten Sie, dass Sie nur den folgenden Dateityp auswählen können:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Bitte beachten Sie, dass Sie nur folgende Dateitypen auswählen können:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Bitte alle Felder ausfüllen';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Das Modul ist nicht ordnungsgemäß installiert!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nicht installiert';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Die Datenbanksicherung kann je nach Größe der Datenbank einige Minuten dauern.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Bitte versuchen Sie es später noch einmal ...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Sicherheitsverletzung! Zugriff wurde verweigert!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Erfolgreich deinstalliert';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Momentan in Bearbeitung';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Die Gruppe hat noch Mitglieder';
$MESSAGE['GROUPS_ADDED'] = 'Die Gruppe wurde erfolgreich hinzugefügt';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Sind Sie sicher, dass Sie die ausgewählte Gruppe löschen möchten (Nur Gruppen ohne Benutzer können gelöscht werden)?';
$MESSAGE['GROUPS_DELETED'] = 'Die Gruppe wurde erfolgreich gelöscht';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Der Gruppenname wurde nicht angegeben';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Der Gruppenname existiert bereits';
$MESSAGE['GROUPS_SAVED'] = 'Die Gruppe wurde erfolgreich gespeichert';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Der Benutzername oder das Passwort ist nicht korrekt';
$MESSAGE['LOGIN_BLOCKED'] = 'Sie wurden wegen zu vieler fehlgeschlagener Anmeldeversuche vorübergehend gesperrt. Bitte versuchen Sie es später erneut.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Zu viele Anmeldeversuche';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Bitte geben Sie unten Benutzername und Passwort ein';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Bitte geben Sie Ihr Passwort ein';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Bitte geben Sie Ihren Benutzernamen ein';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Das Umbenennen war nicht erfolgreich';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Die Datei wurde gelöscht';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Verzeichnis existiert nicht oder Zugriff verweigert.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Ein Verzeichnis mit dem angegebenen Namen existiert bereits';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Das Verzeichnis konnte nicht angelegt werden';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Eine Datei mit dem angegebenen Namen existiert bereits';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Verzeichnis ist leer';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Die eingegebene Prüfziffer ist nicht korrekt.';
$MESSAGE['PAGES_ADDED'] = 'Die Seite wurde erfolgreich hinzugefügt';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Bitte geben Sie einen Menütitel ein';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Bitte geben Sie einen Titel für die Seite ein';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Das Accessfile konnte im Seiten-Verzeichnis nicht angelegt werden (ungenügende Schreibrechte?)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Das Accessfile konnte im Seiten-Verzeichnis nicht gelöscht werden (ungenügende Schreibrechte?)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Bei der Zusammenstellung der Seite ist ein Fehler aufgetreten';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Sind Sie sicher, dass Sie die ausgewählte Seite (und ggf. deren Unterseiten!) löschen möchten';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Sie dürfen diese Seite nicht ändern';
$MESSAGE['PAGES_INTRO_LINK'] = 'Vorschaltseite bearbeiten';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Die Vorschaltseite konnte nicht bearbeitet werden (ungenügende Schreibrechte?)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Vorschaltseite wurde erfolgreich gespeichert';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Die letzte Änderung wurde durchgeführt von';
$MESSAGE['PAGES_NOT_FOUND'] = 'Die Seite wurde nicht gefunden';
$MESSAGE['PAGES_NOT_SAVED'] = 'Fehler beim Speichern der Seite';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Eine Seite mit diesem Titel existiert bereits';
$MESSAGE['PAGES_REORDERED'] = 'Die Seite wurde erfolgreich neu zusammengestellt';
$MESSAGE['PAGES_SAVED'] = 'Die Seite wurde erfolgreich gespeichert';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Die Seiteneinstellungen wurden erfolgreich gespeichert';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Einstellungen für diesen Abschnitt erfolgreich gespeichert';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Das eingegebene Bestätigungs-Passwort ist nicht korrekt. <br /><b>Änderungen müssen mit dem aktuellen Passwort bestätigt werden</b>.';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Persönliche Daten wurden erfolgreich gespeichert';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Es wurden unzulässige Zeichen für das Passwort verwendet';
$MESSAGE['PREFERENCES_LOCKED'] = 'Die Daten dieses Kontos kann nur der Administrator ändern.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Das Passwort wurde erfolgreich geändert';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Änderung des Datensatzes ist fehlgeschlagen.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Datensatz wurde erfolgreich aktualisiert.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Neuer Datensatz wurde erfolgreich hinzugefügt.';
$MESSAGE['SESSION_EXPIRED'] = 'Ihre Sitzung ist abgelaufen. Laden Sie die Seite neu und melden Sie sich wieder an – noch nicht gespeicherte Änderungen gehen dabei verloren.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Ihre Sitzung ist abgelaufen – die letzte Aktion wurde nicht ausgeführt, nichts wurde gespeichert. Laden Sie die Seite neu und melden Sie sich wieder an.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Ihre Sitzung läuft in %s ab. Speichern Sie Ihre Änderungen oder verlängern Sie die Sitzung.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Diese Seite war zu lange geöffnet, ihr Sicherheitsschlüssel ist abgelaufen – die letzte Aktion wurde nicht ausgeführt. Laden Sie die Seite neu und versuchen Sie es noch einmal.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'noch %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d zu viel';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Dieser Wert ist ungültig';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Bitte beachten Sie: Wenn Sie dieses Feld anklicken, gehen alle ungespeicherten Änderungen verloren';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Dieses Feld ist erforderlich';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 gehört zu STARTTLS, Port 465 zu SSL/TLS. Bitte die passende Verschlüsselung oder den passenden Port wählen.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Das ist eine Platzhalter-Adresse (example.com, .test, .invalid …): Damit lässt sich keine E-Mail senden oder empfangen.';
$MESSAGE['SETTINGS_SAVED'] ='Die Grundeinstellungen wurden erfolgreich gespeichert';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Konfigurationsdatei konnte nicht geöffnet werden';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Die Konfigurationsdatei konnte nicht geschrieben werden';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Bitte beachten Sie: Dies wird nur zu Testzwecken empfohlen';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Hallo {LOGIN_DISPLAY_NAME},

Sie erhalten diese E-Mail, weil Sie ein neues Passwort angefordert haben.

Ihre neuen Anmeldedaten für {LOGIN_WEBSITE_TITLE} lauten:

Benutzername: {LOGIN_NAME}
Passwort: {LOGIN_PASSWORD}

Das bisherige Passwort wurde durch das neue Passwort ersetzt.
Sollten Sie Fragen oder Probleme mit den neuen Login Daten haben
kontaktieren Sie bitte das Webseiten-Team oder den Administrator von {LOGIN_WEBSITE_TITLE}.

----------------------------------------
Diese E-Mail wurde automatisch erstellt!';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Ihre Anmeldedaten';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Bitte geben Sie Ihre E-Mail-Adresse an';
$MESSAGE['START_CURRENT_USER'] = 'Sie sind angemeldet als:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Das Installations-Verzeichnis "/install" existiert noch! Dies stellt ein Sicherheitsrisiko dar. Bitte löschen.';
$MESSAGE['START_VAR_EXPOSED'] = 'Das Verzeichnis var/ (Logs, Backups, Caches) ist über das Web lesbar.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess ist vorhanden, wird vom Webserver aber nicht angewendet.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess fehlt und konnte nicht angelegt werden — bitte hochladen oder var/ beschreibbar machen.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Sperren Sie var/ in der Webserver-Konfiguration:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Kein Zugriff auf die Serverkonfiguration? Schicken Sie diese Zeilen an Ihren Hoster.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Hochgeladene SVG-, HTML- und XML-Dateien sind nicht geschützt.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Direkt im Browser geöffnet, kann eine solche Datei Script mit Ihren Rechten ausführen. Der Webserver wendet media/.htaccess nicht an: die Header Content-Security-Policy (sandbox) und X-Content-Type-Options (nosniff) kommen nicht an. Ergänzen Sie sie in der Webserver-Konfiguration:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Die Integritätsprüfung ist fehlgeschlagen, bitte wenden Sie sich an den Administrator oder an das WBCE Forum';
$MESSAGE['START_WB_URL_SLASH'] = 'Bitte den Schrägstrich am Ende von WB_URL in der config.php entfernen!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Willkommen im Backend Ihrer Website';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Bitte beachten Sie: Um ein neu installiertes Template zu verwenden, müssen Sie dieses bei den "Grundeinstellungen" bzw. "Seiteneinstellungen" auswählen';
$MESSAGE['TESTMAIL_SUCCESS'] = "Der Mailserver hat die Test-E-Mail an <code>%s</code> angenommen. Bitte den Posteingang prüfen: Erst wenn sie dort ankommt, funktioniert alles.";
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = "Die Test-E-Mail an <code>%s</code> wurde an die Mailfunktion des Servers (PHP mail) übergeben. Ob sie zugestellt wird, zeigt nur der Posteingang.";
$MESSAGE['TESTMAIL_REASON'] = "Grund: %s";
$MESSAGE['TESTMAIL_RECIPIENT'] = "Die Testmail geht an %s";
$MESSAGE['TESTMAIL_FAILURE'] = "Die Test-E-Mail konnte nicht an <code>%s</code> versendet werden.<br />Bitte E-Mail-Einstellungen überprüfen und erneut versuchen.";
$MESSAGE['TESTMAIL_TIMEOUT'] = "Der Mailserver antwortet nicht. Bitte Verschlüsselung und Port prüfen (STARTTLS: 587, SSL/TLS: 465).";
$MESSAGE['UPLOAD_ERR_OK'] = 'Die Datei wurde erfolgreich hochgeladen';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Die Größe der hochgeladenen Datei überschreitet die PHP-Voreinstellung upload_max_filesize';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Die Größe der hochgeladenen Datei überschreitet die maximale Dateigröße.';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Die Datei wurde nur teilweise hochgeladen';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Es wurde keine Datei hochgeladen';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Fehlender temporärer Ordner';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Konnte Datei nicht schreiben. Fehlende Schreibrechte.';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Erweiterungsfehler';
$MESSAGE['USERS_ADDED'] = 'Der Benutzer wurde erfolgreich hinzugefügt';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'In die obigen Felder sollten nur Werte eingeben werden, wenn das Passwort geändert werden soll';
$MESSAGE['USERS_DELETED'] = 'Der Benutzer wurde erfolgreich gelöscht';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Die angegebene E-Mail-Adresse wird bereits verwendet';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Die angegebene E-Mail-Adresse ist ungültig';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Es wurden unzulässige Zeichen für den Benutzernamen verwendet';
$MESSAGE['USERS_NO_GROUP'] = 'Es wurde keine Gruppe ausgewählt';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Die eingegebenen Passworte stimmen nicht überein.';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Das eingegebene Passwort ist zu kurz';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Das eingegebene Passwort ist zu lang (höchstens 72 Zeichen)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Ein anderes Konto verwendet diesen Namen bereits';
$MESSAGE['USERS_SAVED'] = 'Der Benutzer wurde erfolgreich gespeichert';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Der angegebene Benutzername wird bereits verwendet';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Der eingegebene Benutzername ist zu kurz';
$MESSAGE['INVALID_SESSION_NAME'] = 'Die angegebene Sitzungs-ID enthält ungültige Zeichen. Es dürfen nur Kleinbuchstaben, Zahlen, Unter- und Bindestrich verwendet werden';


$OVERVIEW['ADMINTOOLS'] = 'Zugriff auf die Admin-Tools...';
$OVERVIEW['GROUPS'] = 'Verwaltung von Gruppen und deren Zugangsberechtigungen...';
$OVERVIEW['HELP'] = 'Noch Fragen? Hier finden Sie Antworten';
$OVERVIEW['LANGUAGES'] = 'Sprachen verwalten...';
$OVERVIEW['MEDIA'] = 'Verwaltung der im Medienordner gespeicherten Dateien...';
$OVERVIEW['MODULES'] = 'Verwaltung der Module...';
$OVERVIEW['PAGES'] = 'Verwaltung Ihrer Seiten...';
$OVERVIEW['PREFERENCES'] = 'Ändern persönlicher Einstellungen wie E-Mail-Adresse, Passwort, usw....';
$OVERVIEW['SETTINGS'] = 'Ändern der Optionen für WBCE...';
$OVERVIEW['START'] = 'Backend-Einstiegsseite';
$OVERVIEW['TEMPLATES'] = 'Templates verwalten...';
$OVERVIEW['USERS'] = 'Verwaltung von Benutzern, die sich anmelden dürfen...';
$OVERVIEW['VIEW'] = 'Ansicht Ihrer Website in einem neuen Fenster...';

// Die folgenden Zeichenketten wurden in WBCE 1.7.0 eingeführt, um
// maschinenlesbare Signale in menschenlesbare Texte zu übersetzen
//
// class AddonManager Signal-Strings
// ── Addon Lebenszyklus-Signale
$SIGNAL['ADDON_DETECTED']        = '%s %s erkannt.';
$SIGNAL['ADDON_STAGED']          = '%s %s wurde hochgeladen — bereit zur Installation.';
$SIGNAL['ADDON_UNSTAGED']        = '%s %s wurde deinstalliert und in den Staging-Bereich verschoben.';
$SIGNAL['ADDON_DELETED']         = '%s %s wurde dauerhaft gelöscht.';
$SIGNAL['ADDON_DELETE_ERROR']    = '%s %s konnte nicht dauerhaft gelöscht werden — Berechtigungen prüfen.';
$SIGNAL['ADDON_ACTIVATED']       = '%s %s wurde aktiviert.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s %s wurde deaktiviert.';
// ── ZIP / Entpacken
$SIGNAL['ADDON_EXTRACT_OK']      = 'Archiv für %s "%s" erfolgreich entpackt.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = 'Entpacken von %s "%s" fehlgeschlagen.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Von CodeVet blockiert: %s "%s" enthält unzulässigen Code und wurde nicht bereitgestellt.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet-Hinweis zu %s "%s": auffälliger, aber nicht blockierter Code gefunden — bitte Quelle prüfen.';
// ── Remote-Abruf
$SIGNAL['ADDON_FETCH_OK']        = '%s "%s" wurde erfolgreich heruntergeladen.';
$SIGNAL['ADDON_FETCH_ERROR']     = 'Download von %s "%s" fehlgeschlagen.';
// ── Vorprüfung
$SIGNAL['ADDON_PRECHECK_OK']     = '%s "%s": Voraussetzung erfüllt.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s "%s": Voraussetzung nicht erfüllt — Installation abgebrochen.';
// ── Datenbank
$SIGNAL['ADDON_INSERTED_OK']     = '%s "%s" wurde erfolgreich installiert.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s "%s" wurde erfolgreich aktualisiert.';
$SIGNAL['ADDON_DB_ERROR']        = '%s "%s": Datenbankfehler aufgetreten.';
// ── Skripte
$SIGNAL['ADDON_SCRIPT_OK']       = '%s "%s": Skript erfolgreich ausgeführt.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s "%s": kein Skript gefunden (übersprungen).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s "%s": Skript meldete einen Fehler.';
// ── Dateientfernung
$SIGNAL['ADDON_REMOVED_OK']      = '%s "%s" wurde vom Datenträger entfernt.';
// ── Neu laden
$SIGNAL['ADDON_RELOAD_OK']       = '%s "%s": erfolgreich vom Datenträger neu geladen.';
// ── Schutzprüfungen
$SIGNAL['ADDON_IN_USE']          = '%s "%s" kann nicht deinstalliert werden — wird noch aktiv verwendet.';
$SIGNAL['ADDON_IS_CORE']         = '%s "%s" kann nicht deinstalliert werden — ist eine Kernkomponente.';
$SIGNAL['ADDON_IS_DEFAULT']      = '%s "%s" kann nicht deinstalliert werden — ist aktuell der Standard.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'In %s "%s" kann nicht geschrieben werden — Ordnerberechtigungen prüfen.';
// ── Versionsprüfung
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s "%s" ist bereits auf dem aktuellen Stand.';
$SIGNAL['ADDON_TYPE_module']      = 'Modul';
$SIGNAL['ADDON_TYPE_template']    = 'Template';
$SIGNAL['ADDON_TYPE_language']    = 'Sprache';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s "%s" ist auf dem neuesten Stand.';
// ── Pfad / Info
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s "%s" wurde nicht gefunden.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s "%s": info.php fehlt oder ist ungültig.';
// ── Upload-Fehler
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Upload-Fehler für "%s": siehe Details unten.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Upload-Fehler: "%s" überschreitet das Serverlimit.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Upload-Fehler: "%s" überschreitet das Formularlimit.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Upload-Fehler: "%s" wurde nur teilweise hochgeladen.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Upload-Fehler: keine Datei ausgewählt.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Upload-Fehler: temporärer Ordner fehlt auf dem Server.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Upload-Fehler: "%s" konnte nicht gespeichert werden.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Upload-Fehler: eine PHP-Erweiterung hat den Upload von "%s" gestoppt.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Upload-Fehler: unbekannter Fehler bei "%s".';

// pathRemove() Signal-Strings
$SIGNAL['RM_DIR_OK']                 = 'Verzeichnis `%s` und alle Inhalte wurden erfolgreich entfernt.';
$SIGNAL['RM_FILE_OK']                = 'Datei `%s` wurde erfolgreich entfernt.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Der Pfad `%s` existiert nicht.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Das Verzeichnis `%s` existiert, ist aber nicht lesbar.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` konnte nicht entfernt werden (Berechtigung, gesperrt oder anderer Fehler).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Zugriff auf `%s` verweigert.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Das Verzeichnis `%s` oder eine Datei darin konnte nicht entfernt werden.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Der Name der Website. Er erscheint im Browser-Tab und in Suchmaschinen-Treffern, sofern eine Seite keinen eigenen Titel hat.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Standard <meta:description> für alle Seiten, die keine eigene haben. Suchmaschinen zeigen sie oft als Text unter dem Treffer.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Standard-Schlüsselwörter <meta:keywords>, durch Kommas getrennt. Die großen Suchmaschinen werten sie kaum noch aus.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Text oder HTML, den das Template an seiner Kopfzeilen-Stelle ausgibt, z. B. einen Slogan. Ob und wo er erscheint, entscheidet das Template.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Text oder HTML für die Fußzeile des Templates, z. B. Copyright oder Impressum-Link. Ob und wo er erscheint, entscheidet das Template.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Eingeschaltet bleiben gelöschte Seiten markiert im Seitenbaum und lassen sich wiederherstellen. Ausgeschaltet ist eine gelöschte Seite sofort endgültig weg.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Zeigt beim Aufruf der Domain zuerst eine eigene Einstiegsseite (Intro), noch vor der Startseite. Ausgeschaltet ist sie für Besucher und Suchmaschinen nicht mehr erreichbar.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Jeder Benutzer bekommt im Medienbereich einen eigenen Ordner und sieht nur diesen. Administratoren sehen weiterhin alles.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Wie tief Seiten ineinander verschachtelt werden dürfen. Bei 1 gibt es nur Hauptseiten ohne Unterseiten.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Wenn eingeschaltet, kann jeder Seite unter ihren Einstellungen eine Sprache zugewiesen werden.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Seiten lassen sich einem von mehreren Menüs des Templates zuordnen, z. B. Haupt- oder Fußmenü. Das Template muss mehrere Menüs anbieten.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Erlaubt, einer Seite mehrere Abschnitte (Module) hinzuzufügen, sie zu entfernen und umzusortieren. Ausgeschaltet behält jede Seite die Abschnitte, die sie hat.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Abschnitte lassen sich einem Layout-Bereich des Templates zuweisen, z. B. "Inhalt" oder "Seitenleiste". Das Template muss mehrere Blöcke anbieten.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Eingeschaltet leitet der Aufruf der Domain auf die Adresse der ersten Seite weiter. Ausgeschaltet erscheint die erste Seite direkt unter der Domain.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Besucher können sich im Frontend anmelden, z. B. für private oder nur für registrierte Benutzer sichtbare Seiten.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Die Gruppe, in die selbst registrierte Benutzer kommen. „Deaktiviert“ schaltet die Selbstregistrierung ab. (Die Administratoren-Gruppe steht nie zur Wahl.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Das Anmeldeformular im Frontend bekommt bei jedem Aufruf zufällige Feldnamen. Das erschwert automatisierte Anmeldeversuche und das Vorausfüllen durch den Browser. Die Backend-Anmeldung bleibt unverändert.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'So lange bleibt eine Meldung nach dem Speichern stehen, bevor es zurückgeht, in Millisekunden. 0 heißt sofort, -1 heißt keine automatische Weiterleitung (Zurück-Schaltfläche).';
$HINT['SETTINGS_SEARCH']                     = 'Wer die Suche der Website benutzen darf. Alles Weitere zur Suche steht im Admin-Tool WBCE Suche.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Die Standardsprache der Website und des Backends. Benutzer können in ihren Einstellungen eine eigene wählen.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Die Zeitzone, in der Datum und Uhrzeit angezeigt werden. Benutzer können in ihren Einstellungen eine eigene wählen.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Das ist ein fester Versatz aus einer früheren Version, ohne Sommerzeit. Bitte die tatsächliche Zeitzone wählen (z. B. Europe/Berlin).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Wie Datumsangaben angezeigt werden, solange ein Benutzer kein eigenes Format gewählt hat.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Wie Uhrzeiten angezeigt werden, solange ein Benutzer kein eigenes Format gewählt hat.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Das Template der Website. Einzelne Seiten können in ihren Einstellungen ein anderes Template verwenden.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Das Template des Backend Verwaltungsbereichs.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Der Editor für Text-Abschnitte. „Keine“ zeigt ein einfaches Textfeld für reines HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Die Zeichenkodierung der Ausgabe. UTF-8 deckt alle Sprachen ab; ein Wechsel ändert bestehende Inhalte nicht automatisch.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Welche PHP-Fehler und -Warnungen auf der Seite erscheinen. Auf einer öffentlichen Website sollten sie unterdrückt sein (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Der Name des Sitzungs-Cookies. Nur Kleinbuchstaben, Ziffern, Unter- und Bindestrich. Eine Änderung meldet alle angemeldeten Benutzer ab.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Vorsilbe für die Sprungmarken der Abschnitte, z. B. „wbce_“ ergibt „#wbce_12“. Leer lassen, um keine Anker auszugeben.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Dieses Zeichen ersetzt Leerzeichen in den Adressen neuer Seiten, z. B. „-“: aus „Über uns“ wird „ueber-uns“.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Der Ordner für die Seitendateien, z. B. „/pages“. Bestehende Seiten werden bei einer Änderung nicht verschoben.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Der Ordner für hochgeladene Dateien, z. B. „/media“. Vorhandene Dateien werden bei einer Änderung nicht verschoben.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Die Dateiendung der Seitendateien, normalerweise „.php“. Gilt nur für neu angelegte Seiten.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Das Betriebssystem des Webservers. Unter Windows gibt es keine Unix-Dateirechte, deshalb sind die Felder dafür dann ausgeblendet.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Dateiendungen, die im Medienbereich nicht hochgeladen werden dürfen, durch Kommas getrennt. Muster wie „ph.*?“ erfassen mehrere Endungen.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Die Zugriffsrechte, mit denen WBCE neue Dateien anlegt.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Die Zugriffsrechte, mit denen WBCE neue Verzeichnisse anlegt.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Absender aller System-E-Mails (Passwort vergessen, Registrierung, Formulare). Am besten ein echtes Postfach unter der eigenen Domain, sonst landen die Mails leicht im Spam.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Der Name, der beim Empfänger als Absender erscheint.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '„sendmail (PHP)“ nutzt die Mail-Funktion des Servers. „SMTP“ verschickt über einen eigenen Mailserver und kommt meist zuverlässiger an.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Die Adresse des Mailservers, z. B. „smtp.example.com“.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Der Port des Mailservers, meist 587 (STARTTLS) oder 465 (SSL/TLS); die Wahl der Verschlüsselung trägt ihn ein. Leer heißt: Standard.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Die Verschlüsselung der Verbindung zum Mailserver. Sie muss zum Port passen.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Einschalten, wenn der Mailserver eine Anmeldung verlangt. Das ist fast immer der Fall.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Der Benutzername für den Mailserver, meist die vollständige E-Mail-Adresse.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Das Passwort für den Mailserver. Leer lassen, um das gespeicherte zu behalten.';

// Zweite Zeile der Sichtbarkeits-Auswahl (Seitenformulare)
$HINT['VISIBILITY_PUBLIC']                    = 'Für alle sichtbar';
$HINT['VISIBILITY_HIDDEN']                    = 'In allen Menüs ausgeblendet';
$HINT['VISIBILITY_PRIVATE']                   = 'Nur mit Berechtigung sichtbar und zugänglich';
$HINT['VISIBILITY_REGISTERED']                = 'Im Menü für alle sichtbar, Zugriff nur mit Berechtigung';
$HINT['VISIBILITY_NONE']                      = 'Weder sichtbar noch erreichbar';
$HINT['COLOR_MODE_CVD']                       = 'Verwendet Farben, die sich auch bei Rot-Grün-Schwäche unterscheiden';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Die Voreinstellung für alle. Jeder kann unter „Meine Daten“ eigene Symbole und die Farben für Rot-Grün-Schwäche wählen.';

// "Meine Daten" (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Damit melden Sie sich an. Ändern kann ihn nur ein Administrator.';