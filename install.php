<?php

require_once __DIR__ . '/data/Donnees.inc.php';
require_once __DIR__ . '/core/Database.php';
function insertFood(PDO $pdo, string $foodName): int {
    $stmt = $pdo->prepare("INSERT INTO FOOD (food_name) VALUES (:food_name)");
    $stmt->execute([':food_name' => $foodName]);
    return (int)$pdo->lastInsertId();
}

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

function generatePhotoName(string $title): string {
    $cleanString = stripslashes($title);
    // 1. Enlever les accents et les caractères non-ASCII
    $cleanString = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $cleanString);
    // 3. Suppression des caractères spéciaux
    $cleanString = preg_replace('/[^a-zA-Z0-9\s]+/', '', $cleanString);
    // 4. Conversion en minuscules
    $cleanString = strtolower($cleanString);
    // 5. Remplacement des espaces par des underscores
    $cleanString = str_replace(' ', '_', $cleanString);
    return ucfirst($cleanString) . '.jpg';
}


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

try {
    echo " Début de l'installation de la base de données... <br> <br>";
    
    $pdo = Database::getConnection();
     
    // Delete tables if they exist in the correct order
    $pdo->exec("DROP TABLE IF EXISTS FAVORITE_RECIPE");
    $pdo->exec("DROP TABLE IF EXISTS USER_ADDRESS");
    $pdo->exec("DROP TABLE IF EXISTS RECIPE_FOOD");
    $pdo->exec("DROP TABLE IF EXISTS FOOD_SUB_CATEGORY");
    $pdo->exec("DROP TABLE IF EXISTS FOOD_SUPER_CATEGORY");
    $pdo->exec("DROP TABLE IF EXISTS USER");
    $pdo->exec("DROP TABLE IF EXISTS RECIPE");
    $pdo->exec("DROP TABLE IF EXISTS FOOD");
   
    
    // 1. Table RECIPE
    $pdo->exec("
        CREATE TABLE RECIPE (
            recipe_id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            ingredients TEXT NULL,
            preparation TEXT NOT NULL,
            photo VARCHAR(255) NULL
        )");
    echo "Table RECIPE créée avec succès. <br>";
    
    // 2. Table FOOD
    $pdo->exec("
        CREATE TABLE FOOD (
            food_id INT AUTO_INCREMENT PRIMARY KEY,
            food_name VARCHAR(100) NOT NULL UNIQUE
        )");
     echo "Table FOOD créée avec succès. <br>";   
    
    // 3. Table FOOD_SUPER_CATEGORY
    $pdo->exec("
        CREATE TABLE FOOD_SUPER_CATEGORY (
            food_id INT NOT NULL,
            super_food_id INT NOT NULL,
            PRIMARY KEY (food_id, super_food_id),
            FOREIGN KEY (food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE,
            FOREIGN KEY (super_food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE
        )");
    echo "Table FOOD_SUPER_CATEGORY créée avec succès.\n";

    // 4. Table FOOD_SUB_CATEGORY
    $pdo->exec("
        CREATE TABLE FOOD_SUB_CATEGORY (
            food_id INT NOT NULL,
            sub_food_id INT NOT NULL,
            PRIMARY KEY (food_id, sub_food_id),
            FOREIGN KEY (food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE,
            FOREIGN KEY (sub_food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE
        )");
    echo "Table FOOD_SUB_CATEGORY créée avec succès. <br>";

    // 5. Table RECIPE_FOOD
    $pdo->exec("
        CREATE TABLE RECIPE_FOOD (
            recipe_id INT NOT NULL,
            food_id INT NOT NULL,
            PRIMARY KEY (recipe_id, food_id),
            FOREIGN KEY (recipe_id) REFERENCES RECIPE(recipe_id) ON DELETE CASCADE,
            FOREIGN KEY (food_id) REFERENCES FOOD(food_id) ON DELETE CASCADE
        )");
    echo "Table RECIPE_FOOD créée avec succès. <br>";
    

    // 6. Table USER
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
    
    // 7. Table USER_ADDRESS
    $pdo->exec("
        CREATE TABLE USER_ADDRESS (
            user_id INT PRIMARY KEY,
            address VARCHAR(255) NULL,
            postal_code VARCHAR(10) NULL,
            city VARCHAR(100) NULL,
            FOREIGN KEY (user_id) REFERENCES USER(user_id) ON DELETE CASCADE
        )");
    echo "Table USER_ADDRESS créée avec succès. <br>";   
    
    // 8. Table FAVORITE_RECIPE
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

    

    //Insert data on Donnees.inc.php 

    // Insert Foods
    $foodNamesToInsert = array_keys($Hierarchie);
    $foodMap = []; // <-- Initialisation de la Map FoodName => FoodId
    foreach ($foodNamesToInsert as $foodName) {
        $cleanedFoodName = stripslashes($foodName);
        $foodId = insertFood($pdo, $cleanedFoodName); // <-- Insertion et récupération de l'ID
        $foodMap[$cleanedFoodName] = $foodId; // <-- Stockage de l'ID dans la Map
    }

   
    foreach($Hierarchie as $foodName => $structure){
        $foodId = $foodMap[stripslashes($foodName)];
        // Insert Super Categories
        if (isset($structure['super-categorie'])) {
            foreach ($structure['super-categorie'] as $superCategoryName) {
                $superCategoryId = $foodMap[stripslashes($superCategoryName)] ;
                if ($superCategoryId !== null) {
                    insertSuperFood($pdo, $foodId, $superCategoryId);
                }
            }
        }

        // Insert Sub Categories
        if (isset($structure['sous-categorie'])) {
            foreach ($structure['sous-categorie'] as $subCategoryName) {
                $subCategoryId = $foodMap[stripslashes($subCategoryName)];
                if ($subCategoryId !== null) {
                    insertSubFood($pdo, $foodId, $subCategoryId);
                }
            }
        }
        
    }

    

    // Insert Recipe
    foreach ($Recettes as $Recette) {
        // Prepare recipe data
        $recipeData = [
            'title'       => stripslashes($Recette['titre']),
            'ingredients' => stripslashes($Recette['ingredients']),
            'preparation' => stripslashes($Recette['preparation']),
            'photo'       => generatePhotoName($Recette['titre'])
        ];
    
        // Insert recipe and get its ID
        $recipeId = insertRecipe($pdo, $recipeData);
        
    
        // Link foods to recipe
        $uniqueFoodNames = array_unique($Recette['index']) ; // Pour éviter les doublons
        foreach ($uniqueFoodNames as $foodName) {
            $foodId = $foodMap[stripslashes($foodName)] ?? null;
            if ($foodId !== null) {
                linkRecipeToFood($pdo, $recipeId, $foodId);
            }
        }
    }
    

    echo " <br>   *****  Données insérées avec succès ! ***** <br>";
    

} catch (PDOException $e) {
    echo "ERREUR lors de l'installation: " . $e->getMessage() . "\n";
    exit(1);
}
   
    