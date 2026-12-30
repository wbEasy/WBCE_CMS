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
$language_code     = 'CA';
$language_name     = 'Catalan';
$native_name       = 'Català';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Carles Escrig (simkin)';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Accés';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Afegits';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Sou aquí: ';
$MENU['FORGOT'] = 'Demanar Dades del Compte';
$MENU['GROUP'] = 'Grup';
$MENU['GROUPS'] = 'Grups';
$MENU['HELP'] = 'Ajuda';
$MENU['LANGUAGES'] = 'Idiomes';
$MENU['LOGIN'] = 'Entrar';
$MENU['LOGOUT'] = 'Eixir';
$MENU['MEDIA'] = 'Fitxers';
$MENU['MODULES'] = 'Mòduls';
$MENU['PAGES'] = 'Pàgines';
$MENU['PREFERENCES'] = 'Perfil';
$MENU['SETTINGS'] = 'Paràmetres';
$MENU['START'] = 'Inici';
$MENU['TEMPLATES'] = 'Plantilles';
$MENU['USERS'] = 'Usuaris';
$MENU['VIEW'] = 'Veure';


$TEXT['ACTIONS'] = 'Accions';
$TEXT['ACTIVE'] = 'Actiu';
$TEXT['ADD'] = 'Afegeix';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Afegeix Secció';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administració';
$TEXT['ADMINISTRATION_TOOL'] = 'Eina d\'administració';
$TEXT['ADMINISTRATORS'] = 'Administradors';
$TEXT['ADVANCED'] = 'Avançat';
$TEXT['ALLOWED_VIEWERS'] = 'Visitants autoritzats';
$TEXT['ANCHOR'] = 'Àncora';
$TEXT['APP_NAME'] = 'Nom de l\'aplicació';
$TEXT['ARE_YOU_SURE'] = 'Esteu segur?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Arrere';
$TEXT['BACKEND'] = 'Administració';
$TEXT['BACKUP'] = 'Còpia de seguretat';
$TEXT['BASIC'] = 'Bàsic';
$TEXT['BLOCK'] = 'Bloc';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'S\'està enviant el correu de prova…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Comproveu la configuració del correu';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Cancel·la';
$TEXT['CAP_EDIT_CSS'] = 'Edita el CSS';
$TEXT['CHANGE'] = 'Canvia';
$TEXT['CHANGES'] = 'Canvis';
$TEXT['CHANGE_SETTINGS'] = 'Canvia Paràmetres';
$TEXT['CHARACTERS'] = 'Caràcters';
$TEXT['CHARSET'] = 'Joc de caràcters';
$TEXT['CLOSE'] = 'Tanca';
$TEXT['CODE'] = 'Codi';
$TEXT['CODE_SNIPPET'] = 'Fragment de codi';
$TEXT['COLLAPSE'] = 'Contrau';
$TEXT['COMMENT'] = 'Comentari';
$TEXT['COMMENTS'] = 'Comentaris';
$TEXT['CREATE_FOLDER'] = 'Crea Carpeta';
$TEXT['CURRENT'] = 'Actual';
$TEXT['CURRENT_PAGE'] = 'Pàgina Actual';
$TEXT['CURRENT_PASSWORD'] = 'Contrasenya Actual';
$TEXT['CUSTOM'] = 'Personalitzat';
$TEXT['DATABASE'] = 'Base de Dades';
$TEXT['DATE'] = 'Data';
$TEXT['DATE_FORMAT'] = 'Format de Data';
$TEXT['DEFAULT'] = 'Per defecte';
$TEXT['DEFAULT_CHARSET'] = 'Joc de caràcters per defecte';
$TEXT['DELETE'] = 'Esborra';
$TEXT['DELETED'] = 'Esborrat';
$TEXT['DELETE_DATE'] = 'Data de supressió';
$TEXT['DESCRIPTION'] = 'Descripció';
$TEXT['DESIGNED_FOR'] = 'Dissenyat Per';
$TEXT['DIRECTORIES'] = 'Directoris';
$TEXT['DISABLED'] = 'Inhabilitat';
$TEXT['DISPLAY_NAME'] = 'Nom a Mostrar';
$TEXT['EMAIL'] = 'Correu';
$TEXT['ENABLED'] = 'Habilitat';
$TEXT['END'] = 'Fi';
$TEXT['ERROR'] = 'Error';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Fes servir el valor del sistema (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Amaga tots els errors i avisos (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Mostra tots els errors i avisos (desenvolupament)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Mostra els errors, amaga els avisos';
$TEXT['EXECUTE'] = 'Execució';
$TEXT['EXPAND'] = 'Expandeix';
$TEXT['EXTEND_SESSION'] = 'Allarga la sessió';
$TEXT['EXTENSION'] = 'Extensió';
$TEXT['FIELD'] = 'Camp';
$TEXT['FILE'] = 'fitxer';
$TEXT['FILENAME'] = 'Nom del fitxer';
$TEXT['FILES'] = 'fitxers';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Permisos del Sistema de Fitxers';
$TEXT['FOLDER'] = 'carpeta';
$TEXT['FOOTER'] = 'Peu';
$TEXT['FORGOTTEN_DETAILS'] = 'Heu oblidat la contrasenya?';
$TEXT['FORGOT_DETAILS'] = 'Heu oblidat els Detalls?';
$TEXT['FROM'] = 'des de';
$TEXT['FRONTEND'] = 'Frontal';
$TEXT['FUNCTION'] = 'Funció';
$TEXT['GO_TO_NEW_PAGE'] = 'Ves a la pàgina nova';
$TEXT['GROUP'] = 'Grup';
$TEXT['HEADER'] = 'Capçalera';
$TEXT['HEADING'] = 'Encapçalament';
$TEXT['HEADING_ADD_USER'] = 'Afegeix un usuari';
$TEXT['HEADING_MODIFY_USER'] = 'Modifica l\'usuari';
$TEXT['HEADING_CSS_FILE'] = 'Fitxer actual del mòdul: ';
$TEXT['HEIGHT'] = 'Alçada';
$TEXT['HIDDEN'] = 'Amagat';
$TEXT['HIDE'] = 'Amaga';
$TEXT['HIDE_ADVANCED'] = 'Oculta Opcions Avançades';
$TEXT['HOME'] = 'Inici';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Redirecció de Pàgina Inicial';
$TEXT['HOME_FOLDER'] = 'Carpeta personal';
$TEXT['HOME_FOLDERS'] = 'Carpetes personals';
$TEXT['HOST'] = 'Servidor';
$TEXT['IMAGE'] = 'Imatge';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Per instal·lar o actualitzar un idioma, copieu el fitxer d\'idioma (per exemple DE.php) i la bandera SVG (per exemple DE.svg) a la carpeta /languages <strong>per FTP</strong>. Després feu clic al botó de recarregar.';
$TEXT['INLINE'] = 'Inserida';
$TEXT['INSTALL'] = 'Instal·la';
$TEXT['INSTALLATION'] = 'Instal·lació';
$TEXT['INSTALLATION_URL'] = 'URL d\'Instal·lació';
$TEXT['INSTALLED'] = 'instal·lat';
$TEXT['INTRO'] = 'Entrada';
$TEXT['INTRO_PAGE'] = 'Pàgina d\'Entrada';
$TEXT['KEYWORDS'] = 'Paraules Clau';
$TEXT['LANGUAGE'] = 'Idioma';
$TEXT['LENGTH'] = 'Longitud';
$TEXT['LEVEL'] = 'Nivell';
$TEXT['LICENSE'] = 'Llicència';
$TEXT['LINK'] = 'Enllaç';
$TEXT['LINUX_UNIX_BASED'] = 'Basat en Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Llista Opcions';
$TEXT['LOGGED_IN'] = 'Identificat';
$TEXT['LOGIN'] = 'Identificació';
$TEXT['LONG'] = 'Llarg';
$TEXT['LOOP'] = 'Repetició';
$TEXT['MAIN'] = 'Principal';
$TEXT['MANAGE'] = 'Administreu';
$TEXT['MEDIA_DIRECTORY'] = 'Directori de Fitxers';
$TEXT['MENU'] = 'Menú';
$TEXT['MENU_TITLE'] = 'Títol del Menú';
$TEXT['MESSAGE'] = 'Missatge';
$TEXT['MODIFY'] = 'Modifica';
$TEXT['MODIFY_CONTENT'] = 'Modifica Contingut';
$TEXT['MODIFY_SETTINGS'] = 'Modifica Paràmetres';
$TEXT['MODULE_PERMISSIONS'] = 'Permisos de Mòdul';
$TEXT['MOVE_DOWN'] = 'Mou Avall';
$TEXT['MOVE_UP'] = 'Mou Amunt';
$TEXT['MULTIPLE_MENUS'] = 'Diversos Menús';
$TEXT['MULTISELECT'] = 'Multi-selecció';
$TEXT['NAME'] = 'Nom';
$TEXT['NEED_CURRENT_PASSWORD'] = 'confirmeu amb la contrasenya actual';
$TEXT['NEED_TO_LOGIN'] = 'Voleu identificar-vos?';
$TEXT['NEW_PASSWORD'] = 'Nova Contrasenya';
$TEXT['NEW_WINDOW'] = 'Nova Finestra';
$TEXT['NEXT'] = 'Següent';
$TEXT['NEXT_PAGE'] = 'Pàgina Següent';
$TEXT['NO'] = 'No';
$TEXT['NONE'] = 'Cap';
$TEXT['NONE_FOUND'] = 'No s\'ha trobat cap';
$TEXT['NOT_FOUND'] = 'No Trobat';
$TEXT['NOT_INSTALLED'] = 'no instal·lat';
$TEXT['NO_RESULTS'] = 'Cap Resultat';
$TEXT['OF'] = 'De';
$TEXT['OLDWBCE'] = '<b style="color:red">Hi ha una versió nova del WBCE CMS, actualitzeu a </b>';
$TEXT['ON'] = 'A';
$TEXT['OPEN'] = 'Obre';
$TEXT['OPTION'] = 'Opció';
$TEXT['OTHERS'] = 'Altres';
$TEXT['OUT_OF'] = 'Fora De';
$TEXT['PAGE'] = 'Pàgina';
$TEXT['PAGES_DIRECTORY'] = 'Directori de Pàgines';
$TEXT['PAGES_PERMISSIONS'] = 'Permisos de pàgines';
$TEXT['PAGE_EXTENSION'] = 'Extensió de Pàgina';
$TEXT['PAGE_LANGUAGES'] = 'Idiomes de la pàgina';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Límit de Nivell de Pàgina';
$TEXT['PAGE_SPACER'] = 'Separador de Pàgina';
$TEXT['PAGE_TITLE'] = 'Títol de la Pàgina';
$TEXT['PAGE_TRASH'] = 'Paperera';
$TEXT['PARENT'] = 'Mare';
$TEXT['PASSWORD'] = 'Contrasenya';
$TEXT['PATH'] = 'Ruta';
$TEXT['PHP_ERROR_LEVEL'] = 'Nivell d\'Informe d\'Error de PHP';
$TEXT['PLEASE_LOGIN'] = 'Inicieu la sessió';
$TEXT['PLEASE_SELECT'] = 'Per favor trieu';
$TEXT['POST'] = 'Missatge';
$TEXT['POSTS_PER_PAGE'] = 'Entrades per pàgina';
$TEXT['POST_FOOTER'] = 'Peu de l\'entrada';
$TEXT['POST_HEADER'] = 'Capçalera de l\'entrada';
$TEXT['PREVIOUS'] = 'Anterior';
$TEXT['PREVIOUS_PAGE'] = 'Pàgina Anterior';
$TEXT['PRIVATE'] = 'Privat';
$TEXT['PUBLIC'] = 'Públic';
$TEXT['PUBL_END_DATE'] = 'Data final';
$TEXT['PUBL_START_DATE'] = 'Data inicial';
$TEXT['READ'] = 'Lectura';
$TEXT['READ_MORE'] = 'Llegir Més';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Registrat';
$TEXT['RELOAD'] = 'Recarrega';
$TEXT['RELOAD_PAGE'] = 'Recarrega la pàgina';
$TEXT['RENAME'] = 'Reanomena';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Tipus de fitxer no permesos';
$TEXT['REQUIRED'] = 'Requerit';
$TEXT['REQUIREMENT'] = 'Requisit';
$TEXT['RESET'] = 'Reinicia';
$TEXT['RESIZE'] = 'Redimensiona';
$TEXT['RESTORE'] = 'Restaura';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Nova Contrasenya (de nou)';
$TEXT['RETYPE_PASSWORD'] = 'Contrasenya (de nou)';
$TEXT['SAME_WINDOW'] = 'La Mateixa Finestra';
$TEXT['SAVE'] = 'Desa';
$TEXT['SEARCH'] = 'Cerca';
$TEXT['SEARCHING'] = 'Recerca';
$TEXT['SECTION'] = 'Secció';
$TEXT['SECTION_BLOCKS'] = 'Blocs de la Secció';
$TEXT['SEC_ANCHOR'] = 'Text de l\'àncora de secció';
$TEXT['SEND_DETAILS'] = 'Envia les Dades';
$TEXT['SERVER_EMAIL'] = 'Correu del Servidor';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Sistema Operatiu del Servidor';
$TEXT['SESSION_IDENTIFIER'] = 'Identificador de sessió';
$TEXT['SETTINGS'] = 'Paràmetres';
$TEXT['SHORT'] = 'Curt';
$TEXT['SHOW'] = 'Mostra';
$TEXT['SHOW_ADVANCED'] = 'Mostra Opcions Avançades';
$TEXT['SIGNUP'] = 'Registre';
$TEXT['SIZE'] = 'Mida';
$TEXT['SMART_LOGIN'] = 'Identificació Ràpida';
$TEXT['START'] = 'Inici';
$TEXT['SUBJECT'] = 'Assumpte';
$TEXT['SUBMISSION_ID'] = 'ID de Tramesa';
$TEXT['SUBMITTED'] = 'Tramés';
$TEXT['SUCCESS'] = 'Èxit';
$TEXT['SYSTEM_DEFAULT'] = 'Per Defecte del Sistema';
$TEXT['SYSTEM_PERMISSIONS'] = 'Permisos de Sistema';
$TEXT['TABLE_PREFIX'] = 'Prefix de Taula';
$TEXT['TARGET'] = 'Destí';
$TEXT['TARGET_FOLDER'] = 'Carpeta de destí';
$TEXT['TEMPLATE'] = 'Plantilla';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Permisos de Plantilla';
$TEXT['TEXT'] = 'Text';
$TEXT['TEXTAREA'] = 'Àrea de text';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Temps';
$TEXT['TIMEZONE'] = 'Fus Horari';
$TEXT['TIME_FORMAT'] = 'Format de Temps';
$TEXT['COLOR_MODE_CVD'] = 'Daltonisme vermell-verd';
$TEXT['VISIBILITY_ICONS'] = 'Icones de l\'arbre de pàgines';
$TEXT['TITLE'] = 'Títol';
$TEXT['TO'] = 'a';
$TEXT['TOP_FRAME'] = 'Marc superior';
$TEXT['TRASH_EMPTIED'] = 'Paperera Buidada';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Editeu les definicions CSS a l\'àrea de text de sota.';
$TEXT['TYPE'] = 'Tipus';
$TEXT['UNINSTALL'] = 'Desinstal·la';
$TEXT['UNKNOWN'] = 'Desconegut';
$TEXT['UNLIMITED'] = 'Il·limitat';
$TEXT['UP'] = 'Amunt';
$TEXT['UPGRADE'] = 'Actualització';
$TEXT['UPLOAD_FILES'] = 'Penja Fitxer(s)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Usuari';
$TEXT['USERNAME'] = 'Nom d\'usuari';
$TEXT['USERS_DELETED'] = 'L\'usuari està marcat com a suprimit';
$TEXT['VERIFICATION'] = 'Verificació';
$TEXT['VERSION'] = 'Versió';
$TEXT['VIEW'] = 'Veure';
$TEXT['VIEW_DETAILS'] = 'Veure Detalls';
$TEXT['VISIBILITY'] = 'Visibilitat';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Remitent per defecte';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Nom del remitent per defecte';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Indiqueu a sota una adreça «FROM» i un nom de remitent per defecte. Es recomana una adreça com: <strong>admin@eldomini.cat</strong>. Alguns proveïdors (p. ex. <em>mail.com</em>) poden rebutjar, contra la brossa, correus amb una adreça FROM com <em>name@mail.com</em> enviats per un servidor aliè.<br /><br />Els valors per defecte només es fan servir si el WBCE CMS no n\'indica d\'altres.';
$TEXT['WBMAILER_FUNCTION'] = 'Mètode d\'enviament';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'Servidor SMTP';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'Contrasenya SMTP';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'Usuari SMTP';
$TEXT['WEBSITE_DESCRIPTION'] = 'Descripció del Lloc Web';
$TEXT['WEBSITE_FOOTER'] = 'Peu del Lloc Web';
$TEXT['WEBSITE_HEADER'] = 'Capçalera del Lloc Web';
$TEXT['WEBSITE_KEYWORDS'] = 'Paraules clau del Lloc Web';
$TEXT['WEBSITE_TITLE'] = 'Títol del Lloc Web';
$TEXT['WELCOME_BACK'] = 'Benvingut de nou';
$TEXT['WIDTH'] = 'Amplada';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Permisos d\'escriptura de fitxer per a tothom';
$TEXT['WRITE'] = 'Escriptura';
$TEXT['WYSIWYG_EDITOR'] = 'Editor WYSIWYG';
$TEXT['YES'] = 'Sí';
$TEXT['SELECT_ALL'] = 'selecciona-ho tot';
$TEXT['DESELECT_ALL'] = 'desselecciona-ho tot';


$HEADING['ADDON_PRECHECK_FAILED'] = 'No es compleixen els requisits de l\'extensió';
$HEADING['ADD_CHILD_PAGE'] = 'Afegeix una subpàgina';
$HEADING['ADD_GROUP'] = 'Afegeix Grup';
$HEADING['ADD_PAGE'] = 'Afegeix Pàgina';
$HEADING['ADD_USER'] = 'Afegeix Usuari';
$HEADING['ADMINISTRATION_TOOLS'] = 'Eines d\'administració';
$HEADING['CREATE_FOLDER'] = 'Crea Carpeta';
$HEADING['DEFAULT_SETTINGS'] = 'Paràmetres per Defecte';
$HEADING['GENERAL_SETTINGS'] = 'Paràmetres Generals';
$HEADING['INSTALL_LANGUAGE'] = 'Instal·la Idioma';
$HEADING['INSTALL_MODULE'] = 'Instal·la Mòdul';
$HEADING['INSTALL_TEMPLATE'] = 'Instal·la Plantilla';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Executa manualment els fitxers d\'idioma';
$HEADING['INVOKE_MODULE_FILES'] = 'Executa manualment els fitxers de mòdul';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Executa manualment els fitxers de plantilla';
$HEADING['LANGUAGE_DETAILS'] = 'Detalls de l\'Idioma';
$HEADING['MANAGE_SECTIONS'] = 'Administra les Seccions';
$HEADING['MODIFY_GROUP'] = 'Modifica Grup';
$HEADING['MODIFY_INTRO_PAGE'] = 'Modifica Pàgina Introductòria';
$HEADING['MODIFY_PAGE'] = 'Modifica Pàgina';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Modifica els Paràmetres de la Pàgina';
$HEADING['MODIFY_USER'] = 'Modifica Usuari';
$HEADING['MODULE_DETAILS'] = 'Detalls del Mòdul';
$HEADING['MY_SETTINGS'] = 'Els meus Paràmetres';
$HEADING['SEO_SETTINGS'] = 'Paràmetres SEO';
$HEADING['SERVER_SETTINGS'] = 'Paràmetres del servidor';
$HEADING['TEMPLATE_DETAILS'] = 'Detalls de la Plantilla';
$HEADING['UNINSTALL_LANGUAGE'] = 'Desinstal·la Idioma';
$HEADING['UNINSTALL_MODULE'] = 'Desinstal·la Mòdul';
$HEADING['UNINSTALL_TEMPLATE'] = 'Desinstal·la Plantilla';
$HEADING['UPLOAD_FILES'] = 'Penja Fitxer(s)';
$HEADING['WBMAILER_SETTINGS'] = 'Paràmetres del correu';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>ATENCIÓ:</b> els paràmetres de correu següents estan sent substituïts pels del fitxer <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Per fer servir els paràmetres següents cal desactivar la matriu d\'aquest fitxer.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Error en actualitzar la informació de l\'extensió.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'S\'han recarregat els idiomes';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Als mòduls pujats per FTP (no recomanat), les funcions <code>install</code>, <code>upgrade</code> i <code>uninstall</code> no s\'executen automàticament. Pot ser que no funcionin bé o no es desinstal·lin correctament.<br /><br />A sota les podeu executar manualment.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Atenció: es perdran les entrades dels mòduls de la base de dades. Feu-ho servir només si teniu problemes amb mòduls pujats per FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'S\'han recarregat els mòduls';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Sobreescriu els fitxers més nous';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'La instal·lació de l\'extensió ha fallat. El vostre sistema no en compleix els requisits. Resoleu els problemes resumits a sota.';
$MESSAGE['ADDON_RELOAD'] = 'Actualitza la base de dades amb la informació dels fitxers d\'extensions (p. ex. després de pujar-los per FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'S\'han recarregat les plantilles';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'No teniu privilegis suficients per estar ací';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'La contrasenya no es pot reiniciar més d\'un cop per hora, disculpeu';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'No ha estat possible enviar la contrasenya, per favor contacteu amb l\'administrador del sistema';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'El correu que heu introduït no s\'ha trobat a la base de dades';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'La contrasenya d\'aquest compte no es pot restablir aquí. Contacteu amb l\'administrador.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Per favor introduïu la vostra adreça de correu a baix';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'El nom d\'usuari i la contrasenya s\'han enviat al vostre correu';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'No hi ha contingut actiu per mostrar';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Ho sentim, no teniu permisos per a veure aquesta pàgina';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'No s\'ha pogut escriure al directori de destí';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'No s\'ha pogut desinstal·lar';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'No es poden desinstal·lar els mòduls del sistema!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'No s\'ha pogut desinstal·lar: s\'està usant el fitxer seleccionat';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> no es pot desinstal·lar perquè encara s\'utilitza en %d pàgina:',
    'other' => '{{type}} <b>{{type_name}}</b> no es pot desinstal·lar perquè encara s\'utilitza en %d pàgines:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'No es pot desinstal·lar la plantilla <b>{{name}}</b> perquè és la predeterminada!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'No es pot desinstal·lar la plantilla <b>{{name}}</b> perquè és el tema d\'administració predeterminat!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Per favor recordeu que el fitxer que pengeu ha d\'estar en un dels següents formats:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Per favor recordeu que els fitxers que pengeu han d\'estar en un dels següents formats:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Per favor torneu arrere i completeu tots els camps';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'El mòdul no està instal·lat correctament!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'No està instal·lat';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Tingueu paciència, això pot trigar una mica.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Per favor torneu-ho a intentar prompte...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Infracció de seguretat! Accés denegat!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Desinstal·lat amb èxit';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Lloc Web en Construcció';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Aquest grup encara té membres.';
$MESSAGE['GROUPS_ADDED'] = 'Grup afegit amb èxit';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Esteu segur de voler esborrar el grup seleccionat (i qualsevol usuari que pertanyi a aquest)?';
$MESSAGE['GROUPS_DELETED'] = 'Grup esborrat amb èxit';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'El nom del grup és buit';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'El nom de grup ja existeix';
$MESSAGE['GROUPS_SAVED'] = 'Grup desat amb èxit';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Nom d\'usuari o contrasenya incorrectes';
$MESSAGE['LOGIN_BLOCKED'] = 'Us hem bloquejat temporalment per massa intents d\'inici de sessió fallits. Torneu-ho a provar més tard.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Massa intents d\'inici de sessió';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Introduïu a sota el nom d\'usuari i la contrasenya';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Per favor introduïu una contrasenya';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Introduïu un nom d\'usuari';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'No s\'ha pogut canviar el nom';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Fitxer esborrat amb èxit';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'La carpeta indicada no existeix o no està permesa.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Ja existeix una carpeta amb el nom que heu introduït';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'No s\'ha pogut crear la carpeta';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Ja existeix un fitxer amb el nom que heu introduït';
$MESSAGE['MEDIA_NONE_FOUND'] = 'No s\'han trobat fitxers a la carpeta actual';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'The verification number (also known as Captcha) that you entered is incorrect.';
$MESSAGE['PAGES_ADDED'] = 'Pàgina afegida amb èxit';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Per favor introduïu un títol per al menú';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Per favor introduïu un títol de pàgina';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Error creant el fitxer d\'accés al directori /pages (privilegis insuficients)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Error esborrant el fitxer d\'accés al directori /pages (privilegis insuficients)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Error re-ordenant pàgina';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Esteu segur de voler esborrar la pàgina seleccionada';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'No teniu permisos per a modificar aquesta pàgina';
$MESSAGE['PAGES_INTRO_LINK'] = 'Premeu ACÍ per a modificar la pàgina d\'entrada';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'No s\'ha pogut escriure al fitxer /pages/intro.php (privilegis insuficients)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Pàgina d\'entrada desada amb èxit';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Última modificació per';
$MESSAGE['PAGES_NOT_FOUND'] = 'No s\'ha trobat la pàgina';
$MESSAGE['PAGES_NOT_SAVED'] = 'Error desant la pàgina';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Existeix una pàgina amb el mateix títol o similar';
$MESSAGE['PAGES_REORDERED'] = 'Pàgina re-ordenada amb èxit';
$MESSAGE['PAGES_SAVED'] = 'Pàgina desada amb èxit';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Paràmetres de pàgina desats amb èxit';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Propietats de la secció desades amb èxit';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'La contrasenya (actual) que heu introduït és incorrecta';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Dades desades amb èxit';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'S\'han fet servir caràcters no vàlids a la contrasenya';
$MESSAGE['PREFERENCES_LOCKED'] = 'Les dades d\'aquest compte només les pot canviar l\'administrador.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Contrasenya canviada amb èxit';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'No s\'ha pogut modificar el registre.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'El registre s\'ha actualitzat.';
$MESSAGE['RECORD_NEW_SAVED'] = 'S\'ha afegit el registre nou.';
$MESSAGE['SESSION_EXPIRED'] = 'La sessió ha caducat. Recarregueu la pàgina i torneu a iniciar la sessió; els canvis no desats es perdran.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'La sessió ha caducat: l\'última acció no s\'ha executat i no s\'ha desat res. Recarregueu la pàgina i torneu a iniciar la sessió.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'La sessió caducarà d\'aquí a %s. Deseu els canvis o allargueu la sessió.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Aquesta pàgina ha estat oberta massa temps i la clau de seguretat ha caducat: l\'última acció no s\'ha executat. Recarregueu i torneu-ho a provar.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'queden %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = 'en sobren %d';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Aquest valor no és vàlid';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Avís: Prémer aquest botó reinicia tots els canvis no desats';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Aquest camp és obligatori';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'El port 587 correspon a STARTTLS i el 465 a SSL/TLS. Trieu el xifratge o el port corresponent.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'És una adreça fictícia (example.com, .test, .invalid …): no s\'hi pot enviar ni rebre correu.';
$MESSAGE['SETTINGS_SAVED'] = 'Paràmetres desats amb èxit';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'No ha estat possible obrir el fitxer de configuració';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'No es pot escriure al fitxer de configuració';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Avís: açò només és recomana per a entorns de proves';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Les vostres dades d\'accés...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Heu d\'Introduir una adreça de correu';
$MESSAGE['START_CURRENT_USER'] = 'Actualment esteu identificat com a:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Atenció, el Directori d\'Instal·lació Encara Existeix!';
$MESSAGE['START_VAR_EXPOSED'] = 'La carpeta var/ (registres, còpies de seguretat, memòria cau) es pot llegir des del web.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess existeix, però el servidor web no l\'aplica.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'Falta var/.htaccess i no s\'ha pogut crear: pugeu-lo o doneu permís d\'escriptura a var/.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Tanqueu var/ a la configuració del servidor web:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'No teniu accés a la configuració del servidor? Envieu aquestes línies al vostre proveïdor d\'allotjament.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Els fitxers SVG, HTML i XML pujats no estan protegits.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Obert directament al navegador, un fitxer així pot executar un script amb els vostres drets. El servidor web no aplica media/.htaccess: les capçaleres Content-Security-Policy (sandbox) i X-Content-Type-Options (nosniff) no arriben. Afegiu-les a la configuració del servidor web:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'La comprovació d\'integritat ha fallat, contacteu amb l\'administrador o el fòrum de WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Elimineu la barra final de WB_URL al fitxer config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Benvingut/da al Panell de Control de WBCE CMS';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Avís: per a canviar la plantilla heu d\'anar a la secció Paràmetres';
$MESSAGE['TESTMAIL_SUCCESS'] = 'El servidor de correu ha acceptat el missatge de prova per a <code>%s</code>. Reviseu la bústia: només un correu que hi arribi demostra que tot funciona.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'El missatge de prova per a <code>%s</code> s\'ha lliurat a la funció de correu del servidor (PHP mail). Només la bústia mostra si arriba.';
$MESSAGE['TESTMAIL_REASON'] = 'Motiu: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'El correu de prova s\'envia a %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'No s\'ha pogut enviar el correu de prova a <code>%s</code>.<br />Reviseu els paràmetres i torneu-ho a provar.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'El servidor de correu no respon. Comproveu el xifratge i el port (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Els fitxers s\'han pujat';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'El fitxer supera el valor upload_max_filesize del php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'El fitxer supera el valor MAX_FILE_SIZE indicat al formulari HTML';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'El fitxer només s\'ha pujat en part';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'No s\'ha pujat cap fitxer';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Falta una carpeta temporal';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'No s\'ha pogut escriure el fitxer al disc';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Una extensió ha aturat la pujada';
$MESSAGE['USERS_ADDED'] = 'Usuari afegit amb èxit';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Avís: Només hauríeu d\'introduir valors als camps superiors si voleu canviar aquestes contrasenyes d\'usuari';
$MESSAGE['USERS_DELETED'] = 'Usuari esborrat amb èxit';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'L\'adreça de correu que heu introduït ja està en ús';
$MESSAGE['USERS_INVALID_EMAIL'] = 'L\'adreça de correu introduïda és invàlida';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'No s\'ha seleccionat cap grup';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'La contrasenya introduïda no coincideix';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'La contrasenya introduïda és massa curta';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'La contrasenya introduïda és massa llarga (72 caràcters com a màxim)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Un altre compte ja fa servir aquest nom visible';
$MESSAGE['USERS_SAVED'] = 'Usuari desat amb èxit';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'El nom d\'usuari ja s\'utilitza';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'El nom d\'usuari és massa curt';
$MESSAGE['INVALID_SESSION_NAME'] = 'L\'ID de sessió introduït conté caràcters no vàlids. Només es permeten minúscules, números i un guionet.';


$OVERVIEW['ADMINTOOLS'] = 'Accediu a les eines d\'administració del WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Administreu els grups d\'usuaris i els seus permisos de sistema...';
$OVERVIEW['HELP'] = 'Teniu una pregunta? Trobeu la vostra resposta...';
$OVERVIEW['LANGUAGES'] = 'Administreu els idiomes de WBCE CMS...';
$OVERVIEW['MEDIA'] = 'Administreu la carpeta de fitxers...';
$OVERVIEW['MODULES'] = 'Administreu els mòduls de WBCE CMS...';
$OVERVIEW['PAGES'] = 'Administreu les pàgines de la vostra web...';
$OVERVIEW['PREFERENCES'] = 'Canvieu les preferències com l\'adreça de correu electrònic, contrasenya, etc... ';
$OVERVIEW['SETTINGS'] = 'Canvieu els paràmetres de WBCE CMS...';
$OVERVIEW['START'] = 'Índex d\'Administració';
$OVERVIEW['TEMPLATES'] = 'Canvieu l\'aspecte i estil de la vostra pàgina amb plantilles...';
$OVERVIEW['USERS'] = 'Administreu els usuaris que poden identificar-se a WBCE CMS...';
$OVERVIEW['VIEW'] = 'Veure i navegar ràpidament la vostra pàgina web en una nova finestra...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'S\'ha detectat: %s «%s».';
$SIGNAL['ADDON_STAGED']          = '%s «%s»: pujat, a punt per instal·lar.';
$SIGNAL['ADDON_UNSTAGED']        = '%s «%s»: desinstal·lat i mogut a la zona d\'espera.';
$SIGNAL['ADDON_DELETED']         = '%s «%s»: suprimit definitivament.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'No s\'ha pogut suprimir definitivament: %s «%s»; comproveu els permisos.';
$SIGNAL['ADDON_ACTIVATED']       = '%s «%s»: activat.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s «%s»: desactivat.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s «%s»: arxiu extret.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s «%s»: l\'extracció ha fallat.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Blocat per CodeVet: %s «%s» conté codi no permès i no s\'ha admès.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Avís de CodeVet per a %s «%s»: marcat però no blocat; reviseu el codi font.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s «%s»: baixat.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s «%s»: la baixada ha fallat.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s «%s»: requisit complert.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s «%s»: requisit no complert; instal·lació cancel·lada.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s «%s»: instal·lat.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s «%s»: actualitzat.';
$SIGNAL['ADDON_DB_ERROR']        = '%s «%s»: error de base de dades.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s «%s»: script executat.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s «%s»: no s\'ha trobat cap script (omès).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s «%s»: l\'script ha informat d\'un error.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s «%s»: eliminat del disc.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s «%s»: recarregat des del disc.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'No es pot desinstal·lar: %s «%s»; encara s\'utilitza.';
$SIGNAL['ADDON_IS_CORE']         = 'No es pot desinstal·lar: %s «%s»; és un component del sistema.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'No es pot desinstal·lar: %s «%s»; és el predeterminat.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'No s\'hi pot escriure: %s «%s»; comproveu els permisos de la carpeta.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s «%s»: ja té la versió actual.';
$SIGNAL['ADDON_TYPE_module']      = 'mòdul';
$SIGNAL['ADDON_TYPE_template']    = 'plantilla';
$SIGNAL['ADDON_TYPE_language']    = 'idioma';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s «%s»: està al dia.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s «%s»: no s\'ha trobat.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s «%s»: falta info.php o no és vàlid.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Error en pujar «%s»: vegeu els detalls a sota.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Error en pujar: «%s» supera el límit del servidor.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Error en pujar: «%s» supera el límit del formulari.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Error en pujar: «%s» només s\'ha pujat en part.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Error en pujar: no s\'ha triat cap fitxer.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Error en pujar: falta la carpeta temporal del servidor.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Error en pujar: no s\'ha pogut escriure «%s» al disc.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Error en pujar: una extensió de PHP ha aturat la pujada de «%s».';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Error en pujar: error desconegut amb «%s».';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'La carpeta `%s` i tot el seu contingut s\'han eliminat.';
$SIGNAL['RM_FILE_OK']                = 'El fitxer `%s` s\'ha eliminat.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'El camí `%s` no existeix.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'La carpeta `%s` existeix però no es pot llegir.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'No s\'ha pogut eliminar `%s` (permisos, fitxer blocat o un altre error).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Permís denegat en accedir a `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'No s\'ha pogut eliminar la carpeta `%s` o algun dels seus fitxers.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'El nom del lloc web. Apareix a la pestanya del navegador i als resultats de cerca quan una pàgina no té títol propi.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = '<meta:description> per defecte per a les pàgines sense descripció pròpia. Els cercadors sovint la mostren sota el resultat.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Paraules clau per defecte <meta:keywords>, separades per comes. Els grans cercadors gairebé ja no les fan servir.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Text o HTML que la plantilla mostra a la capçalera, p. ex. un lema. Si i on apareix depèn de la plantilla.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Text o HTML per al peu de la plantilla, p. ex. drets d\'autor o un enllaç a l\'avís legal. Depèn de la plantilla.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Activat, les pàgines suprimides es queden a l\'arbre, marcades, i es poden restaurar. Desactivat, la supressió és immediata i definitiva.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Mostra primer una pàgina d\'entrada (intro) en obrir el domini, abans de la pàgina d\'inici. Desactivada, no hi poden accedir ni visitants ni cercadors.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Cada usuari rep una carpeta pròpia als mitjans i només veu aquella. Els administradors ho veuen tot.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Fins a quina profunditat es poden niar les pàgines. Amb 1 només hi ha pàgines de primer nivell.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Activat, es pot assignar un idioma a cada pàgina als seus paràmetres.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Les pàgines es poden assignar a un dels menús de la plantilla, p. ex. el principal o el del peu. La plantilla n\'ha d\'oferir més d\'un.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Permet afegir diverses seccions (mòduls) a una pàgina, treure-les i canviar-ne l\'ordre. Desactivat, cada pàgina conserva les seves.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Les seccions es poden assignar a una zona de la plantilla, p. ex. «Contingut» o «Barra lateral». La plantilla ha d\'oferir més d\'un bloc.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Activat, obrir el domini redirigeix a l\'adreça de la primera pàgina. Desactivat, la primera pàgina apareix directament al domini.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Els visitants poden iniciar la sessió al web, p. ex. per a pàgines privades o només per a registrats.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'El grup dels usuaris que es registren sols. «Desactivat» anul·la el registre. (El grup d\'administradors no s\'ofereix mai.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'El formulari d\'accés rep noms de camp aleatoris a cada crida. Això dificulta els intents automàtics i l\'emplenament automàtic. L\'accés a l\'administració no es veu afectat.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Quant de temps es mostra un missatge després de desar abans de tornar, en mil·lisegons. 0: immediatament, -1: sense redirecció automàtica (botó enrere).';
$HINT['SETTINGS_SEARCH']                     = 'Qui pot fer servir la cerca del web. La resta és a l\'eina WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'L\'idioma per defecte del web i de l\'administració. Cada usuari pot triar el seu a les preferències.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'El fus horari de dates i hores. Cada usuari pot triar el seu a les preferències.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'És un desfasament fix d\'una versió anterior, sense horari d\'estiu. Trieu el vostre fus real (p. ex. Europe/Madrid).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Com es mostren les dates mentre l\'usuari no triï un format propi.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Com es mostren les hores mentre l\'usuari no triï un format propi.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'La plantilla del web. Cada pàgina en pot fer servir una altra.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'La plantilla de l\'àrea d\'administració.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'L\'editor de les seccions de text. «Cap» mostra un camp simple per a HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'La codificació de caràcters de sortida. UTF-8 cobreix tots els idiomes; canviar-la no converteix el contingut existent.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Quins errors i avisos de PHP apareixen a la pàgina. En un web públic s\'haurien d\'amagar (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'El nom de la galeta de sessió. Només minúscules, xifres, guió baix i guionet. Canviar-lo tanca la sessió de tothom.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Prefix de les àncores de secció, p. ex. «wbce_» dona «#wbce_12». Buit: cap àncora.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Aquest caràcter substitueix els espais a les adreces de pàgines noves, p. ex. «-»: «Qui som» passa a «qui-som».';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'La carpeta dels fitxers de pàgina, p. ex. «/pages». Les pàgines existents no es mouen.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'La carpeta dels fitxers pujats, p. ex. «/media». Els fitxers existents no es mouen.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'L\'extensió dels fitxers de pàgina, normalment «.php». Només s\'aplica a pàgines noves.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'El sistema operatiu del servidor web. Windows no té permisos Unix, per això aquests camps s\'amaguen.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Extensions que no es poden pujar als mitjans, separades per comes. Patrons com «ph.*?» en cobreixen diverses.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Els permisos que WBCE dona als fitxers nous.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Els permisos que WBCE dona a les carpetes noves.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Remitent de tots els correus del sistema. Millor una bústia real del vostre domini, si no acaben fàcilment a la brossa.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'El nom que el destinatari veu com a remitent.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '«PHP MAIL» fa servir la funció de correu del servidor. «SMTP» envia per un servidor propi i sol arribar amb més fiabilitat.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'L\'adreça del servidor de correu, p. ex. «smtp.example.com».';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'El port del servidor de correu, normalment 587 (STARTTLS) o 465 (SSL/TLS); triar el xifratge l\'omple. Buit: per defecte.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'El xifratge de la connexió amb el servidor de correu. Ha de correspondre al port.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Activeu-ho si el servidor de correu demana autenticació. Gairebé sempre és així.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'El nom d\'usuari del servidor de correu, normalment l\'adreça completa.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'La contrasenya del servidor de correu. Deixeu-la buida per conservar la desada.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Visible per a tothom';
$HINT['VISIBILITY_HIDDEN']                    = 'Amagada a tots els menús';
$HINT['VISIBILITY_PRIVATE']                   = 'Visible i accessible només amb permís';
$HINT['VISIBILITY_REGISTERED']                = 'Es mostra a tothom als menús, l\'accés requereix permís';
$HINT['VISIBILITY_NONE']                      = 'Ni visible ni accessible';
$HINT['COLOR_MODE_CVD']                       = 'Fa servir colors que també es distingeixen amb daltonisme vermell-verd';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'El valor per defecte per a tothom. Cada usuari pot triar icones i colors a «Les meves dades».';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Serveix per iniciar la sessió. Només un administrador el pot canviar.';
