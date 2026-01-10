<?php

// Fichier: install.php
// Script d'installation de la base de données pour l'application RecettesBoissons
// Crée les tables, insère les données initiales et établit les relations

require_once __DIR__ . '/data/Donnees.inc.php'; // Données initiales : aliments et recettes
require_once __DIR__ . '/core/Database.php'; // Classe Database pour la connexion PDO

/**
 * Insère un aliment dans la table FOOD
 *
 * @param PDO $pdo Objet PDO pour la connexion
 * @param string $foodName Nom de l'aliment
 * @return int ID généré pour l'aliment
 */
function insertFood(PDO $pdo, string $foodName): int {
    $stmt = $pdo->prepare("INSERT INTO FOOD (food_name) VALUES (:food_name)");
    $stmt->execute([':food_name' => $foodName]);
    return (int)$pdo->lastInsertId();
}

/**
 * Crée une relation aliment -> sous-catégorie
 */
function insertSubFood(PDO $pdo, int $foodId, int $subFoodId): void {
    $stmt = $pdo->prepare("
        INSERT INTO FOOD_SUB_CATEGORY (food_id, sub_food_id)
        VALUES (:food_id, :sub_food_id)
    ");

    $stmt->execute([
        ':food_id'     => $foodId,
        ':sub_food_id' => $subFoodId
    ]);
}


/**
 * Crée une relation aliment -> super-catégorie
 */
function insertSuperFood(PDO $pdo, int $foodId, int $superFoodId): void {
    $stmt = $pdo->prepare("
        INSERT INTO FOOD_SUPER_CATEGORY (food_id, super_food_id)
        VALUES (:food_id, :super_food_id)
    ");

    $stmt->execute([
        ':food_id'      => $foodId,
        ':super_food_id' => $superFoodId
    ]);
}

/**
 * Insère une recette dans la table RECIPE
 *
 * @param PDO $pdo Objet PDO pour la connexion
 * @param array $recipeData Données de la recette (title, ingredients, preparation, photo)
 * @return int ID généré pour la recette
 */
function insertRecipe(PDO $pdo, array $recipeData): int {
    $stmt = $pdo->prepare("
        INSERT INTO RECIPE (title, ingredients, preparation, photo)
        VALUES (:title, :ingredients, :preparation, :photo)
    ");

    $stmt->execute([
        ':title'       => $recipeData['title'],
        ':ingredients' => $recipeData['ingredients'],
        ':preparation' => $recipeData['preparation'],
        ':photo'       => $recipeData['photo']
    ]);

    return (int)$pdo->lastInsertId();
}

/**
 * Génère un nom de fichier photo à partir du titre de la recette
 * Transforme en minuscules, remplace espaces par underscores, supprime accents/caractères spéciaux
 */
function generatePhotoName(string $title): string {
    $cleanString = stripslashes($title);
    $cleanString = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $cleanString); // Supprime accents
    $cleanString = preg_replace('/[^a-zA-Z0-9\s]+/', '', $cleanString); // Supprime caractères spéciaux
    $cleanString = strtolower($cleanString);
    $cleanString = str_replace(' ', '_', $cleanString);
    return ucfirst($cleanString) . '.jpg';
}


/**
 * Lie une recette à un aliment (table RECIPE_FOOD)
 */
function linkRecipeToFood(PDO $pdo, int $recipeId, int $foodId): void {
    $stmt = $pdo->prepare("
        INSERT INTO RECIPE_FOOD (recipe_id, food_id)
        VALUES (:recipe_id, :food_id)
    ");

    $stmt->execute([
        ':recipe_id' => $recipeId,
        ':food_id'   => $foodId
    ]);
}

// Début de l'installation
try {
    echo " Début de l'installation de la base de données... <br> <br>";
    
    $pdo = Database::getConnection();
     
    // Suppression des tables existantes (dans le bon ordre pour respecter les FK)
    $pdo->exec("DROP TABLE IF EXISTS FAVORITE_RECIPE");
    $pdo->exec("DROP TABLE IF EXISTS USER_ADDRESS");
    $pdo->exec("DROP TABLE IF EXISTS RECIPE_FOOD");
    $pdo->exec("DROP TABLE IF EXISTS FOOD_SUB_CATEGORY");
    $pdo->exec("DROP TABLE IF EXISTS FOOD_SUPER_CATEGORY");
    $pdo->exec("DROP TABLE IF EXISTS USER");
    $pdo->exec("DROP TABLE IF EXISTS RECIPE");
    $pdo->exec("DROP TABLE IF EXISTS FOOD");
   
    // Création des tables
    $pdo->exec("
        CREATE TABLE RECIPE (
            recipe_id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            ingredients TEXT NULL,
            preparation TEXT NOT NULL,
            photo VARCHAR(255) NULL
        )");
    echo "Table RECIPE créée avec succès. <br>";
    
    $pdo->exec("
        CREATE TABLE FOOD (
            food_id INT AUTO_INCREMENT PRIMARY KEY,
            food_name VARCHAR(100) NOT NULL UNIQUE
        )");
     echo "Table FOOD créée avec succès. <br>";   
    
    $pdo->exec("
        CREATE TABLE FOOD_SUPER_CATEGORY (
            food_id INT NOT NULL,
            super_food_id INT NOT NULL,
            PRIMARY KEY (food_id, super_food_id),
            FOREIGN KEY (food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE,
            FOREIGN KEY (super_food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE
        )");
    echo "Table FOOD_SUPER_CATEGORY créée avec succès.\n";

    $pdo->exec("
        CREATE TABLE FOOD_SUB_CATEGORY (
            food_id INT NOT NULL,
            sub_food_id INT NOT NULL,
            PRIMARY KEY (food_id, sub_food_id),
            FOREIGN KEY (food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE,
            FOREIGN KEY (sub_food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE
        )");
    echo "Table FOOD_SUB_CATEGORY créée avec succès. <br>";

    $pdo->exec("
        CREATE TABLE RECIPE_FOOD (
            recipe_id INT NOT NULL,
            food_id INT NOT NULL,
            PRIMARY KEY (recipe_id, food_id),
            FOREIGN KEY (recipe_id) REFERENCES RECIPE(recipe_id) ON DELETE CASCADE,
            FOREIGN KEY (food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE
        )");
    echo "Table RECIPE_FOOD créée avec succès. <br>";
    
    $pdo->exec("
        CREATE TABLE USER (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            login VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            last_name VARCHAR(100) NULL,
            first_name VARCHAR(100) NULL,
            gender ENUM('M','F') NULL,
            email VARCHAR(100) NULL,
            birth_date DATE NULL,
            phone VARCHAR(20) NULL
        )");
    echo "Table USER créée avec succès.\n";   
    
    $pdo->exec("
        CREATE TABLE USER_ADDRESS (
            user_id INT PRIMARY KEY,
            address VARCHAR(255) NULL,
            postal_code VARCHAR(10) NULL,
            city VARCHAR(100) NULL,
            FOREIGN KEY (user_id) REFERENCES USER(user_id) ON DELETE CASCADE
        )");
    echo "Table USER_ADDRESS créée avec succès. <br>";   
    
    $pdo->exec("
        CREATE TABLE FAVORITE_RECIPE (
            user_id INT NOT NULL,
            recipe_id INT NOT NULL,
            PRIMARY KEY (user_id, recipe_id),
            FOREIGN KEY (user_id) REFERENCES USER(user_id) ON DELETE CASCADE,
            FOREIGN KEY (recipe_id) REFERENCES RECIPE(recipe_id) ON DELETE CASCADE
        )
    ");
    echo "Table FAVORITE_RECIPE créée avec succès. <br>";

    

    // Insertion des données initiales depuis Donnees.inc.php

    // Insertion des aliments
    $foodNamesToInsert = array_keys($Hierarchie);
    $foodMap = []; // Map: nom d'aliment => ID
    foreach ($foodNamesToInsert as $foodName) {
        $cleanedFoodName = stripslashes($foodName);
        $foodId = insertFood($pdo, $cleanedFoodName); 
        $foodMap[$cleanedFoodName] = $foodId; 
    }

    // Création des relations super/sub catégories
    foreach($Hierarchie as $foodName => $structure){
        $foodId = $foodMap[stripslashes($foodName)];
        // Relations super-catégories
        if (isset($structure['super-categorie'])) {
            foreach ($structure['super-categorie'] as $superCategoryName) {
                $superCategoryId = $foodMap[stripslashes($superCategoryName)] ;
                if ($superCategoryId !== null) {
                    insertSuperFood($pdo, $foodId, $superCategoryId);
                }
            }
        }

        // Relations sous-catégories
        if (isset($structure['sous-categorie'])) {
            foreach ($structure['sous-categorie'] as $subCategoryName) {
                $subCategoryId = $foodMap[stripslashes($subCategoryName)];
                if ($subCategoryId !== null) {
                    insertSubFood($pdo, $foodId, $subCategoryId);
                }
            }
        }
        
    }

    

    // Insertion des recettes et liaison avec les aliments
    foreach ($Recettes as $Recette) {
        $recipeData = [
            'title'       => stripslashes($Recette['titre']),
            'ingredients' => stripslashes($Recette['ingredients']),
            'preparation' => stripslashes($Recette['preparation']),
            'photo'       => generatePhotoName($Recette['titre'])
        ];
    
        $recipeId = insertRecipe($pdo, $recipeData);
        
        $uniqueFoodNames = array_unique($Recette['index']) ;
        foreach ($uniqueFoodNames as $foodName) {
            $foodId = $foodMap[stripslashes($foodName)] ?? null;
            if ($foodId !== null) {
                linkRecipeToFood($pdo, $recipeId, $foodId);
            }
        }
    }
    

    echo " <br>   *****  Données insérées avec succès ! ***** <br>";
    

} catch (PDOException $e) {
    // Gestion des erreurs : affiche l'erreur et termine le script
    echo "ERREUR lors de l'installation: " . $e->getMessage() . "\n";
    exit(1);
}
   
    