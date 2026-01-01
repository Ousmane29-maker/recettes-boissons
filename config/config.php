<?php
/**
 * Fichier de configuration de l'application
 * Contient toutes les constantes et paramètres globaux
 */


                // CHEMINS DE L'APPLICATION


// Chemin racine du projet (dossier parent de 'public')
// __DIR__ donne le chemin du dossier 'config'
// dirname(__DIR__) remonte d'un niveau pour avoir la racine
define('ROOT', dirname(__DIR__));

// Chemin vers le dossier public (contient index.php, css, js, photos)
define('PUBLIC_PATH', ROOT . '/public');

// Chemin vers les vues
define('VIEWS_PATH', ROOT . '/app/views');

// Chemin vers les controllers
define('CONTROLLERS_PATH', ROOT . '/app/controllers');

// Chemin vers les models
define('MODELS_PATH', ROOT . '/app/models');

// Chemin vers le dossier core
define('CORE_PATH', ROOT . '/core');

// Chemin vers les photos de recettes (relatif au dossier public)
define('PHOTOS_PATH', 'photos/');


                // URL DE BASE

// URL de base du site (à adapter selon votre configuration)
define('BASE_URL', 'http://localhost/web/test/recettes_boissons/public/');


                // PARAMÈTRES DE DÉVELOPPEMENT

// Mode debug : true = afficher les erreurs, false = masquer les erreurs
define('DEBUG', true);

// Affichage des erreurs selon le mode debug
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}


                // PARAMÈTRES DE SESSION

// Durée de vie de la session (en secondes)
define('SESSION_LIFETIME', 3600);


                // PARAMÈTRES DE L'APPLICATION

// Nom de l'application
define('APP_NAME', 'Recettes de Boissons');



?>