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
$language_code     = 'GR';
$language_name     = 'Greek';
$native_name       = 'Ελληνικά';
$language_version  = '4.0.0';
$language_platform = '1.7.0';
$language_author   = 'Yannis Spyrou';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Πρόσβαση';
$MENU['ADDON'] = 'Επιπρόσθετο';
$MENU['ADDONS'] = 'Επιπρόσθετα';
$MENU['ADMINTOOLS'] = 'Εργαλεία-Διαχείρισης';
$MENU['BREADCRUMB'] = 'Είστε εδώ: ';
$MENU['FORGOT'] = 'Επαναφορά Στοιχείων Εισόδου';
$MENU['GROUP'] = 'Ομάδα';
$MENU['GROUPS'] = 'Ομάδες';
$MENU['HELP'] = 'Βοήθεια';
$MENU['LANGUAGES'] = 'Γλώσσες';
$MENU['LOGIN'] = 'Σύνδεση';
$MENU['LOGOUT'] = 'Αποσύνδεση';
$MENU['MEDIA'] = 'Μίντια';
$MENU['MODULES'] = 'Ενότητες';
$MENU['PAGES'] = 'Σελίδες';
$MENU['PREFERENCES'] = 'Προτιμήσεις';
$MENU['SETTINGS'] = 'Ρυθμίσεις';
$MENU['START'] = 'Έναρξη';
$MENU['TEMPLATES'] = 'Πρότυπα';
$MENU['USERS'] = 'Χρήστες';
$MENU['VIEW'] = 'Εμφάνιση';


