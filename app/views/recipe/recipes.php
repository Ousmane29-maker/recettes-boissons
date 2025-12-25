<?php
    /**
     * Vue : Liste des recettes (Standard ou Favoris)
     */
    // On n'inclut le layout de navigation QUE si ce n'est pas la page favoris
    if (!$isFavoritePage) {
        require_once VIEWS_PATH . '/layouts/brows.php'; 
    }
?>

<!-- Section des Recettes -->
<div class="recipes-section">
        <div class="recipes-header">
        <div>
            <h1 class="recipes-title">
                <?php if ($isFavoritePage): ?>
                    Mes Recettes Préférées
                    <p class="recipes-count"><?= count($recipes) ?> recettes sauvegardées</p>
                <?php elseif ($currentFood): ?>
                    Recettes avec <?= htmlspecialchars($currentFood['food_name']) ?>
                    <p class="recipes-count"><?= count($recipes) ?> recettes disponibles</p>
                <?php else: ?>
                    Toutes les recettes
                    <p class="recipes-count"><?= count($recipes) ?> recettes disponibles</p>
                <?php endif; ?>
            </h1>
            
        </div>
        </div>
        
        <!-- Grille de recettes -->
        <div class="recipes-grid">
            <?php if (!empty($recipes)): ?>
                <?php foreach ($recipes as $recipe): ?>
                    <div class="recipe-card">
                        <div class="recipe-image">
                            <?php 
                            $imagePath = PUBLIC_PATH . '/' . PHOTOS_PATH . $recipe['photo'];
                            if (file_exists($imagePath)): 
                            ?>
                                <img src="<?= BASE_URL . PHOTOS_PATH . $recipe['photo'] ?>" 
                                     alt="<?= $recipe['title'] ?>">
                            <?php else: ?>
                                <img src="<?= 'https://placehold.co/500x300?text=...' ?>" alt="Photo">
                            <?php endif; ?>
                        </div>
                        <div class="recipe-content">
                            <h3 class="recipe-title"><?= $recipe['title'] ?></h3>
                            <p class="recipe-preparation">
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
            <?php else: ?>
                <!-- Aucune recette trouvée -->
                <div class="empty-state">
                    <div class="empty-state-icon">🔍</div>
                    <h3>Aucune recette trouvée</h3>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
    
</div>
<!-- Container pour l'affichage en details d'une recette -->
<div class="recipe-detail-container" style="display: none;"></div>

</section>