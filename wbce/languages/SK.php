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
$language_code     = 'SK';
$language_name     = 'Slovak';
$native_name       = 'Slovenčina';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Michal Kurtulik - YONIX.SK';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Prístup';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Rozšírenie';
$MENU['ADMINTOOLS'] = 'Nástroje';
$MENU['BREADCRUMB'] = 'Nachádzate sa tu: ';
$MENU['FORGOT'] = 'Získať zabudnuté prihlasovacie údaje';
$MENU['GROUP'] = 'Skupina';
$MENU['GROUPS'] = 'Skupiny';
$MENU['HELP'] = 'Nápoveda';
$MENU['LANGUAGES'] = 'Jazyky';
$MENU['LOGIN'] = 'Prihlásenie';
$MENU['LOGOUT'] = 'Odhlásiť';
$MENU['MEDIA'] = 'Média';
$MENU['MODULES'] = 'Moduly';
$MENU['PAGES'] = 'Stránky';
$MENU['PREFERENCES'] = 'Možnosti';
$MENU['SETTINGS'] = 'Nastavenia';
$MENU['START'] = 'Úvod';
$MENU['TEMPLATES'] = 'Šablony';
$MENU['USERS'] = 'Užívatelia';
$MENU['VIEW'] = 'Zobraziť';


