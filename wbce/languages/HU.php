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
$language_code     = 'HU';
$language_name     = 'Hungarian';
$native_name       = 'Magyar';
$language_version  = '4.0.0';
$language_platform = '1.7.0';
$language_author   = 'Zsolt + Robert';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Jogosultságok';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Kiegészít-?-?';
$MENU['ADMINTOOLS'] = 'Admin-Eszközök';
$MENU['BREADCRUMB'] = 'Ön itt van: ';
$MENU['FORGOT'] = 'Elfelejtett jelszó';
$MENU['GROUP'] = 'Csoport';
$MENU['GROUPS'] = 'Csoportok';
$MENU['HELP'] = 'Súgó';
$MENU['LANGUAGES'] = 'Nyelvek';
$MENU['LOGIN'] = 'Belépés';
$MENU['LOGOUT'] = 'Kilépés';
$MENU['MEDIA'] = 'Média';
$MENU['MODULES'] = 'Modulok';
$MENU['PAGES'] = 'Weblapok';
$MENU['PREFERENCES'] = 'Saját adatok';
$MENU['SETTINGS'] = 'Paraméterek';
$MENU['START'] = 'Kezd-?-?ap';
$MENU['TEMPLATES'] = 'Sablonok';
$MENU['USERS'] = 'Felhasználók';
$MENU['VIEW'] = 'Portál nézet';