$TEXT['ACTIONS'] = 'Ενέργειες';
$TEXT['ACTIVE'] = 'Ενεργός';
$TEXT['ADD'] = 'Προσθήκη';
$TEXT['ADDON'] = 'Πρόσθετο';
$TEXT['ADD_SECTION'] = 'Προσθήκη Ενότητας';
$TEXT['ADMIN'] = 'Διαχειριστής';
$TEXT['ADMINISTRATION'] = 'Διαχείριση';
$TEXT['ADMINISTRATION_TOOL'] = 'Εργαλείο Διαχείρισης';
$TEXT['ADMINISTRATORS'] = 'Διαχειριστές';
$TEXT['ADVANCED'] = 'Προχωρημένο';
$TEXT['ALLOWED_VIEWERS'] = 'Επιτρεπόμενοι Θεατές';
$TEXT['ANCHOR'] = 'Στίγμα';
$TEXT['APP_NAME'] = 'Όνομα Εφαρμογής';
$TEXT['ARE_YOU_SURE'] = 'Είστε Σίγουρος?';
$TEXT['AUTHOR'] = 'Συντάκτης';
$TEXT['BACK'] = 'Πίσω';
$TEXT['BACKEND'] = 'Διαχείριση';
$TEXT['BACKUP'] = 'Αντίγραφα Ασφαλείας';
$TEXT['BASIC'] = 'Βασικός';
$TEXT['BLOCK'] = 'Μπλοκαρισμένος';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Αποστολή δοκιμαστικού email…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Ελέγξτε τη διαμόρφωση email';
$TEXT['CALENDAR'] = 'Ημερολόγιο';
$TEXT['CANCEL'] = 'Ακύρωση';
$TEXT['CAP_EDIT_CSS'] = 'Επεξεργασία CSS';
$TEXT['CHANGE'] = 'Αλλαγή';
$TEXT['CHANGES'] = 'Αλλαγές';
$TEXT['CHANGE_SETTINGS'] = 'Αλλαγή Ρυθμίσεων';
$TEXT['CHARACTERS'] = 'Χαρακτήρες';
$TEXT['CHARSET'] = 'Χαρακτήρας';
$TEXT['CLOSE'] = 'Κλειστό';
$TEXT['CODE'] = 'Κωδικός';
$TEXT['CODE_SNIPPET'] = 'Κωδικός-Απόσπασμα';
$TEXT['COLLAPSE'] = 'Κατάρρευση';
$TEXT['COMMENT'] = 'Σχόλιο';
$TEXT['COMMENTS'] = 'Σχόλια';
$TEXT['CREATE_FOLDER'] = 'Δημιουργία Φακέλου';
$TEXT['CURRENT'] = 'Τρέχων';
$TEXT['CURRENT_PAGE'] = 'Τρέχουσα Σελίδα';
$TEXT['CURRENT_PASSWORD'] = 'Τρέχων Κωδικός Πρόσβασης';
$TEXT['CUSTOM'] = 'Κατά Παραγγελία';
$TEXT['DATABASE'] = 'Βάση Δεδομένων';
$TEXT['DATE'] = 'Ημερομηνία';
$TEXT['DATE_FORMAT'] = 'Μορφή Ημερομηνίας';
$TEXT['DEFAULT'] = 'Προκαθορισμένο';
$TEXT['DEFAULT_CHARSET'] = 'Προεπιλεγμένο Σύνολο Χαρακτήρων';
$TEXT['DELETE'] = 'Διαγράφω';
$TEXT['DELETED'] = 'Διαγράφηκε';
$TEXT['DELETE_DATE'] = 'Διαγραφή Ημερομηνίας';
$TEXT['DESCRIPTION'] = 'Περιγραφή';
$TEXT['DESIGNED_FOR'] = 'Σχεδιασμένο για';
$TEXT['DIRECTORIES'] = 'Κατάλογοι';
$TEXT['DISABLED'] = 'Ατομα με ειδικές ανάγκες';
$TEXT['DISPLAY_NAME'] = 'Εμφανιζόμενο Όνομα';
$TEXT['EMAIL'] = 'Ηλεκτρονική Ταχυδρομείο';
$TEXT['ENABLED'] = 'Ενεργοποιήθηκε';
$TEXT['END'] = 'Τέλος';
$TEXT['ERROR'] = 'Σφάλμα';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Χρησιμοποιήστε το προεπιλεγμένο σύστημα(php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Απόκρυψη όλων των σφαλμάτων και ειδοποιήσεων(WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Εμφάνιση όλων των σφαλμάτων και ειδοποιήσεων (development)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Εμφάνιση σφαλμάτων, απόκρυψη ειδοποιήσεων';
$TEXT['EXECUTE'] = 'Εκτέλεση';
$TEXT['EXPAND'] = 'Επεκτείνουν';
$TEXT['EXTEND_SESSION'] = 'Παράταση συνεδρίας';
$TEXT['EXTENSION'] = 'Επέκταση';
$TEXT['FIELD'] = 'Πεδίο';
$TEXT['FILE'] = 'Αρχείο';
$TEXT['FILENAME'] = 'Όνομα αρχείου';
$TEXT['FILES'] = 'Αρχεία';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Δικαιώματα Συστήματος Αρχείων';
$TEXT['FOLDER'] = 'Φάκελος';
$TEXT['FOOTER'] = 'Υποσέλιδο';
$TEXT['FORGOTTEN_DETAILS'] = 'Ξεχάσατε τα Στοιχεία σας;';
$TEXT['FORGOT_DETAILS'] = 'Ξεχάσατε τις Λεπτομέρειες?';
$TEXT['FROM'] = 'Από';
$TEXT['FRONTEND'] = 'Μπροστά';
$TEXT['FUNCTION'] = 'Λειτουργία';
$TEXT['GO_TO_NEW_PAGE'] = 'Μετάβαση στη νέα σελίδα';
$TEXT['GROUP'] = 'Ομάδα';
$TEXT['HEADER'] = 'Επικεφαλής';
$TEXT['HEADING'] = 'Επικεφαλίδα';
$TEXT['HEADING_ADD_USER'] = 'Πρόσθεσε Χρήστη';
$TEXT['HEADING_MODIFY_USER'] = 'Τροποποίηση Χρήστη';
$TEXT['HEADING_CSS_FILE'] = 'Πραγματικό αρχείο λειτουργικής μονάδας: ';
$TEXT['HEIGHT'] = 'Ύψος';
$TEXT['HIDDEN'] = 'Κρυμμένος';
$TEXT['HIDE'] = 'Κρύφτο';
$TEXT['HIDE_ADVANCED'] = 'Απόκρυψη Προχωρημένων Επιλογών';
$TEXT['HOME'] = 'Σπίτι';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Ανακατεύθυνση Αρχικής Σελίδας';
$TEXT['HOME_FOLDER'] = 'Προσωπικός Φάκελος';
$TEXT['HOME_FOLDERS'] = 'Προσωπικοί Φακέλοι';
$TEXT['HOST'] = 'Πλήθος';
$TEXT['IMAGE'] = 'Εικόνα';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Για να εγκαταστήσετε ή να ενημερώσετε μια γλώσσα, αντιγράψτε το αρχείο γλώσσας (π.χ. DE.php) και τη σημαία SVG (π.χ. DE.svg) στον φάκελο /languages <strong>μέσω FTP</strong>. Έπειτα πατήστε το κουμπί ανανέωσης.';
$TEXT['INLINE'] = 'Στη γραμμή';
$TEXT['INSTALL'] = 'Εγκαθιστώ';
$TEXT['INSTALLATION'] = 'Εγκατάσταση';
$TEXT['INSTALLATION_URL'] = 'Διεύθυνση URL Εγκατάστασης';
$TEXT['INSTALLED'] = 'εγκατεστημένο';
$TEXT['INTRO'] = 'Εισαγωγή';
$TEXT['INTRO_PAGE'] = 'Εισαγωγική Σελίδα';
$TEXT['KEYWORDS'] = 'Λέξεις-Κλειδιά';
$TEXT['LANGUAGE'] = 'Γλώσσα';
$TEXT['LENGTH'] = 'Μήκος';
$TEXT['LEVEL'] = 'Επίπεδο';
$TEXT['LICENSE'] = 'Άδεια';
$TEXT['LINK'] = 'Σύνδεσμος';
$TEXT['LINUX_UNIX_BASED'] = 'Βασίζεται σε Linux / Unix';
$TEXT['LIST_OPTIONS'] = 'Επιλογές Λίστας';
$TEXT['LOGGED_IN'] = 'Συνδεδεμένοι';
$TEXT['LOGIN'] = 'Σύνδεση';
$TEXT['LONG'] = 'Μεγάλο';
$TEXT['LOOP'] = 'Βρόχος';
$TEXT['MAIN'] = 'Κύριος';
$TEXT['MANAGE'] = 'Διαχειρίζονται';
$TEXT['MEDIA_DIRECTORY'] = 'Κατάλογος Πολυμέσων';
$TEXT['MENU'] = 'Μενού';
$TEXT['MENU_TITLE'] = 'Τίτλος Μενού';
$TEXT['MESSAGE'] = 'Μήνυμα';
$TEXT['MODIFY'] = 'Τροποποιώ';
$TEXT['MODIFY_CONTENT'] = 'Τροποποίηση Περιεχομένου';
$TEXT['MODIFY_SETTINGS'] = 'Τροποποίηση Ρυθμίσεων';
$TEXT['MODULE_PERMISSIONS'] = 'Δικαιώματα Ενότητας';
$TEXT['MOVE_DOWN'] = 'Μετακινηθείτε προς τα Κάτω';
$TEXT['MOVE_UP'] = 'Μετακινηθείτε προς τα Πάνω';
$TEXT['MULTIPLE_MENUS'] = 'Πολλαπλά Μενού';
$TEXT['MULTISELECT'] = 'Πολλαπλή επιλογή';
$TEXT['NAME'] = 'Όνομα';
$TEXT['NEED_CURRENT_PASSWORD'] = 'επιβεβαιώστε με τον τρέχοντα κωδικό πρόσβασης';
$TEXT['NEED_TO_LOGIN'] = 'Πρέπει να συνδεθείτε;';
$TEXT['NEW_PASSWORD'] = 'Νέος Κωδικός Πρόσβασης';
$TEXT['NEW_WINDOW'] = 'Νέο Παράθυρο';
$TEXT['NEXT'] = 'Επόμενο';
$TEXT['NEXT_PAGE'] = 'Επόμενη Σελίδα';
$TEXT['NO'] = 'Όχι';
$TEXT['NONE'] = 'Κανένας';
$TEXT['NONE_FOUND'] = 'Δεν Βρέθηκε';
$TEXT['NOT_FOUND'] = 'Δεν βρέθηκε';
$TEXT['NOT_INSTALLED'] = 'μη εγκατεστημενο';
$TEXT['NO_RESULTS'] = 'Χωρίς Αποτέλεσμα';
$TEXT['OF'] = 'Του';
$TEXT['OLDWBCE'] = '<b style="color:red">Νέα έκδοση του WBCE CMS είναι διαθέσιμη, παρακαλούμε ενημερώστε το σε </b>';
$TEXT['ON'] = 'Επάνω';
$TEXT['OPEN'] = 'Ανοιχτό';
$TEXT['OPTION'] = 'Επιλογή';
$TEXT['OTHERS'] = 'Υπόλοιποι';
$TEXT['OUT_OF'] = 'Εκτός';
$TEXT['PAGE'] = 'Σελίδα';
$TEXT['PAGES_DIRECTORY'] = 'Κατάλογος Σελίδων';
$TEXT['PAGES_PERMISSIONS'] = 'Δικαιώματα Σελίδων';
$TEXT['PAGE_EXTENSION'] = 'Επέκταση Σελίδας';
$TEXT['PAGE_LANGUAGES'] = 'Πολύγλωσση ιστοσελίδα';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Όριο Επιπέδου Σελίδας';
$TEXT['PAGE_SPACER'] = 'Διαχωριστικό Σελίδας';
$TEXT['PAGE_TITLE'] = 'Τίτλος Σελίδας';
$TEXT['PAGE_TRASH'] = 'Κάδος Απορριμμάτων Σελίδας';
$TEXT['PARENT'] = 'Μητρική εταιρεία';
$TEXT['PASSWORD'] = 'Κωδικός πρόσβασης';
$TEXT['PATH'] = 'Μονοπάτι';
$TEXT['PHP_ERROR_LEVEL'] = 'Επίπεδο Αναφοράς Σφάλματος PHP';
$TEXT['PLEASE_LOGIN'] = 'Παρακαλώ συνδεθείτε';
$TEXT['PLEASE_SELECT'] = 'Παρακαλώ επιλέξτε';
$TEXT['POST'] = 'Άρθρο';
$TEXT['POSTS_PER_PAGE'] = 'Άρθρα Ανά Σελίδα';
$TEXT['POST_FOOTER'] = 'Δημοσίευση Υποσέλιδου';
$TEXT['POST_HEADER'] = 'Δημοσίευση Κεφαλίδας';
$TEXT['PREVIOUS'] = 'Προηγούμενα';
$TEXT['PREVIOUS_PAGE'] = 'Προηγούμενη Σελίδα';
$TEXT['PRIVATE'] = 'Ιδιωτικός';
$TEXT['PUBLIC'] = 'Δημόσιο';
$TEXT['PUBL_END_DATE'] = 'Ημερομηνία λήξης';
$TEXT['PUBL_START_DATE'] = 'Ημερομηνία έναρξης';
$TEXT['READ'] = 'Ανάγνωση';
$TEXT['READ_MORE'] = 'Διαβάστε Περισσότερα';
$TEXT['REDIRECT_AFTER'] = 'Ανακατεύθυνση μετά';
$TEXT['REGISTERED'] = 'Εγγεγραμμένος';
$TEXT['RELOAD'] = 'Φορτώνω πάλι';
$TEXT['RELOAD_PAGE'] = 'Επαναφόρτωση σελίδας';
$TEXT['RENAME'] = 'Μετονομάζω';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Χωρίς μεταφόρτωση για αυτούς τους τύπους αρχείων';
$TEXT['REQUIRED'] = 'Απαιτείται';
$TEXT['REQUIREMENT'] = 'Απαίτηση';
$TEXT['RESET'] = 'Επαναφορά';
$TEXT['RESIZE'] = 'Εκ νέου μέγεθος';
$TEXT['RESTORE'] = 'Επαναφέρω';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Πληκτρολογήστε ξανά Νέο Κωδικό Πρόσβασης';
$TEXT['RETYPE_PASSWORD'] = 'Πληκτρολογήστε ξανά τον Κωδικό Πρόσβασης';
$TEXT['SAME_WINDOW'] = 'Ίδιο Παράθυρο';
$TEXT['SAVE'] = 'Αποθηκεύσετε';
$TEXT['SEARCH'] = 'Αναζήτηση';
$TEXT['SEARCHING'] = 'Ερευνητικός';
$TEXT['SECTION'] = 'Ενότητα';
$TEXT['SECTION_BLOCKS'] = 'Ενότητα Μπλοκ';
$TEXT['SEC_ANCHOR'] = 'Κείμενο Ενότητας-Στίγμα';
$TEXT['SEND_DETAILS'] = 'Αποστολή Λεπτομερειών';
$TEXT['SERVER_EMAIL'] = 'Email Διακομιστή';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Λειτουργικό Σύστημα Διακομιστή';
$TEXT['SESSION_IDENTIFIER'] = 'Αναγνωριστικό Περιόδου Σύνδεσης';
$TEXT['SETTINGS'] = 'Ρυθμίσεις';
$TEXT['SHORT'] = 'Μικρός';
$TEXT['SHOW'] = 'Προβολή';
$TEXT['SHOW_ADVANCED'] = 'Δείξε Επιλογές για Προχωρημένους';
$TEXT['SIGNUP'] = 'Εγγραφείτε';
$TEXT['SIZE'] = 'Μέγεθος';
$TEXT['SMART_LOGIN'] = 'Έξυπνη Σύνδεση';
$TEXT['START'] = 'Αρχή';
$TEXT['SUBJECT'] = 'Θέμα';
$TEXT['SUBMISSION_ID'] = 'Αναγνωριστικό Υποβολής';
$TEXT['SUBMITTED'] = 'Υποβλήθηκε';
$TEXT['SUCCESS'] = 'Επιτυχία';
$TEXT['SYSTEM_DEFAULT'] = 'Προεπιλογή Συστήματος';
$TEXT['SYSTEM_PERMISSIONS'] = 'Άδειες Συστήματος';
$TEXT['TABLE_PREFIX'] = 'Διακριτικό Πίνακα(Prefix)';
$TEXT['TARGET'] = 'Στόχος';
$TEXT['TARGET_FOLDER'] = 'Φάκελος προορισμού';
$TEXT['TEMPLATE'] = 'Πρότυπο';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Άδειες Προτύπων';
$TEXT['TEXT'] = 'Κείμενο';
$TEXT['TEXTAREA'] = 'Περιοχή κειμένου';
$TEXT['THEME'] = 'Διαχείριση θέματος';
$TEXT['TIME'] = 'Χρόνος';
$TEXT['TIMEZONE'] = 'Ζώνη ώρας';
$TEXT['TIME_FORMAT'] = 'Μορφή ώρας';
$TEXT['COLOR_MODE_CVD'] = 'Αχρωματοψία κόκκινου-πράσινου';
$TEXT['VISIBILITY_ICONS'] = 'Εικονίδια δέντρου σελίδων';
$TEXT['TITLE'] = 'Τίτλος';
$TEXT['TO'] = 'Προς το';
$TEXT['TOP_FRAME'] = 'Κορυφαίο Πλαίσιο';
$TEXT['TRASH_EMPTIED'] = 'Ο Κάδος Άδειασε';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Επεξεργαστείτε τους ορισμούς CSS στην παρακάτω περιοχή κειμένου.';
$TEXT['TYPE'] = 'Τύπος';
$TEXT['UNINSTALL'] = 'Κατάργηση εγκατάστασης';
$TEXT['UNKNOWN'] = 'Ανώνυμος';
$TEXT['UNLIMITED'] = 'Απεριόριστος';
$TEXT['UP'] = 'Πάνω';
$TEXT['UPGRADE'] = 'Αναβαθμίζω';
$TEXT['UPLOAD_FILES'] = 'Μεταφόρτωση αρχείου(-ων)';
$TEXT['URL'] = 'Διεύθυνση URL';
$TEXT['USER'] = 'Χρήστης';
$TEXT['USERNAME'] = 'Όνομα σύνδεσης';
$TEXT['USERS_DELETED'] = 'Ο χρήστης επισημαίνεται ως διαγραμμένος';
$TEXT['VERIFICATION'] = 'Επαλήθευση';
$TEXT['VERSION'] = 'Έκδοση';
$TEXT['VIEW'] = 'Θέα';
$TEXT['VIEW_DETAILS'] = 'Δείτε Λεπτομέρειες';
$TEXT['VISIBILITY'] = 'Ορατότητα';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Προεπιλογή Από Αλληλογραφία';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Προεπιλεγμένο Όνομα Αποστολέα';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Καθορίστε μια προεπιλεγμένη διεύθυνση "FROM" και το όνομα "SENDER" παρακάτω. Συνιστάται να χρησιμοποιήσετε μια διεύθυνση FROM όπως: <strong> admin@ yourdomain.com.com </strong>. Ορισμένοι πάροχοι αλληλογραφίας (π.χ. <em> mail.com </em>) ενδέχεται να απορρίψουν μηνύματα με FROM: διεύθυνση όπως <em> name@mail.com </em> που αποστέλλονται μέσω ξένου ρελέ για αποφυγή ανεπιθύμητων μηνυμάτων. <br /> <br /> Οι προεπιλεγμένες τιμές χρησιμοποιούνται μόνο εάν δεν καθορίζονται άλλες τιμές από το WBCE CMS';
$TEXT['WBMAILER_FUNCTION'] = 'Ρουτίνα Αλληλογραφίας';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'Έλεγχος ταυτότητας SMTP';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP Πλήθος';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP Κωδικός Πρόσβασης';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP Όνομα σύνδεσης';
$TEXT['WEBSITE_DESCRIPTION'] = 'Περιγραφή Ιστότοπου';
$TEXT['WEBSITE_FOOTER'] = 'Υποσέλιδο Ιστότοπου';
$TEXT['WEBSITE_HEADER'] = 'Κεφαλίδα Ιστοτόπου';
$TEXT['WEBSITE_KEYWORDS'] = 'Λέξεις-κλειδιά Ιστότοπου';
$TEXT['WEBSITE_TITLE'] = 'Τίτλος Ιστότοπου';
$TEXT['WELCOME_BACK'] = 'Καλώς όρισες πίσω';
$TEXT['WIDTH'] = 'Πλάτος';
$TEXT['WINDOWS'] = 'Παράθυρα';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Παγκόσμια δικαιώματα εγγραφής αρχείων';
$TEXT['WRITE'] = 'Γράφω';
$TEXT['WYSIWYG_EDITOR'] = 'Πρόγραμμα επεξεργασίας WYSIWYG';
$TEXT['YES'] = 'Ναι';
$TEXT['SELECT_ALL'] = 'επιλογή όλων';
$TEXT['DESELECT_ALL'] = 'αποεπιλογή όλων';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Δεν πληρούνται οι απαιτήσεις πρόσθετου';
$HEADING['ADD_CHILD_PAGE'] = 'Προσθήκη θυγατρικής σελίδας';
$HEADING['ADD_GROUP'] = 'Προσθήκη Oμάδας';
$HEADING['ADD_PAGE'] = 'Προσθήκη Σελίδας';
$HEADING['ADD_USER'] = 'Προσθήκη Χρήστη';
$HEADING['ADMINISTRATION_TOOLS'] = 'Εργαλεία Διαχείρισης';
$HEADING['CREATE_FOLDER'] = 'Δημιουργία Φακέλου';
$HEADING['DEFAULT_SETTINGS'] = 'Προεπιλεγμένες Ρυθμίσεις';
$HEADING['GENERAL_SETTINGS'] = 'Γενικές Ρυθμίσεις';
$HEADING['INSTALL_LANGUAGE'] = 'Εγκατάσταση Γλώσσας';
$HEADING['INSTALL_MODULE'] = 'Εγκατάσταση Μονάδας';
$HEADING['INSTALL_TEMPLATE'] = 'Εγκατάσταση Προτύπου';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Εκτελέστε μη αυτόματα αρχεία γλώσσας';
$HEADING['INVOKE_MODULE_FILES'] = 'Εκτελέστε χειροκίνητα αρχεία λειτουργικών μονάδων';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Εκτελέστε χειροκίνητα αρχεία προτύπων';
$HEADING['LANGUAGE_DETAILS'] = 'Λεπτομέρειες Γλώσσας';
$HEADING['MANAGE_SECTIONS'] = 'Διαχείριση Ενοτήτων';
$HEADING['MODIFY_GROUP'] = 'Τροποποίηση Ομάδας';
$HEADING['MODIFY_INTRO_PAGE'] = 'Τροποποίηση Εισαγωγικής Σελίδας';
$HEADING['MODIFY_PAGE'] = 'Τροποποίηση Σελίδας';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Τροποποίηση Ρυθμίσεων Σελίδας';
$HEADING['MODIFY_USER'] = 'Τροποποίηση Χρήστη';
$HEADING['MODULE_DETAILS'] = 'Λεπτομέρειες Ενότητας';
$HEADING['MY_SETTINGS'] = 'Οι Ρυθμίσεις μου';
$HEADING['SEO_SETTINGS'] = 'Ρυθμίσεις SEO';
$HEADING['SERVER_SETTINGS'] = 'Ρυθμίσεις Διακομιστή';
$HEADING['TEMPLATE_DETAILS'] = 'Λεπτομέρειες Προτύπου';
$HEADING['UNINSTALL_LANGUAGE'] = 'Απεγκατάσταση Γλώσσας';
$HEADING['UNINSTALL_MODULE'] = 'Απεγκαταστήστε το Module';
$HEADING['UNINSTALL_TEMPLATE'] = 'Απεγκατάσταση Προτύπου';
$HEADING['UPLOAD_FILES'] = 'Μεταφόρτωση αρχείου(-ων)';
$HEADING['WBMAILER_SETTINGS'] = 'Ρυθμίσεις Αλληλογραφίας';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b> ΠΑΡΑΚΑΛΩ ΣΗΜΕΙΩΣΗ: </b> αυτήν τη στιγμή οι παρακάτω ρυθμίσεις αλληλογραφίας παρακάμπτονται από ρυθμίσεις στο αρχείο <code> [WB_PATH] /include/PHPMailer/config_mail.php </code>. <br /> Για να χρησιμοποιήσετε τις ρυθμίσεις αλληλογραφίας παρακάτω, θα πρέπει να απενεργοποιήσετε τον πίνακα στο όνομα αρχείου.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Σφάλμα κατά την ενημέρωση των Πρόσθετων πληροφοριών.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Οι Γλώσσες επαναφορτώθηκαν με επιτυχία';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Όταν οι μονάδες φορτώνονται μέσω FTP (δεν συνιστάται), οι λειτουργίες εγκατάστασης της μονάδας <code> install </code>, <code> upgrade </code> ή <code> uninstall </code> δεν θα εκτελεστούν αυτόματα. Αυτές οι λειτουργικές μονάδες ενδέχεται να μην λειτουργούν σωστά ή να μην απεγκατασταθούν σωστά. <br /> <br /> Μπορείτε να εκτελέσετε τις λειτουργίες της λειτουργικής μονάδας με μη αυτόματο τρόπο για τις ενότητες που μεταφορτώνονται μέσω FTP παρακάτω.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Προειδοποίηση: Οι υπάρχουσες καταχωρήσεις βάσης δεδομένων της μονάδας θα χαθούν. Χρησιμοποιήστε αυτήν την επιλογή μόνο εάν αντιμετωπίζετε προβλήματα με τις μονάδες που ανεβάζετε μέσω FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Οι ενότητες επαναφορτώθηκαν με επιτυχία';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Αντικατάσταση νεότερων Αρχείων';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Η εγκατάσταση του πρόσθετου απέτυχε. Το σύστημά σας δεν πληροί τις απαιτήσεις αυτού του πρόσθετου. Για να λειτουργήσει αυτό το πρόσθετο στο σύστημά σας, διορθώστε τα ζητήματα που συνοψίζονται παρακάτω';
$MESSAGE['ADDON_RELOAD'] = 'Ενημέρωση βάσης δεδομένων με πληροφορίες από πρόσθετα αρχεία (π.χ. μετά την αποστολή FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Τα πρότυπα επαναφορτώθηκαν με επιτυχία';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Ανεπαρκή προνόμια για να είστε εδώ';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Δεν είναι δυνατή η επαναφορά του κωδικού πρόσβασης περισσότερο από μία φορά ανά ώρα, συγγνώμη';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Δεν είναι δυνατή η αποστολή κωδικού πρόσβασης μέσω email, επικοινωνήστε με τον διαχειριστή του συστήματος';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Το email που εισαγάγατε δεν μπορεί να βρεθεί στη βάση δεδομένων';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Ο κωδικός αυτού του λογαριασμού δεν μπορεί να επαναφερθεί εδώ. Επικοινωνήστε με τον διαχειριστή.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Παρακαλώ εισάγετε τη διεύθυνση email σας παρακάτω';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Το όνομα χρήστη και ο κωδικός πρόσβασής σας έχουν σταλεί στη διεύθυνση email σας';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Λυπούμαστε, δεν υπάρχει ενεργό περιεχόμενο για προβολή';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Δυστυχώς, δεν έχετε δικαιώματα προβολής αυτής της σελίδας';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Δεν είναι δυνατή η εγγραφή στον κατάλογο προορισμού';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Η κατάργηση της εγκατάστασης απέτυχε ή δεν επιτρέπεται.';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Δεν είναι δυνατή η απεγκατάσταση βασικών ενοτήτων!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Δεν είναι δυνατή η Απεγκατάσταση: το επιλεγμένο αρχείο χρησιμοποιείται';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => 'Δεν ήταν δυνατή η απεγκατάσταση: {{type}} <b>{{type_name}}</b> χρησιμοποιείται ακόμη σε %d σελίδα:',
    'other' => 'Δεν ήταν δυνατή η απεγκατάσταση: {{type}} <b>{{type_name}}</b> χρησιμοποιείται ακόμη σε %d σελίδες:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Δεν είναι δυνατή η απεγκατάσταση του προτύπου <b> {{name}} </b>, επειδή είναι το προεπιλεγμένο πρότυπο!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Δεν είναι δυνατή η απεγκατάσταση του προτύπου <b> {{name}} </b>, επειδή είναι το προεπιλεγμένο θέμα backend!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Λάβετε υπόψη ότι το αρχείο που ανεβάζετε πρέπει να έχει την ακόλουθη μορφή:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Λάβετε υπόψη ότι το αρχείο που ανεβάζετε πρέπει να έχει μία από τις ακόλουθες μορφές:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Επιστρέψτε και συμπληρώστε όλα τα πεδία';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Η μονάδα δεν έχει εγκατασταθεί σωστά!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Μη εγκατεστημενο';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Να είστε υπομονετικοί, μπορεί να χρειαστεί λίγη ώρα.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Ελέγξτε ξανά σύντομα ...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Αδίκημα ασφαλείας! Δεν επιτρέπεται η πρόσβαση!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Απεγκαταστάθηκε με επιτυχία';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Ιστοσελίδα Υπό Κατασκευή';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Αυτή η ομάδα έχει ακόμη μέλη.';
$MESSAGE['GROUPS_ADDED'] = 'Η ομάδα προστέθηκε με επιτυχία';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Είστε βέβαιοι ότι θέλετε να διαγράψετε την επιλεγμένη ομάδα;(Μπορούν να διαγραφούν μόνο ομάδες χωρίς χρήστες που έχουν εκχωρηθεί)';
$MESSAGE['GROUPS_DELETED'] = 'Η ομάδα διαγράφηκε με επιτυχία';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Το όνομα της ομάδας είναι κενό';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Το όνομα ομάδας υπάρχει ήδη';
$MESSAGE['GROUPS_SAVED'] = 'Η ομάδα αποθηκεύτηκε με επιτυχία';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Λάθος όνομα σύνδεσης ή κωδικός πρόσβασης';
$MESSAGE['LOGIN_BLOCKED'] = 'Έχετε αποκλειστεί προσωρινά λόγω πολλών αποτυχημένων προσπαθειών σύνδεσης. Δοκιμάστε ξανά αργότερα.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Πάρα πολλές προσπάθειες σύνδεσης';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Εισαγάγετε το όνομα χρήστη και τον κωδικό πρόσβασής σας παρακάτω';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Εισαγάγετε έναν κωδικό πρόσβασης';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Εισαγάγετε ένα όνομα χρήστη';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Μετονομασία ανεπιτυχής';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Το αρχείο διαγράφηκε με επιτυχία';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Ο καθορισμένος κατάλογος δεν υπάρχει ή δεν επιτρέπεται.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Υπάρχει ήδη ένας φάκελος που ταιριάζει με το όνομα που εισαγάγατε';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Δεν είναι δυνατή η δημιουργία φακέλου';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Υπάρχει ήδη ένα αρχείο που ταιριάζει με το όνομα που εισαγάγατε';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Δεν βρέθηκαν μέσα στον τρέχοντα φάκελο';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Ο αριθμός επαλήθευσης (επίσης γνωστός ως Captcha) που εισαγάγατε είναι λανθασμένος.';
$MESSAGE['PAGES_ADDED'] = 'Η σελίδα προστέθηκε με επιτυχία';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Εισαγάγετε έναν τίτλο μενού';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Εισαγάγετε έναν τίτλο σελίδας';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Σφάλμα κατά τη δημιουργία αρχείου πρόσβασης στον κατάλογο / pages (ανεπαρκή δικαιώματα)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Σφάλμα κατά τη διαγραφή του αρχείου πρόσβασης στον κατάλογο / pages (ανεπαρκή δικαιώματα)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Σφάλμα αναδιάταξης σελίδας';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Είστε βέβαιοι ότι θέλετε να διαγράψετε την επιλεγμένη σελίδα (και όλες τις υποσελίδες της)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Δεν έχετε δικαιώματα τροποποίησης αυτής της σελίδας';
$MESSAGE['PAGES_INTRO_LINK'] = 'Κάντε κλικ ΕΔΩ για να τροποποιήσετε τη σελίδα εισαγωγής';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Δεν είναι δυνατή η εγγραφή στο αρχείο /pages/intro.php (ανεπαρκή δικαιώματα)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Η σελίδα εισαγωγής αποθηκεύτηκε με επιτυχία';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Τελευταία τροποποίηση από';
$MESSAGE['PAGES_NOT_FOUND'] = 'Η σελίδα δεν βρέθηκε';
$MESSAGE['PAGES_NOT_SAVED'] = 'Σφάλμα κατά την αποθήκευση της σελίδας';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Υπάρχει μια σελίδα με τον ίδιο ή παρόμοιο τίτλο';
$MESSAGE['PAGES_REORDERED'] = 'Η σελίδα αναδιατάχθηκε με επιτυχία';
$MESSAGE['PAGES_SAVED'] = 'Η σελίδα αποθηκεύτηκε με επιτυχία';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Οι ρυθμίσεις σελίδας αποθηκεύτηκαν με επιτυχία';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Οι ιδιότητες ενότητας αποθηκεύτηκαν με επιτυχία';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Ο κωδικός πρόσβασης που εισαγάγατε είναι λανθασμένος. <br /> <b> Πρέπει να επιβεβαιώσετε με τον τρέχοντα κωδικό πρόσβασής σας </b>.';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Οι λεπτομέρειες αποθηκεύτηκαν με επιτυχία';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Χρησιμοποιήθηκαν μη έγκυροι χαρακτήρες κωδικού πρόσβασης';
$MESSAGE['PREFERENCES_LOCKED'] = 'Τα στοιχεία αυτού του λογαριασμού μπορεί να τα αλλάξει μόνο ο διαχειριστής.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Ο κωδικός άλλαξε επιτυχώς';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Η αλλαγή του δίσκου έχασε.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Η αλλαγή εγγραφής ενημερώθηκε με επιτυχία.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Νέα εγγραφή προστέθηκε με επιτυχία.';
$MESSAGE['SESSION_EXPIRED'] = 'Η συνεδρία σας έληξε. Επαναφορτώστε τη σελίδα και συνδεθείτε ξανά – οι μη αποθηκευμένες αλλαγές θα χαθούν.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Η συνεδρία σας έληξε – η τελευταία ενέργεια δεν εκτελέστηκε και δεν αποθηκεύτηκε τίποτα. Επαναφορτώστε τη σελίδα και συνδεθείτε ξανά.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Η συνεδρία σας θα λήξει σε %s. Αποθηκεύστε τις αλλαγές ή παρατείνετε τη συνεδρία.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Η σελίδα έμεινε ανοιχτή πολύ ώρα και το κλειδί ασφαλείας έληξε – η τελευταία ενέργεια δεν εκτελέστηκε. Επαναφορτώστε και δοκιμάστε ξανά.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = 'απομένουν %d';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d επιπλέον';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Η τιμή δεν είναι έγκυρη';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Σημείωση: Πατώντας αυτό το κουμπί επαναφέρετε όλες τις μη αποθηκευμένες αλλαγές';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Το πεδίο είναι υποχρεωτικό';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Η θύρα 587 αντιστοιχεί στο STARTTLS, η 465 στο SSL/TLS. Επιλέξτε την αντίστοιχη κρυπτογράφηση ή θύρα.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Πρόκειται για εικονική διεύθυνση (example.com, .test, .invalid …): δεν μπορεί να σταλεί ή να ληφθεί email.';
$MESSAGE['SETTINGS_SAVED'] = 'Οι ρυθμίσεις αποθηκεύτηκαν με επιτυχία';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Δεν είναι δυνατό το άνοιγμα του αρχείου διαμόρφωσης';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Δεν είναι δυνατή η εγγραφή στο αρχείο διαμόρφωσης';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Σημείωση: αυτό συνιστάται μόνο για δοκιμές σε περιβάλλοντα';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Γεια σας {LOGIN_DISPLAY_NAME},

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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Τα στοιχεία σύνδεσής σας ...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Πρέπει να εισαγάγετε μια διεύθυνση email';
$MESSAGE['START_CURRENT_USER'] = 'Αυτήν τη στιγμή είστε συνδεδεμένοι ως:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Προειδοποίηση, Ο Κατάλογος Εγκατάστασης Εξακολουθεί να Υπάρχει!';
$MESSAGE['START_VAR_EXPOSED'] = 'Ο φάκελος var/ (αρχεία καταγραφής, αντίγραφα, cache) είναι αναγνώσιμος από τον ιστό.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'Το var/.htaccess υπάρχει, αλλά ο διακομιστής δεν το εφαρμόζει.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'Το var/.htaccess λείπει και δεν δημιουργήθηκε — ανεβάστε το ή κάντε το var/ εγγράψιμο.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Κλείστε το var/ στις ρυθμίσεις του διακομιστή:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Δεν έχετε πρόσβαση στις ρυθμίσεις του διακομιστή; Στείλτε αυτές τις γραμμές στον πάροχο φιλοξενίας.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Τα ανεβασμένα αρχεία SVG, HTML και XML δεν προστατεύονται.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Αν ανοιχτεί απευθείας στον περιηγητή, ένα τέτοιο αρχείο μπορεί να εκτελέσει σενάριο με τα δικαιώματά σας. Ο διακομιστής δεν εφαρμόζει το media/.htaccess: οι κεφαλίδες Content-Security-Policy (sandbox) και X-Content-Type-Options (nosniff) δεν φτάνουν. Προσθέστε τις στις ρυθμίσεις του διακομιστή:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Ο έλεγχος ακεραιότητας απέτυχε, επικοινωνήστε με τον διαχειριστή ή το φόρουμ WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Αφαιρέστε την τελική κάθετο από το WB_URL στο αρχείο config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Καλώς ήλθατε στο WBCE CMS Administration';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Σημείωση: για να αλλάξετε το πρότυπο πρέπει να μεταβείτε στην ενότητα Ρυθμίσεις';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Ο διακομιστής αλληλογραφίας δέχτηκε το δοκιμαστικό email για <code>%s</code>. Ελέγξτε τα εισερχόμενα: μόνο ένα email που φτάνει εκεί αποδεικνύει ότι όλα λειτουργούν.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Το δοκιμαστικό μήνυμα προς <code>%s</code> παραδόθηκε στη λειτουργία mail του διακομιστή (PHP mail). Μόνο τα εισερχόμενα δείχνουν αν παραδίδεται.';
$MESSAGE['TESTMAIL_REASON'] = 'Αιτία: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Το δοκιμαστικό μήνυμα στέλνεται προς %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Δεν ήταν δυνατή η αποστολή του δοκιμαστικού email στο <code>%s</code>.<br />Ελέγξτε τις ρυθμίσεις σας και δοκιμάστε ξανά.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Ο διακομιστής αλληλογραφίας δεν απαντά. Ελέγξτε την κρυπτογράφηση και τη θύρα (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Το αρχείο μεταφορτώθηκε με επιτυχία';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Το μεταφορτωμένο αρχείο υπερβαίνει την οδηγία upload_max_filesize στο php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Το μεταφορτωμένο αρχείο υπερβαίνει την οδηγία MAX_FILE_SIZE που καθορίστηκε στη φόρμα HTML ';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Το μεταφορτωμένο αρχείο μεταφορτώθηκε μόνο εν μέρει';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Δεν μεταφορτώθηκε κανένα αρχείο';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Λείπει ένας προσωρινός φάκελος';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Αποτυχία εγγραφής αρχείου στο δίσκο';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Η μεταφόρτωση αρχείου σταμάτησε κατά επέκταση';
$MESSAGE['USERS_ADDED'] = 'Ο χρήστης προστέθηκε με επιτυχία';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Σημείωση: εισαγάγετε τιμές στα παραπάνω πεδία μόνο εάν θέλετε να αλλάξετε τον κωδικό πρόσβασης';
$MESSAGE['USERS_DELETED'] = 'Ο χρήστης διαγράφηκε με επιτυχία';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Το email που εισαγάγατε χρησιμοποιείται ήδη';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Η διεύθυνση ηλεκτρονικού ταχυδρομείου που εισάγατε δεν είναι έγκυρη';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Βρέθηκαν μη έγκυρες χαρακτήρες για το όνομα χρήστη';
$MESSAGE['USERS_NO_GROUP'] = 'Δεν επιλέχθηκε ομάδα';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Οι κωδικοί πρόσβασης που εισάγατε δεν ταιριάζουν';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Ο κωδικός πρόσβασης που εισαγάγατε ήταν πολύ μικρός';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Ο κωδικός είναι πολύ μεγάλος (έως 72 χαρακτήρες)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Άλλος λογαριασμός χρησιμοποιεί ήδη αυτό το εμφανιζόμενο όνομα';
$MESSAGE['USERS_SAVED'] = 'Ο χρήστης αποθηκεύτηκε με επιτυχία';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Το όνομα σύνδεσης που εισαγάγατε έχει ήδη ληφθεί';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Το όνομα σύνδεσης που εισαγάγατε ήταν πολύ μικρό';
$MESSAGE['INVALID_SESSION_NAME'] = 'Το αναγνωριστικό περιόδου σύνδεσης που εισαγάγατε περιέχει μη έγκυρους χαρακτήρες. Επιτρέπονται μόνο μικρά γράμματα, αριθμοί και παύλα.';


$OVERVIEW['ADMINTOOLS'] = 'Πρόσβαση στα εργαλεία διαχείρισης WBCE CMS ...';
$OVERVIEW['GROUPS'] = 'Διαχείριση ομάδων χρηστών και των δικαιωμάτων συστήματος ...';
$OVERVIEW['HELP'] = 'Έχετε ερωτήσεις; Βρείτε την απάντησή σας ...';
$OVERVIEW['LANGUAGES'] = 'Διαχείριση γλωσσών WBCE CMS ...';
$OVERVIEW['MEDIA'] = 'Διαχείριση αρχείων που είναι αποθηκευμένα στο φάκελο πολυμέσων ...';
$OVERVIEW['MODULES'] = 'Διαχείριση μονάδων WBCE CMS ...';
$OVERVIEW['PAGES'] = 'Διαχείριση των σελίδων των ιστότοπών σας ...';
$OVERVIEW['PREFERENCES'] = 'Αλλαγή προτιμήσεων όπως διεύθυνση email, κωδικός πρόσβασης κ.λπ.';
$OVERVIEW['SETTINGS'] = 'Αλλάζει τις ρυθμίσεις για το WBCE CMS ...';
$OVERVIEW['START'] = 'Επισκόπηση διαχείρισης';
$OVERVIEW['TEMPLATES'] = 'Αλλάξτε την εμφάνιση και την αίσθηση του ιστότοπού σας με πρότυπα ...';
$OVERVIEW['USERS'] = 'Διαχείριση χρηστών που μπορούν να συνδεθούν στο WBCE CMS ...';
$OVERVIEW['VIEW'] = 'Γρήγορη προβολή και περιήγηση στον ιστότοπό σας σε νέο παράθυρο ...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Εντοπίστηκε %s «%s».';
$SIGNAL['ADDON_STAGED']          = '%s «%s»: ανέβηκε — έτοιμο για εγκατάσταση.';
$SIGNAL['ADDON_UNSTAGED']        = '%s «%s»: απεγκαταστάθηκε και μεταφέρθηκε στην περιοχή αναμονής.';
$SIGNAL['ADDON_DELETED']         = '%s «%s»: διαγράφηκε οριστικά.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Αποτυχία οριστικής διαγραφής: %s «%s» — ελέγξτε τα δικαιώματα.';
$SIGNAL['ADDON_ACTIVATED']       = '%s «%s»: ενεργοποιήθηκε.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s «%s»: απενεργοποιήθηκε.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s «%s»: το αρχείο αποσυμπιέστηκε.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s «%s»: η αποσυμπίεση απέτυχε.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Αποκλείστηκε από το CodeVet: %s «%s» περιέχει μη επιτρεπτό κώδικα και δεν έγινε δεκτό.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Σημείωση CodeVet για %s «%s»: επισημάνθηκε αλλά δεν αποκλείστηκε — ελέγξτε τον κώδικα.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s «%s»: η λήψη ολοκληρώθηκε.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s «%s»: η λήψη απέτυχε.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s «%s»: η απαίτηση πληρούται.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s «%s»: η απαίτηση δεν πληρούται — η εγκατάσταση διακόπηκε.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s «%s»: εγκαταστάθηκε.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s «%s»: ενημερώθηκε.';
$SIGNAL['ADDON_DB_ERROR']        = '%s «%s»: σφάλμα βάσης δεδομένων.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s «%s»: το σενάριο εκτελέστηκε.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s «%s»: δεν βρέθηκε σενάριο (παραλείφθηκε).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s «%s»: το σενάριο ανέφερε σφάλμα.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s «%s»: αφαιρέθηκε από τον δίσκο.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s «%s»: επαναφορτώθηκε από τον δίσκο.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Δεν γίνεται απεγκατάσταση: %s «%s» — χρησιμοποιείται ακόμη.';
$SIGNAL['ADDON_IS_CORE']         = 'Δεν γίνεται απεγκατάσταση: %s «%s» — είναι βασικό στοιχείο.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Δεν γίνεται απεγκατάσταση: %s «%s» — είναι η τρέχουσα προεπιλογή.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Αδύνατη η εγγραφή: %s «%s» — ελέγξτε τα δικαιώματα φακέλου.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s «%s»: είναι ήδη στην τρέχουσα έκδοση.';
$SIGNAL['ADDON_TYPE_module']      = 'άρθρωμα';
$SIGNAL['ADDON_TYPE_template']    = 'πρότυπο';
$SIGNAL['ADDON_TYPE_language']    = 'γλώσσα';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s «%s»: είναι ενημερωμένο.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s «%s»: δεν βρέθηκε.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s «%s»: το info.php λείπει ή δεν είναι έγκυρο.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Σφάλμα μεταφόρτωσης για «%s»: δείτε παρακάτω.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Σφάλμα μεταφόρτωσης: το «%s» υπερβαίνει το όριο του διακομιστή.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Σφάλμα μεταφόρτωσης: το «%s» υπερβαίνει το όριο της φόρμας.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Σφάλμα μεταφόρτωσης: το «%s» ανέβηκε μόνο εν μέρει.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Σφάλμα μεταφόρτωσης: δεν επιλέχθηκε αρχείο.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Σφάλμα μεταφόρτωσης: λείπει ο προσωρινός φάκελος του διακομιστή.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Σφάλμα μεταφόρτωσης: δεν γράφτηκε το «%s» στον δίσκο.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Σφάλμα μεταφόρτωσης: μια επέκταση PHP διέκοψε τη μεταφόρτωση του «%s».';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Σφάλμα μεταφόρτωσης: άγνωστο σφάλμα για «%s».';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Ο φάκελος `%s` και όλα τα περιεχόμενα αφαιρέθηκαν.';
$SIGNAL['RM_FILE_OK']                = 'Το αρχείο `%s` αφαιρέθηκε.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Η διαδρομή `%s` δεν υπάρχει.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Ο φάκελος `%s` υπάρχει αλλά δεν είναι αναγνώσιμος.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Δεν ήταν δυνατή η αφαίρεση του `%s` (δικαιώματα, κλειδωμένο αρχείο ή άλλο σφάλμα).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Δεν επιτρέπεται η πρόσβαση στο `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Δεν ήταν δυνατή η αφαίρεση του φακέλου `%s` ή κάποιου αρχείου μέσα του.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Το όνομα του ιστότοπου. Εμφανίζεται στην καρτέλα του περιηγητή και στα αποτελέσματα αναζήτησης όταν μια σελίδα δεν έχει δικό της τίτλο.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Προεπιλεγμένη <meta:description> για σελίδες χωρίς δική τους. Οι μηχανές αναζήτησης συχνά την εμφανίζουν κάτω από το αποτέλεσμα.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Προεπιλεγμένες λέξεις-κλειδιά <meta:keywords>, χωρισμένες με κόμμα. Οι μεγάλες μηχανές σχεδόν δεν τις χρησιμοποιούν πια.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Κείμενο ή HTML που εμφανίζει το πρότυπο στην κεφαλίδα, π.χ. ένα σύνθημα. Αν και πού εμφανίζεται εξαρτάται από το πρότυπο.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Κείμενο ή HTML για το υποσέλιδο του προτύπου, π.χ. πνευματικά δικαιώματα ή σύνδεσμος νομικών πληροφοριών. Αν και πού εμφανίζεται εξαρτάται από το πρότυπο.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Όταν είναι ενεργό, οι διαγραμμένες σελίδες μένουν στο δέντρο, σημειωμένες, και μπορούν να επαναφερθούν. Αλλιώς διαγράφονται αμέσως οριστικά.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Εμφανίζει πρώτα μια εισαγωγική σελίδα (intro) πριν από την αρχική. Όταν είναι ανενεργό, δεν είναι προσβάσιμη από επισκέπτες ή μηχανές αναζήτησης.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Κάθε χρήστης αποκτά δικό του φάκελο στα πολυμέσα και βλέπει μόνο αυτόν. Οι διαχειριστές βλέπουν τα πάντα.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Πόσο βαθιά μπορούν να ένθετονται οι σελίδες. Με 1 υπάρχουν μόνο σελίδες πρώτου επιπέδου.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Όταν είναι ενεργό, κάθε σελίδα μπορεί να έχει γλώσσα στις ρυθμίσεις της.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Οι σελίδες μπορούν να ανατεθούν σε ένα από τα μενού του προτύπου, π.χ. το κύριο ή του υποσέλιδου. Το πρότυπο πρέπει να έχει πάνω από ένα μενού.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Επιτρέπει την προσθήκη πολλών τμημάτων (αρθρωμάτων) σε μια σελίδα, την αφαίρεση και την αλλαγή σειράς. Αλλιώς κάθε σελίδα κρατά τα τμήματά της.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Τα τμήματα μπορούν να ανατεθούν σε περιοχή του προτύπου, π.χ. «Περιεχόμενο» ή «Πλαϊνή στήλη». Το πρότυπο πρέπει να έχει πάνω από ένα μπλοκ.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Όταν είναι ενεργό, η επίσκεψη στο domain ανακατευθύνει στη διεύθυνση της πρώτης σελίδας. Αλλιώς η πρώτη σελίδα εμφανίζεται απευθείας στο domain.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Οι επισκέπτες μπορούν να συνδεθούν στον ιστότοπο, π.χ. για ιδιωτικές σελίδες ή σελίδες μόνο για εγγεγραμμένους.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Η ομάδα όσων εγγράφονται μόνοι τους. «Απενεργοποιημένο» κλείνει την αυτοεγγραφή. (Η ομάδα διαχειριστών δεν προσφέρεται ποτέ.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Η φόρμα σύνδεσης του ιστότοπου παίρνει τυχαία ονόματα πεδίων σε κάθε κλήση. Δυσκολεύει τις αυτόματες προσπάθειες και την αυτόματη συμπλήρωση. Η σύνδεση στη διαχείριση δεν επηρεάζεται.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Πόσο μένει ένα μήνυμα μετά την αποθήκευση πριν την επιστροφή, σε χιλιοστά δευτερολέπτου. 0 σημαίνει αμέσως, -1 χωρίς αυτόματη ανακατεύθυνση (κουμπί πίσω).';
$HINT['SETTINGS_SEARCH']                     = 'Ποιος μπορεί να χρησιμοποιεί την αναζήτηση. Όλα τα υπόλοιπα βρίσκονται στο εργαλείο WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Η προεπιλεγμένη γλώσσα του ιστότοπου και της διαχείρισης. Οι χρήστες επιλέγουν τη δική τους στις προτιμήσεις.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Η ζώνη ώρας για ημερομηνίες και ώρες. Οι χρήστες επιλέγουν τη δική τους στις προτιμήσεις.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Πρόκειται για σταθερή απόκλιση από παλαιότερη έκδοση, χωρίς θερινή ώρα. Επιλέξτε την πραγματική ζώνη ώρας (π.χ. Europe/Athens).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Πώς εμφανίζονται οι ημερομηνίες όσο ο χρήστης δεν έχει επιλέξει δική του μορφή.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Πώς εμφανίζονται οι ώρες όσο ο χρήστης δεν έχει επιλέξει δική του μορφή.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Το πρότυπο του ιστότοπου. Μεμονωμένες σελίδες μπορούν να χρησιμοποιούν άλλο.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Το πρότυπο της περιοχής διαχείρισης.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Ο επεξεργαστής των τμημάτων κειμένου. «Κανένας» εμφανίζει απλό πεδίο για HTML.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Η κωδικοποίηση χαρακτήρων εξόδου. Το UTF-8 καλύπτει όλες τις γλώσσες· η αλλαγή δεν μετατρέπει το υπάρχον περιεχόμενο.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Ποια σφάλματα και προειδοποιήσεις PHP εμφανίζονται. Σε δημόσιο ιστότοπο πρέπει να αποκρύπτονται (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Το όνομα του cookie συνεδρίας. Μόνο πεζά, αριθμοί, κάτω παύλα και παύλα. Η αλλαγή αποσυνδέει όλους.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Πρόθεμα για τις άγκυρες τμημάτων, π.χ. το «wbce_» δίνει «#wbce_12». Κενό για καμία άγκυρα.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Ο χαρακτήρας αυτός αντικαθιστά τα κενά στις διευθύνσεις νέων σελίδων, π.χ. «-»: «About us» γίνεται «about-us».';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Ο φάκελος των αρχείων σελίδων, π.χ. «/pages». Οι υπάρχουσες σελίδες δεν μετακινούνται.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Ο φάκελος των ανεβασμένων αρχείων, π.χ. «/media». Τα υπάρχοντα αρχεία δεν μετακινούνται.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Η κατάληξη των αρχείων σελίδων, συνήθως «.php». Ισχύει μόνο για νέες σελίδες.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Το λειτουργικό σύστημα του διακομιστή. Τα Windows δεν έχουν δικαιώματα αρχείων Unix, οπότε τα πεδία κρύβονται.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Καταλήξεις που δεν επιτρέπεται να ανέβουν στα πολυμέσα, με κόμμα. Μοτίβα όπως «ph.*?» καλύπτουν πολλές.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Τα δικαιώματα που δίνει το WBCE στα νέα αρχεία.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Τα δικαιώματα που δίνει το WBCE στους νέους φακέλους.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Αποστολέας όλων των μηνυμάτων του συστήματος. Προτιμήστε πραγματικό γραμματοκιβώτιο του domain σας, αλλιώς καταλήγουν εύκολα στα ανεπιθύμητα.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Το όνομα που βλέπει ο παραλήπτης ως αποστολέα.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = 'Το «PHP MAIL» χρησιμοποιεί τη λειτουργία mail του διακομιστή. Το «SMTP» στέλνει μέσω δικού σας διακομιστή και συνήθως φτάνει πιο αξιόπιστα.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Η διεύθυνση του διακομιστή αλληλογραφίας, π.χ. «smtp.example.com».';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Η θύρα του διακομιστή, συνήθως 587 (STARTTLS) ή 465 (SSL/TLS)· η επιλογή κρυπτογράφησης τη συμπληρώνει. Κενό = προεπιλογή.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Η κρυπτογράφηση της σύνδεσης. Πρέπει να ταιριάζει με τη θύρα.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Ενεργοποιήστε αν ο διακομιστής απαιτεί σύνδεση. Σχεδόν πάντα ισχύει.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Το όνομα χρήστη του διακομιστή, συνήθως η πλήρης διεύθυνση email.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Ο κωδικός του διακομιστή. Αφήστε κενό για να κρατηθεί ο αποθηκευμένος.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Ορατή σε όλους';
$HINT['VISIBILITY_HIDDEN']                    = 'Κρυφή από όλα τα μενού';
$HINT['VISIBILITY_PRIVATE']                   = 'Ορατή και προσβάσιμη μόνο με άδεια';
$HINT['VISIBILITY_REGISTERED']                = 'Εμφανίζεται στα μενού σε όλους, η πρόσβαση απαιτεί άδεια';
$HINT['VISIBILITY_NONE']                      = 'Ούτε ορατή ούτε προσβάσιμη';
$HINT['COLOR_MODE_CVD']                       = 'Χρησιμοποιεί χρώματα που ξεχωρίζουν και με αχρωματοψία κόκκινου-πράσινου';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Η προεπιλογή για όλους. Κάθε χρήστης επιλέγει δικά του εικονίδια και χρώματα στα «Τα στοιχεία μου».';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Με αυτό συνδέεστε. Μόνο διαχειριστής μπορεί να το αλλάξει.';
