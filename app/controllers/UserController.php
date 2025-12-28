<?php

class UserController extends Controller{
   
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
}

?>