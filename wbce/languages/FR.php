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
$language_code     = 'FR';
$language_name     = 'French';
$native_name       = 'Français';
$language_version  = '4.0.0';
$language_platform = '1.7.0';
$language_author   = 'Marin Susac';
$language_license  = 'GNU/GPL 2';


$MENU['ACCESS'] = 'Accès';
$MENU['ADDON'] = 'Add-on';
$MENU['ADDONS'] = 'Extensions';
$MENU['ADMINTOOLS'] = 'Outils d&apos;administration';
$MENU['BREADCRUMB'] = 'Vous êtes ici : ';
$MENU['FORGOT'] = 'Retrouver vos identifiants de connexion';
$MENU['GROUP'] = 'Groupe';
$MENU['GROUPS'] = 'Groupes';
$MENU['HELP'] = 'Aide';
$MENU['LANGUAGES'] = 'Langues';
$MENU['LOGIN'] = 'Connexion';
$MENU['LOGOUT'] = 'Déconnexion';
$MENU['MEDIA'] = 'Media';
$MENU['MODULES'] = 'Modules';
$MENU['PAGES'] = 'Contenu';
$MENU['PREFERENCES'] = 'Préférences';
$MENU['SETTINGS'] = 'Réglages';
$MENU['START'] = 'Accueil';
$MENU['TEMPLATES'] = 'Thèmes';
$MENU['USERS'] = 'Utilisateurs';
$MENU['VIEW'] = 'Voir le site';


