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
$language_code     = 'BG';
$language_name     = 'Bulgarian';
$native_name       = 'Български';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Hristo Benev(Христо Бенев)';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Достъп';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Добавки';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Вие сте тук: ';
$MENU['FORGOT'] = 'Забравих данните за вход';
$MENU['GROUP'] = 'Група';
$MENU['GROUPS'] = 'Групи';
$MENU['HELP'] = 'Помощ';
$MENU['LANGUAGES'] = 'Езици';
$MENU['LOGIN'] = 'Вход';
$MENU['LOGOUT'] = 'Изход';
$MENU['MEDIA'] = 'Медиа';
$MENU['MODULES'] = 'Модули';
$MENU['PAGES'] = 'Страници';
$MENU['PREFERENCES'] = 'Предпочитания';
$MENU['SETTINGS'] = 'Настройки';
$MENU['START'] = 'Начало';
$MENU['TEMPLATES'] = 'Шаблони';
$MENU['USERS'] = 'Потребители';
$MENU['VIEW'] = 'Виж';


$TEXT['ACTIONS'] = 'Действия';
$TEXT['ACTIVE'] = 'Активиран';
$TEXT['ADD'] = 'Добави';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Добави секция';
$TEXT['ADMIN'] = 'Администратор';
$TEXT['ADMINISTRATION'] = 'Администрация';
$TEXT['ADMINISTRATION_TOOL'] = 'Инструмент за администриране';
$TEXT['ADMINISTRATORS'] = 'Администратори';
$TEXT['ADVANCED'] = 'Разширена';
$TEXT['ALLOWED_VIEWERS'] = 'Позволени зрители';
$TEXT['ANCHOR'] = 'Котва';
$TEXT['APP_NAME'] = 'Име на приложението';
$TEXT['ARE_YOU_SURE'] = 'Сигурни ли сте?';
$TEXT['AUTHOR'] = 'Автор';
$TEXT['BACK'] = 'Назад';
$TEXT['BACKEND'] = 'Администрация';
$TEXT['BACKUP'] = 'Резервно копие';
$TEXT['BASIC'] = 'Основна';
$TEXT['BLOCK'] = 'Блокирай';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Изпращане на тестов имейл…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Проверка на настройките за имейл';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Отказ';
$TEXT['CAP_EDIT_CSS'] = 'Редактиране на CSS';
$TEXT['CHANGE'] = 'Смени';
$TEXT['CHANGES'] = 'Промени';
$TEXT['CHANGE_SETTINGS'] = 'Промени настройките';
$TEXT['CHARACTERS'] = 'Знаци';
$TEXT['CHARSET'] = 'Кодова таблица';
$TEXT['CLOSE'] = 'Затвори';
$TEXT['CODE'] = 'Код';
$TEXT['CODE_SNIPPET'] = 'Фрагмент код';
$TEXT['COLLAPSE'] = 'Свий';
$TEXT['COMMENT'] = 'Коментар';
$TEXT['COMMENTS'] = 'Коментари';
$TEXT['CREATE_FOLDER'] = 'Създай папка/и/';
$TEXT['CURRENT'] = 'Текуща';
$TEXT['CURRENT_PAGE'] = 'Текуща страница';
$TEXT['CURRENT_PASSWORD'] = 'Текуща парола';
$TEXT['CUSTOM'] = 'По мярка';
$TEXT['DATABASE'] = 'База данни';
$TEXT['DATE'] = 'Дата';
$TEXT['DATE_FORMAT'] = 'Формат дата';
$TEXT['DEFAULT'] = 'По подразбиране';
$TEXT['DEFAULT_CHARSET'] = 'Кодова таблица по подразбиране';
$TEXT['DELETE'] = 'Изтрий';
$TEXT['DELETED'] = 'Изтрита';
$TEXT['DELETE_DATE'] = 'Дата на изтриване';
$TEXT['DESCRIPTION'] = 'Описание';
$TEXT['DESIGNED_FOR'] = 'Направен за';
$TEXT['DIRECTORIES'] = 'Папки';
$TEXT['DISABLED'] = 'Деактивиран';
$TEXT['DISPLAY_NAME'] = 'Покажи име';
$TEXT['EMAIL'] = 'Имейл';
$TEXT['ENABLED'] = 'Позволен';
$TEXT['END'] = 'Край';
$TEXT['ERROR'] = 'Грешка';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Системна стойност по подразбиране (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Скриване на всички грешки и известия (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Показване на всички грешки и известия (разработка)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Показване на грешки, скриване на известия';
$TEXT['EXECUTE'] = 'Изпълнение';
$TEXT['EXPAND'] = 'Разшири';
$TEXT['EXTEND_SESSION'] = 'Удължаване на сесията';
$TEXT['EXTENSION'] = 'Разширение';
$TEXT['FIELD'] = 'Поле';
$TEXT['FILE'] = 'Файл';
$TEXT['FILENAME'] = 'Име на файл';
$TEXT['FILES'] = 'Файлове';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Позволения - файлова система';
$TEXT['FOLDER'] = 'Папка';
$TEXT['FOOTER'] = 'Долен колонтитул';
$TEXT['FORGOTTEN_DETAILS'] = 'Забравени детайли?';
$TEXT['FORGOT_DETAILS'] = 'Забравени детайли?';
$TEXT['FROM'] = 'От';
$TEXT['FRONTEND'] = 'Front-end';
$TEXT['FUNCTION'] = 'Функция';
$TEXT['GO_TO_NEW_PAGE'] = 'Към новата страница';
$TEXT['GROUP'] = 'Група';
$TEXT['HEADER'] = 'Горен колонтитул';
$TEXT['HEADING'] = 'Заглавие';
$TEXT['HEADING_ADD_USER'] = 'Добавяне на потребител';
$TEXT['HEADING_MODIFY_USER'] = 'Промяна на потребител';
$TEXT['HEADING_CSS_FILE'] = 'Текущ файл на модула: ';
$TEXT['HEIGHT'] = 'Височина';
$TEXT['HIDDEN'] = 'Скрит';
$TEXT['HIDE'] = 'Скрий';
$TEXT['HIDE_ADVANCED'] = 'Скрий разширените опции';
$TEXT['HOME'] = 'Начало';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Пренасочване на началната страница';
$TEXT['HOME_FOLDER'] = 'Лична папка';
$TEXT['HOME_FOLDERS'] = 'Лични папки';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Картинка';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'За да инсталирате или обновите език, копирайте езиковия файл (например DE.php) и флага SVG (например DE.svg) в папката /languages <strong>чрез FTP</strong>. След това щракнете бутона за презареждане.';
$TEXT['INLINE'] = 'Вграден';
$TEXT['INSTALL'] = 'Инсталирай';
$TEXT['INSTALLATION'] = 'Инсталация';
$TEXT['INSTALLATION_URL'] = 'URL - инсталация';
$TEXT['INSTALLED'] = 'инсталиран';
$TEXT['INTRO'] = 'Въведение';
$TEXT['INTRO_PAGE'] = 'Въвеждаща страница';
$TEXT['KEYWORDS'] = 'Ключови думи';
$TEXT['LANGUAGE'] = 'Език';
$TEXT['LENGTH'] = 'Дължина';
$TEXT['LEVEL'] = 'Ниво';
$TEXT['LICENSE'] = 'Лиценз';
$TEXT['LINK'] = 'Връзка';
$TEXT['LINUX_UNIX_BASED'] = 'Линукс/Юникс базирана';
$TEXT['LIST_OPTIONS'] = 'Списък - опции';
$TEXT['LOGGED_IN'] = 'Влязъл';
$TEXT['LOGIN'] = 'Вход';
$TEXT['LONG'] = 'Дълъг';
$TEXT['LOOP'] = 'Цикъл';
$TEXT['MAIN'] = 'Основен';
$TEXT['MANAGE'] = 'Управление';
$TEXT['MEDIA_DIRECTORY'] = 'Папка медия';
$TEXT['MENU'] = 'Меню';
$TEXT['MENU_TITLE'] = 'Заглавие на менюто';
$TEXT['MESSAGE'] = 'Съобщение';
$TEXT['MODIFY'] = 'Промени';
$TEXT['MODIFY_CONTENT'] = 'Промени съдържанието';
$TEXT['MODIFY_SETTINGS'] = 'Промени настройките';
$TEXT['MODULE_PERMISSIONS'] = 'Права модули';
$TEXT['MOVE_DOWN'] = 'Надолу';
$TEXT['MOVE_UP'] = 'Нагоре';
$TEXT['MULTIPLE_MENUS'] = 'Множество менюта';
$TEXT['MULTISELECT'] = 'Множествен избор';
$TEXT['NAME'] = 'Име';
$TEXT['NEED_CURRENT_PASSWORD'] = 'потвърдете с текущата парола';
$TEXT['NEED_TO_LOGIN'] = 'Искате да влезете?';
$TEXT['NEW_PASSWORD'] = 'Нова парола';
$TEXT['NEW_WINDOW'] = 'Нов прозорец';
$TEXT['NEXT'] = 'Следващ';
$TEXT['NEXT_PAGE'] = 'Слдваща страница';
$TEXT['NO'] = 'Не';
$TEXT['NONE'] = 'Нищо';
$TEXT['NONE_FOUND'] = 'Нищо не е намерено';
$TEXT['NOT_FOUND'] = 'Не е намерен';
$TEXT['NOT_INSTALLED'] = 'не е инсталиран';
$TEXT['NO_RESULTS'] = 'Няма резултати';
$TEXT['OF'] = 'От';
$TEXT['OLDWBCE'] = '<b style="color:red">Налична е нова версия на WBCE CMS, обновете до </b>';
$TEXT['ON'] = 'Включено';
$TEXT['OPEN'] = 'Отваряне';
$TEXT['OPTION'] = 'Опция';
$TEXT['OTHERS'] = 'Други';
$TEXT['OUT_OF'] = 'от';
$TEXT['PAGE'] = 'Страница';
$TEXT['PAGES_DIRECTORY'] = 'Папка страници';
$TEXT['PAGES_PERMISSIONS'] = 'Права за страниците';
$TEXT['PAGE_EXTENSION'] = 'Разширена страница';
$TEXT['PAGE_LANGUAGES'] = 'Страница езици';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Ограничение на нивата на страниците';
$TEXT['PAGE_SPACER'] = 'Разделител в адресите';
$TEXT['PAGE_TITLE'] = 'Заглавие на страницата';
$TEXT['PAGE_TRASH'] = 'Кошче за страници';
$TEXT['PARENT'] = 'Родител';
$TEXT['PASSWORD'] = 'Парола';
$TEXT['PATH'] = 'Път';
$TEXT['PHP_ERROR_LEVEL'] = 'Ниво на отчитане на PHP грешки';
$TEXT['PLEASE_LOGIN'] = 'Моля, влезте';
$TEXT['PLEASE_SELECT'] = 'Моля изберете';
$TEXT['POST'] = 'Остави';
$TEXT['POSTS_PER_PAGE'] = 'Публикации на страница';
$TEXT['POST_FOOTER'] = 'Долна част на публикацията';
$TEXT['POST_HEADER'] = 'Горна част на публикацията';
$TEXT['PREVIOUS'] = 'Предишен';
$TEXT['PREVIOUS_PAGE'] = 'Предишна страница';
$TEXT['PRIVATE'] = 'Закрит достъп';
$TEXT['PUBLIC'] = 'Публична';
$TEXT['PUBL_END_DATE'] = 'Крайна дата';
$TEXT['PUBL_START_DATE'] = 'Начална дата';
$TEXT['READ'] = 'Четене';
$TEXT['READ_MORE'] = 'Прочети повече';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Регистриран';
$TEXT['RELOAD'] = 'Обнови';
$TEXT['RELOAD_PAGE'] = 'Презареждане на страницата';
$TEXT['RENAME'] = 'Преименувай';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Забранени типове файлове';
$TEXT['REQUIRED'] = 'Задължително';
$TEXT['REQUIREMENT'] = 'Изискване';
$TEXT['RESET'] = 'Нулирай';
$TEXT['RESIZE'] = 'Промени размера';
$TEXT['RESTORE'] = 'Възстанови';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Още веднъж новата парола';
$TEXT['RETYPE_PASSWORD'] = 'Още веднъж паролата';
$TEXT['SAME_WINDOW'] = 'Същия прозорец';
$TEXT['SAVE'] = 'Запази';
$TEXT['SEARCH'] = 'Търси';
$TEXT['SEARCHING'] = 'Търся';
$TEXT['SECTION'] = 'Секция';
$TEXT['SECTION_BLOCKS'] = 'Блокове на секции';
$TEXT['SEC_ANCHOR'] = 'Текст на котвата на секцията';
$TEXT['SEND_DETAILS'] = 'Изпрати детайлите';
$TEXT['SERVER_EMAIL'] = 'Email на сървъра';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Операционна ситема на сървъра';
$TEXT['SESSION_IDENTIFIER'] = 'Идентификатор сесия';
$TEXT['SETTINGS'] = 'Настройки';
$TEXT['SHORT'] = 'Къс';
$TEXT['SHOW'] = 'Покажи';
$TEXT['SHOW_ADVANCED'] = 'Покажи разширени опции';
$TEXT['SIGNUP'] = 'Запищи се';
$TEXT['SIZE'] = 'Големина';
$TEXT['SMART_LOGIN'] = 'Интелигентен вход';
$TEXT['START'] = 'Начало';
$TEXT['SUBJECT'] = 'Сюжет';
$TEXT['SUBMISSION_ID'] = 'Подаден ID';
$TEXT['SUBMITTED'] = 'Подаден';
$TEXT['SUCCESS'] = 'Успех';
$TEXT['SYSTEM_DEFAULT'] = 'По подразбиране на системата';
$TEXT['SYSTEM_PERMISSIONS'] = 'Системни права';
$TEXT['TABLE_PREFIX'] = 'Префикс на таблица';
$TEXT['TARGET'] = 'Цел';
$TEXT['TARGET_FOLDER'] = 'Към папка';
$TEXT['TEMPLATE'] = 'Шаблон';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Позволения шаблон';
$TEXT['TEXT'] = 'Текст';
$TEXT['TEXTAREA'] = 'Текстово пространство';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Час';
$TEXT['TIMEZONE'] = 'Времева зона';
$TEXT['TIME_FORMAT'] = 'Формат време';
$TEXT['COLOR_MODE_CVD'] = 'Червено-зелена цветна слепота';
$TEXT['VISIBILITY_ICONS'] = 'Икони в дървото на страниците';
$TEXT['TITLE'] = 'Титла';
$TEXT['TO'] = 'До';
$TEXT['TOP_FRAME'] = 'Горна рамка';
$TEXT['TRASH_EMPTIED'] = 'Кошчето изпразнено';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Редактирайте CSS дефинициите в полето по-долу.';
$TEXT['TYPE'] = 'Тип';
$TEXT['UNINSTALL'] = 'Деинсталирай';
$TEXT['UNKNOWN'] = 'Неизвестно';
$TEXT['UNLIMITED'] = 'Без лимит';
$TEXT['UP'] = 'Нагоре';
$TEXT['UPGRADE'] = 'Надграждане';
$TEXT['UPLOAD_FILES'] = 'Качи файлове';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Потребител';
$TEXT['USERNAME'] = 'Потребителско име';
$TEXT['USERS_DELETED'] = 'Потребителят е отбелязан като изтрит';
$TEXT['VERIFICATION'] = 'Проверка';
$TEXT['VERSION'] = 'Версия';
$TEXT['VIEW'] = 'Преглед';
$TEXT['VIEW_DETAILS'] = 'Виж детайлите';
$TEXT['VISIBILITY'] = 'Видимост';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Адрес на подателя по подразбиране';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Име на подателя по подразбиране';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Посочете по-долу адрес „FROM“ и име на подателя по подразбиране. Препоръчва се адрес като: <strong>admin@vashdomain.bg</strong>. Някои доставчици (напр. <em>mail.com</em>) може да отхвърлят заради спам писма с адрес FROM като <em>name@mail.com</em>, изпратени през чужд сървър.<br /><br />Стойностите по подразбиране се използват само когато WBCE CMS не зададе други.';
$TEXT['WBMAILER_FUNCTION'] = 'Начин на изпращане';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP сървър';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP парола';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP потребителско име';
$TEXT['WEBSITE_DESCRIPTION'] = 'Описание на сайта';
$TEXT['WEBSITE_FOOTER'] = 'Долен колонтитул на сайта';
$TEXT['WEBSITE_HEADER'] = 'Горен колонтитул на сайта';
$TEXT['WEBSITE_KEYWORDS'] = 'Ключови дума на сайта';
$TEXT['WEBSITE_TITLE'] = 'Заглавие на сайта';
$TEXT['WELCOME_BACK'] = 'Добре дошли';
$TEXT['WIDTH'] = 'Ширина';
$TEXT['WINDOWS'] = 'Уиндоус';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Права за запис от всички';
$TEXT['WRITE'] = 'Запис';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG редактор';
$TEXT['YES'] = 'Да';
$TEXT['SELECT_ALL'] = 'избери всички';
$TEXT['DESELECT_ALL'] = 'отмени избора';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Изискванията на добавката не са изпълнени';
$HEADING['ADD_CHILD_PAGE'] = 'Добавяне на подстраница';
$HEADING['ADD_GROUP'] = 'Добавяне на група';
$HEADING['ADD_PAGE'] = 'Добави страница';
$HEADING['ADD_USER'] = 'Добави потребител';
$HEADING['ADMINISTRATION_TOOLS'] = 'Административни инструменти';
$HEADING['CREATE_FOLDER'] = 'Създай папка';
$HEADING['DEFAULT_SETTINGS'] = 'Настройки по подразбиране';
$HEADING['GENERAL_SETTINGS'] = 'Общи настройки';
$HEADING['INSTALL_LANGUAGE'] = 'Инсталирай език';
$HEADING['INSTALL_MODULE'] = 'Инсталирай модул';
$HEADING['INSTALL_TEMPLATE'] = 'Инсталирай шаблон';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Ръчно изпълнение на езиковите файлове';
$HEADING['INVOKE_MODULE_FILES'] = 'Ръчно изпълнение на файловете на модулите';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Ръчно изпълнение на файловете на шаблоните';
$HEADING['LANGUAGE_DETAILS'] = 'Детайли за език';
$HEADING['MANAGE_SECTIONS'] = 'Управление на секциите';
$HEADING['MODIFY_GROUP'] = 'Промени група';
$HEADING['MODIFY_INTRO_PAGE'] = 'Промени въвеждащата страница';
$HEADING['MODIFY_PAGE'] = 'Промени страница';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Промени настройките на страница';
$HEADING['MODIFY_USER'] = 'Промени потребител';
$HEADING['MODULE_DETAILS'] = 'Детайли за модул';
$HEADING['MY_SETTINGS'] = 'Моите настройки';
$HEADING['SEO_SETTINGS'] = 'SEO настройки';
$HEADING['SERVER_SETTINGS'] = 'Настройки сървър';
$HEADING['TEMPLATE_DETAILS'] = 'Детайли за шаблон';
$HEADING['UNINSTALL_LANGUAGE'] = 'Деинсталирай език';
$HEADING['UNINSTALL_MODULE'] = 'Деинсталирай модул';
$HEADING['UNINSTALL_TEMPLATE'] = 'Деинсталирай шаблон';
$HEADING['UPLOAD_FILES'] = 'Качване на файлове';
$HEADING['WBMAILER_SETTINGS'] = 'Настройки на пощата';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>ВНИМАНИЕ:</b> настройките за поща по-долу в момента се заменят от настройките във файла <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />За да използвате настройките по-долу, трябва да изключите масива в този файл.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Грешка при обновяване на информацията за добавката.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Езиците са презаредени';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'При модули, качени чрез FTP (не се препоръчва), функциите <code>install</code>, <code>upgrade</code> и <code>uninstall</code> не се изпълняват автоматично. Такива модули може да не работят или да не се деинсталират правилно.<br /><br />По-долу можете да ги изпълните ръчно.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Внимание: съществуващите записи за модулите в базата данни ще бъдат изгубени. Използвайте само при проблеми с модули, качени чрез FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Модулите са презаредени';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Презаписване на по-новите файлове';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Инсталацията на добавката се провали. Системата ви не отговаря на изискванията ѝ. Отстранете проблемите по-долу.';
$MESSAGE['ADDON_RELOAD'] = 'Обновяване на базата данни с информацията от файловете на добавките (напр. след качване по FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Шаблоните са презаредени';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Недостатъчни привилегии за да сте тук';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Съжаляваме, паролата не може да се нулира по-често от един път на час';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Проблем с изпращането на паролата по email - контактувайте със системния администратор';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Въведения email не е в базата данни';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Паролата на този акаунт не може да бъде възстановена тук. Свържете се с администратора.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Въведете email адрес';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Потребителското име и паролата са изпратени на вашия имейл';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Няма активно съдържание за показване';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Съжаляваме ,но нямате разрешение да видите тази страница';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Не може да се записва в целевата директория';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Не може да се деинсталира';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Системните модули не могат да бъдат деинсталирани!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Не може да се деинсталира: изпрания файл се използва в момента';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> не може да бъде деинсталиран, защото все още се използва на %d страница:',
    'other' => '{{type}} <b>{{type_name}}</b> не може да бъде деинсталиран, защото все още се използва на %d страници:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Шаблонът <b>{{name}}</b> не може да бъде деинсталиран, защото е шаблонът по подразбиране!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Шаблонът <b>{{name}}</b> не може да бъде деинсталиран, защото е темата на администрацията по подразбиране!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Файла, който качвате трябва да бъде в следния формат:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Файла, който качвате трябва да бъде в следните формати:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Върнете се и почилнете всички полета';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Модулът не е инсталиран правилно!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Не е инсталиран';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Бъдете търпеливи, може да отнеме време.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Проверете пак...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Нарушение на сигурността! Достъпът е отказан!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Деинсталиран успешно';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Сайта е в процес на създаване';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Тази група все още има членове.';
$MESSAGE['GROUPS_ADDED'] = 'Групата е добавена успешно';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Искате ли да изтриете избраната група (и всички потребители в нея)?';
$MESSAGE['GROUPS_DELETED'] = 'Групата бе изтрита успешно';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Няма име на групата';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Група с това име вече съществува';
$MESSAGE['GROUPS_SAVED'] = 'Групата е записана успешно';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Грешно потребителско име или парола';
$MESSAGE['LOGIN_BLOCKED'] = 'Временно сте блокирани поради твърде много неуспешни опити за вход. Опитайте по-късно.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Твърде много опити за вход';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Въведете по-долу потребителско име и парола';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Въведете парола';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Въведете потребителско име';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Преименуването неуспешно';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Файла изтрит успешно';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Посочената папка не съществува или не е разрешена.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Вече има папка с такова име';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Папкате не може да бъде създадена';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Вече има файл с такова име';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Няма медия в текущата папка';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Контролния номер (позант като Captcha) е грешен.';
$MESSAGE['PAGES_ADDED'] = 'Страницата успешно добавена';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Въведете име на менюто';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Въведете име на страницата';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Грешка при създаване на access файл е папка /pages (недостатъчни привилегии)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Грешка при изтриване на access файл е папка /pages (недостатъчни привилегии)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Грешка при преподреждането на страницата';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Сигурни ли сте че искате да изтриете избраната страница (и всички подстраници)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Нямате привилегии за модифициране на тази страница';
$MESSAGE['PAGES_INTRO_LINK'] = 'Натиснете тук за да модифицирате Въвеждащата страница';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Не може да се записва в файла /pages/intro.php (недостатъчни привилегии)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Въвеждащата страница запазен успешно';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Последно модифицирана от';
$MESSAGE['PAGES_NOT_FOUND'] = 'Страницата не е намерена';
$MESSAGE['PAGES_NOT_SAVED'] = 'Грешка при запазване на страницата';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Страница с такова име вече съществува';
$MESSAGE['PAGES_REORDERED'] = 'Страницата е преподредена успешно';
$MESSAGE['PAGES_SAVED'] = 'Страницата успешно запазена';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Настройките на страницата запазени успешно';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Настройките на секцията запазени успешно';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Въведената текуща парола не е коректна';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Детайлите запазени успешно';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Използвани са невалидни знаци в паролата';
$MESSAGE['PREFERENCES_LOCKED'] = 'Данните на този акаунт може да променя само администраторът.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Паролата сменена успешно';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Записът не можа да бъде променен.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Записът е обновен.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Новият запис е добавен.';
$MESSAGE['SESSION_EXPIRED'] = 'Сесията ви изтече. Презаредете страницата и влезте отново – незаписаните промени ще бъдат изгубени.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Сесията ви изтече – последното действие не беше изпълнено и нищо не е записано. Презаредете страницата и влезте отново.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Сесията ви изтича след %s. Запишете промените или удължете сесията.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Страницата е била отворена твърде дълго и ключът за сигурност изтече – последното действие не беше изпълнено. Презаредете и опитайте отново.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'остават %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d в повече';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Тази стойност не е валидна';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Внимание: Ако натиснете този бутон губите всички незаписани промени';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Това поле е задължително';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Порт 587 е за STARTTLS, порт 465 за SSL/TLS. Изберете съответното шифроване или порт.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Това е примерен адрес (example.com, .test, .invalid …): от него не може да се изпраща, нито да се получава имейл.';
$MESSAGE['SETTINGS_SAVED'] = 'Настройките са успешно запазени';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Конфигурационния файл не може да бъде отворен';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Не може да се записва в конфигурационния файл';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Внимание: това се препоръчва само в тестово обкръжение';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Вашите данни за вход...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Трябва да въведете e-mail адрес';
$MESSAGE['START_CURRENT_USER'] = 'Вие влязохте като:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Внимание, Инсталационната директория все още съществува!';
$MESSAGE['START_VAR_EXPOSED'] = 'Папката var/ (дневници, архиви, кеш) може да се чете през уеб.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess съществува, но уеб сървърът не го прилага.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess липсва и не можа да бъде създаден — качете го или направете var/ достъпна за запис.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Затворете var/ в конфигурацията на уеб сървъра:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Нямате достъп до конфигурацията на сървъра? Изпратете тези редове на хостинг доставчика.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Качените SVG, HTML и XML файлове не са защитени.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Отворен директно в браузъра, такъв файл може да изпълни скрипт с вашите права. Уеб сървърът не прилага media/.htaccess: заглавките Content-Security-Policy (sandbox) и X-Content-Type-Options (nosniff) не пристигат. Добавете ги в конфигурацията на уеб сървъра:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Проверката за цялост се провали, свържете се с администратора или форума на WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Премахнете наклонената черта в края на WB_URL във файла config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Добре дошли в Аминистративната страница на WBCE CMS';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Внимание: за да смените шаблона отидете в настройки';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Пощенският сървър прие тестовия имейл до <code>%s</code>. Проверете кутията: само пристигнал там имейл доказва, че всичко работи.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Тестовият имейл до <code>%s</code> беше предаден на mail функцията на сървъра (PHP mail). Дали ще бъде доставен, показва само кутията.';
$MESSAGE['TESTMAIL_REASON'] = 'Причина: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Тестовият имейл се изпраща до %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Тестовият имейл не можа да бъде изпратен до <code>%s</code>.<br />Проверете настройките и опитайте отново.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Пощенският сървър не отговаря. Проверете шифроването и порта (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Файловете са качени';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Файлът надхвърля стойността upload_max_filesize в php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Файлът надхвърля стойността MAX_FILE_SIZE, зададена в HTML формата';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Файлът е качен само частично';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Не е качен файл';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Липсва временна папка';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Файлът не можа да бъде записан на диска';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Качването е спряно от разширение';
$MESSAGE['USERS_ADDED'] = 'Потребителя е добавен успешно';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Внимание: Въведете данни в полетата ако искате да смените паролите на тези потребители';
$MESSAGE['USERS_DELETED'] = 'Потребителя е изтрит успешно';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Въведения email вече се използва';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Невалиден email адрес';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Не беше избрана група';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Въведените пароли не съвпадат';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Въведената парола е твърде къса';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Въведената парола е твърде дълга (най-много 72 знака)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Друг акаунт вече използва това показвано име';
$MESSAGE['USERS_SAVED'] = 'Потребителя е записан успешно';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Въведеното потребителско име вече е заето';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Въведеното потребителско име е твърде кратко';
$MESSAGE['INVALID_SESSION_NAME'] = 'Въведеният идентификатор на сесия съдържа невалидни знаци. Разрешени са само малки букви, цифри и тире.';


$OVERVIEW['ADMINTOOLS'] = 'Достъп до инструментите за администриране на WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Управление на потребителските групи и тяхните права...';
$OVERVIEW['HELP'] = 'Имате въпроси? Намерете отговор...';
$OVERVIEW['LANGUAGES'] = 'Управление на езиците на WBCE CMS...';
$OVERVIEW['MEDIA'] = 'Управление на файловете в папка медия...';
$OVERVIEW['MODULES'] = 'Управление на модулите на WBCE CMS...';
$OVERVIEW['PAGES'] = 'Управление на страниците...';
$OVERVIEW['PREFERENCES'] = 'Смени предпочитанията относно email адрес, парола и др. ';
$OVERVIEW['SETTINGS'] = 'Смени настройките на WBCE CMS...';
$OVERVIEW['START'] = 'Преглед на администриране';
$OVERVIEW['TEMPLATES'] = 'Промени изгледа на сайта чрез шаблони...';
$OVERVIEW['USERS'] = 'Управление на потребителите можещи да влязат в WBCE CMS...';
$OVERVIEW['VIEW'] = 'Виж своя сайт в нов прозорец...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Открито: %s „%s“.';
$SIGNAL['ADDON_STAGED']          = '%s „%s“: качено — готово за инсталиране.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s“: деинсталирано и преместено в зоната за изчакване.';
$SIGNAL['ADDON_DELETED']         = '%s „%s“: изтрито окончателно.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Неуспешно окончателно изтриване: %s „%s“ — проверете правата.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s“: активирано.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s“: деактивирано.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s“: архивът е разопакован.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s“: разопаковането се провали.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Блокирано от CodeVet: %s „%s“ съдържа неразрешен код и не беше прието.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Бележка на CodeVet за %s „%s“: отбелязано, но не блокирано — прегледайте изходния код.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s“: изтеглено.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s“: изтеглянето се провали.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s“: изискването е изпълнено.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s“: изискването не е изпълнено — инсталацията е прекъсната.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s“: инсталирано.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s“: обновено.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s“: грешка в базата данни.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s“: скриптът е изпълнен.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s“: няма скрипт (пропуснато).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s“: скриптът докладва грешка.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s“: премахнато от диска.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s“: презаредено от диска.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Не може да се деинсталира: %s „%s“ — все още се използва.';
$SIGNAL['ADDON_IS_CORE']         = 'Не може да се деинсталира: %s „%s“ — системен компонент.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Не може да се деинсталира: %s „%s“ — зададено е по подразбиране.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Не може да се записва: %s „%s“ — проверете правата на папката.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s“: вече е с текущата версия.';
$SIGNAL['ADDON_TYPE_module']      = 'модул';
$SIGNAL['ADDON_TYPE_template']    = 'шаблон';
$SIGNAL['ADDON_TYPE_language']    = 'език';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s“: актуално е.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s“: не е намерено.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s“: info.php липсва или е невалиден.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Грешка при качване на „%s“: вижте подробностите по-долу.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Грешка при качване: „%s“ надхвърля ограничението на сървъра.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Грешка при качване: „%s“ надхвърля ограничението на формата.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Грешка при качване: „%s“ е качен само частично.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Грешка при качване: не е избран файл.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Грешка при качване: липсва временната папка на сървъра.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Грешка при качване: „%s“ не можа да бъде записан на диска.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Грешка при качване: PHP разширение спря качването на „%s“.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Грешка при качване: неизвестна грешка при „%s“.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Папката `%s` и цялото ѝ съдържание са премахнати.';
$SIGNAL['RM_FILE_OK']                = 'Файлът `%s` е премахнат.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Пътят `%s` не съществува.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Папката `%s` съществува, но не може да се чете.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` не можа да бъде премахнат (права, заключен файл или друга грешка).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Достъпът до `%s` е отказан.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Папката `%s` или файл в нея не можа да бъде премахнат.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Името на уебсайта. Показва се в раздела на браузъра и в резултатите от търсене, когато страницата няма свое заглавие.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = '<meta:description> по подразбиране за страници без собствено описание. Търсачките често го показват под резултата.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Ключови думи по подразбиране <meta:keywords>, разделени със запетаи. Големите търсачки почти не ги използват.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Текст или HTML, който шаблонът показва в горната част, напр. слоган. Дали и къде се показва зависи от шаблона.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Текст или HTML за долната част на шаблона, напр. авторски права или връзка към правна информация. Зависи от шаблона.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Когато е включено, изтритите страници остават в дървото, отбелязани, и могат да бъдат възстановени. Иначе изтриването е веднага окончателно.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Показва първо отделна входна страница (intro) при отваряне на домейна, преди началната. Когато е изключена, не е достъпна за посетители и търсачки.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Всеки потребител получава своя папка в медията и вижда само нея. Администраторите виждат всичко.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Колко дълбоко могат да се влагат страниците. При 1 има само страници от първо ниво.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Когато е включено, на всяка страница може да се зададе език в настройките ѝ.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Страниците могат да се присвоят към меню на шаблона, напр. главно или долно. Шаблонът трябва да има повече от едно меню.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Позволява добавяне на няколко секции (модули), премахване и пренареждане. Иначе страницата запазва секциите си.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Секциите могат да се присвоят към област от шаблона, напр. „Съдържание“ или „Странична лента“. Шаблонът трябва да има повече от един блок.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Когато е включено, отварянето на домейна пренасочва към адреса на първата страница. Иначе тя се показва директно на домейна.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Посетителите могат да влизат в сайта, напр. за лични страници или само за регистрирани.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Групата за самостоятелно регистрирали се. „Изключено“ спира регистрацията. (Групата на администраторите не се предлага.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Формата за вход на сайта получава случайни имена на полетата при всяко извикване. Това затруднява автоматичните опити и попълване. Входът в администрацията не се засяга.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Колко време се показва съобщение след запис преди връщане, в милисекунди. 0 значи веднага, -1 без автоматично пренасочване (бутон назад).';
$HINT['SETTINGS_SEARCH']                     = 'Кой може да използва търсенето в сайта. Останалите настройки са в инструмента WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Езикът по подразбиране на сайта и администрацията. Потребителите могат да изберат свой в настройките си.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Часовата зона за дати и часове. Потребителите могат да изберат своя в настройките си.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Това е фиксирано отместване от по-стара версия, без лятно часово време. Изберете истинската си часова зона (напр. Europe/Sofia).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Как се показват датите, докато потребителят не избере свой формат.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Как се показват часовете, докато потребителят не избере свой формат.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Шаблонът на уебсайта. Отделни страници могат да използват друг.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Шаблонът на администрацията.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Редакторът на текстовите секции. „Няма“ показва обикновено поле за HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Кодировката на изхода. UTF-8 покрива всички езици; смяната ѝ не преобразува съществуващото съдържание.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Кои PHP грешки и предупреждения се показват на страницата. На публичен сайт трябва да се скриват (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Името на бисквитката на сесията. Само малки букви, цифри, долна черта и тире. Промяната изписва всички потребители.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Префикс на котвите на секциите, напр. „wbce_“ дава „#wbce_12“. Празно: без котви.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Този знак замества интервалите в адресите на нови страници, напр. „-“: „За нас“ става „za-nas“.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Папката за файловете на страниците, напр. „/pages“. Съществуващите страници не се местят.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Папката за качени файлове, напр. „/media“. Съществуващите файлове не се местят.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Разширението на файловете на страниците, обикновено „.php“. Важи само за нови страници.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Операционната система на уеб сървъра. Windows няма Unix права, затова тези полета са скрити.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Разширения, които не могат да се качват в медията, разделени със запетаи. Шаблони като „ph.*?“ обхващат няколко.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Правата, които WBCE дава на новите файлове.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Правата, които WBCE дава на новите папки.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Подател на всички системни имейли. Най-добре истинска кутия на вашия домейн, иначе писмата лесно отиват в спам.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Името, което получателят вижда като подател.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '„PHP MAIL“ използва mail функцията на сървъра. „SMTP“ изпраща през собствен пощенски сървър и обикновено пристига по-надеждно.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Адресът на пощенския сървър, напр. „smtp.example.com“.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Портът на пощенския сървър, обикновено 587 (STARTTLS) или 465 (SSL/TLS); изборът на шифроване го попълва. Празно: по подразбиране.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Шифроването на връзката с пощенския сървър. Трябва да съответства на порта.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Включете, ако пощенският сървър изисква вход. Почти винаги е така.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Потребителското име на пощенския сървър, обикновено целият имейл адрес.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Паролата за пощенския сървър. Оставете празно, за да запазите записаната.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Видима за всички';
$HINT['VISIBILITY_HIDDEN']                    = 'Скрита от всички менюта';
$HINT['VISIBILITY_PRIVATE']                   = 'Видима и достъпна само с права';
$HINT['VISIBILITY_REGISTERED']                = 'Показва се на всички в менютата, достъпът изисква права';
$HINT['VISIBILITY_NONE']                      = 'Нито видима, нито достъпна';
$HINT['COLOR_MODE_CVD']                       = 'Използва цветове, различими и при червено-зелена цветна слепота';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'По подразбиране за всички. Всеки може да избере свои икони и цветове в „Моите данни“.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'С него влизате. Само администратор може да го промени.';
