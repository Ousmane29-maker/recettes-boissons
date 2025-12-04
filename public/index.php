<?php
/**
 * Point d'entrée unique de l'application
 * 
 * PRINCIPE :
 * Toutes les requêtes passent par ce fichier
 * Il initialise l'application et lance le Router
 * 
 * RÔLE :
 * 1. Démarrer la session
 * 2. Charger la configuration
 * 3. Charger les classes nécessaires
 * 4. Lancer le Router
 */


// Démarrer ou reprendre la session
session_start();

// Charger le fichier de configuration : il contient toutes les constantes (chemins, URLs, etc.)
require_once __DIR__ . '/../config/config.php';

// Charger la classe Database (connexion à la BDD)
require_once CORE_PATH . '/Database.php';

// Charger la classe Controller (classe parente)
require_once CORE_PATH . '/Controller.php';

// Charger la classe Router (gestion du routing)
require_once CORE_PATH . '/Router.php';

// Lancer le Router
try {
    // Créer une instance du Router
    $router = new Router();
    
    // Lancer l'analyse de l'URL et l'exécution du controller
    $router->run();
    
} catch (Exception $e) {
    if (DEBUG) {
        // En mode debug : afficher tous les détails
        echo "<h1>Erreur fatale</h1>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    } else {
        // En production : message générique
        echo "<h1>Une erreur est survenue</h1>";
        echo "<p>Veuillez réessayer plus tard.</p>";
    }
}