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
$language_code     = 'ES';
$language_name     = 'Spanish';
$native_name       = 'Español';
$language_version  = '4.0.0';
$language_platform = '1.7.0';
$language_author   = 'Samuel Mateo, Jr. | samuelmateo.com';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Acceso';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Extensiones';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Está aquí: ';
$MENU['FORGOT'] = 'Recuperar los detalles de registro';
$MENU['GROUP'] = 'Grupo';
$MENU['GROUPS'] = 'Grupos';
$MENU['HELP'] = 'Ayuda';
$MENU['LANGUAGES'] = 'Lenguajes';
$MENU['LOGIN'] = 'Entrar';
$MENU['LOGOUT'] = 'Salir';
$MENU['MEDIA'] = 'Medios';
$MENU['MODULES'] = 'Módulos';
$MENU['PAGES'] = 'Páginas';
$MENU['PREFERENCES'] = 'Preferencias';
$MENU['SETTINGS'] = 'Configuración';
$MENU['START'] = 'Inicio';
$MENU['TEMPLATES'] = 'Plantillas';
$MENU['USERS'] = 'Usuarios';
$MENU['VIEW'] = 'Vista Preliminar';


$TEXT['ACTIONS'] = 'Acciones';
$TEXT['ACTIVE'] = 'Activo';
$TEXT['ADD'] = 'Agregar';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Agregar Sección';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administración';
$TEXT['ADMINISTRATION_TOOL'] = 'Herramienta de Administración';
$TEXT['ADMINISTRATORS'] = 'Administradores';
$TEXT['ADVANCED'] = 'Avanzado';
$TEXT['ALLOWED_VIEWERS'] = 'Espectadores Permitidos';
$TEXT['ANCHOR'] = 'Ancla';
$TEXT['APP_NAME'] = 'Nombre de aplicación';
$TEXT['ARE_YOU_SURE'] = '¿Esta seguro?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Volver';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Copia de seguridad';
$TEXT['BASIC'] = 'Basico';
$TEXT['BLOCK'] = 'Block';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Enviando correo de prueba…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Comprobar la configuración del correo';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Cancelar';
$TEXT['CAP_EDIT_CSS'] = 'Editar CSS';
$TEXT['CHANGE'] = 'Cambiar';
$TEXT['CHANGES'] = 'Cambios';
$TEXT['CHANGE_SETTINGS'] = 'Cambiar Configuración';
$TEXT['CHARACTERS'] = 'Caracteres';
$TEXT['CHARSET'] = 'Conjunto de Caraceteres';
$TEXT['CLOSE'] = 'Cerrar';
$TEXT['CODE'] = 'Código';
$TEXT['CODE_SNIPPET'] = 'Fragmento de código';
$TEXT['COLLAPSE'] = 'Colapsar';
$TEXT['COMMENT'] = 'Comentario';
$TEXT['COMMENTS'] = 'Comentarios';
$TEXT['CREATE_FOLDER'] = 'Crear Carpeta';
$TEXT['CURRENT'] = 'Corriente';
$TEXT['CURRENT_PAGE'] = 'Página Actual';
$TEXT['CURRENT_PASSWORD'] = 'Contraseña Actual';
$TEXT['CUSTOM'] = 'Personalizado';
$TEXT['DATABASE'] = 'Base de datos';
$TEXT['DATE'] = 'Fecha';
$TEXT['DATE_FORMAT'] = 'Formato de Fecha';
$TEXT['DEFAULT'] = 'Original';
$TEXT['DEFAULT_CHARSET'] = 'Conjunto de caracteres por defecto';
$TEXT['DELETE'] = 'Eliminar';
$TEXT['DELETED'] = 'Eliminado';
$TEXT['DELETE_DATE'] = 'Fecha de eliminación';
$TEXT['DESCRIPTION'] = 'Descripción';
$TEXT['DESIGNED_FOR'] = 'Diseñado para';
$TEXT['DIRECTORIES'] = 'Directorios';
$TEXT['DISABLED'] = 'Deshabilitado';
$TEXT['DISPLAY_NAME'] = 'Mostrar Nombre';
$TEXT['EMAIL'] = 'Correo electrónico';
$TEXT['ENABLED'] = 'Habilitado';
$TEXT['END'] = 'Fin';
$TEXT['ERROR'] = 'Error';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Usar el valor del sistema (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Ocultar todos los errores y avisos (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Mostrar todos los errores y avisos (desarrollo)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Mostrar errores, ocultar avisos';
$TEXT['EXECUTE'] = 'Ejecución';
$TEXT['EXPAND'] = 'Expandir';
$TEXT['EXTEND_SESSION'] = 'Prolongar la sesión';
$TEXT['EXTENSION'] = 'Extensión';
$TEXT['FIELD'] = 'Campo';
$TEXT['FILE'] = 'Archivo';
$TEXT['FILENAME'] = 'Nombre del archivo';
$TEXT['FILES'] = 'Archivos';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Permisos del Sistema de Archivos';
$TEXT['FOLDER'] = 'Carpeta';
$TEXT['FOOTER'] = 'Pie de página';
$TEXT['FORGOTTEN_DETAILS'] = '¿Lo ha olvidado?';
$TEXT['FORGOT_DETAILS'] = '¿Olvidó los detalles?';
$TEXT['FROM'] = 'De';
$TEXT['FRONTEND'] = 'Front-end';
$TEXT['FUNCTION'] = 'Función';
$TEXT['GO_TO_NEW_PAGE'] = 'Ir a la página nueva';
$TEXT['GROUP'] = 'Grupo';
$TEXT['HEADER'] = 'Encabezado';
$TEXT['HEADING'] = 'Encabezado';
$TEXT['HEADING_ADD_USER'] = 'Añadir usuario';
$TEXT['HEADING_MODIFY_USER'] = 'Modificar usuario';
$TEXT['HEADING_CSS_FILE'] = 'Archivo actual del módulo: ';
$TEXT['HEIGHT'] = 'Altura';
$TEXT['HIDDEN'] = 'Oculto';
$TEXT['HIDE'] = 'Ocultar';
$TEXT['HIDE_ADVANCED'] = 'Ocultar Opciones Avanzadas';
$TEXT['HOME'] = 'Inicio';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Redirección a la página de Inicio';
$TEXT['HOME_FOLDER'] = 'Carpeta personal';
$TEXT['HOME_FOLDERS'] = 'Carpetas personales';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Imagen';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Para instalar o actualizar un idioma, copie el archivo de idioma (por ejemplo DE.php) y la bandera SVG (por ejemplo DE.svg) en la carpeta /languages <strong>por FTP</strong>. Después pulse el botón de recargar.';
$TEXT['INLINE'] = 'En línea';
$TEXT['INSTALL'] = 'Instalar';
$TEXT['INSTALLATION'] = 'Instalación';
$TEXT['INSTALLATION_URL'] = 'URL de Instalación';
$TEXT['INSTALLED'] = 'instalado';
$TEXT['INTRO'] = 'Intro';
$TEXT['INTRO_PAGE'] = 'Página Intro';
$TEXT['KEYWORDS'] = 'Palabras Clave';
$TEXT['LANGUAGE'] = 'Lenguaje';
$TEXT['LENGTH'] = 'Largo';
$TEXT['LEVEL'] = 'Nivel';
$TEXT['LICENSE'] = 'Licencia';
$TEXT['LINK'] = 'Enlace';
$TEXT['LINUX_UNIX_BASED'] = 'basado en Linux/Unix ';
$TEXT['LIST_OPTIONS'] = 'Opciones de Lista';
$TEXT['LOGGED_IN'] = 'Conectado';
$TEXT['LOGIN'] = 'Entrar';
$TEXT['LONG'] = 'Largo';
$TEXT['LOOP'] = 'Bucle';
$TEXT['MAIN'] = 'Principal';
$TEXT['MANAGE'] = 'Administrar';
$TEXT['MEDIA_DIRECTORY'] = 'Directorio de Media';
$TEXT['MENU'] = 'Menú';
$TEXT['MENU_TITLE'] = 'Título del Menú';
$TEXT['MESSAGE'] = 'Mensaje';
$TEXT['MODIFY'] = 'Modificar';
$TEXT['MODIFY_CONTENT'] = 'Modificar Contenido';
$TEXT['MODIFY_SETTINGS'] = 'Cambiar Configuración';
$TEXT['MODULE_PERMISSIONS'] = 'Permisos de Modulo';
$TEXT['MOVE_DOWN'] = 'Bajar';
$TEXT['MOVE_UP'] = 'Subir';
$TEXT['MULTIPLE_MENUS'] = 'Menús Múltiples';
$TEXT['MULTISELECT'] = 'Multi-selección';
$TEXT['NAME'] = 'nombre';
$TEXT['NEED_CURRENT_PASSWORD'] = 'confirme con la contraseña actual';
$TEXT['NEED_TO_LOGIN'] = '¿Necesita Entrar?';
$TEXT['NEW_PASSWORD'] = 'Nueva Contraseña';
$TEXT['NEW_WINDOW'] = 'Nueva Ventana';
$TEXT['NEXT'] = 'Siguiente';
$TEXT['NEXT_PAGE'] = 'Siguiente Página';
$TEXT['NO'] = 'No';
$TEXT['NONE'] = 'Ninguno';
$TEXT['NONE_FOUND'] = 'Ninguna';
$TEXT['NOT_FOUND'] = 'No Encontrado.';
$TEXT['NOT_INSTALLED'] = 'no instalado';
$TEXT['NO_RESULTS'] = 'Ningún Resultado';
$TEXT['OF'] = 'De';
$TEXT['OLDWBCE'] = '<b style="color:red">Hay una nueva versión de WBCE CMS disponible, actualice a </b>';
$TEXT['ON'] = 'En';
$TEXT['OPEN'] = 'Abrir';
$TEXT['OPTION'] = 'Opción';
$TEXT['OTHERS'] = 'Otros';
$TEXT['OUT_OF'] = 'Fuera De';
$TEXT['PAGE'] = 'Página';
$TEXT['PAGES_DIRECTORY'] = 'Directorio de Páginas';
$TEXT['PAGES_PERMISSIONS'] = 'Permisos de páginas';
$TEXT['PAGE_EXTENSION'] = 'Extensión de Página';
$TEXT['PAGE_LANGUAGES'] = 'Lenguages de Página';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Niveles de Páginas';
$TEXT['PAGE_SPACER'] = 'Separador de Página';
$TEXT['PAGE_TITLE'] = 'Título de la Página';
$TEXT['PAGE_TRASH'] = 'Papelera en Página';
$TEXT['PARENT'] = 'Padre';
$TEXT['PASSWORD'] = 'Contraseña';
$TEXT['PATH'] = 'Ruta de acceso';
$TEXT['PHP_ERROR_LEVEL'] = 'Nivel de Reporte de Errores de PHP';
$TEXT['PLEASE_LOGIN'] = 'Inicie sesión';
$TEXT['PLEASE_SELECT'] = 'Elegir';
$TEXT['POST'] = 'Publicación';
$TEXT['POSTS_PER_PAGE'] = 'Posts Por Página';
$TEXT['POST_FOOTER'] = 'Post Pie';
$TEXT['POST_HEADER'] = 'Post Encabezado';
$TEXT['PREVIOUS'] = 'Anterior';
$TEXT['PREVIOUS_PAGE'] = 'Página Anterior';
$TEXT['PRIVATE'] = 'Privada';
$TEXT['PUBLIC'] = 'Pública';
$TEXT['PUBL_END_DATE'] = 'Fecha final';
$TEXT['PUBL_START_DATE'] = 'Fecha inicial';
$TEXT['READ'] = 'Lectura';
$TEXT['READ_MORE'] = 'Más Información';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Registrado';
$TEXT['RELOAD'] = 'Recargar';
$TEXT['RELOAD_PAGE'] = 'Recargar la página';
$TEXT['RENAME'] = 'Renombrar';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Tipos de archivo no permitidos';
$TEXT['REQUIRED'] = 'Obligatorio';
$TEXT['REQUIREMENT'] = 'Requisito';
$TEXT['RESET'] = 'Reiniciar';
$TEXT['RESIZE'] = 'Tamaño';
$TEXT['RESTORE'] = 'Restaurar';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Repetir Nueva Contraseña';
$TEXT['RETYPE_PASSWORD'] = 'Repetir Contraseña';
$TEXT['SAME_WINDOW'] = 'Misma Ventana';
$TEXT['SAVE'] = 'Guardar';
$TEXT['SEARCH'] = 'Buscar';
$TEXT['SEARCHING'] = 'Buscando';
$TEXT['SECTION'] = 'Sección';
$TEXT['SECTION_BLOCKS'] = 'Bloques de la Sección';
$TEXT['SEC_ANCHOR'] = 'Texto del ancla de sección';
$TEXT['SEND_DETAILS'] = 'Enviar Detalles';
$TEXT['SERVER_EMAIL'] = 'Servidor de Email';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Sistema Operativo del Servidor';
$TEXT['SESSION_IDENTIFIER'] = 'Identificador de Sesión';
$TEXT['SETTINGS'] = 'Configuración';
$TEXT['SHORT'] = 'Corto';
$TEXT['SHOW'] = 'Ver';
$TEXT['SHOW_ADVANCED'] = 'Ver Opciones Avanzadas';
$TEXT['SIGNUP'] = 'Firmar';
$TEXT['SIZE'] = 'Tamaño';
$TEXT['SMART_LOGIN'] = 'Entrada Inteligente';
$TEXT['START'] = 'Inicio';
$TEXT['SUBJECT'] = 'Asunto';
$TEXT['SUBMISSION_ID'] = 'Presentación ID';
$TEXT['SUBMITTED'] = 'Presentado';
$TEXT['SUCCESS'] = 'Éxito';
$TEXT['SYSTEM_DEFAULT'] = 'Original del Sistema';
$TEXT['SYSTEM_PERMISSIONS'] = 'Permisos de Sistema';
$TEXT['TABLE_PREFIX'] = 'Prefijo de tablas';
$TEXT['TARGET'] = 'Objetivo';
$TEXT['TARGET_FOLDER'] = 'Carpeta';
$TEXT['TEMPLATE'] = 'Plantilla';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Permisos de plantilla';
$TEXT['TEXT'] = 'Texto';
$TEXT['TEXTAREA'] = 'Área de texto';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Hora';
$TEXT['TIMEZONE'] = 'Huso Horario';
$TEXT['TIME_FORMAT'] = 'Formato de Hora';
$TEXT['COLOR_MODE_CVD'] = 'Daltonismo rojo-verde';
$TEXT['VISIBILITY_ICONS'] = 'Iconos del árbol de páginas';
$TEXT['TITLE'] = 'Título';
$TEXT['TO'] = 'Para';
$TEXT['TOP_FRAME'] = 'Marco Superior';
$TEXT['TRASH_EMPTIED'] = 'Papelera Vacía';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Edite las definiciones CSS en el área de texto inferior.';
$TEXT['TYPE'] = 'Tipo';
$TEXT['UNINSTALL'] = 'Desinstalar';
$TEXT['UNKNOWN'] = 'Desconocido';
$TEXT['UNLIMITED'] = 'Ilimitado';
$TEXT['UP'] = 'Arriba';
$TEXT['UPGRADE'] = 'Actualización';
$TEXT['UPLOAD_FILES'] = 'Subir Archivo(s)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Ususario';
$TEXT['USERNAME'] = 'Nombre de usuario';
$TEXT['USERS_DELETED'] = 'El usuario está marcado como eliminado';
$TEXT['VERIFICATION'] = 'Verificación';
$TEXT['VERSION'] = 'Versión';
$TEXT['VIEW'] = 'Ver';
$TEXT['VIEW_DETAILS'] = 'Ver Detalles';
$TEXT['VISIBILITY'] = 'Visibilidad';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Remitente predeterminado';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Nombre del remitente predeterminado';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Indique abajo una dirección «FROM» y un nombre de remitente predeterminados. Se recomienda una dirección como: <strong>admin@sudominio.com</strong>. Algunos proveedores (p. ej. <em>mail.com</em>) pueden rechazar, para evitar spam, correos con una dirección FROM como <em>name@mail.com</em> enviados a través de un servidor ajeno.<br /><br />Los valores predeterminados solo se usan si WBCE CMS no especifica otros.';
$TEXT['WBMAILER_FUNCTION'] = 'Método de envío';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'Servidor SMTP';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'Contraseña SMTP';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'Usuario SMTP';
$TEXT['WEBSITE_DESCRIPTION'] = 'Descripción del Web';
$TEXT['WEBSITE_FOOTER'] = 'Pie de página del Web';
$TEXT['WEBSITE_HEADER'] = 'Encabezado del Web';
$TEXT['WEBSITE_KEYWORDS'] = 'Palabras Clave del Web';
$TEXT['WEBSITE_TITLE'] = 'Título del Web';
$TEXT['WELCOME_BACK'] = 'Bienvenido';
$TEXT['WIDTH'] = 'Ancho';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Permisos de escritura para todos';
$TEXT['WRITE'] = 'Escritura';
$TEXT['WYSIWYG_EDITOR'] = 'Editor WYSIWYG';
$TEXT['YES'] = 'Si';
$TEXT['SELECT_ALL'] = 'seleccionar todo';
$TEXT['DESELECT_ALL'] = 'deseleccionar todo';


$HEADING['ADDON_PRECHECK_FAILED'] = 'No se cumplen los requisitos de la extensión';
$HEADING['ADD_CHILD_PAGE'] = 'Añadir página hija';
$HEADING['ADD_GROUP'] = 'Agregar Grupo';
$HEADING['ADD_PAGE'] = 'Agregar Página';
$HEADING['ADD_USER'] = 'Agregar Usuario';
$HEADING['ADMINISTRATION_TOOLS'] = 'Herramientas de administración';
$HEADING['CREATE_FOLDER'] = 'Crear Carpeta';
$HEADING['DEFAULT_SETTINGS'] = 'Configuración Original';
$HEADING['GENERAL_SETTINGS'] = 'Configuración General';
$HEADING['INSTALL_LANGUAGE'] = 'Instalar Lenguaje';
$HEADING['INSTALL_MODULE'] = 'Instalar Módulo';
$HEADING['INSTALL_TEMPLATE'] = 'Instalar Plantilla';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Ejecutar archivos de idioma manualmente';
$HEADING['INVOKE_MODULE_FILES'] = 'Ejecutar archivos de módulo manualmente';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Ejecutar archivos de plantilla manualmente';
$HEADING['LANGUAGE_DETAILS'] = 'Detalles del Lenguaje';
$HEADING['MANAGE_SECTIONS'] = 'Administrar Secciones';
$HEADING['MODIFY_GROUP'] = 'Modificar Grupo';
$HEADING['MODIFY_INTRO_PAGE'] = 'Modificar Página Intro';
$HEADING['MODIFY_PAGE'] = 'Modificar Página';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Modificar Configuración de Página';
$HEADING['MODIFY_USER'] = 'Modificar Usuario';
$HEADING['MODULE_DETAILS'] = 'Detalles de Módulo';
$HEADING['MY_SETTINGS'] = 'Mi Configuración';
$HEADING['SEO_SETTINGS'] = 'Ajustes SEO';
$HEADING['SERVER_SETTINGS'] = 'Configuración del Servidor';
$HEADING['TEMPLATE_DETAILS'] = 'Detalles de Plantilla';
$HEADING['UNINSTALL_LANGUAGE'] = 'Desinstalar Lenguaje';
$HEADING['UNINSTALL_MODULE'] = 'Desinstalar Módulo';
$HEADING['UNINSTALL_TEMPLATE'] = 'Desinstalar Plantilla';
$HEADING['UPLOAD_FILES'] = 'Subir Archivo(s)';
$HEADING['WBMAILER_SETTINGS'] = 'Ajustes del correo';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>ATENCIÓN:</b> los ajustes de correo siguientes están siendo sustituidos por los del archivo <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Para usar los ajustes siguientes debe desactivar la matriz en ese archivo.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Error al actualizar la información de la extensión.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Idiomas recargados';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Cuando los módulos se suben por FTP (no recomendado), las funciones <code>install</code>, <code>upgrade</code> y <code>uninstall</code> no se ejecutan automáticamente. Es posible que esos módulos no funcionen bien o no se desinstalen correctamente.<br /><br />Abajo puede ejecutar manualmente esas funciones para los módulos subidos por FTP.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Atención: se perderán las entradas de los módulos en la base de datos. Use esta opción solo si tiene problemas con módulos subidos por FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Módulos recargados';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Sobrescribir archivos más recientes';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'La instalación de la extensión ha fallado. Su sistema no cumple sus requisitos. Para que funcione, solucione los problemas resumidos abajo.';
$MESSAGE['ADDON_RELOAD'] = 'Actualizar la base de datos con la información de los archivos de extensiones (p. ej. tras subirlos por FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Plantillas recargadas';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Privilegios insuficientes para estar aquí';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'La contraseña no puede ser cambiada más de una vez por hora';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'No puedo enviarle la contraseña, contacte a su Administrador';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Email no encontrado en base de datos';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'La contraseña de esta cuenta no se puede restablecer aquí. Contacte con el administrador.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Por favor ingrese su direccion de email';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Su nombre de usuario y contraseña se han enviado a su correo';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'No hay contenido activo que mostrar';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Perdón, no tiene permiso para ver esta página';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'No se pudo escribir en el directorio';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'No se puede desinstalar';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = '¡No se pueden desinstalar los módulos del sistema!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Desinstalación erronea: el archivo seleccionado está en uso';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => 'No se puede desinstalar el {{type}} <b>{{type_name}}</b>, dado que se está utilizando en %d página:',
    'other' => 'No se puede desinstalar el {{type}} <b>{{type_name}}</b>, dado que se está utilizando en %d páginas:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'No se puede desinstalar el template {{name}} dado que se trata del template estándar.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = '¡No se puede desinstalar la plantilla <b>{{name}}</b> porque es el tema de administración predeterminado!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'El archivo a subir debe ser del siguiente formato:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'El archivo a subir debe ser de uno de los siguientes formatos:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Vuelva y complete todos los campos';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = '¡El módulo no está instalado correctamente!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'No instalado';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Por favor, sea paciente. Esto puede tardar un rato.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Vuelva pronto...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = '¡Infracción de seguridad! ¡Acceso denegado!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Desinstalación correcta';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Sitio web en construcción';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Este grupo todavía tiene miembros.';
$MESSAGE['GROUPS_ADDED'] = 'Nuevo grupo agregado';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = '¿Está seguro que desea eliminar el grupo selecciondo (y los usuarios que lo componen)?';
$MESSAGE['GROUPS_DELETED'] = 'Grupo eliminado';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'El nombre del grupo está vació';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Nombre de grupo ya existe';
$MESSAGE['GROUPS_SAVED'] = 'Grupo guardado';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Nombre de usuario o contraseña incorrectos';
$MESSAGE['LOGIN_BLOCKED'] = 'Se le ha bloqueado temporalmente por demasiados intentos fallidos de inicio de sesión. Inténtelo más tarde.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Demasiados intentos de inicio de sesión';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Introduzca abajo su nombre de usuario y contraseña';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'ingrese su Contraseña';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Introduzca un nombre de usuario';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'El Nombre no ha sido cambiado';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Archivo eliminado';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'La carpeta indicada no existe o no está permitida.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Esa carpeta ya existe';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'No se pudo crear carpeta';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Ese archivo ya existe';
$MESSAGE['MEDIA_NONE_FOUND'] = 'No hay medias en esta carpeta';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'El número de verificación que ha introducido es incorrecto.';
$MESSAGE['PAGES_ADDED'] = 'Página agregada';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Inagrese un título de menú';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Ingrese un título de página';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Error creando archivo de acceso en el directorio /pages (privilegios insuficientes)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Error eliminando archivo de acceso en el directorio /pages (privilegios insuficientes)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Error reordenando la página';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Está seguro que desea eliminar esta página y todas sus sub-páginas';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Usted no tiene permiso para modificar esta página';
$MESSAGE['PAGES_INTRO_LINK'] = 'Pinche aquí para modificar Intro';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'No se pudo escribir en el archivo /pages/intro.php (privilegios insuficientes)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Intro guardada';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Última modificación hecha por';
$MESSAGE['PAGES_NOT_FOUND'] = 'No se ha encontrado la página';
$MESSAGE['PAGES_NOT_SAVED'] = 'Error guardando la página';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Ya existe una página con un título igual o similar';
$MESSAGE['PAGES_REORDERED'] = 'Orden de página cambiado';
$MESSAGE['PAGES_SAVED'] = 'Página guardada correctamente';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Configuración de Página guardada';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Propiedades de la sección guardadas';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'El (actual) es incorrecto';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Detalles guardados';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Se usaron caracteres no válidos en la contraseña';
$MESSAGE['PREFERENCES_LOCKED'] = 'Los datos de esta cuenta solo puede cambiarlos el administrador.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Contraseña cambiada';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'No se pudo modificar el registro.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'El registro se ha actualizado.';
$MESSAGE['RECORD_NEW_SAVED'] = 'El registro nuevo se ha añadido.';
$MESSAGE['SESSION_EXPIRED'] = 'Su sesión ha caducado. Recargue la página e inicie sesión de nuevo; los cambios no guardados se perderán.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Su sesión ha caducado: la última acción no se ejecutó y no se guardó nada. Recargue la página e inicie sesión de nuevo.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Su sesión caducará en %s. Guarde los cambios o prolongue la sesión.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Esta página ha estado abierta demasiado tiempo y su clave de seguridad ha caducado: la última acción no se ejecutó. Recargue la página e inténtelo de nuevo.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'quedan %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = 'sobran %d';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Este valor no es válido';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Atención: Este botón eliminará los cambios que no hayan sido guardados.';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Este campo es obligatorio';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'El puerto 587 corresponde a STARTTLS y el 465 a SSL/TLS. Elija el cifrado o el puerto correspondiente.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Es una dirección ficticia (example.com, .test, .invalid …): no se puede enviar ni recibir correo con ella.';
$MESSAGE['SETTINGS_SAVED'] = 'Configuración guardada';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'No se pudo abrir el archivo de configuración';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'No se pudo escribir en el archivo de configuración';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Atención: Sólo recomendado para entornos de prueba';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Sus datos de acceso...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Debe ingresar una direccion de email';
$MESSAGE['START_CURRENT_USER'] = 'Estás conectado como:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'El directorio de instalación todavía existe. Es buena idea eliminarlo!';
$MESSAGE['START_VAR_EXPOSED'] = 'La carpeta var/ (registros, copias de seguridad, cachés) se puede leer desde la web.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess existe, pero el servidor web no lo aplica.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'Falta var/.htaccess y no se pudo crear: súbalo o dé permiso de escritura a var/.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Bloquee var/ en la configuración del servidor web:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = '¿No tiene acceso a la configuración del servidor? Envíe estas líneas a su proveedor de alojamiento.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Los archivos SVG, HTML y XML subidos no están protegidos.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Abierto directamente en el navegador, un archivo así puede ejecutar un script con sus permisos. El servidor web no aplica media/.htaccess: las cabeceras Content-Security-Policy (sandbox) y X-Content-Type-Options (nosniff) no llegan. Añádalas en la configuración del servidor web:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'La comprobación de integridad ha fallado, contacte con el administrador o con el foro de WBCE';
$MESSAGE['START_WB_URL_SLASH'] = '¡Elimine la barra final de WB_URL en el archivo config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Bienvenido a la consola de Administración';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Atención: para cambiar la plantilla ir a la sección de Configuración';
$MESSAGE['TESTMAIL_SUCCESS'] = 'El servidor de correo ha aceptado el mensaje de prueba para <code>%s</code>. Revise ese buzón: solo un correo que llegue allí demuestra que todo funciona.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'El mensaje de prueba para <code>%s</code> se entregó a la función de correo del servidor (PHP mail). Solo el buzón muestra si se entrega.';
$MESSAGE['TESTMAIL_REASON'] = 'Motivo: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'El correo de prueba se envía a %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'No se pudo enviar el correo de prueba a <code>%s</code>.<br />Revise los ajustes e inténtelo de nuevo.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'El servidor de correo no responde. Revise el cifrado y el puerto (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Los archivos se han subido';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'El archivo supera el valor upload_max_filesize de php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'El archivo supera el valor MAX_FILE_SIZE indicado en el formulario HTML';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'El archivo solo se subió en parte';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'No se subió ningún archivo';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Falta una carpeta temporal';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'No se pudo escribir el archivo en el disco';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Una extensión detuvo la subida';
$MESSAGE['USERS_ADDED'] = 'Nuevo usuario agregado';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Atención: Solo debe escribir en estos campos si desea cambiar la contraseña de este usuario.';
$MESSAGE['USERS_DELETED'] = 'Usuario eliminado';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Email en uso';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Email inválido';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Ningún grupo fue seleccionado';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Las contraseñas no coinciden';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Contraseña muy corta';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'La contraseña introducida es demasiado larga (72 caracteres como máximo)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Otra cuenta ya usa este nombre visible';
$MESSAGE['USERS_SAVED'] = 'Usuario guardado';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'El nombre de usuario ya está en uso';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'El nombre de usuario es demasiado corto';
$MESSAGE['INVALID_SESSION_NAME'] = 'El identificador de sesión contiene caracteres no válidos. Solo se permiten minúsculas, números y un guion.';


$OVERVIEW['ADMINTOOLS'] = 'Acceda a las herramientas de administración de WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Administrar groups de usuarios y sus permisos...';
$OVERVIEW['HELP'] = 'Respuestas a tus preguntas...';
$OVERVIEW['LANGUAGES'] = 'Administrar lenguajes...';
$OVERVIEW['MEDIA'] = 'Administrar archivos en la carpeta Media...';
$OVERVIEW['MODULES'] = 'Administrar módulos de WBCE CMS...';
$OVERVIEW['PAGES'] = 'Administrar páginas del web...';
$OVERVIEW['PREFERENCES'] = 'Cambiar preferencias de email, contraseña, etc... ';
$OVERVIEW['SETTINGS'] = 'Configurar WBCE CMS...';
$OVERVIEW['START'] = 'Administración General';
$OVERVIEW['TEMPLATES'] = 'Administrar plantillas de apariencia...';
$OVERVIEW['USERS'] = 'Administrar acceso de usuarios a WBCE CMS...';
$OVERVIEW['VIEW'] = 'Ver y explorar tu sitio en una nueva ventana...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Detectado: %s «%s».';
$SIGNAL['ADDON_STAGED']          = '%s «%s»: subido, listo para instalar.';
$SIGNAL['ADDON_UNSTAGED']        = '%s «%s»: desinstalado y movido a la zona de espera.';
$SIGNAL['ADDON_DELETED']         = '%s «%s»: eliminado definitivamente.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'No se pudo eliminar definitivamente: %s «%s»; revise los permisos.';
$SIGNAL['ADDON_ACTIVATED']       = '%s «%s»: activado.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s «%s»: desactivado.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s «%s»: archivo extraído.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s «%s»: la extracción ha fallado.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Bloqueado por CodeVet: %s «%s» contiene código no permitido y no se ha admitido.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Aviso de CodeVet para %s «%s»: marcado pero no bloqueado; revise el código fuente.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s «%s»: descargado.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s «%s»: la descarga ha fallado.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s «%s»: requisito cumplido.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s «%s»: requisito no cumplido; instalación cancelada.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s «%s»: instalado.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s «%s»: actualizado.';
$SIGNAL['ADDON_DB_ERROR']        = '%s «%s»: error de base de datos.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s «%s»: script ejecutado.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s «%s»: no se encontró ningún script (omitido).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s «%s»: el script ha notificado un error.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s «%s»: eliminado del disco.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s «%s»: recargado desde el disco.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'No se puede desinstalar: %s «%s»; todavía está en uso.';
$SIGNAL['ADDON_IS_CORE']         = 'No se puede desinstalar: %s «%s»; es un componente del sistema.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'No se puede desinstalar: %s «%s»; es el predeterminado.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'No se puede escribir: %s «%s»; revise los permisos de la carpeta.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s «%s»: ya está en la versión actual.';
$SIGNAL['ADDON_TYPE_module']      = 'módulo';
$SIGNAL['ADDON_TYPE_template']    = 'plantilla';
$SIGNAL['ADDON_TYPE_language']    = 'idioma';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s «%s»: está al día.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s «%s»: no encontrado.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s «%s»: falta info.php o no es válido.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Error al subir «%s»: vea los detalles abajo.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Error al subir: «%s» supera el tamaño máximo del servidor.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Error al subir: «%s» supera el tamaño máximo del formulario.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Error al subir: «%s» solo se subió en parte.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Error al subir: no se seleccionó ningún archivo.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Error al subir: falta la carpeta temporal del servidor.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Error al subir: no se pudo escribir «%s» en el disco.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Error al subir: una extensión de PHP detuvo la subida de «%s».';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Error al subir: error desconocido con «%s».';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'La carpeta `%s` y todo su contenido se han eliminado.';
$SIGNAL['RM_FILE_OK']                = 'El archivo `%s` se ha eliminado.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'La ruta `%s` no existe.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'La carpeta `%s` existe pero no se puede leer.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'No se pudo eliminar `%s` (permisos, archivo bloqueado u otro error).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Permiso denegado al acceder a `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'No se pudo eliminar la carpeta `%s` o alguno de sus archivos.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'El nombre del sitio web. Aparece en la pestaña del navegador y en los resultados de búsqueda cuando una página no tiene título propio.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = '<meta:description> predeterminada para las páginas sin descripción propia. Los buscadores suelen mostrarla bajo el resultado.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Palabras clave predeterminadas <meta:keywords>, separadas por comas. Los grandes buscadores apenas las usan ya.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Texto o HTML que la plantilla muestra en la cabecera, p. ej. un lema. Que aparezca y dónde depende de la plantilla.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Texto o HTML para el pie de la plantilla, p. ej. un copyright o un enlace al aviso legal. Que aparezca y dónde depende de la plantilla.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Activado, las páginas eliminadas permanecen en el árbol, marcadas como eliminadas, y se pueden restaurar. Desactivado, una página eliminada desaparece definitivamente al instante.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Muestra primero una página de entrada (intro) al abrir el dominio, antes de la página de inicio. Desactivada, ni visitantes ni buscadores pueden acceder a ella.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Cada usuario recibe una carpeta propia en los medios y solo ve esa. Los administradores siguen viéndolo todo.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Hasta qué profundidad se pueden anidar las páginas. Con 1 solo hay páginas de primer nivel, sin subpáginas.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Activado, a cada página se le puede asignar un idioma en sus ajustes.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Las páginas se pueden asignar a uno de varios menús de la plantilla, p. ej. el principal o el del pie. La plantilla debe ofrecer más de un menú.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Permite añadir varias secciones (módulos) a una página, quitarlas y cambiar su orden. Desactivado, cada página conserva sus secciones.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Las secciones se pueden asignar a una zona de la plantilla, p. ej. «Contenido» o «Barra lateral». La plantilla debe ofrecer más de un bloque.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Activado, al abrir el dominio se redirige a la dirección de la primera página. Desactivado, la primera página aparece directamente en el dominio.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Los visitantes pueden iniciar sesión en el sitio, p. ej. para páginas privadas o solo para usuarios registrados.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'El grupo de los usuarios que se registran solos. «Desactivado» anula el registro. (El grupo de administradores nunca se ofrece.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'El formulario de acceso del sitio recibe nombres de campo aleatorios en cada llamada. Esto dificulta los intentos automatizados y el autocompletado. El acceso a la administración no se ve afectado.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Cuánto tiempo permanece un mensaje tras guardar antes de volver, en milisegundos. 0 significa al instante, -1 sin redirección automática (botón volver).';
$HINT['SETTINGS_SEARCH']                     = 'Quién puede usar la búsqueda del sitio. Todo lo demás está en la herramienta de administración WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'El idioma predeterminado del sitio y de la administración. Cada usuario puede elegir el suyo en sus preferencias.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'La zona horaria en la que se muestran fechas y horas. Cada usuario puede elegir la suya en sus preferencias.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Es un desfase fijo de una versión anterior, sin horario de verano. Elija su zona horaria real (p. ej. Europe/Madrid).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Cómo se muestran las fechas mientras un usuario no elija su propio formato.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Cómo se muestran las horas mientras un usuario no elija su propio formato.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'La plantilla del sitio. Cada página puede usar otra en sus ajustes.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'La plantilla del área de administración.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'El editor de las secciones de texto. «Ninguno» muestra un campo simple para HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'La codificación de caracteres de la salida. UTF-8 cubre todos los idiomas; cambiarla no convierte el contenido existente.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Qué errores y avisos de PHP aparecen en la página. En un sitio público deberían ocultarse (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'El nombre de la cookie de sesión. Solo minúsculas, números, guion bajo y guion. Cambiarlo cierra la sesión de todos.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Prefijo de las anclas de sección, p. ej. «wbce_» da «#wbce_12». Déjelo vacío para no generar anclas.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Este carácter sustituye los espacios en las direcciones de páginas nuevas, p. ej. «-»: «Sobre nosotros» pasa a «sobre-nosotros».';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'La carpeta de los archivos de página, p. ej. «/pages». Las páginas existentes no se mueven al cambiarla.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'La carpeta de los archivos subidos, p. ej. «/media». Los archivos existentes no se mueven al cambiarla.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'La extensión de los archivos de página, normalmente «.php». Solo se aplica a páginas nuevas.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'El sistema operativo del servidor web. Windows no tiene permisos de archivo Unix, por eso sus campos se ocultan.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Extensiones que no se pueden subir a los medios, separadas por comas. Patrones como «ph.*?» abarcan varias.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Los permisos que WBCE da a los archivos nuevos.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Los permisos que WBCE da a las carpetas nuevas.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Remitente de todos los correos del sistema (contraseña olvidada, registro, formularios). Mejor un buzón real de su dominio, o acabarán fácilmente como spam.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'El nombre que el destinatario ve como remitente.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '«PHP MAIL» usa la función de correo del servidor. «SMTP» envía por un servidor propio y suele llegar con más fiabilidad.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'La dirección del servidor de correo, p. ej. «smtp.example.com».';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'El puerto del servidor de correo, normalmente 587 (STARTTLS) o 465 (SSL/TLS); al elegir el cifrado se rellena. Vacío significa el predeterminado.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'El cifrado de la conexión con el servidor de correo. Debe corresponder al puerto.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Actívelo si el servidor de correo exige autenticación. Casi siempre es así.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'El nombre de usuario del servidor de correo, normalmente la dirección completa.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'La contraseña del servidor de correo. Déjela vacía para conservar la guardada.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Visible para todos';
$HINT['VISIBILITY_HIDDEN']                    = 'Oculta en todos los menús';
$HINT['VISIBILITY_PRIVATE']                   = 'Visible y accesible solo con permiso';
$HINT['VISIBILITY_REGISTERED']                = 'Se muestra a todos en los menús, el acceso requiere permiso';
$HINT['VISIBILITY_NONE']                      = 'Ni visible ni accesible';
$HINT['COLOR_MODE_CVD']                       = 'Usa colores que también se distinguen con daltonismo rojo-verde';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'El valor predeterminado para todos. Cada usuario puede elegir sus iconos y los colores para daltonismo en «Mis datos».';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Con él inicia sesión. Solo un administrador puede cambiarlo.';
