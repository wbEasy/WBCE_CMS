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
$language_code     = 'HR';
$language_name     = 'Croatian';
$native_name       = 'Hrvatski';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Vedran Presecki';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Pristup';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Dodaci';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Nalazite se ovdje: ';
$MENU['FORGOT'] = 'Dobivanje detalja lozinke';
$MENU['GROUP'] = 'Grupa';
$MENU['GROUPS'] = 'Grupe';
$MENU['HELP'] = 'Pomoæ';
$MENU['LANGUAGES'] = 'Jezici';
$MENU['LOGIN'] = 'Logiranje';
$MENU['LOGOUT'] = 'Odlogiranje';
$MENU['MEDIA'] = 'Mediji';
$MENU['MODULES'] = 'Moduli';
$MENU['PAGES'] = 'Stranice';
$MENU['PREFERENCES'] = 'Podešavanja';
$MENU['SETTINGS'] = 'Postavke';
$MENU['START'] = 'Početak';
$MENU['TEMPLATES'] = 'Predlošci';
$MENU['USERS'] = 'Korisnici';
$MENU['VIEW'] = 'Pogled';


$TEXT['ACTIONS'] = 'Akcije';
$TEXT['ACTIVE'] = 'Aktivan';
$TEXT['ADD'] = 'Dodaj';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Dodaj sekciju';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administracija';
$TEXT['ADMINISTRATION_TOOL'] = 'Administracijski alati';
$TEXT['ADMINISTRATORS'] = 'Administratori';
$TEXT['ADVANCED'] = 'Napredno';
$TEXT['ALLOWED_VIEWERS'] = 'Dopušteni promatraèi';
$TEXT['ANCHOR'] = 'Sidro';
$TEXT['APP_NAME'] = 'Ime aplikacije';
$TEXT['ARE_YOU_SURE'] = 'Jeste li sigurni?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Nazad';
$TEXT['BACKEND'] = 'Administracija';
$TEXT['BACKUP'] = 'Sigurnosna kopija';
$TEXT['BASIC'] = 'Osnovno';
$TEXT['BLOCK'] = 'Blokiraj';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Slanje probne e-pošte…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Provjeri postavke e-pošte';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Otkaži';
$TEXT['CAP_EDIT_CSS'] = 'Uredi CSS';
$TEXT['CHANGE'] = 'Izmjeni';
$TEXT['CHANGES'] = 'Izmjene';
$TEXT['CHANGE_SETTINGS'] = 'Promjeni postavke';
$TEXT['CHARACTERS'] = 'Znakovi';
$TEXT['CHARSET'] = 'Postavka znakova';
$TEXT['CLOSE'] = 'Zatvori';
$TEXT['CODE'] = 'Kod';
$TEXT['CODE_SNIPPET'] = 'Isječak koda';
$TEXT['COLLAPSE'] = 'Kolaps';
$TEXT['COMMENT'] = 'Komentar';
$TEXT['COMMENTS'] = 'Komentari';
$TEXT['CREATE_FOLDER'] = 'napravi direktorij';
$TEXT['CURRENT'] = 'Postojeæi';
$TEXT['CURRENT_PAGE'] = 'Trenutna stranica';
$TEXT['CURRENT_PASSWORD'] = 'Potojeæa lozinka';
$TEXT['CUSTOM'] = 'Korisnièki';
$TEXT['DATABASE'] = 'Baza podataka';
$TEXT['DATE'] = 'Datum';
$TEXT['DATE_FORMAT'] = 'Format datuma';
$TEXT['DEFAULT'] = 'Postojeæi';
$TEXT['DEFAULT_CHARSET'] = 'Poèetna postavka znakova';
$TEXT['DELETE'] = 'Obriši';
$TEXT['DELETED'] = 'Obrisan';
$TEXT['DELETE_DATE'] = 'Datum brisanja';
$TEXT['DESCRIPTION'] = 'Opis';
$TEXT['DESIGNED_FOR'] = 'Dizajniran za';
$TEXT['DIRECTORIES'] = 'direktoriji';
$TEXT['DISABLED'] = 'Onesposobljen';
$TEXT['DISPLAY_NAME'] = 'Prikaži ime';
$TEXT['EMAIL'] = 'E-pošta';
$TEXT['ENABLED'] = 'Omoguæen';
$TEXT['END'] = 'Kraj';
$TEXT['ERROR'] = 'Greška';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Koristi zadano sustava (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Sakrij sve pogreške i obavijesti (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Prikaži sve pogreške i obavijesti (razvoj)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Prikaži pogreške, sakrij obavijesti';
$TEXT['EXECUTE'] = 'Izvrši';
$TEXT['EXPAND'] = 'Proširi';
$TEXT['EXTEND_SESSION'] = 'Produlji sesiju';
$TEXT['EXTENSION'] = 'Nastavak';
$TEXT['FIELD'] = 'Polje';
$TEXT['FILE'] = 'Datoteka';
$TEXT['FILENAME'] = 'Naziv datoteke';
$TEXT['FILES'] = 'Fileovi';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Dopuštanja sitema fileova';
$TEXT['FOLDER'] = 'Direktorij';
$TEXT['FOOTER'] = 'Podnožje';
$TEXT['FORGOTTEN_DETAILS'] = 'Zaboravili ste vaše podatke?';
$TEXT['FORGOT_DETAILS'] = 'Zaboravili ste datelje?';
$TEXT['FROM'] = 'Od';
$TEXT['FRONTEND'] = 'Poèetak-kraj';
$TEXT['FUNCTION'] = 'Funkcija';
$TEXT['GO_TO_NEW_PAGE'] = 'Idi na novu stranicu';
$TEXT['GROUP'] = 'Grupa';
$TEXT['HEADER'] = 'Zaglavlje';
$TEXT['HEADING'] = 'Zaglavlje';
$TEXT['HEADING_ADD_USER'] = 'Dodaj korisnika';
$TEXT['HEADING_MODIFY_USER'] = 'Izmijeni korisnika';
$TEXT['HEADING_CSS_FILE'] = 'Trenutačna datoteka modula: ';
$TEXT['HEIGHT'] = 'Visina';
$TEXT['HIDDEN'] = 'Skriven';
$TEXT['HIDE'] = 'Sakrij';
$TEXT['HIDE_ADVANCED'] = 'Sakrij napredne opcije';
$TEXT['HOME'] = 'Poèetak';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Redirekcija poèetne stranice';
$TEXT['HOME_FOLDER'] = 'Osobna mapa';
$TEXT['HOME_FOLDERS'] = 'Osobne mape';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Slika';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Za instalaciju ili ažuriranje jezika kopirajte jezičnu datoteku (na primjer DE.php) i zastavicu SVG (na primjer DE.svg) u mapu /languages <strong>putem FTP-a</strong>. Zatim kliknite gumb za ponovno učitavanje.';
$TEXT['INLINE'] = 'U liniji';
$TEXT['INSTALL'] = 'Instaliraj';
$TEXT['INSTALLATION'] = 'Instalacija';
$TEXT['INSTALLATION_URL'] = 'Instalacija URL';
$TEXT['INSTALLED'] = 'instalirano';
$TEXT['INTRO'] = 'Uvodna stranica';
$TEXT['INTRO_PAGE'] = 'Intro Stranica';
$TEXT['KEYWORDS'] = 'Kljuène rijeèi';
$TEXT['LANGUAGE'] = 'Jezik';
$TEXT['LENGTH'] = 'Dužina';
$TEXT['LEVEL'] = 'Nivo';
$TEXT['LICENSE'] = 'Licenca';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix baziran';
$TEXT['LIST_OPTIONS'] = 'Lista opcija';
$TEXT['LOGGED_IN'] = 'Logiran';
$TEXT['LOGIN'] = 'Logiranje';
$TEXT['LONG'] = 'Dugo';
$TEXT['LOOP'] = 'Petlja';
$TEXT['MAIN'] = 'Glevni';
$TEXT['MANAGE'] = 'Upravljaj';
$TEXT['MEDIA_DIRECTORY'] = 'Direktorij medije';
$TEXT['MENU'] = 'Meni';
$TEXT['MENU_TITLE'] = 'Naslov menia';
$TEXT['MESSAGE'] = 'Poruka';
$TEXT['MODIFY'] = 'Izmjeni';
$TEXT['MODIFY_CONTENT'] = 'Izmjeni sadržaj';
$TEXT['MODIFY_SETTINGS'] = 'Izmjeni postavke';
$TEXT['MODULE_PERMISSIONS'] = 'Modulske dozvole';
$TEXT['MOVE_DOWN'] = 'Spusti dolje';
$TEXT['MOVE_UP'] = 'Podigni gore';
$TEXT['MULTIPLE_MENUS'] = 'Vešestruki menii';
$TEXT['MULTISELECT'] = 'Višestruki odabir';
$TEXT['NAME'] = 'Ime';
$TEXT['NEED_CURRENT_PASSWORD'] = 'potvrdite trenutačnom lozinkom';
$TEXT['NEED_TO_LOGIN'] = 'Molimo logirajte se?';
$TEXT['NEW_PASSWORD'] = 'Nova lozinka';
$TEXT['NEW_WINDOW'] = 'Novi prozor';
$TEXT['NEXT'] = 'Slijedeæi';
$TEXT['NEXT_PAGE'] = 'Nova stranica';
$TEXT['NO'] = 'Ne';
$TEXT['NONE'] = 'Nijedan';
$TEXT['NONE_FOUND'] = 'Nijedan naðen';
$TEXT['NOT_FOUND'] = 'Nepronaðeno';
$TEXT['NOT_INSTALLED'] = 'nije instalirano';
$TEXT['NO_RESULTS'] = 'Nema rezultata';
$TEXT['OF'] = 'od';
$TEXT['OLDWBCE'] = '<b style="color:red">Dostupna je nova verzija WBCE CMS-a, ažurirajte na </b>';
$TEXT['ON'] = 'Uključeno';
$TEXT['OPEN'] = 'Otvori';
$TEXT['OPTION'] = 'Opcija';
$TEXT['OTHERS'] = 'Drugi';
$TEXT['OUT_OF'] = 'Izvan Of';
$TEXT['PAGE'] = 'Strenica';
$TEXT['PAGES_DIRECTORY'] = 'Direktorij stranica';
$TEXT['PAGES_PERMISSIONS'] = 'Dozvole stranica';
$TEXT['PAGE_EXTENSION'] = 'EKstenzije stranice';
$TEXT['PAGE_LANGUAGES'] = 'Jezici stranice';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Nivo limita stranice';
$TEXT['PAGE_SPACER'] = 'Razmaknica stranica';
$TEXT['PAGE_TITLE'] = 'Naslov stranice';
$TEXT['PAGE_TRASH'] = 'Smeæe stranice';
$TEXT['PARENT'] = 'Vezan';
$TEXT['PASSWORD'] = 'Lozinka';
$TEXT['PATH'] = 'Dio';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP Greška Izvještaj nivoa';
$TEXT['PLEASE_LOGIN'] = 'Prijavite se';
$TEXT['PLEASE_SELECT'] = 'Odaberite';
$TEXT['POST'] = 'Objava';
$TEXT['POSTS_PER_PAGE'] = 'Broj objava po stranici';
$TEXT['POST_FOOTER'] = 'Objavi podnožje';
$TEXT['POST_HEADER'] = 'Objavi zaglavlje';
$TEXT['PREVIOUS'] = 'Prethodni';
$TEXT['PREVIOUS_PAGE'] = 'Prethodna stranica';
$TEXT['PRIVATE'] = 'Privatni';
$TEXT['PUBLIC'] = 'Javni';
$TEXT['PUBL_END_DATE'] = 'Datum završetka';
$TEXT['PUBL_START_DATE'] = 'Datum početka';
$TEXT['READ'] = 'Èitaj';
$TEXT['READ_MORE'] = 'Èitaj više';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Registriran';
$TEXT['RELOAD'] = 'Ponovo uèitavanje';
$TEXT['RELOAD_PAGE'] = 'Ponovno učitaj stranicu';
$TEXT['RENAME'] = 'Preimenuj';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Nedopuštene vrste datoteka';
$TEXT['REQUIRED'] = 'Traženo';
$TEXT['REQUIREMENT'] = 'Zahtjev';
$TEXT['RESET'] = 'Resetiraj';
$TEXT['RESIZE'] = 'Izmjeni velièinu';
$TEXT['RESTORE'] = 'Povrati';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Ponovo otipkaj novu lozinku';
$TEXT['RETYPE_PASSWORD'] = 'Ponovo otipkaj novu lozinku';
$TEXT['SAME_WINDOW'] = 'Isti prozor';
$TEXT['SAVE'] = 'Snimi';
$TEXT['SEARCH'] = 'Traži';
$TEXT['SEARCHING'] = 'Pretraživanje';
$TEXT['SECTION'] = 'Dio';
$TEXT['SECTION_BLOCKS'] = 'Kvadrati sekcije';
$TEXT['SEC_ANCHOR'] = 'Tekst sidra sekcije';
$TEXT['SEND_DETAILS'] = 'Šaljite podatke';
$TEXT['SERVER_EMAIL'] = 'E-pošta poslužitelja';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Serverski operacijski sutav';
$TEXT['SESSION_IDENTIFIER'] = 'Identifikator sesije';
$TEXT['SETTINGS'] = 'Postavke';
$TEXT['SHORT'] = 'Kratko';
$TEXT['SHOW'] = 'Prikaži';
$TEXT['SHOW_ADVANCED'] = 'Prikaži napredne opcije';
$TEXT['SIGNUP'] = 'Upiši se';
$TEXT['SIZE'] = 'Velièina';
$TEXT['SMART_LOGIN'] = 'Inteligentno logiranje';
$TEXT['START'] = 'Start';
$TEXT['SUBJECT'] = 'Subjekt';
$TEXT['SUBMISSION_ID'] = 'Podpristupni ID';
$TEXT['SUBMITTED'] = 'Pristupljen';
$TEXT['SUCCESS'] = 'Uspjeh';
$TEXT['SYSTEM_DEFAULT'] = 'Postojeæi sistem';
$TEXT['SYSTEM_PERMISSIONS'] = 'Sistemske dozvole';
$TEXT['TABLE_PREFIX'] = 'Prefix tablice';
$TEXT['TARGET'] = 'Cilj';
$TEXT['TARGET_FOLDER'] = 'Ciljani direktorij';
$TEXT['TEMPLATE'] = 'Predložak';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Pristup predlošcima';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Podruèje teksta';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Vrijeme';
$TEXT['TIMEZONE'] = 'Vremenska zona';
$TEXT['TIME_FORMAT'] = 'Format vrmena';
$TEXT['COLOR_MODE_CVD'] = 'Crveno-zelena sljepoća za boje';
$TEXT['VISIBILITY_ICONS'] = 'Ikone stabla stranica';
$TEXT['TITLE'] = 'Naslov';
$TEXT['TO'] = 'Za';
$TEXT['TOP_FRAME'] = 'Gornji okvir';
$TEXT['TRASH_EMPTIED'] = 'Smeæe ispražnjeno';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Uredite CSS definicije u polju ispod.';
$TEXT['TYPE'] = 'Tip';
$TEXT['UNINSTALL'] = 'Deinstaliraj';
$TEXT['UNKNOWN'] = 'Nepoznat';
$TEXT['UNLIMITED'] = 'Neogranièen';
$TEXT['UP'] = 'Gore';
$TEXT['UPGRADE'] = 'Nadogradnja';
$TEXT['UPLOAD_FILES'] = 'Nasnimi fajlove)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Korisnik';
$TEXT['USERNAME'] = 'Korisničko ime';
$TEXT['USERS_DELETED'] = 'Korisnik je označen kao izbrisan';
$TEXT['VERIFICATION'] = 'Verifikacija';
$TEXT['VERSION'] = 'VVerzija';
$TEXT['VIEW'] = 'Pogled';
$TEXT['VIEW_DETAILS'] = 'Vidi detalje';
$TEXT['VISIBILITY'] = 'Vidljivost';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Zadana adresa pošiljatelja';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Zadano ime pošiljatelja';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Ispod navedite zadanu adresu „FROM“ i ime pošiljatelja. Preporučuje se adresa poput <strong>admin@vasadomena.hr</strong>. Neki davatelji (npr. <em>mail.com</em>) mogu zbog neželjene pošte odbiti poruke s adresom FROM poput <em>name@mail.com</em> poslane preko stranog poslužitelja.<br /><br />Zadane vrijednosti koriste se samo ako WBCE CMS ne navede druge.';
$TEXT['WBMAILER_FUNCTION'] = 'Način slanja';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP poslužitelj';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP lozinka';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP korisničko ime';
$TEXT['WEBSITE_DESCRIPTION'] = 'Opis web stranice';
$TEXT['WEBSITE_FOOTER'] = 'Podnožje web stranice';
$TEXT['WEBSITE_HEADER'] = 'Zaglavlje web stranice';
$TEXT['WEBSITE_KEYWORDS'] = 'Kljuène rijeèi web stranice';
$TEXT['WEBSITE_TITLE'] = 'Ime web stranice';
$TEXT['WELCOME_BACK'] = 'Dobro došli nazad';
$TEXT['WIDTH'] = 'Širina';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'World-zapisujuæi prisup fileovima';
$TEXT['WRITE'] = 'Piši';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG uređivač';
$TEXT['YES'] = 'Da';
$TEXT['SELECT_ALL'] = 'označi sve';
$TEXT['DESELECT_ALL'] = 'poništi odabir';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Zahtjevi dodatka nisu ispunjeni';
$HEADING['ADD_CHILD_PAGE'] = 'Dodaj podstranicu';
$HEADING['ADD_GROUP'] = 'Dodaj grupu';
$HEADING['ADD_PAGE'] = 'Dodaj stranicu';
$HEADING['ADD_USER'] = 'Dodaj korisnika';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administracijski alati';
$HEADING['CREATE_FOLDER'] = 'napravi direktorij';
$HEADING['DEFAULT_SETTINGS'] = 'Prijašnje postavke';
$HEADING['GENERAL_SETTINGS'] = 'Glavne postavke';
$HEADING['INSTALL_LANGUAGE'] = 'Instaliraj jezik';
$HEADING['INSTALL_MODULE'] = 'Instaliraj module';
$HEADING['INSTALL_TEMPLATE'] = 'Instaliraj predložak';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Ručno pokreni jezične datoteke';
$HEADING['INVOKE_MODULE_FILES'] = 'Ručno pokreni datoteke modula';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Ručno pokreni datoteke predložaka';
$HEADING['LANGUAGE_DETAILS'] = 'Detalji jezika';
$HEADING['MANAGE_SECTIONS'] = 'Upravljaj dijelovima';
$HEADING['MODIFY_GROUP'] = 'Izmjeni grupu';
$HEADING['MODIFY_INTRO_PAGE'] = 'Modificiraj intro stranicu';
$HEADING['MODIFY_PAGE'] = 'Izmjeni stranicu';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Mijenjaj postavke stranice';
$HEADING['MODIFY_USER'] = 'Izmjeni korisnika';
$HEADING['MODULE_DETAILS'] = 'Detalji modula';
$HEADING['MY_SETTINGS'] = 'Moje postavke';
$HEADING['SEO_SETTINGS'] = 'SEO postavke';
$HEADING['SERVER_SETTINGS'] = 'Postavke servera';
$HEADING['TEMPLATE_DETAILS'] = 'Detalji predloška';
$HEADING['UNINSTALL_LANGUAGE'] = 'Deinstaliraj jezik';
$HEADING['UNINSTALL_MODULE'] = 'Deinstaliraj module';
$HEADING['UNINSTALL_TEMPLATE'] = 'Deinstaliraj predložak';
$HEADING['UPLOAD_FILES'] = 'Nasnimi fileove';
$HEADING['WBMAILER_SETTINGS'] = 'Postavke pošte';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>PAŽNJA:</b> donje postavke pošte trenutačno nadjačavaju postavke u datoteci <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Da biste koristili donje postavke, morate isključiti polje u toj datoteci.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Pogreška pri ažuriranju podataka o dodatku.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Jezici su ponovno učitani';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Za module učitane putem FTP-a (ne preporučuje se) funkcije <code>install</code>, <code>upgrade</code> i <code>uninstall</code> ne izvršavaju se automatski. Takvi moduli možda neće raditi ili se neće pravilno deinstalirati.<br /><br />Ispod ih možete pokrenuti ručno.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Upozorenje: postojeći zapisi modula u bazi bit će izgubljeni. Koristite samo kod problema s modulima učitanima putem FTP-a.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moduli su ponovno učitani';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Prepiši novije datoteke';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Instalacija dodatka nije uspjela. Vaš sustav ne ispunjava njegove zahtjeve. Otklonite probleme navedene ispod.';
$MESSAGE['ADDON_RELOAD'] = 'Ažuriraj bazu podacima iz datoteka dodataka (npr. nakon FTP učitavanja).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Predlošci su ponovno učitani';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Nedovoljne privilegije tu';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Nažalost lozinka ne može biti resetirana/izmjenjena više od jednom u jednom satu';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Ne možemo vam emailom poslati lozinku, molimo kontakirajte sistemskog administratora';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Email adresu koju ste unjeli nemamo upisanu u bazi';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Lozinka ovog računa ne može se ovdje ponovno postaviti. Obratite se administratoru.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Unesite svoju email adresu ispod';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Korisničko ime i lozinka poslani su na vašu e-poštu';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Nema aktivnog sadržaja za prikaz';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Nemate dopuštenje za gledanje ove stranice';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Ne može zapisati u ciljani direktorij';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Ne može deinstalirati';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Sistemski moduli ne mogu se deinstalirati!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Ne može deinstalirati: odabrani file je trenutno u upotrebi';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> ne može se deinstalirati jer se još koristi na %d stranici:',
    'other' => '{{type}} <b>{{type_name}}</b> ne može se deinstalirati jer se još koristi na %d stranica:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Predložak <b>{{name}}</b> ne može se deinstalirati jer je zadani predložak!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Predložak <b>{{name}}</b> ne može se deinstalirati jer je zadana tema administracije!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'File koji nasnimavate mora biti slijedeæeg formata:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'File koji nasnimavate mora biti u jednom od slijedeæih formata:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Molimo, vratite se nazad i popunite sva polja';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modul nije pravilno instaliran!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nije instalirano';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Budite strpljivo, ovo može potrajati.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Molimo pokušajte ponovo zaèas...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Povreda sigurnosti! Pristup odbijen!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Deinstaliran uspješno';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Webstranica u izradi';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Ova grupa još ima članove.';
$MESSAGE['GROUPS_ADDED'] = 'Grupa je uspješno dodana';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Jeste li sigurni da želite obrisati odabranu gurupu i sve korisnike koji joj pripadaju?';
$MESSAGE['GROUPS_DELETED'] = 'Grupa je uspješno obrisana';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Ime grupe je prazno';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Ime grupe veæ postoji';
$MESSAGE['GROUPS_SAVED'] = 'Grupa je uspješno snimljena';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Pogrešno korisničko ime ili lozinka';
$MESSAGE['LOGIN_BLOCKED'] = 'Privremeno ste blokirani zbog previše neuspjelih pokušaja prijave. Pokušajte kasnije.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Previše pokušaja prijave';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Ispod unesite korisničko ime i lozinku';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Molimo unesite svoju lozinku';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Unesite korisničko ime';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Preimenovanje je neuspješno';
$MESSAGE['MEDIA_DELETED_FILE'] = 'File je uspješno obrisan';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Navedena mapa ne postoji ili nije dopuštena.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Direktorij se podudara s imenom koje ste unjeli, a koje veæ postoji';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Ne može napraviti direktorij';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'File se podudara s imenom koje ste unjeli, a koje veæ postoji';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Ni jedna medija nije naðena u postojeæem direktoriju';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Broj provjere (poznat kao Captcha) netoèno je unešen.';
$MESSAGE['PAGES_ADDED'] = 'Stranica je uspješno dodana';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Unesite naziv menia';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Unesite naslov stranice';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Greška pri stvaranju pristupnog filea u stranicama direktorija(nedovoljne privilegije)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Greška pri brisanju pristupnog filea u stranicama direktorija(nedovoljne privilegije)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Greška pri re-ordering stranice';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Jeste li sigurni da želite obrisati odabranu stranicu i sve njene podstranice';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Nemate dopuštenje za izmjenu stranice';
$MESSAGE['PAGES_INTRO_LINK'] = 'Kliknite OVDJE za izmjenu intro stranice';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Ne može pisati file /pages/intro.php (nedovoljne privilegije)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Intro stranica je uspješno snimljena';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Zadnje izmjene';
$MESSAGE['PAGES_NOT_FOUND'] = 'Stranica nije naðena';
$MESSAGE['PAGES_NOT_SAVED'] = 'Greška pri snimanju stranice';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Stranica s sliènim ili istim imenom veæ postoji';
$MESSAGE['PAGES_REORDERED'] = 'Stranice re-ordered uspješno';
$MESSAGE['PAGES_SAVED'] = 'Stranica je uspješno snimljena';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Postavke stranice uspješno su snimljene';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Sekcijske postavke snimljene uspješno';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Unešena lozinka nije toèna';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Detalji su uspješno snimljeni';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'U lozinci su nedopušteni znakovi';
$MESSAGE['PREFERENCES_LOCKED'] = 'Podatke ovog računa može mijenjati samo administrator.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Lozinka je uspješno izmjenjena';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Zapis nije bilo moguće izmijeniti.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Zapis je ažuriran.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Novi je zapis dodan.';
$MESSAGE['SESSION_EXPIRED'] = 'Vaša je sesija istekla. Ponovno učitajte stranicu i prijavite se – nespremljene izmjene bit će izgubljene.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Vaša je sesija istekla – posljednja radnja nije izvršena i ništa nije spremljeno. Ponovno učitajte stranicu i prijavite se.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Vaša sesija istječe za %s. Spremite izmjene ili produljite sesiju.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Stranica je bila predugo otvorena i sigurnosni ključ je istekao – posljednja radnja nije izvršena. Ponovno je učitajte i pokušajte opet.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'preostalo %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d previše';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Ova vrijednost nije valjana';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Obavijest: Pritisnite ovaj gumb za reset svih nesnimljenih izmjena';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Ovo je polje obavezno';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 pripada STARTTLS-u, port 465 SSL/TLS-u. Odaberite odgovarajuću enkripciju ili port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Ovo je zamjenska adresa (example.com, .test, .invalid …): s nje se e-pošta ne može slati niti primati.';
$MESSAGE['SETTINGS_SAVED'] = 'Postavke su uspješno snimljene';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Nemoguæe je otvoriti konfiguracijski file';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Ne može zapisivati u konfiguracijski file';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Obavijest: ovo je preporuèljivo samo za uvijete testiranja';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Vaši podaci za prijavu...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Unesite email adresu';
$MESSAGE['START_CURRENT_USER'] = 'Trenutno ste logirani kao:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Upozorenje, instalacijski direktoriji nije još obrisan!';
$MESSAGE['START_VAR_EXPOSED'] = 'Mapa var/ (zapisnici, sigurnosne kopije, predmemorija) čitljiva je putem weba.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess postoji, ali ga web-poslužitelj ne primjenjuje.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess nedostaje i nije ga bilo moguće stvoriti — učitajte ga ili omogućite pisanje u var/.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Zatvorite var/ u konfiguraciji web-poslužitelja:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Nemate pristup konfiguraciji poslužitelja? Pošaljite ove retke svom davatelju hostinga.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Učitane SVG, HTML i XML datoteke nisu zaštićene.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Takva datoteka otvorena izravno u pregledniku može pokrenuti skriptu s vašim pravima. Web-poslužitelj ne primjenjuje media/.htaccess: zaglavlja Content-Security-Policy (sandbox) i X-Content-Type-Options (nosniff) ne stižu. Dodajte ih u konfiguraciju web-poslužitelja:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Provjera cjelovitosti nije uspjela, obratite se administratoru ili forumu WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Uklonite završnu kosu crtu iz WB_URL u datoteci config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Dobro došli u WBCE CMS administraciju';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Obavijest: Za promjenu predloška idite na dio s Postavkama';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Poslužitelj pošte prihvatio je probnu poruku za <code>%s</code>. Provjerite taj sandučić: tek poruka koja stigne dokazuje da sve radi.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Probna poruka za <code>%s</code> predana je funkciji mail poslužitelja (PHP mail). Hoće li biti isporučena, pokazuje samo sandučić.';
$MESSAGE['TESTMAIL_REASON'] = 'Razlog: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Probna poruka šalje se na %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Probnu poruku nije bilo moguće poslati na <code>%s</code>.<br />Provjerite postavke i pokušajte ponovno.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Poslužitelj pošte ne odgovara. Provjerite enkripciju i port (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Datoteke su učitane';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Datoteka premašuje vrijednost upload_max_filesize u php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Datoteka premašuje vrijednost MAX_FILE_SIZE navedenu u HTML obrascu';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Datoteka je samo djelomično učitana';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Nijedna datoteka nije učitana';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Nedostaje privremena mapa';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Datoteku nije bilo moguće zapisati na disk';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Proširenje je zaustavilo učitavanje';
$MESSAGE['USERS_ADDED'] = 'Korisnik je dodan supješno';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Obavijest: Trebate samo unjeti vrijednosti u polja ispod ako želite izmjeniti korisnièku lozinku';
$MESSAGE['USERS_DELETED'] = 'Korisnik je uspješno obrisan';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Unešen email je veæ u upotrebi';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Unešena email adresa je nepotpuna';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Niti jedna grupa nije odabrana';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Unešena lozinka ne odgovara';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Predložena lozinka je prekratka';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Unesena lozinka je predugačka (najviše 72 znaka)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Drugi račun već koristi ovo prikazano ime';
$MESSAGE['USERS_SAVED'] = 'Korisnik je snimljen uspješno';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Uneseno korisničko ime već je zauzeto';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Uneseno korisničko ime je prekratko';
$MESSAGE['INVALID_SESSION_NAME'] = 'Uneseni ID sesije sadrži nedopuštene znakove. Dopuštena su samo mala slova, brojevi i crtica.';


$OVERVIEW['ADMINTOOLS'] = 'Pristupite alatima za administraciju WBCE CMS-a...';
$OVERVIEW['GROUPS'] = 'Upravljajte grupama korisnika i njihovim sistemskim dopuštenjima.';
$OVERVIEW['HELP'] = 'Imate pitanje? Pronaðite odgovor...';
$OVERVIEW['LANGUAGES'] = 'Uredite WBCE CMS jezike...';
$OVERVIEW['MEDIA'] = 'Uredite fileove pohranjene u direktoriju "Media"...';
$OVERVIEW['MODULES'] = 'Uredite WBCE CMS module...';
$OVERVIEW['PAGES'] = 'Uredite vaše web stranice...';
$OVERVIEW['PREFERENCES'] = 'Izmjenite postavke email adresa, lozinka i sl.... ';
$OVERVIEW['SETTINGS'] = 'Promjenite postavke za WBCE CMS...';
$OVERVIEW['START'] = 'Pregled administracije';
$OVERVIEW['TEMPLATES'] = 'Promijenite izgled i doživljaj vašeg weba s predlošcima...';
$OVERVIEW['USERS'] = 'Upravljajte korisnicima koji se mogu logirati na WBCE CMS...';
$OVERVIEW['VIEW'] = 'Brzo pogledajte i listajte Vaš web u novom prozoru...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Otkriveno: %s „%s“.';
$SIGNAL['ADDON_STAGED']          = '%s „%s“: učitano — spremno za instalaciju.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s“: deinstalirano i premješteno u područje čekanja.';
$SIGNAL['ADDON_DELETED']         = '%s „%s“: trajno izbrisano.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Trajno brisanje nije uspjelo: %s „%s“ — provjerite prava.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s“: aktivirano.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s“: deaktivirano.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s“: arhiva raspakirana.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s“: raspakiravanje nije uspjelo.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'CodeVet je blokirao: %s „%s“ sadrži nedopušten kod i nije prihvaćen.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet napomena za %s „%s“: označeno, ali nije blokirano — pregledajte izvorni kod.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s“: preuzeto.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s“: preuzimanje nije uspjelo.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s“: zahtjev ispunjen.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s“: zahtjev nije ispunjen — instalacija prekinuta.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s“: instalirano.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s“: ažurirano.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s“: pogreška baze podataka.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s“: skripta izvršena.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s“: skripta nije pronađena (preskočeno).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s“: skripta je javila pogrešku.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s“: uklonjeno s diska.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s“: ponovno učitano s diska.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Nije moguće deinstalirati: %s „%s“ — još se koristi.';
$SIGNAL['ADDON_IS_CORE']         = 'Nije moguće deinstalirati: %s „%s“ — sistemska komponenta.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Nije moguće deinstalirati: %s „%s“ — postavljeno je kao zadano.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Nije moguće pisati: %s „%s“ — provjerite prava mape.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s“: već je trenutačna verzija.';
$SIGNAL['ADDON_TYPE_module']      = 'modul';
$SIGNAL['ADDON_TYPE_template']    = 'predložak';
$SIGNAL['ADDON_TYPE_language']    = 'jezik';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s“: ažurno je.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s“: nije pronađeno.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s“: info.php nedostaje ili je neispravan.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Pogreška pri učitavanju „%s“: pogledajte pojedinosti u nastavku.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Pogreška pri učitavanju: „%s“ premašuje ograničenje poslužitelja.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Pogreška pri učitavanju: „%s“ premašuje ograničenje obrasca.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Pogreška pri učitavanju: „%s“ učitan je samo djelomično.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Pogreška pri učitavanju: nije odabrana datoteka.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Pogreška pri učitavanju: nedostaje privremena mapa poslužitelja.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Pogreška pri učitavanju: „%s“ nije bilo moguće zapisati na disk.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Pogreška pri učitavanju: PHP proširenje zaustavilo je učitavanje „%s“.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Pogreška pri učitavanju: nepoznata pogreška za „%s“.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Mapa `%s` i sav njezin sadržaj uklonjeni su.';
$SIGNAL['RM_FILE_OK']                = 'Datoteka `%s` je uklonjena.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Putanja `%s` ne postoji.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Mapa `%s` postoji, ali se ne može čitati.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` nije bilo moguće ukloniti (prava, zaključana datoteka ili druga pogreška).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Pristup `%s` je odbijen.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Mapu `%s` ili neku njezinu datoteku nije bilo moguće ukloniti.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Naziv web-mjesta. Prikazuje se na kartici preglednika i u rezultatima pretraživanja kad stranica nema vlastiti naslov.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Zadani <meta:description> za stranice bez vlastitog opisa. Tražilice ga često prikazuju ispod rezultata.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Zadane ključne riječi <meta:keywords>, odvojene zarezima. Velike ih tražilice jedva koriste.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Tekst ili HTML koji predložak prikazuje u zaglavlju, npr. slogan. Hoće li i gdje se prikazati ovisi o predlošku.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Tekst ili HTML za podnožje predloška, npr. autorska prava ili poveznica na pravne podatke. Ovisi o predlošku.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Kad je uključeno, izbrisane stranice ostaju označene u stablu i mogu se vratiti. Inače je brisanje odmah trajno.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Pri otvaranju domene prvo prikazuje zasebnu ulaznu stranicu (intro) prije početne. Kad je isključena, ne mogu joj pristupiti posjetitelji ni tražilice.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Svaki korisnik dobiva vlastitu mapu u medijima i vidi samo nju. Administratori vide sve.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Koliko se duboko stranice mogu ugnježđivati. Uz 1 postoje samo stranice najviše razine.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Kad je uključeno, svakoj se stranici u postavkama može dodijeliti jezik.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Stranice se mogu dodijeliti jednom od izbornika predloška, npr. glavnom ili u podnožju. Predložak mora imati više izbornika.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Omogućuje dodavanje više sekcija (modula) na stranicu, njihovo uklanjanje i preslagivanje. Inače stranica zadržava svoje sekcije.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sekcije se mogu dodijeliti području predloška, npr. „Sadržaj“ ili „Bočna traka“. Predložak mora imati više blokova.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Kad je uključeno, otvaranje domene preusmjerava na adresu prve stranice. Inače se prva stranica prikazuje izravno na domeni.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Posjetitelji se mogu prijaviti na web-mjesto, npr. za privatne stranice ili stranice samo za registrirane.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Grupa za one koji se sami registriraju. „Onemogućeno“ isključuje registraciju. (Grupa administratora se ne nudi.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Obrazac za prijavu dobiva nasumične nazive polja pri svakom pozivu. To otežava automatske pokušaje i automatsko popunjavanje. Prijava u administraciju nije obuhvaćena.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Koliko se dugo poruka prikazuje nakon spremanja prije povratka, u milisekundama. 0 znači odmah, -1 bez automatskog preusmjeravanja (gumb natrag).';
$HINT['SETTINGS_SEARCH']                     = 'Tko smije koristiti pretraživanje web-mjesta. Ostale su postavke u alatu WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Zadani jezik web-mjesta i administracije. Korisnici u svojim postavkama mogu odabrati vlastiti.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Vremenska zona za datume i vrijeme. Korisnici u svojim postavkama mogu odabrati vlastitu.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Ovo je fiksni pomak iz starije verzije, bez ljetnog računanja vremena. Odaberite svoju stvarnu zonu (npr. Europe/Zagreb).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Kako se prikazuju datumi dok korisnik ne odabere vlastiti oblik.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Kako se prikazuje vrijeme dok korisnik ne odabere vlastiti oblik.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Predložak web-mjesta. Pojedine stranice mogu koristiti drugi.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Predložak administracije.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Uređivač tekstualnih sekcija. „Nijedan“ prikazuje obično polje za HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Kodiranje znakova izlaza. UTF-8 pokriva sve jezike; promjena ne pretvara postojeći sadržaj.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Koje se PHP pogreške i upozorenja prikazuju na stranici. Na javnom web-mjestu treba ih sakriti (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Naziv kolačića sesije. Samo mala slova, znamenke, podvlaka i crtica. Promjena odjavljuje sve korisnike.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Prefiks sidara sekcija, npr. „wbce_“ daje „#wbce_12“. Prazno: bez sidara.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Ovaj znak zamjenjuje razmake u adresama novih stranica, npr. „-“: „O nama“ postaje „o-nama“.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Mapa datoteka stranica, npr. „/pages“. Postojeće se stranice ne premještaju.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Mapa učitanih datoteka, npr. „/media“. Postojeće se datoteke ne premještaju.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Nastavak datoteka stranica, obično „.php“. Vrijedi samo za nove stranice.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Operacijski sustav web-poslužitelja. Windows nema Unix prava, stoga su ta polja skrivena.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Nastavci koji se ne smiju učitati u medije, odvojeni zarezima. Uzorci poput „ph.*?“ obuhvaćaju više njih.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Prava koja WBCE daje novim datotekama.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Prava koja WBCE daje novim mapama.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Pošiljatelj svih sistemskih poruka. Najbolje stvarni sandučić na vlastitoj domeni, inače poruke lako završe u neželjenoj pošti.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Ime koje primatelj vidi kao pošiljatelja.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '„PHP MAIL“ koristi funkciju mail poslužitelja. „SMTP“ šalje preko vlastitog poslužitelja pošte i obično stiže pouzdanije.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Adresa poslužitelja pošte, npr. „smtp.example.com“.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Port poslužitelja pošte, obično 587 (STARTTLS) ili 465 (SSL/TLS); odabir enkripcije ga popunjava. Prazno: zadani.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Enkripcija veze s poslužiteljem pošte. Mora odgovarati portu.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Uključite ako poslužitelj pošte traži prijavu. Gotovo uvijek je tako.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Korisničko ime na poslužitelju pošte, obično cijela adresa e-pošte.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Lozinka poslužitelja pošte. Ostavite prazno da zadržite spremljenu.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Vidljiva svima';
$HINT['VISIBILITY_HIDDEN']                    = 'Skrivena u svim izbornicima';
$HINT['VISIBILITY_PRIVATE']                   = 'Vidljiva i dostupna samo uz dozvolu';
$HINT['VISIBILITY_REGISTERED']                = 'U izbornicima vidljiva svima, pristup traži dozvolu';
$HINT['VISIBILITY_NONE']                      = 'Ni vidljiva ni dostupna';
$HINT['COLOR_MODE_CVD']                       = 'Koristi boje koje se razlikuju i uz crveno-zelenu sljepoću';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Zadano za sve. Svatko u „Mojim podacima“ može odabrati vlastite ikone i boje.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Njime se prijavljujete. Promijeniti ga može samo administrator.';
