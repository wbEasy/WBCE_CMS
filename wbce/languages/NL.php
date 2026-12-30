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
$language_code     = 'NL';
$language_name     = 'Dutch';
$native_name       = 'Nederlands';
$language_version  = '4.0.0';
$language_platform = '1.7.0';
$language_author   = 'Bramus, CodeALot, Luckyluke, Argos';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Toegang';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Extra’s';
$MENU['ADMINTOOLS'] = 'Beheerfuncties';
$MENU['BREADCRUMB'] = 'U bent hier: ';
$MENU['FORGOT'] = 'Inloggegevens opnieuw aanvragen';
$MENU['GROUP'] = 'Groep';
$MENU['GROUPS'] = 'Groepen';
$MENU['HELP'] = 'Help';
$MENU['LANGUAGES'] = 'Talen';
$MENU['LOGIN'] = 'Inloggen';
$MENU['LOGOUT'] = 'Uitloggen';
$MENU['MEDIA'] = 'Media';
$MENU['MODULES'] = 'Modules';
$MENU['PAGES'] = 'Pagina’s';
$MENU['PREFERENCES'] = 'Profiel';
$MENU['SETTINGS'] = 'Instellingen';
$MENU['START'] = 'Naar het hoofdmenu';
$MENU['TEMPLATES'] = 'Templates';
$MENU['USERS'] = 'Gebruikers';
$MENU['VIEW'] = 'Website';


