<div class="auth-wrapper">
    <div class="login-container" novalidate> 
        <h2>Connexion</h2>

        <?php if (isset($status) && $status == 1): ?>
            <p class="alert alert-success">Inscription réussie ! Vous pouvez maintenant vous connecter.</p>
        <?php endif; ?>

        <form id="login-form">
            <div class="form-group">
                <label for="login">Identifiant</label>
                <input type="text" name="login" id="login">
                <span id="error-login" class="error-message"></span>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password">
                <span id="error-password" class="error-message"></span>
            </div>

            <button type="submit" id="btn-log" class="btn btn-primary btn-submit-full">Se connecter</button>
        </form>

        <?php if (!isset($status) || $status == 0): ?>
            <p class="auth-switch">
                Pas encore de compte ? <a href="index.php?page=user&action=showRegisterPage">Inscrivez-vous ici</a>
            </p>
        <?php endif; ?>
        
    </div>
</div>