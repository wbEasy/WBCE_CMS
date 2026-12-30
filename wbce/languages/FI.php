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
$language_code     = 'FI';
$language_name     = 'Finnish';
$native_name       = 'Suomi';
$language_version  = '3.0.0';
$language_platform = '1.7.0';
$language_author   = 'Jontse';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Käyttäjät';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Lisäosat';
$MENU['ADMINTOOLS'] = 'Admin-Tools';
$MENU['BREADCRUMB'] = 'Olet tässä: ';
$MENU['FORGOT'] = 'Salasana unohtunut';
$MENU['GROUP'] = 'Ryhmä';
$MENU['GROUPS'] = 'Ryhmä';
$MENU['HELP'] = 'Apu';
$MENU['LANGUAGES'] = 'Kielet';
$MENU['LOGIN'] = 'Kirjaudu';
$MENU['LOGOUT'] = 'Kirjaudu ulos';
$MENU['MEDIA'] = 'Tiedostot';
$MENU['MODULES'] = 'Moduulit';
$MENU['PAGES'] = 'Sivut';
$MENU['PREFERENCES'] = 'Omat tiedot';
$MENU['SETTINGS'] = 'Asetukset';
$MENU['START'] = 'Alku';
$MENU['TEMPLATES'] = 'Sivupohjat';
$MENU['USERS'] = 'Käyttäjät';
$MENU['VIEW'] = 'Katsele';


