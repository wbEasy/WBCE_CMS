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
$language_code     = 'PL';
$language_name     = 'Polish';
$native_name       = 'Polski';
$language_version  = '4.0.0';
$language_platform = '1.7.0';
$language_author   = 'Marek Stepien;';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Dostęp';
$MENU['ADDON'] = 'Dodatek';
$MENU['ADDONS'] = 'Dodatki';
$MENU['ADMINTOOLS'] = 'Narzędzia admina';
$MENU['BREADCRUMB'] = 'Jestes tu: ';
$MENU['FORGOT'] = 'Odzyskaj dane logowania';
$MENU['GROUP'] = 'Groupa';
$MENU['GROUPS'] = 'Grupy';
$MENU['HELP'] = 'Pomoc';
$MENU['LANGUAGES'] = 'Języki';
$MENU['LOGIN'] = 'Zaloguj się';
$MENU['LOGOUT'] = 'Wyloguj';
$MENU['MEDIA'] = 'Media';
$MENU['MODULES'] = 'Moduły';
$MENU['PAGES'] = 'Strony';
$MENU['PREFERENCES'] = 'Preferencje';
$MENU['SETTINGS'] = 'Ustawienia';
$MENU['START'] = 'Początek';
$MENU['TEMPLATES'] = 'Szablony';
$MENU['USERS'] = 'Użytkownicy';
$MENU['VIEW'] = 'Podgląd';


