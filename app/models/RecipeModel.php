<?php

/**
 * Modèle pour la gestion des recettes
 * Gère l'accès et les manipulations de la table RECIPE
 */
class RecipeModel {
    
    protected PDO $pdo;
    
    /**
     * Constructeur : établit la connexion à la base de données
     */
    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    /**
     * Récupère l'ID d'un aliment en fonction de son nom.
     * 
     * @param string $foodName Nom de l'aliment.
     * @return int|null ID de l'aliment ou null s'il n'existe pas.
     */
    
    public function getFoodIdByName(string $foodName): ?int {
        $stmt = $this->pdo->prepare("SELECT food_id FROM FOOD WHERE food_name = :name");
        $stmt->execute([':name' => $foodName]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? (int)$result['food_id'] : null;
    }

   /**
     * Récupère un ensemble spécifique de recettes 
     * en se basant sur leurs titres.
     * * @param array $titles Tableau des titres exacts à récupérer.
     * @return array Tableau des recettes trouvées.
     */
    public function getPopularRecipes(array $titles): array {
        // Créer une liste de placeholders pour la requête SQL
        $placeholders = str_repeat('?,', count($titles) - 1) . '?';
        
        $sql = "
            SELECT recipe_id, title, ingredients, preparation, photo 
            FROM RECIPE 
            WHERE title IN ($placeholders)
            ORDER BY FIELD(title, $placeholders)
        ";
        
        $stmt = $this->pdo->prepare($sql);

        // Le tableau $titles doit être passé deux fois car nous utilisons 
        // les placeholders deux fois (pour IN et pour ORDER BY FIELD).
        $params = array_merge($titles, $titles); 
        
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
    
    /**
     * Récupère toutes les recettes de la base de données.
     * 
     * @return array Tableau des recettes.
     */
    public function getAllRecipes(): array {
        $sql = "SELECT recipe_id, title, ingredients, preparation, photo  FROM RECIPE";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les détails d'une recette par son ID.
     * 
     * @param int $recipeId ID de la recette.
     * @return array|null Détails de la recette ou null si non trouvée.
     */
    public function getRecipeById(int $recipeId): ?array {
        $stmt = $this->pdo->prepare("
            SELECT recipe_id, title, ingredients, preparation, photo 
            FROM RECIPE 
            WHERE recipe_id = :id
        ");
        $stmt->execute([':id' => $recipeId]);
        $recipe = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $recipe ?: null;
    }

    /**
 * Récupère une liste de recettes par leurs identifiants (IDs)
 * Utile pour afficher les favoris (LocalStorage ou BDD)
 * * @param array $recipeIds Tableau d'entiers [1, 5, 12]
 * @return array Tableau des recettes correspondantes
 */
public function getRecipesByIds(array $recipeIds): array {
    if (empty($recipeIds)) {
        return [];
    }
    
    $recipeIds = array_map('intval', $recipeIds); // les ids en entier
    $placeholders = implode(',', array_fill(0, count($recipeIds), '?'));
    $sql = "
        SELECT recipe_id, title, ingredients, preparation, photo  
        FROM RECIPE 
        WHERE recipe_id IN ($placeholders)
        ORDER BY title ASC
    ";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($recipeIds);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    

/**
 * Construit le breadcrumb à partir d'un tableau d'IDs
 * Le chemin est DÉJÀ connu (passé par l'utilisateur)
 * 
 * @param array $pathArray [239, 8, 15, 25] → [Aliment, Fruit, Agrume, Orange]
 * @return array [['id' => 239, 'name' => 'Aliment'], ...]
 */
public function getBreadcrumbFromPath($pathArray) {
    if (empty($pathArray)) {
        return [];
    }
    
    $breadcrumb = [];
    
    foreach ($pathArray as $foodId) {
        $stmt = $this->pdo->prepare("
            SELECT food_id, food_name 
            FROM FOOD 
            WHERE food_id = :id
        ");
        $stmt->execute([':id' => $foodId]);
        $food = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($food) {
            $breadcrumb[] = [
                'id' => $food['food_id'],
                'name' => $food['food_name']
            ];
        }
    }
    
    return $breadcrumb;
}

/**
 * Récupère les sous-catégories directes d'un aliment
 */
public function getSubCategories($foodId) {
    $stmt = $this->pdo->prepare("
        SELECT 
            f.food_id,
            f.food_name
        FROM FOOD f
        INNER JOIN FOOD_SUB_CATEGORY fsc 
            ON f.food_id = fsc.sub_food_id
        WHERE fsc.food_id = :food_id
        ORDER BY f.food_name
    ");
    
    $stmt->execute([':food_id' => $foodId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère TOUS les descendants d'un aliment (récursif)
 * Pour afficher les recettes de cet aliment ET de ses enfants
 */
public function getAllDescendants($foodId) {
    $descendants = [$foodId]; // Inclure l'aliment lui-même
    
    $stmt = $this->pdo->prepare("
        SELECT sub_food_id 
        FROM FOOD_SUB_CATEGORY 
        WHERE food_id = :food_id
    ");
    
    $stmt->execute([':food_id' => $foodId]);
    $children = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($children as $childId) {
        $childDescendants = $this->getAllDescendants($childId);
        $descendants = array_merge($descendants, $childDescendants);
    }
    
    // Supprimer les doublons ET réindexer le tableau
    return array_values(array_unique($descendants));
    
}

/**
 * Récupère les recettes contenant au moins un des aliments donnés
 */
public function getRecipesByFoods($foodIds) {
    // Si le tableau est vide, retourner un tableau vide
    if (empty($foodIds)) {
        return [];
    }
    
    // Réindexer le tableau pour avoir des clés numériques
    $foodIds = array_values($foodIds);
    
    // Créer les placeholders pour la requête préparée
    $placeholders = implode(',', array_fill(0, count($foodIds), '?'));
    
    $stmt = $this->pdo->prepare("
        SELECT DISTINCT r.*
        FROM RECIPE r
        INNER JOIN RECIPE_FOOD rf ON r.recipe_id = rf.recipe_id
        WHERE rf.food_id IN ($placeholders)
        ORDER BY r.title ASC
    ");
    
    // Exécuter la requête avec les IDs
    $stmt->execute($foodIds);
    
    // Retourner toutes les recettes trouvées
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


/**
 * Récupère les infos d'un aliment
 */
public function getFoodById($foodId) {
    $stmt = $this->pdo->prepare("
        SELECT food_id, food_name 
        FROM FOOD 
        WHERE food_id = :id
    ");
    $stmt->execute([':id' => $foodId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
    

public function getFavoritesByUserId($userId) {
    $sql = "SELECT r.* 
            FROM RECIPE r
            INNER JOIN FAVORITE_RECIPE f ON r.recipe_id = f.recipe_id
            WHERE f.user_id = :userId";
            
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':userId' => $userId]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}