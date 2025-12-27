<?php

class UserController extends Controller{
   
    public function showRegisterPage() {
        $this->render("user/register",
        ['page_css_file' => 'register.css']
        );
    }

    

    // public function subscribe() {
    //     header('Content-Type: application/json');
    
    //     $json = file_get_contents('php://input');
    //     $data = json_decode($json, true);

    //     if (!$data) {
    //         echo json_encode(['success' => false, 'message' => 'Données invalides']);
    //         exit;
    //     }
    
    //     $userModel = new UserModel();
 
    //     if ($userModel->loginExists($data['login'])) {
    //         echo json_encode([
    //             'success' => false, 
    //             'message' => 'Ce login est déjà utilisé.',
    //             'field' => 'login'
    //         ]);
    //         exit; 
    //     }
    
    //     //$success = $userModel->register($data);
    //     $success = true;
    

    //     echo json_encode(['success' => $success]);
    //     exit; 
    // }

    public function subscribe() {
        header('Content-Type: application/json');
       
        echo json_encode(['success' => true, 'message' => 'Test réussi']);
        exit; 
    }

    public function showLoginPage(){
        $this->render("user/login",
        ['page_css_file' => 'login.css']
        );
    }
}

?>