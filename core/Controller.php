<?php
/**
 * Classe Controller (Parent)
 * Classe de base pour tous les controllers de l'application MVC.
 *
 * PRINCIPE :
 * - Centralise les méthodes communes à tous les controllers
 * - Gère le rendu des vues (complètes ou partielles)
 * - Facilite les redirections et la vérification de l'état de connexion
 *
 * USAGE :
 * Tous les controllers spécifiques (ex: HomeController, UserController)
 * héritent de cette classe pour bénéficier de ces fonctionnalités.
 */

class Controller {
    
    /**
     * Charge et affiche une vue avec des données
     * 
     * PRINCIPE :
     * - Transforme le tableau $data en variables utilisables dans la vue
     * - Inclut le fichier de vue qui affiche le HTML
     * @param string $view Le chemin de la vue (sans .php)
     *                     Exemple : 'home/index' -> views/home/index.php
     * @param array $data Les données à passer à la vue
     *                    Exemple : ['recipes' => $recipes] → $recipes utilisable dans la vue
     */
    protected function render($view, $data = []) {
        extract($data); //Extraire les données pour les rendre accessibles dans la vue
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("La vue '$view' n'existe pas.");
        }
        
        if (file_exists(VIEWS_PATH . '/layouts/header.php')) {
            require_once VIEWS_PATH . '/layouts/header.php';
        }
        
        require_once $viewFile;
        
        if (file_exists(VIEWS_PATH . '/layouts/footer.php')) {
            require_once VIEWS_PATH . '/layouts/footer.php';
        }
    }

    /**
     * Charge et affiche une vue partielle (sans header/footer)
     * @param string $view Le chemin de la vue partielle (sans .php)
     *                    
     * @param array $data Les données à passer à la vue partielle
     */
    protected function renderPartial($view, $data = []) {
        extract($data);
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new Exception("La vue '$view' n'existe pas.");
        }
        require_once $viewFile;
    }
    
    /**
     * Redirige vers une autre page
     * @param string $url L'URL vers laquelle rediriger
     *Exemple : 'index.php?page=home'
     */
    protected function redirect($url) {
        // Construire l'URL complète si ce n'est pas déjà fait
        if (strpos($url, 'http') !== 0) {
            // Si l'URL ne commence pas par http, ajouter BASE_URL
            $url = BASE_URL . $url;
        }
        header("Location: $url");
        exit();
    }
    
    /**
     * Vérifie si un utilisateur est connecté
     * @return bool true si connecté, false sinon
     */
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
     
}

?>