<?php
/**
 * Controller de la page d'accueil
 * 
 * PRINCIPE :
 * Gère l'affichage de la page d'accueil
 * Récupère les données nécessaires et les passe à la vue
 */

class HomeController extends Controller {
    
    /**
     * Action par défaut : affiche la page d'accueil
     * 
     * PRINCIPE :
     * 1. Récupérer quelques recettes populaires (ou aléatoires)
     * 2. Récupérer les statistiques (nombre de recettes, etc.)
     * 3. Passer les données à la vue
     * 
     * URL : index.php ou index.php?page=home&action=index
     */
    public function index() {
        //Préparer les données pour la vue
        $requiredTitles = [
            'Mojito',
            'Piña Colada',
            'Caipirinha',
            'Raifortissimo'
        ];

        require_once MODELS_PATH . '/RecipeModel.php';
        $recipeModel = new RecipeModel(); 
        $popularRecipes = $recipeModel->getPopularRecipes($requiredTitles);
        
        // ... (Logique pour les statistiques) 
        $stats = [
            'total_recipes' => 250,
            'total_ingredients' => 150, 
            'total_categories' => 20
        ];
    
        //Passer les données à la vue
        $this->render('home/index', [
            'popularRecipes' => $popularRecipes,
            'stats' => $stats,
            'page_css_file' => 'home.css' // Fichier CSS spécifique pour la page d'accueil
        ]);
        
    }
    
}
?>