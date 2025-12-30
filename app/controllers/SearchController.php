
<?php
class SearchController extends Controller
{
    /**
     * Interface de recherche de recettes
     */
    public function index($params = [])
    {
        $this->render('search/index', [
            'page_css_file' => 'search.css'
        ]);
    }

  
    public function suggest($params = [])
    {
        header('Content-Type: application/json');
        $q = isset($params['q']) ? trim($params['q']) : '';
        if ($q === '' || mb_strlen($q) < 1) {
            echo json_encode(['success' => true, 'items' => []]);
            return;
        }

        require_once MODELS_PATH . '/RecipeModel.php';
        $model = new RecipeModel();
        $items = $model->suggestIngredientsByPrefix($q, 10);
        echo json_encode(['success' => true, 'items' => $items]);
    }

  
    public function run($params = [])
    {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $data = json_decode($json, true) ?? ['include' => [], 'exclude' => []];

        $include = isset($data['include']) && is_array($data['include']) ? $data['include'] : [];
        $exclude = isset($data['exclude']) && is_array($data['exclude']) ? $data['exclude'] : [];

        require_once MODELS_PATH . '/RecipeModel.php';
        $model = new RecipeModel();

        $results = $model->searchRecipesWithScoring($include, $exclude, [
            'w_match'   => 1.0,   
            'w_recall'  => 0.7,   
            'w_missing' => 0.6    
        ]);

        echo json_encode(['success' => true, 'results' => $results]);
    }
}
