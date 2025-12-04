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
                                data-path="<?= $partialPath ?>"
                                onclick="toggleSubCategories(this)">
                            <span class="toggle-icon">▼</span>
                        </button>
                        
                        <!-- Container pour les sous-catégories (chargées en AJAX) -->
                        <div class="subcategories-container" style="display: none;"></div>
                    </div>
                    
                <?php endforeach; ?>
                
            
        </div>
    </div>
    <script>
/**
 * Toggle l'affichage des sous-catégories (AJAX)
 */
function toggleSubCategories(button) {
    const foodId = button.getAttribute('data-food-id');
    const currentPath = button.getAttribute('data-path');
    const container = button.parentElement.querySelector('.subcategories-container');
    const icon = button.querySelector('.toggle-icon');
    
    // Si déjà ouvert, fermer
    if (container.style.display === 'block') {
        container.style.display = 'none';
        icon.textContent = '▼';
        container.innerHTML = ''; // Vider le contenu
        return;
    }
    
    // Sinon, charger les sous-catégories en AJAX
    icon.textContent = '⏳'; // Icône de chargement
    
    // Requête AJAX
    fetch(`index.php?page=recipe&action=getSubCategories&food_id=${foodId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.subCategories.length > 0) {
                // Construire le HTML des sous-catégories
                let html = '<ul class="subcategories-list">';
                
                data.subCategories.forEach(subCat => {
                    const newPath = currentPath + '-' + subCat.food_id;
                    html += `
                        <li class="subcategory-item">
                            <a href="index.php?page=recipe&action=list&path=${newPath}">
                                ${subCat.food_name}
                                
                            </a>
                        </li>
                    `;
                });
                
                html += '</ul>';
                
                // Insérer dans le container
                container.innerHTML = html;
                container.style.display = 'block';
                icon.textContent = '▲';
                
            } else {
                // Aucune sous-catégorie
                container.innerHTML = '<div class="subcategories-empty">Aucune sous-catégorie disponible</div>';
                container.style.display = 'block';
                icon.textContent = '▲';
            }
        })
        .catch(error => {
            console.error('Erreur AJAX:', error);
            container.innerHTML = '<div class="subcategories-error">Erreur de chargement</div>';
            container.style.display = 'block';
            icon.textContent = '▼';
        });
}
</script>