<!-- Section Navigation -->
<div class="navigation-section">
        <h2 class="navigation-title">Naviguer pour plus de précision</h2>
        
        <!-- Breadcrumb horizontal -->
        <div class="breadcrumb-navigation">
                <!-- Afficher chaque élément du breadcrumb -->
                <?php 
                $pathArray = explode('-', $currentPath);
                
                foreach ($breadcrumb as $index => $crumb): 
                    $isLast = ($index === count($breadcrumb) - 1);
                    $partialPath = implode('-', array_slice($pathArray, 0, $index + 1));
                ?>
                    
                    <?php if ($index > 0): ?>
                        <span class="breadcrumb-arrow">›</span>
                    <?php endif; ?>
                    
                    <div class="breadcrumb-item" data-food-id="<?= $crumb['id'] ?>">
                        <!-- Lien cliquable : recharge la page -->
                        <a href="index.php?page=recipe&action=list&path=<?= $partialPath ?>" 
                           class="breadcrumb-link <?= $isLast ? 'active' : '' ?>">
                            <?= htmlspecialchars($crumb['name']) ?>
                        </a>
                        
                        <!-- Bouton déplier : AJAX -->
                        <button class="breadcrumb-toggle" 
                                data-food-id="<?= $crumb['id'] ?>"
                                data-path="<?= $partialPath ?>">
                            <span class="toggle-icon">▼</span>
                        </button>
                        
                        <!-- Container pour les sous-catégories (chargées en AJAX) -->
                        <div class="subcategories-container" style="display: none;"></div>
                    </div>
                    
                <?php endforeach; ?>
                
            
        </div>
    </div>
