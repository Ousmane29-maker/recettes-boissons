<?php
/**
 * Classe Controller (parent)
 * Classe de base pour tous les controllers
 * 
 * PRINCIPE :
 * Tous les controllers vont hériter de cette classe
 * Elle contient des méthodes utiles communes à tous
 */

class Controller {
    
    /**
     * Charge et affiche une vue avec des données
     * 
     * PRINCIPE :
     * - Transforme le tableau $data en variables utilisables dans la vue
     * - Inclut le fichier de vue qui affiche le HTML
     * 
     * @param string $view Le chemin de la vue (sans .php)
     *                     Exemple : 'home/index' → views/home/index.php
     * @param array $data Les données à passer à la vue
     *                    Exemple : ['recipes' => $recipes] → $recipes utilisable dans la vue
     */
    protected function render($view, $data = []) {
        //Extraire les données pour les rendre accessibles dans la vue
        // extract() transforme les clés du tableau en variables
        // Exemple : ['recipes' => $recipes] → crée $recipes
        // Cela permet d'utiliser directement $recipes dans la vue
        extract($data);
        
        // Construire le chemin complet vers le fichier de vue
        // Exemple : 'home/index' => /chemin/vers/views/home/index.php
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        
        // Vérifier que le fichier de vue existe
        if (!file_exists($viewFile)) {
            throw new Exception("La vue '$view' n'existe pas.");
        }
        
        // Inclure le header commun à toutes les pages
        // Contient : menu, logo, etc.
        if (file_exists(VIEWS_PATH . '/layouts/header.php')) {
            require_once VIEWS_PATH . '/layouts/header.php';
        }
        
        // Inclure le fichier de vue qui affiche le contenu
        require_once $viewFile;
        
        // Inclure le footer commun à toutes les pages
        if (file_exists(VIEWS_PATH . '/layouts/footer.php')) {
            require_once VIEWS_PATH . '/layouts/footer.php';
        }
    }

    /**
     * Charge et affiche une vue partielle (sans header/footer)
     * 
     * PRINCIPE :
     * Utile pour les réponses AJAX
     * 
     * @param string $view Le chemin de la vue partielle (sans .php)
     *                    
     * @param array $data Les données à passer à la vue partielle
     */
    protected function renderPartial($view, $data = []) {
        extract($data);
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        // Vérifier que le fichier de vue existe
        if (!file_exists($viewFile)) {
            throw new Exception("La vue '$view' n'existe pas.");
        }
        require_once $viewFile;
    }
    
    /**
     * Redirige vers une autre page
     * 
     * PRINCIPE :
     * Envoie un header HTTP pour rediriger le navigateur
     * 
     * @param string $url L'URL vers laquelle rediriger
     *Exemple : 'index.php?page=home'
     */
    protected function redirect($url) {
        // Construire l'URL complète si ce n'est pas déjà fait
        if (strpos($url, 'http') !== 0) {
            // Si l'URL ne commence pas par http, ajouter BASE_URL
            $url = BASE_URL . $url;
        }
        
        // Envoyer le header de redirection
        header("Location: $url");
        
        // Arrêter l'exécution du script
        exit();
    }
    
    /**
     * Vérifie si un utilisateur est connecté
     * 
     * PRINCIPE :
     * Regarde si l'ID utilisateur existe en session
     * 
     * @return bool true si connecté, false sinon
     */
    protected function isLoggedIn() {
        // Vérifier si la variable de session user_id existe et n'est pas vide
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
   
    
}

?>