$TEXT['ACTIONS'] = 'Akcia';
$TEXT['ACTIVE'] = 'Aktívny';
$TEXT['ADD'] = 'Pridať';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Pridať sekciu';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administratíva';
$TEXT['ADMINISTRATION_TOOL'] = 'Administratívne nástroje';
$TEXT['ADMINISTRATORS'] = 'Správcovia';
$TEXT['ADVANCED'] = 'Pokročilý';
$TEXT['ALLOWED_VIEWERS'] = 'Oprávnenie k prezeraniu';
$TEXT['ANCHOR'] = 'Kotva';
$TEXT['APP_NAME'] = 'Názov aplikácie';
$TEXT['ARE_YOU_SURE'] = 'Ste si istí?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Späť';
$TEXT['BACKEND'] = 'Administrácia';
$TEXT['BACKUP'] = 'Zálohovanie';
$TEXT['BASIC'] = 'Základný';
$TEXT['BLOCK'] = 'Blok';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Odosiela sa testovací e-mail…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Skontrolovať nastavenie e-mailu';
$TEXT['CALENDAR'] = 'Kalendár';
$TEXT['CANCEL'] = 'Zrušiť';
$TEXT['CAP_EDIT_CSS'] = 'Uprav CSS';
$TEXT['CHANGE'] = 'Zmeniť';
$TEXT['CHANGES'] = 'Zmeny';
$TEXT['CHANGE_SETTINGS'] = 'Zmeniť nastavenie';
$TEXT['CHARACTERS'] = 'Znaky';
$TEXT['CHARSET'] = 'Kódová stránka';
$TEXT['CLOSE'] = 'Zavrieť';
$TEXT['CODE'] = 'Kód jazyka';
$TEXT['CODE_SNIPPET'] = 'Útržok kódu';
$TEXT['COLLAPSE'] = 'Zbaliť';
$TEXT['COMMENT'] = 'Komentár';
$TEXT['COMMENTS'] = 'Komentáre';
$TEXT['CREATE_FOLDER'] = 'Vytvorit adresár';
$TEXT['CURRENT'] = 'Súčasný';
$TEXT['CURRENT_PAGE'] = 'Stránka';
$TEXT['CURRENT_PASSWORD'] = 'Súčasné heslo';
$TEXT['CUSTOM'] = 'Vlastné nastavenie';
$TEXT['DATABASE'] = 'Databáza';
$TEXT['DATE'] = 'Dátum';
$TEXT['DATE_FORMAT'] = 'Formát dátumu';
$TEXT['DEFAULT'] = 'Východzí';
$TEXT['DEFAULT_CHARSET'] = 'Východzia kódová stránka';
$TEXT['DELETE'] = 'Vymazať';
$TEXT['DELETED'] = 'Vymazané';
$TEXT['DELETE_DATE'] = 'Zmazať dátum';
$TEXT['DESCRIPTION'] = 'Popis';
$TEXT['DESIGNED_FOR'] = 'Vyvinuté pre';
$TEXT['DIRECTORIES'] = 'Adresáre';
$TEXT['DISABLED'] = 'Vypnuté';
$TEXT['DISPLAY_NAME'] = 'Meno';
$TEXT['EMAIL'] = 'E-mail';
$TEXT['ENABLED'] = 'Zapnuté';
$TEXT['END'] = 'Koniec';
$TEXT['ERROR'] = 'Chyba';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Použiť predvolené systému (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Skryť všetky chyby a oznámenia (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Zobraziť všetky chyby a oznámenia (vývoj)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Zobraziť chyby, skryť oznámenia';
$TEXT['EXECUTE'] = 'Spustenie';
$TEXT['EXPAND'] = 'Rozbaliť';
$TEXT['EXTEND_SESSION'] = 'Predĺžiť reláciu';
$TEXT['EXTENSION'] = 'Prípona';
$TEXT['FIELD'] = 'Pole';
$TEXT['FILE'] = 'súbor';
$TEXT['FILENAME'] = 'Názov súboru';
$TEXT['FILES'] = 'súbory';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Práva súborového systému';
$TEXT['FOLDER'] = 'adresár';
$TEXT['FOOTER'] = 'Zápätie';
$TEXT['FORGOTTEN_DETAILS'] = 'Zabudli ste svoje prihlasovanie údaje ?';
$TEXT['FORGOT_DETAILS'] = 'Zabudnuté heslo?';
$TEXT['FROM'] = 'od';
$TEXT['FRONTEND'] = 'Front-end';
$TEXT['FUNCTION'] = 'Funkcia';
$TEXT['GO_TO_NEW_PAGE'] = 'Prejsť na novú stránku';
$TEXT['GROUP'] = 'Skupina';
$TEXT['HEADER'] = 'Záhlavie';
$TEXT['HEADING'] = 'Záhlavie';
$TEXT['HEADING_ADD_USER'] = 'Pridať používateľa';
$TEXT['HEADING_MODIFY_USER'] = 'Upraviť používateľa';
$TEXT['HEADING_CSS_FILE'] = 'Aktuálny súbor modulu: ';
$TEXT['HEIGHT'] = 'Výška';
$TEXT['HIDDEN'] = 'Skrytá';
$TEXT['HIDE'] = 'Skryť';
$TEXT['HIDE_ADVANCED'] = 'Skryť pokročilé voľby';
$TEXT['HOME'] = 'Domov';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Presmerovanie hlavnej stránky';
$TEXT['HOME_FOLDER'] = 'Osobný priečinok';
$TEXT['HOME_FOLDERS'] = 'Osobné priečinky';
$TEXT['HOST'] = 'Hostiteľ';
$TEXT['IMAGE'] = 'Obrázok';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Ak chcete nainštalovať alebo aktualizovať jazyk, skopírujte jazykový súbor (napríklad DE.php) a vlajku SVG (napríklad DE.svg) do priečinka /languages <strong>cez FTP</strong>. Potom kliknite na tlačidlo obnovenia.';
$TEXT['INLINE'] = 'Vložené v riadku';
$TEXT['INSTALL'] = 'Inštalovat';
$TEXT['INSTALLATION'] = 'Inštalácia';
$TEXT['INSTALLATION_URL'] = 'URL inštalácia';
$TEXT['INSTALLED'] = 'Nainštalované';
$TEXT['INTRO'] = 'Úvodná stránka';
$TEXT['INTRO_PAGE'] = 'Úvodná (intro) stránka';
$TEXT['KEYWORDS'] = 'Kľúčové slová';
$TEXT['LANGUAGE'] = 'Jazyk';
$TEXT['LENGTH'] = 'Dĺžka';
$TEXT['LEVEL'] = 'Úroveň';
$TEXT['LICENSE'] = 'Licencia';
$TEXT['LINK'] = 'Odkaz';
$TEXT['LINUX_UNIX_BASED'] = 'Založený na Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Zoznam volieb';
$TEXT['LOGGED_IN'] = 'prihlásenie';
$TEXT['LOGIN'] = 'Prihlásiť';
$TEXT['LONG'] = 'Dlhý popis';
$TEXT['LOOP'] = 'Telo';
$TEXT['MAIN'] = 'Hlavný';
$TEXT['MANAGE'] = 'Spravovať';
$TEXT['MEDIA_DIRECTORY'] = 'Adresár médií';
$TEXT['MENU'] = 'Ponuka';
$TEXT['MENU_TITLE'] = 'Titulok menu';
$TEXT['MESSAGE'] = 'Správa';
$TEXT['MODIFY'] = 'Zmeniť';
$TEXT['MODIFY_CONTENT'] = 'Zmeniť obsah';
$TEXT['MODIFY_SETTINGS'] = 'Zmeniť nastavenie';
$TEXT['MODULE_PERMISSIONS'] = 'Oprávnenie k modulom';
$TEXT['MOVE_DOWN'] = 'Posunúť dole';
$TEXT['MOVE_UP'] = 'Posunúť nahor';
$TEXT['MULTIPLE_MENUS'] = 'Viacnásobné menu';
$TEXT['MULTISELECT'] = 'Viacnásobné výberové pole';
$TEXT['NAME'] = 'Názov';
$TEXT['NEED_CURRENT_PASSWORD'] = 'potvrďte súčasným heslom';
$TEXT['NEED_TO_LOGIN'] = 'Chcete sa prihlásiť?';
$TEXT['NEW_PASSWORD'] = 'Nové heslo';
$TEXT['NEW_WINDOW'] = 'nového okna';
$TEXT['NEXT'] = 'Nasledujúci';
$TEXT['NEXT_PAGE'] = 'Nasledujúca stránka';
$TEXT['NO'] = 'Nie';
$TEXT['NONE'] = 'Nie je';
$TEXT['NONE_FOUND'] = 'Nič sa nenašlo';
$TEXT['NOT_FOUND'] = 'Nenájdene';
$TEXT['NOT_INSTALLED'] = 'Nenainštalované';
$TEXT['NO_RESULTS'] = 'Žiadny výsledok';
$TEXT['OF'] = 'Z';
$TEXT['OLDWBCE'] = '<b style="color:red">K dispozícii je nová verzia WBCE CMS, aktualizujte na </b>';
$TEXT['ON'] = 'Na';
$TEXT['OPEN'] = 'Otvoriť';
$TEXT['OPTION'] = 'Voľby';
$TEXT['OTHERS'] = 'Ostatný';
$TEXT['OUT_OF'] = 'Z';
$TEXT['PAGE'] = 'Stránka';
$TEXT['PAGES_DIRECTORY'] = 'Adresár stránok';
$TEXT['PAGES_PERMISSIONS'] = 'Oprávnenia stránok';
$TEXT['PAGE_EXTENSION'] = 'Prípona stránok';
$TEXT['PAGE_LANGUAGES'] = 'Jazykové verzie stránok';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Limit úrovne stránok';
$TEXT['PAGE_SPACER'] = 'Znak medzery';
$TEXT['PAGE_TITLE'] = 'Titulok stránky';
$TEXT['PAGE_TRASH'] = 'Kôš stránok';
$TEXT['PARENT'] = 'Nadradený';
$TEXT['PASSWORD'] = 'Heslo';
$TEXT['PATH'] = 'Cesta';
$TEXT['PHP_ERROR_LEVEL'] = 'Úroveň hlásenia chýb PHP';
$TEXT['PLEASE_LOGIN'] = 'Prosím prihláste sa';
$TEXT['PLEASE_SELECT'] = 'Vyberte prosím';
$TEXT['POST'] = 'príspevok';
$TEXT['POSTS_PER_PAGE'] = 'Príspevky na stránku';
$TEXT['POST_FOOTER'] = 'Zápätie príspevku';
$TEXT['POST_HEADER'] = 'Záhlavie príspevku';
$TEXT['PREVIOUS'] = 'Predchádzajúci';
$TEXT['PREVIOUS_PAGE'] = 'Predchádzajúca stránka';
$TEXT['PRIVATE'] = 'Súkromná';
$TEXT['PUBLIC'] = 'Verejná';
$TEXT['PUBL_END_DATE'] = 'Konečný dátum';
$TEXT['PUBL_START_DATE'] = 'Počiatočný dátum';
$TEXT['READ'] = 'Čítanie';
$TEXT['READ_MORE'] = 'čítaj viac...';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Pre registrovaných';
$TEXT['RELOAD'] = 'Obnoviť';
$TEXT['RELOAD_PAGE'] = 'Znova načítať stránku';
$TEXT['RENAME'] = 'Premenovať.';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Zakázané typy súborov';
$TEXT['REQUIRED'] = 'Povinný';
$TEXT['REQUIREMENT'] = 'Požiadavka';
$TEXT['RESET'] = 'Vyčistiť';
$TEXT['RESIZE'] = 'Zmena veľkosti';
$TEXT['RESTORE'] = 'Obnova zo zálohy';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Znovu nové heslo';
$TEXT['RETYPE_PASSWORD'] = 'Znovu heslo';
$TEXT['SAME_WINDOW'] = 'pôvodného okna';
$TEXT['SAVE'] = 'Uložiť';
$TEXT['SEARCH'] = 'Vyhľadávanie';
$TEXT['SEARCHING'] = 'Vyhľadávanie';
$TEXT['SECTION'] = 'Sekcia';
$TEXT['SECTION_BLOCKS'] = 'Bloky sekcií';
$TEXT['SEC_ANCHOR'] = 'Text kotvy sekcie';
$TEXT['SEND_DETAILS'] = 'Zaslať prihlasovanie údaje';
$TEXT['SERVER_EMAIL'] = 'Sytémový e-mail';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Operačný systém serveru';
$TEXT['SESSION_IDENTIFIER'] = 'Identifikátor session';
$TEXT['SETTINGS'] = 'Nastavenie';
$TEXT['SHORT'] = 'Krátky popis';
$TEXT['SHOW'] = 'Zobraziť';
$TEXT['SHOW_ADVANCED'] = 'Zobraziť pokročilé voľby';
$TEXT['SIGNUP'] = 'Registrácia';
$TEXT['SIZE'] = 'Veľkosť';
$TEXT['SMART_LOGIN'] = 'Múdre prihlásenie';
$TEXT['START'] = 'Štart';
$TEXT['SUBJECT'] = 'Predmet';
$TEXT['SUBMISSION_ID'] = 'ID formuláre';
$TEXT['SUBMITTED'] = 'Odoslané';
$TEXT['SUCCESS'] = 'Úspešne prevedené';
$TEXT['SYSTEM_DEFAULT'] = 'Implicitné v systéme';
$TEXT['SYSTEM_PERMISSIONS'] = 'Systémové oprávnenie';
$TEXT['TABLE_PREFIX'] = 'Prefix tabuliek';
$TEXT['TARGET'] = 'Smeruje do';
$TEXT['TARGET_FOLDER'] = 'Cieľový adresár';
$TEXT['TEMPLATE'] = 'Šablona';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Práva k šablone';
$TEXT['TEXT'] = 'Text';
$TEXT['TEXTAREA'] = 'Vstupné pole';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Čas';
$TEXT['TIMEZONE'] = 'Časové pásmo';
$TEXT['TIME_FORMAT'] = 'Formát času';
$TEXT['COLOR_MODE_CVD'] = 'Červeno-zelená farbosleposť';
$TEXT['VISIBILITY_ICONS'] = 'Ikony stromu stránok';
$TEXT['TITLE'] = 'Názov';
$TEXT['TO'] = 'na';
$TEXT['TOP_FRAME'] = 'vrchného rámu';
$TEXT['TRASH_EMPTIED'] = 'Kôš vyprázdnený';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Upravte definície CSS v poli nižšie.';
$TEXT['TYPE'] = 'Typ';
$TEXT['UNINSTALL'] = 'Odinštalovat';
$TEXT['UNKNOWN'] = 'Neznámý';
$TEXT['UNLIMITED'] = 'Neobmedzený';
$TEXT['UP'] = 'Nahor';
$TEXT['UPGRADE'] = 'Aktualizácia';
$TEXT['UPLOAD_FILES'] = 'Nahrať súbor(y)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Užívateľ';
$TEXT['USERNAME'] = 'Prihlasovacie meno';
$TEXT['USERS_DELETED'] = 'Používateľ je označený ako zmazaný';
$TEXT['VERIFICATION'] = 'Verifikácia';
$TEXT['VERSION'] = 'Verzia';
$TEXT['VIEW'] = 'Zobraziť';
$TEXT['VIEW_DETAILS'] = 'Zobraziť';
$TEXT['VISIBILITY'] = 'Viditeľnosť';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Prednastavený E-Mail odosielatela';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Prednastavené meno odosielatela';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Please specify a default FROM address and SENDER name below. It is recommended to use a FROM address like: <strong>admin@yourdomain.com</strong>. Some mail provider (e.g. <em>mail.com</em>) may reject mails with a FROM: address like <em>name@mail.com</em> sent via a foreign relay to avoid spam.<br /><br />The default values are only used if no other values are specified by WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Spôsob odoslania e-mailu';
$TEXT['WBMAILER_PHP'] = 'PHP skript';
$TEXT['WBMAILER_SMTP'] = 'SMTP server';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Overenie';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP server';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP heslo';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'Prihlasovacie meno SMTP';
$TEXT['WEBSITE_DESCRIPTION'] = 'Popis webu';
$TEXT['WEBSITE_FOOTER'] = 'Zápätie webu';
$TEXT['WEBSITE_HEADER'] = 'Záhlavie webu';
$TEXT['WEBSITE_KEYWORDS'] = 'Kľúčové slová';
$TEXT['WEBSITE_TITLE'] = 'Názov webu';
$TEXT['WELCOME_BACK'] = 'Vitajte';
$TEXT['WIDTH'] = 'Šírka';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Práva zápisu "pre celý svet"';
$TEXT['WRITE'] = 'Zápis';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG editor';
$TEXT['YES'] = 'Ano';
$TEXT['SELECT_ALL'] = 'vybrať všetko';
$TEXT['DESELECT_ALL'] = 'zrušiť výber';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Nie sú splnené požiadavky pre rozšírenie';
$HEADING['ADD_CHILD_PAGE'] = 'Pridať podstránku';
$HEADING['ADD_GROUP'] = 'Pridať skupinu';
$HEADING['ADD_PAGE'] = 'Pridať stránku';
$HEADING['ADD_USER'] = 'Pridať užívateľov';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administračné nástroje';
$HEADING['CREATE_FOLDER'] = 'Vytvoriť adresár';
$HEADING['DEFAULT_SETTINGS'] = 'Implicitné nastavenie';
$HEADING['GENERAL_SETTINGS'] = 'Obecné nastavenie';
$HEADING['INSTALL_LANGUAGE'] = 'Nainštalovat jazyk';
$HEADING['INSTALL_MODULE'] = 'Nainštalovat modul';
$HEADING['INSTALL_TEMPLATE'] = 'Nainštalovat šablonu';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Spustiť jazykové súbory ručne';
$HEADING['INVOKE_MODULE_FILES'] = 'Spustite  inštaláciu modulu ručne';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Spustiť súbory šablón ručne';
$HEADING['LANGUAGE_DETAILS'] = 'Detaily jazyka';
$HEADING['MANAGE_SECTIONS'] = 'Spravovať sekcie';
$HEADING['MODIFY_GROUP'] = 'Zmeniť skupinu';
$HEADING['MODIFY_INTRO_PAGE'] = 'Zmeniť úvodnú (intro) stránku';
$HEADING['MODIFY_PAGE'] = 'Upraviť stránku';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Zmeniť nastavenie stránky';
$HEADING['MODIFY_USER'] = 'Zmeniť užívatelov';
$HEADING['MODULE_DETAILS'] = 'Detaily modulu';
$HEADING['MY_SETTINGS'] = 'Moje nastavenie';
$HEADING['SEO_SETTINGS'] = 'Nastavenia SEO';
$HEADING['SERVER_SETTINGS'] = 'Nastavenie serveru';
$HEADING['TEMPLATE_DETAILS'] = 'Detaily šablony';
$HEADING['UNINSTALL_LANGUAGE'] = 'Odinštalovat jazyk';
$HEADING['UNINSTALL_MODULE'] = 'Odinštalovat modul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Odištalovat šablonu';
$HEADING['UPLOAD_FILES'] = 'Nahrať súbor(y)';
$HEADING['WBMAILER_SETTINGS'] = 'Nastavenia E-Mailu';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>UPOZORNENIE:</b> nasledujúce nastavenia pošty momentálne prepisujú nastavenia v súbore <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Ak ich chcete používať, musíte v tomto súbore vypnúť pole.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Chyba pri aktualizácii informácií o doplnku.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Jazyky boli znova načítané';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Pri moduloch nahratých cez FTP (neodporúča sa) sa funkcie <code>install</code>, <code>upgrade</code> a <code>uninstall</code> nespustia automaticky. Také moduly nemusia fungovať správne alebo sa neodinštalujú úplne.<br /><br />Nižšie môžete tieto funkcie spustiť ručne.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Upozornenie: existujúce záznamy modulov v databáze sa stratia. Použite len pri problémoch s modulmi nahratými cez FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moduly boli znova načítané';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Prepísať novšie súbory';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Inštalácia doplnku zlyhala. Váš systém nespĺňa jeho požiadavky. Odstráňte problémy zhrnuté nižšie.';
$MESSAGE['ADDON_RELOAD'] = 'Aktualizovať databázu údajmi zo súborov doplnkov (napr. po nahratí cez FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Šablóny boli znova načítané';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Nedostatočné oprávnenie';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Heslo nemôže byť prenastavené viackrát  behom jednej hodiny';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Nejde odoslať  heslo e-mailom, kontaktujte prosím správcu systému';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Zadaná e-mailová adresa alebola nájdená';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Heslo tohto účtu tu nemožno obnoviť. Kontaktujte správcu.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Zadajte svoju e-mailovou adresu:';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Prihlasovacie meno a heslo boli odoslané na váš e-mail';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Žiadny aktívny obsah na zobrazenie';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Nemáte oprávnenie prezerať túto stránku';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Nedá sa zapisovat do cielového adresára';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Nedá sa odinštalovať';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Systémové moduly nemožno odinštalovať!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Nedá sa odinštalovať: súbor je práve používaný';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> nedá sa odinštalovať, pretože sa používa na %d stránke:',
    'other' => '{{type}} <b>{{type_name}}</b> nedá sa odinštalovať, pretože sa používa na %d stránkach:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Nemôžeťe odinštalovať šablónu <b>{{name}}</b>, pretože je nastavená ako predvolená šablóna!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Šablónu <b>{{name}}</b> nemožno odinštalovať, je to predvolená téma administrácie!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Nahrávané súbory musia byť následujúceho formátu:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Nahrávaný soubor musí mať jeden z následujúcích formátov:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Prosím vraťte se späť a vyplňte všetky polia';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modul nie je správne nainštalovaný!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nenainštalované';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Čekejte prosím, operacia môže chvíľu trvať.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Prosím, navštívte nás neskôr...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Narušenie bezpečnosti! Prístup odmietnutý!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Odinštalácia prebehla úspešne';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Stránky sa momentálne pripravujú';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Táto skupina má ešte členov.';
$MESSAGE['GROUPS_ADDED'] = 'Skupina bola úspešne pridaná';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Ste si isti, že chcete zmazať túto skupimu (a všetkých jej uživatelov)?';
$MESSAGE['GROUPS_DELETED'] = 'Skupina bola úspešne zmazaná';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Názov skupiny je prázdny';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Tato skupina už existuje';
$MESSAGE['GROUPS_SAVED'] = 'Skupina bola úspešne uložená';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Nesprávne prihlasovacie meno alebo heslo';
$MESSAGE['LOGIN_BLOCKED'] = 'Pre príliš veľa neúspešných pokusov o prihlásenie ste dočasne zablokovaný. Skúste to neskôr.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Príliš veľa pokusov o prihlásenie';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Zadajte nižšie prihlasovacie meno a heslo';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Zadejte svoje heslo';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Zadajte prihlasovacie meno';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Premenovanie sa nepodarilo';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Súbor bol úspešne zmazaný';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Zadaný priečinok neexistuje alebo nie je povolený.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Adresár z rovnakým názvem už existuje';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Nedá sa vytvoriť adresár';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Súbor z rovnakým názvom už existuje';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Nenájdený žiadný súbor';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Kontrolný kód (známý ako Captcha) nezodpovedá.';
$MESSAGE['PAGES_ADDED'] = 'Stránka bola úspešne pridaná';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Zadajte názov v menu';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Zadajte názov stránky';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Došlo k chybe pri vytváraní prístupového súboru v adresári stránok (nedostatočné oprávnenie)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Došlo k chybe pri mazání prísupového súboru v adresári stránek (nedostatočné oprávnenie)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Došlo k chybe pri zmene poradia stránky';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Ste si istí, že chcete zmazať tuto stránku (a všetky podstránky)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Nemáte oprávnenie k zmene tejto stránky';
$MESSAGE['PAGES_INTRO_LINK'] = 'Zmeniť úvodnú (intro) stránku';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Nedá sa zapisovať do súboru /pages/intro.php (nedostatočné oprávnenia)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Stránka bola úspešne uložená';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Posledná zmena:';
$MESSAGE['PAGES_NOT_FOUND'] = 'Stránka nenájdená';
$MESSAGE['PAGES_NOT_SAVED'] = 'Došlo k chybe pri ukládání stránky';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Stránka z rovnakým alebo podobným názvom už existuje';
$MESSAGE['PAGES_REORDERED'] = 'Stránka bola úspešne presunutá';
$MESSAGE['PAGES_SAVED'] = 'Stránka bola úspešne uložena';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Nastavenie stránky bolo úspešne uložené';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Nastavenia sekcie boli úspešne uložené';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Súčasné heslo nezodpovedá';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Detaily boly úspešne uložené';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'V hesle boli použité neplatné znaky';
$MESSAGE['PREFERENCES_LOCKED'] = 'Údaje tohto účtu môže meniť iba správca.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Heslo bolo úspešne zmenené';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Záznam sa nepodarilo zmeniť.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Záznam bol aktualizovaný.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Nový záznam bol pridaný.';
$MESSAGE['SESSION_EXPIRED'] = 'Vaša relácia vypršala. Znova načítajte stránku a prihláste sa – neuložené zmeny sa stratia.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Vaša relácia vypršala – posledná akcia sa nevykonala a nič sa neuložilo. Znova načítajte stránku a prihláste sa.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Vaša relácia vyprší o %s. Uložte zmeny alebo reláciu predĺžte.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Stránka bola otvorená príliš dlho a jej bezpečnostný kľúč vypršal – posledná akcia sa nevykonala. Znova ju načítajte a skúste to znova.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'zostáva %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = 'o %d viac';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Táto hodnota nie je platná';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Pozn.: stlačením tohto tlačítka dôjde k zahodeniu neuložených zmien';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Toto pole je povinné';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 patrí k STARTTLS, port 465 k SSL/TLS. Zvoľte zodpovedajúce šifrovanie alebo port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Toto je zástupná adresa (example.com, .test, .invalid …): nemožno z nej odoslať ani na ňu prijať e-mail.';
$MESSAGE['SETTINGS_SAVED'] = 'Nastavenie bolo úšspene uložené';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Nejde otvori súbor s konfigurciou';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Nejde zapisovať do súboru s konfiguráciou';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Pozn.: zapnutie tejto voľby sa doporučuje  len v testovacom prostredí';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Vase prihlasovacie udaje...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Musíte zadať e-mailovou adresu';
$MESSAGE['START_CURRENT_USER'] = 'Ste prihlásený ako:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Pozor, stále existuje inštalačný adresár!';
$MESSAGE['START_VAR_EXPOSED'] = 'Priečinok var/ (záznamy, zálohy, cache) je čitateľný cez web.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess existuje, ale webový server ho nepoužíva.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess chýba a nepodarilo sa ho vytvoriť — nahrajte ho alebo povoľte zápis do var/.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Uzavrite var/ v konfigurácii webového servera:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Nemáte prístup ku konfigurácii servera? Pošlite tieto riadky svojmu poskytovateľovi hostingu.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Nahraté súbory SVG, HTML a XML nie sú chránené.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Taký súbor otvorený priamo v prehliadači môže spustiť skript s vašimi právami. Webový server nepoužíva media/.htaccess: hlavičky Content-Security-Policy (sandbox) a X-Content-Type-Options (nosniff) neprichádzajú. Pridajte ich v konfigurácii webového servera:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Kontrola integrity zlyhala, kontaktujte správcu alebo fórum WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Odstráňte koncovú lomku z WB_URL v súbore config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Vitajte v administratívnej časti';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Pozn.: zmena šablony sa provádza v sekcii Nastavenia';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Poštový server prijal testovací e-mail pre <code>%s</code>. Skontrolujte schránku: až doručený e-mail dokazuje, že všetko funguje.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Testovací e-mail pre <code>%s</code> bol odovzdaný funkcii mail servera (PHP mail). Či sa doručí, ukáže iba schránka.';
$MESSAGE['TESTMAIL_REASON'] = 'Dôvod: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Testovací e-mail sa posiela na %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Testovací e-mail sa nepodarilo odoslať na <code>%s</code>.<br />Skontrolujte nastavenia a skúste to znova.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Poštový server neodpovedá. Skontrolujte šifrovanie a port (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Súbory boli nahraté';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Súbor prekračuje hodnotu upload_max_filesize v php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Súbor prekračuje hodnotu MAX_FILE_SIZE uvedenú vo formulári HTML';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Súbor sa nahral len čiastočne';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Nebol nahratý žiadny súbor';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Chýba dočasný priečinok';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Súbor sa nepodarilo zapísať na disk';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Nahrávanie zastavilo rozšírenie';
$MESSAGE['USERS_ADDED'] = 'Užívateľ bol úspešne pridaný';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Pozn.: vyplňte iba hodnoty hore pokiaľ si prajete zmeniť heslo';
$MESSAGE['USERS_DELETED'] = 'Užívateľ bol úspešne zmazaný';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Zadaná e-mailová adresa je už používaná';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Zadaná e-mailová adresa je neplatná';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'alebola vybraná skupina';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Zadané heslá nie sú zhodné';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Zadané heslo je príliš krátké';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Zadané heslo je príliš dlhé (najviac 72 znakov)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Toto zobrazované meno už používa iný účet';
$MESSAGE['USERS_SAVED'] = 'Užívateľ bol úspešne uložený';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Zadané prihlasovacie meno sa už používa';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Zadané prihlasovacie meno je príliš krátke';
$MESSAGE['INVALID_SESSION_NAME'] = 'Zadané ID relácie obsahuje neplatné znaky. Povolené sú len malé písmená, čísla a pomlčka.';


$OVERVIEW['ADMINTOOLS'] = 'Administračné nástroje...';
$OVERVIEW['GROUPS'] = 'Spravovať skupiny uživatelov a ich oprávnení...';
$OVERVIEW['HELP'] = 'Máte otázku? Hľadajte odpoveď...';
$OVERVIEW['LANGUAGES'] = 'Spravovať jazyky...';
$OVERVIEW['MEDIA'] = 'Spravovať súbory v adresári médií...';
$OVERVIEW['MODULES'] = 'Spravovať moduly...';
$OVERVIEW['PAGES'] = 'Spravovať webové stránky...';
$OVERVIEW['PREFERENCES'] = 'Zmena nastavenia e-mailovej adresy, hesla, atd... ';
$OVERVIEW['SETTINGS'] = 'Zmena nastavenia...';
$OVERVIEW['START'] = 'Administratívny prehlad';
$OVERVIEW['TEMPLATES'] = 'Zmeniť vzhľad a chovanie webu pomocou šablon...';
$OVERVIEW['USERS'] = 'Spravovať uživatelov...';
$OVERVIEW['VIEW'] = 'Rýchlo prezrieť stránky v novom okne...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Rozpoznané: %s „%s“.';
$SIGNAL['ADDON_STAGED']          = '%s „%s“: nahraté — pripravené na inštaláciu.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s“: odinštalované a presunuté do čakacej oblasti.';
$SIGNAL['ADDON_DELETED']         = '%s „%s“: natrvalo zmazané.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Nepodarilo sa natrvalo zmazať: %s „%s“ — skontrolujte práva.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s“: aktivované.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s“: deaktivované.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s“: archív rozbalený.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s“: rozbalenie zlyhalo.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Zablokované CodeVet: %s „%s“ obsahuje nepovolený kód a nebolo prijaté.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Upozornenie CodeVet: %s „%s“: označené, ale nezablokované — skontrolujte zdrojový kód.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s“: stiahnuté.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s“: sťahovanie zlyhalo.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s“: požiadavka splnená.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s“: požiadavka nesplnená — inštalácia prerušená.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s“: nainštalované.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s“: aktualizované.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s“: chyba databázy.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s“: skript vykonaný.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s“: skript sa nenašiel (preskočené).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s“: skript ohlásil chybu.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s“: odstránené z disku.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s“: znova načítané z disku.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Nemožno odinštalovať: %s „%s“ — stále sa používa.';
$SIGNAL['ADDON_IS_CORE']         = 'Nemožno odinštalovať: %s „%s“ — systémová súčasť.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Nemožno odinštalovať: %s „%s“ — je nastavené ako predvolené.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Nemožno zapisovať: %s „%s“ — skontrolujte práva priečinka.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s“: už má aktuálnu verziu.';
$SIGNAL['ADDON_TYPE_module']      = 'modul';
$SIGNAL['ADDON_TYPE_template']    = 'šablóna';
$SIGNAL['ADDON_TYPE_language']    = 'jazyk';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s“: je aktuálne.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s“: nenašlo sa.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s“: info.php chýba alebo je neplatný.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Chyba nahrávania „%s“: podrobnosti nižšie.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Chyba nahrávania: „%s“ prekračuje limit servera.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Chyba nahrávania: „%s“ prekračuje limit formulára.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Chyba nahrávania: „%s“ sa nahral len čiastočne.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Chyba nahrávania: nebol vybraný súbor.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Chyba nahrávania: chýba dočasný priečinok servera.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Chyba nahrávania: „%s“ sa nepodarilo zapísať na disk.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Chyba nahrávania: rozšírenie PHP zastavilo nahrávanie „%s“.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Chyba nahrávania: neznáma chyba pri „%s“.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Priečinok `%s` aj s obsahom bol odstránený.';
$SIGNAL['RM_FILE_OK']                = 'Súbor `%s` bol odstránený.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Cesta `%s` neexistuje.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Priečinok `%s` existuje, ale nedá sa čítať.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Nepodarilo sa odstrániť `%s` (práva, zamknutý súbor alebo iná chyba).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Prístup k `%s` bol odmietnutý.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Nepodarilo sa odstrániť priečinok `%s` alebo niektorý súbor v ňom.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Názov webu. Zobrazuje sa na karte prehliadača a vo výsledkoch vyhľadávania, ak stránka nemá vlastný titulok.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Predvolený <meta:description> pre stránky bez vlastného popisu. Vyhľadávače ho často zobrazujú pod výsledkom.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Predvolené kľúčové slová <meta:keywords> oddelené čiarkou. Veľké vyhľadávače ich už takmer nepoužívajú.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Text alebo HTML, ktoré šablóna zobrazí v hlavičke, napr. slogan. Či a kde sa zobrazí, závisí od šablóny.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Text alebo HTML pre pätu šablóny, napr. autorské práva alebo odkaz na právne informácie. Závisí od šablóny.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Ak je zapnuté, zmazané stránky zostávajú označené v strome a možno ich obnoviť. Inak sa stránka zmaže ihneď natrvalo.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Pri otvorení domény najprv zobrazí vstupnú stránku (intro) pred úvodnou. Ak je vypnutá, nedostanú sa na ňu návštevníci ani vyhľadávače.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Každý používateľ dostane v médiách vlastný priečinok a vidí len ten. Správcovia vidia všetko.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Ako hlboko možno stránky vnárať. Pri hodnote 1 sú len stránky najvyššej úrovne.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Ak je zapnuté, každej stránke možno v nastaveniach určiť jazyk.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Stránky možno priradiť do niektorého z menu šablóny, napr. hlavného alebo v päte. Šablóna musí mať viac menu.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Umožňuje pridať na stránku viac sekcií (modulov), odstraňovať ich a meniť poradie. Inak si stránka ponechá svoje sekcie.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sekcie možno priradiť oblasti šablóny, napr. „Obsah“ alebo „Bočný panel“. Šablóna musí mať viac blokov.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Ak je zapnuté, otvorenie domény presmeruje na adresu prvej stránky. Inak sa prvá stránka zobrazí priamo na doméne.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Návštevníci sa môžu na webe prihlásiť, napr. na súkromné stránky alebo stránky len pre registrovaných.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Skupina pre samostatne zaregistrovaných. „Vypnuté“ zruší registráciu. (Skupina správcov sa neponúka.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Prihlasovací formulár webu dostáva pri každom volaní náhodné názvy polí. Sťažuje to automatické pokusy a dopĺňanie. Prihlásenie do administrácie nie je dotknuté.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Ako dlho sa po uložení zobrazí správa pred návratom, v milisekundách. 0 znamená hneď, -1 bez automatického presmerovania (tlačidlo späť).';
$HINT['SETTINGS_SEARCH']                     = 'Kto môže používať vyhľadávanie na webe. Ostatné nastavenia sú v nástroji WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Predvolený jazyk webu a administrácie. Používatelia si môžu v nastaveniach zvoliť vlastný.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Časové pásmo pre dátumy a časy. Používatelia si môžu v nastaveniach zvoliť vlastné.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Ide o pevný posun zo staršej verzie bez letného času. Zvoľte svoje skutočné časové pásmo (napr. Europe/Bratislava).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Formát dátumov, kým si používateľ nezvolí vlastný.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Formát času, kým si používateľ nezvolí vlastný.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Šablóna webu. Jednotlivé stránky môžu v nastaveniach používať inú.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Šablóna administrácie.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Editor textových sekcií. „Žiadny“ zobrazí obyčajné pole pre HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Kódovanie znakov výstupu. UTF-8 pokrýva všetky jazyky; zmena nekonvertuje existujúci obsah.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Ktoré chyby a upozornenia PHP sa zobrazia na stránke. Na verejnom webe by sa mali potlačiť (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Názov cookie relácie. Len malé písmená, číslice, podčiarkovník a pomlčka. Zmena odhlási všetkých používateľov.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Predpona kotiev sekcií, napr. „wbce_“ dá „#wbce_12“. Prázdne znamená žiadne kotvy.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Tento znak nahrádza medzery v adresách nových stránok, napr. „-“: „O nás“ sa zmení na „o-nas“.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Priečinok súborov stránok, napr. „/pages“. Existujúce stránky sa pri zmene nepresunú.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Priečinok nahratých súborov, napr. „/media“. Existujúce súbory sa pri zmene nepresunú.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Prípona súborov stránok, zvyčajne „.php“. Platí len pre nové stránky.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Operačný systém webového servera. Windows nemá unixové práva súborov, preto sú tie polia skryté.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Prípony, ktoré sa nesmú nahrať do médií, oddelené čiarkou. Vzory ako „ph.*?“ pokrývajú viac prípon.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Prístupové práva, ktoré WBCE nastaví novým súborom.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Prístupové práva, ktoré WBCE nastaví novým priečinkom.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Odosielateľ všetkých systémových e-mailov. Najlepšie skutočná schránka na vlastnej doméne, inak končia v spame.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Meno, ktoré príjemca vidí ako odosielateľa.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '„PHP MAIL“ používa funkciu mail servera. „SMTP“ posiela cez vlastný poštový server a zvyčajne doručí spoľahlivejšie.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Adresa poštového servera, napr. „smtp.example.com“.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Port poštového servera, zvyčajne 587 (STARTTLS) alebo 465 (SSL/TLS); voľba šifrovania ho vyplní. Prázdne znamená predvolený.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Šifrovanie spojenia s poštovým serverom. Musí zodpovedať portu.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Zapnite, ak poštový server vyžaduje prihlásenie. Takmer vždy to tak je.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Používateľské meno na poštovom serveri, zvyčajne celá e-mailová adresa.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Heslo k poštovému serveru. Ponechajte prázdne, ak sa má zachovať uložené.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Viditeľná pre všetkých';
$HINT['VISIBILITY_HIDDEN']                    = 'Skrytá vo všetkých menu';
$HINT['VISIBILITY_PRIVATE']                   = 'Viditeľná a prístupná len s oprávnením';
$HINT['VISIBILITY_REGISTERED']                = 'V menu pre všetkých, prístup vyžaduje oprávnenie';
$HINT['VISIBILITY_NONE']                      = 'Ani viditeľná, ani prístupná';
$HINT['COLOR_MODE_CVD']                       = 'Používa farby rozlíšiteľné aj pri červeno-zelenej farbosleposti';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Predvolené pre všetkých. Každý si v časti „Moje údaje“ môže zvoliť vlastné ikony a farby.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Prihlasujete sa ním. Zmeniť ho môže iba správca.';
