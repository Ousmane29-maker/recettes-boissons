<?php

class UserController extends Controller{

    public function logout() {
        $_SESSION = array();
        session_destroy();
        $this->redirect('index.php?page=home');
    }
   
    public function showRegisterPage() {
        $this->render("user/register",
        ['page_css_file' => 'register.css']
        );
    }

    

    public function subscribe() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        try {
            if (empty($data)) throw new Exception("Aucune donnée reçue.");
            require_once MODELS_PATH .'/UserModel.php';
            $userModel = new UserModel();
            $this->validateUserAvailability($userModel, $data['login']);
            $userModel->register($data);
            $this->jsonResponse(true, "Inscription réussie !");
    
        } catch (Exception $e) {
            $this->jsonResponse(false, $e->getMessage());
        }
    }
    
    private function validateUserAvailability($model, $login) {
        if ($model->loginExists($login)) {
            echo json_encode(['success' => false, 'message' => 'Login déjà pris', 'field' => 'login']);
            exit;
        }
    }
    
    private function jsonResponse(bool $success, string $message) {
        echo json_encode(['success' => $success, 'message' => $message]);
        exit;
    }



    public function showLoginPage($params = []){
        $status = $params['success'] ?? 0;
        $this->render("user/login",
        [   'status' => $status,
            'page_css_file' => 'login.css']
        );
    }

    public function login() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        try {
            if (empty($data['login']) || empty($data['password'])) {
                throw new Exception("Veuillez remplir tous les champs.");
            }
    
            require_once MODELS_PATH .'/UserModel.php';
            $userModel = new UserModel();
            $user = $userModel->findByLogin($data['login']);
    
            if ($user && password_verify($data['password'], $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['login'] = $user['login'];
                $_SESSION['first_name'] = $user['first_name'];
                $this->jsonResponse(true, "Connexion réussie !");
            } else {
                throw new Exception("Identifiants incorrects.");
            }
        } catch (Exception $e) {
            $this->jsonResponse(false, $e->getMessage());
        }
    }

    public function syncFavorites() {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(false, "Utilisateur non connecté.");
        }
        $data = json_decode(file_get_contents('php://input'), true);
        $recipeIds = $data['recipe_ids'] ?? [];
    
        if (!empty($recipeIds)) {
            require_once MODELS_PATH . '/FavoriteModel.php';
            $favoriteModel = new FavoriteModel();
            foreach ($recipeIds as $recipeId) {
                $favoriteModel->add($_SESSION['user_id'], $recipeId);
            }
        }
        $this->jsonResponse(true, "Synchronisation réussie.");
    }

    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?page=user&action=showLoginPage');
        }
    
        require_once MODELS_PATH . '/UserModel.php';
        $model = new UserModel();
        $user = $model->getUserById($_SESSION['user_id']);
        $userAdress = $model->getUserAdressById($_SESSION['user_id']);
    
        $this->render('user/profile', [
            'user' => $user,
            'userAdress' => $userAdress,
            'page_css_file' => 'profile.css'

        ]);
    }

    public function updateProfile() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?page=user&action=showLoginPage');
        }
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $data = [
                'login'       => trim($_POST['login']),
                'new_password' => trim($_POST['new_password'] ?? ''),
                'last_name'   => trim($_POST['last_name']),
                'first_name'  => trim($_POST['first_name']),
                'gender'      => $_POST['gender'] ?? null,
                'email'       => trim($_POST['email']),
                'phone'       => trim($_POST['phone']),
                'address'     => trim($_POST['address']),
                'postal_code' => trim($_POST['postal_code']),
                'city'        => trim($_POST['city'])
            ];
    
            require_once MODELS_PATH . '/UserModel.php';
            $userModel = new UserModel();
    
            // 3. Vérification : le nouveau login n'est-il pas déjà pris par quelqu'un d'AUTRE ?
            // On utilise la fonction isLoginAvailableForUpdate que nous avons créée plus tôt
            if (!$userModel->isLoginAvailableForUpdate($data['login'], $userId)) {
                $this->redirect('index.php?page=user&action=profile&error=login_taken');
            }
    
            if ($userModel->updateProfile($userId, $data)) {
                $_SESSION['user_name'] = $data['login'];
                $this->redirect('index.php?page=user&action=profile&status=success');
            } else {
                $this->redirect('index.php?page=user&action=profile&status=db_error');
            }
        }
    }

}

?>