$TEXT['ACTIONS'] = 'Actions';
$TEXT['ACTIVE'] = 'Actif';
$TEXT['ADD'] = 'Ajouter';
$TEXT['ADDON'] = 'Extension';
$TEXT['ADD_SECTION'] = 'Ajouter une rubrique';
$TEXT['ADMIN'] = 'Admin';
$TEXT['ADMINISTRATION'] = 'Administration';
$TEXT['ADMINISTRATION_TOOL'] = 'Outils d&apos;administration';
$TEXT['ADMINISTRATORS'] = 'Administrateurs';
$TEXT['ADVANCED'] = 'Avancé';
$TEXT['ALLOWED_VIEWERS'] = 'Visiteurs autorisés';
$TEXT['ANCHOR'] = 'Ancre';
$TEXT['APP_NAME'] = 'Nom de l&apos;application';
$TEXT['ARE_YOU_SURE'] = 'Etes-vous sûr ?';
$TEXT['AUTHOR'] = 'Auteur';
$TEXT['BACK'] = 'Retour';
$TEXT['BACKEND'] = 'Backend';
$TEXT['BACKUP'] = 'Sauvegarde';
$TEXT['BASIC'] = 'Classique';
$TEXT['BLOCK'] = 'Bloc';
$TEXT['BUTTON_SENDING_TESTMAIL'] = 'Envoi de l\'e-mail de test…';
$TEXT['BUTTON_SEND_TESTMAIL'] = 'Vérifier la configuration e-mail';
$TEXT['CALENDAR'] = 'Calendrier';
$TEXT['CANCEL'] = 'Annuler';
$TEXT['CAP_EDIT_CSS'] = 'Editer la feuille CSS';
$TEXT['CHANGE'] = 'Changer';
$TEXT['CHANGES'] = 'Modifications';
$TEXT['CHANGE_SETTINGS'] = 'Modifier les réglages';
$TEXT['CHARACTERS'] = 'Caractères';
$TEXT['CHARSET'] = 'Encodage';
$TEXT['CLOSE'] = 'Fermer';
$TEXT['CODE'] = 'Code';
$TEXT['CODE_SNIPPET'] = 'Extrait de code';
$TEXT['COLLAPSE'] = 'Contracter';
$TEXT['COMMENT'] = 'Commentaire';
$TEXT['COMMENTS'] = 'Commentaires';
$TEXT['CREATE_FOLDER'] = 'Créer un dossier';
$TEXT['CURRENT'] = 'Courant';
$TEXT['CURRENT_PAGE'] = 'Page courante';
$TEXT['CURRENT_PASSWORD'] = 'Mot de passe actuel';
$TEXT['CUSTOM'] = 'Adapter';
$TEXT['DATABASE'] = 'Base de données';
$TEXT['DATE'] = 'Date';
$TEXT['DATE_FORMAT'] = 'Format de la date';
$TEXT['DEFAULT'] = 'Défaut';
$TEXT['DEFAULT_CHARSET'] = 'Encodage par défaut';
$TEXT['DELETE'] = 'Supprimer';
$TEXT['DELETED'] = 'Supprimé';
$TEXT['DELETE_DATE'] = 'Date de suppression';
$TEXT['DESCRIPTION'] = 'Description';
$TEXT['DESIGNED_FOR'] = 'Créé par';
$TEXT['DIRECTORIES'] = 'Répertoires';
$TEXT['DISABLED'] = 'Désactivé';
$TEXT['DISPLAY_NAME'] = 'Afficher le nom';
$TEXT['EMAIL'] = 'E-mail';
$TEXT['ENABLED'] = 'Activé';
$TEXT['END'] = 'Fin';
$TEXT['ERROR'] = 'Erreur';
$TEXT['ERR_USE_SYSTEM_DEFAULT'] = 'Utiliser la valeur du système (php.ini)';
$TEXT['ERR_HIDE_ERRORS_NOTICES'] = 'Masquer toutes les erreurs et notifications (WWW)';
$TEXT['ERR_SHOW_ERRORS_NOTICES'] = 'Afficher toutes les erreurs et notifications (développement)';
$TEXT['ERR_SHOW_ERRORS_HIDE_NOTICES'] = 'Afficher les erreurs, masquer les notifications';
$TEXT['EXECUTE'] = 'Executer';
$TEXT['EXPAND'] = 'Déployer';
$TEXT['EXTEND_SESSION'] = 'Prolonger la session';
$TEXT['EXTENSION'] = 'Extension';
$TEXT['FIELD'] = 'Champ';
$TEXT['FILE'] = 'Fichier';
$TEXT['FILENAME'] = 'Nom du fichier';
$TEXT['FILES'] = 'Fichiers';
$TEXT['FILESYSTEM_PERMISSIONS'] = 'Permissions des fichiers système';
$TEXT['FOLDER'] = 'Dossier';
$TEXT['FOOTER'] = 'Pied de page';
$TEXT['FORGOTTEN_DETAILS'] = 'Identifiants oubliés ?';
$TEXT['FORGOT_DETAILS'] = 'Identifiants oubliés ?';
$TEXT['FROM'] = 'de';
$TEXT['FRONTEND'] = 'Page d&apos;accueil';
$TEXT['FUNCTION'] = 'Fonction';
$TEXT['GO_TO_NEW_PAGE'] = 'Aller à la nouvelle page';
$TEXT['GROUP'] = 'Groupe';
$TEXT['HEADER'] = 'Entête';
$TEXT['HEADING'] = 'Haut de page';
$TEXT['HEADING_ADD_USER'] = 'Ajouter un utilisateur';
$TEXT['HEADING_MODIFY_USER'] = 'Modifier l\'utilisateur';
$TEXT['HEADING_CSS_FILE'] = 'Feuille css actuelle : ';
$TEXT['HEIGHT'] = 'Hauteur';
$TEXT['HIDDEN'] = 'Caché';
$TEXT['HIDE'] = 'Cacher';
$TEXT['HIDE_ADVANCED'] = 'Cacher les options avancées';
$TEXT['HOME'] = 'Accueil';
$TEXT['HOMEPAGE_REDIRECTION'] = 'Redirection de la page d&apos;accueil';
$TEXT['HOME_FOLDER'] = 'Dossier personnel';
$TEXT['HOME_FOLDERS'] = 'Dossiers personnels';
$TEXT['HOST'] = 'Hôte';
$TEXT['IMAGE'] = 'Image';
$TEXT['INFO_INSTALL_LANGUAGE'] = 'Pour installer ou mettre à jour une langue, copiez le fichier de langue (par exemple DE.php) et le drapeau SVG (par exemple DE.svg) dans le dossier /languages <strong>par FTP</strong>. Cliquez ensuite sur le bouton de rechargement.';
$TEXT['INLINE'] = 'En ligne';
$TEXT['INSTALL'] = 'Installer';
$TEXT['INSTALLATION'] = 'Installation';
$TEXT['INSTALLATION_URL'] = 'Adresse d&apos;installation (URL)';
$TEXT['INSTALLED'] = 'installé';
$TEXT['INTRO'] = 'Introduction';
$TEXT['INTRO_PAGE'] = 'Page d&apos;introduction';
$TEXT['KEYWORDS'] = 'Mots clés';
$TEXT['LANGUAGE'] = 'Langue';
$TEXT['LENGTH'] = 'Longueur';
$TEXT['LEVEL'] = 'Niveau';
$TEXT['LICENSE'] = 'Licence';
$TEXT['LINK'] = 'Lien';
$TEXT['LINUX_UNIX_BASED'] = 'Basé sur linux/unix';
$TEXT['LIST_OPTIONS'] = 'Liste des options';
$TEXT['LOGGED_IN'] = 'Connecté';
$TEXT['LOGIN'] = 'Connexion';
$TEXT['LONG'] = 'Long';
$TEXT['LOOP'] = 'Boucle';
$TEXT['MAIN'] = 'Principal';
$TEXT['MANAGE'] = 'Gérer';
$TEXT['MEDIA_DIRECTORY'] = 'Répertoire des fichiers media';
$TEXT['MENU'] = 'Menu';
$TEXT['MENU_TITLE'] = 'Titre du menu';
$TEXT['MESSAGE'] = 'Message';
$TEXT['MODIFY'] = 'Modifier';
$TEXT['MODIFY_CONTENT'] = 'Modifier le contenu';
$TEXT['MODIFY_SETTINGS'] = 'Modifier les réglages';
$TEXT['MODULE_PERMISSIONS'] = 'Permissions sur les modules';
$TEXT['MOVE_DOWN'] = 'Au dessous';
$TEXT['MOVE_UP'] = 'Au dessus';
$TEXT['MULTIPLE_MENUS'] = 'Menus multiples';
$TEXT['MULTISELECT'] = 'Multi-sélection';
$TEXT['NAME'] = 'Nom';
$TEXT['NEED_CURRENT_PASSWORD'] = 'veuillez confirmer votre mot de passe';
$TEXT['NEED_TO_LOGIN'] = 'Identification obligatoire';
$TEXT['NEW_PASSWORD'] = 'Nouveau mot de passe';
$TEXT['NEW_WINDOW'] = 'Nouvelle fenêtre';
$TEXT['NEXT'] = 'Suivant';
$TEXT['NEXT_PAGE'] = 'Page suivante';
$TEXT['NO'] = 'Non';
$TEXT['NONE'] = 'Aucun';
$TEXT['NONE_FOUND'] = 'Aucune occurence trouvée';
$TEXT['NOT_FOUND'] = 'Non trouvé';
$TEXT['NOT_INSTALLED'] = 'non installé';
$TEXT['NO_RESULTS'] = 'Aucun résultat';
$TEXT['OF'] = 'De';
$TEXT['OLDWBCE'] = '<b style="color:red">Une nouvelle version de WBCE CMS est disponible, veuillez mettre à jour vers </b>';
$TEXT['ON'] = 'Sur';
$TEXT['OPEN'] = 'Ouvert';
$TEXT['OPTION'] = 'Option';
$TEXT['OTHERS'] = 'Autres';
$TEXT['OUT_OF'] = 'Hors de';
$TEXT['PAGE'] = 'Page';
$TEXT['PAGES_DIRECTORY'] = 'Répertoire des pages';
$TEXT['PAGES_PERMISSIONS'] = 'Droits sur les pages';
$TEXT['PAGE_EXTENSION'] = 'Extension des pages';
$TEXT['PAGE_LANGUAGES'] = 'Langues des pages';
$TEXT['PAGE_LEVEL_LIMIT'] = 'Limite de niveau de page';
$TEXT['PAGE_SPACER'] = 'Espacement de page';
$TEXT['PAGE_TITLE'] = 'Titre de la page';
$TEXT['PAGE_TRASH'] = 'Corbeille pour les pages supprimées';
$TEXT['PARENT'] = 'Parente';
$TEXT['PASSWORD'] = 'Mot de passe';
$TEXT['PATH'] = 'Chemin';
$TEXT['PHP_ERROR_LEVEL'] = 'Niveau d&apos;erreur PHP';
$TEXT['PLEASE_LOGIN'] = 'Merci de vous identifier';
$TEXT['PLEASE_SELECT'] = 'Sélectionnez';
$TEXT['POST'] = 'Actualité';
$TEXT['POSTS_PER_PAGE'] = 'Nombre d&apos;actualité par page';
$TEXT['POST_FOOTER'] = 'Pied de page de l&apos;actualité';
$TEXT['POST_HEADER'] = 'Entête de l&apos;actualité';
$TEXT['PREVIOUS'] = 'Précédent';
$TEXT['PREVIOUS_PAGE'] = 'Page précédente';
$TEXT['PRIVATE'] = 'Privée';
$TEXT['PUBLIC'] = 'Publique';
$TEXT['PUBL_END_DATE'] = 'Date de fin';
$TEXT['PUBL_START_DATE'] = 'Date de début';
$TEXT['READ'] = 'Lire';
$TEXT['READ_MORE'] = 'En savoir plus';
$TEXT['REDIRECT_AFTER'] = 'Redirection après coup';
$TEXT['REGISTERED'] = 'Enregistré';
$TEXT['RELOAD'] = 'Actualiser';
$TEXT['RELOAD_PAGE'] = 'Recharger la page';
$TEXT['RENAME'] = 'Renommer';
$TEXT['RENAME_FILES_ON_UPLOAD'] = 'Types de fichiers interdits';
$TEXT['REQUIRED'] = 'Obligatoire';
$TEXT['REQUIREMENT'] = 'Paramètres requis';
$TEXT['RESET'] = 'Réinitialiser';
$TEXT['RESIZE'] = 'Redimensionner';
$TEXT['RESTORE'] = 'Restaurer';
$TEXT['RETYPE_NEW_PASSWORD'] = 'Saisissez à nouveau votre nouveau mot de passe';
$TEXT['RETYPE_PASSWORD'] = 'Saisissez à nouveau votre mot de passe';
$TEXT['SAME_WINDOW'] = 'Fenêtre actuelle (this frame)';
$TEXT['SAVE'] = 'Sauvegarder';
$TEXT['SEARCH'] = 'Rechercher';
$TEXT['SEARCHING'] = 'Rechercher';
$TEXT['SECTION'] = 'Rubrique';
$TEXT['SECTION_BLOCKS'] = 'Bloc de rubrique';
$TEXT['SEC_ANCHOR'] = 'Section d&apos;ancre';
$TEXT['SEND_DETAILS'] = 'Valider';
$TEXT['SERVER_EMAIL'] = 'Serveur de mail';
$TEXT['SERVER_OPERATING_SYSTEM'] = 'Système d&apos;exploitation du serveur';
$TEXT['SESSION_IDENTIFIER'] = 'Identifiant de session';
$TEXT['SETTINGS'] = 'Réglages';
$TEXT['SHORT'] = 'Court';
$TEXT['SHOW'] = 'Montrer';
$TEXT['SHOW_ADVANCED'] = 'Afficher les options avancées';
$TEXT['SIGNUP'] = 'Créer un compte';
$TEXT['SIZE'] = 'Taille';
$TEXT['SMART_LOGIN'] = 'Identification rapide';
$TEXT['START'] = 'Début';
$TEXT['SUBJECT'] = 'Sujet';
$TEXT['SUBMISSION_ID'] = 'Identifiant';
$TEXT['SUBMITTED'] = 'Envoyé';
$TEXT['SUCCESS'] = 'Opération réussie';
$TEXT['SYSTEM_DEFAULT'] = 'Système par défaut';
$TEXT['SYSTEM_PERMISSIONS'] = 'Permissions système';
$TEXT['TABLE_PREFIX'] = 'Préfixe du nom des tables';
$TEXT['TARGET'] = 'Cible';
$TEXT['TARGET_FOLDER'] = 'Dossier de destination';
$TEXT['TEMPLATE'] = 'Thème';
$TEXT['TEMPLATE_PERMISSIONS'] = 'Permissions sur les thèmes';
$TEXT['TEXT'] = 'Texte';
$TEXT['TEXTAREA'] = 'Zone de texte';
$TEXT['THEME'] = 'Thème graphique de l&apos;interface d&apos;administration';
$TEXT['TIME'] = 'Heure';
$TEXT['TIMEZONE'] = 'Fuseau horaire';
$TEXT['TIME_FORMAT'] = 'Format de l&apos;heure';
$TEXT['COLOR_MODE_CVD'] = 'Daltonisme rouge-vert';
$TEXT['VISIBILITY_ICONS'] = 'Icônes de l\'arborescence';
$TEXT['TITLE'] = 'Titre';
$TEXT['TO'] = 'vers';
$TEXT['TOP_FRAME'] = 'Fenêtre actuelle complète (top frame)';
$TEXT['TRASH_EMPTIED'] = 'Corbeille vidée';
$TEXT['TXT_EDIT_CSS_FILE'] = 'Editer les styles CSS dans la zone de texte ci-dessous.';
$TEXT['TYPE'] = 'Type';
$TEXT['UNINSTALL'] = 'Désinstaller';
$TEXT['UNKNOWN'] = 'Inconnu';
$TEXT['UNLIMITED'] = 'Illimité';
$TEXT['UP'] = 'Haut';
$TEXT['UPGRADE'] = 'Mise à niveau';
$TEXT['UPLOAD_FILES'] = 'Uploader un/des fichier(s)';
$TEXT['URL'] = 'URL';
$TEXT['USER'] = 'Utilisateur';
$TEXT['USERNAME'] = 'Identifiant';
$TEXT['USERS_DELETED'] = 'L\'utilisateur est marqué comme supprimé';
$TEXT['VERIFICATION'] = 'Vérification';
$TEXT['VERSION'] = 'Version';
$TEXT['VIEW'] = 'Aperçu';
$TEXT['VIEW_DETAILS'] = 'Propriétés';
$TEXT['VISIBILITY'] = 'Visibilité';
$TEXT['WBMAILER_DEFAULT_SENDER_MAIL'] = 'Adresse d&apos;expéditeur par défaut';
$TEXT['WBMAILER_DEFAULT_SENDER_NAME'] = 'Nom d&apos;expéditeur par défaut';
$TEXT['WBMAILER_DEFAULT_SETTINGS_NOTICE'] = 'Merci d&apos;indiquer un nom et une adresse d&apos;expéditeur par défaut. Il est recommandé d&apos;utiliser une adresse d&apos;expéditeur de la forme : <strong>admin@yourdomain.com</strong>. Certains opérateurs de mail (comme <em>mail.com</em>) peuvent rejeter les mails dont l&apos;adresse d&apos;expéditeur est de la forme <em>name@mail.com</em> envoyés via un relai, c&apos;est leur manière de lutter contre le spam.<br /><br />Les valeurs par défaut sont uniquement utilisées si aucune autre valeur n&apos;est spécifiée par WBCE CMS.';
$TEXT['WBMAILER_FUNCTION'] = 'Mécanisme d&apos;envoi de mail';
$TEXT['WBMAILER_PHP'] = 'PHP MAIL';
$TEXT['WBMAILER_SMTP'] = 'SMTP';
$TEXT['WBMAILER_SMTP_AUTH'] = 'Authentification SMTP';
$TEXT['WBMAILER_SMTP_HOST'] = 'Hôte SMTP';
$TEXT['WBMAILER_SMTP_PASSWORD'] = 'mot de passe SMTP';
$TEXT['WBMAILER_SMTP_USERNAME'] = 'Identifiant SMTP';
$TEXT['WEBSITE_DESCRIPTION'] = 'Description du site';
$TEXT['WEBSITE_FOOTER'] = 'Pied de page du site';
$TEXT['WEBSITE_HEADER'] = 'Entête du site';
$TEXT['WEBSITE_KEYWORDS'] = 'Mots clés du site';
$TEXT['WEBSITE_TITLE'] = 'Titre du site';
$TEXT['WELCOME_BACK'] = 'Bienvenue';
$TEXT['WIDTH'] = 'Largeur';
$TEXT['WINDOWS'] = 'Windows';
$TEXT['WORLD_WRITEABLE_FILE_PERMISSIONS'] = 'Permissions d&apos;écriture sur fichier';
$TEXT['WRITE'] = 'Ecrire';
$TEXT['WYSIWYG_EDITOR'] = 'Editeur WYSIWYG';
$TEXT['YES'] = 'Oui';
$TEXT['SELECT_ALL'] = 'tout sélectionner';
$TEXT['DESELECT_ALL'] = 'tout désélectionner';


