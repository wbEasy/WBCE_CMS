<?php
/**
 *
 * @category        modules
 * @package         news_img
 * @author          WBCE Community
 * @copyright       2004-2009, Ryan Djurovich
 * @copyright       2009-2010, Website Baker Org. e.V.
 * @copyright       2019-, WBCE Community
 * @link            https://www.wbce.org/
 * @license         http://www.gnu.org/licenses/gpl.html
 * @platform        WBCE
 *
 */

// Modulbeschrijving
$module_description = 'Module voor het maken van nieuwsitems met itemafbeelding en itemgalerij (optioneel).';

// Variabelen voor de backend
$MOD_NEWS_IMG['ACTION'] = "Geselecteerde items";
$MOD_NEWS_IMG['ACTIVATE'] = "activeren";
$MOD_NEWS_IMG['ACTIVATE_POST'] = "activeer bericht";
$MOD_NEWS_IMG['ADD_GROUP'] = 'Groep toevoegen';
$MOD_NEWS_IMG['ADD_POST'] = 'Voeg bericht toe';
$MOD_NEWS_IMG['ADD_TAG'] = 'Tag toevoegen'; 
$MOD_NEWS_IMG['ADVANCED_SETTINGS'] = 'Geavanceerde instellingen'; 
$MOD_NEWS_IMG['ALL'] = "Alle";
$MOD_NEWS_IMG['ASSIGN_GROUP'] = "Groep toewijzen"; 
$MOD_NEWS_IMG['ASSIGN_TAGS'] = "Tags toewijzen"; 
$MOD_NEWS_IMG['CONTINUE'] = "Volgende";
$MOD_NEWS_IMG['CLEAR_PUBLISHED_UNTIL'] = "duidelijke vervaldatum";
$MOD_NEWS_IMG['CLEAR_PUBLISHED_WHEN'] = "publicatiedatum opnieuw instellen";
$MOD_NEWS_IMG['COPY'] = "kopiëren";
$MOD_NEWS_IMG['COPY_WITH_TAGS'] = 'kopie (incl. tags)'; 
$MOD_NEWS_IMG['COPY_POST'] = 'Post kopiëren';
$MOD_NEWS_IMG['CURRENT_SECTION'] = 'Huidige sectie'; 
$MOD_NEWS_IMG['DEACTIVATE'] = "deactiveren";
$MOD_NEWS_IMG['DEACTIVATE_POST'] = "deactiveren bericht";
$MOD_NEWS_IMG['DELETE'] = "verwijderen";
$MOD_NEWS_IMG['DELETE_POST_ASK'] = 'Bericht verwijderen?';
$MOD_NEWS_IMG['DELETE_GROUP_ASK'] = 'Groep verwijderen?';
$MOD_NEWS_IMG['DELETE_TAG_ASK'] = 'Tag verwijderen?';
$MOD_NEWS_IMG['EDITORS'] = 'Teksteditors van een bericht';
$MOD_NEWS_IMG['EDITORS_HINT'] = 'Elk tekstveld kan een eigen editor hebben. Controleer na een wijziging oudere teksten voordat u ze opslaat: een editor kan opmaak weglaten die hij niet kent.';
$MOD_NEWS_IMG['EDITORS_OTHER'] = 'Andere editors';
$MOD_NEWS_IMG['EDITOR_DEFAULT'] = 'Standaardeditor van de website';
$MOD_NEWS_IMG['EXPERT_MODE'] = 'expertmodus'; 
$MOD_NEWS_IMG['EXPIRED_NOTE'] = 'Het bericht wordt niet langer weergegeven in de frontend omdat de vervaldatum is verstreken.';
$MOD_NEWS_IMG['GALLERY_SETTINGS'] = 'Galerij / beeldinstellingen';
$MOD_NEWS_IMG['GALLERYIMAGES'] = 'Galerijafbeeldingen';
$MOD_NEWS_IMG['GENERIC_IMAGE_ERROR'] = 'Problemen met post- en / of galerijafbeelding (en). Controleer de bestandsnaam, bestandsgrootte en bestandsgrootte.';
$MOD_NEWS_IMG['GLOBAL'] = 'Algemene tag'; 
$MOD_NEWS_IMG['GOBACK'] = 'Terug';
$MOD_NEWS_IMG['GROUP'] = 'Groep'; 
$MOD_NEWS_IMG['GROUPS'] = 'Groepen'; 
$MOD_NEWS_IMG['IMPORT_OPTIONS'] = "Instellingen importeren";
$MOD_NEWS_IMG['INFO_GLOBAL'] = "Algemene tags kunnen worden gebruikt in al het nieuws met afbeeldingen."; 
$MOD_NEWS_IMG['LINK'] = 'Link';
$MOD_NEWS_IMG['LIST_THUMBS'] = 'Voorbeeldafbeelding in de berichtenlijst van de backend tonen';
$MOD_NEWS_IMG['LOAD_VALUES'] = "Laad waarden";
$MOD_NEWS_IMG['MANAGE_POSTS'] = "beheer berichten";
$MOD_NEWS_IMG['NO_POSTS_MARKED'] = 'Markeer eerst berichten';
$MOD_NEWS_IMG['POST_ACTIVATED'] = 'Het bericht is nu actief';
$MOD_NEWS_IMG['POST_DEACTIVATED'] = 'Het bericht is nu inactief';
$MOD_NEWS_IMG['MOVE'] = "verplaats";
$MOD_NEWS_IMG['MOVE_WITH_TAGS'] = 'verplaatsen (incl. tags)'; 
$MOD_NEWS_IMG['NEW_POST'] = 'Maak nieuw bericht';
$MOD_NEWS_IMG['NONE'] = "Geen";
$MOD_NEWS_IMG['OPTIONS'] = 'Opties';
$MOD_NEWS_IMG['OR'] = 'of'; 
$MOD_NEWS_IMG['ORDER_CUSTOM'] = 'Eigen volgorde';
$MOD_NEWS_IMG['ORDER_CUSTOM_HINT'] = 'zoals in de berichtenlijst';
$MOD_NEWS_IMG['ORDER_CUSTOM_INFO'] = 'Bij &quot;Eigen volgorde&quot; kunt u de berichten in de lijst sorteren door ze te slepen.';
$MOD_NEWS_IMG['ORDER_OUTDATED'] = 'De volgorde is niet opgeslagen: de lijst is intussen gewijzigd. Ze is nu weer actueel, verplaats de rij nog een keer.';
$MOD_NEWS_IMG['MOVE_ROW'] = 'Verplaatsen: slepen of de pijltjestoetsen omhoog en omlaag';
$MOD_NEWS_IMG['ORDER_START_NEWEST'] = 'Startdatum: nieuwste eerst';
$MOD_NEWS_IMG['ORDER_START_OLDEST'] = 'Startdatum: oudste eerst';
$MOD_NEWS_IMG['ORDER_END_EARLIEST'] = 'Einddatum: vroegste eerst';
$MOD_NEWS_IMG['ORDER_END_LATEST'] = 'Einddatum: laatste eerst';
$MOD_NEWS_IMG['ORDER_EDITED'] = 'Laatst bewerkt: nieuwste eerst';
$MOD_NEWS_IMG['ORDER_CREATED'] = 'Aangemaakt: nieuwste eerst';
$MOD_NEWS_IMG['ORDERBY'] = 'Volgorde door';
$MOD_NEWS_IMG['OVERVIEW_SETTINGS'] = 'Instellingen overzichtspagina';
$MOD_NEWS_IMG['POST_ACTIVE'] = 'Bericht is zichtbaar'; 
$MOD_NEWS_IMG['POST_CONTENT'] = 'Inhoud plaatsen';
$MOD_NEWS_IMG['POST_INACTIVE'] = 'Bericht is niet zichtbaar'; 
$MOD_NEWS_IMG['POST_SETTINGS'] = 'Berichtinstellingen';
$MOD_NEWS_IMG['POSTED_BY'] = 'Geplaatst door'; 
$MOD_NEWS_IMG['POSTS'] = 'Berichten'; 
$MOD_NEWS_IMG['PREVIEWIMAGE'] = 'Voorbeeldafbeelding';
$MOD_NEWS_IMG['README'] = 'Help';
$MOD_NEWS_IMG['SAVEGOBACK'] = 'Opslaan en teruggaan';
$MOD_NEWS_IMG['SETTINGS'] = 'Nieuwsinstellingen';
$MOD_NEWS_IMG['SHOW_SETTINGS_ONLY_ADMINS'] = 'Instellingen kunnen alleen door beheerders worden bekeken/aangepast'; 
$MOD_NEWS_IMG['TAG'] = 'Tag';
$MOD_NEWS_IMG['TAG_COLOR'] = 'Tagkleur'; 
$MOD_NEWS_IMG['TAG_EXISTS'] = 'Tag bestaat'; 
$MOD_NEWS_IMG['TAGS'] = 'Tags';
$MOD_NEWS_IMG['TAGS_INFO'] = 'Om tags te gebruiken, bewerk je een bericht en selecteer je daar de gewenste tags.'; 
$MOD_NEWS_IMG['TO'] = "tot";
$MOD_NEWS_IMG['USE_SECOND_BLOCK'] = 'Gebruik tweede blok'; 
$MOD_NEWS_IMG['USE_SECOND_BLOCK_HINT'] = 'Moet worden ondersteund door de sjabloon'; 
$MOD_NEWS_IMG['VIEW'] = 'Presentatie / weergave'; 
$MOD_NEWS_IMG['VIEW_INFO'] = 'Nadat je de instelling hebt gewijzigd, klik je op Opslaan; de markeringen voor de postloop en de postdetailsweergave worden automatisch aangepast.';