$TEXT['ACTIONS'] = 'Tevékenységek';
$TEXT['ACTIVE'] = 'Aktív';
$TEXT['ADD'] = 'Hozzáad';
$TEXT['ADDON'] = 'Kigészítç';
$TEXT['ADD_SECTION'] = 'Szakasz hozzáadása';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Adminisztrálás';
$TEXT['ADMINISTRATION_TOOL'] = 'Adminisztrációs Eszköz';
$TEXT['ADMINISTRATORS'] = 'Adminisztrátorok';
$TEXT['ADVANCED'] = 'B-?-¦ített';
$TEXT['ALLOWED_VIEWERS'] = 'Engedélyezett látogatók';
$TEXT['ANCHOR'] = 'Horgony';
$TEXT['APP_NAME'] = 'Alkalmazás Neve';
$TEXT['ARE_YOU_SURE'] = 'Biztos hogy ezt akarja?';
$TEXT['AUTHOR'] = 'Szerzç';
$TEXT['BACK'] = 'Vissza';
$TEXT['BACKEND'] = 'Adminisztráció';
$TEXT['BACKUP'] = 'Biztonsági Mentés';
$TEXT['BASIC'] = 'Alap';
$TEXT['BLOCK'] = 'Blokk';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Teszt e-mail küldése…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'E-mail beállítások ellenőrzése';
$TEXT['CALENDAR'] = 'Naptár';
$TEXT['CANCEL'] = 'Mégse';
$TEXT['CAP_EDIT_CSS'] = 'CSS Szerkesztése';
$TEXT['CHANGE'] = 'Módosít';
$TEXT['CHANGES'] = 'Vátozások';
$TEXT['CHANGE_SETTINGS'] = 'Beállítások megváltoztatása';
$TEXT['CHARACTERS'] = 'Karakterek';
$TEXT['CHARSET'] = 'Karakterkészlet';
$TEXT['CLOSE'] = 'Bezár';
$TEXT['CODE'] = 'Kód';
$TEXT['CODE_SNIPPET'] = 'Code-részlet';
$TEXT['COLLAPSE'] = '³szecsuk';
$TEXT['COMMENT'] = 'Megjegyzés';
$TEXT['COMMENTS'] = 'Megjegyzések';
$TEXT['CREATE_FOLDER'] = 'Könyvtár létrehozása';
$TEXT['CURRENT'] = 'Aktuális';
$TEXT['CURRENT_PAGE'] = 'Aktuális Lap';
$TEXT['CURRENT_PASSWORD'] = 'Aktuális Jelszó';
$TEXT['CUSTOM'] = 'Egyéni';
$TEXT['DATABASE'] = 'Adatbázis';
$TEXT['DATE'] = 'Dátum';
$TEXT['DATE_FORMAT'] = 'Dátum formátum';
$TEXT['DEFAULT'] = 'Alapértelmezett';
$TEXT['DEFAULT_CHARSET'] = 'Alapértelmezett Karakterrkészlet';
$TEXT['DELETE'] = 'Törlés';
$TEXT['DELETED'] = 'Törölve';
$TEXT['DELETE_DATE'] = 'Dátum törlése';
$TEXT['DESCRIPTION'] = 'Leírás';
$TEXT['DESIGNED_FOR'] = 'Tervezve';
$TEXT['DIRECTORIES'] = 'Könyvtárak';
$TEXT['DISABLED'] = 'Letiltva';
$TEXT['DISPLAY_NAME'] = 'MegjelenàNév';
$TEXT['EMAIL'] = 'E-mail';
$TEXT['ENABLED'] = 'Engedélyezve';
$TEXT['END'] = 'Vége';
$TEXT['ERROR'] = 'Hiba';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Rendszer alapértelmezése (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Minden hiba és értesítés elrejtése (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Minden hiba és értesítés megjelenítése (fejlesztés)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Hibák megjelenítése, értesítések elrejtése';
$TEXT['EXECUTE'] = 'Végrehajtás';
$TEXT['EXPAND'] = 'Kibont';
$TEXT['EXTEND_SESSION'] = 'Munkamenet meghosszabbítása';
$TEXT['EXTENSION'] = 'B-?-¦ítmény';
$TEXT['FIELD'] = 'Mezç';
$TEXT['FILE'] = 'Fájl';
$TEXT['FILENAME'] = 'Fájlnév';
$TEXT['FILES'] = 'Fájlok';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'File rendszer jogosultságok';
$TEXT['FOLDER'] = 'Könyvtár';
$TEXT['FOOTER'] = 'Lábléc';
$TEXT['FORGOTTEN_DETAILS'] = 'Mi is a jelszó?';
$TEXT['FORGOT_DETAILS'] = 'Elfelejtettem a jelszót.';
$TEXT['FROM'] = 'Feladó';
$TEXT['FRONTEND'] = 'Megjelenàfelület';
$TEXT['FUNCTION'] = 'Funkció';
$TEXT['GO_TO_NEW_PAGE'] = 'Ugrás az új oldalra';
$TEXT['GROUP'] = 'Csoport';
$TEXT['HEADER'] = 'Fejléc';
$TEXT['HEADING'] = 'Címsor';
$TEXT['HEADING_ADD_USER'] = 'Felhasználó hozzáadása';
$TEXT['HEADING_MODIFY_USER'] = 'Felhasználó módosítása';
$TEXT['HEADING_CSS_FILE'] = 'Aktuális Modul Fájl: ';
$TEXT['HEIGHT'] = 'Magasság';
$TEXT['HIDDEN'] = 'Rejtett';
$TEXT['HIDE'] = 'Elrejt';
$TEXT['HIDE_ADVANCED'] = 'Speciális beállítások elrejtése';
$TEXT['HOME'] = 'Kezd-?-?ap';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Honlap átirányítás';
$TEXT['HOME_FOLDER'] = 'Személyes mappa';
$TEXT['HOME_FOLDERS'] = 'Személyes mappák';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Kép';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Nyelv telepítéséhez vagy frissítéséhez másolja a nyelvi fájlt (például DE.php) és a zászló SVG fájlt (például DE.svg) a /languages mappába <strong>FTP-n keresztül</strong>. Ezután kattintson az újratöltés gombra.';
$TEXT['INLINE'] = 'Sorban';
$TEXT['INSTALL'] = 'Telepít';
$TEXT['INSTALLATION'] = 'Telepítés';
$TEXT['INSTALLATION_URL'] = 'Telepítési URL';
$TEXT['INSTALLED'] = 'telepítve';
$TEXT['INTRO'] = 'Bevezetç';
$TEXT['INTRO_PAGE'] = 'BevezetàLap';
$TEXT['KEYWORDS'] = 'Kulcsszavak';
$TEXT['LANGUAGE'] = 'Nyelv';
$TEXT['LENGTH'] = 'Hossz';
$TEXT['LEVEL'] = 'Szint';
$TEXT['LICENSE'] = 'Licenc';
$TEXT['LINK'] = 'Hivatkozás';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Lista opciók';
$TEXT['LOGGED_IN'] = 'Bejelentkezve';
$TEXT['LOGIN'] = 'Belépés';
$TEXT['LONG'] = 'Hossz-?-¦';
$TEXT['LOOP'] = 'ismétl-?-?ü/br> törzs szakasz';
$TEXT['MAIN'] = 'Fç';
$TEXT['MANAGE'] = 'Kezel';
$TEXT['MEDIA_DIRECTORY'] = 'Média könyvtár';
$TEXT['MENU'] = 'Menü';
$TEXT['MENU_TITLE'] = 'Menu Cím';
$TEXT['MESSAGE'] = 'ºenet';
$TEXT['MODIFY'] = 'Módosítás';
$TEXT['MODIFY_CONTENT'] = 'Tartalom módosítása';
$TEXT['MODIFY_SETTINGS'] = 'Beállítások módosítása';
$TEXT['MODULE_PERMISSIONS'] = 'Modul engedélyek';
$TEXT['MOVE_DOWN'] = 'Mozgat Le';
$TEXT['MOVE_UP'] = 'Mozgat Fel';
$TEXT['MULTIPLE_MENUS'] = 'Többszint-?-¦ menü';
$TEXT['MULTISELECT'] = 'Több választásos';
$TEXT['NAME'] = 'Név';
$TEXT['NEED_CURRENT_PASSWORD'] = 'erősítse meg a jelenlegi jelszóval';
$TEXT['NEED_TO_LOGIN'] = 'Vissza a belépéshez';
$TEXT['NEW_PASSWORD'] = 'ª Jelszó';
$TEXT['NEW_WINDOW'] = 'ª ablak';
$TEXT['NEXT'] = 'Követkeç';
$TEXT['NEXT_PAGE'] = 'Követkeàoldal';
$TEXT['NO'] = 'Nem';
$TEXT['NONE'] = 'Egyik sem';
$TEXT['NONE_FOUND'] = 'Nem található';
$TEXT['NOT_FOUND'] = 'Nem található';
$TEXT['NOT_INSTALLED'] = 'nincs telepítve';
$TEXT['NO_RESULTS'] = 'Nincs eredmény';
$TEXT['OF'] = 'összesen:';
$TEXT['OLDWBCE'] = '<b style="color:red">Elérhető a WBCE CMS új verziója, frissítsen erre: </b>';
$TEXT['ON'] = 'Be';
$TEXT['OPEN'] = 'Megnyitás';
$TEXT['OPTION'] = 'Opciók';
$TEXT['OTHERS'] = 'Egyebek';
$TEXT['OUT_OF'] = 'Túl';
$TEXT['PAGE'] = 'Lap';
$TEXT['PAGES_DIRECTORY'] = 'Lap könyvtár';
$TEXT['PAGES_PERMISSIONS'] = 'Oldaljogosultságok';
$TEXT['PAGE_EXTENSION'] = 'Lap kiterjesztés';
$TEXT['PAGE_LANGUAGES'] = 'Lap nyelv';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Lap szint limit';
$TEXT['PAGE_SPACER'] = 'Lap filenév elválasztó';
$TEXT['PAGE_TITLE'] = 'Lap cím';
$TEXT['PAGE_TRASH'] = 'Lap kuka';
$TEXT['PARENT'] = 'Almenüje ennek';
$TEXT['PASSWORD'] = 'Jelszó';
$TEXT['PATH'] = '´vonal';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP hibajelentési szint';
$TEXT['PLEASE_LOGIN'] = 'Kérem lépjen be';
$TEXT['PLEASE_SELECT'] = 'Kérem válasszon';
$TEXT['POST'] = 'Cikk';
$TEXT['POSTS_PER_PAGE'] = 'ºenetek laponként';
$TEXT['POST_FOOTER'] = 'ºenet lábléc';
$TEXT['POST_HEADER'] = 'ºenet fejbléc';
$TEXT['PREVIOUS'] = 'El-?-?ç';
$TEXT['PREVIOUS_PAGE'] = 'El-?-?àoldal';
$TEXT['PRIVATE'] = 'Privát';
$TEXT['PUBLIC'] = 'Publikus';
$TEXT['PUBL_END_DATE'] = 'Záró dátum';
$TEXT['PUBL_START_DATE'] = 'Kezdàdátum';
$TEXT['READ'] = 'Olrás';
$TEXT['READ_MORE'] = '</br>Tovább...</br>';
$TEXT['REDIRECT_AFTER'] = '´irányítás';
$TEXT['REGISTERED'] = 'Regisztrálva';
$TEXT['RELOAD'] = 'ªratöltés';
$TEXT['RELOAD_PAGE'] = 'Oldal újratöltése';
$TEXT['RENAME'] = '´nevez';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Tiltott fájltípusok';
$TEXT['REQUIRED'] = 'Kötelezç';
$TEXT['REQUIREMENT'] = 'Követelemény';
$TEXT['RESET'] = 'Visszavon';
$TEXT['RESIZE'] = 'ªra méretez';
$TEXT['RESTORE'] = 'Visszaállítás';
$TEXT['RETYPE_NEW_PASSWORD'] = 'ª Jelszó mégegyszer';
$TEXT['RETYPE_PASSWORD'] = 'Jelszó mégegyszer';
$TEXT['SAME_WINDOW'] = 'Azonos Ablak';
$TEXT['SAVE'] = 'Mentés';
$TEXT['SEARCH'] = 'Keresés';
$TEXT['SEARCHING'] = 'Keresés...';
$TEXT['SECTION'] = 'Szakasz';
$TEXT['SECTION_BLOCKS'] = 'Szakaszok';
$TEXT['SEC_ANCHOR'] = 'Szekció-Horgony szöveg';
$TEXT['SEND_DETAILS'] = 'Jelszó elküldése';
$TEXT['SERVER_EMAIL'] = 'Portál E-mail címe';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Szerver Operációs Rendszer';
$TEXT['SESSION_IDENTIFIER'] = 'Session Azonosító';
$TEXT['SETTINGS'] = 'Beállítás';
$TEXT['SHORT'] = 'Rövid';
$TEXT['SHOW'] = 'Mutat';
$TEXT['SHOW_ADVANCED'] = 'Speciális beállítások mutatása';
$TEXT['SIGNUP'] = 'Regisztrálás...';
$TEXT['SIZE'] = 'Méret';
$TEXT['SMART_LOGIN'] = 'Okos bejelentkezés';
$TEXT['START'] = 'Kezdés';
$TEXT['SUBJECT'] = 'Tárgy';
$TEXT['SUBMISSION_ID'] = 'Beküldés azonosító';
$TEXT['SUBMITTED'] = 'Elküldve';
$TEXT['SUCCESS'] = 'Sikeres';
$TEXT['SYSTEM_DEFAULT'] = 'Rendszer alapértelmezett';
$TEXT['SYSTEM_PERMISSIONS'] = 'Rendszer engedélyek';
$TEXT['TABLE_PREFIX'] = 'Tábla el-?-?ag';
$TEXT['TARGET'] = 'Cél';
$TEXT['TARGET_FOLDER'] = 'Cél könyvtár';
$TEXT['TEMPLATE'] = 'Weboldal Sablon';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Sablon jogosultságok';
$TEXT['TEXT'] = 'Szöveg';
$TEXT['TEXTAREA'] = 'Szövegterület';
$TEXT['THEME'] = 'Admin Téma';
$TEXT['TIME'] = 'Idç';
$TEXT['TIMEZONE'] = 'Id-?-?óna';
$TEXT['TIME_FORMAT'] = 'Idàformátum';
$TEXT['COLOR_MODE_CVD'] = 'Vörös-zöld színtévesztés';
$TEXT['VISIBILITY_ICONS'] = 'Oldalfa ikonjai';
$TEXT['TITLE'] = 'Cím';
$TEXT['TO'] = 'Címzett';
$TEXT['TOP_FRAME'] = 'FelsàKeret';
$TEXT['TRASH_EMPTIED'] = 'Kuka kiürítve';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Itt szerkesztheted a CSS definíciókat.';
$TEXT['TYPE'] = 'Típus';
$TEXT['UNINSTALL'] = 'Eltávolít';
$TEXT['UNKNOWN'] = 'Ismeretlen';
$TEXT['UNLIMITED'] = 'Végtelen';
$TEXT['UP'] = 'Fel';
$TEXT['UPGRADE'] = 'Frissítés';
$TEXT['UPLOAD_FILES'] = 'Fájl feltöltés';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Felhasználó';
$TEXT['USERNAME'] = 'Felhasználónév';
$TEXT['USERS_DELETED'] = 'A felhasználó töröltként van jelölve';
$TEXT['VERIFICATION'] = 'Ellenörzés';
$TEXT['VERSION'] = 'Verzió';
$TEXT['VIEW'] = 'Nézet';
$TEXT['VIEW_DETAILS'] = 'Infót megnéz';
$TEXT['VISIBILITY'] = 'Megjelenés';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Küldàemail';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Küldàszemély';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Kérlek add meg az alapértelmezett "Küldàemail" címet és a "Küldàszemély" mez-?-?. Ajánlott az alábbi fosználata: <strong>admin@tedomained.hu</strong>. Némely szolgáltató (e.g. <em>mail.com</em>) Visszautasíthatja a leveleket az olyan küldàcímt-?-? mint <@mail.com</em> ez azért van hogy megakadályozzák a SPAM küldést.<br /><br />Az alapértelmezett értékek csak akkor érvényesek,ha nincs más megadva aker-ben.';
$TEXT['WBMAILER_FUNCTION'] = 'Mail Rutin';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Azonosítás';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP Host';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP Jelszó';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP felhasználónév';
$TEXT['WEBSITE_DESCRIPTION'] = 'Weblap leírás';
$TEXT['WEBSITE_FOOTER'] = 'Weblap lábléc';
$TEXT['WEBSITE_HEADER'] = 'Weblap fejléc';
$TEXT['WEBSITE_KEYWORDS'] = 'Weblap kulcsszavak';
$TEXT['WEBSITE_TITLE'] = 'Weblap Cím';
$TEXT['WELCOME_BACK'] = '¤v';
$TEXT['WIDTH'] = 'Szélesség';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Mindenki által írható file jogok';
$TEXT['WRITE'] = 'g';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG Szerkesztç';
$TEXT['YES'] = 'Igen';
$TEXT['SELECT_ALL'] = 'összes kijelölése';
$TEXT['DESELECT_ALL'] = 'kijelölés törlése';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Kiegészítàkövetelmények nem megfelel-?-?k';
$HEADING['ADD_CHILD_PAGE'] = 'Aloldal hozzáadása';
$HEADING['ADD_GROUP'] = 'Csoport módosítása';
$HEADING['ADD_PAGE'] = 'Lap hozzáadása';
$HEADING['ADD_USER'] = 'Felhasználó hozzáadása';
$HEADING['ADMINISTRATION_TOOLS'] = 'Adminisztrációs eszközök';
$HEADING['CREATE_FOLDER'] = 'ª könyvtár';
$HEADING['DEFAULT_SETTINGS'] = 'Alapértelmezett Beállítások';
$HEADING['GENERAL_SETTINGS'] = '¬talános beállítások';
$HEADING['INSTALL_LANGUAGE'] = 'Nyelv telepítés';
$HEADING['INSTALL_MODULE'] = 'Modul telepítés';
$HEADING['INSTALL_TEMPLATE'] = 'Sablon telepítés';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Nyelvi fájlok kézi futtatása';
$HEADING['INVOKE_MODULE_FILES'] = 'Modul fájlok végrehajtása manuálisan';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Sablonfájlok kézi futtatása';
$HEADING['LANGUAGE_DETAILS'] = 'Nyelv Infó';
$HEADING['MANAGE_SECTIONS'] = 'Szakaszok kezelése';
$HEADING['MODIFY_GROUP'] = 'Csoport módosítása';
$HEADING['MODIFY_INTRO_PAGE'] = 'Bevezetàlap módosítása';
$HEADING['MODIFY_PAGE'] = 'Lap módosítása';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Lap beállításainak módosítása';
$HEADING['MODIFY_USER'] = 'Felhasználó módosítása';
$HEADING['MODULE_DETAILS'] = 'Modul infó';
$HEADING['MY_SETTINGS'] = 'Beállítások';
$HEADING['SEO_SETTINGS'] = 'SEO beállítások';
$HEADING['SERVER_SETTINGS'] = 'Szerver beállítások';
$HEADING['TEMPLATE_DETAILS'] = 'Sablon infó';
$HEADING['UNINSTALL_LANGUAGE'] = 'Nyelv eltávolítás';
$HEADING['UNINSTALL_MODULE'] = 'Modul eltávolítás';
$HEADING['UNINSTALL_TEMPLATE'] = 'Sablon eltávolítás';
$HEADING['UPLOAD_FILES'] = 'Fájl(ok) feltöltése';
$HEADING['WBMAILER_SETTINGS'] = 'LevelezàBeállítások';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>FIGYELEM:</b> az alábbi levelezési beállításokat jelenleg felülírják a <code>[WB_PATH]/include/PHPMailer/config_mail.php</code> fájl beállításai.<br />Az alábbi beállítások használatához ki kell kapcsolnia a tömböt abban a fájlban.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Hiba a bővítmény adatainak frissítésekor.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'A nyelvek újratöltve';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Az FTP-n feltöltött modulok (nem ajánlott) <code>install</code>, <code>upgrade</code> és <code>uninstall</code> függvényei nem futnak le automatikusan. Ezek a modulok hibásan működhetnek vagy nem távolíthatók el rendesen.<br /><br />Az FTP-n feltöltött modulok függvényeit alább kézzel futtathatja.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Figyelem: a meglévő modulbejegyzések elvesznek az adatbázisból. Csak FTP-n feltöltött modulokkal kapcsolatos gondok esetén használja.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'A modulok újratöltve';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Újabb fájlok felülírása';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'A bővítmény telepítése sikertelen. A rendszere nem teljesíti a követelményeit. Javítsa az alább összefoglalt problémákat.';
$MESSAGE['ADDON_RELOAD'] = 'Az adatbázis frissítése a bővítményfájlok adataival (pl. FTP-feltöltés után).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'A sablonok újratöltve';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Itt nincs elegendàjogosultságod!';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Sajnáljuk, de a jelszót nem lehet egy órán belül többször újrakérni';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Az E-mail küldés problémába ütközött, kérem vegye fel a kapcsolatot az adminisztrátorral';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Az ® által megadott E-mail cím nem talalható adatbázisunkban';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Ennek a fióknak a jelszava itt nem állítható vissza. Forduljon a rendszergazdához.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Kérem írja be az E-mail címét';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Felhasználónevét és jelszavát elküldtük e-mail címére';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Sajnos nincs megjeleníthetàtartalom';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Sajnáljuk, de a megjelenítéshez nincs jogosultsága!';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'A cél könyvtár nem írható';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Nem lehet eltávolítani';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'A rendszermodulok nem távolíthatók el!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Nem lehet eltávoltítani! A file használatban van.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> nem távolítható el, mert még %d oldalon használatban van:',
    'other' => '{{type}} <b>{{type_name}}</b> nem távolítható el, mert még %d oldalon használatban van:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Nem lehet eltávolítani ezt a sablont: <b>{{name}}</b>, mert ez az alapértelmezett!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'A <b>{{name}}</b> sablon nem távolítható el, mert ez az alapértelmezett adminfelület-téma!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'A feltöltött file csak ilyen formátumú lehet:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'A feltöltött file-ok csak a következàformátumuak lehetnek:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Kérem térjen vissza és töltsön ki minden mez-?-?';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'A modul nincs megfelelően telepítve!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nincs telpítve';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Kérem várjon, ez eltarthat egy ideig.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Kérem térjen vissza kés-?-?b!';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Biztonsági szabálysértés! Hozzáférés megtagadva!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Eltávolítás sikeres';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'A Weboldal Karbantartás Alatt';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Ennek a csoportnak még vannak tagjai.';
$MESSAGE['GROUPS_ADDED'] = 'Csoport sikeresen hozzáadva';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Biztos, hogy törölni akarja a kijelölt csoportot? (Minden felhasználója törl-?-?ik)';
$MESSAGE['GROUPS_DELETED'] = 'Csoport törölve';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = '²es a csoportnév';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Csoport név már létezik';
$MESSAGE['GROUPS_SAVED'] = 'Csoport elmentve';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Hibás felhasználónév vagy jelszó';
$MESSAGE['LOGIN_BLOCKED'] = 'Túl sok sikertelen bejelentkezési kísérlet miatt ideiglenesen letiltottuk. Próbálja meg később.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Túl sok bejelentkezési kísérlet';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Adja meg alább felhasználónevét és jelszavát';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Adjon meg egy jelszót';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Adjon meg felhasználónevet';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Nem sikerült átnevezni';
$MESSAGE['MEDIA_DELETED_FILE'] = 'File törölve';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'A megadott mappa nem létezik vagy nem engedélyezett.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Ilyen nev-?-¦ könyvtár már létezik';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'nem sikerült létrehozni a könyvtárat';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Ilyen nev-?-¦ file már létezik';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Nem található semmilyen média file az aktuális könyvtárban';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'A megadott ellenörzàkód (vagy más néven Captcha) hibás.';
$MESSAGE['PAGES_ADDED'] = 'Lap sikeresen hozzáadva';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Kérem adjon meg menü nevet';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Kérem adjon meg Lap címet';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Nem lehet létrehozni az access filet a /pages könyvtárban (nem megfelelàjogosultságok)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Nem lehet törölni az access filet a /pages könyvtárban (nem megfelelàjogosultságok)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Hiba a Lap átrendezés közben';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Biztos, hogy törölni akarja az adott lapot? (és az összes al lapját)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Nincs joga módosítani ezt a lapot';
$MESSAGE['PAGES_INTRO_LINK'] = 'Kattintson ide az BevezetàLap módosításához';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Nem lehet létrehozni /pages/intro.php file-t (nincs megfelelàjogosultság)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Bevezetàlap sikeresen elmentve';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Utoljára módosította:';
$MESSAGE['PAGES_NOT_FOUND'] = 'Lap nem található';
$MESSAGE['PAGES_NOT_SAVED'] = 'Hiba a lap mentése közben';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Ilyen lap már létezik';
$MESSAGE['PAGES_REORDERED'] = 'Lap sikeresen átrendezve';
$MESSAGE['PAGES_SAVED'] = 'Lap sikeresen elmentve';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Lap beállítások elmentve';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Szakasz tulajdonságok elmentve';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'A jelenlegi jelszó hibás';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Sikeres mentés';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Érvénytelen karakterek a jelszóban';
$MESSAGE['PREFERENCES_LOCKED'] = 'Ennek a fióknak az adatait csak a rendszergazda módosíthatja.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'A jelszó sikeresen megváltozott';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'A rekord módosítása nem sikerült.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'A rekord frissítve.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Az új rekord hozzáadva.';
$MESSAGE['SESSION_EXPIRED'] = 'A munkamenete lejárt. Töltse újra az oldalt és jelentkezzen be újra – a nem mentett módosítások elvesznek.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'A munkamenete lejárt – az utolsó művelet nem történt meg, semmi sem lett mentve. Töltse újra az oldalt és jelentkezzen be újra.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'A munkamenete %s múlva lejár. Mentse a módosításokat vagy hosszabbítsa meg a munkamenetet.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Az oldal túl sokáig volt nyitva és a biztonsági kulcsa lejárt – az utolsó művelet nem történt meg. Töltse újra az oldalt és próbálja újra.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'még %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d-val több';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Ez az érték érvénytelen';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Figyelmeztetés: A nem mentett változások elvesznek';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Ez a mező kötelező';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Az 587-es port a STARTTLS-hez, a 465-ös az SSL/TLS-hez tartozik. Válassza a megfelelő titkosítást vagy portot.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Ez helykitöltő cím (example.com, .test, .invalid …): nem lehet róla e-mailt küldeni vagy fogadni.';
$MESSAGE['SETTINGS_SAVED'] = 'Beállítások sikeresen elmentve';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'A konfigurációs file nem nyitható meg';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Nem lehetséges a konfigurációs file írása';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Figyelmeztetés: Ez csak tesztkörnyezetben javasolt';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Hello {LOGIN_DISPLAY_NAME},

This mail was sent because the forgot password function has been applied to your account.

Your new {LOGIN_WEBSITE_TITLE} login details are:

Loginname: {LOGIN_NAME}
Password: {LOGIN_PASSWORD}

Your password has been reset to the one above.
This means that your old password will no longer work anymore!
If you\'ve got any questions or problems within the new login-data
you should contact the website-team or the admin of {LOGIN_WEBSITE_TITLE}.
Please remember to clean you browser-cache before using the new one to avoid unexpected fails.

------------------------------------
This message was automatic generated';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Bejelentkezési adatai...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'E-mail címet meg kell adnia';
$MESSAGE['START_CURRENT_USER'] = 'Bejelentkezve mint:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Figyelmeztetés! A telepítési könyvtár még nem lett törölve!';
$MESSAGE['START_VAR_EXPOSED'] = 'A var/ mappa (naplók, mentések, gyorsítótár) a weben keresztül olvasható.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'A var/.htaccess megvan, de a webszerver nem alkalmazza.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'A var/.htaccess hiányzik és nem sikerült létrehozni — töltse fel, vagy tegye írhatóvá a var/ mappát.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Zárja le a var/ mappát a webszerver beállításaiban:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Nem fér hozzá a szerver beállításaihoz? Küldje el ezeket a sorokat a tárhelyszolgáltatónak.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'A feltöltött SVG, HTML és XML fájlok nincsenek védve.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'A böngészőben közvetlenül megnyitva egy ilyen fájl az Ön jogosultságaival futtathat szkriptet. A webszerver nem alkalmazza a media/.htaccess fájlt: a Content-Security-Policy (sandbox) és X-Content-Type-Options (nosniff) fejlécek nem érkeznek meg. Adja hozzá őket a webszerver beállításaiban:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Az integritás-ellenőrzés sikertelen, forduljon a rendszergazdához vagy a WBCE fórumhoz';
$MESSAGE['START_WB_URL_SLASH'] = 'Távolítsa el a záró perjelet a WB_URL értékéből a config.php fájlban!';
$MESSAGE['START_WELCOME_MESSAGE'] = '¤v a WBCE CMS Admin felületén';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Figyelem: A sablon megváltoztatását a beállításokban teheti meg';
$MESSAGE['TESTMAIL_SUCCESS'] = 'A levelezőszerver elfogadta a teszt e-mailt a <code>%s</code> címre. Ellenőrizze a postafiókot: csak az oda megérkező levél bizonyítja, hogy minden működik.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'A <code>%s</code> címre küldött teszt e-mailt átadtuk a szerver mail funkciójának (PHP mail). Hogy kézbesül-e, csak a postafiók mutatja.';
$MESSAGE['TESTMAIL_REASON'] = 'Ok: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'A teszt e-mail címzettje: %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'A teszt e-mailt nem sikerült elküldeni a <code>%s</code> címre.<br />Ellenőrizze a beállításokat és próbálja újra.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'A levelezőszerver nem válaszol. Ellenőrizze a titkosítást és a portot (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'A fájlok feltöltve';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'A fájl meghaladja a php.ini upload_max_filesize értékét';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'A fájl meghaladja a HTML űrlapon megadott MAX_FILE_SIZE értéket';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'A fájl csak részben töltődött fel';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Nem töltődött fel fájl';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Hiányzik egy ideiglenes mappa';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'A fájlt nem sikerült lemezre írni';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'A feltöltést egy bővítmény megállította';
$MESSAGE['USERS_ADDED'] = 'Felhasználó sikeresen hozzáadva';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Figyelem: A jelszót itt csak annak megváltoztatásakor kell megadni';
$MESSAGE['USERS_DELETED'] = 'Felhasználó törölve';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Sajnos a megadott E-mail címet már használatban van';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Az E-mail cím nem valós';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Csoport nincs kiválasztva';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'A beírt jelszó nem eggyezik';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'A beírt jelszó túl rövid';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'A megadott jelszó túl hosszú (legfeljebb 72 karakter)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Ezt a megjelenített nevet már másik fiók használja';
$MESSAGE['USERS_SAVED'] = 'Felhasználó sikeresen mentve';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'A megadott felhasználónév már foglalt';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'A megadott felhasználónév túl rövid';
$MESSAGE['INVALID_SESSION_NAME'] = 'A megadott munkamenet-azonosító érvénytelen karaktereket tartalmaz. Csak kisbetűk, számok és kötőjel engedélyezett.';


$OVERVIEW['ADMINTOOLS'] = 'WBCE CMS adminisztrációs eszközök...';
$OVERVIEW['GROUPS'] = 'Csoportok és azok rendszer jogainak kezelése...';
$OVERVIEW['HELP'] = 'Kérdésed van? itt találsz választ...  (Angol)';
$OVERVIEW['LANGUAGES'] = 'WBCE CMS nyelvi beállítások...';
$OVERVIEW['MEDIA'] = 'A "media" könyvtárban tárolt fileok kezelése...';
$OVERVIEW['MODULES'] = 'WBCE CMS modulok kezelése...';
$OVERVIEW['PAGES'] = 'A Portál Weblapjainak kezelése...';
$OVERVIEW['PREFERENCES'] = 'Beállítások megváltoztatása mint: email, jelszó, stb... ';
$OVERVIEW['SETTINGS'] = 'A rendszer globális beállítása...';
$OVERVIEW['START'] = 'Admin áttekintés';
$OVERVIEW['TEMPLATES'] = 'A Honlap megjelenésének változtatása Sablonokkal...';
$OVERVIEW['USERS'] = 'Felhasználók bejelentkezési engedélyei...';
$OVERVIEW['VIEW'] = 'A kész Portál megtekintése új ablakban...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Észlelve: %s „%s”.';
$SIGNAL['ADDON_STAGED']          = '%s „%s”: feltöltve — telepítésre kész.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s”: eltávolítva és a várakozó területre helyezve.';
$SIGNAL['ADDON_DELETED']         = '%s „%s”: véglegesen törölve.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Nem sikerült véglegesen törölni: %s „%s” — ellenőrizze a jogosultságokat.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s”: aktiválva.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s”: deaktiválva.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s”: az archívum kicsomagolva.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s”: a kicsomagolás sikertelen.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'A CodeVet letiltotta: %s „%s” nem engedélyezett kódot tartalmaz, ezért nem került be.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet észrevétel: %s „%s”: megjelölve, de nem letiltva — ellenőrizze a forráskódot.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s”: letöltve.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s”: a letöltés sikertelen.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s”: a követelmény teljesül.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s”: a követelmény nem teljesül — a telepítés megszakítva.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s”: telepítve.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s”: frissítve.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s”: adatbázishiba történt.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s”: a szkript lefutott.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s”: nem található szkript (kihagyva).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s”: a szkript hibát jelzett.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s”: eltávolítva a lemezről.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s”: újratöltve a lemezről.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Nem távolítható el: %s „%s” — még használatban van.';
$SIGNAL['ADDON_IS_CORE']         = 'Nem távolítható el: %s „%s” — rendszerösszetevő.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Nem távolítható el: %s „%s” — jelenleg ez az alapértelmezett.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Nem írható: %s „%s” — ellenőrizze a mappa jogosultságait.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s”: már az aktuális verzió.';
$SIGNAL['ADDON_TYPE_module']      = 'modul';
$SIGNAL['ADDON_TYPE_template']    = 'sablon';
$SIGNAL['ADDON_TYPE_language']    = 'nyelv';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s”: naprakész.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s”: nem található.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s”: az info.php hiányzik vagy érvénytelen.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Feltöltési hiba: „%s”, a részletek lent.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Feltöltési hiba: „%s” meghaladja a szerver méretkorlátját.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Feltöltési hiba: „%s” meghaladja az űrlap méretkorlátját.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Feltöltési hiba: „%s” csak részben töltődött fel.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Feltöltési hiba: nem választott fájlt.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Feltöltési hiba: hiányzik a szerver ideiglenes mappája.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Feltöltési hiba: „%s” nem írható a lemezre.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Feltöltési hiba: egy PHP bővítmény megállította „%s” feltöltését.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Feltöltési hiba: ismeretlen hiba, fájl: „%s”.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'A `%s` mappa és teljes tartalma eltávolítva.';
$SIGNAL['RM_FILE_OK']                = 'A `%s` fájl eltávolítva.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'A `%s` útvonal nem létezik.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'A `%s` mappa létezik, de nem olvasható.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Nem sikerült eltávolítani: `%s` (jogosultság, zárolt fájl vagy más hiba).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Hozzáférés megtagadva: `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Nem sikerült eltávolítani a `%s` mappát vagy egy benne lévő fájlt.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'A weboldal neve. A böngészőfülön és a keresési találatokban jelenik meg, ha egy oldalnak nincs saját címe.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Alapértelmezett <meta:description> a saját leírás nélküli oldalakhoz. A keresők gyakran a találat alatt jelenítik meg.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Alapértelmezett kulcsszavak <meta:keywords>, vesszővel elválasztva. A nagy keresők már alig használják.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Szöveg vagy HTML, amelyet a sablon a fejlécben jelenít meg, pl. jelmondat. Hogy megjelenik-e és hol, a sablontól függ.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Szöveg vagy HTML a sablon láblécéhez, pl. szerzői jog vagy impresszum-hivatkozás. Hogy megjelenik-e és hol, a sablontól függ.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Bekapcsolva a törölt oldalak töröltként jelölve az oldalfában maradnak és visszaállíthatók. Kikapcsolva a törlés azonnal végleges.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'A domain megnyitásakor először külön belépőoldalt (intro) mutat a kezdőoldal előtt. Kikapcsolva sem látogatók, sem keresők nem érik el.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Minden felhasználó saját mappát kap a médiatárban és csak azt látja. A rendszergazdák továbbra is mindent látnak.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Milyen mélyen ágyazhatók egymásba az oldalak. 1 esetén csak felső szintű oldalak vannak.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Bekapcsolva minden oldalhoz nyelv adható a beállításaiban.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Az oldalak a sablon valamelyik menüjéhez rendelhetők, pl. fő- vagy láblécmenü. A sablonnak egynél több menüt kell kínálnia.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Több szakasz (modul) hozzáadását, eltávolítását és sorrendjük módosítását teszi lehetővé. Kikapcsolva minden oldal megtartja a szakaszait.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'A szakaszok a sablon egy területéhez rendelhetők, pl. „Tartalom” vagy „Oldalsáv”. A sablonnak egynél több blokkot kell kínálnia.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Bekapcsolva a domain megnyitása az első oldal címére irányít át. Kikapcsolva az első oldal közvetlenül a domain alatt jelenik meg.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'A látogatók bejelentkezhetnek a weboldalon, pl. privát vagy csak regisztráltaknak látható oldalakhoz.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'A magukat regisztrálók csoportja. A „Letiltva” kikapcsolja az önregisztrációt. (A rendszergazdák csoportja nem választható.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'A weboldal bejelentkező űrlapja minden híváskor véletlen mezőneveket kap. Ez nehezíti az automatikus kísérleteket és kitöltést. Az admin bejelentkezést nem érinti.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Mentés után ennyi ideig látszik az üzenet a visszalépés előtt, ezredmásodpercben. 0: azonnal, -1: nincs automatikus átirányítás (vissza gomb).';
$HINT['SETTINGS_SEARCH']                     = 'Ki használhatja a weboldal keresőjét. A többi beállítás a WBCE Search eszközben található.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'A weboldal és az adminfelület alapértelmezett nyelve. A felhasználók a beállításaikban sajátot választhatnak.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'A dátumok és időpontok időzónája. A felhasználók a beállításaikban sajátot választhatnak.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Ez egy korábbi verzióból származó rögzített eltolás, nyári időszámítás nélkül. Válassza ki a tényleges időzónát (pl. Europe/Budapest).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'A dátumok formátuma, amíg a felhasználó nem választ sajátot.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Az időpontok formátuma, amíg a felhasználó nem választ sajátot.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'A weboldal sablonja. Egyes oldalak a beállításaikban mást is használhatnak.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Az adminisztrációs felület sablonja.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'A szöveges szakaszok szerkesztője. A „Nincs” egyszerű HTML szövegmezőt mutat.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'A kimenet karakterkódolása. Az UTF-8 minden nyelvet lefed; a módosítás nem konvertálja a meglévő tartalmat.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Mely PHP hibák és figyelmeztetések jelenjenek meg az oldalon. Nyilvános weboldalon el kell rejteni őket (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'A munkamenet-süti neve. Csak kisbetű, szám, aláhúzás és kötőjel. Módosítása minden felhasználót kijelentkeztet.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'A szakaszhorgonyok előtagja, pl. a „wbce_” eredménye „#wbce_12”. Üresen hagyva nincs horgony.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Ez a karakter helyettesíti a szóközöket az új oldalak címében, pl. „-”: „Rólunk szól” → „rolunk-szol”.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Az oldalfájlok mappája, pl. „/pages”. Módosításkor a meglévő oldalak nem kerülnek át.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'A feltöltött fájlok mappája, pl. „/media”. Módosításkor a meglévő fájlok nem kerülnek át.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Az oldalfájlok kiterjesztése, általában „.php”. Csak az új oldalakra érvényes.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'A webszerver operációs rendszere. A Windows nem ismer Unix fájljogosultságokat, ezért azok a mezők rejtve maradnak.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'A médiatárba fel nem tölthető kiterjesztések, vesszővel elválasztva. A „ph.*?” minták több kiterjesztést fednek le.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'A WBCE által az új fájloknak adott jogosultságok.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'A WBCE által az új mappáknak adott jogosultságok.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Minden rendszerlevél feladója. Lehetőleg valódi postafiók a saját domainen, különben könnyen spambe kerülnek a levelek.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'A címzett által feladóként látott név.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = 'A „PHP MAIL” a szerver mail funkcióját használja. Az „SMTP” saját levelezőszerveren küld, és általában megbízhatóbban célba ér.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'A levelezőszerver címe, pl. „smtp.example.com”.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'A levelezőszerver portja, általában 587 (STARTTLS) vagy 465 (SSL/TLS); a titkosítás választása kitölti. Üresen az alapértelmezett.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'A levelezőszerverrel való kapcsolat titkosítása. A porthoz kell illeszkednie.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Kapcsolja be, ha a levelezőszerver bejelentkezést kér. Ez szinte mindig így van.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'A levelezőszerver felhasználóneve, általában a teljes e-mail cím.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'A levelezőszerver jelszava. Hagyja üresen a tárolt megtartásához.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Mindenki számára látható';
$HINT['VISIBILITY_HIDDEN']                    = 'Minden menüből elrejtve';
$HINT['VISIBILITY_PRIVATE']                   = 'Csak jogosultsággal látható és elérhető';
$HINT['VISIBILITY_REGISTERED']                = 'A menükben mindenkinek látszik, a hozzáféréshez jogosultság kell';
$HINT['VISIBILITY_NONE']                      = 'Sem nem látható, sem nem elérhető';
$HINT['COLOR_MODE_CVD']                       = 'Vörös-zöld színtévesztés esetén is megkülönböztethető színeket használ';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Alapértelmezés mindenkinek. Az „Adataim” alatt mindenki választhat saját ikonokat és színeket.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Ezzel jelentkezik be. Csak rendszergazda módosíthatja.';