$HEADING['ADDON_PRECHECK_FAILED'] = 'Les paramètres requis de l&apos;extension ne sont pas vérifiés';
$HEADING['ADD_CHILD_PAGE'] = 'Ajouter une sous-page';
$HEADING['ADD_GROUP'] = 'Ajouter un groupe';
$HEADING['ADD_PAGE'] = 'Ajouter une page';
$HEADING['ADD_USER'] = 'Ajouter un utilisateur';
$HEADING['ADMINISTRATION_TOOLS'] = 'Outils d&apos;administration';
$HEADING['CREATE_FOLDER'] = 'Créer un dossier';
$HEADING['DEFAULT_SETTINGS'] = 'Réglages par défaut';
$HEADING['GENERAL_SETTINGS'] = 'Réglages';
$HEADING['INSTALL_LANGUAGE'] = 'Installer une langue';
$HEADING['INSTALL_MODULE'] = 'Installer un module';
$HEADING['INSTALL_TEMPLATE'] = 'Installer un thème';
$HEADING['INVOKE_LANGUAGE_FILES'] = 'Exécuter manuellement les fichiers de langue';
$HEADING['INVOKE_MODULE_FILES'] = 'Exécuter manuellement les fichiers module';
$HEADING['INVOKE_TEMPLATE_FILES'] = 'Exécuter manuellement les fichiers de modèle';
$HEADING['LANGUAGE_DETAILS'] = 'Propriétés de la langue';
$HEADING['MANAGE_SECTIONS'] = 'Gestion des rubriques';
$HEADING['MODIFY_GROUP'] = 'Modifier un groupe';
$HEADING['MODIFY_INTRO_PAGE'] = 'Modifier la page d&apos;accueil';
$HEADING['MODIFY_PAGE'] = 'Modifier une page';
$HEADING['MODIFY_PAGE_SETTINGS'] = 'Modifier les propriétés de la page';
$HEADING['MODIFY_USER'] = 'Modifier un utilisateur';
$HEADING['MODULE_DETAILS'] = 'Propriétés du module';
$HEADING['MY_SETTINGS'] = 'Mes préférences';
$HEADING['SEO_SETTINGS'] = 'Paramètres SEO';
$HEADING['SERVER_SETTINGS'] = 'Réglages du serveur';
$HEADING['TEMPLATE_DETAILS'] = 'Propriétés du thème';
$HEADING['UNINSTALL_LANGUAGE'] = 'Désinstaller une langue';
$HEADING['UNINSTALL_MODULE'] = 'Désinstaller un module';
$HEADING['UNINSTALL_TEMPLATE'] = 'Désinstaller un thème';
$HEADING['UPLOAD_FILES'] = 'Uploader des fichiers';
$HEADING['WBMAILER_SETTINGS'] = 'Réglages de l&apos;envoi de mail';
$HEADING['WBMAILER_CFG_OVERRIDE_HINT'] = '<b>ATTENTION :</b> les paramètres e-mail ci-dessous sont actuellement remplacés par ceux du fichier <code>[WB_PATH]/include/PHPMailer/config_mail.php</code>.<br />Pour utiliser les paramètres ci-dessous, vous devez désactiver le tableau dans ce fichier.';

