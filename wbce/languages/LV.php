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
$language_code     = 'LV';
$language_name     = 'Latvian';
$native_name       = 'Latviešu';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Krišjanis Rijnieks';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Piekluve';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Papildinajumi';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Jūs esat šeit: ';
$MENU['FORGOT'] = 'Informacija par kontu';
$MENU['GROUP'] = 'Grupa';
$MENU['GROUPS'] = 'Grupas';
$MENU['HELP'] = 'Palidziba';
$MENU['LANGUAGES'] = 'Valodas';
$MENU['LOGIN'] = 'Ielogoties';
$MENU['LOGOUT'] = 'Izlogoties';
$MENU['MEDIA'] = 'Mediji';
$MENU['MODULES'] = 'Moduli';
$MENU['PAGES'] = 'Lapas';
$MENU['PREFERENCES'] = 'Iestatījumi';
$MENU['SETTINGS'] = 'Iestatijumi';
$MENU['START'] = 'Sakums';
$MENU['TEMPLATES'] = 'šabloni';
$MENU['USERS'] = 'Lietotaji';
$MENU['VIEW'] = 'Apskatit';


$TEXT['ACTIONS'] = 'Darbibas';
$TEXT['ACTIVE'] = 'Aktivs';
$TEXT['ADD'] = 'Pievienot';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Pievienot sadalu';
$TEXT['ADMIN'] = 'Admins';
$TEXT['ADMINISTRATION'] = 'Administracija';
$TEXT['ADMINISTRATION_TOOL'] = 'Administracijas riks';
$TEXT['ADMINISTRATORS'] = 'Administratori';
$TEXT['ADVANCED'] = 'Paplašinats';
$TEXT['ALLOWED_VIEWERS'] = 'Atlauti lukotaji';
$TEXT['ANCHOR'] = 'Enkurs';
$TEXT['APP_NAME'] = 'Programmas nosaukums';
$TEXT['ARE_YOU_SURE'] = 'Esi parliecinats?';
$TEXT['AUTHOR'] = 'Autors';
$TEXT['BACK'] = 'Atpakal';
$TEXT['BACKEND'] = 'Administrēšana';
$TEXT['BACKUP'] = 'Dublešana';
$TEXT['BASIC'] = 'Pamata';
$TEXT['BLOCK'] = 'Bloks';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Sūta testa e-pastu…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Pārbaudīt e-pasta iestatījumus';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Atcelt';
$TEXT['CAP_EDIT_CSS'] = 'Rediģēt CSS';
$TEXT['CHANGE'] = 'Mainit';
$TEXT['CHANGES'] = 'Izmainas';
$TEXT['CHANGE_SETTINGS'] = 'Mainit iestatijumus';
$TEXT['CHARACTERS'] = 'Rakstzīmes';
$TEXT['CHARSET'] = 'Simbolu kopa';
$TEXT['CLOSE'] = 'Aizvert';
$TEXT['CODE'] = 'Kods';
$TEXT['CODE_SNIPPET'] = 'Koda fragments';
$TEXT['COLLAPSE'] = 'Aizvert';
$TEXT['COMMENT'] = 'Komentars';
$TEXT['COMMENTS'] = 'Komentari';
$TEXT['CREATE_FOLDER'] = 'Izveidot mapi';
$TEXT['CURRENT'] = 'Esošais';
$TEXT['CURRENT_PAGE'] = 'Pašreizeja lapa';
$TEXT['CURRENT_PASSWORD'] = 'Esoša parole';
$TEXT['CUSTOM'] = 'Savs';
$TEXT['DATABASE'] = 'Datu baze';
$TEXT['DATE'] = 'Datums';
$TEXT['DATE_FORMAT'] = 'Datuma formats';
$TEXT['DEFAULT'] = 'Noklusetais';
$TEXT['DEFAULT_CHARSET'] = 'Nokluseta simbolu kopa';
$TEXT['DELETE'] = 'Dzest';
$TEXT['DELETED'] = 'Dzests';
$TEXT['DELETE_DATE'] = 'Dzēšanas datums';
$TEXT['DESCRIPTION'] = 'Apraksts';
$TEXT['DESIGNED_FOR'] = 'Dizainets priekš';
$TEXT['DIRECTORIES'] = 'Mapes';
$TEXT['DISABLED'] = 'Izslegts';
$TEXT['DISPLAY_NAME'] = 'Vards';
$TEXT['EMAIL'] = 'E-pasta adrese';
$TEXT['ENABLED'] = 'Ieslegts';
$TEXT['END'] = 'Beigas';
$TEXT['ERROR'] = 'Keza';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Lietot sistēmas noklusējumu (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Slēpt visas kļūdas un paziņojumus (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Rādīt visas kļūdas un paziņojumus (izstrāde)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Rādīt kļūdas, slēpt paziņojumus';
$TEXT['EXECUTE'] = 'Izpildit';
$TEXT['EXPAND'] = 'Atvert';
$TEXT['EXTEND_SESSION'] = 'Pagarināt sesiju';
$TEXT['EXTENSION'] = 'Paplašinājums';
$TEXT['FIELD'] = 'Lauks';
$TEXT['FILE'] = 'Datne';
$TEXT['FILENAME'] = 'Faila nosaukums';
$TEXT['FILES'] = 'Datnes';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Datnu sistemas atlaujas';
$TEXT['FOLDER'] = 'Mape';
$TEXT['FOOTER'] = 'Kajene';
$TEXT['FORGOTTEN_DETAILS'] = 'Kaut ko nevari atcereties?';
$TEXT['FORGOT_DETAILS'] = 'Aizmirsi detalas?';
$TEXT['FROM'] = 'No';
$TEXT['FRONTEND'] = 'Front-end';
$TEXT['FUNCTION'] = 'Funkcija';
$TEXT['GO_TO_NEW_PAGE'] = 'Doties uz jauno lapu';
$TEXT['GROUP'] = 'Grupa';
$TEXT['HEADER'] = 'Galvene';
$TEXT['HEADING'] = 'Virsraksts';
$TEXT['HEADING_ADD_USER'] = 'Pievienot lietotāju';
$TEXT['HEADING_MODIFY_USER'] = 'Mainīt lietotāju';
$TEXT['HEADING_CSS_FILE'] = 'Pašreizējais moduļa fails: ';
$TEXT['HEIGHT'] = 'Augstums';
$TEXT['HIDDEN'] = 'Slepts';
$TEXT['HIDE'] = 'Slept';
$TEXT['HIDE_ADVANCED'] = 'Slept paplašinatas opcijas';
$TEXT['HOME'] = 'Galvena lapa';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Redirekcija';
$TEXT['HOME_FOLDER'] = 'Personīgā mape';
$TEXT['HOME_FOLDERS'] = 'Personīgās mapes';
$TEXT['HOST'] = 'Hosts';
$TEXT['IMAGE'] = 'Attels';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Lai instalētu vai atjauninātu valodu, nokopējiet valodas failu (piemēram, DE.php) un karoga SVG (piemēram, DE.svg) mapē /languages <strong>ar FTP</strong>. Pēc tam noklikšķiniet uz pārlādēšanas pogas.';
$TEXT['INLINE'] = 'Ieslegts';
$TEXT['INSTALL'] = 'Instalet';
$TEXT['INSTALLATION'] = 'Instalacija';
$TEXT['INSTALLATION_URL'] = 'Instalacijas URL';
$TEXT['INSTALLED'] = 'instalēts';
$TEXT['INTRO'] = 'Ievads';
$TEXT['INTRO_PAGE'] = 'Ievada lapa';
$TEXT['KEYWORDS'] = 'Atslegvardi';
$TEXT['LANGUAGE'] = 'Valoda';
$TEXT['LENGTH'] = 'Garums';
$TEXT['LEVEL'] = 'Limenis';
$TEXT['LICENSE'] = 'Licence';
$TEXT['LINK'] = 'Links';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Listes opcijas';
$TEXT['LOGGED_IN'] = 'Ielogojies';
$TEXT['LOGIN'] = 'Ielogošanas';
$TEXT['LONG'] = 'Garšs';
$TEXT['LOOP'] = 'Cikls';
$TEXT['MAIN'] = 'Galvenais';
$TEXT['MANAGE'] = 'Menedžet';
$TEXT['MEDIA_DIRECTORY'] = 'Mediju mape';
$TEXT['MENU'] = 'Izvelne';
$TEXT['MENU_TITLE'] = 'Izvelnes nosaukums';
$TEXT['MESSAGE'] = 'Zina';
$TEXT['MODIFY'] = 'Mainit';
$TEXT['MODIFY_CONTENT'] = 'Mainit saturu';
$TEXT['MODIFY_SETTINGS'] = 'Mainir iestatijumus';
$TEXT['MODULE_PERMISSIONS'] = 'Atlaujas attieciba uz moduliem';
$TEXT['MOVE_DOWN'] = 'Bidit lejup';
$TEXT['MOVE_UP'] = 'Bidit augšup';
$TEXT['MULTIPLE_MENUS'] = 'Vairakas izvelnes';
$TEXT['MULTISELECT'] = 'Multiiezimešana';
$TEXT['NAME'] = 'Nosaukums';
$TEXT['NEED_CURRENT_PASSWORD'] = 'apstipriniet ar pašreizējo paroli';
$TEXT['NEED_TO_LOGIN'] = 'Gribi ielogoties?';
$TEXT['NEW_PASSWORD'] = 'Jauna parole';
$TEXT['NEW_WINDOW'] = 'Jauns logs';
$TEXT['NEXT'] = 'Nakamais';
$TEXT['NEXT_PAGE'] = 'Nakama lapa';
$TEXT['NO'] = 'Ne';
$TEXT['NONE'] = 'Tukšs';
$TEXT['NONE_FOUND'] = 'Nekas netika atrasts';
$TEXT['NOT_FOUND'] = 'Netika atrasts';
$TEXT['NOT_INSTALLED'] = 'nav instalēts';
$TEXT['NO_RESULTS'] = 'Rezultatu nav';
$TEXT['OF'] = 'No';
$TEXT['OLDWBCE'] = '<b style="color:red">Pieejama jauna WBCE CMS versija, atjauniniet uz </b>';
$TEXT['ON'] = 'ieslegts';
$TEXT['OPEN'] = 'Atvērt';
$TEXT['OPTION'] = 'Opcija';
$TEXT['OTHERS'] = 'Citi';
$TEXT['OUT_OF'] = 'Ara no';
$TEXT['PAGE'] = 'Lapa';
$TEXT['PAGES_DIRECTORY'] = 'Lapu mape';
$TEXT['PAGES_PERMISSIONS'] = 'Lapu atļaujas';
$TEXT['PAGE_EXTENSION'] = 'Lapas paplašinajums';
$TEXT['PAGE_LANGUAGES'] = 'Lapas valodas';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Lapu apakšlimenu limits';
$TEXT['PAGE_SPACER'] = 'Lapas starplika';
$TEXT['PAGE_TITLE'] = 'Lapas nosaukums';
$TEXT['PAGE_TRASH'] = 'Atkritumu tvertne lapam';
$TEXT['PARENT'] = 'Vecaks';
$TEXT['PASSWORD'] = 'Parole';
$TEXT['PATH'] = 'Celš';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP Kludu zinošanas limenis';
$TEXT['PLEASE_LOGIN'] = 'Lūdzu, piesakieties';
$TEXT['PLEASE_SELECT'] = 'Izvelies, ludzu';
$TEXT['POST'] = 'Pievienot';
$TEXT['POSTS_PER_PAGE'] = 'Puksti lapa';
$TEXT['POST_FOOTER'] = 'Puksta kajene';
$TEXT['POST_HEADER'] = 'Puksta galvene';
$TEXT['PREVIOUS'] = 'Iepriekšejais';
$TEXT['PREVIOUS_PAGE'] = 'Iepriekšeja lapa';
$TEXT['PRIVATE'] = 'Privats';
$TEXT['PUBLIC'] = 'Publisks';
$TEXT['PUBL_END_DATE'] = 'Beigu datums';
$TEXT['PUBL_START_DATE'] = 'Sākuma datums';
$TEXT['READ'] = 'Lasit';
$TEXT['READ_MORE'] = 'Lasit vel';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Registrets';
$TEXT['RELOAD'] = 'Parladet';
$TEXT['RELOAD_PAGE'] = 'Pārlādēt lapu';
$TEXT['RENAME'] = 'Parsaukt';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Aizliegtie failu tipi';
$TEXT['REQUIRED'] = 'Obligats';
$TEXT['REQUIREMENT'] = 'Prasība';
$TEXT['RESET'] = 'Parladet';
$TEXT['RESIZE'] = 'Mainit izmeru';
$TEXT['RESTORE'] = 'Atjaunot';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Parole velreiz';
$TEXT['RETYPE_PASSWORD'] = 'Parole velreiz';
$TEXT['SAME_WINDOW'] = 'Tas pats logs';
$TEXT['SAVE'] = 'Saglabat';
$TEXT['SEARCH'] = 'Meklet';
$TEXT['SEARCHING'] = 'Tiek meklets';
$TEXT['SECTION'] = 'Sadala';
$TEXT['SECTION_BLOCKS'] = 'Sadalu bloki';
$TEXT['SEC_ANCHOR'] = 'Sadaļas enkura teksts';
$TEXT['SEND_DETAILS'] = 'Sutit konta datus';
$TEXT['SERVER_EMAIL'] = 'Servera e-pasta adrese';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Servera Operetajsistema';
$TEXT['SESSION_IDENTIFIER'] = 'Sesijas identifikators';
$TEXT['SETTINGS'] = 'Iestatijumi';
$TEXT['SHORT'] = 'Iss';
$TEXT['SHOW'] = 'Radit';
$TEXT['SHOW_ADVANCED'] = 'Radit paplašinatas opcijas';
$TEXT['SIGNUP'] = 'Registracija';
$TEXT['SIZE'] = 'Izmers';
$TEXT['SMART_LOGIN'] = 'Atjautiga ielogošanas';
$TEXT['START'] = 'Sakums';
$TEXT['SUBJECT'] = 'Nosaukums';
$TEXT['SUBMISSION_ID'] = 'Pieteikuma ID';
$TEXT['SUBMITTED'] = 'Pieteikts';
$TEXT['SUCCESS'] = 'Kartibnieks';
$TEXT['SYSTEM_DEFAULT'] = 'Sistemas noklusetais';
$TEXT['SYSTEM_PERMISSIONS'] = 'Atlaujas attieciba uz sistemu';
$TEXT['TABLE_PREFIX'] = 'Tabulas prefikss';
$TEXT['TARGET'] = 'Merkis';
$TEXT['TARGET_FOLDER'] = 'Merkmape';
$TEXT['TEMPLATE'] = 'šablons';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Atlaujas attieciba uz šabloniem';
$TEXT['TEXT'] = 'Teksts';
$TEXT['TEXTAREA'] = 'Teksta lauks (Textarea)';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Laiks';
$TEXT['TIMEZONE'] = 'Laika zona';
$TEXT['TIME_FORMAT'] = 'Laika formats';
$TEXT['COLOR_MODE_CVD'] = 'Sarkanzaļais daltonisms';
$TEXT['VISIBILITY_ICONS'] = 'Lapu koka ikonas';
$TEXT['TITLE'] = 'Nosaukums';
$TEXT['TO'] = 'Uz';
$TEXT['TOP_FRAME'] = 'Freims vienu limeni augstak';
$TEXT['TRASH_EMPTIED'] = 'Miskaste tira';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Rediģējiet CSS definīcijas zemāk esošajā laukā.';
$TEXT['TYPE'] = 'Tips';
$TEXT['UNINSTALL'] = 'Atinstalet';
$TEXT['UNKNOWN'] = 'Nezinams';
$TEXT['UNLIMITED'] = 'Neierobežots';
$TEXT['UP'] = 'Uz augšu';
$TEXT['UPGRADE'] = 'Jaunināšana';
$TEXT['UPLOAD_FILES'] = 'Augšupieladet failus';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Lietotajs';
$TEXT['USERNAME'] = 'Lietotājvārds';
$TEXT['USERS_DELETED'] = 'Lietotājs atzīmēts kā dzēsts';
$TEXT['VERIFICATION'] = 'Parbaude';
$TEXT['VERSION'] = 'Versija';
$TEXT['VIEW'] = 'Radit';
$TEXT['VIEW_DETAILS'] = 'Radit detalas';
$TEXT['VISIBILITY'] = 'Redzamiba';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Noklusējuma sūtītāja adrese';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Noklusējuma sūtītāja vārds';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Zemāk norādiet noklusējuma „FROM“ adresi un sūtītāja vārdu. Ieteicama adrese kā <strong>admin@jusudomens.lv</strong>. Daži pakalpojumu sniedzēji (piem., <em>mail.com</em>) surogātpasta dēļ var noraidīt vēstules, kuru FROM adrese, piem., <em>name@mail.com</em>, sūtīta caur svešu serveri.<br /><br />Noklusējuma vērtības lieto tikai tad, ja WBCE CMS nenorāda citas.';
$TEXT['WBMAILER_FUNCTION'] = 'Sūtīšanas veids';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP serveris';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP parole';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP lietotājvārds';
$TEXT['WEBSITE_DESCRIPTION'] = 'Tikla vietnes apraksts';
$TEXT['WEBSITE_FOOTER'] = 'Tikla vietnes kajene';
$TEXT['WEBSITE_HEADER'] = 'Tikla vietnes galvene';
$TEXT['WEBSITE_KEYWORDS'] = 'Tikla vietnes atslegvardi';
$TEXT['WEBSITE_TITLE'] = 'Tikla vietnes nosaukums';
$TEXT['WELCOME_BACK'] = 'Ar atgriešanos';
$TEXT['WIDTH'] = 'Platums';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Datnu permicijas iespejams mainit visiem, kam tas ienak prata';
$TEXT['WRITE'] = 'Rakstit';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG redaktors';
$TEXT['YES'] = 'Ja';
$TEXT['SELECT_ALL'] = 'atlasīt visu';
$TEXT['DESELECT_ALL'] = 'atcelt atlasi';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Papildinājuma prasības nav izpildītas';
$HEADING['ADD_CHILD_PAGE'] = 'Pievienot apakšlapu';
$HEADING['ADD_GROUP'] = 'Pievienot grupu';
$HEADING['ADD_PAGE'] = 'Pievienot lapu';
$HEADING['ADD_USER'] = 'Pievienot lietotaju';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administrešanas riki';
$HEADING['CREATE_FOLDER'] = 'Izveidot mapi';
$HEADING['DEFAULT_SETTINGS'] = 'Noklusetie iestatijumi';
$HEADING['GENERAL_SETTINGS'] = 'Visparigie iestatijumi';
$HEADING['INSTALL_LANGUAGE'] = 'Instalet valodu';
$HEADING['INSTALL_MODULE'] = 'Instalet moduli';
$HEADING['INSTALL_TEMPLATE'] = 'Instalet šablonu';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Palaist valodu failus manuāli';
$HEADING['INVOKE_MODULE_FILES'] = 'Palaist moduļu failus manuāli';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Palaist veidņu failus manuāli';
$HEADING['LANGUAGE_DETAILS'] = 'Informacija par valodu';
$HEADING['MANAGE_SECTIONS'] = 'Menedžet sadalas';
$HEADING['MODIFY_GROUP'] = 'Mainit grupu';
$HEADING['MODIFY_INTRO_PAGE'] = 'Mainit pirmo lapu';
$HEADING['MODIFY_PAGE'] = 'Mainit lapu';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Mainit lapas iestatijumus';
$HEADING['MODIFY_USER'] = 'Mainit lietotaju';
$HEADING['MODULE_DETAILS'] = 'Informacija par moduli';
$HEADING['MY_SETTINGS'] = 'Mani iestatijumi';
$HEADING['SEO_SETTINGS'] = 'SEO iestatījumi';
$HEADING['SERVER_SETTINGS'] = 'Servera iestatijumi';
$HEADING['TEMPLATE_DETAILS'] = 'Informacija par šablonu';
$HEADING['UNINSTALL_LANGUAGE'] = 'Atinstalet valodu';
$HEADING['UNINSTALL_MODULE'] = 'Atinstalet moduli';
$HEADING['UNINSTALL_TEMPLATE'] = 'Atinstalet šablonu';
$HEADING['UPLOAD_FILES'] = 'Augšupieladet datni(-es)';
$HEADING['WBMAILER_SETTINGS'] = 'Pasta iestatījumi';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>UZMANĪBU:</b> zemāk esošos pasta iestatījumus pašlaik aizstāj iestatījumi failā <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Lai lietotu zemāk esošos iestatījumus, šajā failā jāizslēdz masīvs.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Kļūda, atjauninot papildinājuma informāciju.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Valodas pārlādētas';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Ar FTP augšupielādētiem moduļiem (nav ieteicams) funkcijas <code>install</code>, <code>upgrade</code> un <code>uninstall</code> netiek izpildītas automātiski. Šādi moduļi var nedarboties vai neatinstalēties pareizi.<br /><br />Zemāk tās var palaist manuāli.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Brīdinājums: esošie moduļu ieraksti datubāzē zudīs. Lietojiet tikai, ja ir problēmas ar FTP augšupielādētiem moduļiem.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moduļi pārlādēti';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Pārrakstīt jaunākus failus';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Papildinājuma instalēšana neizdevās. Jūsu sistēma neatbilst tā prasībām. Novērsiet zemāk minētās problēmas.';
$MESSAGE['ADDON_RELOAD'] = 'Atjaunināt datubāzi ar informāciju no papildinājumu failiem (piem., pēc FTP augšupielādes).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Veidnes pārlādētas';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Nepietiekams atlauju limenis';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Paroli nav iespejams atkalatjaunot biežak ka reizi stunda';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Lietotajvardu un paroli pa e-pastu nebija iespejams nosutit, ludzu sakontakte sistemas administratoru';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Ievadito e-pasta adresi nebija iespejams atrast datu baze';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Šī konta paroli šeit nevar atiestatīt. Sazinieties ar administratoru.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Ludzu ievadi savu e-pasta adresi zemak redzamaja lauka';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Lietotājvārds un parole nosūtīti uz jūsu e-pastu';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Nav aktīva satura, ko parādīt';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Piedod, bet Tev nav tiesibu aplukot šo lapu';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Nav iespejams ierakstit noraditaja mape';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Nav iespejams atinstalet';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Sistēmas moduļus nevar atinstalēt!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Nav iespejams atinstalet: iezimetais fails tiek lietots';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> nevar atinstalēt, jo tas vēl tiek izmantots %d lapā:',
    'other' => '{{type}} <b>{{type_name}}</b> nevar atinstalēt, jo tas vēl tiek izmantots %d lapās:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Veidni <b>{{name}}</b> nevar atinstalēt, jo tā ir noklusējuma veidne!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Veidni <b>{{name}}</b> nevar atinstalēt, jo tā ir administrācijas noklusējuma tēma!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Ludzu iegaume, ka datnei, ko gribi augšupieladet jabut šaja formata:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Ludzu iegaume, ka failam, ko gribi augšupieladet jabu viena no šiem formatiem:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Ludzu atgriezies un aizpildi visus laukus';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modulis nav pareizi instalēts!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nav instalets';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Esi paceitigs, tas var kadu bridi ievilkties.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Nac driz atkal!';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Drošības pārkāpums! Piekļuve liegta!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Atinstalets veiksmigi';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Lapa tiek veidota';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Šajā grupā vēl ir dalībnieki.';
$MESSAGE['GROUPS_ADDED'] = 'Grupa veiksmigi pievienota';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Vai patiešam gribi izdzest iezimeto grupu (un visus lietotajus taja)?';
$MESSAGE['GROUPS_DELETED'] = 'Grupa veiksmigi izdzesta';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Grupas nosaukums ir tukšs';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'šads grupas nosaukums jau ir';
$MESSAGE['GROUPS_SAVED'] = 'Grupa veiksmigi saglabata';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Nepareizs lietotājvārds vai parole';
$MESSAGE['LOGIN_BLOCKED'] = 'Jūs esat īslaicīgi bloķēts pārāk daudzu neveiksmīgu pieteikšanās mēģinājumu dēļ. Mēģiniet vēlāk.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Pārāk daudz pieteikšanās mēģinājumu';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Zemāk ievadiet lietotājvārdu un paroli';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Ludzu ievadi paroli';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Ievadiet lietotājvārdu';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Parsaukšana neveiksmiga';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Datne veiksmigi izdzesta';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Norādītā mape neeksistē vai nav atļauta.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Mape ar šadu naosaukumu jau eksiste';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Nav iespejams izveidot mapi';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Datne ar šadu nosaukumu jau eksiste';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Mape netika atrasts neviena mediju datne';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Ievaditais parbaudes numurs ir nepareizs.';
$MESSAGE['PAGES_ADDED'] = 'Lapa veiksmigi pievienota';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Ludzu ievadiet izvelnes nosaukumu';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Ludzu ievadiet lapas nosaukumu';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Keza radot piekluves datni /pages mape (nepietiekamas privilegijas)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Keza dzešot piekluves datni /pages mape';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Keza parkartojot lapu';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Vai esi parliecinats, ka velies izdzest iezimeto lapu (un visas tas apakšlapas)?';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Tev nav atlaujas šo lapu mainit';
$MESSAGE['PAGES_INTRO_LINK'] = 'Klikškini šeit, lai veiktu izmainas ievada lapa';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Nav iespejams ierakstit datne /pages/intro.php (nepietiekamas privilegijas)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Ievada lapa saglabata veiksmigi';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Pedejas izmainas veicis';
$MESSAGE['PAGES_NOT_FOUND'] = 'Lapa netika atrasta';
$MESSAGE['PAGES_NOT_SAVED'] = 'Keza saglabajot lapue';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Lapa ar tadu pašu vai lidzigu virsrakstu jau eksiste';
$MESSAGE['PAGES_REORDERED'] = 'Lapa veiksmigi parkartota';
$MESSAGE['PAGES_SAVED'] = 'Lapa saglabata veiksmigi';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Lapas iestatijumi saglabati veiksmigi';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Sadalas parametri veiksmigi saglabati';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Ievadita (esoša) parole nav pareiza';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Detalas tika veiksmigi noglabatas';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Parolē izmantotas nederīgas rakstzīmes';
$MESSAGE['PREFERENCES_LOCKED'] = 'Šī konta datus var mainīt tikai administrators.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Parole veiksmigi nomainita';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Ierakstu neizdevās mainīt.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Ieraksts atjaunināts.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Jaunais ieraksts pievienots.';
$MESSAGE['SESSION_EXPIRED'] = 'Jūsu sesija ir beigusies. Pārlādējiet lapu un piesakieties – nesaglabātās izmaiņas zudīs.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Jūsu sesija ir beigusies – pēdējā darbība netika izpildīta un nekas netika saglabāts. Pārlādējiet lapu un piesakieties.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Jūsu sesija beigsies pēc %s. Saglabājiet izmaiņas vai pagariniet sesiju.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Lapa bija atvērta pārāk ilgi un tās drošības atslēga ir beigusies – pēdējā darbība netika izpildīta. Pārlādējiet un mēģiniet vēlreiz.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'atlikušas %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = 'par %d vairāk';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Šī vērtība nav derīga';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Ludzu iegaume: spiežot šo pogu, visas nesaglabatas izmainas tiks neatgriezeniski dzestas';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Šis lauks ir obligāts';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Ports 587 pieder STARTTLS, ports 465 – SSL/TLS. Izvēlieties atbilstošu šifrēšanu vai portu.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Šī ir viettura adrese (example.com, .test, .invalid …): no tās nevar nosūtīt un tajā nevar saņemt e-pastu.';
$MESSAGE['SETTINGS_SAVED'] = 'Iestatijumi tika veiksmigi noglabati';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Nebija iespejams atvert konfiguracijas datni';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Nebija iespejams ierakstit konfiguracijas datne';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Ludzu iegaume: šis te ir ieteicams vienigi testešanas režima';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Jūsu pieteikšanās dati...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Jaievada e-pasta adrese';
$MESSAGE['START_CURRENT_USER'] = 'Tu šobrid esi ielogojies ka:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Bridinajums, instalacijas mape vel arvien eksiste!';
$MESSAGE['START_VAR_EXPOSED'] = 'Mape var/ (žurnāli, rezerves kopijas, kešatmiņa) ir lasāma caur tīmekli.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess pastāv, bet tīmekļa serveris to nepiemēro.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess trūkst un to neizdevās izveidot — augšupielādējiet to vai padariet var/ rakstāmu.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Aizveriet var/ tīmekļa servera konfigurācijā:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Nav piekļuves servera konfigurācijai? Nosūtiet šīs rindas savam mitināšanas pakalpojumu sniedzējam.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Augšupielādētie SVG, HTML un XML faili nav aizsargāti.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Tieši pārlūkā atvērts šāds fails var izpildīt skriptu ar jūsu tiesībām. Tīmekļa serveris nepiemēro media/.htaccess: galvenes Content-Security-Policy (sandbox) un X-Content-Type-Options (nosniff) nepienāk. Pievienojiet tās servera konfigurācijā:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Integritātes pārbaude neizdevās, sazinieties ar administratoru vai WBCE forumu';
$MESSAGE['START_WB_URL_SLASH'] = 'Noņemiet beigu slīpsvītru no WB_URL failā config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Esi sveicinats WBCE CMS administracija';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Ludzu iegaume: lai mainitu šablonu, jadotas uz iestatijumu sadalu';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Pasta serveris pieņēma testa e-pastu uz <code>%s</code>. Pārbaudiet pastkasti: tikai tur saņemta vēstule pierāda, ka viss darbojas.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Testa e-pasts uz <code>%s</code> nodots servera mail funkcijai (PHP mail). Vai tas tiks piegādāts, parāda tikai pastkaste.';
$MESSAGE['TESTMAIL_REASON'] = 'Iemesls: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Testa e-pasts tiek sūtīts uz %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Testa e-pastu neizdevās nosūtīt uz <code>%s</code>.<br />Pārbaudiet iestatījumus un mēģiniet vēlreiz.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Pasta serveris neatbild. Pārbaudiet šifrēšanu un portu (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Faili augšupielādēti';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Fails pārsniedz php.ini vērtību upload_max_filesize';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Fails pārsniedz HTML formā norādīto vērtību MAX_FILE_SIZE';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Fails augšupielādēts tikai daļēji';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Neviens fails netika augšupielādēts';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Trūkst pagaidu mapes';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Failu neizdevās ierakstīt diskā';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Augšupielādi apturēja paplašinājums';
$MESSAGE['USERS_ADDED'] = 'Lietotajs veiksmigi pievienots';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Ludzu iegaume: Vertibas jaievada augstak redzamajos laukos, ja gribas nomainit ši lietotaja paroli';
$MESSAGE['USERS_DELETED'] = 'Lietotajs veiksmigi izdzests';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'ievadita e-pasta adrese jau tiek šeit lietota';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Ievadita e-pasta adrese nav pareiza';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Netika iezimeta neviena grupa';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Ievaditas paroles nesakrit';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Ievadita parole bija par isu';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Ievadītā parole ir pārāk gara (ne vairāk par 72 rakstzīmēm)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Šo parādāmo vārdu jau izmanto cits konts';
$MESSAGE['USERS_SAVED'] = 'Lietotajs veiksmigi saglabats';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Ievadītais lietotājvārds jau ir aizņemts';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Ievadītais lietotājvārds ir pārāk īss';
$MESSAGE['INVALID_SESSION_NAME'] = 'Ievadītais sesijas ID satur nederīgas rakstzīmes. Atļauti tikai mazie burti, cipari un defise.';


$OVERVIEW['ADMINTOOLS'] = 'Piekļūstiet WBCE CMS administrēšanas rīkiem...';
$OVERVIEW['GROUPS'] = 'Menedžet lietotaju grupas un noteikt to atlaujas...';
$OVERVIEW['HELP'] = 'Jautajumi? Atrodi atbildi...';
$OVERVIEW['LANGUAGES'] = 'Menedžet WBCE CMS valodas...';
$OVERVIEW['MEDIA'] = 'Menedžet failus iekš media mapes...';
$OVERVIEW['MODULES'] = 'Menedžet WBCE CMS modulus...';
$OVERVIEW['PAGES'] = 'Menedžet lapas...';
$OVERVIEW['PREFERENCES'] = 'Mainit preferences - e-pasta adresi, paroli, utt...';
$OVERVIEW['SETTINGS'] = 'Mainit WBCE CMS iestatijumus...';
$OVERVIEW['START'] = 'Administracijas parskats';
$OVERVIEW['TEMPLATES'] = 'Menedžet šablonus...';
$OVERVIEW['USERS'] = 'Menedžet lietotajus, kas var ielogties WBCE CMS sistema...';
$OVERVIEW['VIEW'] = 'Apskatit majas lapu jauna loga...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Atpazīts: %s „%s“.';
$SIGNAL['ADDON_STAGED']          = '%s „%s“: augšupielādēts — gatavs instalēšanai.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s“: atinstalēts un pārvietots uz gaidīšanas zonu.';
$SIGNAL['ADDON_DELETED']         = '%s „%s“: neatgriezeniski izdzēsts.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Neizdevās neatgriezeniski izdzēst: %s „%s“ — pārbaudiet tiesības.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s“: aktivizēts.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s“: deaktivizēts.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s“: arhīvs atpakots.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s“: atpakošana neizdevās.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'CodeVet bloķēja: %s „%s“ satur neatļautu kodu un netika pieņemts.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet piezīme par %s „%s“: atzīmēts, bet nav bloķēts — pārbaudiet pirmkodu.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s“: lejupielādēts.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s“: lejupielāde neizdevās.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s“: prasība izpildīta.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s“: prasība nav izpildīta — instalēšana pārtraukta.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s“: instalēts.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s“: atjaunināts.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s“: datubāzes kļūda.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s“: skripts izpildīts.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s“: skripts nav atrasts (izlaists).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s“: skripts ziņoja par kļūdu.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s“: noņemts no diska.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s“: pārlādēts no diska.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Nevar atinstalēt: %s „%s“ — vēl tiek izmantots.';
$SIGNAL['ADDON_IS_CORE']         = 'Nevar atinstalēt: %s „%s“ — sistēmas sastāvdaļa.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Nevar atinstalēt: %s „%s“ — iestatīts kā noklusējums.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Nevar rakstīt: %s „%s“ — pārbaudiet mapes tiesības.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s“: jau ir pašreizējā versija.';
$SIGNAL['ADDON_TYPE_module']      = 'modulis';
$SIGNAL['ADDON_TYPE_template']    = 'veidne';
$SIGNAL['ADDON_TYPE_language']    = 'valoda';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s“: ir aktuāls.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s“: nav atrasts.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s“: trūkst info.php vai tas nav derīgs.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Augšupielādes kļūda „%s“: skatiet informāciju zemāk.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Augšupielādes kļūda: „%s“ pārsniedz servera ierobežojumu.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Augšupielādes kļūda: „%s“ pārsniedz formas ierobežojumu.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Augšupielādes kļūda: „%s“ augšupielādēts tikai daļēji.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Augšupielādes kļūda: fails netika izvēlēts.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Augšupielādes kļūda: trūkst servera pagaidu mapes.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Augšupielādes kļūda: „%s“ neizdevās ierakstīt diskā.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Augšupielādes kļūda: PHP paplašinājums apturēja „%s“ augšupielādi.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Augšupielādes kļūda: nezināma kļūda failā „%s“.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Mape `%s` ar visu saturu ir noņemta.';
$SIGNAL['RM_FILE_OK']                = 'Fails `%s` ir noņemts.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Ceļš `%s` neeksistē.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Mape `%s` pastāv, bet to nevar nolasīt.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` neizdevās noņemt (tiesības, bloķēts fails vai cita kļūda).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Piekļuve `%s` liegta.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Mapi `%s` vai kādu tās failu neizdevās noņemt.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Vietnes nosaukums. Redzams pārlūka cilnē un meklēšanas rezultātos, ja lapai nav sava virsraksta.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Noklusējuma <meta:description> lapām bez sava apraksta. Meklētāji to bieži rāda zem rezultāta.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Noklusējuma atslēgvārdi <meta:keywords>, atdalīti ar komatiem. Lielie meklētāji tos gandrīz neizmanto.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Teksts vai HTML, ko veidne rāda galvenē, piem., sauklis. Vai un kur tas parādās, atkarīgs no veidnes.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Teksts vai HTML veidnes kājenei, piem., autortiesības vai saite uz juridisko informāciju. Atkarīgs no veidnes.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Ja ieslēgts, dzēstās lapas paliek kokā ar atzīmi un tās var atjaunot. Citādi dzēšana ir tūlītēja un neatgriezeniska.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Atverot domēnu, vispirms rāda atsevišķu ieejas lapu (intro) pirms sākumlapas. Ja izslēgta, tai nevar piekļūt apmeklētāji un meklētāji.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Katram lietotājam mediju krātuvē ir sava mape un viņš redz tikai to. Administratori redz visu.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Cik dziļi lapas var ligzdot. Ar 1 ir tikai augšējā līmeņa lapas.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Ja ieslēgts, katrai lapai tās iestatījumos var piešķirt valodu.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Lapas var piešķirt kādai veidnes izvēlnei, piem., galvenajai vai kājenes. Veidnei jābūt vairāk nekā vienai izvēlnei.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Ļauj lapai pievienot vairākas sadaļas (moduļus), tās noņemt un pārkārtot. Citādi lapa saglabā savas sadaļas.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sadaļas var piešķirt veidnes apgabalam, piem., „Saturs“ vai „Sānjosla“. Veidnei jābūt vairāk nekā vienam blokam.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Ja ieslēgts, domēna atvēršana pāradresē uz pirmās lapas adresi. Citādi pirmā lapa redzama tieši domēnā.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Apmeklētāji var pieteikties vietnē, piem., privātām lapām vai tikai reģistrētiem.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Grupa pašiem reģistrētajiem. „Atspējots“ izslēdz reģistrāciju. (Administratoru grupa netiek piedāvāta.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Vietnes pieteikšanās forma katrā izsaukumā saņem nejaušus lauku nosaukumus. Tas apgrūtina automātiskus mēģinājumus un aizpildīšanu. Administrācijas pieteikšanos tas neskar.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Cik ilgi pēc saglabāšanas rāda ziņu pirms atgriešanās, milisekundēs. 0 – uzreiz, -1 – bez automātiskas pāradresācijas (atpakaļ poga).';
$HINT['SETTINGS_SEARCH']                     = 'Kas drīkst lietot vietnes meklēšanu. Pārējie iestatījumi ir rīkā WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Vietnes un administrācijas noklusējuma valoda. Lietotāji savos iestatījumos var izvēlēties savu.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Datumu un laika joslas iestatījums. Lietotāji savos iestatījumos var izvēlēties savu.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Šī ir fiksēta nobīde no vecākas versijas bez vasaras laika. Izvēlieties savu īsto laika joslu (piem., Europe/Riga).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Kā rāda datumus, kamēr lietotājs nav izvēlējies savu formātu.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Kā rāda laiku, kamēr lietotājs nav izvēlējies savu formātu.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Vietnes veidne. Atsevišķas lapas var izmantot citu.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Administrācijas veidne.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Teksta sadaļu redaktors. „Nav“ rāda vienkāršu HTML lauku.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Izvades rakstzīmju kodējums. UTF-8 aptver visas valodas; maiņa nepārveido esošo saturu.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Kuras PHP kļūdas un brīdinājumus rāda lapā. Publiskā vietnē tos vajadzētu slēpt (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Sesijas sīkfaila nosaukums. Tikai mazie burti, cipari, pasvītra un defise. Maiņa atsaka visus lietotājus.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Sadaļu enkuru prefikss, piem., „wbce_“ dod „#wbce_12“. Tukšs: bez enkuriem.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Šī rakstzīme aizstāj atstarpes jaunu lapu adresēs, piem., „-“: „Par mums“ kļūst „par-mums“.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Lapu failu mape, piem., „/pages“. Esošās lapas netiek pārvietotas.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Augšupielādēto failu mape, piem., „/media“. Esošie faili netiek pārvietoti.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Lapu failu paplašinājums, parasti „.php“. Attiecas tikai uz jaunām lapām.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Tīmekļa servera operētājsistēma. Windows nav Unix tiesību, tāpēc šie lauki ir paslēpti.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Paplašinājumi, ko nedrīkst augšupielādēt medijos, atdalīti ar komatiem. Paraugi kā „ph.*?“ aptver vairākus.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Tiesības, ko WBCE piešķir jauniem failiem.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Tiesības, ko WBCE piešķir jaunām mapēm.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Visu sistēmas e-pastu sūtītājs. Vislabāk īsta pastkaste savā domēnā, citādi vēstules viegli nonāk mēstulēs.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Vārds, ko saņēmējs redz kā sūtītāju.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '„PHP MAIL“ izmanto servera mail funkciju. „SMTP“ sūta caur savu pasta serveri un parasti pienāk drošāk.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Pasta servera adrese, piem., „smtp.example.com“.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Pasta servera ports, parasti 587 (STARTTLS) vai 465 (SSL/TLS); šifrēšanas izvēle to aizpilda. Tukšs: noklusējums.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Savienojuma ar pasta serveri šifrēšana. Jāatbilst portam.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Ieslēdziet, ja pasta serveris prasa pieteikšanos. Gandrīz vienmēr tā ir.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Pasta servera lietotājvārds, parasti pilna e-pasta adrese.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Pasta servera parole. Atstājiet tukšu, lai saglabātu esošo.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Redzama visiem';
$HINT['VISIBILITY_HIDDEN']                    = 'Paslēpta visās izvēlnēs';
$HINT['VISIBILITY_PRIVATE']                   = 'Redzama un pieejama tikai ar atļauju';
$HINT['VISIBILITY_REGISTERED']                = 'Izvēlnēs redzama visiem, piekļuvei vajadzīga atļauja';
$HINT['VISIBILITY_NONE']                      = 'Ne redzama, ne pieejama';
$HINT['COLOR_MODE_CVD']                       = 'Lieto krāsas, kas atšķiramas arī ar sarkanzaļo daltonismu';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Noklusējums visiem. Katrs sadaļā „Mani dati“ var izvēlēties savas ikonas un krāsas.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Ar to piesakāties. Mainīt to var tikai administrators.';
