<?php
/**
 * Controller de la page des recettes
 */


class RecipeController extends Controller{

        /**
        * Affiche la liste des recettes, avec navigation par catégories d'aliments
        * 
        * PRINCIPE :
        * 1. Récupérer le chemin de navigation depuis l'URL (paramètre 'path')
        * 2. Si un aliment est spécifié, récupérer ses sous-catégories et les recettes associées
        * 3. Si aucun aliment n'est spécifié, afficher les catégories racines et toutes les recettes
        * 4. Construire le breadcrumb pour la navigation
        * 5. Passer les données à la vue
        * 
        * URL exemple :
        * - index.php?page=recipe&action=list
        * - index.php?page=recipe&action=list&path=1-3-5
        *  
        * @param array $params Paramètres de la requête (incluant 'path' si présent)
        */

        public function list($params = []) {
            require_once MODELS_PATH . '/RecipeModel.php';
            $recipeModel = new RecipeModel();
            
            $pathString = $params['path'] ?? '';
            $pathArray = $pathString ? explode('-', $pathString) : [];
            $currentFoodId = end($pathArray) ?: null;
        
            if ($currentFoodId) {
                $currentFood = $recipeModel->getFoodById($currentFoodId);
            } else {
                $rootFood =  'Aliment'; // catégorie racine
                $currentFoodId = $recipeModel->getFoodIdByName($rootFood); 
                $currentFood = $recipeModel->getFoodById($currentFoodId);
                $pathString = (string)$currentFoodId ; 
                $pathArray = [$currentFoodId];
            }
            // Construire le breadcrumb (chemin)
            $breadcrumb = $recipeModel->getBreadcrumbFromPath($pathArray);
                
            // Récupérer tous les descendants pour le filtrage
            $descendants = $recipeModel->getAllDescendants($currentFoodId);
            
            //Récupérer les recettes filtrées par ces aliments
           $recipes = $recipeModel->getRecipesByFoods($descendants);
            
            // Passer les données à la vue
            $this->render('recipe/recipes', [
                'recipes' => $recipes,
                'currentFood' => $currentFood,
                'breadcrumb' => $breadcrumb,
                'currentPath' => $pathString,
                'isFavoritePage' => false, 
                'page_css_file' => 'recipes.css'
            ]);
        }

        /**
     * AJAX : Récupère les sous-catégories d'un aliment
     * Retourne du JSON
     */
    public function getSubCategories($params = []) {
        require_once MODELS_PATH . '/RecipeModel.php';
        $recipeModel = new RecipeModel();
        
        // Récupérer le food_id depuis la requête AJAX
        $foodId = $params['food_id'] ?? null;
        if (!$foodId) {
            // Erreur : pas de food_id fourni
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'food_id manquant'
            ]);
            exit;
        }
        
        // Récupérer les sous-catégories depuis le Model
        $subCategories = $recipeModel->getSubCategories($foodId);
        // Retourner en JSON
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'subCategories' => $subCategories
        ]);
        exit;
    }

    /**
     * AJAX : Récupère les détails d'une recette
     * Affiche une vue partielle
     */
    public function getRecipeDetail($params = []){
        $recipeId = $params['recipe_id'] ?? null;
        require_once MODELS_PATH . '/RecipeModel.php';
        $recipeModel = new RecipeModel();
        $recipe = $recipeModel->getRecipeById($recipeId);
        
        if (!$recipe) {
            http_response_code(404);
            echo 'Recette non trouvée';
            return;
        }

        $isFavorite = false;
        if (isset($_SESSION['user_id'])) {
            require_once MODELS_PATH . '/FavoriteModel.php';
            $favoriteModel = new FavoriteModel();
            $isFavorite = $favoriteModel->exists($_SESSION['user_id'], $recipeId);
        }
        $this->renderPartial('recipe/recipeDetail', [
            'recipe' => $recipe,
            'isFavorite' => $isFavorite // On passe la variable à la vue
        ]);
    }
}

