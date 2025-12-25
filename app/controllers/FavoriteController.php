<?php

class favoriteController extends Controller{

    public function toggle($params = []){
        //TODO 
    }

    public function list($params = []) {
        require_once MODELS_PATH . '/RecipeModel.php';
        $recipeModel = new RecipeModel();

        if ($this->isLoggedIn()) {
            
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


}

?>