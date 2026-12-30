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
$language_code     = 'SV';
$language_name     = 'Swedish';
$native_name       = 'Svenska';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Markus Eriksson, Peppe Bergqvist';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Rättigheter';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Tillägg';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Du är här: ';
$MENU['FORGOT'] = 'Skicka inloggningsuppgifter';
$MENU['GROUP'] = 'Grupp';
$MENU['GROUPS'] = 'Grupper';
$MENU['HELP'] = 'Hjälp';
$MENU['LANGUAGES'] = 'Språk';
$MENU['LOGIN'] = 'Logga in';
$MENU['LOGOUT'] = 'Logga ut';
$MENU['MEDIA'] = 'Mediabibliotek';
$MENU['MODULES'] = 'Moduler';
$MENU['PAGES'] = 'Sidor';
$MENU['PREFERENCES'] = 'Mina uppgifter';
$MENU['SETTINGS'] = 'Inställningar';
$MENU['START'] = 'Hem';
$MENU['TEMPLATES'] = 'Mallar';
$MENU['USERS'] = 'Användare';
$MENU['VIEW'] = 'Visa sida';


$TEXT['ACTIONS'] = 'Åtgärder';
$TEXT['ACTIVE'] = 'Aktiv';
$TEXT['ADD'] = 'Lägg till';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Lägg till sektion';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administration';
$TEXT['ADMINISTRATION_TOOL'] = 'Administrationsverktyg';
$TEXT['ADMINISTRATORS'] = 'Administratorer';
$TEXT['ADVANCED'] = 'Avancerat';
$TEXT['ALLOWED_VIEWERS'] = 'Tillåtna att se';
$TEXT['ANCHOR'] = 'Ankare';
$TEXT['APP_NAME'] = 'Namn på applikation';
$TEXT['ARE_YOU_SURE'] = 'Är du säker?';
$TEXT['AUTHOR'] = 'Författare';
$TEXT['BACK'] = 'Tillbaka';
$TEXT['BACKEND'] = 'Administration';
$TEXT['BACKUP'] = 'Säkerhetskopia';
$TEXT['BASIC'] = 'Standard';
$TEXT['BLOCK'] = 'Block';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Skickar testmejl…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Kontrollera e-postinställningarna';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Avbryt';
$TEXT['CAP_EDIT_CSS'] = 'Redigera CSS';
$TEXT['CHANGE'] = 'Ändra';
$TEXT['CHANGES'] = 'Ändringar';
$TEXT['CHANGE_SETTINGS'] = 'Ändra inställningar';
$TEXT['CHARACTERS'] = 'Tecken';
$TEXT['CHARSET'] = 'Typsnitt';
$TEXT['CLOSE'] = 'Stäng';
$TEXT['CODE'] = 'Kod';
$TEXT['CODE_SNIPPET'] = 'Kodsnutt';
$TEXT['COLLAPSE'] = 'Stäng';
$TEXT['COMMENT'] = 'Kommentar';
$TEXT['COMMENTS'] = 'Kommentarer';
$TEXT['CREATE_FOLDER'] = 'Skapa mapp';
$TEXT['CURRENT'] = 'Nuvarande';
$TEXT['CURRENT_PAGE'] = 'Nuvarande sida';
$TEXT['CURRENT_PASSWORD'] = 'Nuvarande lösenord';
$TEXT['CUSTOM'] = 'Sedvanlig';
$TEXT['DATABASE'] = 'Databas';
$TEXT['DATE'] = 'Datum';
$TEXT['DATE_FORMAT'] = 'Datumformat';
$TEXT['DEFAULT'] = 'Standard';
$TEXT['DEFAULT_CHARSET'] = 'Standardtypsnitt';
$TEXT['DELETE'] = 'Radera';
$TEXT['DELETED'] = 'Raderat';
$TEXT['DELETE_DATE'] = 'Raderingsdatum';
$TEXT['DESCRIPTION'] = 'Beskrivning';
$TEXT['DESIGNED_FOR'] = 'Skapad för';
$TEXT['DIRECTORIES'] = 'Mappar';
$TEXT['DISABLED'] = 'Inaktiverad';
$TEXT['DISPLAY_NAME'] = 'Visa namn';
$TEXT['EMAIL'] = 'E-post';
$TEXT['ENABLED'] = 'Aktiverad';
$TEXT['END'] = 'Stopp';
$TEXT['ERROR'] = 'FEL';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Använd systemets standard (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Dölj alla fel och meddelanden (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Visa alla fel och meddelanden (utveckling)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Visa fel, dölj meddelanden';
$TEXT['EXECUTE'] = 'Köra script';
$TEXT['EXPAND'] = 'Öppna';
$TEXT['EXTEND_SESSION'] = 'Förläng sessionen';
$TEXT['EXTENSION'] = 'Filtillägg';
$TEXT['FIELD'] = 'Fält';
$TEXT['FILE'] = 'Fil';
$TEXT['FILENAME'] = 'Filnamn';
$TEXT['FILES'] = 'Filer';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Rättigheter filsystem';
$TEXT['FOLDER'] = 'Mapp';
$TEXT['FOOTER'] = 'Fot';
$TEXT['FORGOTTEN_DETAILS'] = 'Glömt dina uppgifter?';
$TEXT['FORGOT_DETAILS'] = 'Glömt dina uppgifter?';
$TEXT['FROM'] = 'Från';
$TEXT['FRONTEND'] = 'Front-end';
$TEXT['FUNCTION'] = 'Funktion';
$TEXT['GO_TO_NEW_PAGE'] = 'Gå till den nya sidan';
$TEXT['GROUP'] = 'Grupp';
$TEXT['HEADER'] = 'Huvud';
$TEXT['HEADING'] = 'Rubrik';
$TEXT['HEADING_ADD_USER'] = 'Lägg till användare';
$TEXT['HEADING_MODIFY_USER'] = 'Ändra användare';
$TEXT['HEADING_CSS_FILE'] = 'Aktuell modulfil: ';
$TEXT['HEIGHT'] = 'Höjd';
$TEXT['HIDDEN'] = 'Gömd';
$TEXT['HIDE'] = 'Göm';
$TEXT['HIDE_ADVANCED'] = 'Göm avancerade val';
$TEXT['HOME'] = 'Hem';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Omstyrning hemsida';
$TEXT['HOME_FOLDER'] = 'Personlig mapp';
$TEXT['HOME_FOLDERS'] = 'Personliga mappar';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Bild';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'För att installera eller uppdatera ett språk, kopiera språkfilen (till exempel DE.php) och flaggans SVG-fil (till exempel DE.svg) till mappen /languages <strong>via FTP</strong>. Klicka sedan på knappen för att läsa om.';
$TEXT['INLINE'] = 'Aktiverad';
$TEXT['INSTALL'] = 'Installera';
$TEXT['INSTALLATION'] = 'Installation';
$TEXT['INSTALLATION_URL'] = 'Installationsadress';
$TEXT['INSTALLED'] = 'installerad';
$TEXT['INTRO'] = 'Inledning';
$TEXT['INTRO_PAGE'] = 'Förstasida';
$TEXT['KEYWORDS'] = 'Nyckelord';
$TEXT['LANGUAGE'] = 'Språk';
$TEXT['LENGTH'] = 'Längd';
$TEXT['LEVEL'] = 'Nivå';
$TEXT['LICENSE'] = 'Licens';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Visa val';
$TEXT['LOGGED_IN'] = 'Inloggad';
$TEXT['LOGIN'] = 'Logga In';
$TEXT['LONG'] = 'Brödtext';
$TEXT['LOOP'] = 'Slinga';
$TEXT['MAIN'] = 'Huvudmenyn';
$TEXT['MANAGE'] = 'Behandla';
$TEXT['MEDIA_DIRECTORY'] = 'Media mapp';
$TEXT['MENU'] = 'Meny';
$TEXT['MENU_TITLE'] = 'Menyns titel';
$TEXT['MESSAGE'] = 'Meddelande';
$TEXT['MODIFY'] = 'Ändra';
$TEXT['MODIFY_CONTENT'] = 'Redigera innehåll';
$TEXT['MODIFY_SETTINGS'] = 'Redigera inställningar';
$TEXT['MODULE_PERMISSIONS'] = 'Modultillåtelse';
$TEXT['MOVE_DOWN'] = 'Flytta Ner';
$TEXT['MOVE_UP'] = 'Flytta Upp';
$TEXT['MULTIPLE_MENUS'] = 'Flera menyer';
$TEXT['MULTISELECT'] = 'Flerval';
$TEXT['NAME'] = 'Namn';
$TEXT['NEED_CURRENT_PASSWORD'] = 'bekräfta med nuvarande lösenord';
$TEXT['NEED_TO_LOGIN'] = 'Logga in?';
$TEXT['NEW_PASSWORD'] = 'Nytt lösenord';
$TEXT['NEW_WINDOW'] = 'Nytt fönster';
$TEXT['NEXT'] = 'Nästa';
$TEXT['NEXT_PAGE'] = 'Nästa sida';
$TEXT['NO'] = 'Nej';
$TEXT['NONE'] = 'Ingen';
$TEXT['NONE_FOUND'] = 'Inget hittades';
$TEXT['NOT_FOUND'] = 'Hittades inte';
$TEXT['NOT_INSTALLED'] = 'inte installerad';
$TEXT['NO_RESULTS'] = 'Inget resultat';
$TEXT['OF'] = 'Av';
$TEXT['OLDWBCE'] = '<b style="color:red">En ny version av WBCE CMS finns, uppdatera till </b>';
$TEXT['ON'] = 'Den';
$TEXT['OPEN'] = 'Öppna';
$TEXT['OPTION'] = 'Val';
$TEXT['OTHERS'] = 'Andra';
$TEXT['OUT_OF'] = 'Utav';
$TEXT['PAGE'] = 'Sida';
$TEXT['PAGES_DIRECTORY'] = 'Sidors mapp';
$TEXT['PAGES_PERMISSIONS'] = 'Sidbehörigheter';
$TEXT['PAGE_EXTENSION'] = 'Sidors filändelse';
$TEXT['PAGE_LANGUAGES'] = 'Sidors språk';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Sidnivå gräns';
$TEXT['PAGE_SPACER'] = 'Mellanrum sida';
$TEXT['PAGE_TITLE'] = 'Sidans titel';
$TEXT['PAGE_TRASH'] = 'Papperskorg';
$TEXT['PARENT'] = 'Underliggande till';
$TEXT['PASSWORD'] = 'Lösenord';
$TEXT['PATH'] = 'Sökväg';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP felrapport nivå';
$TEXT['PLEASE_LOGIN'] = 'Logga in';
$TEXT['PLEASE_SELECT'] = 'Vänligen välj';
$TEXT['POST'] = 'Nyhet';
$TEXT['POSTS_PER_PAGE'] = 'Inlägg per sida';
$TEXT['POST_FOOTER'] = 'Nyhet fot';
$TEXT['POST_HEADER'] = 'Nyhet huvud';
$TEXT['PREVIOUS'] = 'Föregående';
$TEXT['PREVIOUS_PAGE'] = 'Föregående sida';
$TEXT['PRIVATE'] = 'Privat';
$TEXT['PUBLIC'] = 'Offentligt';
$TEXT['PUBL_END_DATE'] = 'Slutdatum';
$TEXT['PUBL_START_DATE'] = 'Startdatum';
$TEXT['READ'] = 'Läs';
$TEXT['READ_MORE'] = 'Läs mer';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Registrerad';
$TEXT['RELOAD'] = 'Ladda Om';
$TEXT['RELOAD_PAGE'] = 'Ladda om sidan';
$TEXT['RENAME'] = 'Döp om';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Otillåtna filtyper';
$TEXT['REQUIRED'] = 'Obligatoriskt';
$TEXT['REQUIREMENT'] = 'Krav';
$TEXT['RESET'] = 'Ångra';
$TEXT['RESIZE'] = 'Storleksändra';
$TEXT['RESTORE'] = 'Återställ';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Nytt lösenord igen';
$TEXT['RETYPE_PASSWORD'] = 'Skriv lösenordet igen';
$TEXT['SAME_WINDOW'] = 'Samma fönster';
$TEXT['SAVE'] = 'Spara';
$TEXT['SEARCH'] = 'Sök';
$TEXT['SEARCHING'] = 'Söker';
$TEXT['SECTION'] = 'Sektion';
$TEXT['SECTION_BLOCKS'] = 'Sektioner block';
$TEXT['SEC_ANCHOR'] = 'Text för sektionsankare';
$TEXT['SEND_DETAILS'] = 'Skicka uppgifter';
$TEXT['SERVER_EMAIL'] = 'Server e-post';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Serveroperativsystem';
$TEXT['SESSION_IDENTIFIER'] = 'Sessionsidentifierare';
$TEXT['SETTINGS'] = 'Inställningar';
$TEXT['SHORT'] = 'Ingress';
$TEXT['SHOW'] = 'Visa';
$TEXT['SHOW_ADVANCED'] = 'Visa avancerade val';
$TEXT['SIGNUP'] = 'Registrera';
$TEXT['SIZE'] = 'Storlek';
$TEXT['SMART_LOGIN'] = 'Smart inloggning';
$TEXT['START'] = 'Starta';
$TEXT['SUBJECT'] = 'Ämne';
$TEXT['SUBMISSION_ID'] = 'Inskickning ID';
$TEXT['SUBMITTED'] = 'Inskickat';
$TEXT['SUCCESS'] = 'Lyckades';
$TEXT['SYSTEM_DEFAULT'] = 'Systemets standard';
$TEXT['SYSTEM_PERMISSIONS'] = 'Systemtillåtelse';
$TEXT['TABLE_PREFIX'] = 'Tabell prefix';
$TEXT['TARGET'] = 'Målfönster';
$TEXT['TARGET_FOLDER'] = 'Målmapp';
$TEXT['TEMPLATE'] = 'Mall';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Tillåtelse mallar';
$TEXT['TEXT'] = 'Text';
$TEXT['TEXTAREA'] = 'Textruta';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Tid';
$TEXT['TIMEZONE'] = 'Tidzon';
$TEXT['TIME_FORMAT'] = 'Tidsformat';
$TEXT['COLOR_MODE_CVD'] = 'Rödgrön färgblindhet';
$TEXT['VISIBILITY_ICONS'] = 'Ikoner i sidträdet';
$TEXT['TITLE'] = 'Titel';
$TEXT['TO'] = 'Till';
$TEXT['TOP_FRAME'] = 'Top frame';
$TEXT['TRASH_EMPTIED'] = 'Papperskorgen tömd';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Redigera CSS-definitionerna i textfältet nedan.';
$TEXT['TYPE'] = 'Typ';
$TEXT['UNINSTALL'] = 'Avinstallera';
$TEXT['UNKNOWN'] = 'Okänd';
$TEXT['UNLIMITED'] = 'Obegränsat';
$TEXT['UP'] = 'Upp';
$TEXT['UPGRADE'] = 'Uppgradering';
$TEXT['UPLOAD_FILES'] = 'Ladda upp filer';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Användare';
$TEXT['USERNAME'] = 'Användarnamn';
$TEXT['USERS_DELETED'] = 'Användaren är markerad som raderad';
$TEXT['VERIFICATION'] = 'Verifikation';
$TEXT['VERSION'] = 'Version';
$TEXT['VIEW'] = 'Visa';
$TEXT['VIEW_DETAILS'] = 'Visa detaljer';
$TEXT['VISIBILITY'] = 'Synlighetsgrad';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Standardavsändare';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Standardavsändarnamn';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Ange nedan en standardadress för ”FROM” och ett avsändarnamn. En adress som <strong>admin@dindoman.se</strong> rekommenderas. Vissa leverantörer (t.ex. <em>mail.com</em>) kan av skräppostskäl avvisa mejl med en FROM-adress som <em>name@mail.com</em> som skickas via en främmande server.<br /><br />Standardvärdena används bara om WBCE CMS inte anger andra.';
$TEXT['WBMAILER_FUNCTION'] = 'Sändningsmetod';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP-server';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP-lösenord';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP-användarnamn';
$TEXT['WEBSITE_DESCRIPTION'] = 'Websitens beskrivning';
$TEXT['WEBSITE_FOOTER'] = 'Websitens fot';
$TEXT['WEBSITE_HEADER'] = 'Websitens huvud';
$TEXT['WEBSITE_KEYWORDS'] = 'Websitens nyckelord';
$TEXT['WEBSITE_TITLE'] = 'Websitens titel';
$TEXT['WELCOME_BACK'] = 'Välkommen tillbaka';
$TEXT['WIDTH'] = 'Bredd';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Skrivrättigheter filer';
$TEXT['WRITE'] = 'Skriv';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG redigerare';
$TEXT['YES'] = 'Ja';
$TEXT['SELECT_ALL'] = 'markera alla';
$TEXT['DESELECT_ALL'] = 'avmarkera alla';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Tilläggets krav är inte uppfyllda';
$HEADING['ADD_CHILD_PAGE'] = 'Lägg till undersida';
$HEADING['ADD_GROUP'] = 'Skapa ny grupp';
$HEADING['ADD_PAGE'] = 'Skapa ny sida';
$HEADING['ADD_USER'] = 'Skapa ny användare';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administrationsverktyg';
$HEADING['CREATE_FOLDER'] = 'Skapa ny mapp';
$HEADING['DEFAULT_SETTINGS'] = 'Standardinställningar';
$HEADING['GENERAL_SETTINGS'] = 'Generella inställningar';
$HEADING['INSTALL_LANGUAGE'] = 'Installera språk';
$HEADING['INSTALL_MODULE'] = 'Installera modul';
$HEADING['INSTALL_TEMPLATE'] = 'Installera mall';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Kör språkfiler manuellt';
$HEADING['INVOKE_MODULE_FILES'] = 'Kör modulfiler manuellt';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Kör mallfiler manuellt';
$HEADING['LANGUAGE_DETAILS'] = 'Språkdetaljer';
$HEADING['MANAGE_SECTIONS'] = 'Redigera sektioner';
$HEADING['MODIFY_GROUP'] = 'Ändra grupp';
$HEADING['MODIFY_INTRO_PAGE'] = 'Ändra Förstasidan';
$HEADING['MODIFY_PAGE'] = 'Ändra sida';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Ändra sidans inställningar';
$HEADING['MODIFY_USER'] = 'Ändra användare';
$HEADING['MODULE_DETAILS'] = 'Moduldetaljer';
$HEADING['MY_SETTINGS'] = 'Mina uppgifter';
$HEADING['SEO_SETTINGS'] = 'SEO-inställningar';
$HEADING['SERVER_SETTINGS'] = 'Server Inställningar';
$HEADING['TEMPLATE_DETAILS'] = 'Malldetaljer';
$HEADING['UNINSTALL_LANGUAGE'] = 'Avinstallera språk';
$HEADING['UNINSTALL_MODULE'] = 'Avinstallera modul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Avinstallera mall';
$HEADING['UPLOAD_FILES'] = 'Ladda Upp fil(er)';
$HEADING['WBMAILER_SETTINGS'] = 'E-postinställningar';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>OBS:</b> e-postinställningarna nedan åsidosätts för närvarande av inställningar i filen <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />För att använda inställningarna nedan måste du inaktivera matrisen i den filen.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Fel vid uppdatering av tilläggets information.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Språken lästes in på nytt';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'För moduler som laddats upp via FTP (rekommenderas inte) körs funktionerna <code>install</code>, <code>upgrade</code> och <code>uninstall</code> inte automatiskt. Sådana moduler kanske inte fungerar eller avinstalleras korrekt.<br /><br />Nedan kan du köra funktionerna manuellt.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Varning: befintliga modulposter i databasen går förlorade. Använd bara vid problem med moduler uppladdade via FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Modulerna lästes in på nytt';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Skriv över nyare filer';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Installationen av tillägget misslyckades. Systemet uppfyller inte kraven. Åtgärda problemen nedan.';
$MESSAGE['ADDON_RELOAD'] = 'Uppdatera databasen med information från tilläggsfilerna (t.ex. efter FTP-uppladdning).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Mallarna lästes in på nytt';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Du har inte tillåtelse att vara här';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Lösenordet kan bara ändras max en gång per timme';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Kunde inte skicka lösenordet, vänligen kontakta administratatören';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'E-postadressen som du skrev in kan inte hittas i vår databas';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Lösenordet för det här kontot kan inte återställas här. Kontakta administratören.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Skriv din e-postadress';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Ditt användarnamn och lösenord har skickats till din e-postadress';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Inget aktivt innehåll att visa';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Tyvärr, du har inte tillåtelse att titta på denna sida';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Kan inte skriva i målmappen';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Kan inte avinstallera';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Kärnmoduler kan inte avinstalleras!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Kan inte avinstallera: filen används just nu';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> kan inte avinstalleras eftersom den fortfarande används på %d sida:',
    'other' => '{{type}} <b>{{type_name}}</b> kan inte avinstalleras eftersom den fortfarande används på %d sidor:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Mallen <b>{{name}}</b> kan inte avinstalleras eftersom den är standardmall!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Mallen <b>{{name}}</b> kan inte avinstalleras eftersom den är administrationens standardtema!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Observera att filen du laddar upp måste vara i formatet:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Observera att filen du laddar upp måste vara i ett av följande format:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Gå tillbaka och fyll i alla fält';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modulen är inte korrekt installerad!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Inte installerat';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Vänligen ha tålamod, det här kan ta en stund.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Vänligen kom tillbaka snart...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Säkerhetsöverträdelse! Åtkomst nekad!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Avinstallerat';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Webbplatsen är under uppbyggnad';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Gruppen har fortfarande medlemmar.';
$MESSAGE['GROUPS_ADDED'] = 'Gruppen lades till';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Vill du verkligen radera gruppen med alla dess användare?';
$MESSAGE['GROUPS_DELETED'] = 'Gruppen raderades';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Gruppen måste ha ett namn';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Gruppnamnet finns redan';
$MESSAGE['GROUPS_SAVED'] = 'Gruppen sparades';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Fel användarnamn eller lösenord';
$MESSAGE['LOGIN_BLOCKED'] = 'Du har blockerats tillfälligt på grund av för många misslyckade inloggningsförsök. Försök igen senare.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'För många inloggningsförsök';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Ange användarnamn och lösenord nedan';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Skriv ditt lösenord';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Ange ett användarnamn';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Namnändring utfördes INTE';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Filen raderades';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Den angivna mappen finns inte eller är inte tillåten.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Det finns redan en mapp med samma namn';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Kunde inte skapa mapp';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Det finns redan en fil med samma namn';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Ingen media hittades i mappen';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Verifieringsnumret (också känt som Captcha) som du angav är felaktigt.';
$MESSAGE['PAGES_ADDED'] = 'Sidan lades till';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Skriv en titel på menyn';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Skriv en titel på sidan';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Fel vid skapande av fil (otillräcklig tillåtelse)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Fel vid radering av fil (otillräcklig tillåtelse)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Fel vid omordning av sidorna';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Vill du verkligen radera sidan med alla dess undersidor?';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Du har inte tilåtelse att redigera denna sida';
$MESSAGE['PAGES_INTRO_LINK'] = 'Klicka här för att redigera Förstasidan';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Kan inte skriva till filen /pages/intro.php (otillräklig tillåtelse)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Förstasidan sparades';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Senast redigerad av';
$MESSAGE['PAGES_NOT_FOUND'] = 'Sidan hittades inte';
$MESSAGE['PAGES_NOT_SAVED'] = 'Fel när sidan sparades';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'En sida med samma eller liknande titel finns redan';
$MESSAGE['PAGES_REORDERED'] = 'Sidorna omordnades';
$MESSAGE['PAGES_SAVED'] = 'Sidan sparades';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Sidans inställningar sparades';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Sektionens inställningar sparades';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Det (nuvarande) lösenordet du skrev är inte rätt';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Uppgifterna sparades';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Ogiltiga tecken i lösenordet';
$MESSAGE['PREFERENCES_LOCKED'] = 'Uppgifterna för det här kontot kan bara ändras av administratören.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Lösenordet ändrades';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Posten kunde inte ändras.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Posten har uppdaterats.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Den nya posten har lagts till.';
$MESSAGE['SESSION_EXPIRED'] = 'Din session har gått ut. Ladda om sidan och logga in igen – ändringar du inte har sparat går förlorade.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Din session har gått ut – din senaste åtgärd utfördes inte och inget sparades. Ladda om sidan och logga in igen.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Din session går ut om %s. Spara dina ändringar eller förläng sessionen.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Sidan har varit öppen för länge och säkerhetsnyckeln har gått ut – din senaste åtgärd utfördes inte. Ladda om sidan och försök igen.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = '%d kvar';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d för många';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Värdet är inte giltigt';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Observera: Om du klickar på denna knapp så försvinner all ny information som inte sparats';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Fältet måste fyllas i';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 hör till STARTTLS, port 465 till SSL/TLS. Välj motsvarande kryptering eller port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Det här är en platshållaradress (example.com, .test, .invalid …): ingen e-post kan skickas från eller tas emot på den.';
$MESSAGE['SETTINGS_SAVED'] = 'Inställningarna sparades';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Kunde inte öppna konfigurationsfilen';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Kan inte skriva till konfigurationsfilen';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Observera: detta rekomenderas endast för tillfällig prövning av sidorna';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Dina inloggningsuppgifter...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Du måste skriva en e-postadress';
$MESSAGE['START_CURRENT_USER'] = 'Du är inloggad som:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'VARNING, installationsmappen finns fortfarande kvar!';
$MESSAGE['START_VAR_EXPOSED'] = 'Mappen var/ (loggar, säkerhetskopior, cache) kan läsas via webben.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess finns, men webbservern tillämpar den inte.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess saknas och kunde inte skapas — ladda upp den eller gör var/ skrivbar.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Stäng var/ i webbserverns konfiguration:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Ingen åtkomst till serverkonfigurationen? Skicka raderna till ditt webbhotell.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Uppladdade SVG-, HTML- och XML-filer är inte skyddade.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Öppnas en sådan fil direkt i webbläsaren kan den köra skript med dina rättigheter. Webbservern tillämpar inte media/.htaccess: rubrikerna Content-Security-Policy (sandbox) och X-Content-Type-Options (nosniff) kommer inte fram. Lägg till dem i webbserverns konfiguration:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Integritetskontrollen misslyckades, kontakta administratören eller WBCE-forumet';
$MESSAGE['START_WB_URL_SLASH'] = 'Ta bort det avslutande snedstrecket från WB_URL i filen config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Välkommen till administrationen av WBCE CMS';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Observera: för att ändra Mall, måste du gå till Sektionen Inställningar';
$MESSAGE['TESTMAIL_SUCCESS'] = 'E-postservern tog emot testmejlet till <code>%s</code>. Kontrollera inkorgen: bara ett mejl som kommer fram dit visar att allt fungerar.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Testmejlet till <code>%s</code> lämnades till serverns e-postfunktion (PHP mail). Bara inkorgen visar om det levereras.';
$MESSAGE['TESTMAIL_REASON'] = 'Orsak: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Testmejlet skickas till %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Testmejlet kunde inte skickas till <code>%s</code>.<br />Kontrollera inställningarna och försök igen.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'E-postservern svarar inte. Kontrollera krypteringen och porten (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Filerna har laddats upp';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Filen överskrider värdet upload_max_filesize i php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Filen överskrider värdet MAX_FILE_SIZE i HTML-formuläret';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Filen laddades bara upp delvis';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Ingen fil laddades upp';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'En temporär mapp saknas';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Filen kunde inte skrivas till disken';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Uppladdningen stoppades av ett tillägg';
$MESSAGE['USERS_ADDED'] = 'Användaren lades till';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Observera: Dessa fält ska du bara skriva i om du vill ÄNDRA Lösenordet';
$MESSAGE['USERS_DELETED'] = 'Användaren Raderades';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'E-post adressen du skrev finns redan i vår Databas';
$MESSAGE['USERS_INVALID_EMAIL'] = 'E-post adressen är felaktig';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Ingen grupp valdes';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Lösenorden du skrev var inte lika';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Lösenordet är for kort';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Lösenordet är för långt (högst 72 tecken)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Ett annat konto använder redan det här visningsnamnet';
$MESSAGE['USERS_SAVED'] = 'Användaren sparades';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Användarnamnet används redan';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Användarnamnet är för kort';
$MESSAGE['INVALID_SESSION_NAME'] = 'Sessions-ID:t innehåller ogiltiga tecken. Endast små bokstäver, siffror och ett bindestreck är tillåtna.';


$OVERVIEW['ADMINTOOLS'] = 'Öppna administrationsverktygen i WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Behandla användargrupper och deras systemåtkomst...';
$OVERVIEW['HELP'] = 'Hitta svar på dina frågor (på engelska)...';
$OVERVIEW['LANGUAGES'] = 'Behandla WBCE CMS språk...';
$OVERVIEW['MEDIA'] = 'Redigera innehåll i mediabiblioteket...';
$OVERVIEW['MODULES'] = 'Behandla WBCE CMS moduler...';
$OVERVIEW['PAGES'] = 'Redigera dina sidor...';
$OVERVIEW['PREFERENCES'] = 'Ändra inställningar som e-postadress, lösenord, etc... ';
$OVERVIEW['SETTINGS'] = 'Ändra inställningar för WBCE CMS...';
$OVERVIEW['START'] = 'Administration översyn';
$OVERVIEW['TEMPLATES'] = 'Ändra utseendet med mallar...';
$OVERVIEW['USERS'] = 'Behandla användare som kan logga in till WBCE CMS...';
$OVERVIEW['VIEW'] = 'Titta på dina sidor i ett nytt fönster...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Hittade %s ”%s”.';
$SIGNAL['ADDON_STAGED']          = '%s ”%s”: uppladdad — redo att installeras.';
$SIGNAL['ADDON_UNSTAGED']        = '%s ”%s”: avinstallerad och flyttad till väntområdet.';
$SIGNAL['ADDON_DELETED']         = '%s ”%s”: permanent raderad.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Kunde inte radera permanent: %s ”%s” — kontrollera rättigheterna.';
$SIGNAL['ADDON_ACTIVATED']       = '%s ”%s”: aktiverad.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s ”%s”: inaktiverad.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s ”%s”: arkivet är uppackat.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s ”%s”: uppackningen misslyckades.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Blockerad av CodeVet: %s ”%s” innehåller otillåten kod och togs inte emot.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet-anmärkning för %s ”%s”: flaggad men inte blockerad — granska källkoden.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s ”%s”: nedladdad.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s ”%s”: nedladdningen misslyckades.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s ”%s”: kravet är uppfyllt.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s ”%s”: kravet är inte uppfyllt — installationen avbröts.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s ”%s”: installerad.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s ”%s”: uppdaterad.';
$SIGNAL['ADDON_DB_ERROR']        = '%s ”%s”: ett databasfel uppstod.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s ”%s”: skriptet kördes.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s ”%s”: inget skript hittades (hoppades över).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s ”%s”: skriptet rapporterade ett fel.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s ”%s”: borttagen från disken.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s ”%s”: inläst på nytt från disken.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Kan inte avinstallera: %s ”%s” — används fortfarande.';
$SIGNAL['ADDON_IS_CORE']         = 'Kan inte avinstallera: %s ”%s” — är en kärnkomponent.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Kan inte avinstallera: %s ”%s” — är vald som standard.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Kan inte skriva: %s ”%s” — kontrollera mappens rättigheter.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s ”%s”: har redan aktuell version.';
$SIGNAL['ADDON_TYPE_module']      = 'modul';
$SIGNAL['ADDON_TYPE_template']    = 'mall';
$SIGNAL['ADDON_TYPE_language']    = 'språk';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s ”%s”: är aktuell.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s ”%s”: hittades inte.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s ”%s”: info.php saknas eller är ogiltig.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Uppladdningsfel för ”%s”: se detaljerna nedan.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Uppladdningsfel: ”%s” överskrider serverns storleksgräns.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Uppladdningsfel: ”%s” överskrider formulärets storleksgräns.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Uppladdningsfel: ”%s” laddades bara upp delvis.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Uppladdningsfel: ingen fil valdes.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Uppladdningsfel: serverns temporära mapp saknas.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Uppladdningsfel: kunde inte skriva ”%s” till disken.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Uppladdningsfel: ett PHP-tillägg stoppade uppladdningen av ”%s”.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Uppladdningsfel: ett okänt fel uppstod för ”%s”.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Mappen `%s` och allt innehåll har tagits bort.';
$SIGNAL['RM_FILE_OK']                = 'Filen `%s` har tagits bort.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Sökvägen `%s` finns inte.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Mappen `%s` finns men kan inte läsas.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Kunde inte ta bort `%s` (rättigheter, låst fil eller annat fel).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Åtkomst nekad till `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Kunde inte ta bort mappen `%s` eller någon av filerna i den.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Webbplatsens namn. Visas i webbläsarfliken och i sökresultaten när en sida saknar egen titel.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Standard-<meta:description> för sidor utan egen beskrivning. Sökmotorer visar den ofta under träffen.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Standardnyckelord <meta:keywords>, separerade med komma. De stora sökmotorerna använder dem knappt längre.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Text eller HTML som mallen visar i sidhuvudet, t.ex. en slogan. Om och var den visas beror på mallen.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Text eller HTML för mallens sidfot, t.ex. upphovsrätt eller länk till juridisk information. Beror på mallen.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'När det är på ligger raderade sidor kvar i sidträdet, markerade, och kan återställas. Annars raderas sidan direkt för gott.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Visar först en ingångssida (intro) när domänen öppnas, före startsidan. Avstängd kan varken besökare eller sökmotorer nå den.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Varje användare får en egen mapp i mediebiblioteket och ser bara den. Administratörer ser allt.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Hur djupt sidor får nästlas. Med 1 finns bara sidor på toppnivå.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'När det är på kan varje sida ges ett språk i sina inställningar.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Sidor kan tilldelas en av mallens menyer, t.ex. huvud- eller sidfotsmenyn. Mallen måste ha mer än en meny.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Gör att flera sektioner (moduler) kan läggas till, tas bort och sorteras om. Avstängt behåller varje sida sina sektioner.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sektioner kan tilldelas ett område i mallen, t.ex. ”Innehåll” eller ”Sidofält”. Mallen måste ha mer än ett block.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'När det är på omdirigerar domänen till första sidans adress. Annars visas första sidan direkt på domänen.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Besökare kan logga in på webbplatsen, t.ex. för privata sidor eller sidor för registrerade.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Gruppen för användare som registrerar sig själva. ”Inaktiverad” stänger av registreringen. (Administratörsgruppen erbjuds aldrig.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Webbplatsens inloggningsformulär får slumpmässiga fältnamn vid varje anrop. Det försvårar automatiska försök och autofyll. Administrationsinloggningen påverkas inte.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Hur länge ett meddelande visas efter sparning innan man går tillbaka, i millisekunder. 0 betyder direkt, -1 ingen automatisk omdirigering (tillbakaknapp).';
$HINT['SETTINGS_SEARCH']                     = 'Vem som får använda sökningen. Allt annat finns i verktyget WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Standardspråket för webbplatsen och administrationen. Användare kan välja eget i inställningarna.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Tidszonen för datum och tider. Användare kan välja egen i inställningarna.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Detta är en fast förskjutning från en äldre version, utan sommartid. Välj din riktiga tidszon (t.ex. Europe/Stockholm).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Hur datum visas så länge en användare inte valt eget format.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Hur tider visas så länge en användare inte valt eget format.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Webbplatsens mall. Enskilda sidor kan använda en annan.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Mallen för administrationsområdet.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Redigeraren för textsektioner. ”Ingen” visar ett vanligt fält för rå HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Teckenkodningen för utdata. UTF-8 täcker alla språk; att byta konverterar inte befintligt innehåll.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Vilka PHP-fel och varningar som visas på sidan. På en publik webbplats bör de döljas (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Sessionskakans namn. Endast små bokstäver, siffror, understreck och bindestreck. En ändring loggar ut alla.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Prefix för sektionsankare, t.ex. ger ”wbce_” ”#wbce_12”. Lämna tomt för inga ankare.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Tecknet ersätter mellanslag i nya sidors adresser, t.ex. ”-”: ”Om oss” blir ”om-oss”.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Mappen för sidfiler, t.ex. ”/pages”. Befintliga sidor flyttas inte.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Mappen för uppladdade filer, t.ex. ”/media”. Befintliga filer flyttas inte.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Sidfilernas filändelse, vanligtvis ”.php”. Gäller bara nya sidor.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Webbserverns operativsystem. Windows saknar Unix-rättigheter, så de fälten döljs.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Filändelser som inte får laddas upp till media, separerade med komma. Mönster som ”ph.*?” täcker flera.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Rättigheterna WBCE ger nya filer.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Rättigheterna WBCE ger nya mappar.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Avsändare för all systempost. Helst en riktig brevlåda på din domän, annars hamnar mejlen lätt i skräpposten.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Namnet som mottagaren ser som avsändare.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '”PHP MAIL” använder serverns e-postfunktion. ”SMTP” skickar via egen e-postserver och kommer oftast fram säkrare.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'E-postserverns adress, t.ex. ”smtp.example.com”.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'E-postserverns port, vanligtvis 587 (STARTTLS) eller 465 (SSL/TLS); val av kryptering fyller i den. Tomt betyder standard.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Krypteringen av anslutningen till e-postservern. Måste stämma med porten.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Slå på om e-postservern kräver inloggning. Det gör den nästan alltid.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Användarnamnet på e-postservern, vanligtvis hela e-postadressen.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Lösenordet till e-postservern. Lämna tomt för att behålla det sparade.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Synlig för alla';
$HINT['VISIBILITY_HIDDEN']                    = 'Dold i alla menyer';
$HINT['VISIBILITY_PRIVATE']                   = 'Synlig och åtkomlig endast med behörighet';
$HINT['VISIBILITY_REGISTERED']                = 'Visas i menyer för alla, åtkomst kräver behörighet';
$HINT['VISIBILITY_NONE']                      = 'Varken synlig eller åtkomlig';
$HINT['COLOR_MODE_CVD']                       = 'Använder färger som går att skilja även vid rödgrön färgblindhet';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Standard för alla. Varje användare kan välja egna ikoner och färger under ”Mina uppgifter”.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Du loggar in med det. Bara en administratör kan ändra det.';