$MESSAGE['ADDON_ERROR_RELOAD'] = 'Erreur lors de la mise à jour des informations de l\'extension.';
$MESSAGE['ADDON_LANGUAGES_RELOADED'] = 'Langues rechargées';
$MESSAGE['ADDON_MANUAL_INSTALLATION'] = 'Lorsque des modules sont téléversés par FTP (déconseillé), les fonctions <code>install</code>, <code>upgrade</code> et <code>uninstall</code> ne sont pas exécutées automatiquement. Ces modules risquent de ne pas fonctionner ou de ne pas se désinstaller correctement.<br /><br />Vous pouvez exécuter ci-dessous ces fonctions manuellement pour les modules téléversés par FTP.';
$MESSAGE['ADDON_MANUAL_INSTALLATION_WARNING'] = 'Attention : les données des modules existants seront perdues. N\'utilisez cette option qu\'en cas de problème avec des modules téléversés par FTP.';
$MESSAGE['ADDON_MODULES_RELOADED'] = 'Modules rechargés';
$MESSAGE['ADDON_OVERWRITE_NEWER_FILES'] = 'Écraser les fichiers plus récents';
$MESSAGE['ADDON_PRECHECK_FAILED'] = 'L\'installation de l\'extension a échoué. Votre système ne remplit pas ses conditions. Pour qu\'elle fonctionne, corrigez les problèmes résumés ci-dessous.';
$MESSAGE['ADDON_RELOAD'] = 'Mettre à jour la base de données avec les informations des fichiers d\'extension (p. ex. après un envoi par FTP).';
$MESSAGE['ADDON_TEMPLATES_RELOADED'] = 'Modèles rechargés';
$MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES'] = 'Droits insuffisants pour être ici';
$MESSAGE['FORGOT_PASS_ALREADY_RESET'] = 'Désolé, vous ne pouvez pas modifier votre mot de passe plus d&apos;une fois par heure';
$MESSAGE['FORGOT_PASS_CANNOT_EMAIL'] = 'Impossible de vous renvoyer vos identifiants, merci de contacter l&apos;administrateur du site';
$MESSAGE['FORGOT_PASS_EMAIL_NOT_FOUND'] = 'L&apos;adresse email que vous avez saisi est introuvable dans la base de données';
$MESSAGE['FORGOT_PASS_LOCKED'] = 'Le mot de passe de ce compte ne peut pas être réinitialisé ici. Veuillez contacter l\'administrateur.';
$MESSAGE['FORGOT_PASS_NO_DATA'] = 'Merci de saisir votre adresse email';
$MESSAGE['FORGOT_PASS_PASSWORD_RESET'] = 'Votre identifiant et votre mot de passe ont été envoyés à votre adresse e-mail';
$MESSAGE['FRONTEND_SORRY_NO_ACTIVE_SECTIONS'] = 'Désolé, aucun contenu actif à afficher';
$MESSAGE['FRONTEND_SORRY_NO_VIEWING_PERMISSIONS'] = 'Désolé, vous n&apos;avez pas les droits pour visualiser cette page';
$MESSAGE['GENERIC_BAD_PERMISSIONS'] = 'Impossible d&apos;écrire dans le répertoire cible';
$MESSAGE['GENERIC_CANNOT_UNINSTALL'] = 'Impossible de désinstaller';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_CORE_MODULES'] = 'Impossible de désinstaller les modules système !';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE'] = 'Désinstallation impossible : fichier en cours d&apos;utilisation';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IN_USE_ON_PAGES'] = [
    'one'   => '{{type}} <b>{{type_name}}</b> ne peut pas être désinstallé car il est actuellement utilisé dans %d page :',
    'other' => '{{type}} <b>{{type_name}}</b> ne peut pas être désinstallé car il est actuellement utilisé dans %d pages :',
];
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_TEMPLATE'] = 'Impossible de désinstaller le modèle <b>{{name}}</b> parce que c\'est le modèle par défaut !';
$MESSAGE['GENERIC_CANNOT_UNINSTALL_IS_DEFAULT_THEME'] = 'Impossible de désinstaller le modèle <b>{{name}}</b> : c\'est le thème d\'administration par défaut !';
$MESSAGE['GENERIC_FILE_TYPE'] = 'Les fichiers chargés doivent avoir les extensions suivantes : ';
$MESSAGE['GENERIC_FILE_TYPES'] = 'Les fichiers chargés doivent être aux formats suivants : ';
$MESSAGE['GENERIC_FILL_IN_ALL'] = 'Merci de remplir tous les champs';
$MESSAGE['GENERIC_MODULE_VERSION_ERROR'] = 'Le module n\'est pas installé correctement !';
$MESSAGE['GENERIC_NOT_INSTALLED'] = 'Non install&eacte;';
$MESSAGE['GENERIC_PLEASE_BE_PATIENT'] = 'Merci de patienter';
$MESSAGE['GENERIC_PLEASE_CHECK_BACK_SOON'] = 'Merci de revenir plus tard';
$MESSAGE['GENERIC_SECURITY_ACCESS'] = 'Violation de sécurité ! Accès refusé !';
$MESSAGE['GENERIC_UNINSTALLED'] = 'Désinstallation réussie';
$MESSAGE['GENERIC_WEBSITE_UNDER_CONSTRUCTION'] = 'Site en construction';
$MESSAGE['GROUP_HAS_MEMBERS'] = 'Ce groupe a encore des membres.';
$MESSAGE['GROUPS_ADDED'] = 'Groupe ajouté avec succès';
$MESSAGE['GROUPS_CONFIRM_DELETE'] = 'Etes-vous sûr de vouloir supprimer ce groupe (ainsi que tous les utilisateurs de ce groupe) ?';
$MESSAGE['GROUPS_DELETED'] = 'Groupe supprimé avec succès';
$MESSAGE['GROUPS_GROUP_NAME_BLANK'] = 'Le nom du groupe est vide';
$MESSAGE['GROUPS_GROUP_NAME_EXISTS'] = 'Le nom du groupe est déja existant';
$MESSAGE['GROUPS_SAVED'] = 'Groupe sauvegardé avec succès';
$MESSAGE['LOGIN_AUTHENTICATION_FAILED'] = 'Identifiant ou mot de passe incorrect';
$MESSAGE['LOGIN_BLOCKED'] = 'Vous avez été temporairement bloqué à cause d\'un trop grand nombre de tentatives de connexion. Réessayez plus tard.';
$MESSAGE['LOGIN_BLOCKED_TITLE'] = 'Trop de tentatives de connexion';
$MESSAGE['LOGIN_BOTH_BLANK'] = 'Saisissez votre identifiant et votre mot de passe ci-dessous';
$MESSAGE['LOGIN_PASSWORD_BLANK'] = 'Merci de saisir votre mot de passe';
$MESSAGE['LOGIN_USERNAME_BLANK'] = 'Saisissez un identifiant';
$MESSAGE['MEDIA_CANNOT_RENAME'] = 'Impossible de renommer';
$MESSAGE['MEDIA_DELETED_FILE'] = 'Fichier supprimé avec succès';
$MESSAGE['MEDIA_DIR_ACCESS_DENIED'] = 'Le dossier indiqué n\'existe pas ou n\'est pas autorisé.';
$MESSAGE['MEDIA_DIR_EXISTS'] = 'Un dossier portant ce nom est déjà existant';
$MESSAGE['MEDIA_DIR_NOT_MADE'] = 'Impossible de créer le dossier';
$MESSAGE['MEDIA_FILE_EXISTS'] = 'Un fichier portant ce nom est déjà existant';
$MESSAGE['MEDIA_NONE_FOUND'] = 'Aucun media trouvé dans ce dossier';
$MESSAGE['MOD_FORM_INCORRECT_CAPTCHA'] = 'Le numéro de vérification (Captcha) que vous avez entré est incorrect.';
$MESSAGE['PAGES_ADDED'] = 'Page ajoutée avec succès';
$MESSAGE['PAGES_BLANK_MENU_TITLE'] = 'Entrez un titre de menu';
$MESSAGE['PAGES_BLANK_PAGE_TITLE'] = 'Entrez un titre de page';
$MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE'] = 'Erreur lors de la création d&apos;un fichier dans le répertoire des pages (privilèges insuffisants)';
$MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE'] = 'Erreur lors de la suppression d&apos;un fichier dans le répertoire des pages (privilèges insuffisants)';
$MESSAGE['PAGES_CANNOT_REORDER'] = 'Erreur lors du réagencement des pages';
$MESSAGE['PAGES_DELETE_CONFIRM'] = 'Etes-vous sûr de vouloir supprimer la page sélectionnée (ainsi que ses sous-rubriques)';
$MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'] = 'Vous n&apos;avez pas les droits pour modifier cette pages';
$MESSAGE['PAGES_INTRO_LINK'] = 'Cliquez ici pour modifier la page d&apos;introduction';
$MESSAGE['PAGES_INTRO_NOT_WRITABLE'] = 'Impossible d&apos;écrire dans la page d&apos;introduction (privilèges insuffisants)';
$MESSAGE['PAGES_INTRO_SAVED'] = 'Page d&apos;introduction sauvegardée avec succès';
$MESSAGE['PAGES_LAST_MODIFIED'] = 'Mis à jour par';
$MESSAGE['PAGES_NOT_FOUND'] = 'Page introuvable';
$MESSAGE['PAGES_NOT_SAVED'] = 'Erreur lors de la sauvegarde de la page';
$MESSAGE['PAGES_PAGE_EXISTS'] = 'Une page avec le même nom existe déjà';
$MESSAGE['PAGES_REORDERED'] = 'Page réordonnée avec succès';
$MESSAGE['PAGES_SAVED'] = 'Page sauvegardée avec succès';
$MESSAGE['PAGES_SAVED_SETTINGS'] = 'Paramètres de la page sauvegardés avec succès';
$MESSAGE['PAGES_SECTIONS_PROPERTIES_SAVED'] = 'Les propriétés de la rubrique ont été sauvegardées avec succès';
$MESSAGE['PREFERENCES_CURRENT_PASSWORD_INCORRECT'] = 'Le mot de passe entré est incorrect';
$MESSAGE['PREFERENCES_DETAILS_SAVED'] = 'Données sauvegardées avec succès';
$MESSAGE['PREFERENCES_INVALID_CHARS'] = 'Caractères invalides utilisés dans le mot de passe';
$MESSAGE['PREFERENCES_LOCKED'] = 'Les données de ce compte ne peuvent être modifiées que par l\'administrateur.';
$MESSAGE['PREFERENCES_PASSWORD_CHANGED'] = 'Mot de passe modifié avec succès';
$MESSAGE['RECORD_MODIFIED_FAILED'] = 'La mise à jour de l&apos;enregistrement a échoué.';
$MESSAGE['RECORD_MODIFIED_SAVED'] = 'L&apos;enregistrement a été mis à jour avec succès.';
$MESSAGE['RECORD_NEW_SAVED'] = 'Nouvel enregistrement ajouté avec succès.';
$MESSAGE['SESSION_EXPIRED'] = 'Votre session a expiré. Rechargez la page et reconnectez-vous – les modifications non enregistrées seront perdues.';
$MESSAGE['SESSION_EXPIRED_REQUEST'] = 'Votre session a expiré – votre dernière action n\'a pas été exécutée, rien n\'a été enregistré. Rechargez la page et reconnectez-vous.';
$MESSAGE['SESSION_EXPIRES_SOON'] = 'Votre session expirera dans %s. Enregistrez vos modifications ou prolongez la session.';
$MESSAGE['SESSION_TOKEN_EXPIRED'] = 'Cette page est restée ouverte trop longtemps et sa clé de sécurité a expiré – votre dernière action n\'a pas été exécutée. Rechargez la page et réessayez.';
$MESSAGE['SETTINGS_COUNTER_LEFT'] = '%d restants';
$MESSAGE['SETTINGS_COUNTER_OVER'] = '%d en trop';
$MESSAGE['SETTINGS_INVALID_VALUE'] = 'Cette valeur n\'est pas valide';
$MESSAGE['SETTINGS_MODE_SWITCH_WARNING'] = 'Attention : en cliquant sur ce bouton, vous ne sauvegardez pas vos modifications';
$MESSAGE['SETTINGS_REQUIRED_FIELD'] = 'Ce champ est obligatoire';
$MESSAGE['SETTINGS_SMTP_PORT_MISMATCH'] = 'Le port 587 correspond à STARTTLS, le port 465 à SSL/TLS. Choisissez le chiffrement ou le port correspondant.';
$MESSAGE['SETTINGS_EMAIL_PLACEHOLDER'] = 'Il s\'agit d\'une adresse fictive (example.com, .test, .invalid …) : aucun e-mail ne peut y être envoyé ni reçu.';
$MESSAGE['SETTINGS_SAVED'] = 'Réglages sauvegardés avec succès';
$MESSAGE['SETTINGS_UNABLE_OPEN_CONFIG'] = 'Impossible de lire le fichier de configuration';
$MESSAGE['SETTINGS_UNABLE_WRITE_CONFIG'] = 'Impossible d&apos;écrire dans le fichier de configuration';
$MESSAGE['SETTINGS_WORLD_WRITEABLE_WARNING'] = 'Recommandé uniquement pour les environnement de test';
$MESSAGE['SIGNUP2_BODY_LOGIN_FORGOT'] = '
Bonjour {LOGIN_DISPLAY_NAME},

