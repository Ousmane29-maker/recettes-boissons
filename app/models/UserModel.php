<?php

/**
 * Modèle pour la gestion des utilisateurs
 * Gère l'accès et les manipulations de la table USER et USER_ADDRESS
 */
class UserModel {
    
    protected PDO $pdo;
    
    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    /**
     * Vérifie si un login est déjà présent en base
     */
    public function loginExists(string $login): bool {
        $sql = "SELECT COUNT(*) FROM USER WHERE login = :login";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':login' => $login]);
        return (int) $stmt->fetchColumn() > 0;
    }
    /**
    * Orchestre de l'inscription
    */
    public function register(array $data): bool {
        try {
            $this->pdo->beginTransaction();
            $userId = $this->insertUser($data);
            if ($userId > 0) {
                if (!$this->insertUserAddress($userId, $data)) {
                    throw new Exception("Erreur lors de l'enregistrement de l'adresse.");
                }
            } else {
                throw new Exception("Erreur lors de la création du compte utilisateur.");
            }
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw new Exception("Erreur : " . $e->getMessage());
        }
    }

   /**
    * Insere les donnees en dehors de l'adresse la table USER
    */
   private function insertUser(array $data): int {
       $sql = "INSERT INTO USER (login, password, email, last_name, first_name, gender, birth_date, phone) 
               VALUES (:login, :password, :email, :last_name, :first_name, :gender, :birth_date, :phone)";
       
       $stmt = $this->pdo->prepare($sql);
       $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

       return $stmt->execute([
        ':login'      => $data['login'],
        ':password'   => $hashedPassword,
        ':email'      => !empty($data['email']) ? $data['email'] : null,
        ':last_name'  => !empty($data['nom'])   ? $data['nom']   : null,
        ':first_name' => !empty($data['prenom'])? $data['prenom']: null,
        ':gender'     => !empty($data['sexe'])  ? $data['sexe']  : null,
        ':birth_date' => !empty($data['date_naissance']) ? $data['date_naissance'] : null, 
        ':phone'      => !empty($data['tel'])   ? $data['tel']   : null
    ]) ? (int)$this->pdo->lastInsertId() : 0;

   }

   /**
    * Insere l'adresse de l'utilisateur la table USER_ADDRESS
    */
   private function insertUserAddress(int $userId, array $data): bool {
       $sql = "INSERT INTO USER_ADDRESS (user_id, address, postal_code, city) 
               VALUES (:user_id, :address, :postal_code, :city)";
       
       $stmt = $this->pdo->prepare($sql);
       return $stmt->execute([
            ':user_id'     => $userId,
            ':address'     => !empty($data['adresse']) ? $data['adresse'] : null,
            ':postal_code' => !empty($data['cp'])      ? $data['cp']      : null,
            ':city'        => !empty($data['ville'])   ? $data['ville']   : null
       ]);
   }

   public function findByLogin(string $login) {
    $sql = "SELECT * FROM USER WHERE login = :login";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':login' => $login]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}