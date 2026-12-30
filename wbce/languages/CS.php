<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit http://wbce.org to learn more and to join the community.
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
$language_code     = 'CS';
$language_name     = 'Czech';
$native_name       = 'Čeština';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'WebStep, s.r.o.';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Přístup';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Rozšíření';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Nacházíte se zde: ';
$MENU['FORGOT'] = 'Získat zapomenuté přihlašovací údaje';
$MENU['GROUP'] = 'Skupina';
$MENU['GROUPS'] = 'Skupiny';
$MENU['HELP'] = 'Nápověda';
$MENU['LANGUAGES'] = 'Jazyky';
$MENU['LOGIN'] = 'Přihlášení';
$MENU['LOGOUT'] = 'Odhlásit';
$MENU['MEDIA'] = 'Média';
$MENU['MODULES'] = 'Moduly';
$MENU['PAGES'] = 'Stránky';
$MENU['PREFERENCES'] = 'Možnosti';
$MENU['SETTINGS'] = 'Nastavení';
$MENU['START'] = 'Úvod';
$MENU['TEMPLATES'] = 'Šablony';
$MENU['USERS'] = 'Uživatelé';
$MENU['VIEW'] = 'Zobrazit';


$TEXT['ACTIONS'] = 'Akce';
$TEXT['ACTIVE'] = 'Aktivní';
$TEXT['ADD'] = 'Přidat';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Přidat sekci';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administrace';
$TEXT['ADMINISTRATION_TOOL'] = 'Administrační nástroje';
$TEXT['ADMINISTRATORS'] = 'Správci';
$TEXT['ADVANCED'] = 'Pokročilý';
$TEXT['ALLOWED_VIEWERS'] = 'Oprávnění k prohlížení';
$TEXT['ANCHOR'] = 'Kotva';
$TEXT['APP_NAME'] = 'Název aplikace';
$TEXT['ARE_YOU_SURE'] = 'Jste si jisti?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Zpět';
$TEXT['BACKEND'] = 'Administrace';
$TEXT['BACKUP'] = 'Zálohování';
$TEXT['BASIC'] = 'Základní';
$TEXT['BLOCK'] = 'Blok';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Odesílá se zkušební e-mail…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Zkontrolovat nastavení e-mailu';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Zrušit';
$TEXT['CAP_EDIT_CSS'] = 'Upravit CSS';
$TEXT['CHANGE'] = 'Změnit';
$TEXT['CHANGES'] = 'Změny';
$TEXT['CHANGE_SETTINGS'] = 'Změnit nastavení';
$TEXT['CHARACTERS'] = 'Znaky';
$TEXT['CHARSET'] = 'Kódová stránka';
$TEXT['CLOSE'] = 'Zavřít';
$TEXT['CODE'] = 'Kód jazyka';
$TEXT['CODE_SNIPPET'] = 'Úryvek kódu';
$TEXT['COLLAPSE'] = 'Sbalit';
$TEXT['COMMENT'] = 'Komentář';
$TEXT['COMMENTS'] = 'Komentáře';
$TEXT['CREATE_FOLDER'] = 'Vytvořit adresář';
$TEXT['CURRENT'] = 'Současný';
$TEXT['CURRENT_PAGE'] = 'Stránka';
$TEXT['CURRENT_PASSWORD'] = 'Současné heslo';
$TEXT['CUSTOM'] = 'Vlastní nastavení';
$TEXT['DATABASE'] = 'Databáze';
$TEXT['DATE'] = 'Datum';
$TEXT['DATE_FORMAT'] = 'Formát data';
$TEXT['DEFAULT'] = 'Výchozí';
$TEXT['DEFAULT_CHARSET'] = 'Výchozí kódová stránka';
$TEXT['DELETE'] = 'Smazat';
$TEXT['DELETED'] = 'Smazáno';
$TEXT['DELETE_DATE'] = 'Datum smazání';
$TEXT['DESCRIPTION'] = 'Popis';
$TEXT['DESIGNED_FOR'] = 'Vyvinuto pro';
$TEXT['DIRECTORIES'] = 'Adresáře';
$TEXT['DISABLED'] = 'Vypnuto';
$TEXT['DISPLAY_NAME'] = 'Jméno';
$TEXT['EMAIL'] = 'E-mail';
$TEXT['ENABLED'] = 'Zapnuto';
$TEXT['END'] = 'Konec';
$TEXT['ERROR'] = 'Chyba';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Použít výchozí systému (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Skrýt všechny chyby a oznámení (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Zobrazit všechny chyby a oznámení (vývoj)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Zobrazit chyby, skrýt oznámení';
$TEXT['EXECUTE'] = 'Spuštění';
$TEXT['EXPAND'] = 'Rozbalit';
$TEXT['EXTEND_SESSION'] = 'Prodloužit relaci';
$TEXT['EXTENSION'] = 'Přípona';
$TEXT['FIELD'] = 'Pole';
$TEXT['FILE'] = 'soubor';
$TEXT['FILENAME'] = 'Název souboru';
$TEXT['FILES'] = 'soubory';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Práva souborového systému';
$TEXT['FOLDER'] = 'adresář';
$TEXT['FOOTER'] = 'Zápatí';
$TEXT['FORGOTTEN_DETAILS'] = 'Zapoměli jste svoje přihlašovací údaje?';
$TEXT['FORGOT_DETAILS'] = 'Zapomnenuté heslo?';
$TEXT['FROM'] = 'od';
$TEXT['FRONTEND'] = 'Front-end';
$TEXT['FUNCTION'] = 'Funkce';
$TEXT['GO_TO_NEW_PAGE'] = 'Přejít na novou stránku';
$TEXT['GROUP'] = 'Skup.';
$TEXT['HEADER'] = 'Záhlaví';
$TEXT['HEADING'] = 'Záhlaví';
$TEXT['HEADING_ADD_USER'] = 'Přidat uživatele';
$TEXT['HEADING_MODIFY_USER'] = 'Upravit uživatele';
$TEXT['HEADING_CSS_FILE'] = 'Aktuální soubor modulu: ';
$TEXT['HEIGHT'] = 'Výška';
$TEXT['HIDDEN'] = 'Skrytá';
$TEXT['HIDE'] = 'Skrýt';
$TEXT['HIDE_ADVANCED'] = 'Skrýt pokročilé volby';
$TEXT['HOME'] = 'Domů';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Přesměrování homepage';
$TEXT['HOME_FOLDER'] = 'Osobní složka';
$TEXT['HOME_FOLDERS'] = 'Osobní složky';
$TEXT['HOST'] = 'Hostitel';
$TEXT['IMAGE'] = 'Obrázek';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Chcete-li nainstalovat nebo aktualizovat jazyk, zkopírujte jazykový soubor (například DE.php) a vlajku SVG (například DE.svg) do složky /languages <strong>přes FTP</strong>. Poté klikněte na tlačítko pro opětovné načtení.';
$TEXT['INLINE'] = 'Vložené v řádku';
$TEXT['INSTALL'] = 'Instalovat';
$TEXT['INSTALLATION'] = 'Instalace';
$TEXT['INSTALLATION_URL'] = 'URL instalace';
$TEXT['INSTALLED'] = 'nainstalováno';
$TEXT['INTRO'] = 'Úvodní stránka';
$TEXT['INTRO_PAGE'] = 'Úvodní (intro) stránka';
$TEXT['KEYWORDS'] = 'Klíčová slova';
$TEXT['LANGUAGE'] = 'Jazyk';
$TEXT['LENGTH'] = 'Délka';
$TEXT['LEVEL'] = 'Úroveň';
$TEXT['LICENSE'] = 'Licence';
$TEXT['LINK'] = 'Odkaz';
$TEXT['LINUX_UNIX_BASED'] = 'Založen na Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Seznam voleb';
$TEXT['LOGGED_IN'] = 'přihlášen';
$TEXT['LOGIN'] = 'Přihlásit';
$TEXT['LONG'] = 'Dlouhý popis';
$TEXT['LOOP'] = 'Tělo';
$TEXT['MAIN'] = 'Hlavní';
$TEXT['MANAGE'] = 'Spravovat';
$TEXT['MEDIA_DIRECTORY'] = 'Adresář médií';
$TEXT['MENU'] = 'Nabídka';
$TEXT['MENU_TITLE'] = 'Titulek menu';
$TEXT['MESSAGE'] = 'Zpráva';
$TEXT['MODIFY'] = 'Změnit';
$TEXT['MODIFY_CONTENT'] = 'Změnit obsah';
$TEXT['MODIFY_SETTINGS'] = 'Změnit nastavení';
$TEXT['MODULE_PERMISSIONS'] = 'Oprávnění k modulům';
$TEXT['MOVE_DOWN'] = 'Posunout dolů';
$TEXT['MOVE_UP'] = 'Posunout nahoru';
$TEXT['MULTIPLE_MENUS'] = 'Vícenásobná menu';
$TEXT['MULTISELECT'] = 'Vícenásobné výběrové pole';
$TEXT['NAME'] = 'Název';
$TEXT['NEED_CURRENT_PASSWORD'] = 'potvrďte současným heslem';
$TEXT['NEED_TO_LOGIN'] = 'Chcete se přihlásit?';
$TEXT['NEW_PASSWORD'] = 'Nové heslo';
$TEXT['NEW_WINDOW'] = 'nového okna';
$TEXT['NEXT'] = 'Následující';
$TEXT['NEXT_PAGE'] = 'Následující stránka';
$TEXT['NO'] = 'Ne';
$TEXT['NONE'] = 'Není';
$TEXT['NONE_FOUND'] = 'Nic nenalezeno';
$TEXT['NOT_FOUND'] = 'Nenalezeno';
$TEXT['NOT_INSTALLED'] = 'nenainstalováno';
$TEXT['NO_RESULTS'] = 'Žádný výsledek';
$TEXT['OF'] = 'Z';
$TEXT['OLDWBCE'] = '<b style="color:red">Je k dispozici nová verze WBCE CMS, aktualizujte na </b>';
$TEXT['ON'] = 'Na';
$TEXT['OPEN'] = 'Otevřít';
$TEXT['OPTION'] = 'Volby';
$TEXT['OTHERS'] = 'Ostatní';
$TEXT['OUT_OF'] = 'Z';
$TEXT['PAGE'] = 'Stránka';
$TEXT['PAGES_DIRECTORY'] = 'Adresář stránek';
$TEXT['PAGES_PERMISSIONS'] = 'Seitenerechtigungen';
$TEXT['PAGE_EXTENSION'] = 'Přípona stránek';
$TEXT['PAGE_LANGUAGES'] = 'Jazykové verze stránek';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Limit úrovní stránek';
$TEXT['PAGE_SPACER'] = 'Znak mezery';
$TEXT['PAGE_TITLE'] = 'Titulek stránky';
$TEXT['PAGE_TRASH'] = 'Koš stránek';
$TEXT['PARENT'] = 'Nadřazený';
$TEXT['PASSWORD'] = 'Heslo';
$TEXT['PATH'] = 'Cesta';
$TEXT['PHP_ERROR_LEVEL'] = 'Úroveň hlášení chyb PHP';
$TEXT['PLEASE_LOGIN'] = 'Přihlaste se';
$TEXT['PLEASE_SELECT'] = 'Vyberte prosím';
$TEXT['POST'] = 'příspěvek';
$TEXT['POSTS_PER_PAGE'] = 'Příspěvků na stránku';
$TEXT['POST_FOOTER'] = 'Zápatí příspěvku';
$TEXT['POST_HEADER'] = 'Záhlaví příspěvku';
$TEXT['PREVIOUS'] = 'Předchozí';
$TEXT['PREVIOUS_PAGE'] = 'Předchozí stránka';
$TEXT['PRIVATE'] = 'Soukromá';
$TEXT['PUBLIC'] = 'Veřejná';
$TEXT['PUBL_END_DATE'] = 'Datum konce';
$TEXT['PUBL_START_DATE'] = 'Datum začátku';
$TEXT['READ'] = 'Čtení';
$TEXT['READ_MORE'] = 'více...';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Pro registrované';
$TEXT['RELOAD'] = 'Obnovit';
$TEXT['RELOAD_PAGE'] = 'Znovu načíst stránku';
$TEXT['RENAME'] = 'Přejm.';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Zakázané typy souborů';
$TEXT['REQUIRED'] = 'Povinný';
$TEXT['REQUIREMENT'] = 'Požadavek';
$TEXT['RESET'] = 'Vyčistit';
$TEXT['RESIZE'] = 'Změna velikosti';
$TEXT['RESTORE'] = 'Obnova ze zálohy';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Znovu nové heslo';
$TEXT['RETYPE_PASSWORD'] = 'Znovu heslo';
$TEXT['SAME_WINDOW'] = 'původního okna';
$TEXT['SAVE'] = 'Uložit';
$TEXT['SEARCH'] = 'Vyhledávání';
$TEXT['SEARCHING'] = 'Vyhledávání';
$TEXT['SECTION'] = 'Sekce';
$TEXT['SECTION_BLOCKS'] = 'Bloky sekcí';
$TEXT['SEC_ANCHOR'] = 'Text kotvy sekce';
$TEXT['SEND_DETAILS'] = 'Zaslat přihlašovací údaje';
$TEXT['SERVER_EMAIL'] = 'Sytémový e-mail';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Operační systém serveru';
$TEXT['SESSION_IDENTIFIER'] = 'Identifikátor session';
$TEXT['SETTINGS'] = 'Nastavení';
$TEXT['SHORT'] = 'Krátký popis';
$TEXT['SHOW'] = 'Zobrazit';
$TEXT['SHOW_ADVANCED'] = 'Zobrazit pokročilé volby';
$TEXT['SIGNUP'] = 'Registrace';
$TEXT['SIZE'] = 'Velikost';
$TEXT['SMART_LOGIN'] = 'Chytré přihlášení';
$TEXT['START'] = 'Začátek';
$TEXT['SUBJECT'] = 'Předmět';
$TEXT['SUBMISSION_ID'] = 'ID formuláře';
$TEXT['SUBMITTED'] = 'Odesláno';
$TEXT['SUCCESS'] = 'Úspěšně provedeno';
$TEXT['SYSTEM_DEFAULT'] = 'Implicitní v systému';
$TEXT['SYSTEM_PERMISSIONS'] = 'Systémová oprávnění';
$TEXT['TABLE_PREFIX'] = 'Prefix tabulek';
$TEXT['TARGET'] = 'Směřuje do';
$TEXT['TARGET_FOLDER'] = 'Cílový adresář';
$TEXT['TEMPLATE'] = 'Šablona';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Práva k šabloně';
$TEXT['TEXT'] = 'Text';
$TEXT['TEXTAREA'] = 'Vstupní pole';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Čas';
$TEXT['TIMEZONE'] = 'Časové pásmo';
$TEXT['TIME_FORMAT'] = 'Formát času';
$TEXT['COLOR_MODE_CVD'] = 'Červeno-zelená barvoslepost';
$TEXT['VISIBILITY_ICONS'] = 'Ikony stromu stránek';
$TEXT['TITLE'] = 'Název';
$TEXT['TO'] = 'na';
$TEXT['TOP_FRAME'] = 'svrchního rámu';
$TEXT['TRASH_EMPTIED'] = 'Koš vyprázdněn';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Upravte definice CSS v poli níže.';
$TEXT['TYPE'] = 'Typ';
$TEXT['UNINSTALL'] = 'Odinstalovat';
$TEXT['UNKNOWN'] = 'Neznámý';
$TEXT['UNLIMITED'] = 'Neomezený';
$TEXT['UP'] = 'Nahoru';
$TEXT['UPGRADE'] = 'Aktualizace';
$TEXT['UPLOAD_FILES'] = 'Nahrát soubor(y)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Uživatel';
$TEXT['USERNAME'] = 'Přihlašovací jméno';
$TEXT['USERS_DELETED'] = 'Uživatel je označen jako smazaný';
$TEXT['VERIFICATION'] = 'Verifikace';
$TEXT['VERSION'] = 'Verze';
$TEXT['VIEW'] = 'Zobrazit';
$TEXT['VIEW_DETAILS'] = 'Zobrazit';
$TEXT['VISIBILITY'] = 'Viditelnost';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Výchozí adresa odesílatele';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Výchozí jméno odesílatele';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Zadejte níže výchozí adresu „FROM“ a jméno odesílatele. Doporučuje se adresa jako: <strong>admin@vasedomena.cz</strong>. Někteří poskytovatelé (např. <em>mail.com</em>) mohou kvůli spamu odmítat zprávy s adresou FROM jako <em>name@mail.com</em> odeslané přes cizí server.<br /><br />Výchozí hodnoty se použijí jen tehdy, když WBCE CMS neuvede jiné.';
$TEXT['WBMAILER_FUNCTION'] = 'Způsob odesílání';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'Server SMTP';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'Heslo SMTP';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'Přihlašovací jméno SMTP';
$TEXT['WEBSITE_DESCRIPTION'] = 'Popis webu';
$TEXT['WEBSITE_FOOTER'] = 'Zápatí webu';
$TEXT['WEBSITE_HEADER'] = 'Záhlaví webu';
$TEXT['WEBSITE_KEYWORDS'] = 'Klíčová slova';
$TEXT['WEBSITE_TITLE'] = 'Název webu';
$TEXT['WELCOME_BACK'] = 'Vítejte';
$TEXT['WIDTH'] = 'Šířka';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Práva zápisu "pro celý svět"';
$TEXT['WRITE'] = 'Zápis';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG editor';
$TEXT['YES'] = 'Ano';
$TEXT['SELECT_ALL'] = 'vybrat vše';
$TEXT['DESELECT_ALL'] = 'zrušit výběr';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Požadavky doplňku nejsou splněny';
$HEADING['ADD_CHILD_PAGE'] = 'Přidat podstránku';
$HEADING['ADD_GROUP'] = 'Přidat skupinu';
$HEADING['ADD_PAGE'] = 'Přidat stránku';
$HEADING['ADD_USER'] = 'Přidat uživatele';
$HEADING['ADMINISTRATION_TOOLS'] = 'Nástroje administrace';
$HEADING['CREATE_FOLDER'] = 'Vytvořit adresář';
$HEADING['DEFAULT_SETTINGS'] = 'Implicitní nastavení';
$HEADING['GENERAL_SETTINGS'] = 'Obecná nastavení';
$HEADING['INSTALL_LANGUAGE'] = 'Nainstalovat jazyk';
$HEADING['INSTALL_MODULE'] = 'Nainstalovat modul';
$HEADING['INSTALL_TEMPLATE'] = 'Nainstalovat šablonu';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Spustit jazykové soubory ručně';
$HEADING['INVOKE_MODULE_FILES'] = 'Spustit soubory modulů ručně';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Spustit soubory šablon ručně';
$HEADING['LANGUAGE_DETAILS'] = 'Detaily jazyka';
$HEADING['MANAGE_SECTIONS'] = 'Spravovat sekce';
$HEADING['MODIFY_GROUP'] = 'Změnit skupinu';
$HEADING['MODIFY_INTRO_PAGE'] = 'Změnit úvodní (intro) stránku';
$HEADING['MODIFY_PAGE'] = 'Upravit stránku';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Změnit nastavení stránky';
$HEADING['MODIFY_USER'] = 'Změnit uživatele';
$HEADING['MODULE_DETAILS'] = 'Detaily modulu';
$HEADING['MY_SETTINGS'] = 'Moje nastavení';
$HEADING['SEO_SETTINGS'] = 'Nastavení SEO';
$HEADING['SERVER_SETTINGS'] = 'Nastavení serveru';
$HEADING['TEMPLATE_DETAILS'] = 'Detaily šablony';
$HEADING['UNINSTALL_LANGUAGE'] = 'Odinstalovat jazyk';
$HEADING['UNINSTALL_MODULE'] = 'Odinstalovat modul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Odinstalovat šablonu';
$HEADING['UPLOAD_FILES'] = 'Nahrát soubor(y)';
$HEADING['WBMAILER_SETTINGS'] = 'Nastavení pošty';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>UPOZORNĚNÍ:</b> níže uvedená nastavení pošty nyní přepisují nastavení v souboru <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Chcete-li je používat, musíte v tomto souboru pole vypnout.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Chyba při aktualizaci informací o doplňku.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Jazyky byly znovu načteny';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'U modulů nahraných přes FTP (nedoporučuje se) se funkce <code>install</code>, <code>upgrade</code> a <code>uninstall</code> nespustí automaticky. Takové moduly nemusí fungovat správně nebo se neodinstalují úplně.<br /><br />Níže můžete tyto funkce spustit ručně.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Upozornění: stávající záznamy modulů v databázi budou ztraceny. Použijte jen při potížích s moduly nahranými přes FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moduly byly znovu načteny';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Přepsat novější soubory';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Instalace doplňku selhala. Váš systém nesplňuje jeho požadavky. Odstraňte potíže shrnuté níže.';
$MESSAGE['ADDON_RELOAD'] = 'Aktualizovat databázi údaji ze souborů doplňků (např. po nahrání přes FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Šablony byly znovu načteny';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Nedostatečná oprávnění';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Heslo nemůže být přenastaveno vícekrát během jedné hodiny';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Nelze odeslat heslo e-mailem, kontaktujte prosím správce systému';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Zadaná e-mailová adresa nebyla nalezena';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Heslo tohoto účtu zde nelze obnovit. Obraťte se na správce.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Zadejte svoji e-mailovou adresu:';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Přihlašovací jméno a heslo byly odeslány na váš e-mail';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Žádný aktivní obsah k zobrazení';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Nemáte oprávnění prohlížet tuto stránku';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Nelze zapisovat do cílového adresáře';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Nelze odinstalovat';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Systémové moduly nelze odinstalovat!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Nelze odinstalovat: soubor je právě používán';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> nelze odinstalovat, protože se stále používá na %d stránce:',
    'other' => '{{type}} <b>{{type_name}}</b> nelze odinstalovat, protože se stále používá na %d stránkách:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Šablonu <b>{{name}}</b> nelze odinstalovat, protože je výchozí!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Šablonu <b>{{name}}</b> nelze odinstalovat, protože je výchozím vzhledem administrace!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Nahrávaný soubory musí být následujícího formátu:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Nahrávaný soubor musí mít jeden z následujících formátů:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Prosím vraťte se zpět a vyplňte všechna pole';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modul není správně nainstalován!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nenainstalováno';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Čekejte prosím, operace může chvíli trvat.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Zkuste to příště...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Narušení bezpečnosti! Přístup odepřen!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Odinstalace proběhla úspěšně';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Stránky jsou ve výstavbě';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Tato skupina má ještě členy.';
$MESSAGE['GROUPS_ADDED'] = 'Skupina byla úspěšně přidána';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Jste si jisti, že chcete smazat tuto skupimu (a všechny její uživatele)?';
$MESSAGE['GROUPS_DELETED'] = 'Skupina byla úspěšně smazána';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Název skupiny je prázdný';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Tato skupina již existuje';
$MESSAGE['GROUPS_SAVED'] = 'Skupina byla úspěšně uložena';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Nesprávné přihlašovací jméno nebo heslo';
$MESSAGE['LOGIN_BLOCKED'] = 'Kvůli příliš mnoha neúspěšným pokusům o přihlášení jste dočasně zablokováni. Zkuste to později.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Příliš mnoho pokusů o přihlášení';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Zadejte níže přihlašovací jméno a heslo';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Zadejte své heslo';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Zadejte přihlašovací jméno';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Přejmenování se nezdařilo';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Soubor byl úspěšně smazán';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Zadaná složka neexistuje nebo není povolena.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Adresář se stejným názvem již existuje';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Nelze vytvořit adresář';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Soubor se stejným názvem již existuje';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Nenalezen žádný soubor';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Kontrolní kód (známý jako Captcha) neodpovídá.';
$MESSAGE['PAGES_ADDED'] = 'Stránka byla úspěšně přidána';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Zadejte název v menu';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Zadejte název stránky';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Došlo k chybě při vytváření přísupového souboru v adresáři stránek (nedostatečná oprávnění)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Došlo k chybě při mazání přísupového souboru v adresáři stránek (nedostatečná oprávnění)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Došlo k chybě při změně pořadí stránky';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Jste si jisti, že chcete smazat tuto stránku (a všechny podstránky)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Nemáte oprávnění ke změně této stránky';
$MESSAGE['PAGES_INTRO_LINK'] = 'Změnit úvodní (intro) stránku';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Nelze zapisovat do souboru /pages/intro.php (nedostatečná oprávnění)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Stránka byla úspěšně uložena';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Poslední změna:';
$MESSAGE['PAGES_NOT_FOUND'] = 'Stránka nenalezena';
$MESSAGE['PAGES_NOT_SAVED'] = 'Došlo k chybě při ukládání stránky';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Stránka se stejným nebo podobným názvem již existuje';
$MESSAGE['PAGES_REORDERED'] = 'Stránka byla úspěšně přesunuta';
$MESSAGE['PAGES_SAVED'] = 'Stránka byla úspěšně uložena';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Nastavení stránky bylo úspěšně uloženo';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Nastavení sekce bylo úspěšně uloženo';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Současné heslo neodpovídá';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Detaily byly úspěšně uloženy';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'V hesle byly použity neplatné znaky';
$MESSAGE['PREFERENCES_LOCKED'] = 'Údaje tohoto účtu může měnit pouze správce.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Heslo bylo úspěšně změněno';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Záznam se nepodařilo změnit.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Záznam byl aktualizován.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Nový záznam byl přidán.';
$MESSAGE['SESSION_EXPIRED'] = 'Vaše relace vypršela. Načtěte stránku znovu a přihlaste se – neuložené změny budou ztraceny.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Vaše relace vypršela – poslední akce nebyla provedena a nic se neuložilo. Načtěte stránku znovu a přihlaste se.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Vaše relace vyprší za %s. Uložte změny nebo relaci prodlužte.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Stránka byla otevřena příliš dlouho a její bezpečnostní klíč vypršel – poslední akce nebyla provedena. Načtěte ji znovu a zkuste to znovu.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'zbývá %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = 'o %d více';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Tato hodnota není platná';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Pozn.: stisknutím tohoto tlačítka dojde k zahození neuložených změn';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Toto pole je povinné';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 patří ke STARTTLS, port 465 k SSL/TLS. Zvolte odpovídající šifrování nebo port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Toto je zástupná adresa (example.com, .test, .invalid …): nelze z ní odeslat ani na ni přijmout e-mail.';
$MESSAGE['SETTINGS_SAVED'] = 'Nastavení bylo úspěšně uloženo';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Nelze otevřít soubor s konfigurací';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Nelze zapisovat do souboru s konfigurací';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Pozn.: zapnutí této volby se doporučuje jen v testovacím prostředí';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Hello {LOGIN_DISPLAY_NAME},

This mail was sent because the \'forgot password\' function has been applied to your account.

Your new \'{LOGIN_WEBSITE_TITLE}\' login details are:

Loginname: {LOGIN_NAME}
Password: {LOGIN_PASSWORD}

Your password has been reset to the one above.
This means that your old password will no longer work anymore!
If you\'ve got any questions or problems within the new login-data
you should contact the website-team or the admin of \'{LOGIN_WEBSITE_TITLE}\'.
Please remember to clean you browser-cache before using the new one to avoid unexpected fails.

Regards
------------------------------------
This message was automatic generated&#10;&#10;';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Vaše přihlašovací údaje...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Musíte zadat e-mailovou adresu';
$MESSAGE['START_CURRENT_USER'] = 'Jste přihlášeni jako:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Pozor, stále existuje instalační adresář!';
$MESSAGE['START_VAR_EXPOSED'] = 'Složka var/ (protokoly, zálohy, cache) je čitelná přes web.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess existuje, ale webový server ho nepoužívá.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess chybí a nepodařilo se ho vytvořit — nahrajte ho nebo povolte zápis do var/.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Uzavřete var/ v konfiguraci webového serveru:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Nemáte přístup ke konfiguraci serveru? Pošlete tyto řádky svému poskytovateli hostingu.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Nahrané soubory SVG, HTML a XML nejsou chráněny.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Takový soubor otevřený přímo v prohlížeči může spustit skript s vašimi právy. Webový server nepoužívá media/.htaccess: hlavičky Content-Security-Policy (sandbox) a X-Content-Type-Options (nosniff) nedorazí. Přidejte je v konfiguraci webového serveru:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Kontrola integrity selhala, obraťte se na správce nebo na fórum WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Odstraňte koncové lomítko z WB_URL v souboru config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Vítejte v Administrační části';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Pozn.: změna šablony se provádí v sekci Nastavení';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Poštovní server přijal zkušební e-mail pro <code>%s</code>. Zkontrolujte schránku: teprve doručený e-mail dokazuje, že vše funguje.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Zkušební e-mail pro <code>%s</code> byl předán funkci mail serveru (PHP mail). Zda bude doručen, ukáže jen schránka.';
$MESSAGE['TESTMAIL_REASON'] = 'Důvod: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Zkušební e-mail se posílá na %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Zkušební e-mail se nepodařilo odeslat na <code>%s</code>.<br />Zkontrolujte nastavení a zkuste to znovu.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Poštovní server neodpovídá. Zkontrolujte šifrování a port (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Soubory byly nahrány';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Soubor překračuje hodnotu upload_max_filesize v php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Soubor překračuje hodnotu MAX_FILE_SIZE uvedenou ve formuláři HTML';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Soubor byl nahrán jen částečně';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Nebyl nahrán žádný soubor';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Chybí dočasná složka';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Soubor se nepodařilo zapsat na disk';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Nahrávání zastavilo rozšíření';
$MESSAGE['USERS_ADDED'] = 'Uživatel byl úspěšně přidán';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Pozn.: vyplňte pouze hodnoty výše pokud si přejete změnit heslo';
$MESSAGE['USERS_DELETED'] = 'Uživatel byl úspěšně smazán';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Zadaná e-mailová adresa je již používána';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Zadaná e-mailová adresa je neplatná';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Nebyla vybrána skupina';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Zadaná hesla nejsou shodná';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Zadané heslo je příliš krátké';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Zadané heslo je příliš dlouhé (nejvýše 72 znaků)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Toto zobrazované jméno už používá jiný účet';
$MESSAGE['USERS_SAVED'] = 'Uživatel byl úspěšně uložen';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Zadané přihlašovací jméno se už používá';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Zadané přihlašovací jméno je příliš krátké';
$MESSAGE['INVALID_SESSION_NAME'] = 'Zadané ID relace obsahuje neplatné znaky. Povolena jsou jen malá písmena, číslice a pomlčka.';


$OVERVIEW['ADMINTOOLS'] = 'Přístup k administračním nástrojům WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Spravovat skupiny uživatelů a jejich oprávnění...';
$OVERVIEW['HELP'] = 'Máte otázku? Hledejte odpověď...';
$OVERVIEW['LANGUAGES'] = 'Spravovat jazyky WBCE CMS...';
$OVERVIEW['MEDIA'] = 'Spravovat soubory v adresáři médií...';
$OVERVIEW['MODULES'] = 'Spravovat moduly WBCE CMS...';
$OVERVIEW['PAGES'] = 'Spravovat webové stránky...';
$OVERVIEW['PREFERENCES'] = 'Změna nastavení e-mailové adresy, hesla, atd... ';
$OVERVIEW['SETTINGS'] = 'Změna nastavení WBCE CMS...';
$OVERVIEW['START'] = 'Administrační přehled';
$OVERVIEW['TEMPLATES'] = 'Změnit vzhled a chování webu pomocí šablon...';
$OVERVIEW['USERS'] = 'Spravovat uživate WBCE CMS...';
$OVERVIEW['VIEW'] = 'Rychle prohlédhout stránky v novém okně...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Rozpoznáno: %s „%s“.';
$SIGNAL['ADDON_STAGED']          = '%s „%s“: nahráno — připraveno k instalaci.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s“: odinstalováno a přesunuto do čekací oblasti.';
$SIGNAL['ADDON_DELETED']         = '%s „%s“: trvale smazáno.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Nepodařilo se trvale smazat: %s „%s“ — zkontrolujte práva.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s“: aktivováno.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s“: deaktivováno.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s“: archiv rozbalen.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s“: rozbalení selhalo.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Zablokováno CodeVet: %s „%s“ obsahuje nepovolený kód a nebylo přijato.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Upozornění CodeVet: %s „%s“: označeno, ale nezablokováno — zkontrolujte zdrojový kód.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s“: staženo.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s“: stahování selhalo.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s“: požadavek splněn.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s“: požadavek nesplněn — instalace přerušena.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s“: nainstalováno.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s“: aktualizováno.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s“: chyba databáze.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s“: skript proveden.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s“: skript nenalezen (přeskočeno).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s“: skript ohlásil chybu.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s“: odstraněno z disku.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s“: znovu načteno z disku.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Nelze odinstalovat: %s „%s“ — stále se používá.';
$SIGNAL['ADDON_IS_CORE']         = 'Nelze odinstalovat: %s „%s“ — systémová součást.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Nelze odinstalovat: %s „%s“ — je nastaveno jako výchozí.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Nelze zapisovat: %s „%s“ — zkontrolujte práva složky.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s“: už má aktuální verzi.';
$SIGNAL['ADDON_TYPE_module']      = 'modul';
$SIGNAL['ADDON_TYPE_template']    = 'šablona';
$SIGNAL['ADDON_TYPE_language']    = 'jazyk';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s“: je aktuální.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s“: nenalezeno.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s“: info.php chybí nebo je neplatný.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Chyba nahrávání „%s“: podrobnosti níže.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Chyba nahrávání: „%s“ překračuje limit serveru.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Chyba nahrávání: „%s“ překračuje limit formuláře.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Chyba nahrávání: „%s“ byl nahrán jen částečně.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Chyba nahrávání: nebyl vybrán soubor.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Chyba nahrávání: chybí dočasná složka serveru.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Chyba nahrávání: „%s“ se nepodařilo zapsat na disk.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Chyba nahrávání: rozšíření PHP zastavilo nahrávání „%s“.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Chyba nahrávání: neznámá chyba u „%s“.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Složka `%s` i s obsahem byla odstraněna.';
$SIGNAL['RM_FILE_OK']                = 'Soubor `%s` byl odstraněn.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Cesta `%s` neexistuje.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Složka `%s` existuje, ale nelze ji číst.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Nepodařilo se odstranit `%s` (práva, zamčený soubor nebo jiná chyba).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Přístup k `%s` byl odepřen.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Nepodařilo se odstranit složku `%s` nebo některý soubor v ní.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Název webu. Zobrazuje se na kartě prohlížeče a ve výsledcích vyhledávání, pokud stránka nemá vlastní titulek.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Výchozí <meta:description> pro stránky bez vlastního popisu. Vyhledávače ho často zobrazují pod výsledkem.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Výchozí klíčová slova <meta:keywords> oddělená čárkou. Velké vyhledávače je už téměř nepoužívají.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Text nebo HTML, které šablona zobrazí v záhlaví, např. slogan. Zda a kde se zobrazí, záleží na šabloně.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Text nebo HTML pro zápatí šablony, např. autorská práva nebo odkaz na právní informace. Záleží na šabloně.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Je-li zapnuto, smazané stránky zůstávají označené ve stromu a lze je obnovit. Jinak se stránka smaže ihned natrvalo.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Při otevření domény nejprve zobrazí vstupní stránku (intro) před úvodní. Je-li vypnuta, nedostanou se na ni návštěvníci ani vyhledávače.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Každý uživatel dostane v médiích vlastní složku a vidí jen ji. Správci vidí vše.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Jak hluboko lze stránky vnořovat. Při hodnotě 1 existují jen stránky nejvyšší úrovně.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Je-li zapnuto, každé stránce lze v nastavení určit jazyk.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Stránky lze přiřadit do některé z nabídek šablony, např. hlavní nebo v zápatí. Šablona musí mít více nabídek.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Umožňuje přidat na stránku více sekcí (modulů), odebírat je a měnit pořadí. Jinak si stránka ponechá své sekce.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sekce lze přiřadit oblasti šablony, např. „Obsah“ nebo „Postranní panel“. Šablona musí mít více bloků.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Je-li zapnuto, otevření domény přesměruje na adresu první stránky. Jinak se první stránka zobrazí přímo na doméně.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Návštěvníci se mohou na webu přihlásit, např. na soukromé stránky nebo stránky jen pro registrované.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Skupina pro samostatně zaregistrované. „Vypnuto“ zruší registraci. (Skupina správců se nenabízí.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Přihlašovací formulář webu dostává při každém volání náhodné názvy polí. Ztěžuje to automatické pokusy a vyplňování. Přihlášení do administrace se to netýká.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Jak dlouho se po uložení zobrazí zpráva před návratem, v milisekundách. 0 znamená ihned, -1 bez automatického přesměrování (tlačítko zpět).';
$HINT['SETTINGS_SEARCH']                     = 'Kdo smí používat vyhledávání na webu. Ostatní nastavení jsou v nástroji WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Výchozí jazyk webu a administrace. Uživatelé si mohou v nastavení zvolit vlastní.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Časové pásmo pro data a časy. Uživatelé si mohou v nastavení zvolit vlastní.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Jde o pevný posun ze starší verze bez letního času. Zvolte své skutečné časové pásmo (např. Europe/Prague).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Formát dat, dokud si uživatel nezvolí vlastní.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Formát času, dokud si uživatel nezvolí vlastní.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Šablona webu. Jednotlivé stránky mohou v nastavení používat jinou.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Šablona administrace.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Editor textových sekcí. „Žádný“ zobrazí prosté pole pro HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Kódování znaků výstupu. UTF-8 pokrývá všechny jazyky; změna nepřevede existující obsah.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Které chyby a varování PHP se zobrazí na stránce. Na veřejném webu by měly být potlačeny (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Název cookie relace. Jen malá písmena, číslice, podtržítko a pomlčka. Změna odhlásí všechny uživatele.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Předpona kotev sekcí, např. „wbce_“ dá „#wbce_12“. Prázdné znamená žádné kotvy.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Tento znak nahrazuje mezery v adresách nových stránek, např. „-“: „O nás“ se změní na „o-nas“.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Složka souborů stránek, např. „/pages“. Existující stránky se při změně nepřesunou.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Složka nahraných souborů, např. „/media“. Existující soubory se při změně nepřesunou.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Přípona souborů stránek, obvykle „.php“. Platí jen pro nové stránky.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Operační systém webového serveru. Windows nemá unixová práva souborů, proto jsou ta pole skryta.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Přípony, které nelze nahrát do médií, oddělené čárkou. Vzory jako „ph.*?“ pokrývají více přípon.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Přístupová práva, která WBCE nastaví novým souborům.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Přístupová práva, která WBCE nastaví novým složkám.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Odesílatel všech systémových e-mailů. Nejlépe skutečná schránka na vlastní doméně, jinak končí ve spamu.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Jméno, které příjemce vidí jako odesílatele.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '„PHP MAIL“ používá funkci mail serveru. „SMTP“ posílá přes vlastní poštovní server a obvykle doručí spolehlivěji.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Adresa poštovního serveru, např. „smtp.example.com“.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Port poštovního serveru, obvykle 587 (STARTTLS) nebo 465 (SSL/TLS); volba šifrování ho vyplní. Prázdné znamená výchozí.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Šifrování spojení s poštovním serverem. Musí odpovídat portu.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Zapněte, pokud poštovní server vyžaduje přihlášení. Téměř vždy to tak je.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Uživatelské jméno na poštovním serveru, obvykle celá e-mailová adresa.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Heslo k poštovnímu serveru. Ponechte prázdné, má-li zůstat uložené.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Viditelná pro všechny';
$HINT['VISIBILITY_HIDDEN']                    = 'Skrytá ve všech nabídkách';
$HINT['VISIBILITY_PRIVATE']                   = 'Viditelná a přístupná jen s oprávněním';
$HINT['VISIBILITY_REGISTERED']                = 'V nabídkách pro všechny, přístup vyžaduje oprávnění';
$HINT['VISIBILITY_NONE']                      = 'Ani viditelná, ani přístupná';
$HINT['COLOR_MODE_CVD']                       = 'Používá barvy rozlišitelné i při červeno-zelené barvosleposti';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Výchozí pro všechny. Každý si v části „Moje údaje“ může zvolit vlastní ikony a barvy.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Přihlašujete se jím. Změnit ho může pouze správce.';
