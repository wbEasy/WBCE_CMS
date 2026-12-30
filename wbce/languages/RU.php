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
$language_code     = 'RU';
$language_name     = 'Russian';
$native_name       = 'Русский';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Kirill Karakulko (kirill@nadosoft.com), Leo Klee';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Управление пользователями';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Дополнительные функции';
$MENU['ADMINTOOLS'] = 'Админ-панель';
$MENU['BREADCRUMB'] = 'Вы находитесь здесь: ';
$MENU['FORGOT'] = 'Забыли пароль?';
$MENU['GROUP'] = 'Группа';
$MENU['GROUPS'] = 'Группы';
$MENU['HELP'] = 'Помощь';
$MENU['LANGUAGES'] = 'Языки';
$MENU['LOGIN'] = 'Вход';
$MENU['LOGOUT'] = 'Выход';
$MENU['MEDIA'] = 'Файлы';
$MENU['MODULES'] = 'Модули';
$MENU['PAGES'] = 'Страницы';
$MENU['PREFERENCES'] = 'Свойства';
$MENU['SETTINGS'] = 'Установки';
$MENU['START'] = 'Старт';
$MENU['TEMPLATES'] = 'Шаблоны';
$MENU['USERS'] = 'Пользователи';
$MENU['VIEW'] = 'Просмотреть';


