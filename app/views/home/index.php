<!-- 
    Vue de la page d'accueil
    
    PRINCIPE :
    - Reçoit les données du controller ($popularRecipes, $stats)
    - Affiche le HTML
    - Ne contient PAS de logique métier
-->

<div class="container">
    <!-- Hero Section -->
    <section class="hero">
        <h1>🍹 Découvrez des miliers de recettes de boissons</h1>
        <p>Explorez notre collection de cocktails et boissons, recherchez par ingrédients, et créez votre bibliothèque de recettes préférées.</p>
        <div class="hero-cta">
            <a href="index.php?page=recipe&action=list" class="btn btn-primary btn-large">
                Explorer les recettes
            </a>
            
            <?php if (!$this->isLoggedIn()): ?>
                <!-- Si l'utilisateur n'est PAS connecté, afficher le bouton d'inscription -->
                <a href="index.php?page=user&action=showRegisterPage" class="btn btn-secondary btn-large">
                    Créer un compte gratuit
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h3>Recherche intelligente</h3>
            <p>Trouvez des recettes en fonction des ingrédients que vous avez, avec système d'autocomplétion et filtres avancés.</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">📚</div>
            <h3>Navigation hiérarchique</h3>
            <p>Explorez les recettes par catégories d'aliments : fruits, alcools, produits laitiers et bien plus encore.</p>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">❤️</div>
            <h3>Recettes préférées</h3>
            <p>Créez votre collection personnelle en sauvegardant vos cocktails et boissons favoris.</p>
        </div>
    </div>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['total_recipes']; ?>+</div>
                <div class="stat-label">Recettes disponibles</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['total_ingredients']; ?>+</div>
                <div class="stat-label">Ingrédients référencés</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['total_categories']; ?>+</div>
                <div class="stat-label">Catégories d'aliments</div>
            </div>
        </div>
    </section>

    <!-- Preview Section -->
    <section class="preview-section">
        <h2>Recettes populaires</h2>
        <p class="subtitle">Découvrez quelques-unes de nos recettes les plus appréciées</p>
        
        <div class="recipes-grid">
            <?php foreach ($popularRecipes as $recipe): ?>
                <!-- Afficher chaque recette -->
                <div class="recipe-card">
                    <div class="recipe-image">
                        <?php 
                        // Vérifier si l'image existe
                        $imagePath = PUBLIC_PATH . '/' . PHOTOS_PATH . $recipe['photo'];
                        if (file_exists($imagePath)): 
                            ?>
                                <img class="recipe-image" src="<?php echo PHOTOS_PATH . $recipe['photo']; ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                            <?php else: ?>
                                <img src="<?= 'https://placehold.co/500x300?text=...' ?>" alt="Photo">
                            <?php endif; ?>
                        </div>
                        <div class="recipe-content">
                            <h3 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h3>
                            <p class="recipe-preparation">
                                <strong>Préparation:</strong><br>
                                <?= substr($recipe['preparation'], 0, 100) ?>...
                            </p>
                            <div class="recipe-actions">
                                <button class="show-recipe btn btn-primary btn-sm" data-recipe-id="<?= $recipe['recipe_id'] ?>" >
                                    Voir la recette
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        
            <div class="view-all">
                <a href="index.php?page=recipe&action=list" class="btn btn-primary btn-large">
                    Voir toutes les recettes
                </a>
            </div>

            </div>
            <!-- Container pour l'affichage en details d'une recette -->
            <div class="recipe-detail-container" style="display: none;"> </div>
        </section>
        
        <!-- CTA Banner -->
        <?php if (!$this->isLoggedIn()): ?>
            <!-- Afficher seulement si l'utilisateur n'est PAS connecté -->
            <section class="cta-banner">
                <h2>Prêt à commencer ?</h2>
                <p>Créez votre compte gratuitement et commencez à sauvegarder vos recettes préférées dès aujourd'hui !</p>
                <a href="index.php?page=user&action=showRegisterPage" class="btn btn-white btn-large">
                    S'inscrire gratuitement
                </a>
            </section>
        <?php endif; ?>