Vous avez reçu ce message car vous avez utilisé la fonction Retrouver vos identifiants de connexion depuis votre compte.

Voici vos nouveaux paramètres de connexion pour {LOGIN_WEBSITE_TITLE}:

Loginname: {LOGIN_NAME}
Mot de Passe: {LOGIN_PASSWORD}

Nous vous avons attribué le mot de passe ci-dessus.
Cela signifie que vous ne pouvez plus vous servir de votre ancien mot de passe!
Si vous avez des problèmes ou des questions concernant vos nouveaux paramètres de connexion
veuillez contacter l&apos;administrateur du site ou l&apos;équipe de {LOGIN_WEBSITE_TITLE}.
Pensez à vider le cache de votre navigateur avant de vous reconnecter pour éviter toute problème éventuel.

------------------------------------
This message was automatic generated';
$MESSAGE['SIGNUP2_SUBJECT_LOGIN_INFO'] = 'Paramètres de votre connexion ...';
$MESSAGE['SIGNUP_NO_EMAIL'] = 'L&apos;adresse email est obligatoire';
$MESSAGE['START_CURRENT_USER'] = 'Vous êtes connecté en tant que : ';
$MESSAGE['START_INSTALL_DIR_EXISTS'] = 'Attention : le répertoire d&apos;installation existe toujours';
$MESSAGE['START_VAR_EXPOSED'] = 'Le dossier var/ (journaux, sauvegardes, caches) est lisible depuis le web.';
$MESSAGE['START_VAR_EXPOSED_IGNORED'] = 'var/.htaccess est présent, mais le serveur web ne l\'applique pas.';
$MESSAGE['START_VAR_EXPOSED_MISSING'] = 'var/.htaccess est absent et n\'a pas pu être créé — téléversez-le ou rendez var/ accessible en écriture.';
$MESSAGE['START_VAR_EXPOSED_HOWTO'] = 'Bloquez var/ dans la configuration du serveur web :';
$MESSAGE['START_VAR_EXPOSED_HOSTER'] = 'Pas d\'accès à la configuration du serveur ? Envoyez ces lignes à votre hébergeur.';
$MESSAGE['START_MEDIA_UNPROTECTED'] = 'Les fichiers SVG, HTML et XML téléversés ne sont pas protégés.';
$MESSAGE['START_MEDIA_UNPROTECTED_INFO'] = 'Ouvert directement dans le navigateur, un tel fichier peut exécuter un script avec vos droits. Le serveur web n\'applique pas media/.htaccess : les en-têtes Content-Security-Policy (sandbox) et X-Content-Type-Options (nosniff) n\'arrivent pas. Ajoutez-les dans la configuration du serveur web :';
$MESSAGE['START_WBCE_NOT_CLEAN'] = 'La vérification d\'intégrité a échoué, veuillez contacter l\'administrateur ou le forum WBCE';
$MESSAGE['START_WB_URL_SLASH'] = 'Veuillez supprimer la barre oblique finale de WB_URL dans le fichier config.php !';
$MESSAGE['START_WELCOME_MESSAGE'] = 'Bienvenue dans la zone d&apos;administration';
$MESSAGE['TEMPLATES_CHANGE_TEMPLATE_NOTICE'] = 'Pour modifier le thème du site, vous devez vous rendre dans la rubrique Réglages';
$MESSAGE['TESTMAIL_SUCCESS'] = 'Le serveur de messagerie a accepté l\'e-mail de test pour <code>%s</code>. Vérifiez cette boîte : seul un e-mail qui y arrive prouve que tout fonctionne.';
$MESSAGE['TESTMAIL_SUCCESS_PHPMAIL'] = 'L\'e-mail de test pour <code>%s</code> a été remis à la fonction mail du serveur (PHP mail). Seule la boîte de réception indique s\'il est distribué.';
$MESSAGE['TESTMAIL_REASON'] = 'Raison : %s';
$MESSAGE['TESTMAIL_RECIPIENT'] = 'L\'e-mail de test est envoyé à %s';
$MESSAGE['TESTMAIL_FAILURE'] = 'L\'e-mail de test n\'a pas pu être envoyé à <code>%s</code>.<br />Vérifiez vos paramètres et réessayez.';
$MESSAGE['TESTMAIL_TIMEOUT'] = 'Le serveur de messagerie ne répond pas. Vérifiez le chiffrement et le port (STARTTLS : 587, SSL/TLS : 465).';
$MESSAGE['UPLOAD_ERR_OK'] = 'Les fichiers ont été téléversés';
$MESSAGE['UPLOAD_ERR_INI_SIZE'] = 'Le fichier dépasse la valeur upload_max_filesize de php.ini';
$MESSAGE['UPLOAD_ERR_FORM_SIZE'] = 'Le fichier dépasse la valeur MAX_FILE_SIZE indiquée dans le formulaire HTML';
$MESSAGE['UPLOAD_ERR_PARTIAL'] = 'Le fichier n\'a été que partiellement téléversé';
$MESSAGE['UPLOAD_ERR_NO_FILE'] = 'Aucun fichier téléversé';
$MESSAGE['UPLOAD_ERR_NO_TMP_DIR'] = 'Dossier temporaire absent';
$MESSAGE['UPLOAD_ERR_CANT_WRITE'] = 'Échec de l\'écriture sur le disque';
$MESSAGE['UPLOAD_ERR_EXTENSION'] = 'Téléversement interrompu par une extension';
$MESSAGE['USERS_ADDED'] = 'Utilisateur ajouté avec succès';
$MESSAGE['USERS_CHANGING_PASSWORD'] = 'Vous ne devez modifier les valeurs ci-dessus uniquement lors d&apos;une modification de mot de passe';
$MESSAGE['USERS_DELETED'] = 'Utilisateur supprimé avec succès';
$MESSAGE['USERS_EMAIL_TAKEN'] = 'L&apos;adresse email est déja utilisée';
$MESSAGE['USERS_INVALID_EMAIL'] = 'L&apos;adresse email n&apos;est pas valide';
$MESSAGE['USERS_NAME_INVALID_CHARS'] = 'Invalid chars for Loginname found';
$MESSAGE['USERS_NO_GROUP'] = 'Aucun groupe n&apos;a été sélectionné';
$MESSAGE['USERS_PASSWORD_MISMATCH'] = 'Le mot de passe est introuvable';
$MESSAGE['USERS_PASSWORD_TOO_SHORT'] = 'Le mot de passe est trop court';
$MESSAGE['USERS_PASSWORD_TOO_LONG'] = 'Le mot de passe saisi est trop long (72 caractères au maximum)';
$MESSAGE['USERS_DISPLAY_NAME_TAKEN'] = 'Un autre compte utilise déjà ce nom d\'affichage';
$MESSAGE['USERS_SAVED'] = 'Utilisateur sauvegardé avec succès';
$MESSAGE['USERS_USERNAME_TAKEN'] = 'L\'identifiant saisi est déjà utilisé';
$MESSAGE['USERS_USERNAME_TOO_SHORT'] = 'L\'identifiant saisi est trop court';
$MESSAGE['INVALID_SESSION_NAME'] = 'L\'identifiant de session saisi contient des caractères non valides. Seuls les minuscules, les chiffres et un tiret sont autorisés.';


