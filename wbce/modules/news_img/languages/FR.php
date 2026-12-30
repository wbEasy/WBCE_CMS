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

// Description du module
$module_description = "Module de création de nouvelles avec une image et une galerie d'articles (facultatif).";

// Variables pour le backend
$MOD_NEWS_IMG['ACTION'] = "Entrées sélectionnées";
$MOD_NEWS_IMG['ACTIVATE'] = "activer";
$MOD_NEWS_IMG['ACTIVATE_POST'] = "activer le post";
$MOD_NEWS_IMG['ADD_GROUP'] = 'Ajouter un groupe';
$MOD_NEWS_IMG['ADD_POST'] = 'Ajouter un message';
$MOD_NEWS_IMG['ADD_TAG'] = 'Ajouter un mot clé';
$MOD_NEWS_IMG['ADVANCED_SETTINGS'] = 'Paramètres avancés';
$MOD_NEWS_IMG['ALL'] = "Tous";
$MOD_NEWS_IMG['ASSIGN_GROUP'] = "Attribuer un groupe";
$MOD_NEWS_IMG['ASSIGN_TAGS'] = "Attribuer des balises"; 
$MOD_NEWS_IMG['CLEAR_PUBLISHED_UNTIL'] = "effacer la date d'expiration" ;
$MOD_NEWS_IMG['CLEAR_PUBLISHED_WHEN'] = "réinitialiser la date de publication";
$MOD_NEWS_IMG['CONTINUE'] = "Suivant";
$MOD_NEWS_IMG['COPY'] = "copier";
$MOD_NEWS_IMG['COPY_WITH_TAGS'] = 'copie (y compris les balises)';
$MOD_NEWS_IMG['COPY_POST'] = 'Copier le message';
$MOD_NEWS_IMG['CURRENT_SECTION'] = 'Section actuelle';
$MOD_NEWS_IMG['DEACTIVATE'] = "désactiver";
$MOD_NEWS_IMG['DEACTIVATE_POST'] = "désactiver le post";
$MOD_NEWS_IMG['DELETE'] = "effacer";
$MOD_NEWS_IMG['DELETE_POST_ASK'] = 'Supprimer l’article ?';
$MOD_NEWS_IMG['DELETE_GROUP_ASK'] = 'Supprimer le groupe ?';
$MOD_NEWS_IMG['DELETE_TAG_ASK'] = 'Supprimer la balise ?';
$MOD_NEWS_IMG['EDITORS'] = 'Éditeurs de texte de l’article';
$MOD_NEWS_IMG['EDITORS_HINT'] = 'Chaque champ de texte peut avoir son propre éditeur. Après un changement, vérifiez les anciens textes avant de les enregistrer : un éditeur peut supprimer une mise en forme qu’il ne connaît pas.';
$MOD_NEWS_IMG['EDITORS_OTHER'] = 'Autres éditeurs';
$MOD_NEWS_IMG['EDITOR_DEFAULT'] = 'Éditeur par défaut du site';
$MOD_NEWS_IMG['EXPERT_MODE'] = 'mode expert';
$MOD_NEWS_IMG['EXPIRED_NOTE'] = "La publication n'est plus affichée dans le front-end car la date d'expiration est dépassée.";
$MOD_NEWS_IMG['GALLERY_SETTINGS'] = "Paramètres de la galerie / de l'image";
$MOD_NEWS_IMG['GALLERYIMAGES'] = 'Images de la galerie';
$MOD_NEWS_IMG['GENERIC_IMAGE_ERROR'] = 'Problèmes avec les images de publication et / ou de galerie. Veuillez vérifier le nom du fichier, le type de fichier et la taille du fichier.';
$MOD_NEWS_IMG['GLOBAL'] = 'Mot clé global';
$MOD_NEWS_IMG['GOBACK'] = 'Retour';
$MOD_NEWS_IMG['GROUP'] = 'Groupe';
$MOD_NEWS_IMG['GROUPS'] = 'Groupes';
$MOD_NEWS_IMG['IMPORT_OPTIONS'] = "Importer les paramètres";
$MOD_NEWS_IMG['INFO_GLOBAL'] = "Les mots clés globaux s'appliquent à toutes les sections.";
$MOD_NEWS_IMG['LINK'] = 'Lien';
$MOD_NEWS_IMG['LIST_THUMBS'] = 'Afficher l’image d’aperçu dans la liste des articles du backend';
$MOD_NEWS_IMG['LOAD_VALUES'] = "Charger les valeurs";
$MOD_NEWS_IMG['MANAGE_POSTS'] = "G&eaucte;rer les post";
$MOD_NEWS_IMG['NO_POSTS_MARKED'] = 'Veuillez d\'abord cocher des articles';
$MOD_NEWS_IMG['POST_ACTIVATED'] = 'L\'article est maintenant actif';
$MOD_NEWS_IMG['POST_DEACTIVATED'] = 'L\'article est maintenant inactif';
$MOD_NEWS_IMG['MOVE'] = "déplacer";
$MOD_NEWS_IMG['MOVE_WITH_TAGS'] = 'déplacer (y compris les balises)';
$MOD_NEWS_IMG['NEW_POST'] = 'Créer un nouveau message';
$MOD_NEWS_IMG['NONE'] = "Aucun";
$MOD_NEWS_IMG['OPTIONS'] = 'Options';
$MOD_NEWS_IMG['OR'] = 'or';
$MOD_NEWS_IMG['ORDER_CUSTOM'] = 'Ordre personnalisé';
$MOD_NEWS_IMG['ORDER_CUSTOM_HINT'] = 'comme dans la liste des articles';
$MOD_NEWS_IMG['ORDER_CUSTOM_INFO'] = 'Avec &quot;Ordre personnalisé&quot;, les articles peuvent être triés dans la liste par glisser-déposer.';
$MOD_NEWS_IMG['ORDER_OUTDATED'] = 'L’ordre n’a pas été enregistré : la liste a changé entre-temps. Elle est de nouveau à jour, veuillez déplacer la ligne encore une fois.';
$MOD_NEWS_IMG['MOVE_ROW'] = 'Déplacer : faire glisser ou utiliser les flèches haut et bas';
$MOD_NEWS_IMG['ORDER_START_NEWEST'] = 'Date de début : les plus récentes en premier';
$MOD_NEWS_IMG['ORDER_START_OLDEST'] = 'Date de début : les plus anciennes en premier';
$MOD_NEWS_IMG['ORDER_END_EARLIEST'] = 'Date de fin : les plus proches en premier';
$MOD_NEWS_IMG['ORDER_END_LATEST'] = 'Date de fin : les plus lointaines en premier';
$MOD_NEWS_IMG['ORDER_EDITED'] = 'Dernière modification : les plus récentes en premier';
$MOD_NEWS_IMG['ORDER_CREATED'] = 'Création : les plus récentes en premier';
$MOD_NEWS_IMG['ORDERBY'] = 'Trier par';
$MOD_NEWS_IMG['OVERVIEW_SETTINGS'] = 'Paramètres de la page de présentation';
$MOD_NEWS_IMG['POST_ACTIVE'] = 'La publication est visible';
$MOD_NEWS_IMG['POST_CONTENT'] = 'Publier du contenu';
$MOD_NEWS_IMG['POST_INACTIVE'] = "La publication n'est pas visible";
$MOD_NEWS_IMG['POST_SETTINGS'] = 'Paramètres postaux';
$MOD_NEWS_IMG['POSTED_BY'] = 'Publié par';
$MOD_NEWS_IMG['POSTS'] = 'Messages';
$MOD_NEWS_IMG['PREVIEWIMAGE'] = "Aperçu de l'image";
$MOD_NEWS_IMG['README'] = 'Aide';
$MOD_NEWS_IMG['SAVEGOBACK'] = 'Sauvegarder et revenir en arrière';
$MOD_NEWS_IMG['SETTINGS'] = 'Paramètres de News';
$MOD_NEWS_IMG['SHOW_SETTINGS_ONLY_ADMINS'] = 'Paramètres seulement pour administrateurs';
$MOD_NEWS_IMG['TAG'] = 'Balise'; 
$MOD_NEWS_IMG['TAG_COLOR'] = 'Couleur de balise';
$MOD_NEWS_IMG['TAG_EXISTS'] = 'Balise existe'; 
$MOD_NEWS_IMG['TAGS'] = 'Balises'; 
$MOD_NEWS_IMG['TAGS_INFO'] = 'Pour utiliser des mots clés, modifiez une publication et sélectionnez les mots clés souhaités.';
$MOD_NEWS_IMG['TO'] = "à";
$MOD_NEWS_IMG['USE_SECOND_BLOCK'] = 'Utiliser le deuxième bloc';
$MOD_NEWS_IMG['USE_SECOND_BLOCK_HINT'] = 'Doit être pris en charge par le modèle';
$MOD_NEWS_IMG['VIEW'] = 'Présentation / Vue';
$MOD_NEWS_IMG['VIEW_INFO'] = 'After changing the setting, hit save; the markups for post loop and post details view will be adjusted automatically.'; //

