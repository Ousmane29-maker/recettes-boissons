<?php
/**
 * Vue : Liste des recettes avec filtrage par aliment
 */

 require_once VIEWS_PATH . '/layouts/brows.php'; // Inclure le layout de navigation
?>

<!-- Section des Recettes -->
<div class="recipes-section">
        <div class="recipes-header">
            <div>
                <h1 class="recipes-title">
                    <?php if ($currentFood): ?>
                        Recettes avec <?= htmlspecialchars($currentFood['food_name']) ?>
                    <?php else: ?>
                        Toutes les recettes
                    <?php endif; ?>
                </h1>
                <p class="recipes-count"><?= count($recipes) ?> recettes disponibles</p>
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
                                     alt="<?= htmlspecialchars($recipe['title']) ?>">
                            <?php else: ?>
                                <span style="font-size: 60px;">🍹</span>
                            <?php endif; ?>
                        </div>
                        <div class="recipe-content">
                            <h3 class="recipe-title"><?= htmlspecialchars($recipe['title']) ?></h3>
                            <p class="recipe-ingredients">
                                <?= htmlspecialchars(substr($recipe['ingredients'], 0, 100)) ?>...
                            </p>
                            <div class="recipe-actions">
                                <a href="index.php?page=recipe&action=detail&id=<?= $recipe['recipe_id'] ?>" 
                                   class="btn btn-primary btn-sm">
                                    Voir la recette
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Aucune recette trouvée -->
                <div class="empty-state">
                    <div class="empty-state-icon">🔍</div>
                    <h3>Aucune recette trouvée</h3>
                    <p>Il n'y a pas de recettes pour cette catégorie.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
</div>

</section>