
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/layout.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/components.css">
    <?php if (isset($page_css_file)): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>css/<?= $page_css_file ?>">
    <?php endif; ?>
    
</head>
<body data-connected="<?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>">
    <!-- Header du site -->
    <div class="container">
        <header>
            <div class="logo">
                <a href="<?php echo BASE_URL; ?>">RecettesBoissons</a>
            </div>
            <nav>
                <a href="<?php echo BASE_URL; ?>">Accueil</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=recipe&action=list">Parcourir les recettes</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=search">Recherche avancée</a>
                
                <a class="btn-nav-fav" href="<?php echo BASE_URL; ?>index.php?page=favorite&action=list">
                    Mes recettes préférées 
                    <span class="favorites-badge" style="display: none;"></span>
                </a>
            </nav>
            <div class="user-section">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Utilisateur connecté -->
                    <span>Bonjour, <?php echo htmlspecialchars($_SESSION['login']); ?> !</span>
                    <a href="<?php echo BASE_URL; ?>index.php?page=user&action=profile" class="btn btn-secondary">Mon profil</a>
                    <a href="<?php echo BASE_URL; ?>index.php?page=user&action=logout" class="btn btn-primary">Déconnexion</a>
                <?php else: ?>
                    <!-- Utilisateur non connecté -->
                    <a href="<?php echo BASE_URL; ?>index.php?page=user&action=showLoginPage" class="btn btn-secondary">Connexion</a>
                    <a href="<?php echo BASE_URL; ?>index.php?page=user&action=showRegisterPage" class="btn btn-primary">Inscription</a>
                <?php endif; ?>
            </div>
        </header>
        


        