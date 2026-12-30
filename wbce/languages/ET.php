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
$language_code     = 'ET';
$language_name     = 'Estonian';
$native_name       = 'Eesti';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Heiko Häng';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Ligipääs';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Lisad';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Olete siin: ';
$MENU['FORGOT'] = 'Taasta sisselogimisandmed';
$MENU['GROUP'] = 'Rühm';
$MENU['GROUPS'] = 'Grupid';
$MENU['HELP'] = 'Abi';
$MENU['LANGUAGES'] = 'Keeled';
$MENU['LOGIN'] = 'Logi Sisse';
$MENU['LOGOUT'] = 'Logi Välja';
$MENU['MEDIA'] = 'Meedia';
$MENU['MODULES'] = 'Moodulid';
$MENU['PAGES'] = 'Lehed';
$MENU['PREFERENCES'] = 'Valikud';
$MENU['SETTINGS'] = 'Seaded';
$MENU['START'] = 'Algus';
$MENU['TEMPLATES'] = 'Kujundused';
$MENU['USERS'] = 'Kasutajad';
$MENU['VIEW'] = 'Vaata';


$TEXT['ACTIONS'] = 'Toimingud';
$TEXT['ACTIVE'] = 'Aktiivne';
$TEXT['ADD'] = 'Lisa';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Lisa Sektsioon';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administratsioon';
$TEXT['ADMINISTRATION_TOOL'] = 'Haldustööriist';
$TEXT['ADMINISTRATORS'] = 'Administraatorid';
$TEXT['ADVANCED'] = 'Arenenud';
$TEXT['ALLOWED_VIEWERS'] = 'Lubatud vaatajad';
$TEXT['ANCHOR'] = 'Ankur';
$TEXT['APP_NAME'] = 'Rakenduse nimi';
$TEXT['ARE_YOU_SURE'] = 'Oled sa kindel?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Tagasi';
$TEXT['BACKEND'] = 'Haldus';
$TEXT['BACKUP'] = 'Varukoopia';
$TEXT['BASIC'] = 'Alus';
$TEXT['BLOCK'] = 'Blokeeri';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Testkirja saatmine…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Kontrolli e-posti seadistust';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Katkesta';
$TEXT['CAP_EDIT_CSS'] = 'Muuda CSS-i';
$TEXT['CHANGE'] = 'Muuda';
$TEXT['CHANGES'] = 'Muudatused';
$TEXT['CHANGE_SETTINGS'] = 'Muuda Seadeid';
$TEXT['CHARACTERS'] = 'Märgid';
$TEXT['CHARSET'] = 'Märgistik';
$TEXT['CLOSE'] = 'Sulge';
$TEXT['CODE'] = 'Kood';
$TEXT['CODE_SNIPPET'] = 'Koodijupp';
$TEXT['COLLAPSE'] = 'Kollaps';
$TEXT['COMMENT'] = 'Kommentaar';
$TEXT['COMMENTS'] = 'Kommentaarid';
$TEXT['CREATE_FOLDER'] = 'Loo Kaust';
$TEXT['CURRENT'] = 'Praegune';
$TEXT['CURRENT_PAGE'] = 'Praegune Lehekülg';
$TEXT['CURRENT_PASSWORD'] = 'Praegune Parool';
$TEXT['CUSTOM'] = 'Tava';
$TEXT['DATABASE'] = 'Andmebaas';
$TEXT['DATE'] = 'Kuupäev';
$TEXT['DATE_FORMAT'] = 'Kuupäeva Formaat';
$TEXT['DEFAULT'] = 'Vaikimisi';
$TEXT['DEFAULT_CHARSET'] = 'Vaikimisi märgistik';
$TEXT['DELETE'] = 'Kustuta';
$TEXT['DELETED'] = 'Kustutatud';
$TEXT['DELETE_DATE'] = 'Kustutamise kuupäev';
$TEXT['DESCRIPTION'] = 'Kirjeldus';
$TEXT['DESIGNED_FOR'] = 'Kavandatud';
$TEXT['DIRECTORIES'] = 'Kataloogid';
$TEXT['DISABLED'] = 'Blokeeritud';
$TEXT['DISPLAY_NAME'] = 'Vaate Nimi';
$TEXT['EMAIL'] = 'E-post';
$TEXT['ENABLED'] = 'Lubatud';
$TEXT['END'] = 'Lõpp';
$TEXT['ERROR'] = 'Viga';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Kasuta süsteemi vaikeväärtust (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Peida kõik vead ja teated (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Näita kõiki vigu ja teateid (arendus)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Näita vigu, peida teated';
$TEXT['EXECUTE'] = 'Täida';
$TEXT['EXPAND'] = 'Laienda';
$TEXT['EXTEND_SESSION'] = 'Pikenda seanssi';
$TEXT['EXTENSION'] = 'Laiend';
$TEXT['FIELD'] = 'Väli';
$TEXT['FILE'] = 'Fail';
$TEXT['FILENAME'] = 'Failinimi';
$TEXT['FILES'] = 'Failid';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Failisüsteemi Õigused';
$TEXT['FOLDER'] = 'Kaust';
$TEXT['FOOTER'] = 'Jalus';
$TEXT['FORGOTTEN_DETAILS'] = 'Unustasid oma detailid?';
$TEXT['FORGOT_DETAILS'] = 'Unustasid Andmed?';
$TEXT['FROM'] = 'Kellelt';
$TEXT['FRONTEND'] = 'Frondi-lõpp';
$TEXT['FUNCTION'] = 'Funktsioon';
$TEXT['GO_TO_NEW_PAGE'] = 'Mine uuele lehele';
$TEXT['GROUP'] = 'Grupp';
$TEXT['HEADER'] = 'Päis';
$TEXT['HEADING'] = 'Päis';
$TEXT['HEADING_ADD_USER'] = 'Lisa kasutaja';
$TEXT['HEADING_MODIFY_USER'] = 'Muuda kasutajat';
$TEXT['HEADING_CSS_FILE'] = 'Praegune moodulifail: ';
$TEXT['HEIGHT'] = 'Kõrgus';
$TEXT['HIDDEN'] = 'Varjatud';
$TEXT['HIDE'] = 'Peida';
$TEXT['HIDE_ADVANCED'] = 'Peida Arenenud Valikud';
$TEXT['HOME'] = 'Kodu';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Kodulehe Ümbersuunamine';
$TEXT['HOME_FOLDER'] = 'Isiklik kaust';
$TEXT['HOME_FOLDERS'] = 'Isiklikud kaustad';
$TEXT['HOST'] = 'Hostia';
$TEXT['IMAGE'] = 'Pilt';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Keele paigaldamiseks või uuendamiseks kopeeri keelefail (näiteks DE.php) ja lipu SVG (näiteks DE.svg) kausta /languages <strong>FTP kaudu</strong>. Seejärel klõpsa uuesti laadimise nuppu.';
$TEXT['INLINE'] = 'Rivis';
$TEXT['INSTALL'] = 'Paigalda';
$TEXT['INSTALLATION'] = 'Installatsioon';
$TEXT['INSTALLATION_URL'] = 'Installatsiooni URL';
$TEXT['INSTALLED'] = 'paigaldatud';
$TEXT['INTRO'] = 'Sisenemisleht';
$TEXT['INTRO_PAGE'] = 'Intro Lehekülg';
$TEXT['KEYWORDS'] = 'Märksõnad';
$TEXT['LANGUAGE'] = 'Keel';
$TEXT['LENGTH'] = 'Pikkus';
$TEXT['LEVEL'] = 'Tase';
$TEXT['LICENSE'] = 'Litsents';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix tuginev';
$TEXT['LIST_OPTIONS'] = 'Nimekirja Valikud';
$TEXT['LOGGED_IN'] = 'Sisse Logitud';
$TEXT['LOGIN'] = 'Logi Sisse';
$TEXT['LONG'] = 'Pikk';
$TEXT['LOOP'] = 'Tsükkel';
$TEXT['MAIN'] = 'Peamine';
$TEXT['MANAGE'] = 'Halda';
$TEXT['MEDIA_DIRECTORY'] = 'Meedia Kataloog';
$TEXT['MENU'] = 'Menüü';
$TEXT['MENU_TITLE'] = 'Menüü Pealkiri';
$TEXT['MESSAGE'] = 'Teade';
$TEXT['MODIFY'] = 'Muuda';
$TEXT['MODIFY_CONTENT'] = 'Muuda Sisu';
$TEXT['MODIFY_SETTINGS'] = 'Muuda Seadeid';
$TEXT['MODULE_PERMISSIONS'] = 'Mooduli Õigused';
$TEXT['MOVE_DOWN'] = 'Liigu Alla';
$TEXT['MOVE_UP'] = 'Liigu Ülesse';
$TEXT['MULTIPLE_MENUS'] = 'Arvukas Menüü\'s';
$TEXT['MULTISELECT'] = 'Multi-valik';
$TEXT['NAME'] = 'Nimi';
$TEXT['NEED_CURRENT_PASSWORD'] = 'kinnitage praeguse parooliga';
$TEXT['NEED_TO_LOGIN'] = 'Vajad sisselogimist?';
$TEXT['NEW_PASSWORD'] = 'Uus Parool';
$TEXT['NEW_WINDOW'] = 'Uus Aken';
$TEXT['NEXT'] = 'Järgmine';
$TEXT['NEXT_PAGE'] = 'Järgmine Lehekülg';
$TEXT['NO'] = 'Ei';
$TEXT['NONE'] = 'Mitte Ükski';
$TEXT['NONE_FOUND'] = 'Ei Leitud';
$TEXT['NOT_FOUND'] = 'Ei Leitud';
$TEXT['NOT_INSTALLED'] = 'pole paigaldatud';
$TEXT['NO_RESULTS'] = 'Tulemusi Ei Ole';
$TEXT['OF'] = '/';
$TEXT['OLDWBCE'] = '<b style="color:red">Saadaval on WBCE CMS-i uus versioon, uuendage versioonile </b>';
$TEXT['ON'] = 'Edasi';
$TEXT['OPEN'] = 'Ava';
$TEXT['OPTION'] = 'Valikud';
$TEXT['OTHERS'] = 'Teise';
$TEXT['OUT_OF'] = '/';
$TEXT['PAGE'] = 'Lehekülg';
$TEXT['PAGES_DIRECTORY'] = 'Lehekülgede Kataloog';
$TEXT['PAGES_PERMISSIONS'] = 'Lehtede õigused';
$TEXT['PAGE_EXTENSION'] = 'Lehekülje Ulatus';
$TEXT['PAGE_LANGUAGES'] = 'Lehekülje Keeled';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Lehekülje Taseme Limiit';
$TEXT['PAGE_SPACER'] = 'Lehekülje Vahepuks';
$TEXT['PAGE_TITLE'] = 'Lehekülje Pealkiri';
$TEXT['PAGE_TRASH'] = 'Lehekülje Prügi';
$TEXT['PARENT'] = 'Vanem';
$TEXT['PASSWORD'] = 'Parool';
$TEXT['PATH'] = 'Rada';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP Vea Esitamise Tase';
$TEXT['PLEASE_LOGIN'] = 'Palun logige sisse';
$TEXT['PLEASE_SELECT'] = 'Palun vali';
$TEXT['POST'] = 'Postitus';
$TEXT['POSTS_PER_PAGE'] = 'Postitusi Lehele';
$TEXT['POST_FOOTER'] = 'Posti Jalus';
$TEXT['POST_HEADER'] = 'Posti Päis';
$TEXT['PREVIOUS'] = 'Eelmine';
$TEXT['PREVIOUS_PAGE'] = 'Eelmine lehekülg';
$TEXT['PRIVATE'] = 'Privaatne';
$TEXT['PUBLIC'] = 'Avalik';
$TEXT['PUBL_END_DATE'] = 'Lõppkuupäev';
$TEXT['PUBL_START_DATE'] = 'Alguskuupäev';
$TEXT['READ'] = 'Loe';
$TEXT['READ_MORE'] = 'Loe Rohkem';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Registreeritud';
$TEXT['RELOAD'] = 'Lae Uuesti';
$TEXT['RELOAD_PAGE'] = 'Laadi leht uuesti';
$TEXT['RENAME'] = 'Nimeta Ümber';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Keelatud failitüübid';
$TEXT['REQUIRED'] = 'Kohustuslik';
$TEXT['REQUIREMENT'] = 'Nõue';
$TEXT['RESET'] = 'Tagasta';
$TEXT['RESIZE'] = 'Muuda suurust';
$TEXT['RESTORE'] = 'Taasta';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Korda Uut Parooli';
$TEXT['RETYPE_PASSWORD'] = 'Korda Parooli';
$TEXT['SAME_WINDOW'] = 'Sama Aken';
$TEXT['SAVE'] = 'Salvesta';
$TEXT['SEARCH'] = 'Otsi';
$TEXT['SEARCHING'] = 'Otsib';
$TEXT['SECTION'] = 'Sektsioon';
$TEXT['SECTION_BLOCKS'] = 'Sektsiooni Blokid';
$TEXT['SEC_ANCHOR'] = 'Jaotise ankru tekst';
$TEXT['SEND_DETAILS'] = 'Saada detailid';
$TEXT['SERVER_EMAIL'] = 'Serveri Email';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Serveri Operatsioonisüsteem';
$TEXT['SESSION_IDENTIFIER'] = 'Seansi tunnus';
$TEXT['SETTINGS'] = 'Seaded';
$TEXT['SHORT'] = 'Lühike';
$TEXT['SHOW'] = 'Näita';
$TEXT['SHOW_ADVANCED'] = 'Näita Arenenud Valikuid';
$TEXT['SIGNUP'] = 'Registreeri';
$TEXT['SIZE'] = 'Suurus';
$TEXT['SMART_LOGIN'] = 'Nutikas Sisselogimine';
$TEXT['START'] = 'Alusta';
$TEXT['SUBJECT'] = 'Pealkiri';
$TEXT['SUBMISSION_ID'] = 'Kaastöö ID';
$TEXT['SUBMITTED'] = 'Saadetud';
$TEXT['SUCCESS'] = 'Edu';
$TEXT['SYSTEM_DEFAULT'] = 'Süsteemi Vaikimisi Valik';
$TEXT['SYSTEM_PERMISSIONS'] = 'Süsteemi Õigused';
$TEXT['TABLE_PREFIX'] = 'Tabelite Prefiks';
$TEXT['TARGET'] = 'Sihtmärk';
$TEXT['TARGET_FOLDER'] = 'Siht kaust';
$TEXT['TEMPLATE'] = 'Kujundus';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Kujunduse Õigused';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Tekstikast';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Aeg';
$TEXT['TIMEZONE'] = 'Ajatsoon';
$TEXT['TIME_FORMAT'] = 'Aja Formaat';
$TEXT['COLOR_MODE_CVD'] = 'Puna-rohe värvipimedus';
$TEXT['VISIBILITY_ICONS'] = 'Lehepuu ikoonid';
$TEXT['TITLE'] = 'Pealkiri';
$TEXT['TO'] = 'Kellele';
$TEXT['TOP_FRAME'] = 'Ülemine raam';
$TEXT['TRASH_EMPTIED'] = 'Prügikast Tühjendatud';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Muutke CSS-definitsioone allolevas tekstikastis.';
$TEXT['TYPE'] = 'Tüüp';
$TEXT['UNINSTALL'] = 'Eemalda';
$TEXT['UNKNOWN'] = 'Teadmata';
$TEXT['UNLIMITED'] = 'Piiramatu';
$TEXT['UP'] = 'Ülesse';
$TEXT['UPGRADE'] = 'Uuendamine';
$TEXT['UPLOAD_FILES'] = 'Saada Fail(id)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Kasutaja';
$TEXT['USERNAME'] = 'Kasutajanimi';
$TEXT['USERS_DELETED'] = 'Kasutaja on märgitud kustutatuks';
$TEXT['VERIFICATION'] = 'Kontroll';
$TEXT['VERSION'] = 'Versioon';
$TEXT['VIEW'] = 'Vaata';
$TEXT['VIEW_DETAILS'] = 'Vaata Detaile';
$TEXT['VISIBILITY'] = 'Nähtavus';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Vaikimisi saatja aadress';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Vaikimisi saatja nimi';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Määrake allpool vaikimisi „FROM“ aadress ja saatja nimi. Soovitatav on aadress nagu <strong>admin@teiedomeen.ee</strong>. Mõned teenusepakkujad (nt <em>mail.com</em>) võivad rämpsposti vältimiseks tagasi lükata kirjad, mille FROM-aadress nagu <em>name@mail.com</em> saadetakse võõra serveri kaudu.<br /><br />Vaikeväärtusi kasutatakse ainult siis, kui WBCE CMS teisi ei määra.';
$TEXT['WBMAILER_FUNCTION'] = 'Saatmise viis';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP server';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP parool';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP kasutajanimi';
$TEXT['WEBSITE_DESCRIPTION'] = 'Veebisaidi Kirjeldus';
$TEXT['WEBSITE_FOOTER'] = 'Veebisaidi Jalus';
$TEXT['WEBSITE_HEADER'] = 'Veebisaidi Päis';
$TEXT['WEBSITE_KEYWORDS'] = 'Veebisaidi Märksõnad';
$TEXT['WEBSITE_TITLE'] = 'Veebisaidi Pealkiri';
$TEXT['WELCOME_BACK'] = 'Teretulemast tagasi';
$TEXT['WIDTH'] = 'Laius';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Kõigile kirjutatavad failiõigused';
$TEXT['WRITE'] = 'Kirjuta';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG-redaktor';
$TEXT['YES'] = 'Jah';
$TEXT['SELECT_ALL'] = 'vali kõik';
$TEXT['DESELECT_ALL'] = 'tühista valik';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Lisandi nõuded pole täidetud';
$HEADING['ADD_CHILD_PAGE'] = 'Lisa alamleht';
$HEADING['ADD_GROUP'] = 'Lisa Grupp';
$HEADING['ADD_PAGE'] = 'Lisa Leht';
$HEADING['ADD_USER'] = 'Lisa Kasutaja';
$HEADING['ADMINISTRATION_TOOLS'] = 'Haldustööriistad';
$HEADING['CREATE_FOLDER'] = 'Loo Kaust';
$HEADING['DEFAULT_SETTINGS'] = 'Vaikimisi Seaded';
$HEADING['GENERAL_SETTINGS'] = 'Üldised Seaded';
$HEADING['INSTALL_LANGUAGE'] = 'Paigalda Keel';
$HEADING['INSTALL_MODULE'] = 'Paigalda Moodul';
$HEADING['INSTALL_TEMPLATE'] = 'Paigalda Kujundus';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Käivita keelefailid käsitsi';
$HEADING['INVOKE_MODULE_FILES'] = 'Käivita moodulifailid käsitsi';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Käivita mallifailid käsitsi';
$HEADING['LANGUAGE_DETAILS'] = 'Keele Detailid';
$HEADING['MANAGE_SECTIONS'] = 'Muuda Sektsioone';
$HEADING['MODIFY_GROUP'] = 'Muuda Gruppi';
$HEADING['MODIFY_INTRO_PAGE'] = 'Muuda Intro Lehte';
$HEADING['MODIFY_PAGE'] = 'Muuda Lehte';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Muuda Lehe Seadeid';
$HEADING['MODIFY_USER'] = 'Muuda Kasutajat';
$HEADING['MODULE_DETAILS'] = 'Mooduli Detailid';
$HEADING['MY_SETTINGS'] = 'Minu Seaded';
$HEADING['SEO_SETTINGS'] = 'SEO seaded';
$HEADING['SERVER_SETTINGS'] = 'Serveri seaded';
$HEADING['TEMPLATE_DETAILS'] = 'Kujunduse Detailid';
$HEADING['UNINSTALL_LANGUAGE'] = 'Eemalda Keel';
$HEADING['UNINSTALL_MODULE'] = 'Eemalda Moodul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Eemalda Kujundus';
$HEADING['UPLOAD_FILES'] = 'Saada Fail(id)';
$HEADING['WBMAILER_SETTINGS'] = 'Kirjaseaded';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>TÄHELEPANU:</b> allolevad kirjaseaded kirjutatakse praegu üle failis <code>[WB_PATH]/include/PHPMailer/config_mail.php</code> olevate seadetega.<br />Allolevate seadete kasutamiseks tuleb selles failis massiiv välja lülitada.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Viga lisandi teabe uuendamisel.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Keeled laaditud uuesti';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'FTP kaudu üles laaditud moodulite puhul (ei soovitata) ei käivitata funktsioone <code>install</code>, <code>upgrade</code> ja <code>uninstall</code> automaatselt. Sellised moodulid ei pruugi korralikult töötada ega eemaldatud saada.<br /><br />Allpool saab need funktsioonid käsitsi käivitada.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Hoiatus: olemasolevad moodulikirjed andmebaasis lähevad kaotsi. Kasutage ainult FTP kaudu üles laaditud moodulite probleemide korral.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moodulid laaditud uuesti';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Kirjuta uuemad failid üle';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Lisandi paigaldamine ebaõnnestus. Teie süsteem ei vasta selle nõuetele. Kõrvaldage allpool loetletud probleemid.';
$MESSAGE['ADDON_RELOAD'] = 'Uuenda andmebaasi lisandifailide teabega (nt pärast FTP-üleslaadimist).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Mallid laaditud uuesti';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Teil pole siia pääsemiseks piisavalt õigusi';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Parooliei saa taastada rohkem kui üks kord tunnis, vabandame';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Võimetu emailima parooli, palun kontakteeru süsteemi administraatoriga';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Sisestatud emaili eileitud andmebaasist';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Selle konto parooli ei saa siin lähtestada. Võtke ühendust administraatoriga.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Palun sisesta oma emaili aadress allapoole';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Kasutajanimi ja parool saadeti teie e-posti aadressile';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Aktiivset sisu pole näidata';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Vabandame, sul ei ole õigusi selle lehe vaatamiseks';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Võimetu kirjutama siht kataloogi';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Cannot uninstall';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Süsteemimooduleid ei saa eemaldada!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Ei saa eemaldada: selekteeritud fail on kasutuses';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> ei saa eemaldada, sest seda kasutatakse endiselt %d lehel:',
    'other' => '{{type}} <b>{{type_name}}</b> ei saa eemaldada, sest seda kasutatakse endiselt %d lehel:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Malli <b>{{name}}</b> ei saa eemaldada, sest see on vaikemall!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Malli <b>{{name}}</b> ei saa eemaldada, sest see on halduse vaikimisi kujundus!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Pea meeles et üles laetav fail peab olema järgmistes formaatides:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Pea meeles et üles laetavad failid peavad olema järgmistes formaatides:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Palun mine tagasi ja täida kõik väljad';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Moodul pole korralikult paigaldatud!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Ei ole paigaldatud';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Palun oodake, see võib veidi aega võtta.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Külasta hiljem uuesti...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Turvarikkumine! Ligipääs keelatud!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Edukalt eemaldatud';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Veebileht on valmimisel';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Selles rühmas on veel liikmeid.';
$MESSAGE['GROUPS_ADDED'] = 'Grupp edukalt lisatud';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Oled sa kindel et tahad seda gruppi kustutada (ja kõik kasutajad mis kuuluvad selle alla)?';
$MESSAGE['GROUPS_DELETED'] = 'Grupp edukalt kustutatud';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Grupi nimi on tühi';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Rühma nimi on juba olemas';
$MESSAGE['GROUPS_SAVED'] = 'Grupp edukalt salvestatud';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Vale kasutajanimi või parool';
$MESSAGE['LOGIN_BLOCKED'] = 'Teid on liiga paljude ebaõnnestunud sisselogimiste tõttu ajutiselt blokeeritud. Proovige hiljem.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Liiga palju sisselogimiskatseid';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Sisestage allpool kasutajanimi ja parool';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Palun sisesta parool';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Sisestage kasutajanimi';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Ümbernimetamine ebaõnnestus';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Fail edukalt kustutatud';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Määratud kausta pole või see pole lubatud.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Sisestatud kausta nimi eksisteerib';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Võimetu looma kausta';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Sisestatud faili nimi eksisteerib';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Meediat ei leitud praeguses kataloogis';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'The verification number (also known as Captcha) that you entered is incorrect.';
$MESSAGE['PAGES_ADDED'] = 'Lehekülg edukalt lisatud';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Sisesta menüü pealkiri';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Sisesta lehekülje pealkiri';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Viga faili tekitamisel kausta /pages kataloog';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Viga faili kustutamisel kaustast /pages kataloog';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Viga lehekülje taaskorrastamisel';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Oled sa kindel et tahad seda lehekülge kustutada (ja kõiki selle alamlehti ka)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Sul pole selle lehekülje muutmiseks õigusi';
$MESSAGE['PAGES_INTRO_LINK'] = 'Vajuta siia et muta intro lehekülge';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Ei saa kirjutada faili /pages/intro.php';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Intro lehekülg edukalt salvestatud';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Vimane muudatus';
$MESSAGE['PAGES_NOT_FOUND'] = 'Lehekülge ei leitud';
$MESSAGE['PAGES_NOT_SAVED'] = 'Viga lehekülje salvestamisel';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Lehekülg sama või sarnase pealkirjaga eksisteerib';
$MESSAGE['PAGES_REORDERED'] = 'Lehekülje taaskorrastamine õnnestus';
$MESSAGE['PAGES_SAVED'] = 'Lehekülg edukalt salvestatud';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Lehekülje seaded edukalt salvestatud';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Sektsiooni atribuudud edukalt salvestatud';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Pragune parool mida sa sisestasid on vigane';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Detailid edukalt salvestatud';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Paroolis on lubamatud märgid';
$MESSAGE['PREFERENCES_LOCKED'] = 'Selle konto andmeid saab muuta ainult administraator.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Parool edukalt muudetud';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Kirje muutmine ebaõnnestus.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Kirje uuendati.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Uus kirje lisati.';
$MESSAGE['SESSION_EXPIRED'] = 'Teie seanss on aegunud. Laadige leht uuesti ja logige sisse – salvestamata muudatused lähevad kaotsi.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Teie seanss on aegunud – viimast toimingut ei tehtud ja midagi ei salvestatud. Laadige leht uuesti ja logige sisse.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Teie seanss aegub %s pärast. Salvestage muudatused või pikendage seanssi.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Leht oli liiga kaua avatud ja selle turvavõti aegus – viimast toimingut ei tehtud. Laadige leht uuesti ja proovige veel.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'jäänud %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d liiga palju';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'See väärtus ei sobi';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Märge: Selle nupu vajutamine algseadistab kõik salvestamata failid';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'See väli on kohustuslik';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 kuulub STARTTLS-ile, port 465 SSL/TLS-ile. Valige vastav krüpteering või port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'See on näidisaadress (example.com, .test, .invalid …): sellelt ei saa e-kirju saata ega sellele vastu võtta.';
$MESSAGE['SETTINGS_SAVED'] = 'Seaded edukalt salvestatud';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Võimetu avama konfiguratsioonifaili';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Ei saa kirjutada konfiguratsioonifaili';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Märge: see on vajalik ainult ümbruse testimiseks';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Teie sisselogimisandmed...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Sa pead sisestama emaili aadressi';
$MESSAGE['START_CURRENT_USER'] = 'Sa oled praegu sisse logitud:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Hoiatus, Installatsiooni kataloog eksisteerib!';
$MESSAGE['START_VAR_EXPOSED'] = 'Kaust var/ (logid, varukoopiad, vahemälu) on veebist loetav.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess on olemas, kuid veebiserver ei rakenda seda.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess puudub ja seda ei saanud luua — laadige see üles või tehke var/ kirjutatavaks.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Sulgege var/ veebiserveri seadistuses:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Serveri seadistusele pole ligipääsu? Saatke need read oma majutusteenuse pakkujale.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Üles laaditud SVG-, HTML- ja XML-failid pole kaitstud.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Otse brauseris avatuna võib selline fail käivitada skripti teie õigustega. Veebiserver ei rakenda media/.htaccess faili: päised Content-Security-Policy (sandbox) ja X-Content-Type-Options (nosniff) ei jõua kohale. Lisage need veebiserveri seadistusse:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Terviklikkuse kontroll ebaõnnestus, võtke ühendust administraatori või WBCE foorumiga';
$MESSAGE['START_WB_URL_SLASH'] = 'Eemaldage failis config.php WB_URL lõpust kaldkriips!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Teretulemast WBCE CMS Administratsiooni';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Märge: kujunduse muutmiseks sa pead minema Seadete sektsiooni';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Meiliserver võttis testkirja aadressile <code>%s</code> vastu. Kontrollige postkasti: ainult sinna jõudnud kiri tõendab, et kõik töötab.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Testkiri aadressile <code>%s</code> anti serveri mail-funktsioonile (PHP mail). Kas see kohale jõuab, näitab ainult postkast.';
$MESSAGE['TESTMAIL_REASON'] = 'Põhjus: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Testkiri saadetakse aadressile %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Testkirja ei õnnestunud saata aadressile <code>%s</code>.<br />Kontrollige seadeid ja proovige uuesti.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Meiliserver ei vasta. Kontrollige krüpteeringut ja porti (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Failid laaditi üles';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Fail ületab php.ini väärtust upload_max_filesize';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Fail ületab HTML-vormis määratud väärtust MAX_FILE_SIZE';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Fail laaditi üles ainult osaliselt';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Ühtegi faili ei laaditud üles';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Ajutine kaust puudub';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Faili kettale kirjutamine ebaõnnestus';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Laiendus peatas üleslaadimise';
$MESSAGE['USERS_ADDED'] = 'Kasutaja edukalt lisatud';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Märge: Sa pead ainult sisestama põhimõtted alumistesse lahtritesse kui sa tahad muuta selle kasutaja parooli';
$MESSAGE['USERS_DELETED'] = 'Kasutaja edukalt kustutatud';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Sisestatud e-mail on juba kasutusel';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Sisestatud emaili aadress on vigane';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Grupp selekteerimata';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Sisestatud paroolid ei kattu';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Sisestatud parool on liiga lühike';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Sisestatud parool on liiga pikk (kuni 72 märki)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Seda kuvatavat nime kasutab juba teine konto';
$MESSAGE['USERS_SAVED'] = 'Kasutaja edukalt salvestatud';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Sisestatud kasutajanimi on juba kasutusel';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Sisestatud kasutajanimi on liiga lühike';
$MESSAGE['INVALID_SESSION_NAME'] = 'Sisestatud seansi ID sisaldab lubamatuid märke. Lubatud on ainult väiketähed, numbrid ja sidekriips.';


$OVERVIEW['ADMINTOOLS'] = 'Ava WBCE CMS-i haldustööriistad...';
$OVERVIEW['GROUPS'] = 'Halda kasutajate gruppe ja nende õiguseid...';
$OVERVIEW['HELP'] = 'On küsimusi? Leia oma vastus...';
$OVERVIEW['LANGUAGES'] = 'Halda WBCE CMS keeli...';
$OVERVIEW['MEDIA'] = 'Halda faile mis on media kaustas...';
$OVERVIEW['MODULES'] = 'Halda WBCE CMS mooduleid...';
$OVERVIEW['PAGES'] = 'Halda oma veebisaidi lehekülgi...';
$OVERVIEW['PREFERENCES'] = 'Muuda eelistusi nagu emaili aadress, parool, jne... ';
$OVERVIEW['SETTINGS'] = 'Muuda seadeid WBCE CMS jaoks...';
$OVERVIEW['START'] = 'Administratsiooni ülevaade';
$OVERVIEW['TEMPLATES'] = 'Muutke mallidega oma veebilehe välimust...';
$OVERVIEW['USERS'] = 'Halda kasutajaid kes saavad logida WBCE CMS...';
$OVERVIEW['VIEW'] = 'Kiirelt vaata ja lehitse oma veebisaiti uues aknas...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Tuvastatud: %s „%s“.';
$SIGNAL['ADDON_STAGED']          = '%s „%s“: üles laaditud — valmis paigaldamiseks.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s“: eemaldatud ja viidud ootealale.';
$SIGNAL['ADDON_DELETED']         = '%s „%s“: jäädavalt kustutatud.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Jäädavalt kustutamine ebaõnnestus: %s „%s“ — kontrollige õigusi.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s“: aktiveeritud.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s“: deaktiveeritud.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s“: arhiiv lahti pakitud.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s“: lahtipakkimine ebaõnnestus.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'CodeVet blokeeris: %s „%s“ sisaldab keelatud koodi ja seda ei võetud vastu.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet märkus: %s „%s“: märgistatud, kuid mitte blokeeritud — kontrollige lähtekoodi.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s“: alla laaditud.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s“: allalaadimine ebaõnnestus.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s“: nõue on täidetud.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s“: nõue pole täidetud — paigaldus katkestati.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s“: paigaldatud.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s“: uuendatud.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s“: andmebaasi viga.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s“: skript käivitatud.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s“: skripti ei leitud (vahele jäetud).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s“: skript teatas veast.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s“: kettalt eemaldatud.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s“: kettalt uuesti laaditud.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Ei saa eemaldada: %s „%s“ — on veel kasutusel.';
$SIGNAL['ADDON_IS_CORE']         = 'Ei saa eemaldada: %s „%s“ — süsteemi osa.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Ei saa eemaldada: %s „%s“ — on valitud vaikimisi.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Ei saa kirjutada: %s „%s“ — kontrollige kausta õigusi.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s“: on juba praegune versioon.';
$SIGNAL['ADDON_TYPE_module']      = 'moodul';
$SIGNAL['ADDON_TYPE_template']    = 'mall';
$SIGNAL['ADDON_TYPE_language']    = 'keel';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s“: on ajakohane.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s“: ei leitud.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s“: info.php puudub või on vigane.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Üleslaadimise viga „%s“: vaadake üksikasju allpool.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Üleslaadimise viga: „%s“ ületab serveri piirangu.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Üleslaadimise viga: „%s“ ületab vormi piirangu.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Üleslaadimise viga: „%s“ laaditi üles ainult osaliselt.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Üleslaadimise viga: faili ei valitud.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Üleslaadimise viga: serveri ajutine kaust puudub.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Üleslaadimise viga: „%s“ ei saanud kettale kirjutada.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Üleslaadimise viga: PHP laiendus peatas faili „%s“ üleslaadimise.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Üleslaadimise viga: tundmatu viga failiga „%s“.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Kaust `%s` koos sisuga eemaldati.';
$SIGNAL['RM_FILE_OK']                = 'Fail `%s` eemaldati.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Teed `%s` ei ole.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Kaust `%s` on olemas, kuid seda ei saa lugeda.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` eemaldamine ebaõnnestus (õigused, lukustatud fail või muu viga).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Ligipääs keelatud: `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Kausta `%s` või mõnda selle faili ei saanud eemaldada.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Veebilehe nimi. Kuvatakse brauseri vahekaardil ja otsingutulemustes, kui lehel oma pealkirja pole.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Vaikimisi <meta:description> lehtedele, millel oma kirjeldust pole. Otsimootorid näitavad seda sageli tulemuse all.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Vaikimisi märksõnad <meta:keywords>, komadega eraldatud. Suured otsimootorid neid peaaegu ei kasuta.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Tekst või HTML, mida mall päises näitab, nt tunnuslause. Kas ja kus see kuvatakse, sõltub mallist.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Tekst või HTML malli jalusesse, nt autoriõigus või link õigusteabele. Sõltub mallist.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Sisse lülitatult jäävad kustutatud lehed märgistatuna puusse ja neid saab taastada. Muidu on kustutamine kohe lõplik.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Näitab domeeni avamisel enne avalehte eraldi sisenemislehte (intro). Välja lülitatult ei pääse sinna külastajad ega otsimootorid.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Iga kasutaja saab meedias oma kausta ja näeb ainult seda. Administraatorid näevad kõike.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Kui sügavale saab lehti üksteise sisse paigutada. Väärtusega 1 on ainult ülemise taseme lehed.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Sisse lülitatult saab igale lehele selle seadetes keele määrata.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Lehti saab määrata malli menüüsse, nt pea- või jalusemenüüsse. Mallil peab olema rohkem kui üks menüü.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Lubab lisada lehele mitu jaotist (moodulit), neid eemaldada ja järjestada. Muidu jäävad lehe jaotised alles.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Jaotisi saab määrata malli alale, nt „Sisu“ või „Külgriba“. Mallil peab olema rohkem kui üks plokk.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Sisse lülitatult suunab domeeni avamine esimese lehe aadressile. Muidu näidatakse esimest lehte otse domeenil.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Külastajad saavad veebilehel sisse logida, nt privaatsetele või ainult registreeritutele mõeldud lehtedele.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Rühm ise registreerunutele. „Keelatud“ lülitab registreerimise välja. (Administraatorite rühma ei pakuta.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Veebilehe sisselogimisvorm saab iga kord juhuslikud väljanimed. See raskendab automaatseid katseid ja täitmist. Halduse sisselogimist see ei mõjuta.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Kui kaua näidatakse pärast salvestamist teadet enne tagasiminekut, millisekundites. 0 – kohe, -1 – ilma automaatse suunamiseta (tagasinupp).';
$HINT['SETTINGS_SEARCH']                     = 'Kes tohib veebilehe otsingut kasutada. Muud seaded on tööriistas WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Veebilehe ja halduse vaikekeel. Kasutajad saavad oma eelistustes valida enda oma.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Kuupäevade ja kellaaegade ajavöönd. Kasutajad saavad oma eelistustes valida enda oma.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'See on vanema versiooni püsiv nihe ilma suveajata. Valige oma tegelik ajavöönd (nt Europe/Tallinn).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Kuidas kuvatakse kuupäevi, kuni kasutaja pole oma vormingut valinud.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Kuidas kuvatakse kellaaegu, kuni kasutaja pole oma vormingut valinud.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Veebilehe mall. Üksikud lehed võivad kasutada teist.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Haldusala mall.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Tekstijaotiste redaktor. „Puudub“ näitab lihtsat HTML-välja.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Väljundi märgikodeering. UTF-8 katab kõik keeled; vahetamine olemasolevat sisu ei teisenda.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Millised PHP vead ja hoiatused lehel kuvatakse. Avalikul veebilehel tuleks need peita (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Seansi küpsise nimi. Ainult väiketähed, numbrid, allkriips ja sidekriips. Muutmine logib kõik välja.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Jaotiste ankrute eesliide, nt „wbce_“ annab „#wbce_12“. Tühi: ankruid pole.';
$HINT['SETTINGS_PAGE_SPACER']                = 'See märk asendab uute lehtede aadressides tühikud, nt „-“: „Meist lähemalt“ on „meist-lahemalt“.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Lehefailide kaust, nt „/pages“. Olemasolevaid lehti ei teisaldata.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Üles laaditud failide kaust, nt „/media“. Olemasolevaid faile ei teisaldata.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Lehefailide laiend, tavaliselt „.php“. Kehtib ainult uutele lehtedele.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Veebiserveri operatsioonisüsteem. Windowsil pole Unixi õigusi, seega need väljad on peidetud.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Laiendid, mida meediasse üles laadida ei saa, komadega eraldatud. Mustrid nagu „ph.*?“ hõlmavad mitut.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Õigused, mille WBCE annab uutele failidele.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Õigused, mille WBCE annab uutele kaustadele.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Kõigi süsteemikirjade saatja. Parim on päris postkast oma domeenil, muidu satuvad kirjad kergesti rämpsposti.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Nimi, mida saaja näeb saatjana.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '„PHP MAIL“ kasutab serveri mail-funktsiooni. „SMTP“ saadab oma meiliserveri kaudu ja jõuab enamasti kindlamalt kohale.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Meiliserveri aadress, nt „smtp.example.com“.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Meiliserveri port, tavaliselt 587 (STARTTLS) või 465 (SSL/TLS); krüpteeringu valik täidab selle. Tühi: vaikimisi.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Meiliserveriga ühenduse krüpteering. Peab sobima pordiga.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Lülitage sisse, kui meiliserver nõuab sisselogimist. Peaaegu alati on see nii.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Meiliserveri kasutajanimi, tavaliselt täielik e-posti aadress.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Meiliserveri parool. Salvestatu säilitamiseks jätke tühjaks.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Nähtav kõigile';
$HINT['VISIBILITY_HIDDEN']                    = 'Peidetud kõigis menüüdes';
$HINT['VISIBILITY_PRIVATE']                   = 'Nähtav ja ligipääsetav ainult õigusega';
$HINT['VISIBILITY_REGISTERED']                = 'Menüüdes kõigile nähtav, ligipääs nõuab õigust';
$HINT['VISIBILITY_NONE']                      = 'Pole nähtav ega ligipääsetav';
$HINT['COLOR_MODE_CVD']                       = 'Kasutab värve, mis eristuvad ka puna-rohe värvipimeduse korral';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Vaikeväärtus kõigile. Igaüks saab „Minu andmetes“ valida oma ikoonid ja värvid.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Sellega logite sisse. Muuta saab seda ainult administraator.';