$TEXT['ACTIONS'] = 'Czynności';
$TEXT['ACTIVE'] = 'Aktywne';
$TEXT['ADD'] = 'Dodaj';
$TEXT['ADDON'] = 'Dodatek';
$TEXT['ADD_SECTION'] = 'Dodaj sekcji;';
$TEXT['ADMIN'] = 'Administrator';
$TEXT['ADMINISTRATION'] = 'Administracja';
$TEXT['ADMINISTRATION_TOOL'] = 'Narzędzie administracyjne';
$TEXT['ADMINISTRATORS'] = 'Administratorzy';
$TEXT['ADVANCED'] = 'Zaawansowane';
$TEXT['ALLOWED_VIEWERS'] = 'Dozwoleni obserwatorzy';
$TEXT['ANCHOR'] = 'Kotwica';
$TEXT['APP_NAME'] = 'Nazwa aplikacji';
$TEXT['ARE_YOU_SURE'] = 'Czy aby na pewno?';
$TEXT['AUTHOR'] = 'Autor';
$TEXT['BACK'] = 'Wstecz';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Kopia zapasowa';
$TEXT['BASIC'] = 'Podstawowe';
$TEXT['BLOCK'] = 'Blokuj';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Wysyłanie wiadomości testowej…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Sprawdź konfigurację poczty';
$TEXT['CALENDAR'] = 'Calentarz';
$TEXT['CANCEL'] = 'Anuluj';
$TEXT['CAP_EDIT_CSS'] = 'Edytuj CSS';
$TEXT['CHANGE'] = 'Zmień;';
$TEXT['CHANGES'] = 'Zmiany';
$TEXT['CHANGE_SETTINGS'] = 'Zmień ustawienia';
$TEXT['CHARACTERS'] = 'Znaki';
$TEXT['CHARSET'] = 'Kodowanie znaków';
$TEXT['CLOSE'] = 'Zamknij';
$TEXT['CODE'] = 'Kod';
$TEXT['CODE_SNIPPET'] = 'Kod snippeta';
$TEXT['COLLAPSE'] = 'Zwin;';
$TEXT['COMMENT'] = 'Komentarz';
$TEXT['COMMENTS'] = 'Komentarze';
$TEXT['CREATE_FOLDER'] = 'Utwórz folder';
$TEXT['CURRENT'] = 'Bieżący';
$TEXT['CURRENT_PAGE'] = 'Bieżąca strona';
$TEXT['CURRENT_PASSWORD'] = 'Bieżące hasło';
$TEXT['CUSTOM'] = 'Wlasny';
$TEXT['DATABASE'] = 'Baza danych';
$TEXT['DATE'] = 'Data';
$TEXT['DATE_FORMAT'] = 'Format daty';
$TEXT['DEFAULT'] = 'Domyślne';
$TEXT['DEFAULT_CHARSET'] = 'Domyślne kodowanie znaków';
$TEXT['DELETE'] = 'Usuń';
$TEXT['DELETED'] = 'Usunięte';
$TEXT['DELETE_DATE'] = 'Usuń date';
$TEXT['DESCRIPTION'] = 'Opis';
$TEXT['DESIGNED_FOR'] = 'Zaprojektowane dla';
$TEXT['DIRECTORIES'] = 'Katalogi';
$TEXT['DISABLED'] = 'Wyłączone';
$TEXT['DISPLAY_NAME'] = 'Nazwa';
$TEXT['EMAIL'] = 'E-mail';
$TEXT['ENABLED'] = 'Wlaczone';
$TEXT['END'] = 'Koniec';
$TEXT['ERROR'] = 'Bląd';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Ustawienie domyślne systemu (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Nie wyświetlać jakichkolwiek notyfikacji (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Wyświetlać wszelkie notyfikacje (development)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Wyświetlać errors, nie wyświetlać notices';
$TEXT['EXECUTE'] = 'Wykonaj';
$TEXT['EXPAND'] = 'Rozwin';
$TEXT['EXTEND_SESSION'] = 'Przedłuż sesję';
$TEXT['EXTENSION'] = 'Rozszerzenie';
$TEXT['FIELD'] = 'Pole';
$TEXT['FILE'] = 'plik';
$TEXT['FILENAME'] = 'Nazwa pliku';
$TEXT['FILES'] = 'pliki';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Uprawnienia systemu plików';
$TEXT['FOLDER'] = 'folder';
$TEXT['FOOTER'] = 'Stopka';
$TEXT['FORGOTTEN_DETAILS'] = 'Zapomniałes(-as) hasła?';
$TEXT['FORGOT_DETAILS'] = 'Zapomniałes(-as) szczegółów?';
$TEXT['FROM'] = 'Od';
$TEXT['FRONTEND'] = 'Panel przedni';
$TEXT['FUNCTION'] = 'Funkcja';
$TEXT['GO_TO_NEW_PAGE'] = 'Przejdź do nowej strony';
$TEXT['GROUP'] = 'Grupa';
$TEXT['HEADER'] = 'Nagłówek';
$TEXT['HEADING'] = 'Nagłówek';
$TEXT['HEADING_ADD_USER'] = 'Dodaj użytkownika';
$TEXT['HEADING_MODIFY_USER'] = 'Edytuj użytkownika';
$TEXT['HEADING_CSS_FILE'] = 'Aktualny plik modułu: ';
$TEXT['HEIGHT'] = 'Wysokość;';
$TEXT['HIDDEN'] = 'Ukryty';
$TEXT['HIDE'] = 'Schowaj';
$TEXT['HIDE_ADVANCED'] = 'Schowaj opcje zaawansowane';
$TEXT['HOME'] = 'Strona domowa';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Przekierowanie strony domowej';
$TEXT['HOME_FOLDER'] = 'Osobisty Folder';
$TEXT['HOME_FOLDERS'] = 'Osobiste Foldery';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Obrazek';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Aby zainstalować lub zaktualizować język, skopiuj plik językowy (na przykład DE.php) i plik SVG z flagą (na przykład DE.svg) do folderu /languages <strong>przez FTP</strong>. Następnie kliknij przycisk odświeżania.';
$TEXT['INLINE'] = 'Inline';
$TEXT['INSTALL'] = 'Zainstaluj';
$TEXT['INSTALLATION'] = 'Instalacja';
$TEXT['INSTALLATION_URL'] = 'URL instalacji';
$TEXT['INSTALLED'] = 'zainstalowane';
$TEXT['INTRO'] = 'Intro';
$TEXT['INTRO_PAGE'] = 'Strona wprowadzajaca';
$TEXT['KEYWORDS'] = 'slow kluczowe';
$TEXT['LANGUAGE'] = 'Język';
$TEXT['LENGTH'] = 'Dlugość';
$TEXT['LEVEL'] = 'Poziom';
$TEXT['LICENSE'] = 'Licencja';
$TEXT['LINK'] = 'Odnośnik (link)';
$TEXT['LINUX_UNIX_BASED'] = 'oparty na Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Listuj opcje';
$TEXT['LOGGED_IN'] = 'Zalogowany';
$TEXT['LOGIN'] = 'Zaloguj';
$TEXT['LONG'] = 'Długi';
$TEXT['LOOP'] = 'Pętla';
$TEXT['MAIN'] = 'Główny';
$TEXT['MANAGE'] = 'Zarządzaj';
$TEXT['MEDIA_DIRECTORY'] = 'Katalog mediów';
$TEXT['MENU'] = 'Menu';
$TEXT['MENU_TITLE'] = 'Tytuł menu';
$TEXT['MESSAGE'] = 'Wiadomość';
$TEXT['MODIFY'] = 'Zmień';
$TEXT['MODIFY_CONTENT'] = 'Zmień zawartość';
$TEXT['MODIFY_SETTINGS'] = 'Zmień ustawienia';
$TEXT['MODULE_PERMISSIONS'] = 'Uprawnienia do modułów';
$TEXT['MOVE_DOWN'] = 'W dół';
$TEXT['MOVE_UP'] = 'Do góry';
$TEXT['MULTIPLE_MENUS'] = 'Wielokrotne menu';
$TEXT['MULTISELECT'] = 'Wybór wielokrotny';
$TEXT['NAME'] = 'Nazwa';
$TEXT['NEED_CURRENT_PASSWORD'] = 'potwierdż obecnym hasłem';
$TEXT['NEED_TO_LOGIN'] = 'Potrzebujesz się zalogować?';
$TEXT['NEW_PASSWORD'] = 'Nowe hasło';
$TEXT['NEW_WINDOW'] = 'Nowe okno';
$TEXT['NEXT'] = 'Następny';
$TEXT['NEXT_PAGE'] = 'Następna strona';
$TEXT['NO'] = 'Nie';
$TEXT['NONE'] = 'Brak';
$TEXT['NONE_FOUND'] = 'Nie odnaleziono';
$TEXT['NOT_FOUND'] = 'Nie odnaleziono';
$TEXT['NOT_INSTALLED'] = 'nie zainstalowane';
$TEXT['NO_RESULTS'] = 'Brak wyników';
$TEXT['OF'] = 'z';
$TEXT['OLDWBCE'] = '<b style="color:red">Dostępna jest nowa wersja WBCE CMS, zaktualizuj do </b>';
$TEXT['ON'] = 'dnia';
$TEXT['OPEN'] = 'Otwórz';
$TEXT['OPTION'] = 'Opcja';
$TEXT['OTHERS'] = 'Inni';
$TEXT['OUT_OF'] = 'z poza';
$TEXT['PAGE'] = 'Strona';
$TEXT['PAGES_DIRECTORY'] = 'Katalog stron';
$TEXT['PAGES_PERMISSIONS'] = 'Prawa do stron';
$TEXT['PAGE_EXTENSION'] = 'Rozszerzenie strony';
$TEXT['PAGE_LANGUAGES'] = 'Języki stron';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Limit poziomów stron';
$TEXT['PAGE_SPACER'] = 'Odstęp strony';
$TEXT['PAGE_TITLE'] = 'Tytuł strony';
$TEXT['PAGE_TRASH'] = 'Śmietnik stron';
$TEXT['PARENT'] = 'Nadrzędny';
$TEXT['PASSWORD'] = 'Hasło';
$TEXT['PATH'] = 'Scieżka';
$TEXT['PHP_ERROR_LEVEL'] = 'Poziom raportowania błędów PHP';
$TEXT['PLEASE_LOGIN'] = 'Podaj login';
$TEXT['PLEASE_SELECT'] = 'Proszę wybrać';
$TEXT['POST'] = 'Wiadomość';
$TEXT['POSTS_PER_PAGE'] = 'Wiadomości na stronę';
$TEXT['POST_FOOTER'] = 'Stopka wiadomości';
$TEXT['POST_HEADER'] = 'Naglówek wiadomości';
$TEXT['PREVIOUS'] = 'Poprzedni';
$TEXT['PREVIOUS_PAGE'] = 'Poprzednia strona';
$TEXT['PRIVATE'] = 'Prywatna';
$TEXT['PUBLIC'] = 'Publiczna';
$TEXT['PUBL_END_DATE'] = 'Data zakończenia';
$TEXT['PUBL_START_DATE'] = 'Data rozpoczęcia';
$TEXT['READ'] = 'Odczytaj';
$TEXT['READ_MORE'] = 'Czytaj dalej';
$TEXT['REDIRECT_AFTER'] = 'Przekierowanie po';
$TEXT['REGISTERED'] = 'Zarejestrowany';
$TEXT['RELOAD'] = 'Przeładuj, odswież';
$TEXT['RELOAD_PAGE'] = 'Odśwież stronę';
$TEXT['RENAME'] = 'Zmień nazwe';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Zablokowane typy plików';
$TEXT['REQUIRED'] = 'Wymagany';
$TEXT['REQUIREMENT'] = 'Wymagania';
$TEXT['RESET'] = 'Resetuj';
$TEXT['RESIZE'] = 'Zmień rozmiar';
$TEXT['RESTORE'] = 'Przywróc';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Powtórz nowe hasło';
$TEXT['RETYPE_PASSWORD'] = 'Powtórz hasło';
$TEXT['SAME_WINDOW'] = 'To samo okno';
$TEXT['SAVE'] = 'Zapisz';
$TEXT['SEARCH'] = 'Szukaj';
$TEXT['SEARCHING'] = 'Wyszukiwanie';
$TEXT['SECTION'] = 'Sekcja';
$TEXT['SECTION_BLOCKS'] = 'Bloki sekcji';
$TEXT['SEC_ANCHOR'] = 'Przedrostek tabeli (prefix)';
$TEXT['SEND_DETAILS'] = 'Wyslij szczególy';
$TEXT['SERVER_EMAIL'] = 'E-mail serwera';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'System operacyjny serwera';
$TEXT['SESSION_IDENTIFIER'] = 'Identyfikator sesji';
$TEXT['SETTINGS'] = 'Ustawienia';
$TEXT['SHORT'] = 'Krótki';
$TEXT['SHOW'] = 'Wyświetl';
$TEXT['SHOW_ADVANCED'] = 'Wyświetl opcje zaawansowane';
$TEXT['SIGNUP'] = 'Zapisz się';
$TEXT['SIZE'] = 'Rozmiar';
$TEXT['SMART_LOGIN'] = 'Inteligentne logowanie';
$TEXT['START'] = 'Start';
$TEXT['SUBJECT'] = 'Temat';
$TEXT['SUBMISSION_ID'] = 'ID zgłoszenia';
$TEXT['SUBMITTED'] = 'Zgloszone';
$TEXT['SUCCESS'] = 'Sukces';
$TEXT['SYSTEM_DEFAULT'] = 'Domyślne ustawienia systemu';
$TEXT['SYSTEM_PERMISSIONS'] = 'Uprawnienia systemowe';
$TEXT['TABLE_PREFIX'] = 'Przedrostek tabeli';
$TEXT['TARGET'] = 'Cel';
$TEXT['TARGET_FOLDER'] = 'Folder docelowy';
$TEXT['TEMPLATE'] = 'Szablon';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Uprawnienia szablonów';
$TEXT['TEXT'] = 'Tekst';
$TEXT['TEXTAREA'] = 'Obszar tekstowy';
$TEXT['THEME'] = 'Szablon panelu administracji';
$TEXT['TIME'] = 'Czas';
$TEXT['TIMEZONE'] = 'Strefa czasowa';
$TEXT['TIME_FORMAT'] = 'Format czasu';
$TEXT['COLOR_MODE_CVD'] = 'Zaburzenia widzenia czerwieni i zieleni';
$TEXT['VISIBILITY_ICONS'] = 'Ikony drzewa stron';
$TEXT['TITLE'] = 'Tytuł';
$TEXT['TO'] = 'Do';
$TEXT['TOP_FRAME'] = 'Glówna ramka';
$TEXT['TRASH_EMPTIED'] = 'Śmietnik opróżniony';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Edycja CSS w polu tekstowym poniżej.';
$TEXT['TYPE'] = 'Rodzaj';
$TEXT['UNINSTALL'] = 'Odinstaluj';
$TEXT['UNKNOWN'] = 'Nieznany';
$TEXT['UNLIMITED'] = 'Nieograniczony';
$TEXT['UP'] = 'Góra';
$TEXT['UPGRADE'] = 'Aktualizuj';
$TEXT['UPLOAD_FILES'] = 'Załaduj plik(i)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Użytkownik';
$TEXT['USERNAME'] = 'Nazwa użytkownika';
$TEXT['USERS_DELETED'] = 'Użytkownicy usunieci';
$TEXT['VERIFICATION'] = 'Weryfikacja';
$TEXT['VERSION'] = 'Wersja';
$TEXT['VIEW'] = 'Widok';
$TEXT['VIEW_DETAILS'] = 'Pokaz szczególy';
$TEXT['VISIBILITY'] = 'Widoczność';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Domyślny mail nadawcy';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Domyślna nazwa nadawcy';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Określ domyślny adres odbiorcy "FROM" i nadawcy "SENDER". Zaleca się stosowanie ODBIORCY tak jak na przykladzie: <strong>admin@yourdomain.com</strong>. Niektórzy dostawcy maili (np. <em>mail.com</em>) moga odrzucic maile od ODBIORCY adresu takiego jak np <em>name@mail.com</em> ze wzgledu na potraktowanie tego jako spam.<br /><br /> Wartości domyślne sa używane tylko wtedy inne wartości sa określone przez WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Funkcja maila';
$TEXT['WBMAILER_PHP'] = 'mail PHP';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'Weryfikacja SMTP';
$TEXT['WBMAILER_SMTP_HOST'] = ' Host SMTP';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'Hasło poczty SMTP';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'Nazwa użytkownika SMTP';
$TEXT['WEBSITE_DESCRIPTION'] = 'Opis witryny';
$TEXT['WEBSITE_FOOTER'] = 'Stopka witryny';
$TEXT['WEBSITE_HEADER'] = 'Naglówek witryny';
$TEXT['WEBSITE_KEYWORDS'] = 'Słowa kluczowe witryny';
$TEXT['WEBSITE_TITLE'] = 'Tytuł witryny';
$TEXT['WELCOME_BACK'] = 'Witamy ponownie';
$TEXT['WIDTH'] = 'Szerokość';
$TEXT['WINDOWS'] = 'Okna';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Uprawnienia zapisywania plików przez wszystkich';
$TEXT['WRITE'] = 'Zapisz';
$TEXT['WYSIWYG_EDITOR'] = 'Edytor WYSIWYG';
$TEXT['YES'] = 'Tak';
$TEXT['SELECT_ALL'] = 'zaznacz wszystko';
$TEXT['DESELECT_ALL'] = 'odznacz wszystko';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Wymagania dodatku nie zostały spełnione';
$HEADING['ADD_CHILD_PAGE'] = 'Dodaj podstronęo"';
$HEADING['ADD_GROUP'] = 'Dodaj grupę';
$HEADING['ADD_PAGE'] = 'Dodaj stronę';
$HEADING['ADD_USER'] = 'Dodaj użytkownika';
$HEADING['ADMINISTRATION_TOOLS'] = 'Narzędzia administracyjne';
$HEADING['CREATE_FOLDER'] = 'Utwórz folder';
$HEADING['DEFAULT_SETTINGS'] = 'Ustawienia domyślne';
$HEADING['GENERAL_SETTINGS'] = 'Ustawienia ogólne';
$HEADING['INSTALL_LANGUAGE'] = 'Zainstaluj język';
$HEADING['INSTALL_MODULE'] = 'Zainstaluj moduól';
$HEADING['INSTALL_TEMPLATE'] = 'Zainstaluj szablon';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Uaktywnij pliki językowe recznie';
$HEADING['INVOKE_MODULE_FILES'] = 'Uaktywnij pliki modułów recznie';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Uaktywnij pliki szablonów recznie';
$HEADING['LANGUAGE_DETAILS'] = 'Szczególy języka';
$HEADING['MANAGE_SECTIONS'] = 'Zarządzaj sekcjami';
$HEADING['MODIFY_GROUP'] = 'Zmień grupę';
$HEADING['MODIFY_INTRO_PAGE'] = 'Zmień stronę poczatkowa';
$HEADING['MODIFY_PAGE'] = 'Zmień stronę';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Zmień ustawienia strony';
$HEADING['MODIFY_USER'] = 'Zmień użytkownika';
$HEADING['MODULE_DETAILS'] = 'Szczegóły modułu';
$HEADING['MY_SETTINGS'] = 'Moje ustawienia';
$HEADING['SEO_SETTINGS'] = 'Ustawienia SEO';
$HEADING['SERVER_SETTINGS'] = 'Ustawienia serwera';
$HEADING['TEMPLATE_DETAILS'] = 'Szczególy szablonu';
$HEADING['UNINSTALL_LANGUAGE'] = 'Odinstaluj język';
$HEADING['UNINSTALL_MODULE'] = 'Odinstaluj moduł';
$HEADING['UNINSTALL_TEMPLATE'] = 'Odinstaluj szablon';
$HEADING['UPLOAD_FILES'] = 'Załaduj plik(i)';
$HEADING['WBMAILER_SETTINGS'] = 'Ustawienia rozsylania maili';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>UWAGA:</b> poniższe ustawienia poczty są obecnie nadpisywane przez ustawienia z pliku <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Aby korzystać z poniższych ustawień, musisz wyłączyć tablicę w tym pliku.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Bląd podczas aktualizacji dodatku.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Pomyślnie zainstalowano ponownie pliki językowe';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Jesli moduły sa przesylane za pomocą protokolu FTP (nie polecane), to funkcje takie jak <code>instalacja</code>, <code>aktualizacja</code> lub <code>odinstalowanie</code> moga nie dzialac prawidłowo. <br /><br />';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Uwaga istniejace wpisy modułu moga zostac utracone w bazie danych. Uzyj tej opcji tylko wtedy gdy masz problemy z przesłaniem przez FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Pomyślnie zainstalowano ponownie moduły';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Zastap nowsze pliki';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Instalacja dodatku. Twój system nie spelnia wymogów niniejszego dodatku. Aby system pracował z tym dodatkiem nalezy rozwiazac kwestie przedstawione poniżej.';
$MESSAGE['ADDON_RELOAD'] = 'Aktualizacja bazy danych z informacjami dodatków (np. po FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Szablony zostały pomyślnie załadowane ponownie';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Niewystarczające uprawnienia do oglądania tej strony.';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Hasło można resetować tylko raz na godzine';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Nie udalo się wysłac hasła, proszę się skontaktować z administratorem';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Wprowadzonego adresu e-mail nie ma w bazie danych';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Hasła tego konta nie można tutaj zresetować. Skontaktuj się z administratorem.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Proszę wprowadzić poniżej swój adres e-mail';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Twoje hasło zostało przesłane na adres maila';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Niestety, nie ma aktywnej zawartości do wyświetlenia';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Niestety, nie masz uprawnień do oglądania tej strony.';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Nie moża zapisać do katalogu docelowego';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Nie można odinstalować';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Nie można odinstalować modułów systemowych!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Nie można odinstalować: wybrany plik jest obecnie używany';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> nie może być odinstalowany, ponieważ jest używany na %d stronie:',
    'other' => '{{type}} <b>{{type_name}}</b> nie może być odinstalowany, ponieważ jest używany na %d stronach:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Template <b>{{name}}</b> nie może być odinstalowany, ponieważ jest ustawiony jako template domyślny!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Nie można odinstalować szablonu <b>{{name}}</b>, ponieważ jest ustawiony jako domyślny!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Proszę zwrócić uwagę, że ładowany plik musi być w formacie:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Proszę zwrócić uwagę, że ładowany plik musi być w jednym z formatów:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Proszę się cofnąć i wypełnić wszystkie pola';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Moduł nie jest poprawnie zainstalowany! Błędna wersja!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Nie zainstalowano';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Prosimy o cierpliwość, to może trochę potrwać.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Zapraszamy wkrótce...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Naruszenie bezpieczeństwa!! Odmowa dostępu!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Odinstalowano pomyślnie';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Witryna w trakcie tworzenia';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Ta grupa zawiera użytkowników.';
$MESSAGE['GROUPS_ADDED'] = 'Grupa została dodana';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Czy aby na pewno usunąć wybraną grupę (i wszystkich użytkowników, którzy do niej należą)?';
$MESSAGE['GROUPS_DELETED'] = 'Grupa została usunięta';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Nazwa grupy jest pusta';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Grupa o takiej nazwie już istnieje';
$MESSAGE['GROUPS_SAVED'] = 'Grupa została zapisana';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Nieprawidłowa nazwa użytkownika lub hasło';
$MESSAGE['LOGIN_BLOCKED'] = 'Dostęp został tymczasowo zablokowany z powodu zbyt wielu nieudanych prób logowania. Spróbuj ponownie później.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Zbyt wiele prób logowania';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Podaj poniżej nazwę użytkownika i hasło';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Proszę wprowadzić hasło';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Podaj nazwę użytkownika';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Nie udalo się zmienić nazwy';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Plik został usunięty';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Określony katalog nie istnieje lub nie jest dozwolony.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Folder pasujący do wprowadzonej nazwy już istnieje';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Nie udalo się utworzyc folderu';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Plik pasujący do wprowadzonej nazwy już istnieje';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Nie odnaleziono żadnych mediów w bieżącym folderze';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Wprowadzony kod Captcha jest nieprawidłowy. ';
$MESSAGE['PAGES_ADDED'] = 'Strona została dodana';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Proszę wprowadzić tytuł menu';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Proszę wprowadzić tytuł strony';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Bląd podczas tworzenia pliku dostępowego w katalogu /pages (niewystarczające uprawnienia)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Bląd podczas usuwania pliku dostępowego w katalogu /pages (niewystarczające uprawnienia)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Bląd podczas zmieniania kolejnośći stron';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Czy aby na pewno usunąć wybraną stronę (i wszystkie jej podstrony)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Nie masz uprawnień do modyfikowania tej strony';
$MESSAGE['PAGES_INTRO_LINK'] = 'Kliknij TUTAJ by zmienić stronę wprowadzajaca';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Nie można zapisać pliku /pages/intro.php (niewystarczające uprawnienia)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Strona wprowadzajaca została zapisana';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Ostatnio zmodyfikowane przez';
$MESSAGE['PAGES_NOT_FOUND'] = 'Strona nie znaleziona';
$MESSAGE['PAGES_NOT_SAVED'] = 'Bląd podczas zapisywania strony';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Strona o tym lub podobnym tytule już istnieje';
$MESSAGE['PAGES_REORDERED'] = 'Zmieniono kolejność stron';
$MESSAGE['PAGES_SAVED'] = 'Strona została zapisana';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Ustawienia strony zostały zapisane';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Właściwości sekcji zostały zapisane';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Podane hasło jest nieprawidłowe. <br /><b>Dane muszą być potwierdzone bieżącym hasłem</b>';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Szczególy zostały zapisane';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Bląd. Hasło zawiera nieprawidłowe znaki';
$MESSAGE['PREFERENCES_LOCKED'] = 'Dane tego konta może zmieniać tylko administrator.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Hasło zostało zmienione';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Zmiana tego rekordu nie powiodła się';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Zmiana rekordu została zaktualizowana pomyślnie.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Nowy rekord został dodany pomyślnie.';
$MESSAGE['SESSION_EXPIRED'] = 'Twoja sesja wygasła. Odśwież stronę i zaloguj się ponownie – niezapisane zmiany zostaną utracone.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Twoja sesja wygasła – ostatnia czynność nie została wykonana, nic nie zostało zapisane. Odśwież stronę i zaloguj się ponownie.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Twoja sesja wygaśnie za %s. Zapisz zmiany lub przedłuż sesję.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Ta strona była otwarta zbyt długo i jej klucz bezpieczeństwa wygasł – ostatnia czynność nie została wykonana. Odśwież stronę i spróbuj ponownie.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'zostało %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d za dużo';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Ta wartość jest nieprawidłowa';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Uwaga: nacisniecie tego przycisku resetuje wszystkie niezapisane zmiany';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'To pole jest wymagane';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Port 587 należy do STARTTLS, port 465 do SSL/TLS. Wybierz pasujące szyfrowanie lub port.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'To jest adres zastępczy (example.com, .test, .invalid …): nie można z niego wysyłać ani na niego odbierać poczty.';
$MESSAGE['SETTINGS_SAVED'] = 'Ustawienia zostały zapisane';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Nie można otworzyć pliku konfiguracyjnego';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Nie można zapisać pliku konfiguracyjnego';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Uwaga: zalecane wyłącznie w srodowiskach testowych';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Witaj {LOGIN_DISPLAY_NAME},

Ten mail został wysłany ponieważ zapomiano hasła funkcja odzyskania twojego konta została uruchomiona.

Szczególy twojego nowego konta {LOGIN_WEBSITE_TITLE} poniżej:

Loginname: {LOGIN_NAME}
Hasło: {LOGIN_PASSWORD}

Powyżej zostało podane twoje hasło.
Oznacza to, ze stare hasło nie bedzie już dzialac!

Jesli masz pytania badz problemy z nowym loginem lub hasłem skontaktuj się z administratorem \'{LOGIN_WEBSITE_TITLE}\'.
Aby uniknac nieoczekiwanych awarii proszę pamietac o czyszczeniu pamieci podrecznej cache przeglądarki

------------------------------------
Ta wiadomość została wygenerowana automatycznie.&#10;&#10;';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Twoje dane logowania...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Należy wprowadzić adres e-mail';
$MESSAGE['START_CURRENT_USER'] = 'Jestes obecnie zalogowany(-a) jako:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Uwaga: katalog instalacyjny wciaz istnieje!';
$MESSAGE['START_VAR_EXPOSED'] = 'Katalog var/ (logi, kopie zapasowe, pamięć podręczna) można odczytać przez sieć.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'Plik var/.htaccess istnieje, ale serwer WWW go nie stosuje.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'Brakuje pliku var/.htaccess i nie udało się go utworzyć — prześlij go lub nadaj katalogowi var/ prawa zapisu.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Zablokuj dostęp do var/ w konfiguracji serwera WWW:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Brak dostępu do konfiguracji serwera? Wyślij te linie do swojego dostawcy hostingu.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Przesłane pliki SVG, HTML i XML nie są chronione.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Otwarty bezpośrednio w przeglądarce taki plik może uruchomić skrypt z Twoimi uprawnieniami. Serwer WWW nie stosuje pliku media/.htaccess: nagłówki Content-Security-Policy (sandbox) i X-Content-Type-Options (nosniff) nie są wysyłane. Dodaj je w konfiguracji serwera WWW:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Kontrola integralności nie powiodła się, skontaktuj się z administratorem lub forum WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Usuń końcowy ukośnik z WB_URL w pliku config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Witamy w panelu administracyjnym WBCE CMS';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Uwaga: aby zmienić szablon, nalezy przejsc do sekcji Ustawienia';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Serwer poczty przyjął wiadomość testową do <code>%s</code>. Sprawdź tę skrzynkę: dopiero gdy wiadomość tam dotrze, wszystko działa.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Wiadomość testowa do <code>%s</code> została przekazana funkcji poczty serwera (PHP mail). Czy zostanie dostarczona, pokaże tylko skrzynka.';
$MESSAGE['TESTMAIL_REASON'] = 'Powód: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Wiadomość testowa trafi do %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Nie udało się wysłać wiadomości testowej na adres <code>%s</code>.<br />Sprawdź ustawienia i spróbuj ponownie.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Serwer poczty nie odpowiada. Sprawdź szyfrowanie i port (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Wysłanie pliku/plików powiodło się';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Przesłany plik przekracza wartość upload_max_filesize w php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Przesłany plik przekracza wartość MAX_FILE_SIZE określoną w formularzu HTML';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Plik został przesłany tylko częściowo';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Nie przesłano żadnego pliku';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Folder /temp/ nie został odnaleziony';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Zapisanie pliku ba serwerze nie powiodło się';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Przesyłanie pliku przerwane przez rozszerzenie';
$MESSAGE['USERS_ADDED'] = 'Użytkownik został dodany';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Uwaga: Powyższe pola należy wypełnić tylko, jeśli ma być zmienione hasło';
$MESSAGE['USERS_DELETED'] = 'Użytkownik został usunięty';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Wprowadzony adres e-mail jest już używany';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Wprowadzony adres e-mail jest nieprawidłowy';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Nazwa użytkownika zawiera niedozwolone znaki';
$MESSAGE['USERS_NO_GROUP'] = 'Nie wybrano grupy';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Wprowadzone hasła nie pasuja';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Wprowadzone hasło było za krótkie';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Wprowadzone hasło jest za długie (najwyżej 72 znaki)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Inne konto używa już tej nazwy wyświetlanej';
$MESSAGE['USERS_SAVED'] = 'Użytkownik został zapisany';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Wprowadzona nazwa użytkownika już istnieje';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Wprowadzona nazwa użytkownika była za krótkie';
$MESSAGE['INVALID_SESSION_NAME'] = 'Wprowadzony identyfikator sesji zawiera niedozwolone znaki. Dozwolone są tylko małe litery, cyfry i myślnik.';


$OVERVIEW['ADMINTOOLS'] = 'Narzędzia administracji WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Zarządzaj grupami użytkowników i ich uprawnieniami systemowymi...';
$OVERVIEW['HELP'] = 'Masz pytania? Znajdź odpowiedzi...';
$OVERVIEW['LANGUAGES'] = 'Zarządzaj językami WBCE CMS...';
$OVERVIEW['MEDIA'] = 'Zarządzaj plikami przechowywanymi w folderze mediów...';
$OVERVIEW['MODULES'] = 'Zarządzaj modułami WBCE CMS...';
$OVERVIEW['PAGES'] = 'Zarządzaj stronami...';
$OVERVIEW['PREFERENCES'] = 'Zmień preferencje, takie jak adres e-mail, hasło itp... ';
$OVERVIEW['SETTINGS'] = 'Zmień ustawienia WBCE CMS...';
$OVERVIEW['START'] = 'Panel administracyjny';
$OVERVIEW['TEMPLATES'] = 'Zmień wygląd swojej strony za pomocą szablonów...';
$OVERVIEW['USERS'] = 'Zarządzaj użytkownikami mogacymi logować się do WBCE CMS...';
$OVERVIEW['VIEW'] = 'Podgląd witryny w nowym oknie...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Wykryto %s „%s”.';
$SIGNAL['ADDON_STAGED']          = '%s „%s”: przesłano — gotowe do instalacji.';
$SIGNAL['ADDON_UNSTAGED']        = '%s „%s”: odinstalowano i przeniesiono do poczekalni.';
$SIGNAL['ADDON_DELETED']         = '%s „%s”: trwale usunięto.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Nie udało się trwale usunąć: %s „%s” — sprawdź uprawnienia.';
$SIGNAL['ADDON_ACTIVATED']       = '%s „%s”: aktywowano.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s „%s”: dezaktywowano.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s „%s”: archiwum zostało rozpakowane.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s „%s”: rozpakowanie nie powiodło się.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Zablokowane przez CodeVet: %s „%s” zawiera niedozwolony kod i nie został przyjęty.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Uwaga CodeVet dla: %s „%s”: oznaczono, ale nie zablokowano — sprawdź kod źródłowy.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s „%s”: pobrano.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s „%s”: pobieranie nie powiodło się.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s „%s”: wymaganie spełnione.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s „%s”: wymaganie niespełnione — instalację przerwano.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s „%s”: zainstalowano.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s „%s”: zaktualizowano.';
$SIGNAL['ADDON_DB_ERROR']        = '%s „%s”: wystąpił błąd bazy danych.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s „%s”: skrypt wykonany.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s „%s”: nie znaleziono skryptu (pominięto).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s „%s”: skrypt zgłosił błąd.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s „%s”: usunięto z dysku.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s „%s”: wczytano ponownie z dysku.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Nie można odinstalować: %s „%s” — jest nadal używany.';
$SIGNAL['ADDON_IS_CORE']         = 'Nie można odinstalować: %s „%s” — to składnik systemowy.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Nie można odinstalować: %s „%s” — jest aktualnie domyślny.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Brak możliwości zapisu: %s „%s” — sprawdź uprawnienia katalogu.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s „%s”: ma już aktualną wersję.';
$SIGNAL['ADDON_TYPE_module']      = 'moduł';
$SIGNAL['ADDON_TYPE_template']    = 'szablon';
$SIGNAL['ADDON_TYPE_language']    = 'język';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s „%s”: aktualny.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s „%s”: nie znaleziono.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s „%s”: brak pliku info.php lub jest on nieprawidłowy.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Błąd przesyłania „%s”: szczegóły poniżej.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Błąd przesyłania: „%s” przekracza limit rozmiaru serwera.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Błąd przesyłania: „%s” przekracza limit rozmiaru formularza.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Błąd przesyłania: „%s” przesłano tylko częściowo.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Błąd przesyłania: nie wybrano pliku.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Błąd przesyłania: brak katalogu tymczasowego na serwerze.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Błąd przesyłania: nie udało się zapisać „%s” na dysku.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Błąd przesyłania: rozszerzenie PHP przerwało przesyłanie „%s”.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Błąd przesyłania: wystąpił nieznany błąd dla „%s”.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Katalog `%s` wraz z całą zawartością został usunięty.';
$SIGNAL['RM_FILE_OK']                = 'Plik `%s` został usunięty.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Ścieżka `%s` nie istnieje.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Katalog `%s` istnieje, ale nie można go odczytać.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Nie udało się usunąć `%s` (brak uprawnień, plik zablokowany lub inny błąd).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Odmowa dostępu przy próbie dostępu do `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Nie udało się usunąć katalogu `%s` lub jednego z plików w nim.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Nazwa witryny. Pojawia się na karcie przeglądarki i w wynikach wyszukiwania, jeśli strona nie ma własnego tytułu.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Domyślny <meta:description> dla wszystkich stron, które nie mają własnego. Wyszukiwarki często pokazują go jako tekst pod wynikiem.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Domyślne słowa kluczowe <meta:keywords>, oddzielone przecinkami. Duże wyszukiwarki prawie ich już nie uwzględniają.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Tekst lub HTML, który szablon wyświetla w miejscu nagłówka, np. slogan. Czy i gdzie się pojawi, decyduje szablon.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Tekst lub HTML dla stopki szablonu, np. prawa autorskie lub link do noty prawnej. Czy i gdzie się pojawi, decyduje szablon.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Gdy włączone, usunięte strony pozostają oznaczone w drzewie stron i można je przywrócić. Gdy wyłączone, usunięta strona znika od razu na zawsze.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Przy wywołaniu domeny najpierw pokazuje osobną stronę wejściową (intro), jeszcze przed stroną główną. Wyłączona nie jest już dostępna dla odwiedzających ani wyszukiwarek.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Każdy użytkownik dostaje w obszarze mediów własny folder i widzi tylko jego. Administratorzy nadal widzą wszystko.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Jak głęboko strony mogą być zagnieżdżone. Przy 1 istnieją tylko strony główne bez podstron.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Gdy włączone, każdej stronie można w jej ustawieniach przypisać język.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Strony można przypisać do jednego z kilku menu szablonu, np. menu głównego lub menu w stopce. Szablon musi oferować kilka menu.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Pozwala dodawać do strony kilka sekcji (modułów), usuwać je i zmieniać ich kolejność. Gdy wyłączone, każda strona zachowuje swoje obecne sekcje.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Sekcje można przypisać do obszaru układu szablonu, np. "Treść" lub "Pasek boczny". Szablon musi oferować kilka bloków.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Gdy włączone, wywołanie domeny przekierowuje na adres pierwszej strony. Gdy wyłączone, pierwsza strona pojawia się bezpośrednio pod domeną.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Odwiedzający mogą logować się na stronie, np. do stron prywatnych lub widocznych tylko dla zarejestrowanych użytkowników.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Grupa, do której trafiają samodzielnie zarejestrowani użytkownicy. "Wyłączone" blokuje samodzielną rejestrację. (Grupa administratorów nigdy nie jest dostępna.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Formularz logowania na stronie przy każdym wywołaniu otrzymuje losowe nazwy pól. Utrudnia to automatyczne próby logowania i autouzupełnianie przez przeglądarkę. Logowanie do panelu pozostaje bez zmian.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Jak długo komunikat pozostaje widoczny po zapisaniu, zanim nastąpi powrót, w milisekundach. 0 oznacza natychmiast, -1 brak automatycznego przekierowania (przycisk powrotu).';
$HINT['SETTINGS_SEARCH']                     = 'Kto może korzystać z wyszukiwarki witryny. Wszystkie pozostałe ustawienia wyszukiwania są w narzędziu WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Domyślny język witryny i panelu administracyjnego. Użytkownicy mogą wybrać własny w swoich preferencjach.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Strefa czasowa, w której wyświetlane są data i godzina. Użytkownicy mogą wybrać własną w swoich preferencjach.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'To stałe przesunięcie z wcześniejszej wersji, bez czasu letniego. Wybierz rzeczywistą strefę czasową (np. Europe/Warsaw).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Jak wyświetlane są daty, dopóki użytkownik nie wybierze własnego formatu.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Jak wyświetlane są godziny, dopóki użytkownik nie wybierze własnego formatu.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Szablon witryny. Poszczególne strony mogą w swoich ustawieniach używać innego szablonu.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Szablon panelu administracyjnego.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Edytor sekcji tekstowych. "Brak" pokazuje proste pole tekstowe na czysty HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Kodowanie znaków na wyjściu. UTF-8 obejmuje wszystkie języki; zmiana nie przekształca automatycznie istniejących treści.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Które błędy i ostrzeżenia PHP pojawiają się na stronie. Na publicznej witrynie powinny być ukryte (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Nazwa ciasteczka sesji. Tylko małe litery, cyfry, podkreślnik i myślnik. Zmiana wylogowuje wszystkich zalogowanych użytkowników.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Przedrostek kotwic sekcji, np. "wbce_" daje "#wbce_12". Pozostaw puste, aby nie tworzyć kotwic.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Ten znak zastępuje spacje w adresach nowych stron, np. "-": z "O nas" powstaje "o-nas".';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Folder na pliki stron, np. "/pages". Istniejące strony nie są przenoszone przy zmianie.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Folder na przesłane pliki, np. "/media". Istniejące pliki nie są przenoszone przy zmianie.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Rozszerzenie plików stron, zwykle ".php". Dotyczy tylko nowo tworzonych stron.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'System operacyjny serwera WWW. Windows nie ma uprawnień plików Unix, dlatego pola dla nich są wtedy ukryte.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Rozszerzenia plików, których nie wolno przesyłać w obszarze mediów, oddzielone przecinkami. Wzorce takie jak "ph.*?" obejmują kilka rozszerzeń.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Uprawnienia, z jakimi WBCE tworzy nowe pliki.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Uprawnienia, z jakimi WBCE tworzy nowe katalogi.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Nadawca wszystkich e-maili systemowych (zapomniane hasło, rejestracja, formularze). Najlepiej prawdziwa skrzynka we własnej domenie, inaczej wiadomości łatwo trafiają do spamu.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Nazwa, którą odbiorca widzi jako nadawcę.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '"mail PHP" korzysta z funkcji pocztowej serwera. "SMTP" wysyła przez własny serwer pocztowy i zwykle dociera pewniej.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Adres serwera pocztowego, np. "smtp.example.com".';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Port serwera pocztowego, zwykle 587 (STARTTLS) lub 465 (SSL/TLS); wybór szyfrowania wpisuje go automatycznie. Puste oznacza wartość domyślną.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Szyfrowanie połączenia z serwerem pocztowym. Musi pasować do portu.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Włącz, jeśli serwer pocztowy wymaga logowania. Prawie zawsze tak jest.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Nazwa użytkownika dla serwera pocztowego, zwykle pełny adres e-mail.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Hasło do serwera pocztowego. Pozostaw puste, aby zachować zapisane.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Widoczna dla wszystkich';
$HINT['VISIBILITY_HIDDEN']                    = 'Ukryta we wszystkich menu';
$HINT['VISIBILITY_PRIVATE']                   = 'Widoczna i dostępna tylko z uprawnieniami';
$HINT['VISIBILITY_REGISTERED']                = 'Widoczna w menu dla wszystkich, dostęp tylko z uprawnieniami';
$HINT['VISIBILITY_NONE']                      = 'Niewidoczna i niedostępna';
$HINT['COLOR_MODE_CVD']                       = 'Używa kolorów rozróżnialnych także przy zaburzeniach widzenia czerwieni i zieleni';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Ustawienie domyślne dla wszystkich. Każdy może w „Moje dane” wybrać własne ikony i kolory dla zaburzeń widzenia czerwieni i zieleni.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Służy do logowania. Zmienić ją może tylko administrator.';
