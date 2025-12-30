<div class="auth-wrapper">
<section class="register-container ">
    <h2>Création de compte</h2>
    <form id="register-form" novalidate>
        
        <div class="form-group">
            <label for="login">Identifiant *</label>
            <input type="text" id="login" name="login" required>
            <span id="error-login" class="error-message"></span>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe *</label>
            <input type="password" id="password" name="password" placeholder="********" required>
            <span id="error-password" class="error-message"></span>
        </div>

    
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom">
            <span id="error-nom" class="error-message"></span>
        </div>
        <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom">
                <span id="error-prenom" class="error-message"></span>
        </div>
       

        <div class="form-group">
            <label>Sexe</label>
            <div class="radio-inline">
                <input type="radio" name="sexe" value="M" id="sexe-h"> <label for="sexe-h">Homme</label>
                <input type="radio" name="sexe" value="F" id="sexe-f"> <label for="sexe-f">Femme</label>
            </div>
            <span id="error-sexe" class="error-message"></span>
        </div>

        <div class="form-group">
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" placeholder="12 rue des Fleurs">
            <span id="error-adresse" class="error-message"></span>
        </div>


         <div class="form-group">
            <label for="cp">Code Postal</label>
            <input type="text" id="cp" name="cp" placeholder="54000" maxlength="5">
            <span id="error-cp" class="error-message"></span>
        </div>
        <div class="form-group">
            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville" placeholder="Nancy">
            <span id="error-ville" class="error-message"></span>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
            <span id="error-email" class="error-message"></span>
        </div>

        <div class="form-group">
            <label for="date_naissance">Date de naissance</label>
            <input type="date" id="date_naissance" name="date_naissance">
            <span id="error-date_naissance" class="error-message"></span>
        </div>

        <div class="form-group">
            <label for="tel">Téléphone</label>
            <input type="tel" id="tel" name="tel" placeholder="06 12 34 56 78">
            <span id="error-tel" class="error-message"></span>
        </div>

        <div class="form-actions">
            <button type="submit" id="btn-register" class ="btn btn-primary btn-submit-full">S'inscrire</button>
        </div>
    
    </form>

    <div class="auth-switch">
        <p>Vous avez déjà un compte ? <a href="index.php?page=user&action=showLoginPage">Se connecter</a></p>
    </div>
</section>
</div>