$OVERVIEW['ADMINTOOLS'] = 'Accès aux outils d&apos;administration de WBCE CMS...';
$OVERVIEW['GROUPS'] = 'Gestions des groupes d&apos;utilisateurs et des permissions';
$OVERVIEW['HELP'] = 'Aide et FAQ sur l&apos;utilisation du site';
$OVERVIEW['LANGUAGES'] = 'Gestion des langues du site';
$OVERVIEW['MEDIA'] = 'Gestion des fichiers media (images, téléchargements...)';
$OVERVIEW['MODULES'] = 'Gestion des modules du site';
$OVERVIEW['PAGES'] = 'Gestion du contenu du site';
$OVERVIEW['PREFERENCES'] = 'Gestion de vos préférences (email, mot de passe...) ';
$OVERVIEW['SETTINGS'] = 'Configuration du site';
$OVERVIEW['START'] = 'Présentation de l&apos;administration';
$OVERVIEW['TEMPLATES'] = 'Gestion des thèmes et modification de l&apos;apparence du site';
$OVERVIEW['USERS'] = 'Gestion des accès au site';
$OVERVIEW['VIEW'] = 'Aperçu du site dans une nouvelle fenêtre';

// The strings below were introduced in WBCE 1.7.0 to properly
// translate Machine readable signals into human readable strings
// 
// class AddonManager signal strings
// ── Lifecycle signals 
$SIGNAL['ADDON_DETECTED']        = '%s « %s » détecté.';
$SIGNAL['ADDON_STAGED']          = '%s « %s » : téléversé — prêt à installer.';
$SIGNAL['ADDON_UNSTAGED']        = '%s « %s » : désinstallé et déplacé dans la zone d\'attente.';
$SIGNAL['ADDON_DELETED']         = '%s « %s » : supprimé définitivement.';
$SIGNAL['ADDON_DELETE_ERROR']    = 'Suppression définitive impossible : %s « %s » — vérifiez les droits.';
$SIGNAL['ADDON_ACTIVATED']       = '%s « %s » : activé.';
$SIGNAL['ADDON_DEACTIVATED']     = '%s « %s » : désactivé.';
// ── ZIP / Extraction 
$SIGNAL['ADDON_EXTRACT_OK']      = '%s « %s » : archive extraite.';
$SIGNAL['ADDON_EXTRACT_ERROR']   = '%s « %s » : échec de l\'extraction.';
$SIGNAL['ADDON_SECURITY_BLOCKED'] = 'Bloqué par CodeVet : %s « %s » contient du code interdit et n\'a pas été accepté.';
$SIGNAL['ADDON_SECURITY_WARNING'] = 'Remarque CodeVet pour %s « %s » : signalé mais non bloqué — vérifiez le code source.';
// ── Remote fetch 
$SIGNAL['ADDON_FETCH_OK']        = '%s « %s » : téléchargé.';
$SIGNAL['ADDON_FETCH_ERROR']     = '%s « %s » : échec du téléchargement.';
// ── Precheck 
$SIGNAL['ADDON_PRECHECK_OK']     = '%s « %s » : condition remplie.';
$SIGNAL['ADDON_PRECHECK_FAILED'] = '%s « %s » : condition non remplie — installation annulée.';
// ── Database 
$SIGNAL['ADDON_INSERTED_OK']     = '%s « %s » : installé.';
$SIGNAL['ADDON_UPDATED_OK']      = '%s « %s » : mis à jour.';
$SIGNAL['ADDON_DB_ERROR']        = '%s « %s » : erreur de base de données.';
// ── Scripts 
$SIGNAL['ADDON_SCRIPT_OK']       = '%s « %s » : script exécuté.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']= '%s « %s » : aucun script trouvé (ignoré).';
$SIGNAL['ADDON_SCRIPT_ERROR']    = '%s « %s » : le script a signalé une erreur.';
// ── File removal 
$SIGNAL['ADDON_REMOVED_OK']      = '%s « %s » : supprimé du disque.';
// ── Reload 
$SIGNAL['ADDON_RELOAD_OK']       = '%s « %s » : rechargé depuis le disque.';
// ── Guards 
$SIGNAL['ADDON_IN_USE']          = 'Impossible de désinstaller : %s « %s » — encore utilisé.';
$SIGNAL['ADDON_IS_CORE']         = 'Impossible de désinstaller : %s « %s » — composant système.';
$SIGNAL['ADDON_IS_DEFAULT']      = 'Impossible de désinstaller : %s « %s » — défini par défaut.';
$SIGNAL['ADDON_NOT_WRITABLE']    = 'Écriture impossible : %s « %s » — vérifiez les droits du dossier.';
// ── Version checks 
$SIGNAL['ADDON_ALREADY_CURRENT'] = '%s « %s » : déjà à la version actuelle.';
$SIGNAL['ADDON_TYPE_module']      = 'module';
$SIGNAL['ADDON_TYPE_template']    = 'modèle';
$SIGNAL['ADDON_TYPE_language']    = 'langue';
$SIGNAL['ADDON_UP_TO_DATE']      = '%s « %s » : à jour.';
// ── Path / Info 
$SIGNAL['ADDON_PATH_NOT_FOUND']  = '%s « %s » : introuvable.';
$SIGNAL['ADDON_INFO_INVALID']    = '%s « %s » : info.php absent ou non valide.';
// ── Upload errors (one %s = filename) 
$SIGNAL['ADDON_UPLOAD_ERROR']    = 'Erreur de téléversement pour « %s » : voir les détails ci-dessous.';
$SIGNAL['UPLOAD_ERR_INI_SIZE']   = 'Erreur de téléversement : « %s » dépasse la taille maximale du serveur.';
$SIGNAL['UPLOAD_ERR_FORM_SIZE']  = 'Erreur de téléversement : « %s » dépasse la taille maximale du formulaire.';
$SIGNAL['UPLOAD_ERR_PARTIAL']    = 'Erreur de téléversement : « %s » n\'a été que partiellement téléversé.';
$SIGNAL['UPLOAD_ERR_NO_FILE']    = 'Erreur de téléversement : aucun fichier sélectionné.';
$SIGNAL['UPLOAD_ERR_NO_TMP_DIR'] = 'Erreur de téléversement : le dossier temporaire du serveur est absent.';
$SIGNAL['UPLOAD_ERR_CANT_WRITE'] = 'Erreur de téléversement : impossible d\'écrire « %s » sur le disque.';
$SIGNAL['UPLOAD_ERR_EXTENSION']  = 'Erreur de téléversement : une extension PHP a interrompu l\'envoi de « %s ».';
$SIGNAL['UPLOAD_ERR_UNKNOWN']    = 'Erreur de téléversement : erreur inconnue pour « %s ».';

