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
$language_code     = 'DA';
$language_name     = 'Danish';
$native_name       = 'Dansk';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Allan Christensen';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Adgang';
$MENU['ADDON'] = 'Tilføjelse';
$MENU['ADDONS'] = 'Tilføjelser';
$MENU['ADMINTOOLS'] = 'Admin-værktøjer';
$MENU['BREADCRUMB'] = 'Du er her: ';
$MENU['FORGOT'] = 'Send login oplysninger';
$MENU['GROUP'] = 'Gruppe';
$MENU['GROUPS'] = 'Grupper';
$MENU['HELP'] = 'Hjælp';
$MENU['LANGUAGES'] = 'Sprog';
$MENU['LOGIN'] = 'Log ind';
$MENU['LOGOUT'] = 'Log ud';
$MENU['MEDIA'] = 'Medie-filer';
$MENU['MODULES'] = 'Moduler';
$MENU['PAGES'] = 'Sider';
$MENU['PREFERENCES'] = 'Præferencer';
$MENU['SETTINGS'] = 'Indstillinger';
$MENU['START'] = 'Hjem';
$MENU['TEMPLATES'] = 'Skabeloner';
$MENU['USERS'] = 'Brugere';
$MENU['VIEW'] = 'Vis';


$TEXT['ACTIONS'] = 'Handlinger';
$TEXT['ACTIVE'] = 'Aktiv';
$TEXT['ADD'] = 'Tilføj';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Tilføj sektion';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administrér';
$TEXT['ADMINISTRATION_TOOL'] = 'Administrationsværktøjer';
$TEXT['ADMINISTRATORS'] = 'Administratorer';
$TEXT['ADVANCED'] = 'Avanceret';
$TEXT['ALLOWED_VIEWERS'] = 'Tilladte brugere';
$TEXT['ANCHOR'] = 'Bogmærke';
$TEXT['APP_NAME'] = 'Applikationsnavn';
$TEXT['ARE_YOU_SURE'] = 'Er du sikker?';
$TEXT['AUTHOR'] = 'Udvikler/forfatter';
$TEXT['BACK'] = 'Tilbage';
$TEXT['BACKEND'] = 'Administration';
$TEXT['BACKUP'] = 'Backup';
$TEXT['BASIC'] = 'Basisindstillinger';
$TEXT['BLOCK'] = 'Blok';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Sender testmail…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Kontrollér e-mailopsætningen';
$TEXT['CALENDAR'] = 'Kalender';
$TEXT['CANCEL'] = 'Annullér';
$TEXT['CAP_EDIT_CSS'] = 'Rediger CSS';
$TEXT['CHANGE'] = 'Ret';
$TEXT['CHANGES'] = 'Ændringer';
$TEXT['CHANGE_SETTINGS'] = 'Skift indstillinger';
$TEXT['CHARACTERS'] = 'Tegn';
$TEXT['CHARSET'] = 'Tegnsæt';
$TEXT['CLOSE'] = 'Luk';
$TEXT['CODE'] = 'Kode';
$TEXT['CODE_SNIPPET'] = 'Kodestump';
$TEXT['COLLAPSE'] = 'Fold sammen';
$TEXT['COMMENT'] = 'Kommentar';
$TEXT['COMMENTS'] = 'Kommentarer';
$TEXT['CREATE_FOLDER'] = 'Opret mappe';
$TEXT['CURRENT'] = 'Nuværende';
$TEXT['CURRENT_PAGE'] = 'Nuværende side';
$TEXT['CURRENT_PASSWORD'] = 'Nuværende adgangskode';
$TEXT['CUSTOM'] = 'Brugerdefineret';
$TEXT['DATABASE'] = 'Database';
$TEXT['DATE'] = 'Dato';
$TEXT['DATE_FORMAT'] = 'Datoformat';
$TEXT['DEFAULT'] = 'Standard';
$TEXT['DEFAULT_CHARSET'] = 'Standard tegnsæt';
$TEXT['DELETE'] = 'Slet';
$TEXT['DELETED'] = 'Slettet';
$TEXT['DELETE_DATE'] = 'Slet dato';
$TEXT['DESCRIPTION'] = 'Beskrivelse';
$TEXT['DESIGNED_FOR'] = 'Designet til';
$TEXT['DIRECTORIES'] = 'Biblioteker (mapper)';
$TEXT['DISABLED'] = 'Deaktiveret';
$TEXT['DISPLAY_NAME'] = 'Vis navn';
$TEXT['EMAIL'] = 'Email-adresse';
$TEXT['ENABLED'] = 'Aktiveret';
$TEXT['END'] = 'Slut';
$TEXT['ERROR'] = 'Der opstod en fejl';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Brug systemstandard (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Skjul alle fejl og meddelelser (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Vis alle fejl og meddelelser (udvikling)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Vis fejl, skjul meddelelser';
$TEXT['EXECUTE'] = 'Udfør';
$TEXT['EXPAND'] = 'Fold ud';
$TEXT['EXTEND_SESSION'] = 'Forlæng sessionen';
$TEXT['EXTENSION'] = 'Udvidelse';
$TEXT['FIELD'] = 'Felt';
$TEXT['FILE'] = 'Fil';
$TEXT['FILENAME'] = 'Filnavn';
$TEXT['FILES'] = 'Filer';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Filesystem - Tilladelser';
$TEXT['FOLDER'] = 'Mappe';
$TEXT['FOOTER'] = 'Fod (bund)';
$TEXT['FORGOTTEN_DETAILS'] = 'Har du glemt dine login-oplysninger?';
$TEXT['FORGOT_DETAILS'] = 'Glemt login-oplysninger?';
$TEXT['FROM'] = 'Fra';
$TEXT['FRONTEND'] = 'Websted (vis siden)';
$TEXT['FUNCTION'] = 'Funktion';
$TEXT['GO_TO_NEW_PAGE'] = 'Gå til den nye side';
$TEXT['GROUP'] = 'Gruppe';
$TEXT['HEADER'] = 'Hoved (overligger)';
$TEXT['HEADING'] = 'Overskrift';
$TEXT['HEADING_ADD_USER'] = 'Tilføj bruger';
$TEXT['HEADING_MODIFY_USER'] = 'Redigér bruger';
$TEXT['HEADING_CSS_FILE'] = 'Aktuel modulfil: ';
$TEXT['HEIGHT'] = 'Højde';
$TEXT['HIDDEN'] = 'Skjult';
$TEXT['HIDE'] = 'Skjul';
$TEXT['HIDE_ADVANCED'] = 'Skjul avancerede indstillinger';
$TEXT['HOME'] = 'Hjem';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Viderestilling af hjemmeside';
$TEXT['HOME_FOLDER'] = 'Personlig folder';
$TEXT['HOME_FOLDERS'] = 'Personlige foldere';
$TEXT['HOST'] = 'Vært';
$TEXT['IMAGE'] = 'Billede';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'For at installere eller opdatere et sprog skal du kopiere sprogfilen (for eksempel DE.php) og flag-SVG-filen (for eksempel DE.svg) til mappen /languages <strong>via FTP</strong>. Klik derefter på genindlæs-knappen.';
$TEXT['INLINE'] = 'Indbygget';
$TEXT['INSTALL'] = 'Installér';
$TEXT['INSTALLATION'] = 'Installation';
$TEXT['INSTALLATION_URL'] = 'Installations URL';
$TEXT['INSTALLED'] = 'installeret';
$TEXT['INTRO'] = 'Introduktion';
$TEXT['INTRO_PAGE'] = 'Intro-side';
$TEXT['KEYWORDS'] = 'Nøgleord';
$TEXT['LANGUAGE'] = 'Sprog';
$TEXT['LENGTH'] = 'Længde';
$TEXT['LEVEL'] = 'Niveau';
$TEXT['LICENSE'] = 'Licens';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix baseret';
$TEXT['LIST_OPTIONS'] = 'Vis valgmuligheder';
$TEXT['LOGGED_IN'] = 'Logget ind';
$TEXT['LOGIN'] = 'Log ind';
$TEXT['LONG'] = 'Lang';
$TEXT['LOOP'] = 'Liste';
$TEXT['MAIN'] = 'Hovedoversigt';
$TEXT['MANAGE'] = 'Administrér';
$TEXT['MEDIA_DIRECTORY'] = 'Mediebibliotek (mappe)';
$TEXT['MENU'] = 'Menu';
$TEXT['MENU_TITLE'] = 'Menutitel';
$TEXT['MESSAGE'] = 'Indlæg';
$TEXT['MODIFY'] = 'Ret';
$TEXT['MODIFY_CONTENT'] = 'Ret indhold';
$TEXT['MODIFY_SETTINGS'] = 'Skift indstillinger';
$TEXT['MODULE_PERMISSIONS'] = 'Modulrettigheder';
$TEXT['MOVE_DOWN'] = 'Flyt ned';
$TEXT['MOVE_UP'] = 'Flyt op';
$TEXT['MULTIPLE_MENUS'] = 'Flere menuer';
$TEXT['MULTISELECT'] = 'Multi-valg';
$TEXT['NAME'] = 'Navn';
$TEXT['NEED_CURRENT_PASSWORD'] = 'Bekræft med nuværende adgangskode';
$TEXT['NEED_TO_LOGIN'] = 'Brug for at logge ind?';
$TEXT['NEW_PASSWORD'] = 'Ny adgangskode';
$TEXT['NEW_WINDOW'] = 'Nyt vindue';
$TEXT['NEXT'] = 'Næste';
$TEXT['NEXT_PAGE'] = 'Næste side';
$TEXT['NO'] = 'Nej';
$TEXT['NONE'] = 'Usynlig';
$TEXT['NONE_FOUND'] = 'Ingen fundet';
$TEXT['NOT_FOUND'] = 'Ikke fundet';
$TEXT['NOT_INSTALLED'] = 'ikke installeret';
$TEXT['NO_RESULTS'] = 'Intet fundet';
$TEXT['OF'] = 'af';
$TEXT['OLDWBCE'] = '<b style="color:red">En ny version af WBCE CMS er tilgængelig, opdatér til </b>';
$TEXT['ON'] = 'D.';
$TEXT['OPEN'] = 'Åben';
$TEXT['OPTION'] = 'Mulighed';
$TEXT['OTHERS'] = 'Andre';
$TEXT['OUT_OF'] = 'ud af i alt';
$TEXT['PAGE'] = 'Side';
$TEXT['PAGES_DIRECTORY'] = 'Sidebibliotek (mappe)';
$TEXT['PAGES_PERMISSIONS'] = 'Sideadgange';
$TEXT['PAGE_EXTENSION'] = 'Side-udvidelse';
$TEXT['PAGE_LANGUAGES'] = 'Sprog';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Max. sideantal';
$TEXT['PAGE_SPACER'] = 'Side pladsmarkør';
$TEXT['PAGE_TITLE'] = 'Titel på side';
$TEXT['PAGE_TRASH'] = 'Papirkurv til sider';
$TEXT['PARENT'] = 'Overliggende niveau';
$TEXT['PASSWORD'] = 'Adgangskode';
$TEXT['PATH'] = 'Sti';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP fejlrapporteringsniveau';
$TEXT['PLEASE_LOGIN'] = 'Log ind';
$TEXT['PLEASE_SELECT'] = 'Vælg venligst';
$TEXT['POST'] = 'Indlæg';
$TEXT['POSTS_PER_PAGE'] = 'Indlæg pr. side';
$TEXT['POST_FOOTER'] = 'Fod (bund) på indlæg';
$TEXT['POST_HEADER'] = 'Hoved på indlæg';
$TEXT['PREVIOUS'] = 'Forrige';
$TEXT['PREVIOUS_PAGE'] = 'Forrige side';
$TEXT['PRIVATE'] = 'Privat';
$TEXT['PUBLIC'] = 'Offentlig';
$TEXT['PUBL_END_DATE'] = 'Slutdato';
$TEXT['PUBL_START_DATE'] = 'Startdato';
$TEXT['READ'] = 'Læs';
$TEXT['READ_MORE'] = 'Læs mere';
$TEXT['REDIRECT_AFTER'] = 'Videresend efter';
$TEXT['REGISTERED'] = 'Registrerede';
$TEXT['RELOAD'] = 'Opdatér';
$TEXT['RELOAD_PAGE'] = 'Genindlæs siden';
$TEXT['RENAME'] = 'Omdøb';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Omdøb filer under opload';
$TEXT['REQUIRED'] = 'Krævet';
$TEXT['REQUIREMENT'] = 'Krav';
$TEXT['RESET'] = 'Nulstil';
$TEXT['RESIZE'] = 'Skift størrelse';
$TEXT['RESTORE'] = 'Gendannelse';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Skriv ny adgangskode igen';
$TEXT['RETYPE_PASSWORD'] = 'Indtast adgangskode igen';
$TEXT['SAME_WINDOW'] = 'Samme vindue';
$TEXT['SAVE'] = 'Gem';
$TEXT['SEARCH'] = 'Søg';
$TEXT['SEARCHING'] = 'Søgefunktion';
$TEXT['SECTION'] = 'Sektion';
$TEXT['SECTION_BLOCKS'] = 'Sektionsblokke';
$TEXT['SEC_ANCHOR'] = 'Sektionsankertekst';
$TEXT['SEND_DETAILS'] = 'Send oplysninger';
$TEXT['SERVER_EMAIL'] = 'Server email';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Server operativsystem';
$TEXT['SESSION_IDENTIFIER'] = 'Sessions-ID';
$TEXT['SETTINGS'] = 'Indstillinger';
$TEXT['SHORT'] = 'Kort';
$TEXT['SHOW'] = 'Vis';
$TEXT['SHOW_ADVANCED'] = 'Vis avancerede indstillnger';
$TEXT['SIGNUP'] = 'Registrering';
$TEXT['SIZE'] = 'Størrelse';
$TEXT['SMART_LOGIN'] = 'Smart Log-ind';
$TEXT['START'] = 'Start';
$TEXT['SUBJECT'] = 'Emne';
$TEXT['SUBMISSION_ID'] = 'Tilmeldings-ID';
$TEXT['SUBMITTED'] = 'Indsendt';
$TEXT['SUCCESS'] = 'Oplysninger gemt';
$TEXT['SYSTEM_DEFAULT'] = 'Systemstandard';
$TEXT['SYSTEM_PERMISSIONS'] = 'Systemrettigheder';
$TEXT['TABLE_PREFIX'] = 'Tabelpræfix';
$TEXT['TARGET'] = 'Mål';
$TEXT['TARGET_FOLDER'] = 'Mappeplacering';
$TEXT['TEMPLATE'] = 'Skabelon';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Skabelon-tilladelser';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Tekstområde';
$TEXT['THEME'] = 'Backend-tema';
$TEXT['TIME'] = 'Tid';
$TEXT['TIMEZONE'] = 'Tidszone';
$TEXT['TIME_FORMAT'] = 'Tidsformat';
$TEXT['COLOR_MODE_CVD'] = 'Rød-grøn farveblindhed';
$TEXT['VISIBILITY_ICONS'] = 'Ikoner i sidetræet';
$TEXT['TITLE'] = 'Titel';
$TEXT['TO'] = 'Til';
$TEXT['TOP_FRAME'] = 'Top frame';
$TEXT['TRASH_EMPTIED'] = 'Papirkurv tømt';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Rediger CSS definitioner i tekstfeltet nedenfor';
$TEXT['TYPE'] = 'Type';
$TEXT['UNINSTALL'] = 'Afinstallér';
$TEXT['UNKNOWN'] = 'Ukendt';
$TEXT['UNLIMITED'] = 'Ubegrænset';
$TEXT['UP'] = 'Op';
$TEXT['UPGRADE'] = 'Opgradering';
$TEXT['UPLOAD_FILES'] = 'Overfør fil(er)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Bruger';
$TEXT['USERNAME'] = 'Brugernavn';
$TEXT['USERS_DELETED'] = 'Brugeren er slettemarkeret';
$TEXT['VERIFICATION'] = 'Indtast verifikationstal';
$TEXT['VERSION'] = 'Version';
$TEXT['VIEW'] = 'Se';
$TEXT['VIEW_DETAILS'] = 'Se oplysninger';
$TEXT['VISIBILITY'] = 'Synlighed';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Standard fra-adresse';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Standard afsendernavn';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Angiv standard "FRA"-adresse og "AFSENDER"-navn nedenfor. Det anbefales at angive FRA-adresse som: <strong>admin@dit-domæne.dk</strong>. Nogle udbydere (f.eks. <em>mail.com</em>) kan afvise emails med en FRA-adresse som <em>navn@mail.com</em>, hvis de er sendt via en anden udbyder, for at undgå spam.<br /><br />Standardværdierne benyttes kun, hvis ingen andre værdier angives i WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Mailprogram';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP brugeradgangskontrol';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP-vært';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP adgangskode';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP-brugernavn';
$TEXT['WEBSITE_DESCRIPTION'] = 'Beskrivelse af dit websted';
$TEXT['WEBSITE_FOOTER'] = 'Webstedsfod (bund)';
$TEXT['WEBSITE_HEADER'] = 'Webstedshoved';
$TEXT['WEBSITE_KEYWORDS'] = 'Webstedsnøgleord';
$TEXT['WEBSITE_TITLE'] = 'Titel på dit websted';
$TEXT['WELCOME_BACK'] = 'Velkommen igen';
$TEXT['WIDTH'] = 'Bredde';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Globale skriverettigheder';
$TEXT['WRITE'] = 'Skriv';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG-editor';
$TEXT['YES'] = 'Ja';
$TEXT['SELECT_ALL'] = 'vælg alle';
$TEXT['DESELECT_ALL'] = 'fravælg alle';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Add-On krav er ikke opfyldt';
$HEADING['ADD_CHILD_PAGE'] = 'Tilføj underside';
$HEADING['ADD_GROUP'] = 'Tilføj gruppe';
$HEADING['ADD_PAGE'] = 'Tilføj side';
$HEADING['ADD_USER'] = 'Tilføj bruger';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administrationsværktøjer';
$HEADING['CREATE_FOLDER'] = 'Opret mappe';
$HEADING['DEFAULT_SETTINGS'] = 'Standard indstillinger';
$HEADING['GENERAL_SETTINGS'] = 'Generelle indstillinger';
$HEADING['INSTALL_LANGUAGE'] = 'Installér sprog';
$HEADING['INSTALL_MODULE'] = 'Installér modul';
$HEADING['INSTALL_TEMPLATE'] = 'Installér skabelon';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Håndter sprogfiler manuelt';
$HEADING['INVOKE_MODULE_FILES'] = 'Håndter modulfiler manuelt';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Håndter skabelonfiler manuelt';
$HEADING['LANGUAGE_DETAILS'] = 'Info om sprog';
$HEADING['MANAGE_SECTIONS'] = 'Administrér sektioner';
$HEADING['MODIFY_GROUP'] = 'Ret gruppe';
$HEADING['MODIFY_INTRO_PAGE'] = 'Rediger intro-side';
$HEADING['MODIFY_PAGE'] = 'Rediger side';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Rediger side-indstillinger';
$HEADING['MODIFY_USER'] = 'Ret bruger';
$HEADING['MODULE_DETAILS'] = 'Info om modul';
$HEADING['MY_SETTINGS'] = 'Mine indstillinger';
$HEADING['SEO_SETTINGS'] = 'SEO-indstillinger';
$HEADING['SERVER_SETTINGS'] = 'Server-indstillinger';
$HEADING['TEMPLATE_DETAILS'] = 'Info om skabelon';
$HEADING['UNINSTALL_LANGUAGE'] = 'Afinstallér sprog';
$HEADING['UNINSTALL_MODULE'] = 'Afinstallér modul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Afinstallér skabelon';
$HEADING['UPLOAD_FILES'] = 'Overfør fil(er)';
$HEADING['WBMAILER_SETTINGS'] = 'E-mail-indstillinger';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>BEMÆRK:</b> mailerindstillingerne nedenfor tilsidesættes i øjeblikket af indstillinger i filen <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />For at bruge indstillingerne nedenfor skal du deaktivere arrayet i den fil.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Fejl under opdatering af tilføjelse.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Sprog indlæst';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Når moduler overføres med FTP (anbefales ikke), udføres installatonsfunktionerne  <code>installer</code>, <code>opgrader</code> eller <code>afinstaller</code> ikke automatisk. Modulerne vil måske ikke fungere korrekt eller bliver rigtigt afinstallerett.<br /><br />Du kan nedenfor udføre modulfunktionerne manuelt for moduler, der er overført via FTP.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Advarsel: Eksisterende moduler i databasen vil gå tabt. Brug kun denne funktion, hvis du oplever problemer med moduler, der er overført med FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moduler er genindlæst';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Overskriv nyere filer';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Installation af tilf&oring;jelsen mislykkedes. Dit system opfylder ikke kravene til denne tilf&oring;jelse. For at få denne tilføjelse til at virke i dit system, skal du rette de forhold, der opregnes nedenfor.';
$MESSAGE['ADDON_RELOAD'] = 'Opdater databasen med information fra tilføjelsesfiler (f.eks. efter FTP-overførsel).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Skabeloner genindlæst';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Du har ikke den nødvendige adgang til dette område';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Adgangskode kan kun nulstilles 1 gang i timen - beklager!';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Kunne ikke sende din adgangskode til din email-adresse - Kontakt en systemadministrator';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Den email-adresse du indtastede findes ikke i vores database';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Adgangskoden til denne konto kan ikke nulstilles her. Kontakt administratoren.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Indtast din email-adresse nedenfor';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Dit brugernavn og din adgangskode er sendt til din e-mailadresse';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Beklager - intet aktivit indhold at vise';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Beklager - du har ikke adgang til at se denne side';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Kan ikke skrive i det valgte modtagebibliotek (mappe)';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Kan ikke afinstallere';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Kernemoduler kan ikke afinstalleres!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Kan ikke afinstallere: Den valgte fil er i brug';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> kan ikke afinstalleres, da den stadig bruges på %d side:',
    'other' => '{{type}} <b>{{type_name}}</b> kan ikke afinstalleres, da den stadig bruges på %d sider:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Kan ikke afinstallere skabelonen <b>{{name}}</b>, da den er standardskabelonen!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'kan ikek afinstallere skabelonen <b>{{name}}</b>, da den er standard administrator-skabelon!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'OBS: Vær opmærksom på at den fil du vil overføre skal være i flg. format:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'OBS: Vær opmærksom på at den fil du vil overføre skal være i et af flg. formater:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Gå venligst tilbage og udfyld alle felter';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modulet er ikke korrekt installeret!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Ikke installeret';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Vær tålmodig, dette kan godt vare et stykke tid.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Kom venligst igen senere...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Sikerhedsbrud! Adgang afslået!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Afinstalleret';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Websted under konstruktion';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Denne gruppe har stadig medlemmer.';
$MESSAGE['GROUPS_ADDED'] = 'Gruppen er tilføjet';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Er du helt sikker på du vil slette denne gruppe (og alle brugere som tilhører den)?';
$MESSAGE['GROUPS_DELETED'] = 'Gruppen er slettet';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Gruppenavn er ikke udfyldt';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Gruppens navn findes allerede';
$MESSAGE['GROUPS_SAVED'] = 'Gruppen er gemt';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Forkert brugernavn eller adgangskode';
$MESSAGE['LOGIN_BLOCKED'] = 'Du er midlertidigt blokeret på grund af for mange mislykkede loginforsøg. Prøv igen senere.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'For mange loginforsøg';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Indtast dit brugernavn og din adgangskode nedenfor';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Angiv en adgangskode ';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Indtast et brugernavn';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Omdøbning kunne ikke udføres';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Filen er slettet';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Den angivne mappe findes ikke eller er ikke tilladt.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Der findes allerede et bibliotek (en mappe) med det navn du indtastede!';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Kunne ikke oprette biblioteket (mappen)';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Der findes allerede en fil med det navn du indtastede';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Der blev ikke fundet medie-filer i det pågældende bibliotek (mappe)';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Verifikationstallene (også kendt som Captcha) som du tastede er ikke korrekte.';
$MESSAGE['PAGES_ADDED'] = 'Siden er tilføjet';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Indtast venligst en overskrift til menuen';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Indtast venligst en overskrift til siden';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Fejl under oprettelse af adgangsfil i /pages biblioteket (mappen) (utilstrækkelige rettigheder)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Fejl under sletning af adgangsfil i /pages biblioteket  (utilstrækkelige rettigheder)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Fejl ved forsøg på at omorganisere siden';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Er du sikker på du ønsker at slette den valgte side (og alle dens undersider)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Du har ikke rettigheder til at ændre denne side';
$MESSAGE['PAGES_INTRO_LINK'] = 'Klik HER for at ændre din intro-side!';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Kan ikke skrive til filen /pages/intro.php (utilstrækkelige rettigheder)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Introside gemt';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Sidste ændring blev foretaget af:';
$MESSAGE['PAGES_NOT_FOUND'] = 'Siden blev ikke fundet';
$MESSAGE['PAGES_NOT_SAVED'] = 'Der opstod en fejl under forsøget på at gemme siden';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Der findes allerede en side med dette eller lign. navn';
$MESSAGE['PAGES_REORDERED'] = 'Siden er omorganiseret';
$MESSAGE['PAGES_SAVED'] = 'Siden er gemt';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Side-indstillinger er gemt';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Egenskaber for sektion er ændret';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Den (nuværende) adgangskode som du indtastede er ikke korrekt';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Oplysningerne er gemt';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Ugyldige tegn i adgangskode';
$MESSAGE['PREFERENCES_LOCKED'] = 'Oplysningerne for denne konto kan kun ændres af administratoren.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Adgangskode ændret';
$MESSAGE['RECORD_MODIFIED_FAILED'] = '&Aelig;ndring mislykket';
$MESSAGE['RECORD_MODIFIED_SAVED'] = '&Aelig;ndring udført.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Ny post tilføjet.';
$MESSAGE['SESSION_EXPIRED'] = 'Din session er udløbet. Genindlæs siden og log ind igen – ændringer, du ikke har gemt, går tabt.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Din session er udløbet – din sidste handling blev ikke udført, og intet blev gemt. Genindlæs siden og log ind igen.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Din session udløber om %s. Gem dine ændringer eller forlæng sessionen.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Denne side har været åben for længe, og sikkerhedsnøglen er udløbet – din sidste handling blev ikke udført. Genindlæs siden og prøv igen.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = '%d tilbage';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d for meget';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Denne værdi er ikke gyldig';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = '<br>OBS: Ved at klikke på denne knap tabes alle ændringer, der ikke er gemt!';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Dette felt skal udfyldes';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 hører til STARTTLS, port 465 til SSL/TLS. Vælg den tilsvarende kryptering eller port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Dette er en pladsholderadresse (example.com, .test, .invalid …): der kan hverken sendes eller modtages e-mail med den.';
$MESSAGE['SETTINGS_SAVED'] = 'Indstillingerne er gemt';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Er ikke i stand til at åbne konfigurationsfilen';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Kan ikke skrive til konfigurationsfilen (check rettigheder for filen)';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'OBS! Dette anbefales kun i testmiljøer ';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Hej {LOGIN_DISPLAY_NAME},

Denne besked er sendt, fordi funktionen  \'Glemt adgangskode\' er blevet anvendt.

Dine nye \'{LOGIN_WEBSITE_TITLE}\' logind-oplysninger er:

Loginname: {LOGIN_NAME}
Adgangskode: {LOGIN_PASSWORD}

Din adgangskode er ændret til ovenstående.
Det betyder, at din gamle adgangskode ikke kan anvendes mere.

hvis du har spørgsmål til eller problemer med dine nye adgangsoplysninger
bør du kontakte webstedet eller administatoren for \'{LOGIN_WEBSITE_TITLE}\'.
Husk at slette din browsers hukommelse (cache) for at undgå problemer med at logge ind.

Venlig hilsen
------------------------------------
Denne besked er sendt automatisk&#10;&#10;';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Dine login-oplysninger...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Du skal indtaste en gyldig email-adresse';
$MESSAGE['START_CURRENT_USER'] = 'Du er lige nu logget ind som:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'ADVARSEL! Installationsbiblioteket (mappen) findes stadig på serveren. Du bør slette den straks af hensyn til sikkerheden!';
$MESSAGE['START_VAR_EXPOSED'] = 'Mappen var/ (logfiler, sikkerhedskopier, cache) kan læses via nettet.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess findes, men webserveren anvender den ikke.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess mangler og kunne ikke oprettes — upload den eller gør var/ skrivbar.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Luk var/ i webserverens konfiguration:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Ingen adgang til serverkonfigurationen? Send disse linjer til din hostingudbyder.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Uploadede SVG-, HTML- og XML-filer er ikke beskyttet.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Åbnes en sådan fil direkte i browseren, kan den køre script med dine rettigheder. Webserveren anvender ikke media/.htaccess: headerne Content-Security-Policy (sandbox) og X-Content-Type-Options (nosniff) kommer ikke frem. Tilføj dem i webserverens konfiguration:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Integritetskontrollen mislykkedes, kontakt administratoren eller WBCE-forummet';
$MESSAGE['START_WB_URL_SLASH'] = 'Fjern den afsluttende skråstreg fra WB_URL i filen config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Velkommen til administration af din WBCE CMS';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'OBS: For at ændre skabelonen skal du gå til punktet indstillinger';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Mailserveren har accepteret testmailen til <code>%s</code>. Tjek den indbakke: kun en mail, der når frem dertil, viser, at alt virker.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Testmailen til <code>%s</code> er overdraget til serverens mailfunktion (PHP mail). Kun indbakken viser, om den bliver leveret.';
$MESSAGE['TESTMAIL_REASON'] = 'Årsag: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Testmailen sendes til %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Testmailen kunne ikke sendes til <code>%s</code>.<br />Kontrollér dine indstillinger og prøv igen.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Mailserveren svarer ikke. Kontrollér krypteringen og porten (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Filerne er uploadet';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Filen overskrider værdien upload_max_filesize i php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Filen overskrider værdien MAX_FILE_SIZE i HTML-formularen';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Filen blev kun delvist uploadet';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Ingen fil blev uploadet';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Der mangler en midlertidig mappe';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Filen kunne ikke skrives til disken';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Upload stoppet af en udvidelse';
$MESSAGE['USERS_ADDED'] = 'Brugeren er oprettet';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'OBS! Du skal kun indtaste værdier i felterne ovenfor, såfremt du ønsker at ændre denne brugers adgangskode';
$MESSAGE['USERS_DELETED'] = 'Brugeren er slettet';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Den email-adresse du indtastede findes i forvejen';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Email-adressen du indtastede er ugyldig';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Ingen gruppe er valgt';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'De to adgangskoder du indtastede  er ikke ens';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Den angivne adgangskode er for kort';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Den indtastede adgangskode er for lang (højst 72 tegn)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'En anden konto bruger allerede dette visningsnavn';
$MESSAGE['USERS_SAVED'] = 'Brugeren er gemt';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Det indtastede brugernavn er allerede i brug';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Det indtastede brugernavn er for kort';
$MESSAGE['INVALID_SESSION_NAME'] = 'Det indtastede sessions-id indeholder ugyldige tegn. Kun små bogstaver, tal og en bindestreg er tilladt.';


$OVERVIEW['ADMINTOOLS'] = 'WBCE CMS administrationsværktøjer...';
$OVERVIEW['GROUPS'] = 'Administrér brugergrupper og deres systemrettigheder...';
$OVERVIEW['HELP'] = 'Spørgsmål? Find dine svar her...';
$OVERVIEW['LANGUAGES'] = 'Administration af sprog i WBCE CMS...';
$OVERVIEW['MEDIA'] = 'Administrér filer i mappen medier...';
$OVERVIEW['MODULES'] = 'Administrér WBCE CMS moduler...';
$OVERVIEW['PAGES'] = 'Administrér dine websider...';
$OVERVIEW['PREFERENCES'] = 'Tilpas præferencer såsom email-adresse, adgangskode, etc... ';
$OVERVIEW['SETTINGS'] = 'Tilpas indstillinger for WBCE CMS...';
$OVERVIEW['START'] = 'Administrationsoversigt';
$OVERVIEW['TEMPLATES'] = 'Skift udseende og layout/design på din webside v.h.a. skabeloner....';
$OVERVIEW['USERS'] = 'Administrér brugere som kan logge ind på WBCE CMS systemet...';
$OVERVIEW['VIEW'] = 'Hurtig visning og gennemsyn af dit Websted i et nyt vindue..';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Fandt %s »%s«.';
$SIGNAL['ADDON_STAGED']          = '%s »%s«: uploadet — klar til installation.';
$SIGNAL['ADDON_UNSTAGED']        = '%s »%s«: afinstalleret og flyttet til venteområdet.';
$SIGNAL['ADDON_DELETED']         = '%s »%s«: slettet permanent.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Kunne ikke slette permanent: %s »%s« — kontrollér rettighederne.';
$SIGNAL['ADDON_ACTIVATED']       = '%s »%s«: aktiveret.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s »%s«: deaktiveret.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s »%s«: arkivet er udpakket.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s »%s«: udpakningen mislykkedes.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Blokeret af CodeVet: %s »%s« indeholder ikke-tilladt kode og blev ikke modtaget.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet-bemærkning til %s »%s«: markeret, men ikke blokeret — gennemgå kildekoden.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s »%s«: hentet.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s »%s«: hentningen mislykkedes.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s »%s«: kravet er opfyldt.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s »%s«: kravet er ikke opfyldt — installationen blev afbrudt.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s »%s«: installeret.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s »%s«: opdateret.';
$SIGNAL['ADDON_DB_ERROR']        = '%s »%s«: der opstod en databasefejl.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s »%s«: scriptet er udført.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s »%s«: intet script fundet (sprunget over).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s »%s«: scriptet meldte en fejl.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s »%s«: fjernet fra disken.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s »%s«: genindlæst fra disken.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Kan ikke afinstallere: %s »%s« — er stadig i brug.';
$SIGNAL['ADDON_IS_CORE']         = 'Kan ikke afinstallere: %s »%s« — er en kernekomponent.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Kan ikke afinstallere: %s »%s« — er valgt som standard.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Kan ikke skrive: %s »%s« — kontrollér mapperettighederne.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s »%s«: har allerede den aktuelle version.';
$SIGNAL['ADDON_TYPE_module']      = 'modul';
$SIGNAL['ADDON_TYPE_template']    = 'skabelon';
$SIGNAL['ADDON_TYPE_language']    = 'sprog';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s »%s«: er opdateret.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s »%s«: blev ikke fundet.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s »%s«: info.php mangler eller er ugyldig.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Uploadfejl for »%s«: se detaljerne nedenfor.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Uploadfejl: »%s« overskrider serverens størrelsesgrænse.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Uploadfejl: »%s« overskrider formularens størrelsesgrænse.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Uploadfejl: »%s« blev kun delvist uploadet.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Uploadfejl: ingen fil blev valgt.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Uploadfejl: serverens midlertidige mappe mangler.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Uploadfejl: kunne ikke skrive »%s« til disken.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Uploadfejl: en PHP-udvidelse stoppede uploaden af »%s«.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Uploadfejl: en ukendt fejl opstod for »%s«.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Mappen `%s` og alt dens indhold er fjernet.';
$SIGNAL['RM_FILE_OK']                = 'Filen `%s` er fjernet.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Stien `%s` findes ikke.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Mappen `%s` findes, men kan ikke læses.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Kunne ikke fjerne `%s` (manglende rettigheder, låst fil eller anden fejl).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Adgang nægtet til `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Kunne ikke fjerne mappen `%s` eller en af filerne i den.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Webstedets navn. Det vises i browserfanen og i søgeresultater, når en side ikke har sin egen titel.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Standard-<meta:description> for alle sider uden egen beskrivelse. Søgemaskiner viser den ofte som tekst under resultatet.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Standardnøgleord <meta:keywords>, adskilt med komma. De store søgemaskiner bruger dem næsten ikke længere.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Tekst eller HTML, som skabelonen viser i sidehovedet, f.eks. et slogan. Om og hvor det vises, afhænger af skabelonen.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Tekst eller HTML til skabelonens sidefod, f.eks. copyright eller et link til juridiske oplysninger. Om og hvor det vises, afhænger af skabelonen.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Når det er slået til, bliver slettede sider i sidetræet, markeret som slettede, og kan gendannes. Når det er slået fra, er en slettet side væk for altid med det samme.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Viser først en særskilt indgangsside (intro), når domænet åbnes, før startsiden. Slået fra kan hverken besøgende eller søgemaskiner nå den.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Hver bruger får sin egen mappe i mediebiblioteket og ser kun den. Administratorer ser stadig alt.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Hvor dybt sider må indlejres. Med 1 er der kun sider på øverste niveau, ingen undersider.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Når det er slået til, kan hver side få et sprog i sine indstillinger.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Sider kan tildeles en af flere menuer i skabelonen, f.eks. hoved- eller sidefodsmenuen. Skabelonen skal have mere end én menu.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Gør det muligt at tilføje flere sektioner (moduler) til en side, fjerne dem og ændre rækkefølgen. Slået fra beholder hver side sine sektioner.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sektioner kan tildeles et område i skabelonens layout, f.eks. »Indhold« eller »Sidebjælke«. Skabelonen skal have mere end én blok.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Når det er slået til, viderestiller et besøg på domænet til den første sides adresse. Slået fra vises den første side direkte på domænet.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Besøgende kan logge ind på webstedet, f.eks. til private sider eller sider kun for registrerede brugere.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Den gruppe, selvregistrerede brugere placeres i. »Deaktiveret« slår selvregistrering fra. (Administratorgruppen tilbydes aldrig.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Loginformularen på webstedet får tilfældige feltnavne ved hvert kald. Det vanskeliggør automatiske loginforsøg og autoudfyldning. Login til administrationen er ikke berørt.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Hvor længe en meddelelse vises efter gemning, før der gås tilbage, i millisekunder. 0 betyder straks, -1 ingen automatisk viderestilling (tilbageknap).';
$HINT['SETTINGS_SEARCH']                     = 'Hvem der må bruge webstedets søgning. Alt andet om søgningen findes i værktøjet WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Standardsproget for webstedet og administrationen. Brugere kan vælge deres eget i indstillingerne.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Tidszonen for visning af datoer og klokkeslæt. Brugere kan vælge deres egen i indstillingerne.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Dette er en fast forskydning fra en tidligere version, uden sommertid. Vælg din rigtige tidszone (f.eks. Europe/Copenhagen).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Hvordan datoer vises, så længe en bruger ikke har valgt sit eget format.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Hvordan klokkeslæt vises, så længe en bruger ikke har valgt sit eget format.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Webstedets skabelon. Enkelte sider kan bruge en anden i deres indstillinger.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Skabelonen til administrationsområdet.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Editoren til tekstsektioner. »Ingen« viser et almindeligt tekstfelt til rå HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Tegnkodningen for output. UTF-8 dækker alle sprog; en ændring konverterer ikke eksisterende indhold.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Hvilke PHP-fejl og advarsler der vises på siden. På et offentligt websted bør de undertrykkes (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Navnet på sessionscookien. Kun små bogstaver, tal, understreg og bindestreg. En ændring logger alle brugere ud.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Præfiks til sektionsankre, f.eks. giver »wbce_« »#wbce_12«. Lad feltet være tomt for ingen ankre.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Dette tegn erstatter mellemrum i adresserne på nye sider, f.eks. »-«: »Om os« bliver til »om-os«.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Mappen til sidefilerne, f.eks. »/pages«. Eksisterende sider flyttes ikke ved ændring.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Mappen til uploadede filer, f.eks. »/media«. Eksisterende filer flyttes ikke ved ændring.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Sidefilernes filendelse, normalt ».php«. Gælder kun nye sider.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Webserverens operativsystem. Windows har ingen Unix-filrettigheder, så de felter skjules.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Filendelser, der ikke må uploades i mediebiblioteket, adskilt med komma. Mønstre som »ph.*?« dækker flere.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Adgangsrettighederne, WBCE giver nye filer.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Adgangsrettighederne, WBCE giver nye mapper.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Afsender på alle systemmails (glemt adgangskode, registrering, formularer). Helst en rigtig postkasse på dit eget domæne, ellers ender mails let i spam.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Det navn, modtageren ser som afsender.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '»PHP MAIL« bruger serverens mailfunktion. »SMTP« sender via din egen mailserver og når som regel mere pålideligt frem.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Mailserverens adresse, f.eks. »smtp.example.com«.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Mailserverens port, normalt 587 (STARTTLS) eller 465 (SSL/TLS); valg af kryptering udfylder den. Tom betyder standard.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Krypteringen af forbindelsen til mailserveren. Den skal passe til porten.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Slå til, hvis mailserveren kræver login. Det gør den næsten altid.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Brugernavnet til mailserveren, normalt hele e-mailadressen.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Adgangskoden til mailserveren. Lad feltet være tomt for at beholde den gemte.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Synlig for alle';
$HINT['VISIBILITY_HIDDEN']                    = 'Skjult i alle menuer';
$HINT['VISIBILITY_PRIVATE']                   = 'Synlig og tilgængelig kun med tilladelse';
$HINT['VISIBILITY_REGISTERED']                = 'Vises i menuer for alle, adgang kræver tilladelse';
$HINT['VISIBILITY_NONE']                      = 'Hverken synlig eller tilgængelig';
$HINT['COLOR_MODE_CVD']                       = 'Bruger farver, der også kan skelnes ved rød-grøn farveblindhed';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Standard for alle. Hver bruger kan vælge egne ikoner og farverne til rød-grøn farveblindhed under »Mine data«.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Du logger ind med det. Kun en administrator kan ændre det.';
