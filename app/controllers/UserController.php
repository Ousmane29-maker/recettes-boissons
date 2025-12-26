<?php

class UserController extends Controller{
   
    public function showRegisterPage() {
        $this->render("user/register",
        ['page_css_file' => 'register.css']
        );
    }

    
    public function subscribe() {
        // Ici on récupérera le JSON envoyé par le JS
        // Check si mail existe déjà, hachage du mot de passe, insertion en BDD
    }
}

?>