$TEXT['ACTIONS'] = 'Tila';
$TEXT['ACTIVE'] = 'Käytössä';
$TEXT['ADD'] = 'Lisää';
$TEXT['ADDON'] = 'Add-On';
$TEXT['ADD_SECTION'] = 'Asenna osa';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Hallinta';
$TEXT['ADMINISTRATION_TOOL'] = 'Työkalu';
$TEXT['ADMINISTRATORS'] = 'Pääkäyttäjät';
$TEXT['ADVANCED'] = 'Lisäasetukset';
$TEXT['ALLOWED_VIEWERS'] = 'Sallitut katsojat';
$TEXT['ANCHOR'] = 'Ankkuri';
$TEXT['APP_NAME'] = 'Sovelluksen nimi';
$TEXT['ARE_YOU_SURE'] = 'Oletko varma?';
$TEXT['AUTHOR'] = 'Luonut';
$TEXT['BACK'] = 'Paluu';
$TEXT['BACKEND'] = 'Hallinta';
$TEXT['BACKUP'] = 'Varmuuskopioi';
$TEXT['BASIC'] = 'Perus';
$TEXT['BLOCK'] = 'Tekstialue';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Lähetetään testiviestiä…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Tarkista sähköpostiasetukset';
$TEXT['CALENDAR'] = 'Calender';
$TEXT['CANCEL'] = 'Peruuta';
$TEXT['CAP_EDIT_CSS'] = 'Muokkaa CSS:ää';
$TEXT['CHANGE'] = 'Muuta';
$TEXT['CHANGES'] = 'Muutokset';
$TEXT['CHANGE_SETTINGS'] = 'Muuta asetuksia';
$TEXT['CHARACTERS'] = 'Merkit';
$TEXT['CHARSET'] = 'Merkistö';
$TEXT['CLOSE'] = 'Sulje';
$TEXT['CODE'] = 'Koodi';
$TEXT['CODE_SNIPPET'] = 'Koodinpätkä';
$TEXT['COLLAPSE'] = 'Kutista';
$TEXT['COMMENT'] = 'Kommentti';
$TEXT['COMMENTS'] = 'Kommentit';
$TEXT['CREATE_FOLDER'] = 'Luo kansio';
$TEXT['CURRENT'] = 'Nykyinen';
$TEXT['CURRENT_PAGE'] = 'Nykyinen sivu';
$TEXT['CURRENT_PASSWORD'] = 'Vanha salasana';
$TEXT['CUSTOM'] = 'Asiakas';
$TEXT['DATABASE'] = 'Tietokanta';
$TEXT['DATE'] = 'Päiväys';
$TEXT['DATE_FORMAT'] = 'Päiväyksen muoto';
$TEXT['DEFAULT'] = 'Nykyinen';
$TEXT['DEFAULT_CHARSET'] = 'Oletusmerkrkistö';
$TEXT['DELETE'] = 'Poista';
$TEXT['DELETED'] = 'Poistettu';
$TEXT['DELETE_DATE'] = 'Poistopäivä';
$TEXT['DESCRIPTION'] = 'Kuvaus';
$TEXT['DESIGNED_FOR'] = 'Suunniteltu';
$TEXT['DIRECTORIES'] = 'Kansiot';
$TEXT['DISABLED'] = 'Poistettu käytöstä';
$TEXT['DISPLAY_NAME'] = 'Nimi';
$TEXT['EMAIL'] = 'Sähköposti';
$TEXT['ENABLED'] = 'Salli';
$TEXT['END'] = 'Loppu';
$TEXT['ERROR'] = 'Virhe';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Käytä järjestelmän oletusta (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Piilota kaikki virheet ja ilmoitukset (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Näytä kaikki virheet ja ilmoitukset (kehitys)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Näytä virheet, piilota ilmoitukset';
$TEXT['EXECUTE'] = 'Suorita';
$TEXT['EXPAND'] = 'Laajenna';
$TEXT['EXTEND_SESSION'] = 'Jatka istuntoa';
$TEXT['EXTENSION'] = 'Lisäosa';
$TEXT['FIELD'] = 'Kenttä';
$TEXT['FILE'] = 'Tiedosto';
$TEXT['FILENAME'] = 'Tiedostonimi';
$TEXT['FILES'] = 'Tiedostot';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Tiedosto-oikeudet';
$TEXT['FOLDER'] = 'Kansio';
$TEXT['FOOTER'] = 'Alatunniste';
$TEXT['FORGOTTEN_DETAILS'] = 'Salasana unohtunut?';
$TEXT['FORGOT_DETAILS'] = 'Peruuta tiedot?';
$TEXT['FROM'] = 'Mistä';
$TEXT['FRONTEND'] = 'Johdanto';
$TEXT['FUNCTION'] = 'Toiminto';
$TEXT['GO_TO_NEW_PAGE'] = 'Siirry uudelle sivulle';
$TEXT['GROUP'] = 'Ryhmä';
$TEXT['HEADER'] = 'Ylätunniste';
$TEXT['HEADING'] = 'Otsikko';
$TEXT['HEADING_ADD_USER'] = 'Lisää käyttäjä';
$TEXT['HEADING_MODIFY_USER'] = 'Muokkaa käyttäjää';
$TEXT['HEADING_CSS_FILE'] = 'Nykyinen moduulitiedosto: ';
$TEXT['HEIGHT'] = 'Korkeus';
$TEXT['HIDDEN'] = 'Piilotettu';
$TEXT['HIDE'] = 'Piilota';
$TEXT['HIDE_ADVANCED'] = 'Piilota lisäasetukset';
$TEXT['HOME'] = 'Koti';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Kotisivun uudelleen ohjaus';
$TEXT['HOME_FOLDER'] = 'Henkilökohtainen kansio';
$TEXT['HOME_FOLDERS'] = 'Henkilökohtaiset kansiot';
$TEXT['HOST'] = 'Palvelin';
$TEXT['IMAGE'] = 'Kuva';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Asentaaksesi tai päivittääksesi kielen kopioi kielitiedosto (esimerkiksi DE.php) ja lipun SVG-tiedosto (esimerkiksi DE.svg) /languages-kansioon <strong>FTP:llä</strong>. Napsauta sitten uudelleenlatauspainiketta.';
$TEXT['INLINE'] = 'Peräkkäin';
$TEXT['INSTALL'] = 'Asenna';
$TEXT['INSTALLATION'] = 'Asentaminen';
$TEXT['INSTALLATION_URL'] = 'Asennus URL';
$TEXT['INSTALLED'] = 'Asennettu';
$TEXT['INTRO'] = 'Esisivu';
$TEXT['INTRO_PAGE'] = 'Esisivu';
$TEXT['KEYWORDS'] = 'Avainsanat';
$TEXT['LANGUAGE'] = 'Kieli';
$TEXT['LENGTH'] = 'Pituus';
$TEXT['LEVEL'] = 'Taso';
$TEXT['LICENSE'] = 'Lisenssi';
$TEXT['LINK'] = 'Linkki';
$TEXT['LINUX_UNIX_BASED'] = 'Linux/Unix';
$TEXT['LIST_OPTIONS'] = 'Listan tyyppi';
$TEXT['LOGGED_IN'] = 'Kirjautunut';
$TEXT['LOGIN'] = 'Kirjaudu';
$TEXT['LONG'] = 'Lisää';
$TEXT['LOOP'] = 'Silmukka';
$TEXT['MAIN'] = 'Pää';
$TEXT['MANAGE'] = 'Hallinnoi';
$TEXT['MEDIA_DIRECTORY'] = 'Tiedostokansio';
$TEXT['MENU'] = 'Valikko';
$TEXT['MENU_TITLE'] = 'Valikkoteksti';
$TEXT['MESSAGE'] = 'Viesti';
$TEXT['MODIFY'] = 'Muokkaa';
$TEXT['MODIFY_CONTENT'] = 'Muokkaa sisältöät';
$TEXT['MODIFY_SETTINGS'] = 'Muuta asetuksia';
$TEXT['MODULE_PERMISSIONS'] = 'Moduulien hallinta';
$TEXT['MOVE_DOWN'] = 'Aiirrä alas';
$TEXT['MOVE_UP'] = 'Siirrä ylös';
$TEXT['MULTIPLE_MENUS'] = 'Monivalikko';
$TEXT['MULTISELECT'] = 'Monivalinta';
$TEXT['NAME'] = 'Nimi';
$TEXT['NEED_CURRENT_PASSWORD'] = 'vahvista nykyisellä salasanalla';
$TEXT['NEED_TO_LOGIN'] = 'Kirjautuminen vaadittu';
$TEXT['NEW_PASSWORD'] = 'Uusi salasana';
$TEXT['NEW_WINDOW'] = 'Uuteen ikkunaan';
$TEXT['NEXT'] = 'Seuraava';
$TEXT['NEXT_PAGE'] = 'Seuraava sivu';
$TEXT['NO'] = 'Ei';
$TEXT['NONE'] = 'Ei mikään';
$TEXT['NONE_FOUND'] = 'Ei löytynyt';
$TEXT['NOT_FOUND'] = 'Ei löytynyt';
$TEXT['NOT_INSTALLED'] = 'ei asennettu';
$TEXT['NO_RESULTS'] = 'Ei löytynyt';
$TEXT['OF'] = '/';
$TEXT['OLDWBCE'] = '<b style="color:red">WBCE CMS:n uusi versio on saatavilla, päivitä versioon </b>';
$TEXT['ON'] = 'Päällä';
$TEXT['OPEN'] = 'Avaa';
$TEXT['OPTION'] = 'Lisäasteus';
$TEXT['OTHERS'] = 'Muut';
$TEXT['OUT_OF'] = '/';
$TEXT['PAGE'] = 'Sivu';
$TEXT['PAGES_DIRECTORY'] = 'Sivukansio';
$TEXT['PAGES_PERMISSIONS'] = 'Sivujen oikeudet';
$TEXT['PAGE_EXTENSION'] = 'Sivun tarkennin';
$TEXT['PAGE_LANGUAGES'] = 'Sivun kieli';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Tasoja enintään';
$TEXT['PAGE_SPACER'] = 'Sivujen erotin ';
$TEXT['PAGE_TITLE'] = 'Sivun otsikko';
$TEXT['PAGE_TRASH'] = 'Roskakori';
$TEXT['PARENT'] = 'Isäntä';
$TEXT['PASSWORD'] = 'Salasana';
$TEXT['PATH'] = 'Polku';
$TEXT['PHP_ERROR_LEVEL'] = 'PHP:n virheraportointitapa';
$TEXT['PLEASE_LOGIN'] = 'Kirjaudu sisään';
$TEXT['PLEASE_SELECT'] = 'Valitset';
$TEXT['POST'] = 'Liite';
$TEXT['POSTS_PER_PAGE'] = 'Osaa sivulla';
$TEXT['POST_FOOTER'] = 'Lisäalaviite';
$TEXT['POST_HEADER'] = 'Alaotsikko';
$TEXT['PREVIOUS'] = 'Edellinen';
$TEXT['PREVIOUS_PAGE'] = 'Edellinen sivu';
$TEXT['PRIVATE'] = 'Yksityinen';
$TEXT['PUBLIC'] = 'Julkinen';
$TEXT['PUBL_END_DATE'] = 'Julkaisun poistopäivä';
$TEXT['PUBL_START_DATE'] = 'Julkaisupäivä';
$TEXT['READ'] = 'Lue';
$TEXT['READ_MORE'] = 'Lue lisää..';
$TEXT['REDIRECT_AFTER'] = 'Redirect after';
$TEXT['REGISTERED'] = 'Rekisteröitynyt';
$TEXT['RELOAD'] = 'Lataa uudelleen';
$TEXT['RELOAD_PAGE'] = 'Lataa sivu uudelleen';
$TEXT['RENAME'] = 'Nimeä uudelleen';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Kielletyt tiedostotyypit';
$TEXT['REQUIRED'] = 'Pakollinen';
$TEXT['REQUIREMENT'] = 'Vaatimus';
$TEXT['RESET'] = 'Peruuta';
$TEXT['RESIZE'] = 'Muuta kokoa';
$TEXT['RESTORE'] = 'Palauta';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Kirjoita uudelleen';
$TEXT['RETYPE_PASSWORD'] = 'Kirjoita uudeleen';
$TEXT['SAME_WINDOW'] = 'Nykyiseen ikkunaan';
$TEXT['SAVE'] = 'Talleta';
$TEXT['SEARCH'] = 'Etsi';
$TEXT['SEARCHING'] = 'Etsii..';
$TEXT['SECTION'] = 'Osa';
$TEXT['SECTION_BLOCKS'] = 'Osa';
$TEXT['SEC_ANCHOR'] = 'Osioankkurin teksti';
$TEXT['SEND_DETAILS'] = 'Lähetä tiedot';
$TEXT['SERVER_EMAIL'] = 'Palvelimen sähköposti';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Palvelimen käyttöjärjestelmä';
$TEXT['SESSION_IDENTIFIER'] = 'Tunniste';
$TEXT['SETTINGS'] = 'Asetukset';
$TEXT['SHORT'] = 'Lyhyesti';
$TEXT['SHOW'] = 'Näytä';
$TEXT['SHOW_ADVANCED'] = 'Näytä lisäasetukset';
$TEXT['SIGNUP'] = 'Rekisteröityminen';
$TEXT['SIZE'] = 'Koko';
$TEXT['SMART_LOGIN'] = 'Kirjautuminen';
$TEXT['START'] = 'Alku';
$TEXT['SUBJECT'] = 'Aihe';
$TEXT['SUBMISSION_ID'] = 'Alasivun ID';
$TEXT['SUBMITTED'] = 'Siirretty alisivuksi';
$TEXT['SUCCESS'] = 'Onnistui';
$TEXT['SYSTEM_DEFAULT'] = 'Oletus';
$TEXT['SYSTEM_PERMISSIONS'] = 'Oikeudet';
$TEXT['TABLE_PREFIX'] = 'Taulukon ominaisuudet';
$TEXT['TARGET'] = 'Kohde';
$TEXT['TARGET_FOLDER'] = 'Kohdekansio';
$TEXT['TEMPLATE'] = 'Sivupohja';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Sivupohjat';
$TEXT['TEXT'] = 'Teksti';
$TEXT['TEXTAREA'] = 'Tekstialue';
$TEXT['THEME'] = 'Backend-Theme';
$TEXT['TIME'] = 'Aika';
$TEXT['TIMEZONE'] = 'Aikavyöhyke';
$TEXT['TIME_FORMAT'] = 'Ajan muoto ';
$TEXT['COLOR_MODE_CVD'] = 'Puna-vihersokeus';
$TEXT['VISIBILITY_ICONS'] = 'Sivupuun kuvakkeet';
$TEXT['TITLE'] = 'Otsikko';
$TEXT['TO'] = 'Minne';
$TEXT['TOP_FRAME'] = 'Frameset sprengen';
$TEXT['TRASH_EMPTIED'] = 'Tyhjennetty';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Muokkaa CSS-määrityksiä alla olevassa tekstikentässä.';
$TEXT['TYPE'] = 'Tyyppi';
$TEXT['UNINSTALL'] = 'Poista';
$TEXT['UNKNOWN'] = 'Tuntematon';
$TEXT['UNLIMITED'] = 'Rajaton';
$TEXT['UP'] = 'Ylös';
$TEXT['UPGRADE'] = 'Päivitys';
$TEXT['UPLOAD_FILES'] = 'Lataa palvelimelle';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Käyttäjä';
$TEXT['USERNAME'] = 'Käyttäjätunnus';
$TEXT['USERS_DELETED'] = 'Käyttäjä on merkitty poistetuksi';
$TEXT['VERIFICATION'] = 'Varmistus';
$TEXT['VERSION'] = 'Versio';
$TEXT['VIEW'] = 'Katsele';
$TEXT['VIEW_DETAILS'] = 'Näytä tiedot';
$TEXT['VISIBILITY'] = 'Näkyvyys';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Oletuslähettäjä';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Oletuslähettäjän nimi';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Anna alla oletusarvoinen ”FROM”-osoite ja lähettäjän nimi. Suositeltu osoite: <strong>admin@omadomain.fi</strong>. Jotkin palveluntarjoajat (esim. <em>mail.com</em>) voivat roskapostin torjumiseksi hylätä viestit, joiden FROM-osoite kuten <em>name@mail.com</em> lähetetään vieraan palvelimen kautta.<br /><br />Oletuksia käytetään vain, jos WBCE CMS ei määritä muita.';
$TEXT['WBMAILER_FUNCTION'] = 'Lähetystapa';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'SMTP Authentification';
$TEXT['WBMAILER_SMTP_HOST'] = 'SMTP-palvelin';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'SMTP-salasana';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'SMTP-käyttäjätunnus';
$TEXT['WEBSITE_DESCRIPTION'] = 'Sivuston kuvaus';
$TEXT['WEBSITE_FOOTER'] = 'Alatunniste';
$TEXT['WEBSITE_HEADER'] = 'Johdanto';
$TEXT['WEBSITE_KEYWORDS'] = 'Sivusaton avainsanat';
$TEXT['WEBSITE_TITLE'] = 'Sivuston otsikko';
$TEXT['WELCOME_BACK'] = 'Näkemiin';
$TEXT['WIDTH'] = 'Leveys';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Kirjoitusoikeudet';
$TEXT['WRITE'] = 'Kirjoita';
$TEXT['WYSIWYG_EDITOR'] = 'WYSIWYG muokkain';
$TEXT['YES'] = 'Kyllä';
$TEXT['SELECT_ALL'] = 'valitse kaikki';
$TEXT['DESELECT_ALL'] = 'poista valinnat';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Lisäosan vaatimukset eivät täyty';
$HEADING['ADD_CHILD_PAGE'] = 'Lisää alasivu';
$HEADING['ADD_GROUP'] = 'Lisää ryhmä';
$HEADING['ADD_PAGE'] = 'Lisää sivu';
$HEADING['ADD_USER'] = 'Lisää käyttäjä';
$HEADING['ADMINISTRATION_TOOLS'] = 'Työkalut';
$HEADING['CREATE_FOLDER'] = 'Luo kansio';
$HEADING['DEFAULT_SETTINGS'] = 'Oletusasetukset';
$HEADING['GENERAL_SETTINGS'] = 'Asetukset';
$HEADING['INSTALL_LANGUAGE'] = 'Asenna kieli';
$HEADING['INSTALL_MODULE'] = 'Asenna moduuli';
$HEADING['INSTALL_TEMPLATE'] = 'Asenna sivupohja';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Suorita kielitiedostot käsin';
$HEADING['INVOKE_MODULE_FILES'] = 'Suorita moduulitiedostot käsin';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Suorita sivupohjatiedostot käsin';
$HEADING['LANGUAGE_DETAILS'] = 'Kielen tiedot';
$HEADING['MANAGE_SECTIONS'] = 'Muokkaa osia';
$HEADING['MODIFY_GROUP'] = 'Muokkaa ryhmää';
$HEADING['MODIFY_INTRO_PAGE'] = 'Muokkaa esisivua';
$HEADING['MODIFY_PAGE'] = 'Muokkaa sivua';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Muuta sivun asetuksia';
$HEADING['MODIFY_USER'] = 'Muokkaa käyttäjää';
$HEADING['MODULE_DETAILS'] = 'Moduulin tietoja';
$HEADING['MY_SETTINGS'] = 'Omat tiedot';
$HEADING['SEO_SETTINGS'] = 'SEO-asetukset';
$HEADING['SERVER_SETTINGS'] = 'Palvelimen asetukset';
$HEADING['TEMPLATE_DETAILS'] = 'Sivupohjan info';
$HEADING['UNINSTALL_LANGUAGE'] = 'Poista kieli';
$HEADING['UNINSTALL_MODULE'] = 'Poista moduuli';
$HEADING['UNINSTALL_TEMPLATE'] = 'Poista sivupohja';
$HEADING['UPLOAD_FILES'] = 'Lataa palvelimelle';
$HEADING['WBMAILER_SETTINGS'] = 'Postiasetukset';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>HUOMAA:</b> alla olevat postiasetukset ohitetaan tällä hetkellä tiedoston <code>[WB_PATH]/include/PHPMailer/config_mail.php</code> asetuksilla.<br />Jotta alla olevia asetuksia voisi käyttää, taulukko on poistettava käytöstä kyseisessä tiedostossa.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Virhe lisäosan tietojen päivityksessä.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Kielet ladattu uudelleen';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'FTP:llä ladatuissa moduuleissa (ei suositella) toimintoja <code>install</code>, <code>upgrade</code> ja <code>uninstall</code> ei suoriteta automaattisesti. Tällaiset moduulit eivät ehkä toimi tai poistu kunnolla.<br /><br />Voit suorittaa toiminnot käsin alla.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Varoitus: olemassa olevat moduulimerkinnät katoavat tietokannasta. Käytä vain, jos FTP:llä ladatuissa moduuleissa on ongelmia.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Moduulit ladattu uudelleen';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Korvaa uudemmat tiedostot';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'Lisäosan asennus epäonnistui. Järjestelmäsi ei täytä sen vaatimuksia. Korjaa alla luetellut ongelmat.';
$MESSAGE['ADDON_RELOAD'] = 'Päivitä tietokanta lisäosatiedostojen tiedoilla (esim. FTP-latauksen jälkeen).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Sivupohjat ladattu uudelleen';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Oikeutesi eivät riitä...';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Salasanan vaiho vain kerran tunnissa!';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Salasanan postitus ei onnistu, ota yhteyttä pääkäyttäjään';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'Virheellinen sähköpostiosoite';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Tämän tilin salasanaa ei voi palauttaa täällä. Ota yhteyttä ylläpitäjään.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Anna sähköpostiosoite';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Käyttäjätunnus ja salasana on lähetetty sähköpostiisi';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Ei näytettävää aktiivista sisältöä';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Oikeutesi eivät riitä...';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Kohdekansioon ei voi kirjoittaa';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Ei voi poistaa';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Järjestelmämoduuleja ei voi poistaa!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Tiedosto käytössä, tiedostoa ei voi poistaa';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> ei voi poistaa, koska se on yhä käytössä %d sivulla:',
    'other' => '{{type}} <b>{{type_name}}</b> ei voi poistaa, koska se on yhä käytössä %d sivulla:',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Sivupohjaa <b>{{name}}</b> ei voi poistaa, koska se on oletuspohja!';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Sivupohjaa <b>{{name}}</b> ei voi poistaa, koska se on hallinnan oletusteema!';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Tiedostotyypin tulee olla jokin seuraavista:';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Tiedostotyypin tulee olla jjokin seuraavista:';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Palaa ja täytä kaikki kentät';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Moduulia ei ole asennettu oikein!';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Ei ole asennettu';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Hetkinen...';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Tervetuloa myöhemmin...';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Turvallisuusrikkomus! Pääsy estetty!';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Poistettu';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Verkkosivusto on työn alla';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Tässä ryhmässä on yhä jäseniä.';
$MESSAGE['GROUPS_ADDED'] = 'Ryhmän lisäys onnistui';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Haluatko poistaa ryhmän ja kakki sen käyttäjät?';
$MESSAGE['GROUPS_DELETED'] = 'Ryhmä poistettu';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Ryhmän nimi puuttuu';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Ryhmän nimi varattu';
$MESSAGE['GROUPS_SAVED'] = 'Rymä talletettu';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Väärä käyttäjätunnus tai salasana';
$MESSAGE['LOGIN_BLOCKED'] = 'Sinut on estetty tilapäisesti liian monen epäonnistuneen kirjautumisyrityksen vuoksi. Yritä myöhemmin uudelleen.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Liian monta kirjautumisyritystä';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Anna käyttäjätunnus ja salasana alle';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Salasana';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Anna käyttäjätunnus';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Ei voinut uudelleen nimetä';
$MESSAGE['MEDIA_DELETED_FILE'] = ' Tiedosto pistettu';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Annettua kansiota ei ole tai se ei ole sallittu.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Saman niminen kansio olemassa';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Kansiota ei voi luoda';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Saman niminen tiedosto olemassa';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Tiedostokansio tyhjä';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'The verification number (also known as Captcha) that you entered is incorrect.';
$MESSAGE['PAGES_ADDED'] = 'Sivu lisätty';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Kirjoita valikkon tule teksti';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Kirjoita sivun nimi';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Käyttöoiketesi eivät riitä';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Oikeutesi eivät riitä';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Sivujen järjestely ei onnistu';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Poistetaanko sivu ja sen alisivut?';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Oikeutesi eivät riitä';
$MESSAGE['PAGES_INTRO_LINK'] = 'Muuta esisivua';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Ei voi kirjoittaa /pages/intro.php (oikeutesi eivät riitä)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Esisivu tallennettu';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Päivittänyt';
$MESSAGE['PAGES_NOT_FOUND'] = 'Sivua ei löydy';
$MESSAGE['PAGES_NOT_SAVED'] = 'Tannennusvirhe!';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Otsikko käytössä';
$MESSAGE['PAGES_REORDERED'] = 'Sivut järjestelty uudelleen';
$MESSAGE['PAGES_SAVED'] = 'Sivu tallennettu';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Sivun asetukset tallennettu';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Asetukset tallennettu';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Nykyinen salasana väärä';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Tiedot tallennettu';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Salasanassa on virheellisiä merkkejä';
$MESSAGE['PREFERENCES_LOCKED'] = 'Tämän tilin tietoja voi muuttaa vain ylläpitäjä.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Salasanan vaiho onnistui';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'Tietuetta ei voitu muuttaa.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'Tietue päivitettiin.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Uusi tietue lisättiin.';
$MESSAGE['SESSION_EXPIRED'] = 'Istuntosi on vanhentunut. Lataa sivu uudelleen ja kirjaudu sisään – tallentamattomat muutokset menetetään.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Istuntosi on vanhentunut – viimeistä toimintoa ei suoritettu eikä mitään tallennettu. Lataa sivu uudelleen ja kirjaudu sisään.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Istuntosi vanhenee %s kuluttua. Tallenna muutokset tai jatka istuntoa.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Sivu on ollut auki liian kauan ja sen turva-avain on vanhentunut – viimeistä toimintoa ei suoritettu. Lataa sivu ja yritä uudelleen.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = '%d jäljellä';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d liikaa';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Arvo ei kelpaa';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Klikattaessa häviävät kaikki tallettamattomat muutokset';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Kenttä on pakollinen';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Portti 587 kuuluu STARTTLS:lle, portti 465 SSL/TLS:lle. Valitse vastaava salaus tai portti.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Tämä on paikanvaraaja-osoite (example.com, .test, .invalid …): siitä ei voi lähettää eikä siihen vastaanottaa sähköpostia.';
$MESSAGE['SETTINGS_SAVED'] = 'Asetusten talletus onnitui';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Konfigurointitiedostoa ei voi vavata';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Konfiguraation kirjoitus ei onnistu';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Susitellaan ainoastaan testitarkoituksiin';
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
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Kirjautumistietosi...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'Anna sähköpostiosoite';
$MESSAGE['START_CURRENT_USER'] = 'Olet kirjautunut nimellä:';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Poista asennuskansio!';
$MESSAGE['START_VAR_EXPOSED'] = 'Kansio var/ (lokit, varmuuskopiot, välimuisti) on luettavissa verkon kautta.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess on olemassa, mutta verkkopalvelin ei käytä sitä.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess puuttuu eikä sitä voitu luoda — lataa se tai tee var/ kirjoitettavaksi.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Sulje var/ verkkopalvelimen asetuksissa:';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Etkö pääse palvelimen asetuksiin? Lähetä nämä rivit palveluntarjoajallesi.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Ladattuja SVG-, HTML- ja XML-tiedostoja ei ole suojattu.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Suoraan selaimessa avattu tällainen tiedosto voi suorittaa komentosarjan oikeuksillasi. Verkkopalvelin ei käytä media/.htaccess-tiedostoa: otsakkeet Content-Security-Policy (sandbox) ja X-Content-Type-Options (nosniff) eivät välity. Lisää ne palvelimen asetuksiin:';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'Eheystarkistus epäonnistui, ota yhteyttä ylläpitäjään tai WBCE-foorumiin';
$MESSAGE['START_WB_URL_SLASH'] = 'Poista WB_URL-arvon lopusta kauttaviiva tiedostossa config.php!';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Tervetuloa sivuston hallintaan';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Sivupohjan voi vaihtaa asetukset-kohdasta';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Postipalvelin hyväksyi testiviestin osoitteeseen <code>%s</code>. Tarkista postilaatikko: vain perille tullut viesti osoittaa, että kaikki toimii.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'Testiviesti osoitteeseen <code>%s</code> annettiin palvelimen mail-toiminnolle (PHP mail). Vain postilaatikko näyttää, toimitetaanko se.';
$MESSAGE['TESTMAIL_REASON'] = 'Syy: %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'Testiviesti lähetetään osoitteeseen %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'Testiviestiä ei voitu lähettää osoitteeseen <code>%s</code>.<br />Tarkista asetukset ja yritä uudelleen.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Postipalvelin ei vastaa. Tarkista salaus ja portti (STARTTLS: 587, SSL/TLS: 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Tiedostot ladattiin';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Tiedosto ylittää php.ini:n upload_max_filesize-arvon';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Tiedosto ylittää HTML-lomakkeen MAX_FILE_SIZE-arvon';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Tiedosto ladattiin vain osittain';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Tiedostoa ei ladattu';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Väliaikaiskansio puuttuu';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Tiedoston kirjoitus levylle epäonnistui';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Laajennus keskeytti latauksen';
$MESSAGE['USERS_ADDED'] = 'Lisätty';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Jos haluat vaihtaa salasanan, täytä vain ko kentät';
$MESSAGE['USERS_DELETED'] = 'Poistettu';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'Sähköpostiosoite käytössä!';
$MESSAGE['USERS_INVALID_EMAIL'] = 'Virheellinen sähköpostiosoite';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Valitse ryhmä!';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Salasanat eivät täsmää';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Salasana liian lyhyt';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Salasana on liian pitkä (enintään 72 merkkiä)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Toinen tili käyttää jo tätä näyttönimeä';
$MESSAGE['USERS_SAVED'] = 'Talletettu';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'Käyttäjätunnus on jo käytössä';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'Käyttäjätunnus on liian lyhyt';
$MESSAGE['INVALID_SESSION_NAME'] = 'Istuntotunnus sisältää virheellisiä merkkejä. Vain pienet kirjaimet, numerot ja yhdysmerkki sallitaan.';


$OVERVIEW['ADMINTOOLS'] = 'Avaa WBCE CMS:n hallintatyökalut...';
$OVERVIEW['GROUPS'] = 'käyttäjäryhmät...';
$OVERVIEW['HELP'] = 'Kysymykset, vastaukset...';
$OVERVIEW['LANGUAGES'] = 'Muuta kieli...';
$OVERVIEW['MEDIA'] = 'Tiedostojen hallinta...';
$OVERVIEW['MODULES'] = 'Moduulien hallinta...';
$OVERVIEW['PAGES'] = 'Sivujen hallinta...';
$OVERVIEW['PREFERENCES'] = 'Sähköpostiosoite, salsana... ';
$OVERVIEW['SETTINGS'] = 'WBCE CMS asetukset...';
$OVERVIEW['START'] = 'Pääkäyttäjätila';
$OVERVIEW['TEMPLATES'] = 'Muuta sivupohjaa...';
$OVERVIEW['USERS'] = 'Käyttäjähallinta...';
$OVERVIEW['VIEW'] = 'Tarkastele sivuja...';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = 'Havaittu: %s ”%s”.';
$SIGNAL['ADDON_STAGED']          = '%s ”%s”: ladattu — valmis asennettavaksi.';
$SIGNAL['ADDON_UNSTAGED']        = '%s ”%s”: poistettu asennuksesta ja siirretty odotusalueelle.';
$SIGNAL['ADDON_DELETED']         = '%s ”%s”: poistettu pysyvästi.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Pysyvä poisto epäonnistui: %s ”%s” — tarkista oikeudet.';
$SIGNAL['ADDON_ACTIVATED']       = '%s ”%s”: otettu käyttöön.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s ”%s”: poistettu käytöstä.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s ”%s”: arkisto purettu.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s ”%s”: purku epäonnistui.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'CodeVet esti: %s ”%s” sisältää kiellettyä koodia eikä sitä otettu vastaan.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'CodeVet-huomautus: %s ”%s”: merkitty mutta ei estetty — tarkista lähdekoodi.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s ”%s”: ladattu verkosta.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s ”%s”: lataus epäonnistui.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s ”%s”: vaatimus täyttyy.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s ”%s”: vaatimus ei täyty — asennus keskeytettiin.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s ”%s”: asennettu.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s ”%s”: päivitetty.';
$SIGNAL['ADDON_DB_ERROR']        = '%s ”%s”: tietokantavirhe.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s ”%s”: komentosarja suoritettu.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s ”%s”: komentosarjaa ei löytynyt (ohitettu).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s ”%s”: komentosarja ilmoitti virheestä.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s ”%s”: poistettu levyltä.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s ”%s”: ladattu uudelleen levyltä.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Ei voi poistaa: %s ”%s” — on yhä käytössä.';
$SIGNAL['ADDON_IS_CORE']         = 'Ei voi poistaa: %s ”%s” — järjestelmän osa.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Ei voi poistaa: %s ”%s” — on valittu oletukseksi.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Ei voi kirjoittaa: %s ”%s” — tarkista kansion oikeudet.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s ”%s”: on jo nykyisessä versiossa.';
$SIGNAL['ADDON_TYPE_module']      = 'moduuli';
$SIGNAL['ADDON_TYPE_template']    = 'sivupohja';
$SIGNAL['ADDON_TYPE_language']    = 'kieli';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s ”%s”: ajan tasalla.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s ”%s”: ei löytynyt.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s ”%s”: info.php puuttuu tai on virheellinen.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Latausvirhe ”%s”: katso tiedot alla.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Latausvirhe: ”%s” ylittää palvelimen kokorajan.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Latausvirhe: ”%s” ylittää lomakkeen kokorajan.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Latausvirhe: ”%s” ladattiin vain osittain.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Latausvirhe: tiedostoa ei valittu.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Latausvirhe: palvelimen väliaikaiskansio puuttuu.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Latausvirhe: ”%s” ei voitu kirjoittaa levylle.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Latausvirhe: PHP-laajennus keskeytti tiedoston ”%s” latauksen.';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Latausvirhe: tuntematon virhe tiedostossa ”%s”.';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Kansio `%s` sisältöineen poistettiin.';
$SIGNAL['RM_FILE_OK']                = 'Tiedosto `%s` poistettiin.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Polkua `%s` ei ole.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Kansio `%s` on olemassa mutta sitä ei voi lukea.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = '`%s` ei voitu poistaa (oikeudet, lukittu tiedosto tai muu virhe).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Pääsy estetty: `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Kansiota `%s` tai jotain sen tiedostoa ei voitu poistaa.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Sivuston nimi. Näkyy selaimen välilehdessä ja hakutuloksissa, kun sivulla ei ole omaa otsikkoa.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = 'Oletus-<meta:description> sivuille, joilla ei ole omaa. Hakukoneet näyttävät sen usein tuloksen alla.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Oletusavainsanat <meta:keywords> pilkuilla erotettuina. Suuret hakukoneet tuskin enää käyttävät niitä.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Teksti tai HTML, jonka sivupohja näyttää yläosassa, esim. iskulause. Näkyminen riippuu sivupohjasta.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Teksti tai HTML sivupohjan alatunnisteeseen, esim. tekijänoikeus tai linkki oikeudellisiin tietoihin. Riippuu sivupohjasta.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Kun käytössä, poistetut sivut jäävät sivupuuhun merkittyinä ja ne voi palauttaa. Muuten poisto on heti lopullinen.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Näyttää ensin erillisen aloitussivun (intro) verkkotunnusta avattaessa. Kun pois käytöstä, kävijät ja hakukoneet eivät pääse sille.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Jokainen käyttäjä saa oman kansion mediaan ja näkee vain sen. Ylläpitäjät näkevät kaiken.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Kuinka syvälle sivuja voi sisäkkäistää. Arvolla 1 on vain ylimmän tason sivuja.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Kun käytössä, jokaiselle sivulle voi antaa kielen sen asetuksissa.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Sivut voi liittää johonkin sivupohjan valikoista, esim. pää- tai alavalikkoon. Sivupohjassa on oltava useampi valikko.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Sallii useiden osioiden (moduulien) lisäämisen, poistamisen ja järjestämisen. Muuten sivu säilyttää osionsa.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Osiot voi liittää sivupohjan alueeseen, esim. ”Sisältö” tai ”Sivupalkki”. Sivupohjassa on oltava useampi lohko.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Kun käytössä, verkkotunnus ohjaa ensimmäisen sivun osoitteeseen. Muuten ensimmäinen sivu näkyy suoraan verkkotunnuksessa.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Kävijät voivat kirjautua sivustolle, esim. yksityisille tai vain rekisteröityneille näkyville sivuille.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Ryhmä, johon itse rekisteröityneet lisätään. ”Pois käytöstä” estää rekisteröitymisen. (Ylläpitäjäryhmää ei tarjota.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Sivuston kirjautumislomake saa satunnaiset kenttänimet joka kerralla. Tämä vaikeuttaa automaattisia yrityksiä ja täyttöä. Hallinnan kirjautumiseen ei vaikuta.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Kuinka kauan viesti näkyy tallennuksen jälkeen ennen paluuta, millisekunteina. 0 heti, -1 ei automaattista siirtymää (takaisin-painike).';
$HINT['SETTINGS_SEARCH']                     = 'Kuka saa käyttää sivuston hakua. Muut asetukset ovat WBCE Search -työkalussa.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'Sivuston ja hallinnan oletuskieli. Käyttäjät voivat valita oman asetuksissaan.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Päivämäärien ja kellonaikojen aikavyöhyke. Käyttäjät voivat valita oman asetuksissaan.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Tämä on kiinteä siirtymä vanhasta versiosta ilman kesäaikaa. Valitse todellinen aikavyöhyke (esim. Europe/Helsinki).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Päivämäärien muoto, kun käyttäjä ei ole valinnut omaa.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Kellonaikojen muoto, kun käyttäjä ei ole valinnut omaa.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Sivuston sivupohja. Yksittäiset sivut voivat käyttää toista.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Hallinta-alueen sivupohja.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'Tekstiosioiden muokkain. ”Ei mitään” näyttää tavallisen HTML-kentän.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'Tulosteen merkistö. UTF-8 kattaa kaikki kielet; vaihto ei muunna olemassa olevaa sisältöä.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Mitkä PHP-virheet ja -varoitukset näkyvät sivulla. Julkisella sivustolla ne tulisi piilottaa (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Istuntoevästeen nimi. Vain pienet kirjaimet, numerot, alaviiva ja yhdysmerkki. Muutos kirjaa kaikki ulos.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Osioankkurien etuliite, esim. ”wbce_” antaa ”#wbce_12”. Tyhjä: ei ankkureita.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Tämä merkki korvaa välilyönnit uusien sivujen osoitteissa, esim. ”-”.';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Sivutiedostojen kansio, esim. ”/pages”. Olemassa olevia sivuja ei siirretä.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Ladattujen tiedostojen kansio, esim. ”/media”. Olemassa olevia tiedostoja ei siirretä.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'Sivutiedostojen pääte, yleensä ”.php”. Koskee vain uusia sivuja.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Verkkopalvelimen käyttöjärjestelmä. Windowsissa ei ole Unix-oikeuksia, joten kentät piilotetaan.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Päätteet, joita ei saa ladata mediaan, pilkuilla erotettuina. Kuviot kuten ”ph.*?” kattavat useita.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Oikeudet, jotka WBCE antaa uusille tiedostoille.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Oikeudet, jotka WBCE antaa uusille kansioille.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Kaikkien järjestelmäviestien lähettäjä. Mieluiten oikea postilaatikko omalla verkkotunnuksella, muuten viestit päätyvät helposti roskapostiin.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Nimi, jonka vastaanottaja näkee lähettäjänä.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '”PHP MAIL” käyttää palvelimen mail-toimintoa. ”SMTP” lähettää oman postipalvelimen kautta ja menee yleensä varmemmin perille.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'Postipalvelimen osoite, esim. ”smtp.example.com”.';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Postipalvelimen portti, yleensä 587 (STARTTLS) tai 465 (SSL/TLS); salauksen valinta täyttää sen. Tyhjä: oletus.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Yhteyden salaus postipalvelimeen. On vastattava porttia.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'Ota käyttöön, jos postipalvelin vaatii kirjautumisen. Näin on lähes aina.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Postipalvelimen käyttäjänimi, yleensä koko sähköpostiosoite.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Postipalvelimen salasana. Jätä tyhjäksi säilyttääksesi tallennetun.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Näkyy kaikille';
$HINT['VISIBILITY_HIDDEN']                    = 'Piilotettu kaikista valikoista';
$HINT['VISIBILITY_PRIVATE']                   = 'Näkyvä ja käytettävä vain oikeudella';
$HINT['VISIBILITY_REGISTERED']                = 'Näkyy valikoissa kaikille, pääsy vaatii oikeuden';
$HINT['VISIBILITY_NONE']                      = 'Ei näkyvä eikä käytettävä';
$HINT['COLOR_MODE_CVD']                       = 'Käyttää värejä, jotka erottuvat myös puna-vihersokeudessa';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'Oletus kaikille. Jokainen voi valita omat kuvakkeet ja värit kohdassa ”Omat tiedot”.';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Kirjaudut sillä. Vain ylläpitäjä voi muuttaa sen.';
