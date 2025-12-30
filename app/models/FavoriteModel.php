<?php

/**
 * Modèle pour la gestion des recettes favorites d'un utilisateur connecté
 * Gère l'accès et les manipulations de la table FAVORITE_RECIPE
 */
class FavoriteModel {
    
    protected PDO $pdo;
    
    /**
     * Constructeur : établit la connexion à la base de données
     */
    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function add($userId, $recipeId) {
        $sql = "INSERT IGNORE INTO FAVORITE_RECIPE (user_id, recipe_id) VALUES (:user_id, :recipe_id)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':user_id' => $userId, ':recipe_id' => $recipeId]);
    }
    
    public function exists($userId, $recipeId) {
        $sql = "SELECT COUNT(*) FROM FAVORITE_RECIPE WHERE user_id = :user_id AND recipe_id = :recipe_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':recipe_id' => $recipeId]);
        return $stmt->fetchColumn() > 0;
    }

    public function remove($userId, $recipeId) {
        $sql = "DELETE FROM FAVORITE_RECIPE WHERE user_id = :user_id AND recipe_id = :recipe_id";
        return $this->pdo->prepare($sql)->execute([':user_id' => $userId, ':recipe_id' => $recipeId]);
    }

    public function countByUser($userId) {
        $sql = "SELECT COUNT(*) FROM FAVORITE_RECIPE WHERE user_id = :uid";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn();
    }

}