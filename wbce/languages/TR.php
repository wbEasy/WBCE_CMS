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
$language_code     = 'TR';
$language_name     = 'Turkish';
$native_name       = 'Türkçe';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Atakan KOÇ';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Giriþ';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Eklentiler';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Buradasınız: ';
$MENU['FORGOT'] = 'Giriþ Bilgilerini Gerial';
$MENU['GROUP'] = 'Grup';
$MENU['GROUPS'] = 'Gruplar';
$MENU['HELP'] = 'Yardým';
$MENU['LANGUAGES'] = 'Diller';
$MENU['LOGIN'] = 'Giriþ';
$MENU['LOGOUT'] = 'Çýkýþ';
$MENU['MEDIA'] = 'Resimler';
$MENU['MODULES'] = 'Modüller';
$MENU['PAGES'] = 'Sayfalar';
$MENU['PREFERENCES'] = 'Tercihler';
$MENU['SETTINGS'] = 'Ayarlar';
$MENU['START'] = 'Baþlat';
$MENU['TEMPLATES'] = 'Kalýplar';
$MENU['USERS'] = 'Kullanýcýlar';
$MENU['VIEW'] = 'Görüntüle';


$TEXT['ACTIONS'] = 'Hareketler';
$TEXT['ACTIVE'] = 'Aktif';
$TEXT['ADD'] = 'Ekle';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Kýsým Ekle';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Yönetici';
$TEXT['ADMINISTRATION_TOOL'] = 'Yönetim aracı';
$TEXT['ADMINISTRATORS'] = 'Yönerici';
$TEXT['ADVANCED'] = 'Ýleri';
$TEXT['ALLOWED_VIEWERS'] = 'İzin verilen ziyaretçiler';
$TEXT['ANCHOR'] = 'Çapa';
$TEXT['APP_NAME'] = 'Application Adý';
$TEXT['ARE_YOU_SURE'] = 'eminmisin?';
$TEXT['AUTHOR'] = 'Yazar';
$TEXT['BACK'] = 'Geri';
$TEXT['BACKEND'] = 'Yönetim';
$TEXT['BACKUP'] = 'Yedek Al';
$TEXT['BASIC'] = 'Baþlangýç';
$TEXT['BLOCK'] = 'Blok';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Deneme e-postası gönderiliyor…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'E-posta ayarlarını denetle';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Ýptal';
$TEXT['CAP_EDIT_CSS'] = 'CSS\'i düzenle';
$TEXT['CHANGE'] = 'Deðiþtir';
$TEXT['CHANGES'] = 'Deðiþiklikler';
$TEXT['CHANGE_SETTINGS'] = 'Ayarlarý Deðiþtir';
$TEXT['CHARACTERS'] = 'Karakter';
$TEXT['CHARSET'] = 'Karakter kümesi';
$TEXT['CLOSE'] = 'Kapat';
$TEXT['CODE'] = 'Kod';
$TEXT['CODE_SNIPPET'] = 'Kod parçası';
$TEXT['COLLAPSE'] = 'Daralt';
$TEXT['COMMENT'] = 'Yorum';
$TEXT['COMMENTS'] = 'Yorumlar';
$TEXT['CREATE_FOLDER'] = 'Dizin Yarat';
$TEXT['CURRENT'] = 'Kullanýlan';
$TEXT['CURRENT_PAGE'] = 'Kullanýlan Sayfa';
$TEXT['CURRENT_PASSWORD'] = 'Kullanýlan Þifre';
$TEXT['CUSTOM'] = 'Özel';
$TEXT['DATABASE'] = 'Veritabanı';
$TEXT['DATE'] = 'Tarih';
$TEXT['DATE_FORMAT'] = 'Tarih Formatý';
$TEXT['DEFAULT'] = 'Varsayýlan';
$TEXT['DEFAULT_CHARSET'] = 'Varsayılan karakter kümesi';
$TEXT['DELETE'] = 'Sil';
$TEXT['DELETED'] = 'Silindi';
$TEXT['DELETE_DATE'] = 'Silinme tarihi';
$TEXT['DESCRIPTION'] = 'Açýklama';
$TEXT['DESIGNED_FOR'] = 'Düzenleyen';
$TEXT['DIRECTORIES'] = 'Dizinler';
$TEXT['DISABLED'] = 'Ýptal';
$TEXT['DISPLAY_NAME'] = 'Görünüm Adý';
$TEXT['EMAIL'] = 'E-posta';
$TEXT['ENABLED'] = 'Ýzin Ver';
$TEXT['END'] = 'Son';
$TEXT['ERROR'] = 'Hata';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Sistem varsayılanını kullan (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Tüm hata ve bildirimleri gizle (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Tüm hata ve bildirimleri göster (geliştirme)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Hataları göster, bildirimleri gizle';
$TEXT['EXECUTE'] = 'Çalýþtýr';
$TEXT['EXPAND'] = 'Geniþlet';
$TEXT['EXTEND_SESSION'] = 'Oturumu uzat';
$TEXT['EXTENSION'] = 'Uzantı';
$TEXT['FIELD'] = 'Alan';
$TEXT['FILE'] = 'Dosya';
$TEXT['FILENAME'] = 'Dosya adı';
$TEXT['FILES'] = 'Dosyalar';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Dosya Sistemi Ýzinleri';
$TEXT['FOLDER'] = 'Dizin';
$TEXT['FOOTER'] = 'Alt Kýsým';
$TEXT['FORGOTTEN_DETAILS'] = 'Sizin Ayrýntýlý Detaylarýnýz?';
$TEXT['FORGOT_DETAILS'] = 'Detay Hatýrlat?';
$TEXT['FROM'] = 'Kimden';
$TEXT['FRONTEND'] = 'Son Kullanýcý';
$TEXT['FUNCTION'] = 'İşlev';
$TEXT['GO_TO_NEW_PAGE'] = 'Yeni sayfaya git';
$TEXT['GROUP'] = 'Grup';
$TEXT['HEADER'] = 'Üst Kýsým';
$TEXT['HEADING'] = 'Baþlýk';
$TEXT['HEADING_ADD_USER'] = 'Kullanıcı ekle';
$TEXT['HEADING_MODIFY_USER'] = 'Kullanıcıyı değiştir';
$TEXT['HEADING_CSS_FILE'] = 'Geçerli modül dosyası: ';
$TEXT['HEIGHT'] = 'Yükseklik';
$TEXT['HIDDEN'] = 'Gizli';
$TEXT['HIDE'] = 'Gizle';
$TEXT['HIDE_ADVANCED'] = 'Ýleri Seçenekleri Gizle';
$TEXT['HOME'] = 'Ana Sayfa';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Ana sayfa yönlendir';
$TEXT['HOME_FOLDER'] = 'Kişisel klasör';
$TEXT['HOME_FOLDERS'] = 'Kişisel klasörler';
$TEXT['HOST'] = 'Host';
$TEXT['IMAGE'] = 'Resim';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Bir dil kurmak veya güncellemek için dil dosyasını (örneğin DE.php) ve bayrak SVG dosyasını (örneğin DE.svg) <strong>FTP ile</strong> /languages klasörüne kopyalayın. Ardından yeniden yükleme düğmesine tıklayın.';
$TEXT['INLINE'] = 'Satır içi';
$TEXT['INSTALL'] = 'Yükle';
$TEXT['INSTALLATION'] = 'Yükle';
$TEXT['INSTALLATION_URL'] = 'Yükeleme URL';
$TEXT['INSTALLED'] = 'kurulu';
$TEXT['INTRO'] = 'Demo';
$TEXT['INTRO_PAGE'] = 'Demo Sayfasý';
$TEXT['KEYWORDS'] = 'Anahtar sözcükler';
$TEXT['LANGUAGE'] = 'Dil';
$TEXT['LENGTH'] = 'Uzunluk';
$TEXT['LEVEL'] = 'Limit';
$TEXT['LICENSE'] = 'Lisans';
$TEXT['LINK'] = 'Link';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix tabanlý';
$TEXT['LIST_OPTIONS'] = 'Liste seçenekleri';
$TEXT['LOGGED_IN'] = 'Giriþ Kaydet';
$TEXT['LOGIN'] = 'Giriþ';
$TEXT['LONG'] = 'Uzun';
$TEXT['LOOP'] = 'Sürekli';
$TEXT['MAIN'] = 'Ana';
$TEXT['MANAGE'] = 'Yönet';
$TEXT['MEDIA_DIRECTORY'] = 'Resim Dizini';
$TEXT['MENU'] = 'Menü';
$TEXT['MENU_TITLE'] = 'Menu Baþlýðý';
$TEXT['MESSAGE'] = 'Mesaj';
$TEXT['MODIFY'] = 'Düzenle';
$TEXT['MODIFY_CONTENT'] = 'Düzeni Deðiþtir';
$TEXT['MODIFY_SETTINGS'] = 'Ayarlarý Deðiþtir';
$TEXT['MODULE_PERMISSIONS'] = 'Modül Ýzinleri';
$TEXT['MOVE_DOWN'] = 'Aþaðý Taþý';
$TEXT['MOVE_UP'] = 'Yukarý Taþý';
$TEXT['MULTIPLE_MENUS'] = 'Çoklu menüler';
$TEXT['MULTISELECT'] = 'Çoklu Seçim';
$TEXT['NAME'] = 'Ýsim';
$TEXT['NEED_CURRENT_PASSWORD'] = 'mevcut parolayla onaylayın';
$TEXT['NEED_TO_LOGIN'] = 'Giriş yapmanız mı gerekiyor?';
$TEXT['NEW_PASSWORD'] = 'Yeni Þifre';
$TEXT['NEW_WINDOW'] = 'Yeni Pencere';
$TEXT['NEXT'] = 'Sonraki';
$TEXT['NEXT_PAGE'] = 'Sonraki Sayfa';
$TEXT['NO'] = 'Hayýr';
$TEXT['NONE'] = 'Yok';
$TEXT['NONE_FOUND'] = 'Hiçbiri bulmadý';
$TEXT['NOT_FOUND'] = 'Bulunamadý';
$TEXT['NOT_INSTALLED'] = 'kurulu değil';
$TEXT['NO_RESULTS'] = 'Bulunamadý';
$TEXT['OF'] = '/';
$TEXT['OLDWBCE'] = '<b style="color:red">WBCE CMS\'nin yeni sürümü var, şuna güncelleyin: </b>';
$TEXT['ON'] = 'Açık';
$TEXT['OPEN'] = 'Aç';
$TEXT['OPTION'] = 'Seçenekler';
$TEXT['OTHERS'] = 'Diðerleri';
$TEXT['OUT_OF'] = 'Dýþarý';
$TEXT['PAGE'] = 'Sayfa';
$TEXT['PAGES_DIRECTORY'] = 'Sayfa Dizini';
$TEXT['PAGES_PERMISSIONS'] = 'Sayfa izinleri';
$TEXT['PAGE_EXTENSION'] = 'Sayfa Uzantýsý';
$TEXT['PAGE_LANGUAGES'] = 'Sayfa Dili';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Sayfa Alt Limiti';
$TEXT['PAGE_SPACER'] = 'Sayfa Boþluðu';
$TEXT['PAGE_TITLE'] = 'Sayfa Baþlýðý';
$TEXT['PAGE_TRASH'] = 'Sayfayý Sil';
$TEXT['PARENT'] = 'Ana Grup';
$TEXT['PASSWORD'] = 'Þifre';
$TEXT['PATH'] = 'Yol';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP Hata Rapor Düzeyi';
$TEXT['PLEASE_LOGIN'] = 'Lütfen giriş yapın';
$TEXT['PLEASE_SELECT'] = 'Lütfen Seçin';
$TEXT['POST'] = 'Mesaj';
$TEXT['POSTS_PER_PAGE'] = 'Sayfa baþýna mesajlar';
$TEXT['POST_FOOTER'] = 'Alt Mesaj';
$TEXT['POST_HEADER'] = 'Üst Mesajý';
$TEXT['PREVIOUS'] = 'Önceki';
$TEXT['PREVIOUS_PAGE'] = 'Önceki Sayfa';
$TEXT['PRIVATE'] = 'Özel';
$TEXT['PUBLIC'] = 'Herkez';
$TEXT['PUBL_END_DATE'] = 'Bitiş tarihi';
$TEXT['PUBL_START_DATE'] = 'Başlangıç tarihi';
$TEXT['READ'] = 'Oku';
$TEXT['READ_MORE'] = 'Oku';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Kayýtlý Kullanýcý';
$TEXT['RELOAD'] = 'Tekrarla';
$TEXT['RELOAD_PAGE'] = 'Sayfayı yeniden yükle';
$TEXT['RENAME'] = 'Yeni isim ver';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Yasak dosya türleri';
$TEXT['REQUIRED'] = 'Gerekli';
$TEXT['REQUIREMENT'] = 'Gereksinim';
$TEXT['RESET'] = 'Sýfýrla';
$TEXT['RESIZE'] = 'Tekrar Boyutlandýr';
$TEXT['RESTORE'] = 'Yedeði yükle';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Tekrarla Yeni Þifre';
$TEXT['RETYPE_PASSWORD'] = 'Þifreyi Tekrarla';
$TEXT['SAME_WINDOW'] = 'Ayný Pencere';
$TEXT['SAVE'] = 'Kayýt et';
$TEXT['SEARCH'] = 'Ara';
$TEXT['SEARCHING'] = 'Arama';
$TEXT['SECTION'] = 'Kýsým';
$TEXT['SECTION_BLOCKS'] = 'Kýsým bloklarý';
$TEXT['SEC_ANCHOR'] = 'Bölüm çapası metni';
$TEXT['SEND_DETAILS'] = 'Detaylarý Gönder';
$TEXT['SERVER_EMAIL'] = 'Sunucu e-postası';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Server Ýþletim Sistemi';
$TEXT['SESSION_IDENTIFIER'] = 'Oturum tanımlayıcısı';
$TEXT['SETTINGS'] = 'Ayarlar';
$TEXT['SHORT'] = 'Kýsa';
$TEXT['SHOW'] = 'Göster';
$TEXT['SHOW_ADVANCED'] = 'Ýleri Seçenekleri Göster';
$TEXT['SIGNUP'] = 'Kayýt Ol';
$TEXT['SIZE'] = 'Boyut';
$TEXT['SMART_LOGIN'] = 'Güvenli Giriþ';
$TEXT['START'] = 'Baþlat';
$TEXT['SUBJECT'] = 'Konu';
$TEXT['SUBMISSION_ID'] = 'Sunuþlar ID';
$TEXT['SUBMITTED'] = 'Gönderildi';
$TEXT['SUCCESS'] = 'Ýþlem Baþarýldý';
$TEXT['SYSTEM_DEFAULT'] = 'Sistem Varsayýlaný';
$TEXT['SYSTEM_PERMISSIONS'] = 'Sistem Ýzinleri';
$TEXT['TABLE_PREFIX'] = 'Table Düzen Adý';
$TEXT['TARGET'] = 'Hedef';
$TEXT['TARGET_FOLDER'] = 'Hedef Dizin';
$TEXT['TEMPLATE'] = 'Kalýp';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Kalýp Ýzinleri';
$TEXT['TEXT'] = 'Yazý';
$TEXT['TEXTAREA'] = 'Metin alanı';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Saat';
$TEXT['TIMEZONE'] = 'Zaman Dilimi';
$TEXT['TIME_FORMAT'] = 'Saat Formatý';
$TEXT['COLOR_MODE_CVD'] = 'Kırmızı-yeşil renk körlüğü';
$TEXT['VISIBILITY_ICONS'] = 'Sayfa ağacı simgeleri';
$TEXT['TITLE'] = 'Baþlýk';
$TEXT['TO'] = 'Kime';
$TEXT['TOP_FRAME'] = 'Üst çerçeve';
$TEXT['TRASH_EMPTIED'] = 'Çöp kutusu boþaltýldý';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Aşağıdaki metin alanında CSS tanımlarını düzenleyin.';
$TEXT['TYPE'] = 'Tip';
$TEXT['UNINSTALL'] = 'Kaldýr';
$TEXT['UNKNOWN'] = 'Bilinmeyen';
$TEXT['UNLIMITED'] = 'Sýnýrsýz';
$TEXT['UP'] = 'Yukarý';
$TEXT['UPGRADE'] = 'Yükseltme';
$TEXT['UPLOAD_FILES'] = 'Dosya Yükle';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Kullanýcý';
$TEXT['USERNAME'] = 'Kullanıcı adı';
$TEXT['USERS_DELETED'] = 'Kullanıcı silinmiş olarak işaretli';
$TEXT['VERIFICATION'] = 'Doğrulama';
$TEXT['VERSION'] = 'Versiyon';
$TEXT['VIEW'] = 'Görünüþ';
$TEXT['VIEW_DETAILS'] = 'Detaylar';
$TEXT['VISIBILITY'] = 'Görünürlük';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Varsayılan gönderen adresi';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Varsayılan gönderen adı';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Aşağıda varsayılan bir “FROM” adresi ve gönderen adı belirtin. <strong>admin@alanadiniz.com</strong> gibi bir adres önerilir. Bazı sağlayıcılar (örn. <em>mail.com</em>), istenmeyen postayı önlemek için <em>name@mail.com</em> gibi bir FROM adresiyle yabancı bir sunucudan gönderilen iletileri reddedebilir.<br /><br />Varsayılan değerler yalnızca WBCE CMS başka değer vermediğinde kullanılır.';
$TEXT['WBMAILER_FUNCTION'] = 'Gönderim yöntemi';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP sunucusu';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP parolası';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP kullanıcı adı';
$TEXT['WEBSITE_DESCRIPTION'] = 'Website Açýklamasý';
$TEXT['WEBSITE_FOOTER'] = 'Website Alt Kýsým';
$TEXT['WEBSITE_HEADER'] = 'Website Üst Kýsým';
$TEXT['WEBSITE_KEYWORDS'] = 'Site anahtar sözcükleri';
$TEXT['WEBSITE_TITLE'] = 'Website Baþlýðý';
$TEXT['WELCOME_BACK'] = 'Hoþgeldiniz';
$TEXT['WIDTH'] = 'Geniþlik';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Yazýlabilir dosya izinleri';
$TEXT['WRITE'] = 'Yaz';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG düzenleyici';
$TEXT['YES'] = 'Evet';
$TEXT['SELECT_ALL'] = 'tümünü seç';
$TEXT['DESELECT_ALL'] = 'seçimi kaldır';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Eklenti gereksinimleri karşılanmıyor';
$HEADING['ADD_CHILD_PAGE'] = 'Alt sayfa ekle';
$HEADING['ADD_GROUP'] = 'Grup Ekle';
$HEADING['ADD_PAGE'] = 'Sayfa Ekle';
$HEADING['ADD_USER'] = 'Kullanýcý Ekle';
$HEADING['ADMINISTRATION_TOOLS'] = 'Administration Araçlarý';
$HEADING['CREATE_FOLDER'] = 'Dizin Yarat';
$HEADING['DEFAULT_SETTINGS'] = 'Varsayýlan Ayarlar';
$HEADING['GENERAL_SETTINGS'] = 'Genel Ayarlar';
$HEADING['INSTALL_LANGUAGE'] = 'Dil Yükle';
$HEADING['INSTALL_MODULE'] = 'Modül Yükle';
$HEADING['INSTALL_TEMPLATE'] = 'Kalýp Yükle';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Dil dosyalarını elle çalıştır';
$HEADING['INVOKE_MODULE_FILES'] = 'Modül dosyalarını elle çalıştır';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Şablon dosyalarını elle çalıştır';
$HEADING['LANGUAGE_DETAILS'] = 'Dil Açýklamasý';
$HEADING['MANAGE_SECTIONS'] = 'Kýsýmlarý Yönet';
$HEADING['MODIFY_GROUP'] = 'Grup Düzenle';
$HEADING['MODIFY_INTRO_PAGE'] = 'Baþlangýç Sayfasýný Düzenle';
$HEADING['MODIFY_PAGE'] = 'Sayfayý Deðiþtir';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Sayfa Ayarlarýný Deðiþtir';
$HEADING['MODIFY_USER'] = 'Kullanýcý Düzenle';
$HEADING['MODULE_DETAILS'] = 'Modül Açýklamasý';
$HEADING['MY_SETTINGS'] = 'Ayarlarým';
$HEADING['SEO_SETTINGS'] = 'SEO ayarları';
$HEADING['SERVER_SETTINGS'] = 'Server Ayarlarý';
$HEADING['TEMPLATE_DETAILS'] = 'Kalýp Açýklamasý';
$HEADING['UNINSTALL_LANGUAGE'] = 'Dil Kaldýr';
$HEADING['UNINSTALL_MODULE'] = 'Modül Kaldýr';
$HEADING['UNINSTALL_TEMPLATE'] = 'Kalýp Kaldýr';
$HEADING['UPLOAD_FILES'] = 'Dosya Yükle';
$HEADING['WBMAILER_SETTINGS'] = 'Posta ayarları';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>DİKKAT:</b> aşağıdaki posta ayarları şu anda <code>[WB_PATH]/include/PHPMailer/config_mail.php</code> dosyasındaki ayarlarla geçersiz kılınıyor.<br />Aşağıdaki ayarları kullanmak için o dosyadaki diziyi kapatmalısınız.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Eklenti bilgileri güncellenirken hata oluştu.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Diller yeniden yüklendi';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'FTP ile yüklenen modüllerde (önerilmez) <code>install</code>, <code>upgrade</code> ve <code>uninstall</code> işlevleri otomatik çalışmaz. Bu modüller düzgün çalışmayabilir veya kaldırılamayabilir.<br /><br />İşlevleri aşağıda elle çalıştırabilirsiniz.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Uyarı: veritabanındaki mevcut modül kayıtları kaybolur. Yalnızca FTP ile yüklenen modüllerde sorun yaşarsanız kullanın.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Modüller yeniden yüklendi';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Daha yeni dosyaların üzerine yaz';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Eklenti kurulumu başarısız. Sisteminiz gereksinimlerini karşılamıyor. Aşağıdaki sorunları giderin.';
$MESSAGE['ADDON_RELOAD'] = 'Veritabanını eklenti dosyalarındaki bilgilerle güncelle (örn. FTP yüklemesinden sonra).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Şablonlar yeniden yüklendi';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Burada bulunmak için yetkiniz yeterli değil';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Paralonuzu 1 saat aralýklarla deðiþtirebilirsiniz.';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Uygunsuz email þifresi, Lütfen Yönetici ile Kontak kurun';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Bu email adresi veritabanýnda bulunamadý';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Bu hesabın parolası buradan sıfırlanamaz. Yöneticiyle iletişime geçin.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Lütfen email adresini girin';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Kullanıcı adınız ve parolanız e-posta adresinize gönderildi';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Gösterilecek etkin içerik yok';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Üzgünüm, bu sayfayý görüntülemeye yetkiniz yok';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Uygunsuz, hedef dizin yazýlamýyor';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Kaldýrýlamýyor';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Sistem modülleri kaldırılamaz!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Kaldýrama: Seçilen dosya, kullanýmdadýr';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> kaldırılamıyor çünkü hâlâ %d sayfada kullanılıyor:',
    'other' => '{{type}} <b>{{type_name}}</b> kaldırılamıyor çünkü hâlâ %d sayfada kullanılıyor:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = '<b>{{name}}</b> şablonu kaldırılamaz çünkü varsayılan şablon!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = '<b>{{name}}</b> şablonu kaldırılamaz çünkü varsayılan yönetim teması!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Yüklediðin dosyanýn izin verilen dosya olmasýna dikkat edin:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Yüklediðin dosyalarýn izin verilen dosya olmasýna dikkat edin:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Lütfen geri dönüp bütün alanlarý doldurunuz';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Modül düzgün kurulmamış!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Yüklenemiyor';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Ol hasta memnun et, bu, bir anda alabilirdi.';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Lütfen daha sonra kontrol edin...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Güvenlik ihlali! Erişim reddedildi!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Baþarýlý bir þekilde kaldýrýldý';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Web sitesi yapım aşamasında';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Bu grupta hâlâ üyeler var.';
$MESSAGE['GROUPS_ADDED'] = 'Grup, baþarýlý bir þekilde ekledi';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Seçtiğiniz grubu silmek istediğinizden emin misiniz? (Sadece kullanıcı/user olmayan gruplar silinebilir!)?';
$MESSAGE['GROUPS_DELETED'] = 'Grup, baþarýlý bir þekilde silindi';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Grup adý boþ';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Bu grup adý zaten var';
$MESSAGE['GROUPS_SAVED'] = 'Grup, baþarýlý bir þekilde kayýt edildi';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Kullanıcı adı veya parola yanlış';
$MESSAGE['LOGIN_BLOCKED'] = 'Çok fazla başarısız giriş denemesi nedeniyle geçici olarak engellendiniz. Lütfen daha sonra deneyin.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Çok fazla giriş denemesi';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Lütfen kullanıcı adı ve parolanızı aşağıya girin';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Lütfen þifre girin';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Lütfen bir kullanıcı adı girin';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Yeni isim ver baþarýsýz';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Dosya, baþarýlý bir þekilde silindi';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Belirtilen klasör yok veya izin verilmiyor.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Girmiþ olduðunuz dizin zaten var';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Dizin yaratma baþarýsýz';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Girmiþ olduðunuz dosya zaten var';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Geçerli klasörde medya bulunamadı';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'The verification number (also known as Captcha) that you entered is incorrect.';
$MESSAGE['PAGES_ADDED'] = 'Sayfa, baþarýlý bir þekilde ekledi';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Lütfen menü baþlýðýný girin';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Lütfen sayfa baþlýðýný girin';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Yaratýrken hatalý giriþ /pages dizini için (Yetersiz yetki)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Silinirken hatalý giriþ /pages dizini için (Yetersiz yetki)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Yenilenen sayfada hata var';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Seçtiðiniz sayfayý silmek istediðinizden eminmisiniz (Bütün alt sayfalar silinecektir)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Sizin bu sayfayý deðiþtirme izininiz yok';
$MESSAGE['PAGES_INTRO_LINK'] = 'Buraya týklayarak Giriþ Sayfasýný Düzenleye Bilirsiniz.';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Dosyaya yazýlamýyor /pages/intro.php (Yetersiz yetki)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Giriþ sayfasý baþarýlý bir þekilde kayýt edildi';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Son deðiþiklik yapan';
$MESSAGE['PAGES_NOT_FOUND'] = 'Sayfa bulunamadý';
$MESSAGE['PAGES_NOT_SAVED'] = 'Kayýt edilen sayfa hatalý';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Bu sayfa veya dosya zaten var.';
$MESSAGE['PAGES_REORDERED'] = 'Baþarýlý biçimde yenilendi';
$MESSAGE['PAGES_SAVED'] = 'Sayfa, baþarýlý bir þekilde kayýt edildi';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Sayfa ayarlarý baþarýlý bir þekilde kayýt edildi';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Bölüm özellikleri kaydedildi';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Girdiðiniz þifre yanlýþ';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Ayrýntýlar, baþarýlý bir þekilde kayýt edildi';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Parolada geçersiz karakterler kullanıldı';
$MESSAGE['PREFERENCES_LOCKED'] = 'Bu hesabın bilgilerini yalnızca yönetici değiştirebilir.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Parola, baþarýlý bir þekilde deðiþtirdi';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Kayıt değiştirilemedi.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Kayıt güncellendi.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Yeni kayıt eklendi.';
$MESSAGE['SESSION_EXPIRED'] = 'Oturumunuzun süresi doldu. Sayfayı yeniden yükleyip giriş yapın; kaydedilmemiş değişiklikler kaybolur.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Oturumunuzun süresi doldu; son işleminiz yapılmadı ve hiçbir şey kaydedilmedi. Sayfayı yeniden yükleyip giriş yapın.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Oturumunuz %s içinde sona erecek. Değişikliklerinizi kaydedin veya oturumu uzatın.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Sayfa çok uzun süre açık kaldı ve güvenlik anahtarının süresi doldu; son işleminiz yapılmadı. Yeniden yükleyip tekrar deneyin.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = '%d kaldı';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d fazla';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Bu değer geçerli değil';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Not Edin: Bu buton bütün deðiþiklikleri ilk haline geri getirir';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Bu alan zorunlu';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = '587 numaralı port STARTTLS, 465 numaralı port SSL/TLS içindir. Uygun şifrelemeyi veya portu seçin.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Bu bir yer tutucu adres (example.com, .test, .invalid …): bu adresle e-posta gönderilemez veya alınamaz.';
$MESSAGE['SETTINGS_SAVED'] = 'Ayarlar baþarýlý bir þekilde kayýt edildi';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Yapılandırma dosyası açılamıyor';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Yapılandırma dosyasına yazılamıyor';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Not: bu yalnızca deneme ortamları için önerilir';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Giriş bilgileriniz...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Bir email adresi girmelisiniz.';
$MESSAGE['START_CURRENT_USER'] = 'Sizin kullandýðýnýz giriþ ismi:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Uyarý! Yükleme dizini halen duruyor!';
$MESSAGE['START_VAR_EXPOSED'] = 'var/ klasörü (günlükler, yedekler, önbellek) web üzerinden okunabiliyor.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess var, ancak web sunucusu onu uygulamıyor.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess yok ve oluşturulamadı — yükleyin veya var/ klasörünü yazılabilir yapın.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'var/ klasörünü web sunucusu yapılandırmasında kapatın:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Sunucu yapılandırmasına erişiminiz yok mu? Bu satırları barındırma sağlayıcınıza gönderin.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Yüklenen SVG, HTML ve XML dosyaları korunmuyor.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Tarayıcıda doğrudan açılan böyle bir dosya sizin haklarınızla betik çalıştırabilir. Web sunucusu media/.htaccess dosyasını uygulamıyor: Content-Security-Policy (sandbox) ve X-Content-Type-Options (nosniff) başlıkları gelmiyor. Bunları web sunucusu yapılandırmasına ekleyin:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Bütünlük denetimi başarısız oldu, yöneticiyle veya WBCE forumuyla iletişime geçin';
$MESSAGE['START_WB_URL_SLASH'] = 'config.php dosyasında WB_URL sonundaki eğik çizgiyi kaldırın!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Hoþgeldiniz WBCE CMS Yönetimine';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Not: şablonu değiştirmek için Ayarlar bölümüne gitmelisiniz';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Posta sunucusu <code>%s</code> adresine deneme e-postasını kabul etti. Gelen kutusunu kontrol edin: yalnızca oraya ulaşan e-posta her şeyin çalıştığını kanıtlar.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = '<code>%s</code> adresine deneme e-postası sunucunun mail işlevine (PHP mail) verildi. Teslim edilip edilmediğini yalnızca gelen kutusu gösterir.';
$MESSAGE['TESTMAIL_REASON'] = 'Neden: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Deneme e-postası %s adresine gönderiliyor';
$MESSAGE['TESTMAIL_FAILURE'] = 'Deneme e-postası <code>%s</code> adresine gönderilemedi.<br />Ayarları kontrol edip tekrar deneyin.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Posta sunucusu yanıt vermiyor. Şifrelemeyi ve portu kontrol edin (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Dosyalar yüklendi';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Dosya php.ini içindeki upload_max_filesize değerini aşıyor';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Dosya HTML formunda belirtilen MAX_FILE_SIZE değerini aşıyor';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Dosya yalnızca kısmen yüklendi';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Hiçbir dosya yüklenmedi';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Geçici klasör eksik';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Dosya diske yazılamadı';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Yükleme bir eklenti tarafından durduruldu';
$MESSAGE['USERS_ADDED'] = 'Kullanýcý, baþarýlý bir þekilde ekledi';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Not Edin: Sen sadece yukarýdaki alanlara deðerleri gir. Eðer bu kullanýcýlarý dile deðiþtirseydin.';
$MESSAGE['USERS_DELETED'] = 'Kullanýcý, baþarýlý bir þekilde silindi';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Girdiðiniz email baþkasý tarafýndan kullanýlýyor';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Girdiðiniz email adresi geçersiz';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Hiçbir grup seçilmedi';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Girdiðiniz þifre bulunamadý';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Girdiðiniz þifre kýsa';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Girilen parola çok uzun (en fazla 72 karakter)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Bu görünen ad başka bir hesap tarafından kullanılıyor';
$MESSAGE['USERS_SAVED'] = 'Kullanýcý, baþarýlý bir þekilde kayýt edildi';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Girdiğiniz kullanıcı adı zaten alınmış';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Girdiğiniz kullanıcı adı çok kısa';
$MESSAGE['INVALID_SESSION_NAME'] = 'Girilen oturum kimliği geçersiz karakterler içeriyor. Yalnızca küçük harf, rakam ve tire kullanılabilir.';


$OVERVIEW['ADMINTOOLS'] = 'WBCE CMS yönetim araçlarına erişin...';
$OVERVIEW['GROUPS'] = 'Kullanýcý Gruplarýnýn Ýzinlerini Düzenleme...';
$OVERVIEW['HELP'] = 'Sorularýnýz? Cevaplarý...';
$OVERVIEW['LANGUAGES'] = 'WBCE CMS Dilleri Düzenleme...';
$OVERVIEW['MEDIA'] = 'Resim Deposundaki Dosyalarý Yönetme...';
$OVERVIEW['MODULES'] = 'WBCE CMS Modüllerini Yönetme...';
$OVERVIEW['PAGES'] = 'Website Sayfalarýný Yönetme...';
$OVERVIEW['PREFERENCES'] = 'Email, Þifre gibi ayarlarý düzenleme... ';
$OVERVIEW['SETTINGS'] = 'WBCE CMS için ayarlarý düzenleme...';
$OVERVIEW['START'] = 'Yönetici Görünümü';
$OVERVIEW['TEMPLATES'] = 'Websitenizdeki Kalýplarý Deðiþtirme Ve Düzenleme...';
$OVERVIEW['USERS'] = 'WBCE CMS kullanýcýlarýný düzenleme...';
$OVERVIEW['VIEW'] = 'Yeni bir pencerede sitenizin öngörünümü...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Algılandı: %s “%s”.';
$SIGNAL['ADDON_STAGED']          = '%s “%s”: yüklendi — kuruluma hazır.';
$SIGNAL['ADDON_UNSTAGED']        = '%s “%s”: kaldırıldı ve bekleme alanına taşındı.';
$SIGNAL['ADDON_DELETED']         = '%s “%s”: kalıcı olarak silindi.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Kalıcı olarak silinemedi: %s “%s” — izinleri kontrol edin.';
$SIGNAL['ADDON_ACTIVATED']       = '%s “%s”: etkinleştirildi.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s “%s”: devre dışı bırakıldı.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s “%s”: arşiv açıldı.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s “%s”: arşiv açılamadı.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'CodeVet engelledi: %s “%s” izin verilmeyen kod içeriyor ve kabul edilmedi.';
$SIGNAL['ADDON_SECURITY_WARNING'] = '%s “%s” için CodeVet uyarısı: işaretlendi ama engellenmedi — kaynak kodu inceleyin.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s “%s”: indirildi.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s “%s”: indirme başarısız.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s “%s”: gereksinim karşılandı.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s “%s”: gereksinim karşılanmadı — kurulum iptal edildi.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s “%s”: kuruldu.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s “%s”: güncellendi.';
$SIGNAL['ADDON_DB_ERROR']        = '%s “%s”: veritabanı hatası.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s “%s”: betik çalıştırıldı.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s “%s”: betik bulunamadı (atlandı).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s “%s”: betik bir hata bildirdi.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s “%s”: diskten kaldırıldı.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s “%s”: diskten yeniden yüklendi.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Kaldırılamıyor: %s “%s” — hâlâ kullanımda.';
$SIGNAL['ADDON_IS_CORE']         = 'Kaldırılamıyor: %s “%s” — sistem bileşeni.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Kaldırılamıyor: %s “%s” — varsayılan olarak ayarlı.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Yazılamıyor: %s “%s” — klasör izinlerini kontrol edin.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s “%s”: zaten güncel sürümde.';
$SIGNAL['ADDON_TYPE_module']      = 'modül';
$SIGNAL['ADDON_TYPE_template']    = 'şablon';
$SIGNAL['ADDON_TYPE_language']    = 'dil';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s “%s”: güncel.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s “%s”: bulunamadı.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s “%s”: info.php eksik veya geçersiz.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = '“%s” yükleme hatası: ayrıntılar aşağıda.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Yükleme hatası: “%s” sunucunun sınırını aşıyor.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Yükleme hatası: “%s” formun sınırını aşıyor.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Yükleme hatası: “%s” yalnızca kısmen yüklendi.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Yükleme hatası: dosya seçilmedi.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Yükleme hatası: sunucunun geçici klasörü yok.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Yükleme hatası: “%s” diske yazılamadı.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Yükleme hatası: bir PHP eklentisi “%s” yüklemesini durdurdu.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Yükleme hatası: “%s” için bilinmeyen hata.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = '`%s` klasörü ve tüm içeriği kaldırıldı.';
$SIGNAL['RM_FILE_OK']                = '`%s` dosyası kaldırıldı.';
$SIGNAL['RM_PATH_NOT_FOUND']         = '`%s` yolu yok.';
$SIGNAL['RM_PATH_NOT_READABLE']      = '`%s` klasörü var ama okunamıyor.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` kaldırılamadı (izin, kilitli dosya veya başka bir hata).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = '`%s` erişimi reddedildi.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = '`%s` klasörü veya içindeki bir dosya kaldırılamadı.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Web sitesinin adı. Bir sayfanın kendi başlığı yoksa tarayıcı sekmesinde ve arama sonuçlarında görünür.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Kendi açıklaması olmayan sayfalar için varsayılan <meta:description>. Arama motorları bunu sıkça sonucun altında gösterir.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Virgülle ayrılmış varsayılan anahtar sözcükler <meta:keywords>. Büyük arama motorları artık neredeyse kullanmıyor.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Şablonun üst kısımda gösterdiği metin veya HTML, örn. slogan. Görünüp görünmeyeceği şablona bağlıdır.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Şablonun alt kısmı için metin veya HTML, örn. telif hakkı veya yasal bilgi bağlantısı. Şablona bağlıdır.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Açıkken silinen sayfalar işaretli olarak ağaçta kalır ve geri yüklenebilir. Kapalıyken silme hemen kalıcıdır.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Alan adı açıldığında ana sayfadan önce ayrı bir giriş sayfası (intro) gösterir. Kapalıyken ziyaretçiler ve arama motorları erişemez.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Her kullanıcı medyada kendi klasörünü alır ve yalnızca onu görür. Yöneticiler her şeyi görür.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Sayfaların ne kadar derine iç içe geçebileceği. 1 ise yalnızca üst düzey sayfalar vardır.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Açıkken her sayfaya ayarlarında bir dil atanabilir.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Sayfalar şablonun menülerinden birine atanabilir, örn. ana veya alt menü. Şablonda birden fazla menü olmalıdır.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Bir sayfaya birden fazla bölüm (modül) eklemeye, kaldırmaya ve sıralamaya izin verir. Kapalıyken sayfa bölümlerini korur.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Bölümler şablonun bir alanına atanabilir, örn. “İçerik” veya “Kenar çubuğu”. Şablonda birden fazla blok olmalıdır.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Açıkken alan adı ilk sayfanın adresine yönlendirir. Kapalıyken ilk sayfa doğrudan alan adında gösterilir.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Ziyaretçiler siteye giriş yapabilir, örn. özel veya yalnızca kayıtlılara açık sayfalar için.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Kendi kaydolanların grubu. “Devre dışı” kaydı kapatır. (Yönetici grubu hiç sunulmaz.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Sitenin giriş formu her çağrıda rastgele alan adları alır. Otomatik denemeleri ve otomatik doldurmayı zorlaştırır. Yönetim girişi etkilenmez.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Kaydettikten sonra geri dönmeden önce iletinin gösterilme süresi (milisaniye). 0 hemen, -1 otomatik yönlendirme yok (geri düğmesi).';
$HINT['SETTINGS_SEARCH']                     = 'Site aramasını kimlerin kullanabileceği. Diğer ayarlar WBCE Search aracındadır.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Sitenin ve yönetimin varsayılan dili. Kullanıcılar tercihlerinde kendi dilini seçebilir.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Tarih ve saatlerin saat dilimi. Kullanıcılar tercihlerinde kendi dilimini seçebilir.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Bu, eski bir sürümden kalan, yaz saati olmayan sabit bir farktır. Gerçek saat diliminizi seçin (örn. Europe/Istanbul).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Kullanıcı kendi biçimini seçmedikçe tarihlerin gösterilişi.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Kullanıcı kendi biçimini seçmedikçe saatlerin gösterilişi.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Web sitesinin şablonu. Tek tek sayfalar başkasını kullanabilir.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Yönetim alanının şablonu.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Metin bölümlerinin düzenleyicisi. “Yok” düz bir HTML alanı gösterir.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Çıktının karakter kodlaması. UTF-8 tüm dilleri kapsar; değiştirmek mevcut içeriği dönüştürmez.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Hangi PHP hata ve uyarılarının sayfada görüneceği. Herkese açık sitede gizlenmelidir (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Oturum çerezinin adı. Yalnızca küçük harf, rakam, alt çizgi ve tire. Değiştirmek herkesin oturumunu kapatır.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Bölüm çapalarının ön eki, örn. “wbce_” “#wbce_12” verir. Boş: çapa yok.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Yeni sayfa adreslerinde boşlukların yerine geçen karakter, örn. “-”: “Hakkımızda bilgi” → “hakkimizda-bilgi”.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Sayfa dosyalarının klasörü, örn. “/pages”. Mevcut sayfalar taşınmaz.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Yüklenen dosyaların klasörü, örn. “/media”. Mevcut dosyalar taşınmaz.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Sayfa dosyalarının uzantısı, genellikle “.php”. Yalnızca yeni sayfalar için geçerlidir.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Web sunucusunun işletim sistemi. Windows\'ta Unix izinleri yoktur, bu yüzden o alanlar gizlenir.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Medyaya yüklenemeyecek uzantılar, virgülle ayrılmış. “ph.*?” gibi kalıplar birkaçını kapsar.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'WBCE\'nin yeni dosyalara verdiği izinler.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'WBCE\'nin yeni klasörlere verdiği izinler.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Tüm sistem e-postalarının göndereni. En iyisi kendi alan adınızda gerçek bir posta kutusu; aksi halde kolayca istenmeyen klasörüne düşer.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Alıcının gönderen olarak gördüğü ad.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '“PHP MAIL” sunucunun mail işlevini kullanır. “SMTP” kendi posta sunucusu üzerinden gönderir ve genellikle daha güvenilir ulaşır.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Posta sunucusunun adresi, örn. “smtp.example.com”.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Posta sunucusunun portu, genellikle 587 (STARTTLS) veya 465 (SSL/TLS); şifreleme seçimi doldurur. Boş: varsayılan.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Posta sunucusuyla bağlantının şifrelemesi. Porta uymalıdır.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Posta sunucusu giriş istiyorsa açın. Neredeyse her zaman öyledir.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Posta sunucusunun kullanıcı adı, genellikle tam e-posta adresi.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Posta sunucusunun parolası. Kayıtlıyı korumak için boş bırakın.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Herkese görünür';
$HINT['VISIBILITY_HIDDEN']                    = 'Tüm menülerden gizli';
$HINT['VISIBILITY_PRIVATE']                   = 'Yalnızca izinle görünür ve erişilebilir';
$HINT['VISIBILITY_REGISTERED']                = 'Menülerde herkese görünür, erişim izin gerektirir';
$HINT['VISIBILITY_NONE']                      = 'Ne görünür ne erişilebilir';
$HINT['COLOR_MODE_CVD']                       = 'Kırmızı-yeşil renk körlüğünde de ayırt edilen renkler kullanır';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Herkes için varsayılan. Her kullanıcı “Bilgilerim” altında kendi simge ve renklerini seçebilir.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Bununla giriş yaparsınız. Yalnızca yönetici değiştirebilir.';