// Afbeeldingsinstellingen
$MOD_NEWS_IMG['CONVERT'] = 'Afbeeldingen omzetten bij uploaden';
$MOD_NEWS_IMG['CONVERT_NONE'] = 'Niet omzetten';
$MOD_NEWS_IMG['CONVERT_TO'] = 'naar';
$MOD_NEWS_IMG['CROP'] = 'Bijsnijden';
$MOD_NEWS_IMG['USE_GALLERY'] = 'Galerij in berichten gebruiken';
$MOD_NEWS_IMG['USE_GALLERY_HINT'] = 'Uitgeschakeld is er in het bericht geen uploadveld voor galerijafbeeldingen en toont de website geen galerij. Al geüploade afbeeldingen blijven bewaard.';
$MOD_NEWS_IMG['GALLERY'] = 'Afbeeldingengalerij';
$MOD_NEWS_IMG['GALLERY_INFO'] = 'Na het veranderen van de galerijinstelling, druk op opslaan; de markeringen voor de afbeeldingslus worden automatisch aangepast.';
$MOD_NEWS_IMG['GALLERY_WARNING'] = "Weet je het zeker? Merk op dat de aangepaste instellingen voor de afbeeldinglusopmaak verloren gaan.";
$MOD_NEWS_IMG['IMAGE_MAX_SIZE'] = 'Grootste bestand bij uploaden';
$MOD_NEWS_IMG['MAX_SIZE_ANY'] = 'Onbeperkt';
$MOD_NEWS_IMG['MAX_SIZE_HINT'] = 'Na het uploaden worden afbeeldingen toch al verkleind tot het ingestelde formaat.';
$MOD_NEWS_IMG['RESIZE_PREVIEW_IMAGE_TO'] = 'Verklein voorbeeldafbeelding naar';
$MOD_NEWS_IMG['MISSING_GD'] = 'Op deze server ontbreekt de PHP-extensie GD: afbeeldingen kunnen niet worden verkleind.';
$MOD_NEWS_IMG['RESIZE_GALLERY_IMAGES_TO'] = 'Het formaat van galerijafbeeldingen aanpassen';
$MOD_NEWS_IMG['TEXT_CROP'] = 'Als de beeldverhouding van het origineel niet overeenkomt met de opgegeven beeldverhouding, wordt de overlap van de langere rand afgesneden.';
$MOD_NEWS_IMG['TEXT_DEFAULTS'] = 'Standaardformaten';
$MOD_NEWS_IMG['TEXT_DEFAULTS_CLICK'] = 'Klik om uit de standaardinstellingen te kiezen';
$MOD_NEWS_IMG['THUMB_SIZE'] = 'Thumbnail grootte';

// Variabelen voor de frontend
$MOD_NEWS_IMG['PAGE_NOT_FOUND'] = 'Pagina niet gevonden';
$MOD_NEWS_IMG['TEXT_AT'] = 'om';
$MOD_NEWS_IMG['TEXT_BACK'] = 'Terug';
$MOD_NEWS_IMG['TEXT_BY'] = 'door';
$MOD_NEWS_IMG['TEXT_LAST_CHANGED'] = 'Laatst vernieuwd';
$MOD_NEWS_IMG['TEXT_NEXT_POST'] = 'Volgend bericht';
$MOD_NEWS_IMG['TEXT_O_CLOCK'] = 'Klok';
$MOD_NEWS_IMG['TEXT_ON'] = 'op';
$MOD_NEWS_IMG['TEXT_POSTED_BY'] = 'Geplaatst door';
$MOD_NEWS_IMG['TEXT_PREV_POST'] = 'Vorige bericht';
$MOD_NEWS_IMG['TEXT_READ_MORE'] = 'Lees verder';
$MOD_NEWS_IMG['TEXT_RESET'] = 'Reset';
$MOD_NEWS_IMG['TO'] = "naar";
$MOD_NEWS_IMG['IMPORT'] = 'importeren';
