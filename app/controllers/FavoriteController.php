<?php
/**
 * Contrôleur pour la gestion des favoris
 */

class favoriteController extends Controller{

     /**
     * Ajoute ou retire une recette des favoris pour l'utilisateur connecté
     *
     * Flux :
     * 1. Vérifie que l'utilisateur est connecté
     * 2. Récupère l'ID de recette depuis GET
     * 3. Vérifie si la recette est déjà favorite
     *    - Si oui, supprime le favori
     *    - Sinon, ajoute le favori
     * 4. Renvoie un JSON avec le nouveau statut et un message
     */
    public function toggle() {
        header('Content-Type: application/json');
        try {
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter.']);
                exit;
            }
            $recipeId = $_GET['recipe_id'] ?? null;
            $userId = $_SESSION['user_id'];
            if (!$recipeId) {
                throw new Exception("ID de recette manquant.");
            }

            require_once MODELS_PATH . '/FavoriteModel.php';
            $favoriteModel = new FavoriteModel();
            if ($favoriteModel->exists($userId, $recipeId)) {
                $favoriteModel->remove($userId, $recipeId);
                $isFavorite = false;
            } else {
                $favoriteModel->add($userId, $recipeId);
                $isFavorite = true;
            }
    
            echo json_encode([
                'success' => true, 
                'isFavorite' => $isFavorite,
                'message' => $isFavorite ? 'Ajouté aux favoris' : 'Retiré des favoris'
            ]);
    
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }


    /**
     * Affiche la liste des recettes favorites
     * @param array $params Paramètres passés depuis la route
     * Flux :
     * - Si l'utilisateur est connecté, récupère ses favoris depuis la BDD
     * - Sinon (mode invité), récupère les recettes via les IDs passés dans l'URL
     * - Rend la vue 'recipe/recipes' avec les données et le flag isFavoritePage
     */
    public function list($params = []) {
        require_once MODELS_PATH . '/RecipeModel.php';
        $recipeModel = new RecipeModel();

        if ($this->isLoggedIn()) {
            $userId = $_SESSION['user_id'];
            $recipes = $recipeModel->getFavoritesByUserId($userId);
            
        } else {
            // Mode invité : on utilise les IDs passés dans l'URL par le JS
            $idsString = $params['ids'] ?? '';
            $ids = $idsString ? explode(',', $idsString) : [];
            $recipes = $recipeModel->getRecipesByIds($ids);
        }
    
        $this->render('recipe/recipes', [
            'recipes'        => $recipes,
            'currentFood'    => null,
            'isFavoritePage' => true, 
            'page_css_file'  => 'recipes.css'
        ]);
    }

    public function getCount() {
        header('Content-Type: application/json');
        $count = 0;
        if (isset($_SESSION['user_id'])) {
            require_once MODELS_PATH . '/FavoriteModel.php';
            $favModel = new FavoriteModel();
            $count = $favModel->countByUser($_SESSION['user_id']);
        }
        
        echo json_encode(['count' => $count]);
        exit;
    }



}

?>