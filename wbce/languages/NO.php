<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Besøk http://wbce.org for mer innformasjon eller for å bli en dele av teamet.
 *
 * @copyright Ryan Djurovich (2004-2009)
 * @copyright WebsiteBaker Org. e.V. (2009-2015)
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (eller nyere vesjoner)
 *
 * Made whith help of Automated Language File tool Copyright heimsath.org
 */

//no direct file access
if(count(get_included_files()) ==1) {
    $z="HTTP/1.0 404 Not Found";
    header($z);
    die($z);
}

// Set the language information
$language_code     = 'NO';
$language_name     = 'Norwegian';
$native_name       = 'Norsk bokmål';
$language_version  = '4.0.0';
$language_platform = '1.7.0';
$language_author   = 'Odd Egil Hansen (oeh)';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Tilgang';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Tillegg';
$MENU['ADMINTOOLS'] = 'Admin-verktøy';
$MENU['BREADCRUMB'] = 'Du er her: ';
$MENU['FORGOT'] = 'Hent innloggings informasjon';
$MENU['GROUP'] = 'Group';
$MENU['GROUPS'] = 'Grupper';
$MENU['HELP'] = 'Hjelp';
$MENU['LANGUAGES'] = 'Språk';
$MENU['LOGIN'] = 'Logg inn';
$MENU['LOGOUT'] = 'Logg ut';
$MENU['MEDIA'] = 'Media';
$MENU['MODULES'] = 'Moduler';
$MENU['PAGES'] = 'Sider';
$MENU['PREFERENCES'] = 'Bruker innstillinger';
$MENU['SETTINGS'] = 'Innstillinger';
$MENU['START'] = 'Start';
$MENU['TEMPLATES'] = 'Maler';
$MENU['USERS'] = 'Brukere';
$MENU['VIEW'] = 'Forhåndsvis';