// pathRemove() Signal strings
$SIGNAL['RM_DIR_OK']                 = 'Le dossier `%s` et tout son contenu ont été supprimés.';
$SIGNAL['RM_FILE_OK']                = 'Le fichier `%s` a été supprimé.';
$SIGNAL['RM_PATH_NOT_FOUND']         = 'Le chemin `%s` n\'existe pas.';
$SIGNAL['RM_PATH_NOT_READABLE']      = 'Le dossier `%s` existe mais n\'est pas lisible.';
$SIGNAL['RM_PATH_COULD_NOT_REMOVE']  = 'Impossible de supprimer `%s` (droits insuffisants, fichier verrouillé ou autre erreur).';
$SIGNAL['RM_PATH_PERMISSION_DENIED'] = 'Accès refusé à `%s`.';
$SIGNAL['RM_DIR_COULD_NOT_REMOVE']   = 'Impossible de supprimer le dossier `%s` ou l\'un de ses fichiers.';

// Settings page: the hint under each field (admin/settings, SettingsForm)
$HINT['SETTINGS_WEBSITE_TITLE']              = 'Le nom du site. Il apparaît dans l\'onglet du navigateur et dans les résultats de recherche quand une page n\'a pas de titre propre.';
$HINT['SETTINGS_WEBSITE_DESCRIPTION']        = '<meta:description> par défaut pour toutes les pages qui n\'en ont pas. Les moteurs de recherche l\'affichent souvent sous le résultat.';
$HINT['SETTINGS_WEBSITE_KEYWORDS']           = 'Mots-clés par défaut <meta:keywords>, séparés par des virgules. Les grands moteurs de recherche ne les utilisent presque plus.';
$HINT['SETTINGS_WEBSITE_HEADER']             = 'Texte ou HTML que le modèle affiche dans son en-tête, p. ex. un slogan. Son affichage et son emplacement dépendent du modèle.';
$HINT['SETTINGS_WEBSITE_FOOTER']             = 'Texte ou HTML pour le pied de page du modèle, p. ex. un copyright ou un lien vers les mentions légales. Son affichage et son emplacement dépendent du modèle.';
$HINT['SETTINGS_PAGE_TRASH']                 = 'Activé, les pages supprimées restent dans l\'arborescence, marquées comme supprimées, et peuvent être restaurées. Désactivé, une page supprimée disparaît aussitôt pour de bon.';
$HINT['SETTINGS_INTRO_PAGE']                 = 'Affiche d\'abord une page d\'entrée (intro) lors de l\'appel du domaine, avant la page d\'accueil. Désactivée, elle n\'est plus accessible aux visiteurs ni aux moteurs de recherche.';
$HINT['SETTINGS_HOME_FOLDERS']               = 'Chaque utilisateur reçoit un dossier personnel dans les médias et ne voit que celui-ci. Les administrateurs voient toujours tout.';
$HINT['SETTINGS_PAGE_LEVEL_LIMIT']           = 'Profondeur maximale d\'imbrication des pages. Avec 1, il n\'y a que des pages de premier niveau, sans sous-pages.';
$HINT['SETTINGS_PAGE_LANGUAGES']             = 'Activé, chaque page peut recevoir une langue dans ses paramètres.';
$HINT['SETTINGS_MULTIPLE_MENUS']             = 'Les pages peuvent être affectées à l\'un des menus du modèle, p. ex. le menu principal ou celui du pied de page. Le modèle doit proposer plusieurs menus.';
$HINT['SETTINGS_MANAGE_SECTIONS']            = 'Permet d\'ajouter plusieurs sections (modules) à une page, de les retirer et de changer leur ordre. Désactivé, chaque page garde ses sections.';
$HINT['SETTINGS_SECTION_BLOCKS']             = 'Les sections peuvent être affectées à une zone du modèle, p. ex. « Contenu » ou « Barre latérale ». Le modèle doit proposer plusieurs blocs.';
$HINT['SETTINGS_HOMEPAGE_REDIRECTION']       = 'Activé, l\'appel du domaine redirige vers l\'adresse de la première page. Désactivé, la première page s\'affiche directement sous le domaine.';
$HINT['SETTINGS_FRONTEND_LOGIN']             = 'Les visiteurs peuvent se connecter sur le site, p. ex. pour les pages privées ou réservées aux utilisateurs inscrits.';
$HINT['SETTINGS_FRONTEND_SIGNUP']            = 'Le groupe des utilisateurs qui s\'inscrivent eux-mêmes. « Désactivé » supprime l\'inscription. (Le groupe des administrateurs n\'est jamais proposé.)';
$HINT['SETTINGS_SMART_LOGIN']                = 'Le formulaire de connexion du site reçoit des noms de champs aléatoires à chaque appel. Cela complique les tentatives automatisées et le remplissage automatique. La connexion à l\'administration n\'est pas concernée.';
$HINT['SETTINGS_REDIRECT_TIMER']             = 'Durée d\'affichage d\'un message après l\'enregistrement avant le retour, en millisecondes. 0 signifie immédiatement, -1 pas de redirection automatique (bouton retour).';
$HINT['SETTINGS_SEARCH']                     = 'Qui peut utiliser la recherche du site. Tous les autres réglages se trouvent dans l\'outil d\'administration WBCE Search.';
$HINT['SETTINGS_DEFAULT_LANGUAGE']           = 'La langue par défaut du site et de l\'administration. Chaque utilisateur peut choisir la sienne dans ses préférences.';
$HINT['SETTINGS_DEFAULT_TIMEZONE']           = 'Le fuseau horaire des dates et heures affichées. Chaque utilisateur peut choisir le sien dans ses préférences.';
$HINT['TIMEZONE_FIXED_OFFSET']               = 'Il s\'agit d\'un décalage fixe issu d\'une ancienne version, sans heure d\'été. Choisissez votre fuseau réel (p. ex. Europe/Paris).';
$HINT['SETTINGS_DEFAULT_DATE_FORMAT']        = 'Format des dates tant qu\'un utilisateur n\'a pas choisi le sien.';
$HINT['SETTINGS_DEFAULT_TIME_FORMAT']        = 'Format des heures tant qu\'un utilisateur n\'a pas choisi le sien.';
$HINT['SETTINGS_DEFAULT_TEMPLATE']           = 'Le modèle du site. Chaque page peut en utiliser un autre dans ses paramètres.';
$HINT['SETTINGS_DEFAULT_THEME']              = 'Le modèle de l\'interface d\'administration.';
$HINT['SETTINGS_WYSIWYG_EDITOR']             = 'L\'éditeur des sections de texte. « Aucun » affiche un simple champ pour le HTML brut.';
$HINT['SETTINGS_DEFAULT_CHARSET']            = 'L\'encodage des caractères en sortie. UTF-8 couvre toutes les langues ; le changer ne convertit pas le contenu existant.';
$HINT['SETTINGS_ER_LEVEL']                   = 'Les erreurs et avertissements PHP affichés sur la page. Sur un site public, ils devraient être masqués (E1).';
$HINT['SETTINGS_APP_NAME']                   = 'Le nom du cookie de session. Uniquement minuscules, chiffres, tiret bas et trait d\'union. Le modifier déconnecte tous les utilisateurs.';
$HINT['SETTINGS_SEC_ANCHOR']                 = 'Préfixe des ancres de section, p. ex. « wbce_ » donne « #wbce_12 ». Laissez vide pour ne générer aucune ancre.';
$HINT['SETTINGS_PAGE_SPACER']                = 'Ce caractère remplace les espaces dans les adresses des nouvelles pages, p. ex. « - » : « À propos » devient « a-propos ».';
$HINT['SETTINGS_PAGES_DIRECTORY']            = 'Le dossier des fichiers de page, p. ex. « /pages ». Les pages existantes ne sont pas déplacées en cas de changement.';
$HINT['SETTINGS_MEDIA_DIRECTORY']            = 'Le dossier des fichiers téléversés, p. ex. « /media ». Les fichiers existants ne sont pas déplacés en cas de changement.';
$HINT['SETTINGS_PAGE_EXTENSION']             = 'L\'extension des fichiers de page, généralement « .php ». S\'applique uniquement aux nouvelles pages.';
$HINT['SETTINGS_OPERATING_SYSTEM']           = 'Le système d\'exploitation du serveur web. Windows n\'a pas de droits de fichiers Unix, leurs champs sont alors masqués.';
$HINT['SETTINGS_RENAME_FILES_ON_UPLOAD']     = 'Extensions interdites au téléversement dans les médias, séparées par des virgules. Des motifs comme « ph.*? » couvrent plusieurs extensions.';
$HINT['SETTINGS_STRING_FILE_MODE']           = 'Les droits d\'accès que WBCE donne aux nouveaux fichiers.';
$HINT['SETTINGS_STRING_DIR_MODE']            = 'Les droits d\'accès que WBCE donne aux nouveaux dossiers.';
$HINT['SETTINGS_SERVER_EMAIL']               = 'Expéditeur de tous les e-mails du système (mot de passe oublié, inscription, formulaires). De préférence une vraie boîte de votre domaine, sinon les e-mails finissent facilement dans le spam.';
$HINT['SETTINGS_WBMAILER_DEFAULT_SENDERNAME'] = 'Le nom que le destinataire voit comme expéditeur.';
$HINT['SETTINGS_WBMAILER_ROUTINE']           = '« PHP MAIL » utilise la fonction mail du serveur. « SMTP » envoie via votre propre serveur de messagerie et arrive généralement plus sûrement.';
$HINT['SETTINGS_WBMAILER_SMTP_HOST']         = 'L\'adresse du serveur de messagerie, p. ex. « smtp.example.com ».';
$HINT['SETTINGS_WBMAILER_SMTP_PORT']         = 'Le port du serveur de messagerie, généralement 587 (STARTTLS) ou 465 (SSL/TLS) ; le choix du chiffrement le remplit. Vide : valeur par défaut.';
$HINT['SETTINGS_WBMAILER_SMTP_SECURE']       = 'Le chiffrement de la connexion au serveur de messagerie. Il doit correspondre au port.';
$HINT['SETTINGS_WBMAILER_SMTP_AUTH']         = 'À activer si le serveur de messagerie exige une authentification. C\'est presque toujours le cas.';
$HINT['SETTINGS_WBMAILER_SMTP_USERNAME']     = 'Le nom d\'utilisateur du serveur de messagerie, généralement l\'adresse e-mail complète.';
$HINT['SETTINGS_WBMAILER_SMTP_PASSWORD']     = 'Le mot de passe du serveur de messagerie. Laissez vide pour conserver celui enregistré.';

// Second line of the visibility choices (page forms)
$HINT['VISIBILITY_PUBLIC']                    = 'Visible par tous';
$HINT['VISIBILITY_HIDDEN']                    = 'Masquée dans tous les menus';
$HINT['VISIBILITY_PRIVATE']                   = 'Visible et accessible avec autorisation uniquement';
$HINT['VISIBILITY_REGISTERED']                = 'Affichée dans les menus pour tous, accès sur autorisation';
$HINT['VISIBILITY_NONE']                      = 'Ni visible ni accessible';
$HINT['COLOR_MODE_CVD']                       = 'Utilise des couleurs qui restent distinctes en cas de daltonisme rouge-vert';
$HINT['SETTINGS_PAGE_VISIBILITY_ICONS']         = 'La valeur par défaut pour tous. Chaque utilisateur peut choisir ses icônes et les couleurs pour daltoniens dans « Mes données ».';

// "My data" page (admin/preferences)
$HINT['PREFERENCES_USERNAME']                = 'Il sert à vous connecter. Seul un administrateur peut le modifier.';
