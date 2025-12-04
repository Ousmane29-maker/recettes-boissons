<?php
/**
 * Classe Router
 * Responsable de l'analyse de l'URL et du routing vers les bons controllers
 * 
 * PRINCIPE :
 * URL : index.php?page=recipe&action=detail&id=5
 * → Appelle RecipeController->detail(5)
 */

class Router {
    
    /**
     * Page par défaut si aucune page n'est spécifiée dans l'URL
     */
    private $defaultPage = 'home';
    
    /**
     * Action par défaut si aucune action n'est spécifiée dans l'URL
     */
    private $defaultAction = 'index';
    
    /**
     * Méthode principale qui lance le routing
     * Appelée depuis index.php
     */
    public function run() {
        try {
            
            // Récupérer le paramètre 'page' de l'URL
            $page = $_GET['page'] ?? $this->defaultPage;
            
            // Récupérer le paramètre 'action' de l'URL
            $action = $_GET['action'] ?? $this->defaultAction;
            
            // Nettoyer les paramètres pour éviter les injections
            // On garde seulement les lettres et chiffres
            $page = $this->sanitize($page);
            $action = $this->sanitize($action);
            
            // Convertir la page demande en controller : ex 'recipe' en 'RecipeController'
            $controllerName = ucfirst($page) . 'Controller';
            
            // Construire le chemin complet vers le fichier du controller
            $controllerFile = CONTROLLERS_PATH . '/' . $controllerName . '.php';
           
            //Vérifier que le controller existe
            if (!file_exists($controllerFile)) {
                // Le fichier n'existe pas donc erreur 404
                throw new Exception("Le controller '$controllerName' n'existe pas.");
            }
            
            // Charger le fichier du controller
            require_once $controllerFile;
            
            // Vérifier que la classe existe dans le fichier
            if (!class_exists($controllerName)) {
                throw new Exception("La classe '$controllerName' n'est pas définie.");
            }
            
            // Créer une instance du controller
            $controller = new $controllerName();
            
            // Vérifier que la méthode (action) existe dans le controller
            if (!method_exists($controller, $action)) {
                throw new Exception("La méthode '$action' n'existe pas dans '$controllerName'.");
            }
        
        
            // Récupérer les paramètres supplémentaires de l'URL (ex: id)
            // On enlève 'page' et 'action' car déjà traités
            $params = $_GET;
            unset($params['page']);
            unset($params['action']);
            
            // Appeler la méthode avec les paramètres
            call_user_func_array([$controller, $action], [$params]);
            
        } catch (Exception $e) {
            // Si une erreur se produit, afficher la page d'erreur
            $this->handleError($e);
        }
    }
    
    /**
     * Nettoie une chaîne de caractères pour éviter les injections
     * Garde seulement les lettres, chiffres et underscores
     * 
     * @param string $string La chaîne à nettoyer
     * @return string La chaîne nettoyée
     */
    private function sanitize($string) {
        return preg_replace('/[^a-zA-Z0-9_]/', '', $string);
    }
    
    /**
     * Gère les erreurs et affiche une page d'erreur
     * 
     * @param Exception $e L'exception levée
     */
    private function handleError($e) {
        // En mode debug, afficher le message d'erreur complet
        if (DEBUG) {
            echo "<h1>Erreur</h1>";
            echo "<p><strong>Message :</strong> " . $e->getMessage() . "</p>";
            echo "<p><strong>Fichier :</strong> " . $e->getFile() . "</p>";
            echo "<p><strong>Ligne :</strong> " . $e->getLine() . "</p>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        } else {
            // En production, afficher une page d'erreur simple
            echo "<h1>Erreur 404</h1>";
            echo "<p>La page demandée n'existe pas.</p>";
            echo "<a href='" . BASE_URL . "'>Retour à l'accueil</a>";
        }
    }
}

?>