$TEXT['ACTIONS'] = 'Acties';
$TEXT['ACTIVE'] = 'Actief';
$TEXT['ADD'] = 'Toevoegen';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Toevoegen sectie';
$TEXT['ADMIN'] = 'Beheer';
$TEXT['ADMINISTRATION'] = 'Beheer';
$TEXT['ADMINISTRATION_TOOL'] = 'Beheeropties';
$TEXT['ADMINISTRATORS'] = 'Beheerders';
$TEXT['ADVANCED'] = 'Geavanceerd';
$TEXT['ALLOWED_VIEWERS'] = 'Toegestane kijkers';
$TEXT['ANCHOR'] = 'Anker';
$TEXT['APP_NAME'] = 'Applicatienaam';
$TEXT['ARE_YOU_SURE'] = 'Weet u het zeker?';
$TEXT['AUTHOR'] = 'Auteur';
$TEXT['BACK'] = 'Terug';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Backup maken';
$TEXT['BASIC'] = 'Basis';
$TEXT['BLOCK'] = 'Blok';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Testmail wordt verzonden…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'E-mailconfiguratie controleren';
$TEXT['CALENDAR'] = 'Kalender';
$TEXT['CANCEL'] = 'Annuleren';
$TEXT['CAP_EDIT_CSS'] = 'Wijzig CSS';
$TEXT['CHANGE'] = 'Verander';
$TEXT['CHANGES'] = 'Veranderingen';
$TEXT['CHANGE_SETTINGS'] = 'Wijzig instellingen';
$TEXT['CHARACTERS'] = 'Tekens';
$TEXT['CHARSET'] = 'Tekenset';
$TEXT['CLOSE'] = 'Sluiten';
$TEXT['CODE'] = 'Code';
$TEXT['CODE_SNIPPET'] = 'Code snippet';
$TEXT['COLLAPSE'] = 'Inklappen';
$TEXT['COMMENT'] = 'Reageren';
$TEXT['COMMENTS'] = 'Reacties';
$TEXT['CREATE_FOLDER'] = 'Creëer map';
$TEXT['CURRENT'] = 'Huidig(e)';
$TEXT['CURRENT_PAGE'] = 'Huidige pagina';
$TEXT['CURRENT_PASSWORD'] = 'Huidig wachtwoord';
$TEXT['CUSTOM'] = 'Handmatige invoer';
$TEXT['DATABASE'] = 'Database';
$TEXT['DATE'] = 'Datum';
$TEXT['DATE_FORMAT'] = 'Datumweergave';
$TEXT['DEFAULT'] = 'Standaard';
$TEXT['DEFAULT_CHARSET'] = 'Standaard tekenset';
$TEXT['DELETE'] = 'Verwijderen';
$TEXT['DELETED'] = 'Verwijderd';
$TEXT['DELETE_DATE'] = 'Wis datum';
$TEXT['DESCRIPTION'] = 'Metatag "Description"';
$TEXT['DESIGNED_FOR'] = 'Ontworpen voor';
$TEXT['DIRECTORIES'] = 'Mappen';
$TEXT['DISABLED'] = 'Uit';
$TEXT['DISPLAY_NAME'] = 'Naamweergave';
$TEXT['EMAIL'] = 'E-mail';
$TEXT['ENABLED'] = 'Aan';
$TEXT['END'] = 'Einde';
$TEXT['ERROR'] = 'Fout';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Systeemstandaard gebruiken (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Alle fouten en meldingen verbergen (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Alle fouten en meldingen tonen (ontwikkeling)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Fouten tonen, meldingen verbergen';
$TEXT['EXECUTE'] = 'Uitvoeren';
$TEXT['EXPAND'] = 'Uitklappen';
$TEXT['EXTEND_SESSION'] = 'Sessie verlengen';
$TEXT['EXTENSION'] = 'Extensie';
$TEXT['FIELD'] = 'Veld';
$TEXT['FILE'] = 'Bestand';
$TEXT['FILENAME'] = 'Filename';
$TEXT['FILES'] = 'bestanden';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Bestandssysteembevoegdheden';
$TEXT['FOLDER'] = 'Map';
$TEXT['FOOTER'] = 'Footer';
$TEXT['FORGOTTEN_DETAILS'] = 'Gegevens vergeten?';
$TEXT['FORGOT_DETAILS'] = 'Gegevens vergeten?';
$TEXT['FROM'] = 'Van';
$TEXT['FRONTEND'] = 'Website';
$TEXT['FUNCTION'] = 'Functie';
$TEXT['GO_TO_NEW_PAGE'] = 'Naar de nieuwe pagina gaan';
$TEXT['GROUP'] = 'Groep';
$TEXT['HEADER'] = 'Koptekst';
$TEXT['HEADING'] = 'Titel';
$TEXT['HEADING_ADD_USER'] = 'Gebruiker toevoegen';
$TEXT['HEADING_MODIFY_USER'] = 'Gebruiker wijzigen';
$TEXT['HEADING_CSS_FILE'] = 'Actuele modulebestand: ';
$TEXT['HEIGHT'] = 'Hoogte';
$TEXT['HIDDEN'] = 'Verborgen';
$TEXT['HIDE'] = 'Verbergen';
$TEXT['HIDE_ADVANCED'] = 'Verberg geavanceerde opties';
$TEXT['HOME'] = 'Home';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Homepage-omleiding';
$TEXT['HOME_FOLDER'] = 'Persoonlijke folder';
$TEXT['HOME_FOLDERS'] = 'Persoonlijke folders';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Afbeelding';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Om een taal te installeren of bij te werken, kopieert u het taalbestand (bijvoorbeeld DE.php) en de vlag-SVG (bijvoorbeeld DE.svg) <strong>via FTP</strong> naar de map /languages. Klik daarna op de knop vernieuwen.';
$TEXT['INLINE'] = 'Inline';
$TEXT['INSTALL'] = 'Installeren';
$TEXT['INSTALLATION'] = 'Installatie';
$TEXT['INSTALLATION_URL'] = 'Installatie-URL';
$TEXT['INSTALLED'] = 'geïnstalleerd';
$TEXT['INTRO'] = 'Introductie';
$TEXT['INTRO_PAGE'] = 'Introductiepagina';
$TEXT['KEYWORDS'] = 'Metatag "Keywords"';
$TEXT['LANGUAGE'] = 'Taal';
$TEXT['LENGTH'] = 'Lengte';
$TEXT['LEVEL'] = 'Niveau';
$TEXT['LICENSE'] = 'Licentie';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Lijstopties';
$TEXT['LOGGED_IN'] = 'Ingelogd';
$TEXT['LOGIN'] = 'Inloggen';
$TEXT['LONG'] = 'Lang';
$TEXT['LOOP'] = '"Loop"';
$TEXT['MAIN'] = 'Primair(e)';
$TEXT['MANAGE'] = 'Beheren';
$TEXT['MEDIA_DIRECTORY'] = 'Media-map';
$TEXT['MENU'] = 'Menu';
$TEXT['MENU_TITLE'] = 'Menutitel';
$TEXT['MESSAGE'] = 'Bericht';
$TEXT['MODIFY'] = 'Wijzigen';
$TEXT['MODIFY_CONTENT'] = 'Wijzig inhoud';
$TEXT['MODIFY_SETTINGS'] = 'Wijzig instellingen';
$TEXT['MODULE_PERMISSIONS'] = 'Modulebevoegdheden';
$TEXT['MOVE_DOWN'] = 'Naar beneden';
$TEXT['MOVE_UP'] = 'Naar boven';
$TEXT['MULTIPLE_MENUS'] = 'Meerdere menu’s';
$TEXT['MULTISELECT'] = 'Meervoudige selectie';
$TEXT['NAME'] = 'Naam';
$TEXT['NEED_CURRENT_PASSWORD'] = 'Huidig wachtwoord';
$TEXT['NEED_TO_LOGIN'] = 'Inloggen?';
$TEXT['NEW_PASSWORD'] = 'Nieuw wachtwoord';
$TEXT['NEW_WINDOW'] = 'Nieuw scherm';
$TEXT['NEXT'] = 'Volgende';
$TEXT['NEXT_PAGE'] = 'Volgende pagina';
$TEXT['NO'] = 'Nee';
$TEXT['NONE'] = 'Geen';
$TEXT['NONE_FOUND'] = 'Niet gevonden';
$TEXT['NOT_FOUND'] = 'Niet gevonden';
$TEXT['NOT_INSTALLED'] = 'niet geïnstalleerd';
$TEXT['NO_RESULTS'] = 'Geen resultaten';
$TEXT['OF'] = 'van de';
$TEXT['OLDWBCE'] = '<b style="color:red">Er is een nieuwe versie van WBCE CMS beschikbaar, werk bij naar </b>';
$TEXT['ON'] = 'Op';
$TEXT['OPEN'] = 'Openen';
$TEXT['OPTION'] = 'Optie';
$TEXT['OTHERS'] = 'Anderen';
$TEXT['OUT_OF'] = 'Buiten';
$TEXT['PAGE'] = 'Pagina';
$TEXT['PAGES_DIRECTORY'] = 'Pagina’s-map';
$TEXT['PAGES_PERMISSIONS'] = 'Paginapermissies';
$TEXT['PAGE_EXTENSION'] = 'Pagina-extensie';
$TEXT['PAGE_LANGUAGES'] = 'Meerdere talen';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Paginaniveaulimiet';
$TEXT['PAGE_SPACER'] = 'Pagina-spacer';
$TEXT['PAGE_TITLE'] = 'Paginatitel';
$TEXT['PAGE_TRASH'] = 'Paginaprullenbak';
$TEXT['PARENT'] = 'Ouder';
$TEXT['PASSWORD'] = 'Wachtwoord';
$TEXT['PATH'] = 'Pad';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP-foutmeldingsniveau';
$TEXT['PLEASE_LOGIN'] = 'Inloggen aub';
$TEXT['PLEASE_SELECT'] = 'Selecteer';
$TEXT['POST'] = 'Bericht';
$TEXT['POSTS_PER_PAGE'] = 'Berichten per pagina';
$TEXT['POST_FOOTER'] = 'Bericht-footer';
$TEXT['POST_HEADER'] = 'Bericht-header';
$TEXT['PREVIOUS'] = 'Vorige';
$TEXT['PREVIOUS_PAGE'] = 'Vorige pagina';
$TEXT['PRIVATE'] = 'Aangemeld';
$TEXT['PUBLIC'] = 'Iedereen';
$TEXT['PUBL_END_DATE'] = 'Einddatum';
$TEXT['PUBL_START_DATE'] = 'Startdatum';
$TEXT['READ'] = 'Lees';
$TEXT['READ_MORE'] = 'Lees verder';
$TEXT['REDIRECT_AFTER'] = 'Omleiding na (ms)';
$TEXT['REGISTERED'] = 'Geregistreerd';
$TEXT['RELOAD'] = 'Vernieuwen';
$TEXT['RELOAD_PAGE'] = 'Pagina vernieuwen';
$TEXT['RENAME'] = 'Hernoemen';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Geen upload voor deze bestandstypen';
$TEXT['REQUIRED'] = 'Verplicht';
$TEXT['REQUIREMENT'] = 'Benodigd';
$TEXT['RESET'] = 'Opnieuw';
$TEXT['RESIZE'] = 'Veranderen grootte';
$TEXT['RESTORE'] = 'Backup terugzetten';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Herhaal nieuw wachtwoord';
$TEXT['RETYPE_PASSWORD'] = 'Herhaal wachtwoord';
$TEXT['SAME_WINDOW'] = 'Zelfde scherm';
$TEXT['SAVE'] = 'Opslaan';
$TEXT['SEARCH'] = 'Zoeken';
$TEXT['SEARCHING'] = 'Zoekfunctie';
$TEXT['SECTION'] = 'Sectie';
$TEXT['SECTION_BLOCKS'] = 'Sectieblokken';
$TEXT['SEC_ANCHOR'] = 'Sessie-voorvoegsel';
$TEXT['SEND_DETAILS'] = 'Stuur gegevens';
$TEXT['SERVER_EMAIL'] = 'Server e-mail';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Serverbesturingssysteem';
$TEXT['SESSION_IDENTIFIER'] = 'Sessie-identificatie';
$TEXT['SETTINGS'] = 'Instellingen';
$TEXT['SHORT'] = 'Kort';
$TEXT['SHOW'] = 'Tonen';
$TEXT['SHOW_ADVANCED'] = 'Bekijk geavanceerde opties';
$TEXT['SIGNUP'] = 'Primaire aanmeldgroep';
$TEXT['SIZE'] = 'Grootte';
$TEXT['SMART_LOGIN'] = 'Snel inloggen';
$TEXT['START'] = 'Aanvang';
$TEXT['SUBJECT'] = 'Onderwerp';
$TEXT['SUBMISSION_ID'] = 'Ingezonden bericht';
$TEXT['SUBMITTED'] = 'Ingezonden';
$TEXT['SUCCESS'] = 'Succes';
$TEXT['SYSTEM_DEFAULT'] = 'Standaardinstellingen';
$TEXT['SYSTEM_PERMISSIONS'] = 'Systeembevoegdheden';
$TEXT['TABLE_PREFIX'] = 'Tabelvoorvoegsel';
$TEXT['TARGET'] = 'Doel';
$TEXT['TARGET_FOLDER'] = 'Doelmap';
$TEXT['TEMPLATE'] = 'Template';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Templatebevoegdheden';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Tekstveld';
$TEXT['THEME'] = 'Thema Website-beheer';
$TEXT['TIME'] = 'Tijd';
$TEXT['TIMEZONE'] = 'Tijdzone';
$TEXT['TIME_FORMAT'] = 'Tijdweergave';
$TEXT['COLOR_MODE_CVD'] = 'Rood-groenkleurenblindheid';
$TEXT['VISIBILITY_ICONS'] = 'Paginaboom-pictogrammen';
$TEXT['TITLE'] = 'Titel';
$TEXT['TO'] = 'Aan';
$TEXT['TOP_FRAME'] = 'Bovenste frame';
$TEXT['TRASH_EMPTIED'] = 'Prullenbak geleegd';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Wijzig de CSS-definities in het tekstveld hieronder.';
$TEXT['TYPE'] = 'Type';
$TEXT['UNINSTALL'] = 'Verwijderen';
$TEXT['UNKNOWN'] = 'Onbekend(e)';
$TEXT['UNLIMITED'] = 'Ongelimiteerd';
$TEXT['UP'] = 'Omhoog';
$TEXT['UPGRADE'] = 'Upgraden';
$TEXT['UPLOAD_FILES'] = 'Upload bestand(en)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Gebruiker';
$TEXT['USERNAME'] = 'Gebruikersnaam';
$TEXT['USERS_DELETED'] = 'Gebruiker is gemarkeerd als verwijderd';
$TEXT['VERIFICATION'] = 'Verificatie';
$TEXT['VERSION'] = 'Versie';
$TEXT['VIEW'] = 'Bekijken';
$TEXT['VIEW_DETAILS'] = 'Gegevens bekijken';
$TEXT['VISIBILITY'] = 'Zichtbaarheid';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Standaard afzendermailadres';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Standaard afzendernaam';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Specificeer hieronder een standaard afzenderadres en afzendernaam. Het is aanbevolen om een afzenderadres als: <strong>admin@uwdomein.nl</strong> te gebruiken. Om verspreiding van spam tegen te gaan, kunnen sommige mailproviders (bijv. <em>mail.com</em>) mails verwerpen met een afzenderadres als <em>name@mail.com</em>, die verzonden worden vanaf een relay-server. Onderstaande standaardwaarden worden enkel gebruikt indien geen andere waarden gespecifieerd worden door WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Mailafhandeling';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP-authenticatie';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP-host';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP-wachtwoord';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP-gebruikersnaam';
$TEXT['WEBSITE_DESCRIPTION'] = 'Metatag "Description"';
$TEXT['WEBSITE_FOOTER'] = 'Website-footer';
$TEXT['WEBSITE_HEADER'] = 'Website-header';
$TEXT['WEBSITE_KEYWORDS'] = 'Metatag "Keywords"';
$TEXT['WEBSITE_TITLE'] = 'Metatag "Title"';
$TEXT['WELCOME_BACK'] = 'Welkom terug';
$TEXT['WIDTH'] = 'Breedte';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'CHMOD 777 alle bestanden';
$TEXT['WRITE'] = 'Schrijf';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG-editor';
$TEXT['YES'] = 'Ja';
$TEXT['SELECT_ALL'] = 'alles selecteren';
$TEXT['DESELECT_ALL'] = 'alles deselecteren';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Module voldoet niet aan de eisen';
$HEADING['ADD_CHILD_PAGE'] = 'Toevoegen subpagina';
$HEADING['ADD_GROUP'] = 'Toevoegen groep';
$HEADING['ADD_PAGE'] = 'Toevoegen nieuwe pagina';
$HEADING['ADD_USER'] = 'Toevoegen gebruiker';
$HEADING['ADMINISTRATION_TOOLS'] = 'Beheerfuncties';
$HEADING['CREATE_FOLDER'] = 'Toevoegen nieuwe map';
$HEADING['DEFAULT_SETTINGS'] = 'Standaardinstellingen';
$HEADING['GENERAL_SETTINGS'] = 'Algemene instellingen';
$HEADING['INSTALL_LANGUAGE'] = 'Toevoegen taalbestand';
$HEADING['INSTALL_MODULE'] = 'Toevoegen module';
$HEADING['INSTALL_TEMPLATE'] = 'Toevoegen template';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Taal-bestanden handmatig inschakelen';
$HEADING['INVOKE_MODULE_FILES'] = 'Handmatige module-installatie';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Template-bestanden handmatig inschakelen';
$HEADING['LANGUAGE_DETAILS'] = 'Taalbestandgegevens';
$HEADING['MANAGE_SECTIONS'] = 'Sectiebeheer';
$HEADING['MODIFY_GROUP'] = 'Groepsgegevens';
$HEADING['MODIFY_INTRO_PAGE'] = 'Wijzigen introductiepagina';
$HEADING['MODIFY_PAGE'] = 'Aanpassen pagina';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Pagina-instellingen';
$HEADING['MODIFY_USER'] = 'Gebruikersgegevens';
$HEADING['MODULE_DETAILS'] = 'Modulegegevens';
$HEADING['MY_SETTINGS'] = 'Mijn gegevens';
$HEADING['SEO_SETTINGS'] = 'SEO-instellingen';
$HEADING['SERVER_SETTINGS'] = 'Serverinstellingen';
$HEADING['TEMPLATE_DETAILS'] = 'Templategegevens';
$HEADING['UNINSTALL_LANGUAGE'] = 'Verwijderen taalbestand';
$HEADING['UNINSTALL_MODULE'] = 'Verwijderen module';
$HEADING['UNINSTALL_TEMPLATE'] = 'Verwijderen template';
$HEADING['UPLOAD_FILES'] = 'Uploaden bestanden';
$HEADING['WBMAILER_SETTINGS'] = 'Mailer-instellingen';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>LET OP:</b> de onderstaande mailerinstellingen worden momenteel overschreven door instellingen in het bestand <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Om de onderstaande instellingen te gebruiken, moet u de array in dat bestand uitschakelen.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Fout tijdens het updaten van de add-onbestanden.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Taalbestanden succesvol herladen';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Wanneer modules via FTP worden geüpload (niet aanbevolen), worden de installatiefuncties <code>install</code>, <code>upgrade</code> en <code>uninstall</code> niet automatisch uitgevoerd. Die modules werken dan mogelijk niet goed of worden niet correct verwijderd.<br /><br />Hieronder kunt u de modulefuncties handmatig uitvoeren voor modules die via FTP zijn geüpload.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Waarschuwing: de bestaande module database-informatie zal verloren gaan! Gebruik deze optie alleen indien u ervaring heeft met modules die zijn geupload via FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Modules succesvol herladen';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Nieuwere bestanden overschrijven';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Add-on installatie mislukt. Uw systeem voldoet niet aan de eisen van deze add-on. Om deze situatie te veranderen kunt u de informatie hieronder toepassen.';
$MESSAGE['ADDON_RELOAD'] = 'Update database met informatie uit de add-on bestanden (bijvoorbeeld na FTP-upload).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Templates succesvol herladen';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Onvoldoende rechten om hier te zijn';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Sorry, het wachtwoord kan maximaal eens per uur worden aangepast.';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Het is niet mogelijk uw wachtwoord per e-mail te versturen. Neem contact op met de beheerder';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Het door u opgegeven e-mailadres is niet gevonden in onze database';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Het wachtwoord van dit account kan hier niet opnieuw worden ingesteld. Neem contact op met de beheerder.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Vult u alstublieft uw e-mailadres hieronder in';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Uw gebruikersnaam en wachtwoord zijn naar uw e-mailadres gestuurd';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Sorry, er is niets om af te beelden';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Sorry, u heeft geen bevoegdheden om deze pagina te bekijken';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Kan niet schrijven naar doelmap';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Kan niet deïnstalleren';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Kernmodules kunnen niet worden verwijderd!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Kan niet deïnstalleren: het geselecteerde bestand is in gebruik';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => 'De {{type}} <b>{{type_name}}</b> kan niet verwijderd worden omdat het in gebruik is op %d pagina:',
    'other' => 'De {{type}} <b>{{type_name}}</b> kan niet verwijderd worden omdat het in gebruik is op %d pagina\'s:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'De template <b>{{name}}</b> kan niet verwijderd worden omdat het de standaard-template is.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Het is niet mogelijk de template <b>{{name}}</b> te verwijderen omdat het het standaard admin-thema is.';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Let op: het bestand moet het volgende formaat hebben:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Let op: de bestanden moeten het volgende formaat hebben:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Niet alle velden zijn ingevuld. Probeert u het nog eens';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'De module is niet juist geïnstalleerd!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Niet geïnstalleerd';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Even geduld aub, dit kan even duren.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Probeert u het a.u.b. binnenkort nog eens.';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Veiligheidsrisico! Toegang geweigerd!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Deïnstallatie voltooid';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Website in bewerking';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Deze groep heeft nog leden.';
$MESSAGE['GROUPS_ADDED'] = 'Groep toegevoegd';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Weet u zeker dat u de geselecteerde groep verwijderen wilt (Enkel groepen zonder gebruikers kunnen worden verwijderd)?';
$MESSAGE['GROUPS_DELETED'] = 'Groep verwijderd';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Groepsnaam is niet ingevuld';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Groepnaam is reeds in gebruik';
$MESSAGE['GROUPS_SAVED'] = 'Groep opgeslagen';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Gebruikersnaam of wachtwoord onjuist';
$MESSAGE['LOGIN_BLOCKED'] = 'U bent tijdelijk geblokkeerd vanwege te veel mislukte inlogpogingen. Probeer het later opnieuw.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Te veel inlogpogingen';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Vul hieronder uw gebruikersnaam en wachtwoord in';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Vul uw wachtwoord in';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Vul een gebruikersnaam in';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Hernoemen niet gelukt';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Bestand verwijderd';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'De opgegeven map bestaat niet of is niet toegestaan.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Opgegeven naam van de map bestaat al';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Aanmaken map mislukt';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Opgegeven bestandsnaam bestaat al';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Geen mediabestanden gevonden in de huidige map';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Het verificatienummer (ook wel Captcha genoemd) dat u hebt ingevoerd is incorrect.';
$MESSAGE['PAGES_ADDED'] = 'Pagina toegevoegd';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Vul a.u.b. een menutitel in';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Vul a.u.b. een paginatitel in';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Kan geen bestanden opslaan in de /pages-map (onvoldoende rechten)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Kan geen bestanden verwijderen uit de /pages-map (onvoldoende rechten)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Fout bij herordenen pagina';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Weet u zeker dat u deze pagina wilt verwijderen (en al zijn subpagina’s)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'U heeft niet de rechten om deze pagina aan te passen';
$MESSAGE['PAGES_INTRO_LINK'] = 'Klik hier om de introductiepagina aan te passen';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Kan instellingen niet opslaan in het bestand /pages/intro.php (onvoldoende rechten)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Introductiepagina opgeslagen';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Als laatste aangepast door';
$MESSAGE['PAGES_NOT_FOUND'] = 'Pagina niet gevonden';
$MESSAGE['PAGES_NOT_SAVED'] = 'Fout tijdens opslaan pagina';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Een pagina met dezelfde naam bestaat al';
$MESSAGE['PAGES_REORDERED'] = 'Pagina herordend';
$MESSAGE['PAGES_SAVED'] = 'Pagina opgeslagen';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Pagina-instellingen opgeslagen';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Sectie-instellingen opgeslagen';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Het (huidige) ingevoerde wachtwoord is niet correct';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Details opgeslagen';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Ongeldige wachtwoordtekens gebruikt';
$MESSAGE['PREFERENCES_LOCKED'] = 'De gegevens van dit account kunnen alleen door de beheerder worden gewijzigd.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Wachtwoord gewijzigd';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'De aanpassing is mislukt.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'De aanpassing is opgeslagen.';
$MESSAGE['RECORD_NEW_SAVED'] = 'De toevoeging is opgeslagen';
$MESSAGE['SESSION_EXPIRED'] = 'Uw sessie is verlopen. Vernieuw de pagina en log opnieuw in – wijzigingen die nog niet zijn opgeslagen gaan daarbij verloren.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Uw sessie is verlopen – de laatste actie is niet uitgevoerd, er is niets opgeslagen. Vernieuw de pagina en log opnieuw in.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Uw sessie verloopt over %s. Sla uw wijzigingen op of verleng de sessie.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Deze pagina stond te lang open en de beveiligingssleutel is verlopen – de laatste actie is niet uitgevoerd. Vernieuw de pagina en probeer het opnieuw.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'nog %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d te veel';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Deze waarde is ongeldig';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Opgelet: sla eerst de wijzigingen op die u eventueel zojuist heeft aangebracht!';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Dit veld is verplicht';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Poort 587 hoort bij STARTTLS, poort 465 bij SSL/TLS. Kies de passende versleuteling of poort.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Dit is een voorbeeldadres (example.com, .test, .invalid …): daarmee kan geen e-mail worden verzonden of ontvangen.';
$MESSAGE['SETTINGS_SAVED'] = 'Instellingen opgeslagen';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Het configuratiebestand kan niet worden geopend';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Het configuratiebestand kan niet worden opgeslagen';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Opgelet: dit is alleen bedoeld voor testdoeleinden!';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Beste {LOGIN_DISPLAY_NAME},

deze mail is aan u verzonden omdat u de \'wachtwoord vergeten\' functie heeft gebruikt.

Uw nieuwe {LOGIN_WEBSITE_TITLE} inloggegevens zijn:

Loginname: {LOGIN_NAME}
Wachtwoord: {LOGIN_PASSWORD}

Let op: dit is een automatisch aangemaakt nieuw wachtwoord. Uw oude wachtwoord is niet meer geldig!

Heeft u vragen of opmerkingen, neem dan contact op met de websitebeheerder.

Het is aan te raden om uw browser-cache te legen voordat u het nieuwe wachtwoord gebruikt..

------------------------------------
This message was automatic generated';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Uw inloggegevens...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'U moet een e-mailadres invullen';
$MESSAGE['START_CURRENT_USER'] = 'U bent ingelogd als';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Waarschuwing, de installatiemap bestaat nog steeds. U dient deze te verwijderen om veiligheidsrisico’s te vermijden!';
$MESSAGE['START_VAR_EXPOSED'] = 'De map var/ (logs, back-ups, caches) is via het web leesbaar.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess is aanwezig, maar wordt door de webserver niet toegepast.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess ontbreekt en kon niet worden aangemaakt — upload het bestand of maak var/ schrijfbaar.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Blokkeer var/ in de configuratie van de webserver:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Geen toegang tot de serverconfiguratie? Stuur deze regels naar uw hostingprovider.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Geüploade SVG-, HTML- en XML-bestanden zijn niet beschermd.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Als zo\'n bestand rechtstreeks in de browser wordt geopend, kan het met uw rechten een script uitvoeren. De webserver past media/.htaccess niet toe: de headers Content-Security-Policy (sandbox) en X-Content-Type-Options (nosniff) komen niet aan. Voeg ze toe in de configuratie van de webserver:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'De integriteitscontrole is mislukt, neem contact op met de beheerder of het WBCE-forum';
$MESSAGE['START_WB_URL_SLASH'] = 'Verwijder de schuine streep aan het einde van WB_URL in het bestand config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Welkom bij het websitebeheer';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Attentie: om de template aan te passen moet u naar de instellingensectie';
$MESSAGE['TESTMAIL_SUCCESS'] = 'De mailserver heeft de testmail aan <code>%s</code> aangenomen. Controleer die inbox: pas als de mail daar aankomt, werkt alles.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'De testmail aan <code>%s</code> is doorgegeven aan de mailfunctie van de server (PHP mail). Of hij wordt afgeleverd, ziet u alleen in de inbox.';
$MESSAGE['TESTMAIL_REASON'] = 'Reden: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'De testmail gaat naar %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'De testmail kon niet worden verzonden naar <code>%s</code>.<br />Controleer uw instellingen en probeer het opnieuw.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'De mailserver antwoordt niet. Controleer de versleuteling en de poort (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'De bestanden zijn geüpload';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Het geüploade bestand is groter dan de waarde upload_max_filesize in php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Het geüploade bestand is groter dan de waarde MAX_FILE_SIZE uit het HTML-formulier';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Het bestand is slechts gedeeltelijk geüpload';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Er is geen bestand geüpload';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Een tijdelijke map ontbreekt';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Het bestand kon niet naar schijf worden geschreven';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Uploaden gestopt door een extensie';
$MESSAGE['USERS_ADDED'] = 'Gebruiker toegevoegd';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Attentie: vul alleen de bovenstaande velden in wanneer u het wachtwoord van de gebruiker wilt veranderen';
$MESSAGE['USERS_DELETED'] = 'Gebruiker verwijderd';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Het ingevoerde e-mailadres is al in gebruik';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Het ingevoerde e-mailadres is niet correct';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'De gebruikersnaam bevat ongeldige tekens';
$MESSAGE['USERS_NO_GROUP'] = 'Geen groep geselecteerd';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'De ingevoerde wachtwoorden komen niet overeen';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Het ingevoerde wachtwoord is te kort';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Het ingevoerde wachtwoord is te lang (hoogstens 72 tekens)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Een ander account gebruikt deze weergavenaam al';
$MESSAGE['USERS_SAVED'] = 'Gebruiker opgeslagen';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'De ingevoerde gebruikersnaam is al in gebruik';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'De ingevoerde gebruikersnaam is te kort';
$MESSAGE['INVALID_SESSION_NAME'] = 'De ingevoerde sessie-ID bevat ongeldige tekens. Alleen kleine letters, cijfers en een streepje zijn toegestaan.';


$OVERVIEW['ADMINTOOLS'] = 'Diverse extra beheerinstellingen.';
$OVERVIEW['GROUPS'] = 'Beheren van de gebruikersgroepen en hun rechten.';
$OVERVIEW['HELP'] = 'Uitgebreide hulp voor het gebruik van dit systeem.';
$OVERVIEW['LANGUAGES'] = 'Beheren van de aanwezige taalbestanden.';
$OVERVIEW['MEDIA'] = 'Beheren van bestanden in de Media-map.';
$OVERVIEW['MODULES'] = 'Beheren van modules die extra functies toevoegen aan uw site.';
$OVERVIEW['PAGES'] = 'Aanmaken en beheren van de sitestructuur en pagina’s.';
$OVERVIEW['PREFERENCES'] = 'Beheren van uw persoonlijk profiel.';
$OVERVIEW['SETTINGS'] = 'Beheren van de technische website-instellingen.';
$OVERVIEW['START'] = 'Websitebeheer';
$OVERVIEW['TEMPLATES'] = 'Beheren van de templates die u kunt toepassen.';
$OVERVIEW['USERS'] = 'Beheren van de gebruikers van uw website.';
$OVERVIEW['VIEW'] = 'Bekijk uw website zoals deze voor bezoekers te zien is (in een afzonderlijk venster).';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = '%s "%s" gedetecteerd.';
$SIGNAL['ADDON_STAGED']          = '%s "%s" is geüpload — klaar om te installeren.';
$SIGNAL['ADDON_UNSTAGED']        = '%s "%s" is gedeïnstalleerd en naar de stagingmap verplaatst.';
$SIGNAL['ADDON_DELETED']         = '%s "%s" is permanent verwijderd.';
$SIGNAL['ADDON_DELETE_ERROR']    = '%s "%s" kon niet permanent worden verwijderd — controleer rechten.';
$SIGNAL['ADDON_ACTIVATED']       = '%s "%s" is geactiveerd.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s "%s" is gedeactiveerd.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = 'Archief van %s "%s" succesvol uitgepakt.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = 'Uitpakken van %s "%s" mislukt.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Geblokkeerd door CodeVet: %s "%s" bevat niet-toegestane code en is niet klaargezet.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet-melding voor %s "%s": opvallende maar niet-geblokkeerde code gevonden — controleer de bron.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s "%s" succesvol gedownload.';
$SIGNAL['ADDON_FETCH_ERROR']     = 'Download van %s "%s" mislukt.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s "%s": vereiste voldaan.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s "%s": vereiste niet voldaan — installatie afgebroken.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s "%s" succesvol geïnstalleerd.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s "%s" succesvol bijgewerkt.';
$SIGNAL['ADDON_DB_ERROR']        = '%s "%s": databasefout opgetreden.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s "%s": script succesvol uitgevoerd.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s "%s": geen script gevonden (overgeslagen).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s "%s": script gaf een foutmelding.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s "%s" van schijf verwijderd.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s "%s": succesvol opnieuw geladen vanaf schijf.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = '%s "%s" kan niet worden gedeïnstalleerd — nog in gebruik.';
$SIGNAL['ADDON_IS_CORE']         = '%s "%s" kan niet worden gedeïnstalleerd — kerncomponent.';
$SIGNAL['ADDON_IS_DEFAULT']      = '%s "%s" kan niet worden gedeïnstalleerd — momenteel standaard.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Kan niet schrijven naar %s "%s" — controleer maprechten.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s "%s" is al up-to-date.';
$SIGNAL['ADDON_TYPE_module']      = 'module';
$SIGNAL['ADDON_TYPE_template']    = 'template';
$SIGNAL['ADDON_TYPE_language']    = 'taal';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s "%s" is up-to-date.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s "%s" niet gevonden.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s "%s": info.php ontbreekt of is ongeldig.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Uploadfout voor "%s": zie details hieronder.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Uploadfout: "%s" overschrijdt de serverlimiet.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Uploadfout: "%s" overschrijdt de formulierlimiet.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Uploadfout: "%s" is slechts gedeeltelijk geüpload.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Uploadfout: geen bestand geselecteerd.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Uploadfout: tijdelijke map ontbreekt op de server.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Uploadfout: "%s" kon niet naar schijf worden geschreven.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Uploadfout: een PHP-extensie heeft de upload van "%s" gestopt.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Uploadfout: onbekende fout bij "%s".';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Map `%s` en alle inhoud succesvol verwijderd.';
$SIGNAL['RM_FILE_OK']                = 'Bestand `%s` succesvol verwijderd.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Pad `%s` bestaat niet.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Map `%s` bestaat maar is niet leesbaar.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` kon niet worden verwijderd (rechten, vergrendeld of andere fout).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Toegang geweigerd bij `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Map `%s` of een bestand daarin kon niet worden verwijderd.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'De naam van de website. Hij verschijnt in het browsertabblad en in zoekresultaten, zolang een pagina geen eigen titel heeft.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Standaard <meta:description> voor alle pagina\'s die er zelf geen hebben. Zoekmachines tonen hem vaak als tekst onder het resultaat.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Standaard trefwoorden <meta:keywords>, gescheiden door komma\'s. De grote zoekmachines gebruiken ze nauwelijks nog.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Tekst of HTML die de template op zijn kopregel-plek uitvoert, bijv. een slogan. Of en waar hij verschijnt, bepaalt de template.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Tekst of HTML voor de voettekst van de template, bijv. copyright of een link naar het colofon. Of en waar hij verschijnt, bepaalt de template.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Ingeschakeld blijven verwijderde pagina\'s gemarkeerd in de paginaboom staan en kunnen ze worden hersteld. Uitgeschakeld is een verwijderde pagina meteen definitief weg.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Toont bij het aanroepen van het domein eerst een eigen startpagina (intro), nog vóór de homepage. Uitgeschakeld is die voor bezoekers en zoekmachines niet meer bereikbaar.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Elke gebruiker krijgt in het mediagedeelte een eigen map en ziet alleen die. Beheerders zien nog steeds alles.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Hoe diep pagina\'s in elkaar genest mogen worden. Bij 1 zijn er alleen hoofdpagina\'s zonder subpagina\'s.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Indien ingeschakeld, kan aan elke pagina in haar instellingen een taal worden toegewezen.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Pagina\'s kunnen aan een van meerdere menu\'s van de template worden toegewezen, bijv. hoofd- of voetmenu. De template moet meerdere menu\'s aanbieden.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Maakt het mogelijk om aan een pagina meerdere secties (modules) toe te voegen, ze te verwijderen en te herschikken. Uitgeschakeld houdt elke pagina de secties die ze heeft.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Secties kunnen aan een lay-outgebied van de template worden toegewezen, bijv. "Inhoud" of "Zijbalk". De template moet meerdere blokken aanbieden.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Ingeschakeld stuurt het aanroepen van het domein door naar het adres van de eerste pagina. Uitgeschakeld verschijnt de eerste pagina direct onder het domein.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Bezoekers kunnen op de website inloggen, bijv. voor privépagina\'s of pagina\'s die alleen voor geregistreerde gebruikers zichtbaar zijn.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'De groep waarin zelf geregistreerde gebruikers komen. "Uit" zet zelfregistratie uit. (De beheerdersgroep staat nooit ter keuze.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Het inlogformulier op de website krijgt bij elke aanroep willekeurige veldnamen. Dat bemoeilijkt geautomatiseerde inlogpogingen en het automatisch invullen door de browser. De backend-login blijft ongewijzigd.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Zo lang blijft een melding na het opslaan staan voordat het terug gaat, in milliseconden. 0 betekent meteen, -1 betekent geen automatische doorverwijzing (terug-knop).';
$HINT['SETTINGS_SEARCH']                     = 'Wie de zoekfunctie van de website mag gebruiken. Al het andere over het zoeken staat in de admin-tool WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'De standaardtaal van de website en de backend. Gebruikers kunnen in hun voorkeuren een eigen taal kiezen.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'De tijdzone waarin datum en tijd worden getoond. Gebruikers kunnen in hun voorkeuren een eigen tijdzone kiezen.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Dit is een vaste afwijking uit een eerdere versie, zonder zomertijd. Kies de werkelijke tijdzone (bijv. Europe/Amsterdam).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Hoe datums worden getoond, zolang een gebruiker geen eigen notatie heeft gekozen.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Hoe tijden worden getoond, zolang een gebruiker geen eigen notatie heeft gekozen.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'De template van de website. Afzonderlijke pagina\'s kunnen in hun instellingen een andere template gebruiken.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'De template van het beheergedeelte (backend).';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'De editor voor tekstsecties. "Geen" toont een eenvoudig tekstveld voor pure HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'De tekencodering van de uitvoer. UTF-8 dekt alle talen; een wijziging past bestaande inhoud niet automatisch aan.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Welke PHP-fouten en -waarschuwingen op de pagina verschijnen. Op een openbare website horen ze onderdrukt te zijn (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'De naam van de sessiecookie. Alleen kleine letters, cijfers, underscore en koppelteken. Een wijziging meldt alle ingelogde gebruikers af.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Voorvoegsel voor de ankers van de secties, bijv. "wbce_" geeft "#wbce_12". Leeg laten om geen ankers uit te voeren.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Dit teken vervangt spaties in de adressen van nieuwe pagina\'s, bijv. "-": van "Over ons" wordt "over-ons".';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'De map voor de paginabestanden, bijv. "/pages". Bestaande pagina\'s worden bij een wijziging niet verplaatst.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'De map voor geüploade bestanden, bijv. "/media". Bestaande bestanden worden bij een wijziging niet verplaatst.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'De bestandsextensie van de paginabestanden, meestal ".php". Geldt alleen voor nieuw aangemaakte pagina\'s.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Het besturingssysteem van de webserver. Windows kent geen Unix-bestandsrechten, daarom zijn de velden daarvoor dan verborgen.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Bestandsextensies die in het mediagedeelte niet geüpload mogen worden, gescheiden door komma\'s. Patronen zoals "ph.*?" dekken meerdere extensies.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'De toegangsrechten waarmee WBCE nieuwe bestanden aanmaakt.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'De toegangsrechten waarmee WBCE nieuwe mappen aanmaakt.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Afzender van alle systeem-e-mails (wachtwoord vergeten, registratie, formulieren). Het liefst een echte mailbox op uw eigen domein, anders belanden de mails snel in de spam.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'De naam die de ontvanger als afzender ziet.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '"PHP MAIL" gebruikt de mailfunctie van de server. "SMTP" verstuurt via een eigen mailserver en komt meestal betrouwbaarder aan.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Het adres van de mailserver, bijv. "smtp.example.com".';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'De poort van de mailserver, meestal 587 (STARTTLS) of 465 (SSL/TLS); de keuze van de versleuteling vult hem in. Leeg betekent: standaard.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'De versleuteling van de verbinding met de mailserver. Die moet bij de poort passen.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Inschakelen als de mailserver een login vereist. Dat is bijna altijd het geval.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'De gebruikersnaam voor de mailserver, meestal het volledige e-mailadres.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Het wachtwoord voor de mailserver. Leeg laten om het opgeslagen wachtwoord te behouden.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Voor iedereen zichtbaar';
$HINT['VISIBILITY_HIDDEN']                    = 'Verborgen in alle menu\'s';
$HINT['VISIBILITY_PRIVATE']                   = 'Alleen met rechten zichtbaar en toegankelijk';
$HINT['VISIBILITY_REGISTERED']                = 'Voor iedereen zichtbaar in menu\'s, toegang alleen met rechten';
$HINT['VISIBILITY_NONE']                      = 'Niet zichtbaar en niet toegankelijk';
$HINT['COLOR_MODE_CVD']                       = 'Gebruikt kleuren die ook bij rood-groenkleurenblindheid te onderscheiden zijn';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'De standaard voor iedereen. Elke gebruiker kan bij „Mijn gegevens” eigen pictogrammen en de kleuren voor rood-groenkleurenblindheid kiezen.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Hiermee logt u in. Alleen een beheerder kan hem wijzigen.';