$TEXT['ACTIONS'] = 'Действия';
$TEXT['ACTIVE'] = 'Активная';
$TEXT['ADD'] = 'Добавить';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Добавить секцию';
$TEXT['ADMIN'] = 'Администратор';
$TEXT['ADMINISTRATION'] = 'Администрирование';
$TEXT['ADMINISTRATION_TOOL'] = 'Средства администрирования';
$TEXT['ADMINISTRATORS'] = 'Администраторы';
$TEXT['ADVANCED'] = 'Расширенные';
$TEXT['ALLOWED_VIEWERS'] = 'Разрешенные пользователи';
$TEXT['ANCHOR'] = 'Якорь';
$TEXT['APP_NAME'] = 'Имя приложения';
$TEXT['ARE_YOU_SURE'] = 'Вы уверены?';
$TEXT['AUTHOR'] = 'Автор';
$TEXT['BACK'] = 'Назад';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Резервное копирование';
$TEXT['BASIC'] = 'Основные';
$TEXT['BLOCK'] = 'Блокировать';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Отправка тестового письма…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Проверить настройки e-mail';
$TEXT['CALENDAR'] = 'Календарь';
$TEXT['CANCEL'] = 'Отменить';
$TEXT['CAP_EDIT_CSS'] = 'Редактировать CSS';
$TEXT['CHANGE'] = 'Изменить';
$TEXT['CHANGES'] = 'Изменения';
$TEXT['CHANGE_SETTINGS'] = 'Изменение свойств';
$TEXT['CHARACTERS'] = 'Символы';
$TEXT['CHARSET'] = 'Кодировка';
$TEXT['CLOSE'] = 'Закрыть';
$TEXT['CODE'] = 'Код';
$TEXT['CODE_SNIPPET'] = 'Фрагмент кода';
$TEXT['COLLAPSE'] = 'Свернуть';
$TEXT['COMMENT'] = 'Комментарий';
$TEXT['COMMENTS'] = 'Комментарии';
$TEXT['CREATE_FOLDER'] = 'Создать папку';
$TEXT['CURRENT'] = 'Текущая';
$TEXT['CURRENT_PAGE'] = 'Текущая страница';
$TEXT['CURRENT_PASSWORD'] = 'Текущий пароль';
$TEXT['CUSTOM'] = 'Задать e-mail';
$TEXT['DATABASE'] = 'База данных';
$TEXT['DATE'] = 'Дата';
$TEXT['DATE_FORMAT'] = 'Формат даты';
$TEXT['DEFAULT'] = 'По умолчанию';
$TEXT['DEFAULT_CHARSET'] = 'Кодировка по умолчанию';
$TEXT['DELETE'] = 'Удалить';
$TEXT['DELETED'] = 'Удаленная';
$TEXT['DELETE_DATE'] = 'Удалить дату';
$TEXT['DESCRIPTION'] = 'Описание';
$TEXT['DESIGNED_FOR'] = 'Создано для';
$TEXT['DIRECTORIES'] = 'Папки';
$TEXT['DISABLED'] = 'Отсутствует';
$TEXT['DISPLAY_NAME'] = 'Вывести Название';
$TEXT['EMAIL'] = 'Эл. почта';
$TEXT['ENABLED'] = 'Присутствует';
$TEXT['END'] = 'Закончить';
$TEXT['ERROR'] = 'Ошибка';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Используемые системные настройки (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Скрыть ошибки и предупреждения (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Показать ошибки и предупреждения (разработка)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Отображать только ошибки';
$TEXT['EXECUTE'] = 'Запуск';
$TEXT['EXPAND'] = 'Раскрыть';
$TEXT['EXTEND_SESSION'] = 'Продлить сеанс';
$TEXT['EXTENSION'] = 'Расширение';
$TEXT['FIELD'] = 'Поле';
$TEXT['FILE'] = 'Файл';
$TEXT['FILENAME'] = 'Имя файла';
$TEXT['FILES'] = 'Файлы';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Права доступа к файлам и папкам';
$TEXT['FOLDER'] = 'Папка';
$TEXT['FOOTER'] = 'Нижняя часть';
$TEXT['FORGOTTEN_DETAILS'] = 'Забыли ваши данные?';
$TEXT['FORGOT_DETAILS'] = 'Забыли данные?';
$TEXT['FROM'] = 'из';
$TEXT['FRONTEND'] = 'Внешний интерфейс';
$TEXT['FUNCTION'] = 'Функция';
$TEXT['GO_TO_NEW_PAGE'] = 'Перейти к новой странице';
$TEXT['GROUP'] = 'Группа';
$TEXT['HEADER'] = 'Заголовок';
$TEXT['HEADING'] = 'Заголовок';
$TEXT['HEADING_ADD_USER'] = 'Добавить пользователя';
$TEXT['HEADING_MODIFY_USER'] = 'Редактировать пользователя';
$TEXT['HEADING_CSS_FILE'] = 'Имя файла: ';
$TEXT['HEIGHT'] = 'Высота';
$TEXT['HIDDEN'] = 'Скрытый(ая)';
$TEXT['HIDE'] = 'Спрятать';
$TEXT['HIDE_ADVANCED'] = 'Скрыть расширенные опции';
$TEXT['HOME'] = 'Главная';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Перенаправление на домашнюю страницу';
$TEXT['HOME_FOLDER'] = 'Личная папка';
$TEXT['HOME_FOLDERS'] = 'Личные папки';
$TEXT['HOST'] = 'Хост';
$TEXT['IMAGE'] = 'Картинку';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Чтобы установить или обновить язык, скопируйте языковой файл (например, DE.php) и флаг в формате SVG (например, DE.svg) в папку /languages <strong>по FTP</strong>. Затем нажмите кнопку обновления.';
$TEXT['INLINE'] = 'Встроенная';
$TEXT['INSTALL'] = 'Добавить';
$TEXT['INSTALLATION'] = 'Установка';
$TEXT['INSTALLATION_URL'] = 'URL установки';
$TEXT['INSTALLED'] = 'инсталлирован';
$TEXT['INTRO'] = 'Заставка';
$TEXT['INTRO_PAGE'] = 'Страница-заставка';
$TEXT['KEYWORDS'] = 'Ключевые слова';
$TEXT['LANGUAGE'] = 'Язык';
$TEXT['LENGTH'] = 'Длина';
$TEXT['LEVEL'] = 'Уровень';
$TEXT['LICENSE'] = 'Лицензия';
$TEXT['LINK'] = 'Ссылка';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Свойства списка';
$TEXT['LOGGED_IN'] = 'Вход осуществлен';
$TEXT['LOGIN'] = 'Вход';
$TEXT['LONG'] = 'Полностью';
$TEXT['LOOP'] = 'основная часть';
$TEXT['MAIN'] = 'Главная';
$TEXT['MANAGE'] = 'Управление:';
$TEXT['MEDIA_DIRECTORY'] = 'Директория файлов';
$TEXT['MENU'] = 'Меню';
$TEXT['MENU_TITLE'] = 'Заголовок меню';
$TEXT['MESSAGE'] = 'Сообщение';
$TEXT['MODIFY'] = 'Изменить';
$TEXT['MODIFY_CONTENT'] = 'Изменить содержание';
$TEXT['MODIFY_SETTINGS'] = 'Изменить настройки';
$TEXT['MODULE_PERMISSIONS'] = 'Права в модуле';
$TEXT['MOVE_DOWN'] = 'Передвинуть вниз';
$TEXT['MOVE_UP'] = 'Передвинуть вверх';
$TEXT['MULTIPLE_MENUS'] = 'Мульти-меню';
$TEXT['MULTISELECT'] = 'Мульти-выбор';
$TEXT['NAME'] = 'Имя';
$TEXT['NEED_CURRENT_PASSWORD'] = 'подтвердить действующим паролем';
$TEXT['NEED_TO_LOGIN'] = 'Необходимо войти?';
$TEXT['NEW_PASSWORD'] = 'Новый пароль';
$TEXT['NEW_WINDOW'] = 'Новое окно';
$TEXT['NEXT'] = 'далее';
$TEXT['NEXT_PAGE'] = 'Следующая страница';
$TEXT['NO'] = 'Нет';
$TEXT['NONE'] = 'Нет';
$TEXT['NONE_FOUND'] = 'ничего не найдено';
$TEXT['NOT_FOUND'] = 'Не найдено';
$TEXT['NOT_INSTALLED'] = 'не инсталлировано';
$TEXT['NO_RESULTS'] = 'Нет результатов';
$TEXT['OF'] = 'из';
$TEXT['OLDWBCE'] = '<b style="color:red">Доступна новая версия WBCE CMS, обновитесь до </b>';
$TEXT['ON'] = 'на';
$TEXT['OPEN'] = 'Открыть';
$TEXT['OPTION'] = 'Свойство';
$TEXT['OTHERS'] = 'Остальные';
$TEXT['OUT_OF'] = 'свыше';
$TEXT['PAGE'] = 'Страница';
$TEXT['PAGES_DIRECTORY'] = 'Директория страниц';
$TEXT['PAGES_PERMISSIONS'] = 'Права на страницы';
$TEXT['PAGE_EXTENSION'] = 'Расширение страницы';
$TEXT['PAGE_LANGUAGES'] = 'Язык страницы';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Уровень вложенности страниц';
$TEXT['PAGE_SPACER'] = 'Разделитель';
$TEXT['PAGE_TITLE'] = 'Заголовок страницы';
$TEXT['PAGE_TRASH'] = 'Корзина';
$TEXT['PARENT'] = 'Родитель';
$TEXT['PASSWORD'] = 'Пароль';
$TEXT['PATH'] = 'Путь';
$TEXT['PHP_ERROR_LEVEL'] = 'Уровень вывода ошибок PHP';
$TEXT['PLEASE_LOGIN'] = 'Пожалуйста выполните вход';
$TEXT['PLEASE_SELECT'] = 'Выберите';
$TEXT['POST'] = 'Отправить';
$TEXT['POSTS_PER_PAGE'] = 'Сообщений на страницу';
$TEXT['POST_FOOTER'] = 'Нижняя часть сообщения';
$TEXT['POST_HEADER'] = 'Заголовок сообщения';
$TEXT['PREVIOUS'] = 'назад';
$TEXT['PREVIOUS_PAGE'] = 'Предыдущая страница';
$TEXT['PRIVATE'] = 'Закрытая';
$TEXT['PUBLIC'] = 'Для общего доступа';
$TEXT['PUBL_END_DATE'] = 'Дата окончания';
$TEXT['PUBL_START_DATE'] = 'Дата старта';
$TEXT['READ'] = 'Чтение';
$TEXT['READ_MORE'] = 'Читать дальше';
$TEXT['REDIRECT_AFTER'] = 'Время отображения указаний';
$TEXT['REGISTERED'] = 'Зарегистрированные';
$TEXT['RELOAD'] = 'Обновить';
$TEXT['RELOAD_PAGE'] = 'Перезагрузить страницу';
$TEXT['RENAME'] = 'Переименовать';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Не загружать эти типы фалов';
$TEXT['REQUIRED'] = 'Необходимые';
$TEXT['REQUIREMENT'] = 'Условие';
$TEXT['RESET'] = 'Сбросить';
$TEXT['RESIZE'] = 'Изменить размер';
$TEXT['RESTORE'] = 'Восстановление';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Повторить новый пароль';
$TEXT['RETYPE_PASSWORD'] = 'Повторить пароль';
$TEXT['SAME_WINDOW'] = 'Текущее окно';
$TEXT['SAVE'] = 'Сохранить';
$TEXT['SEARCH'] = 'Поиск';
$TEXT['SEARCHING'] = 'Идет поиск';
$TEXT['SECTION'] = 'Секция';
$TEXT['SECTION_BLOCKS'] = 'Блоки секций';
$TEXT['SEC_ANCHOR'] = 'Якорь текстовой секции';
$TEXT['SEND_DETAILS'] = 'Послать данные';
$TEXT['SERVER_EMAIL'] = 'Email сервера';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'OS сервера';
$TEXT['SESSION_IDENTIFIER'] = 'Идентификатор сессии';
$TEXT['SETTINGS'] = 'Установки';
$TEXT['SHORT'] = 'Вкратце';
$TEXT['SHOW'] = 'Показать';
$TEXT['SHOW_ADVANCED'] = 'Показать расширенные опции';
$TEXT['SIGNUP'] = 'Регистрация';
$TEXT['SIZE'] = 'Размер';
$TEXT['SMART_LOGIN'] = 'Умный Login';
$TEXT['START'] = 'Старт';
$TEXT['SUBJECT'] = 'Тема';
$TEXT['SUBMISSION_ID'] = 'ID подписки';
$TEXT['SUBMITTED'] = 'Отправлено';
$TEXT['SUCCESS'] = 'Успешно';
$TEXT['SYSTEM_DEFAULT'] = 'По умолчанию';
$TEXT['SYSTEM_PERMISSIONS'] = 'Системные права';
$TEXT['TABLE_PREFIX'] = 'Префикс таблиц';
$TEXT['TARGET'] = 'Открывать в';
$TEXT['TARGET_FOLDER'] = 'Текущая папка';
$TEXT['TEMPLATE'] = 'Шаблон';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Права на шаблоны';
$TEXT['TEXT'] = 'Текст';
$TEXT['TEXTAREA'] = 'Длинный текст';
$TEXT['THEME'] = 'Шаблон админки';
$TEXT['TIME'] = 'Время';
$TEXT['TIMEZONE'] = 'Временная зона';
$TEXT['TIME_FORMAT'] = 'Формат времени';
$TEXT['COLOR_MODE_CVD'] = 'Красно-зелёная цветослепота';
$TEXT['VISIBILITY_ICONS'] = 'Значки дерева страниц';
$TEXT['TITLE'] = 'Заголовок';
$TEXT['TO'] = 'в';
$TEXT['TOP_FRAME'] = 'Главный фрейм';
$TEXT['TRASH_EMPTIED'] = 'Корзина очищена';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Измените CSS файл, если необходимо:';
$TEXT['TYPE'] = 'Тип';
$TEXT['UNINSTALL'] = 'Удалить';
$TEXT['UNKNOWN'] = 'Неизвестно';
$TEXT['UNLIMITED'] = 'Неограниченно';
$TEXT['UP'] = 'Вверх';
$TEXT['UPGRADE'] = 'Обновить';
$TEXT['UPLOAD_FILES'] = 'Закачать файл(ы)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Владелец';
$TEXT['USERNAME'] = 'Логин';
$TEXT['USERS_DELETED'] = 'Пользователь отмечен как удаленный';
$TEXT['VERIFICATION'] = 'Изображение на картинке';
$TEXT['VERSION'] = 'Версия';
$TEXT['VIEW'] = 'Просмотреть';
$TEXT['VIEW_DETAILS'] = 'Просмотреть детали';
$TEXT['VISIBILITY'] = 'Видимость';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Письмо от';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Имя отправителя';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Введите стандартный адрес и имя отправителя. В качестве e-mail адреса отправителя рекомендуется такой формат: <strong>admin@yourdomain.com</strong>. Стандартные значения будут использованы, если не будут установлены другие значения системой WBCE CMS либо инсталлированными модулями.';
$TEXT['WBMAILER_FUNCTION'] = 'Почтовая служба';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP авторизация';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP сервер';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP пароль';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP логин';
$TEXT['WEBSITE_DESCRIPTION'] = 'Описание сайта';
$TEXT['WEBSITE_FOOTER'] = 'Нижняя часть страниц сайта';
$TEXT['WEBSITE_HEADER'] = 'Заголовок сайта';
$TEXT['WEBSITE_KEYWORDS'] = 'Ключевые слова сайта';
$TEXT['WEBSITE_TITLE'] = 'Заголовок страниц сайта';
$TEXT['WELCOME_BACK'] = 'Добро пожаловать';
$TEXT['WIDTH'] = 'Ширина';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Запись разрешена всем';
$TEXT['WRITE'] = 'Запись';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG редактор';
$TEXT['YES'] = 'Да';
$TEXT['SELECT_ALL'] = 'выбрать всё';
$TEXT['DESELECT_ALL'] = 'снять выделение';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Add-On не отвечает требованиям';
$HEADING['ADD_CHILD_PAGE'] = 'Добавить дочернюю страницу';
$HEADING['ADD_GROUP'] = 'Добавить группу';
$HEADING['ADD_PAGE'] = 'Добавить страницу';
$HEADING['ADD_USER'] = 'Добавить пользователя';
$HEADING['ADMINISTRATION_TOOLS'] = 'Средства администрирования';
$HEADING['CREATE_FOLDER'] = 'Создать папку';
$HEADING['DEFAULT_SETTINGS'] = 'Настройки по умолчанию';
$HEADING['GENERAL_SETTINGS'] = 'Общие установки';
$HEADING['INSTALL_LANGUAGE'] = 'Установить язык';
$HEADING['INSTALL_MODULE'] = 'Установить модуль';
$HEADING['INSTALL_TEMPLATE'] = 'Установить шаблон';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Запустить языковые файлы вручную';
$HEADING['INVOKE_MODULE_FILES'] = 'Запустить файлы модуля вручную';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Запустить файлы шаблона вручную';
$HEADING['LANGUAGE_DETAILS'] = 'Свойства языка';
$HEADING['MANAGE_SECTIONS'] = 'Управление секциями';
$HEADING['MODIFY_GROUP'] = 'Изменить группу';
$HEADING['MODIFY_INTRO_PAGE'] = 'Изменить первую страницу';
$HEADING['MODIFY_PAGE'] = 'Изменить страницу';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Изменить настройки страницы';
$HEADING['MODIFY_USER'] = 'Изменить установки пользователя';
$HEADING['MODULE_DETAILS'] = 'Свойства модуля';
$HEADING['MY_SETTINGS'] = 'Мои установки';
$HEADING['SEO_SETTINGS'] = 'Настройки SEO';
$HEADING['SERVER_SETTINGS'] = 'Настройки сервера';
$HEADING['TEMPLATE_DETAILS'] = 'Свойства шаблона';
$HEADING['UNINSTALL_LANGUAGE'] = 'Удалить язык';
$HEADING['UNINSTALL_MODULE'] = 'Удалить модуль';
$HEADING['UNINSTALL_TEMPLATE'] = 'Удалить шаблон';
$HEADING['UPLOAD_FILES'] = 'Закачать файл(ы)';
$HEADING['WBMAILER_SETTINGS'] = 'Настройки почтовой программы';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>ОБРАТИТЕ ВНИМАНИЕ:</b> приведенные ниже Настройки почтовой программы будут перезаписаны настройками из файла  <code>[WB_PATH]/include/PHPMailer/config_mail.php</code> überschrieben.<br />Чтобы использовать приведенные ЗДЕСЬ НИЖЕ Настройки почтовой программы необходимо, чтобы настройки в указанном файле были удалены.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Ошибка при обновлении информации об Add-On.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Языки успешно загружены';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Когда модули загружаются через FTP (не рекомендуется), функция установки модуля <code>install</code>, <code>upgrade</code> или <code>uninstall</code> не будет выполняться автоматически. Эти модули могут работать неправильно или не удаляться должным образом.<br /><br />Вы можете выполнить функции модуля вручную для модулей, загруженных через FTP ниже.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Предупреждение: возможно существующие записи базы данных модуля будут потеряны. Пожалуйста, используйте только в случае проблем с модулями, загруженными через FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Модули успешно загружены';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Переписать более новые файлы';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Не удалось осуществить инсталляцию Add-on. Ваша система не отвечает всем требованиям для этого Add-on. Чтобы использовать этот Add-on должно быть проведено следующие обновления.';
$MESSAGE['ADDON_RELOAD'] = 'Обновление базы данных информацией из Add-on файлов  (напр. после загрузки по FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Шаблоны успешно загружены';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Недостаточно прав для нахождения в этой секции';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Извините, но вы можете менять пароль не чаще 1 раза в час';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Невозможно выслать пароль, обратитесь к вашему администратору';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Email, который вы ввели, не найден в базе';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Пароль этой учётной записи нельзя сбросить здесь. Обратитесь к администратору.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Пожалуйста введите ваш email';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Ваше имя пользователя и пароль отправлены Вам на Ваш email адрес';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Извините, нет активных секций';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Извините, у вас нет прав для просмотра этой страницы';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Невозможно записать в выбранную директорию';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Невозможно удалить';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Невозможно деинсталлировать!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Невозможно удалить: файл используется';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> не может быть деинсталлировано, потому что используется на %d странице:',
    'other' => '{{type}} <b>{{type_name}}</b> не может быть деинсталлировано, потому что используется на %d страницах:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Шаблон <strong>{{name}}</strong> не может быть удален, так как он используется как шаблон по умолчанию.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Шаблон <strong>{{name}}</strong> не может быть удален, так как он используется как шаблон админки по умолчанию.';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Загружаемый файл должен иметь следующий формат:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Загружаемый файл должен иметь тип:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Пожалуйста вернитесь и заполните все поля';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Модуль некорректно инсталлирован!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Не инсталлировано';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Пожалуйста подождите, это может занять некоторое время.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Зайдите попозже...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Нарушение безопасности! Отказано в доступе!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Удалено успешно';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Вебсайт в разработке';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'В этой группе есть участники.';
$MESSAGE['GROUPS_ADDED'] = 'Группа добавлена успешно';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Вы уверены, что вы хотите удалить выбранную группу (и пользователей в ней)?';
$MESSAGE['GROUPS_DELETED'] = 'Группа успешно удалена';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Имя группы пустое';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Группа с таким именем уже существует';
$MESSAGE['GROUPS_SAVED'] = 'Группа сохранена успешно';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Неверные имя пользователя или пароль';
$MESSAGE['LOGIN_BLOCKED'] = 'Вы временно заблокированы из-за слишком большого числа неудачных попыток входа. Повторите позже.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Слишком много попыток входа';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Введите имя пользователя и пароль';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Пожалуйста введите пароль';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Введите имя пользователя';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Невозможно переименовать';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Файл успешно удален';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Указанный каталог не существует или нет прав доступа к нему.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Папка с таким именем уже существует';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Невозможно создать папку';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Файл с таким именем уже существует';
$MESSAGE['MEDIA_NONE_FOUND'] = 'В данной папке нет файлов';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Код подтверждения введен неверно.';
$MESSAGE['PAGES_ADDED'] = 'Страница успешно добавлена';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Введите заголовок меню';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Введите заголовок страницы';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Ошибка создания файла в папке /pages  (недостаточно прав)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Ошибка удаления файла в папке /pages  (недостаточно прав)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Ошибка изменения порядка страниц';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Вы уверены, что хотите удалить выбранную страницу (и все её подразделы)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'У вас нет прав для изменения этой страницы';
$MESSAGE['PAGES_INTRO_LINK'] = 'Нажмите ЗДЕСЬ для изменения страницы-заставки';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Невозможно записать в /pages/intro.php (недостаточно прав)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Страница-заставка успешно сохранена';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Последнее изменение:';
$MESSAGE['PAGES_NOT_FOUND'] = 'Страница не найдена';
$MESSAGE['PAGES_NOT_SAVED'] = 'Ошибка сохранения страницы';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Страница с таким или схожим именем уже существует';
$MESSAGE['PAGES_REORDERED'] = 'Порядок страниц изменен';
$MESSAGE['PAGES_SAVED'] = 'Страница успешно сохранена';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Свойства страницы успешно сохранены';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Свойства секции успешно сохранены';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Текущий пароль, который вы ввели, неправильный';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Данные сохранены успешно';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Недопустимые символы в пароле';
$MESSAGE['PREFERENCES_LOCKED'] = 'Данные этой учётной записи может изменять только администратор.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Пароль изменен успешно';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Не удалось изменить запись';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Запись успешно изменена.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Новая запись успешно добавлена.';
$MESSAGE['SESSION_EXPIRED'] = 'Ваш сеанс истёк. Перезагрузите страницу и войдите снова — несохранённые изменения будут потеряны.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Ваш сеанс истёк — последнее действие не выполнено, ничего не сохранено. Перезагрузите страницу и войдите снова.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Ваш сеанс истечёт через %s. Сохраните изменения или продлите сеанс.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Страница была открыта слишком долго, и срок действия ключа безопасности истёк — последнее действие не выполнено. Перезагрузите страницу и повторите.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'осталось %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = 'лишних %d';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Недопустимое значение';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Имейте ввиду, что при нажатии на эту кнопку произойдет сброс не сохраненных данных';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Это поле обязательно';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Порт 587 относится к STARTTLS, порт 465 — к SSL/TLS. Выберите соответствующее шифрование или порт.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Это адрес-заполнитель (example.com, .test, .invalid …): отправить или получить на него письмо нельзя.';
$MESSAGE['SETTINGS_SAVED'] = 'Установки сохранены успешно';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Невозможно открыть конфигурационный файл';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Невозможна запись в конфигурационный файл';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Имейте ввиду, что это рекомендовано только для тестирования';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Добрый день {LOGIN_DISPLAY_NAME},

Вы получили это сообщение, потому что Вы запросили новый пароль.

Ваши новые данные регистрации для {LOGIN_WEBSITE_TITLE} таковы:

Логин: {LOGIN_NAME}
Пароль: {LOGIN_PASSWORD}

Старый пароль заменен на новый.
Это означает, что старый пароль больше не действует.
Если у Вас возникнут вопросы или проблемы с новыми данными доступа
обратитесь к веб-администратору сайта  {LOGIN_WEBSITE_TITLE}.
Прежде чем использовать новый пароль очистите кэш браузера, чтобы избежать непредвиденных проблем.

------------------------------------
Это e-mail сообщение было создано автоматически!';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Ваши данные доступа...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Вы должны ввести email адрес';
$MESSAGE['START_CURRENT_USER'] = 'Вы вошли как:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Внимание, инсталляционная директория все еще не удалена!';
$MESSAGE['START_VAR_EXPOSED'] = 'Папка var/ (журналы, резервные копии, кэш) доступна для чтения из интернета.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'Файл var/.htaccess есть, но веб-сервер его не применяет.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'Файл var/.htaccess отсутствует, и создать его не удалось — загрузите его или разрешите запись в var/.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Закройте var/ в конфигурации веб-сервера:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Нет доступа к конфигурации сервера? Отправьте эти строки вашему хостинг-провайдеру.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Загруженные файлы SVG, HTML и XML не защищены.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Открытый напрямую в браузере, такой файл может выполнить скрипт с вашими правами. Веб-сервер не применяет media/.htaccess: заголовки Content-Security-Policy (sandbox) и X-Content-Type-Options (nosniff) не передаются. Добавьте их в конфигурации веб-сервера:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Проверка целостности не пройдена, обратитесь к администратору или на форум WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Удалите косую черту в конце WB_URL в файле config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Добро пожаловать в Меню Администрирования Сайта';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Внимание! Чтобы чтобы сменить шаблон перейдите в раздел "Установки"';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Тестовое e-mail сообщение отправлено <code>%s</code>. Проверьте почту.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Тестовое письмо для <code>%s</code> передано почтовой функции сервера (PHP mail). Доставлено ли оно, покажет только ящик.';
$MESSAGE['TESTMAIL_REASON'] = 'Причина: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Тестовое письмо отправляется на %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Тестовое e-mail сообщение получателю <code>%s</code> не доставлено.<br />Проверьте настройки e-mail и попробуйте еще раз.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Почтовый сервер не отвечает. Проверьте шифрование и порт (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Файл успешно загружен';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Размер загружаемого файла превышает лимит, установленный в php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Размер загружаемого файла превышает максимальный размер';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Файл загружен только частично';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Файл не загружен';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Отсутствует временный каталог';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Нет прав на запись файла на диск';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Недопустимое расширение файла';
$MESSAGE['USERS_ADDED'] = 'Пользователь добавлен успешно';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Имейте ввиду, что вам следует ввести значения только в верхних полях если вы хотите изменить пароль';
$MESSAGE['USERS_DELETED'] = 'Пользователь был успешно удален';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Email, который вы ввели, уже есть в базе';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Вы ввели неправильный email';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Для логина применяются недопустимые символы';
$MESSAGE['USERS_NO_GROUP'] = 'Не одной группы не было выбрано';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Пароли, которые вы ввели, не совпадают';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Пароль, который был введен, слишком короток';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Введённый пароль слишком длинный (не более 72 символов)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Это отображаемое имя уже используется другой учётной записью';
$MESSAGE['USERS_SAVED'] = 'Данные о пользователе сохранены успешно';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Такой логин уже существует';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Введенный логин слишком короткий';
$MESSAGE['INVALID_SESSION_NAME'] = 'Идентификатор сеанса содержит недопустимые символы. Разрешены только строчные буквы, цифры и дефис.';


$OVERVIEW['ADMINTOOLS'] = 'Доступ к средствам администрирования';
$OVERVIEW['GROUPS'] = 'Управление группами пользователей и права доступа';
$OVERVIEW['HELP'] = 'Ответы на вопросы';
$OVERVIEW['LANGUAGES'] = 'Управление языковыми пакетами';
$OVERVIEW['MEDIA'] = 'Управление файлами в папке media';
$OVERVIEW['MODULES'] = 'Управлениями модулями';
$OVERVIEW['PAGES'] = 'Управление страницами сайта';
$OVERVIEW['PREFERENCES'] = 'Изменить настройки, такие как адрес e-mail, пароль...';
$OVERVIEW['SETTINGS'] = 'Управление настройками WBCE';
$OVERVIEW['START'] = 'Стартовая страница админки';
$OVERVIEW['TEMPLATES'] = 'Управление шаблонами';
$OVERVIEW['USERS'] = 'Управление пользователями';
$OVERVIEW['VIEW'] = 'Посмотреть изменения на сайте в новом окне';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Обнаружено: %s «%s».';
$SIGNAL['ADDON_STAGED']          = '%s «%s»: загружено — готово к установке.';
$SIGNAL['ADDON_UNSTAGED']        = '%s «%s»: удалено и перемещено в зону ожидания.';
$SIGNAL['ADDON_DELETED']         = '%s «%s»: удалено окончательно.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Не удалось окончательно удалить: %s «%s» — проверьте права.';
$SIGNAL['ADDON_ACTIVATED']       = '%s «%s»: активировано.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s «%s»: деактивировано.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s «%s»: архив распакован.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s «%s»: ошибка распаковки.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Заблокировано CodeVet: %s «%s» содержит запрещённый код и не принято.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Замечание CodeVet: %s «%s»: помечено, но не заблокировано — проверьте исходный код.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s «%s»: скачано.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s «%s»: ошибка скачивания.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s «%s»: требование выполнено.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s «%s»: требование не выполнено — установка прервана.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s «%s»: установлено.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s «%s»: обновлено.';
$SIGNAL['ADDON_DB_ERROR']        = '%s «%s»: ошибка базы данных.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s «%s»: скрипт выполнен.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s «%s»: скрипт не найден (пропущено).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s «%s»: скрипт сообщил об ошибке.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s «%s»: удалено с диска.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s «%s»: заново загружено с диска.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Невозможно удалить: %s «%s» — всё ещё используется.';
$SIGNAL['ADDON_IS_CORE']         = 'Невозможно удалить: %s «%s» — это системный компонент.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Невозможно удалить: %s «%s» — выбрано по умолчанию.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Нет доступа на запись: %s «%s» — проверьте права папки.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s «%s»: уже актуальная версия.';
$SIGNAL['ADDON_TYPE_module']      = 'модуль';
$SIGNAL['ADDON_TYPE_template']    = 'шаблон';
$SIGNAL['ADDON_TYPE_language']    = 'язык';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s «%s»: актуально.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s «%s»: не найдено.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s «%s»: info.php отсутствует или некорректен.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Ошибка загрузки «%s»: подробности ниже.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Ошибка загрузки: «%s» превышает лимит размера сервера.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Ошибка загрузки: «%s» превышает лимит размера формы.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Ошибка загрузки: «%s» загружен лишь частично.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Ошибка загрузки: файл не выбран.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Ошибка загрузки: на сервере нет временной папки.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Ошибка загрузки: не удалось записать «%s» на диск.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Ошибка загрузки: расширение PHP остановило загрузку «%s».';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Ошибка загрузки: неизвестная ошибка для «%s».';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Папка `%s` и всё её содержимое удалены.';
$SIGNAL['RM_FILE_OK']                = 'Файл `%s` удалён.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Путь `%s` не существует.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Папка `%s` существует, но не читается.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Не удалось удалить `%s` (нет прав, файл заблокирован или другая ошибка).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Отказано в доступе к `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Не удалось удалить папку `%s` или один из файлов в ней.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Название сайта. Отображается на вкладке браузера и в результатах поиска, если у страницы нет своего заголовка.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = '<meta:description> по умолчанию для страниц без собственного описания. Поисковики часто показывают его под результатом.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Ключевые слова по умолчанию <meta:keywords> через запятую. Крупные поисковики их почти не используют.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Текст или HTML, который шаблон выводит в шапке, например слоган. Выводится ли он и где, зависит от шаблона.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Текст или HTML для подвала шаблона, например копирайт или ссылка на правовую информацию. Выводится ли он и где, зависит от шаблона.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Если включено, удалённые страницы остаются в дереве с пометкой и их можно восстановить. Если выключено, страница удаляется сразу и окончательно.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'При открытии домена сначала показывает отдельную входную страницу (intro), а не главную. Если выключено, она недоступна посетителям и поисковикам.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Каждый пользователь получает свою папку в медиафайлах и видит только её. Администраторы по-прежнему видят всё.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Насколько глубоко можно вкладывать страницы. При значении 1 есть только страницы верхнего уровня.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Если включено, каждой странице можно задать язык в её настройках.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Страницы можно назначать одному из меню шаблона, например главному или нижнему. Шаблон должен предлагать несколько меню.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Позволяет добавлять на страницу несколько секций (модулей), удалять их и менять порядок. Если выключено, страница сохраняет свои секции.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Секции можно назначать области шаблона, например «Содержимое» или «Боковая панель». Шаблон должен предлагать несколько блоков.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Если включено, при открытии домена выполняется переход на адрес первой страницы. Если выключено, первая страница показывается прямо на домене.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Посетители могут входить на сайте, например для закрытых страниц или страниц только для зарегистрированных.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Группа самостоятельно регистрирующихся пользователей. «Отключено» выключает регистрацию. (Группа администраторов не предлагается.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Форма входа на сайте получает случайные имена полей при каждом вызове. Это затрудняет автоматические попытки входа и автозаполнение. Вход в админку не затрагивается.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Сколько сообщение остаётся на экране после сохранения до возврата, в миллисекундах. 0 — сразу, -1 — без автоматического перехода (кнопка «назад»).';
$HINT['SETTINGS_SEARCH']                     = 'Кто может пользоваться поиском по сайту. Остальные настройки поиска — в инструменте WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Язык сайта и админки по умолчанию. Пользователи могут выбрать свой в личных настройках.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Часовой пояс для дат и времени. Пользователи могут выбрать свой в личных настройках.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Это фиксированное смещение из старой версии, без летнего времени. Выберите свой часовой пояс (например, Europe/Moscow).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Формат дат, пока пользователь не выбрал свой.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Формат времени, пока пользователь не выбрал свой.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Шаблон сайта. Отдельные страницы могут использовать другой шаблон в своих настройках.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Шаблон панели администрирования.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Редактор текстовых секций. «Нет» показывает простое поле для HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Кодировка вывода. UTF-8 охватывает все языки; смена не преобразует существующее содержимое.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Какие ошибки и предупреждения PHP выводятся на странице. На публичном сайте их следует скрывать (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Имя cookie сеанса. Только строчные буквы, цифры, подчёркивание и дефис. Его смена завершает сеансы всех пользователей.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Префикс якорей секций, например «wbce_» даёт «#wbce_12». Оставьте пустым, чтобы не выводить якоря.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Этот символ заменяет пробелы в адресах новых страниц, например «-»: «О нас» превращается в «o-nas».';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Папка файлов страниц, например «/pages». При изменении существующие страницы не переносятся.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Папка загруженных файлов, например «/media». При изменении существующие файлы не переносятся.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Расширение файлов страниц, обычно «.php». Действует только для новых страниц.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Операционная система веб-сервера. В Windows нет прав файлов Unix, поэтому эти поля тогда скрыты.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Расширения, запрещённые к загрузке в медиафайлы, через запятую. Шаблоны вроде «ph.*?» охватывают несколько.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Права доступа, которые WBCE задаёт новым файлам.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Права доступа, которые WBCE задаёт новым папкам.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Отправитель всех системных писем (восстановление пароля, регистрация, формы). Лучше настоящий ящик вашего домена, иначе письма легко попадают в спам.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Имя отправителя, которое видит получатель.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '«PHP MAIL» использует почтовую функцию сервера. «SMTP» отправляет через ваш почтовый сервер и обычно доходит надёжнее.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Адрес почтового сервера, например «smtp.example.com».';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Порт почтового сервера, обычно 587 (STARTTLS) или 465 (SSL/TLS); выбор шифрования заполняет его. Пусто — по умолчанию.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Шифрование соединения с почтовым сервером. Должно соответствовать порту.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Включите, если почтовый сервер требует авторизацию. Так бывает почти всегда.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Имя пользователя почтового сервера, обычно полный адрес электронной почты.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Пароль почтового сервера. Оставьте пустым, чтобы сохранить прежний.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Видна всем';
$HINT['VISIBILITY_HIDDEN']                    = 'Скрыта во всех меню';
$HINT['VISIBILITY_PRIVATE']                   = 'Видна и доступна только с разрешением';
$HINT['VISIBILITY_REGISTERED']                = 'Показывается в меню всем, доступ по разрешению';
$HINT['VISIBILITY_NONE']                      = 'Не видна и недоступна';
$HINT['COLOR_MODE_CVD']                       = 'Использует цвета, различимые и при красно-зелёной цветослепоте';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Значение по умолчанию для всех. Каждый может выбрать свои значки и цвета для цветослепоты в разделе «Мои данные».';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'С ним вы входите в систему. Изменить его может только администратор.';