// parametres d'image
$MOD_NEWS_IMG['CONVERT'] = 'Conversion des images à l’envoi';
$MOD_NEWS_IMG['CONVERT_NONE'] = 'Aucune conversion';
$MOD_NEWS_IMG['CONVERT_TO'] = 'en';
$MOD_NEWS_IMG['CROP'] = 'Recadrage';
$MOD_NEWS_IMG['USE_GALLERY'] = 'Utiliser une galerie dans les articles';
$MOD_NEWS_IMG['USE_GALLERY_HINT'] = 'Si désactivé, les articles n’ont pas de zone d’envoi pour les images de galerie et le site n’affiche aucune galerie. Les images déjà envoyées sont conservées.';
$MOD_NEWS_IMG['GALLERY'] = "Galerie d'images";
$MOD_NEWS_IMG['GALLERY_INFO'] = 'Après avoir modifié les paramètres de la galerie, cliquez sur enregistrer; le balisage de la boucle image sera ajusté automatiquement.';
$MOD_NEWS_IMG['GALLERY_WARNING'] = "Êtes-vous sûr? Notez que les paramètres personnalisés pour le balisage de la boucle d'image seront perdus.";
$MOD_NEWS_IMG['IMAGE_MAX_SIZE'] = 'Fichier le plus grand à l’envoi';
$MOD_NEWS_IMG['MAX_SIZE_ANY'] = 'Illimité';
$MOD_NEWS_IMG['MAX_SIZE_HINT'] = 'Après l’envoi, les images sont de toute façon réduites à la taille réglée.';
$MOD_NEWS_IMG['RESIZE_PREVIEW_IMAGE_TO'] = "Redimensionner l'image d'aperçu en";
$MOD_NEWS_IMG['MISSING_GD'] = 'L’extension PHP GD est absente de ce serveur : les images ne peuvent pas être redimensionnées.';
$MOD_NEWS_IMG['RESIZE_GALLERY_IMAGES_TO'] = 'Redimensionner les images de la galerie en';
$MOD_NEWS_IMG['TEXT_CROP'] = "Si le rapport de format de l'original ne correspond pas au rapport de format spécifié, le chevauchement du bord le plus long sera supprimé.";
$MOD_NEWS_IMG['TEXT_DEFAULTS'] = 'Tailles par défaut';
$MOD_NEWS_IMG['TEXT_DEFAULTS_CLICK'] = 'Cliquez pour choisir parmi les paramètres par défaut';
$MOD_NEWS_IMG['THUMB_SIZE'] = 'Taille de la vignette';

// Variables pour le frontend
$MOD_NEWS_IMG['PAGE_NOT_FOUND'] = 'Page non trouvée';
$MOD_NEWS_IMG['TEXT_AT'] = 'à';
$MOD_NEWS_IMG['TEXT_BACK'] = 'Retour';
$MOD_NEWS_IMG['TEXT_BY'] = 'Par';
$MOD_NEWS_IMG['TEXT_LAST_CHANGED'] = 'Dernière modification';
$MOD_NEWS_IMG['TEXT_NEXT_POST'] = 'Próximo post';
$MOD_NEWS_IMG['TEXT_O_CLOCK'] = 'horas';
$MOD_NEWS_IMG['TEXT_ON'] = 'à';
$MOD_NEWS_IMG['TEXT_POSTED_BY'] = 'Publié par';
$MOD_NEWS_IMG['TEXT_PREV_POST'] = 'En savoir plus';
$MOD_NEWS_IMG['TEXT_READ_MORE'] = 'Consulte mais informação';
$MOD_NEWS_IMG['TEXT_RESET'] = 'Redefinir';
$MOD_NEWS_IMG['TO'] = 'para';
$MOD_NEWS_IMG['IMPORT'] = 'importer';
