<div class="auth-wrapper">
    <section class="profile-container"> 
        <h2>Mon Profil</h2>
        
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <p class="text-success" style="font-size:0.8rem;">✓ Profil mis à jour !</p>
        <?php endif; ?>

        <form id="profile-form" action="index.php?page=user&action=updateProfile" method="POST">
            
        <div class="profile-row-container">
                <div class="profile-row">
                    <label>Identifiant :</label>
                    <span class="view-mode"><?= htmlspecialchars($user['login'] ?? 'Non renseigné') ?></span>
                    <input type="text" name="login" id="login" class="edit-mode d-none" value="<?= htmlspecialchars($user['login'] ?? '') ?>" required>
                </div>
                <small id="error-login" class="error-message" style="color: red;">
                    <?php if (isset($_GET['error']) && $_GET['error'] === 'login_taken'): ?>
                        Ce login est déjà utilisé par un autre utilisateur.
                    <?php endif; ?>
                </small>
            </div>

            <div class="profile-row-container">
                <div class="profile-row">
                    <label>Nom :</label>
                    <span class="view-mode"><?= htmlspecialchars($user['last_name'] ?? 'Non renseigné') ?></span>
                    <input type="text" name="last_name" id="nom" class="edit-mode d-none" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
                </div>
                <small id="error-nom" class="error-message"></small>
            </div>

            <div class="profile-row-container">
                <div class="profile-row">
                    <label>Prénom :</label>
                    <span class="view-mode"><?= htmlspecialchars($user['first_name'] ?? 'Non renseigné') ?></span>
                    <input type="text" name="first_name" id="prenom" class="edit-mode d-none" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>">
                </div>
                <small id="error-prenom" class="error-message"></small>
            </div>

            <div class="profile-row-container">
                <div class="profile-row">
                    <label>Sexe :</label>
                    <span class="view-mode">
                        <?php 
                            if (($user['gender'] ?? '') === 'M') echo 'Homme';
                            elseif (($user['gender'] ?? '') === 'F') echo 'Femme';
                            else echo 'Non renseigné';
                        ?>
                    </span>
                    <div class="edit-mode d-none gender-group">
                        <label class="gender-item">
                            <input type="radio" name="gender" value="M" <?= ($user['gender'] ?? '') === 'M' ? 'checked' : '' ?>> Homme
                        </label>
                        <label class="gender-item">
                            <input type="radio" name="gender" value="F" <?= ($user['gender'] ?? '') === 'F' ? 'checked' : '' ?>> Femme
                        </label>
                    </div>
                </div>
            </div>

            <div class="profile-row-container">
                <div class="profile-row">
                    <label>Ville :</label>
                    <span class="view-mode"><?= htmlspecialchars($userAdress['city'] ?? 'Non renseigné') ?></span>
                    <input type="text" name="city" id="ville" class="edit-mode d-none" value="<?= htmlspecialchars($userAdress['city'] ?? '') ?>">
                </div>
                <small id="error-ville" class="error-message"></small>
            </div>

            <div class="profile-row-container">
                <div class="profile-row">
                    <label>Code Postal :</label>
                    <span class="view-mode"><?= htmlspecialchars($userAdress['postal_code'] ?? 'Non renseigné') ?></span>
                    <input type="text" name="postal_code" id="cp" class="edit-mode d-none" value="<?= htmlspecialchars($userAdress['postal_code'] ?? '') ?>" maxlength="5">
                </div>
                <small id="error-cp" class="error-message"></small>
            </div>

            <div class="profile-row-container">
                <div class="profile-row">
                    <label>Email :</label>
                    <span class="view-mode"><?= htmlspecialchars($user['email'] ?? 'Non renseigné') ?></span>
                    <input type="email" name="email" id="email" class="edit-mode d-none" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                </div>
                <small id="error-email" class="error-message"></small>
            </div>

            <div class="profile-row-container">
                <div class="profile-row">
                    <label>Téléphone :</label>
                    <span class="view-mode"><?= htmlspecialchars($user['phone'] ?? 'Non renseigné') ?></span>
                    <input type="tel" name="phone" id="tel" class="edit-mode d-none" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                </div>
                <small id="error-tel" class="error-message"></small>
            </div>

            <div class="profile-row-container edit-mode d-none">
                <div class="profile-row">
                    <label>Nouveau Pass :</label>
                    <input type="password" name="new_password" id="password" placeholder="Laisser vide pour garder l'actuel">
                </div>
                <small id="error-password" class="error-message"></small>
            </div>

            <div class="profile-footer">
                <button type="button" id="btn-edit-mode" class="btn btn-primary">Modifier mon profil</button>
                
                <div id="edit-actions" class="d-none">
                    <button type="button" id="btn-cancel" class="btn btn-secondary">Annuler</button>
                    <button type="submit" class="btn btn-primary">Valider les changements</button>
                </div>
            </div>
        </form>
    </section>
</div>