$TEXT['ACTIONS'] = 'Valg';
$TEXT['ACTIVE'] = 'Aktivt';
$TEXT['ADD'] = 'Tilføy';
$TEXT['ADDON'] = 'Tillegg';
$TEXT['ADD_SECTION'] = 'Legg Til Seksjon';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administrasjon';
$TEXT['ADMINISTRATION_TOOL'] = 'Administrasjonsverktøy';
$TEXT['ADMINISTRATORS'] = 'Administratorer';
$TEXT['ADVANCED'] = 'Avansert';
$TEXT['ALLOWED_VIEWERS'] = 'Tillatte lesere';
$TEXT['ANCHOR'] = 'Anker';
$TEXT['APP_NAME'] = 'Applikasjonsnavn';
$TEXT['ARE_YOU_SURE'] = 'Er du sikker?';
$TEXT['AUTHOR'] = 'Skribent';
$TEXT['BACK'] = 'Tilbake';
$TEXT['BACKEND'] = 'Administrasjon';
$TEXT['BACKUP'] = 'Sikkerhetskopiere';
$TEXT['BASIC'] = 'Grunnleggende';
$TEXT['BLOCK'] = 'Blokker';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Sender test-e-post…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Kontroller e-postoppsettet';
$TEXT['CALENDAR'] = 'Kalender';
$TEXT['CANCEL'] = 'Avbryt';
$TEXT['CAP_EDIT_CSS'] = 'Rediger CSS koden';
$TEXT['CHANGE'] = 'Forandre';
$TEXT['CHANGES'] = 'Endringer';
$TEXT['CHANGE_SETTINGS'] = 'Endre Innstillinger';
$TEXT['CHARACTERS'] = 'Tegn';
$TEXT['CHARSET'] = 'Tegnsett';
$TEXT['CLOSE'] = 'Lukk';
$TEXT['CODE'] = 'Kode';
$TEXT['CODE_SNIPPET'] = 'Kodesnutt';
$TEXT['COLLAPSE'] = 'Skjul';
$TEXT['COMMENT'] = 'Kommentar';
$TEXT['COMMENTS'] = 'Kommentarer';
$TEXT['CREATE_FOLDER'] = 'Opprett Katalog';
$TEXT['CURRENT'] = 'Aktuell';
$TEXT['CURRENT_PAGE'] = 'Aktuell Side';
$TEXT['CURRENT_PASSWORD'] = 'Gjeldende Passord';
$TEXT['CUSTOM'] = 'Egendefinert';
$TEXT['DATABASE'] = 'Database';
$TEXT['DATE'] = 'Dato';
$TEXT['DATE_FORMAT'] = 'Dato format';
$TEXT['DEFAULT'] = 'Standard';
$TEXT['DEFAULT_CHARSET'] = 'Standard tegnsett';
$TEXT['DELETE'] = 'Slett';
$TEXT['DELETED'] = 'Slettet';
$TEXT['DELETE_DATE'] = 'Slette dato';
$TEXT['DESCRIPTION'] = 'Beskrivelse';
$TEXT['DESIGNED_FOR'] = 'Laget For';
$TEXT['DIRECTORIES'] = 'Kataloger';
$TEXT['DISABLED'] = 'Deaktivert';
$TEXT['DISPLAY_NAME'] = 'Vis Navn';
$TEXT['EMAIL'] = 'E-post';
$TEXT['ENABLED'] = 'Aktivert';
$TEXT['END'] = 'Slutt';
$TEXT['ERROR'] = 'Feil';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Bruk systemets standard (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Skjul alle feil og varsler (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Vis alle feil og varsler (utvikling)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Vis feil, skjul varsler';
$TEXT['EXECUTE'] = 'Utføre';
$TEXT['EXPAND'] = 'Utvid';
$TEXT['EXTEND_SESSION'] = 'Forleng økten';
$TEXT['EXTENSION'] = 'Utvidelse';
$TEXT['FIELD'] = 'Felt';
$TEXT['FILE'] = 'Fil';
$TEXT['FILENAME'] = 'Filenavn';
$TEXT['FILES'] = 'Filer';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Filsystem Tillgangsrettigherter';
$TEXT['FOLDER'] = 'Katalog';
$TEXT['FOOTER'] = 'Bunntekst ';
$TEXT['FORGOTTEN_DETAILS'] = 'Glemt detaljene dine?';
$TEXT['FORGOT_DETAILS'] = 'Glemt detaljer?';
$TEXT['FROM'] = 'Fra';
$TEXT['FRONTEND'] = 'Forside';
$TEXT['FUNCTION'] = 'Funksjon';
$TEXT['GO_TO_NEW_PAGE'] = 'Gå til den nye siden';
$TEXT['GROUP'] = 'Gruppe';
$TEXT['HEADER'] = 'Topptekst';
$TEXT['HEADING'] = 'Overskrift';
$TEXT['HEADING_ADD_USER'] = 'Legg til bruker';
$TEXT['HEADING_MODIFY_USER'] = 'Endre bruker';
$TEXT['HEADING_CSS_FILE'] = 'Faktisk modul fil: ';
$TEXT['HEIGHT'] = 'Høyde';
$TEXT['HIDDEN'] = 'Skjult';
$TEXT['HIDE'] = 'Skjul';
$TEXT['HIDE_ADVANCED'] = 'Skjul Avanserte Valg';
$TEXT['HOME'] = 'Hjem';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Hjemmeside Omadressering';
$TEXT['HOME_FOLDER'] = 'Personelig Folder';
$TEXT['HOME_FOLDERS'] = 'Personelig Foldere';
$TEXT['HOST'] = 'Vert';
$TEXT['IMAGE'] = 'Bilde';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'For å installere eller oppdatere et språk, kopier språkfilen (for eksempel DE.php) og flagg-SVG-filen (for eksempel DE.svg) til mappen /languages <strong>via FTP</strong>. Klikk deretter på oppdater-knappen.';
$TEXT['INLINE'] = 'In-line';
$TEXT['INSTALL'] = 'Innstaller';
$TEXT['INSTALLATION'] = 'Installsjon';
$TEXT['INSTALLATION_URL'] = 'Installasjons URL';
$TEXT['INSTALLED'] = 'installert';
$TEXT['INTRO'] = 'Introduksjon';
$TEXT['INTRO_PAGE'] = 'Intro Side';
$TEXT['KEYWORDS'] = 'Nøkkelord';
$TEXT['LANGUAGE'] = 'Språk';
$TEXT['LENGTH'] = 'Lengde';
$TEXT['LEVEL'] = 'Nivå';
$TEXT['LICENSE'] = 'Lisens';
$TEXT['LINK'] = 'Lenke';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix bassert';
$TEXT['LIST_OPTIONS'] = 'Vis Valg';
$TEXT['LOGGED_IN'] = 'Innlogget';
$TEXT['LOGIN'] = 'Logg inn';
$TEXT['LONG'] = 'Langt';
$TEXT['LOOP'] = 'Løkke';
$TEXT['MAIN'] = 'Hoved';
$TEXT['MANAGE'] = 'Administrer';
$TEXT['MEDIA_DIRECTORY'] = 'Media Katalog';
$TEXT['MENU'] = 'Meny';
$TEXT['MENU_TITLE'] = 'Meny Tittel';
$TEXT['MESSAGE'] = 'Melding';
$TEXT['MODIFY'] = 'Endre';
$TEXT['MODIFY_CONTENT'] = 'Endre innhold';
$TEXT['MODIFY_SETTINGS'] = 'Endre innstillinger';
$TEXT['MODULE_PERMISSIONS'] = 'Modul Adgang';
$TEXT['MOVE_DOWN'] = 'Flytt ned';
$TEXT['MOVE_UP'] = 'Flytt opp';
$TEXT['MULTIPLE_MENUS'] = 'Flere Menyer';
$TEXT['MULTISELECT'] = 'Flere Valg';
$TEXT['NAME'] = 'Navn';
$TEXT['NEED_CURRENT_PASSWORD'] = 'Bekreft med gjeldende passord';
$TEXT['NEED_TO_LOGIN'] = 'Trenger du å logge inn?';
$TEXT['NEW_PASSWORD'] = 'Nytt Passord';
$TEXT['NEW_WINDOW'] = 'Nytt Vindu';
$TEXT['NEXT'] = 'Neste';
$TEXT['NEXT_PAGE'] = 'Neste Side';
$TEXT['NO'] = 'Nei';
$TEXT['NONE'] = 'Ingen';
$TEXT['NONE_FOUND'] = 'Ingen funnet';
$TEXT['NOT_FOUND'] = 'Ikke Funnet';
$TEXT['NOT_INSTALLED'] = 'ikke installert';
$TEXT['NO_RESULTS'] = 'Ingen Resultater';
$TEXT['OF'] = 'Av';
$TEXT['OLDWBCE'] = '<b style="color:red">En ny versjon av WBCE CMS er tilgjengelig, oppdater til </b>';
$TEXT['ON'] = 'På';
$TEXT['OPEN'] = 'Åpne';
$TEXT['OPTION'] = 'Valg';
$TEXT['OTHERS'] = 'Andre';
$TEXT['OUT_OF'] = 'Av antall';
$TEXT['PAGE'] = 'Side';
$TEXT['PAGES_DIRECTORY'] = 'Side Katalog';
$TEXT['PAGES_PERMISSIONS'] = 'Side rettigheter';
$TEXT['PAGE_EXTENSION'] = 'Side Tillegg';
$TEXT['PAGE_LANGUAGES'] = 'Side Språk';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Side Nivå Begrensning';
$TEXT['PAGE_SPACER'] = 'Side Mellomrom';
$TEXT['PAGE_TITLE'] = 'Side Tittel';
$TEXT['PAGE_TRASH'] = 'Sidesøppel';
$TEXT['PARENT'] = 'Hovedkategori';
$TEXT['PASSWORD'] = 'Passord';
$TEXT['PATH'] = 'Sti';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP-Feil rapporteringsnivå';
$TEXT['PLEASE_LOGIN'] = 'Venligst log på';
$TEXT['PLEASE_SELECT'] = 'Vennligst velg';
$TEXT['POST'] = 'Innlegg';
$TEXT['POSTS_PER_PAGE'] = 'Innlegg Per Side';
$TEXT['POST_FOOTER'] = 'Legg Til Bunntekst';
$TEXT['POST_HEADER'] = 'Legg Til Topptekst';
$TEXT['PREVIOUS'] = 'Forrige';
$TEXT['PREVIOUS_PAGE'] = 'Forrige Side';
$TEXT['PRIVATE'] = 'Privat';
$TEXT['PUBLIC'] = 'Offentlig';
$TEXT['PUBL_END_DATE'] = 'Slutt dato';
$TEXT['PUBL_START_DATE'] = 'Start dato';
$TEXT['READ'] = 'Les';
$TEXT['READ_MORE'] = 'Les Mer';
$TEXT['REDIRECT_AFTER'] = 'Videresend etter';
$TEXT['REGISTERED'] = 'Registrert';
$TEXT['RELOAD'] = 'Oppdater';
$TEXT['RELOAD_PAGE'] = 'Last inn siden på nytt';
$TEXT['RENAME'] = 'Endre navn';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Opplasting av denne filtypen støttes ikke';
$TEXT['REQUIRED'] = 'Påbudt';
$TEXT['REQUIREMENT'] = 'Krav';
$TEXT['RESET'] = 'Tilbakestill';
$TEXT['RESIZE'] = 'Endre Størrelse';
$TEXT['RESTORE'] = 'Gjenopprett';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Skriv Passordet På Nytt';
$TEXT['RETYPE_PASSWORD'] = 'Skriv Passord På Nytt';
$TEXT['SAME_WINDOW'] = 'Samme Vindu';
$TEXT['SAVE'] = 'Lagre';
$TEXT['SEARCH'] = 'Søk';
$TEXT['SEARCHING'] = 'Søker';
$TEXT['SECTION'] = 'Seksjon';
$TEXT['SECTION_BLOCKS'] = 'Sekjsons Blokker';
$TEXT['SEC_ANCHOR'] = 'Seksjonsanker tekst';
$TEXT['SEND_DETAILS'] = 'Send detaljer';
$TEXT['SERVER_EMAIL'] = 'Server E-post';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Serverens Operativsystem';
$TEXT['SESSION_IDENTIFIER'] = 'Sesjons id-navn';
$TEXT['SETTINGS'] = 'Innstillinger';
$TEXT['SHORT'] = 'Kort';
$TEXT['SHOW'] = 'Vis';
$TEXT['SHOW_ADVANCED'] = 'Vis Avanserte Valg';
$TEXT['SIGNUP'] = 'Registrer';
$TEXT['SIZE'] = 'Størrelse';
$TEXT['SMART_LOGIN'] = 'Smart Innlogging';
$TEXT['START'] = 'Start';
$TEXT['SUBJECT'] = 'Emne';
$TEXT['SUBMISSION_ID'] = 'Avgitt ID';
$TEXT['SUBMITTED'] = 'Avgitt';
$TEXT['SUCCESS'] = 'Suksess';
$TEXT['SYSTEM_DEFAULT'] = 'System Standard';
$TEXT['SYSTEM_PERMISSIONS'] = 'System Adgang';
$TEXT['TABLE_PREFIX'] = 'Tabell Prefiks';
$TEXT['TARGET'] = 'Mål';
$TEXT['TARGET_FOLDER'] = 'Gjelende katalog';
$TEXT['TEMPLATE'] = 'Mal';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Mal Tillgang';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Tekstområde';
$TEXT['THEME'] = 'Designmal For Admin. sidene';
$TEXT['TIME'] = 'Tid';
$TEXT['TIMEZONE'] = 'Tidssone';
$TEXT['TIME_FORMAT'] = 'Tids format';
$TEXT['COLOR_MODE_CVD'] = 'Rødgrønn fargeblindhet';
$TEXT['VISIBILITY_ICONS'] = 'Ikoner i sidetreet';
$TEXT['TITLE'] = 'Tittel';
$TEXT['TO'] = 'Til';
$TEXT['TOP_FRAME'] = 'Topp ramme';
$TEXT['TRASH_EMPTIED'] = 'Søppelet er Tømt';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Rediger  CSS koden i tekst viduet nedenfor.';
$TEXT['TYPE'] = 'Type';
$TEXT['UNINSTALL'] = 'Avinstaller';
$TEXT['UNKNOWN'] = 'Ukjent';
$TEXT['UNLIMITED'] = 'Ubegrenset';
$TEXT['UP'] = 'Opp';
$TEXT['UPGRADE'] = 'Oppgrader';
$TEXT['UPLOAD_FILES'] = 'Last opp fil(er)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Bruker';
$TEXT['USERNAME'] = 'Brukernavn';
$TEXT['USERS_DELETED'] = 'Brukeren er merket som slettet';
$TEXT['VERIFICATION'] = 'Bekreftelse';
$TEXT['VERSION'] = 'Versjon';
$TEXT['VIEW'] = 'Se';
$TEXT['VIEW_DETAILS'] = 'Se Detaljer';
$TEXT['VISIBILITY'] = 'Synlighet';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Standard Fra e-post';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Standard Avsender Navn';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Spesifiser en standard "FRA" addresse og "AVSENDER" navn under. Det er annbefalt å bruke en FRA adresse som: <strong>admin@yourdomain.com</strong>. Noen e-post leverandører(f.eks. <em>mail.com</em>) kan muligens avvise e-poster med en FRA: addresse som <em>name@mail.com</em> sendt igjennom en frmmed sent via en fremmed "relay" for å unngå spam.<br /><br />Standard verdiene brukes kun hvis det ikke er spessifisert andre verdier av WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'e-post rutine';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Autentifisering';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP Vært';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP Passord';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP Brukernavn';
$TEXT['WEBSITE_DESCRIPTION'] = 'Nettstedets Beskrivelse';
$TEXT['WEBSITE_FOOTER'] = 'Nettsted Bunntekst ';
$TEXT['WEBSITE_HEADER'] = 'Nettsted Topptekst';
$TEXT['WEBSITE_KEYWORDS'] = 'Nettsted Nøkkelord';
$TEXT['WEBSITE_TITLE'] = 'Nettstedets Tittel';
$TEXT['WELCOME_BACK'] = 'Velkommen tilbake';
$TEXT['WIDTH'] = 'Bredde';
$TEXT['WINDOWS'] = 'WINDOWS';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Global skrivetilgang til filer';
$TEXT['WRITE'] = 'Skriv';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG Editor';
$TEXT['YES'] = 'Ja';
$TEXT['SELECT_ALL'] = 'velg alle';
$TEXT['DESELECT_ALL'] = 'velg ingen';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Kravene for installering av denne modulen er ikke oppfylt';
$HEADING['ADD_CHILD_PAGE'] = 'Legg til ny underside';
$HEADING['ADD_GROUP'] = 'Legg til Gruppe';
$HEADING['ADD_PAGE'] = 'Legg til side';
$HEADING['ADD_USER'] = 'Legg til Bruker';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administrasjonsverktøy';
$HEADING['CREATE_FOLDER'] = 'Opprett Katalog';
$HEADING['DEFAULT_SETTINGS'] = 'Standard Innstillinger';
$HEADING['GENERAL_SETTINGS'] = 'Generelle Instillinger';
$HEADING['INSTALL_LANGUAGE'] = 'Installer Språk';
$HEADING['INSTALL_MODULE'] = 'Innstaller Modul';
$HEADING['INSTALL_TEMPLATE'] = 'Installer Mal';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Aktiver språkfilen manuelt';
$HEADING['INVOKE_MODULE_FILES'] = 'Aktiver modul filene mauelt';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Aktiver designmalen manuelt';
$HEADING['LANGUAGE_DETAILS'] = 'Språk Detaljer';
$HEADING['MANAGE_SECTIONS'] = 'Administrer seksjoner';
$HEADING['MODIFY_GROUP'] = 'Endre Gruppe';
$HEADING['MODIFY_INTRO_PAGE'] = 'Endre introduksjons side';
$HEADING['MODIFY_PAGE'] = 'Endre side';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Endre sideinnstillinger';
$HEADING['MODIFY_USER'] = 'Endre Bruker';
$HEADING['MODULE_DETAILS'] = 'Modul Detaljer';
$HEADING['MY_SETTINGS'] = 'Mine Innstillinger';
$HEADING['SEO_SETTINGS'] = 'SEO-innstillinger';
$HEADING['SERVER_SETTINGS'] = 'Server Innstillinger';
$HEADING['TEMPLATE_DETAILS'] = 'Mal Detaljer';
$HEADING['UNINSTALL_LANGUAGE'] = 'Avinstaller Språk';
$HEADING['UNINSTALL_MODULE'] = 'Avinstaller Modul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Avinstaller Mal';
$HEADING['UPLOAD_FILES'] = 'Last opp fil(er)';
$HEADING['WBMAILER_SETTINGS'] = 'Innstillinger for e-post senderen';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>MERK:</b> e-postinnstillingene nedenfor overstyres for øyeblikket av innstillinger i filen <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />For å bruke innstillingene nedenfor må du deaktivere matrisen i den filen.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Feil under oppdatering av tilleggsmodulen';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Vellykket reaktivering av språkfilen';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Når tilleggsmoduler lastes opp med FTP (anbefales ikke), vil ikke de automatiske funksjonene <code>install</code>, <code>oppgrader</code> or <code>avinnstaller</code> kjøres. Dette kan føre til att disse modulene ikke virker ordentlig.<br /><br />Nedenfor kan du aktivere disse modulene manult.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = '<strong>ADVARSEL:</strong> Alle dataene i eksisterende moduldatabase vil bli stettet. Bruk denne funksjonen bare på tilleggsmoduler som er latet opp med FTP';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Tilleggsmodulene blei lastet på nytt';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Overskriv nyere Filer';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Tilleggsmodueln kunne ikke installeres. Sytemet ditt tilfredsstiller ikke krevene til denne tilleggsmodulen. For att tilleggsmodulen skal fungere på systemet ditt, må du rette opp feilene som er listet opp nedenfor.';
$MESSAGE['ADDON_RELOAD'] = 'Oppdater databasen med innformnasjonen fra tillegsmodulene (f. eks etter opplating aav tillegsmoduler med FTP)';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Designmalene blei lastet på nytt';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Mangelfull tillgangsrettigheter';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Beklager, men passord kan ikke tilbakestilles mer enn en gang i timen.';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Kunne ikke sende passord. Kontakt system administrator';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'E-post adressen ble ikke funnet i databasen';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Passordet for denne kontoen kan ikke tilbakestilles her. Kontakt administratoren.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Vennligst skriv e-post adressen nedenfor';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Innloggingsdetajene dine r sendt til deg på e-postadressen din';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Beklager, ikke noe aktivt innhold å vise.';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Beklager, du har ikke tillgang til å se denne siden';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Kunne ikke skrive til mål katalogen';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Kan ikke avinstallere';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Kjernemoduler kan ikke avinstalleres!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Kan ikke avinstallere: Valgte fil er i bruk';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> kunne ikke avinstalleres, da den fortsatt benyttes på %d side:',
    'other' => '{{type}} <b>{{type_name}}</b> kunne ikke avinstalleres, da den fortsatt benyttes på %d sider:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Kan ikke avinstallere designmalen <b>{{name}}</b>, da den benyttes som standard designmal!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Malen <b>{{name}}</b> kan ikke avinstalleres fordi den er standardtemaet for administrasjonen!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'OBS! filen du vil laste opp må være av følgende format:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'OBS! filen du vil laste opp må være en av følgende formater:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Vennligst gå tilbake og fyll inn alle felter';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Tilleggsmodulen er ikke korrekt installert!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Ikke installert';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Vennligst vær tålmodig, dette kan ta en stund.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Vennligst kom tilbake på et annet tidspunkt...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Sikkerhetsbrudd!! Tillgang nektet!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Lykkes å avinstallere';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Nettstedet er under konstruksjon';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Denne gruppen har fortsatt medlemmer';
$MESSAGE['GROUPS_ADDED'] = 'Lykkes å legge til gruppe';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Slette valgte gruppe (og dermed også alle tilhørende brukere)?';
$MESSAGE['GROUPS_DELETED'] = 'Lykkes å slette gruppe';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Gruppe navn ikke angitt';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Gruppenavn finnes allerede';
$MESSAGE['GROUPS_SAVED'] = 'Lykkes å lagre gruppe';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Feil brukernavn eller passord';
$MESSAGE['LOGIN_BLOCKED'] = 'Du er midlertidig blokkert på grunn av for mange mislykkede innloggingsforsøk. Prøv igjen senere.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'For mange innloggingsforsøk';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Logg inn med brukernavn og passord nedenfor';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Vennligst skriv et passord';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Venligst skriv inn brikernavn';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Mislykkes å endre navn';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Lykkes å slette fil';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Mappen du anga eksisterer ikke, eller du mangler tilgang';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'En katalog med samme navn eksisterer allerede';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Mislykkes å opprette katalogen';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'En fil med samme navn eksisterer allerede';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Det ble ikke funnet noen media i den angitte katalogen';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Bekreftelsesnummeret (også kjent som Captcha) som du skrev inn er feil.';
$MESSAGE['PAGES_ADDED'] = 'Lykkes å legge til siden';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Vennligst skriv inn meny tittel';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Vennligst skriv inn side tittel';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Feilet å opprette adgang fil i /pages katalog (manglende rettigheter)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Feilet å slette adgang fil i /pages katalog (manglende rettigheter)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Feilet å endre rekkefølge';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Er du sikker på at du vil slette valgte side (og dermed alle under-sider)?';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Du har ikke rettigheter til å endre denne siden';
$MESSAGE['PAGES_INTRO_LINK'] = 'Klikk HER for å endre intro siden';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Kunne ikke skrive til fil /pages/intro.php (manglende rettigheter)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Lykkes å lagre intro side';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Sist modifisert av';
$MESSAGE['PAGES_NOT_FOUND'] = 'Fant ikke siden';
$MESSAGE['PAGES_NOT_SAVED'] = 'Kunne ikke lagre side';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'En side med lik eller tilsvarende tittel eksisterer';
$MESSAGE['PAGES_REORDERED'] = 'Lykkes å endre side rekkefølge';
$MESSAGE['PAGES_SAVED'] = 'Lykkes å lagre side';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Lykkes å lagre side innstillinger';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Lykkes å lagre seksjons innstillinger';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Passordet du skrev inn er ikke korrekt';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Lykkes å lagre detaljer';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Ugyldige karakterer er benyttet i passordet';
$MESSAGE['PREFERENCES_LOCKED'] = 'Opplysningene for denne kontoen kan bare endres av administratoren.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Lykkes å endre passord';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Endring av oppføringen feilet.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Den endrede oppføringen ble lagret.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Ny oppføring ble lagt til.';
$MESSAGE['SESSION_EXPIRED'] = 'Økten din er utløpt. Last inn siden på nytt og logg inn igjen – endringer du ikke har lagret, går tapt.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Økten din er utløpt – den siste handlingen ble ikke utført, og ingenting ble lagret. Last inn siden på nytt og logg inn igjen.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Økten din utløper om %s. Lagre endringene dine eller forleng økten.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Denne siden har vært åpen for lenge, og sikkerhetsnøkkelen er utløpt – den siste handlingen ble ikke utført. Last inn siden på nytt og prøv igjen.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = '%d igjen';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d for mye';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Denne verdien er ugyldig';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Merk: Ved å klikke denne knappen lagres ikke endringer';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Dette feltet er obligatorisk';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 hører til STARTTLS, port 465 til SSL/TLS. Velg tilhørende kryptering eller port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Dette er en plassholderadresse (example.com, .test, .invalid …): det kan verken sendes eller mottas e-post med den.';
$MESSAGE['SETTINGS_SAVED'] = 'Lykkes å lagre endringer';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Kunne ikke åpne konfigurasjons filen';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Kunne ikke skrive til konfigurasjons filen';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Merk: Dette er kun ment for testmiljøer';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Hei {LOGIN_DISPLAY_NAME},

Denne e-posten ble sendt til deg fordi \'glemt passord\' funksjonen er blitt benyttet på din konto.

Dine nye \'{LOGIN_WEBSITE_TITLE}\' påloggingsdetalejer er:

Loginname: {LOGIN_NAME}
Passord: {LOGIN_PASSWORD}

Passordet dit er endret til det som står over.
Dette betyr at det gamle passordet dit ikke virker lenger!

Hvis du har spørsmåle eller problemer med de nye påloggingsdataene
bør du ta kontakt med \'{LOGIN_WEBSITE_TITLE}\' sine administratorer.

Venligst husk å tømme nettleserens cache før du benytter deg av de nye påloggingsdetaljene dine, slik at du unngår uventede feil.
Med hilsen
------------------------------------
Denne meldingen ble automatisk generert';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Dine på-loggings detaljer...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Du må skrive inn en e-post adresse';
$MESSAGE['START_CURRENT_USER'] = 'Du er logget inn som:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Advarsel, installasjonskatalogen eksisterer forsatt!';
$MESSAGE['START_VAR_EXPOSED'] = 'Mappen var/ (logger, sikkerhetskopier, hurtiglager) kan leses over nettet.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess finnes, men webserveren bruker den ikke.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess mangler og kunne ikke opprettes — last den opp eller gjør var/ skrivbar.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Steng var/ i oppsettet til webserveren:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Har du ikke tilgang til serveroppsettet? Send disse linjene til webhotellet ditt.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Opplastede SVG-, HTML- og XML-filer er ikke beskyttet.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Åpnes en slik fil direkte i nettleseren, kan den kjøre skript med dine rettigheter. Webserveren bruker ikke media/.htaccess: hodene Content-Security-Policy (sandbox) og X-Content-Type-Options (nosniff) kommer ikke frem. Legg dem til i oppsettet til webserveren:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Integritetskontrollen mislyktes, kontakt administratoren eller WBCE-forumet';
$MESSAGE['START_WB_URL_SLASH'] = 'Fjern skråstreken til slutt i WB_URL i filen config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Velkommen til WBCE CMS Administrasjon';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Merk: For å endre malen må man gjøre dette i Instillinger seksjonen';
$MESSAGE['TESTMAIL_SUCCESS'] = 'E-postserveren godtok test-e-posten til <code>%s</code>. Sjekk den innboksen: bare en e-post som kommer frem dit, viser at alt virker.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Test-e-posten til <code>%s</code> ble overlevert til serverens e-postfunksjon (PHP mail). Bare innboksen viser om den blir levert.';
$MESSAGE['TESTMAIL_REASON'] = 'Årsak: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Test-e-posten sendes til %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Test-e-posten kunne ikke sendes til <code>%s</code>.<br />Kontroller innstillingene og prøv igjen.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'E-postserveren svarer ikke. Kontroller krypteringen og porten (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Fielen blei lastet opp';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Filen overskrider maksimalt tillat filstørrelse';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Opplastet fil overskrider MAX_FILE_SIZE angitt i HTML skjemaet';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Filen blei bare delvis opplastet';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Det blei ikke lastet opp noen fil';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Mangler en milertidig forlder';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Kunne ikke lagre filen. Manglende rettigheter';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Feil filtype';
$MESSAGE['USERS_ADDED'] = 'Lykkes å opprette ny bruker';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Merk: Skriv kun inn verdier i feltene ovenfor hvis du vil endre passordet til denne brukeren';
$MESSAGE['USERS_DELETED'] = 'Lykkes å slette bruker';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'E-post adresse allerede i bruk';
$MESSAGE['USERS_INVALID_EMAIL'] = 'E-post adresse ikke gyldig';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Ugyldige tegn i Brukernavnet';
$MESSAGE['USERS_NO_GROUP'] = 'Ingen gruppe ble valgt';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Passordene er ikke like';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Angitt passord for kort';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Passordet du skrev inn, er for langt (maks. 72 tegn)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'En annen konto bruker allerede dette visningsnavnet';
$MESSAGE['USERS_SAVED'] = 'Lykkes å lagre bruker';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Brukernqavent eksisterer allerede';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Brukernavent er for kort';
$MESSAGE['INVALID_SESSION_NAME'] = 'Økt-ID-en du skrev inn, inneholder ugyldige tegn. Bare små bokstaver, tall og bindestrek er tillatt.';


$OVERVIEW['ADMINTOOLS'] = 'Gå inn på WBCE CMS sine administrasjonsverktøy...';
$OVERVIEW['GROUPS'] = 'Administrer grupper og deres system adgang...';
$OVERVIEW['HELP'] = 'Har du et spørsmål? Finn svaret...';
$OVERVIEW['LANGUAGES'] = 'Administrer WBCE CMS språk...';
$OVERVIEW['MEDIA'] = 'Administrer filer lagret i media katalogen...';
$OVERVIEW['MODULES'] = 'Administrer WBCE CMS moduler...';
$OVERVIEW['PAGES'] = 'Administrer dine internett sider...';
$OVERVIEW['PREFERENCES'] = 'Forandre innstillinger som e-post adresse, passord, o.l....';
$OVERVIEW['SETTINGS'] = 'Forandre instillinger for WBCE CMS...';
$OVERVIEW['START'] = 'Administrasjons oversikt';
$OVERVIEW['TEMPLATES'] = 'Forandre utseende på internett siden med maler...';
$OVERVIEW['USERS'] = 'Velg hvilke brukere som kan logge inn i WBCE CMS...';
$OVERVIEW['VIEW'] = 'Forhåndsvis internett siden din i et nytt vindu...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Fant %s «%s».';
$SIGNAL['ADDON_STAGED']          = '%s «%s»: lastet opp — klar til installering.';
$SIGNAL['ADDON_UNSTAGED']        = '%s «%s»: avinstallert og flyttet til mellomlageret.';
$SIGNAL['ADDON_DELETED']         = '%s «%s»: slettet permanent.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Kunne ikke slette permanent: %s «%s» — kontroller rettighetene.';
$SIGNAL['ADDON_ACTIVATED']       = '%s «%s»: aktivert.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s «%s»: deaktivert.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s «%s»: arkivet ble pakket ut.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s «%s»: utpakkingen mislyktes.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Blokkert av CodeVet: %s «%s» inneholder ikke tillatt kode og ble ikke tatt imot.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet-merknad for %s «%s»: markert, men ikke blokkert — kontroller kildekoden.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s «%s»: lastet ned.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s «%s»: nedlastingen mislyktes.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s «%s»: kravet er oppfylt.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s «%s»: kravet er ikke oppfylt — installeringen ble avbrutt.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s «%s»: installert.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s «%s»: oppdatert.';
$SIGNAL['ADDON_DB_ERROR']        = '%s «%s»: det oppstod en databasefeil.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s «%s»: skriptet ble kjørt.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s «%s»: fant ikke noe skript (hoppet over).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s «%s»: skriptet meldte en feil.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s «%s»: fjernet fra disken.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s «%s»: lest inn på nytt fra disken.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Kan ikke avinstallere: %s «%s» — er fortsatt i bruk.';
$SIGNAL['ADDON_IS_CORE']         = 'Kan ikke avinstallere: %s «%s» — er en kjernekomponent.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Kan ikke avinstallere: %s «%s» — er valgt som standard.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Kan ikke skrive: %s «%s» — kontroller mapperettighetene.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s «%s»: har allerede gjeldende versjon.';
$SIGNAL['ADDON_TYPE_module']      = 'modul';
$SIGNAL['ADDON_TYPE_template']    = 'mal';
$SIGNAL['ADDON_TYPE_language']    = 'språk';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s «%s»: er oppdatert.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s «%s»: ble ikke funnet.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s «%s»: info.php mangler eller er ugyldig.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Opplastingsfeil for «%s»: se detaljene nedenfor.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Opplastingsfeil: «%s» overskrider serverens størrelsesgrense.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Opplastingsfeil: «%s» overskrider skjemaets størrelsesgrense.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Opplastingsfeil: «%s» ble bare delvis lastet opp.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Opplastingsfeil: ingen fil ble valgt.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Opplastingsfeil: serverens midlertidige mappe mangler.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Opplastingsfeil: kunne ikke skrive «%s» til disk.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Opplastingsfeil: en PHP-utvidelse stoppet opplastingen av «%s».';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Opplastingsfeil: en ukjent feil oppstod for «%s».';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Mappen `%s` og alt innholdet ble fjernet.';
$SIGNAL['RM_FILE_OK']                = 'Filen `%s` ble fjernet.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Stien `%s` finnes ikke.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Mappen `%s` finnes, men kan ikke leses.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Kunne ikke fjerne `%s` (manglende rettigheter, låst fil eller annen feil).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Ingen tilgang til `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Kunne ikke fjerne mappen `%s` eller en av filene i den.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Navnet på nettstedet. Det vises i nettleserfanen og i søkeresultater når en side ikke har egen tittel.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Standard <meta:description> for alle sider uten egen beskrivelse. Søkemotorer viser den ofte som tekst under treffet.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Standard nøkkelord <meta:keywords>, atskilt med komma. De store søkemotorene bruker dem knapt lenger.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Tekst eller HTML som malen viser i toppfeltet, f.eks. et slagord. Om og hvor det vises, avhenger av malen.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Tekst eller HTML til bunnfeltet i malen, f.eks. opphavsrett eller lenke til juridisk informasjon. Om og hvor det vises, avhenger av malen.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Når dette er på, blir slettede sider liggende i sidetreet, merket som slettet, og kan gjenopprettes. Når det er av, slettes en side umiddelbart for godt.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Viser en egen inngangsside (intro) først når domenet åpnes, før startsiden. Når den er av, kan verken besøkende eller søkemotorer nå den.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Hver bruker får en egen mappe i mediebiblioteket og ser bare den. Administratorer ser fortsatt alt.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Hvor dypt sider kan nøstes. Med 1 finnes det bare sider på øverste nivå, ingen undersider.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Når dette er på, kan hver side få et språk i innstillingene sine.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Sider kan tilordnes en av flere menyer i malen, f.eks. hovedmenyen eller bunnmenyen. Malen må ha mer enn én meny.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Tillater å legge til flere seksjoner (moduler) på en side, fjerne dem og endre rekkefølgen. Når det er av, beholder hver side seksjonene den har.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Seksjoner kan tilordnes et område i malens oppsett, f.eks. «Innhold» eller «Sidefelt». Malen må ha mer enn én blokk.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Når dette er på, videresender et besøk på domenet til adressen til den første siden. Når det er av, vises den første siden direkte på domenet.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Besøkende kan logge inn på nettstedet, f.eks. for private sider eller sider som bare registrerte brukere ser.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Gruppen som brukere som registrerer seg selv, havner i. «Deaktivert» slår av egenregistrering. (Administratorgruppen tilbys aldri.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Innloggingsskjemaet på nettstedet får tilfeldige feltnavn ved hvert kall. Det gjør automatiserte innloggingsforsøk og autoutfylling vanskeligere. Administrasjonsinnloggingen berøres ikke.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Hvor lenge en melding vises etter lagring før man går tilbake, i millisekunder. 0 betyr umiddelbart, -1 betyr ingen automatisk videresending (tilbakeknapp).';
$HINT['SETTINGS_SEARCH']                     = 'Hvem som kan bruke søket på nettstedet. Alt annet om søket finnes i verktøyet WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Standardspråket for nettstedet og administrasjonen. Brukere kan velge sitt eget i innstillingene sine.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Tidssonen datoer og klokkeslett vises i. Brukere kan velge sin egen i innstillingene sine.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Dette er en fast forskyvning fra en tidligere versjon, uten sommertid. Velg din faktiske tidssone (f.eks. Europe/Oslo).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Hvordan datoer vises så lenge en bruker ikke har valgt eget format.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Hvordan klokkeslett vises så lenge en bruker ikke har valgt eget format.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Malen til nettstedet. Enkeltsider kan bruke en annen mal i innstillingene sine.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Malen til administrasjonsområdet.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Redigeringsverktøyet for tekstseksjoner. «Ingen» viser et vanlig tekstfelt for rå HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Tegnkodingen for utdata. UTF-8 dekker alle språk; å endre den konverterer ikke eksisterende innhold.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Hvilke PHP-feil og advarsler som vises på siden. På et offentlig nettsted bør de undertrykkes (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Navnet på øktinformasjonskapselen. Bare små bokstaver, tall, understrek og bindestrek. Endres det, logges alle brukere ut.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Prefiks for seksjonsankerne, f.eks. gir «wbce_» «#wbce_12». La feltet stå tomt for ingen ankere.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Dette tegnet erstatter mellomrom i adressene til nye sider, f.eks. «-»: «Om oss» blir «om-oss».';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Mappen for sidefilene, f.eks. «/pages». Eksisterende sider flyttes ikke når den endres.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Mappen for opplastede filer, f.eks. «/media». Eksisterende filer flyttes ikke når den endres.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Filendelsen til sidefilene, vanligvis «.php». Gjelder bare nye sider.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Operativsystemet til webserveren. Windows har ikke Unix-filrettigheter, så de feltene skjules da.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Filendelser som ikke kan lastes opp i mediebiblioteket, atskilt med komma. Mønstre som «ph.*?» dekker flere endelser.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Tilgangsrettighetene WBCE gir nye filer.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Tilgangsrettighetene WBCE gir nye mapper.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Avsender for all e-post fra systemet (glemt passord, registrering, skjemaer). Helst en ekte postboks på ditt eget domene, ellers havner e-posten lett i søppelposten.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Navnet mottakeren ser som avsender.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '«PHP MAIL» bruker serverens e-postfunksjon. «SMTP» sender via din egen e-postserver og kommer vanligvis mer pålitelig frem.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Adressen til e-postserveren, f.eks. «smtp.example.com».';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Porten til e-postserveren, vanligvis 587 (STARTTLS) eller 465 (SSL/TLS); valg av kryptering fyller den ut. Tomt betyr standard.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Krypteringen av forbindelsen til e-postserveren. Den må passe til porten.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Slå på hvis e-postserveren krever innlogging. Det er nesten alltid tilfelle.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Brukernavnet på e-postserveren, vanligvis hele e-postadressen.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Passordet til e-postserveren. La feltet stå tomt for å beholde det lagrede.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Synlig for alle';
$HINT['VISIBILITY_HIDDEN']                    = 'Skjult i alle menyer';
$HINT['VISIBILITY_PRIVATE']                   = 'Synlig og tilgjengelig bare med tillatelse';
$HINT['VISIBILITY_REGISTERED']                = 'Vises i menyer for alle, tilgang krever tillatelse';
$HINT['VISIBILITY_NONE']                      = 'Verken synlig eller tilgjengelig';
$HINT['COLOR_MODE_CVD']                       = 'Bruker farger som kan skilles også ved rødgrønn fargeblindhet';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Standard for alle. Hver bruker kan velge egne ikoner og fargene for rødgrønn fargeblindhet under «Mine data».';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Du logger inn med det. Bare en administrator kan endre det.';
