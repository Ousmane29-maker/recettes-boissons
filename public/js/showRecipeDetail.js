/**
 * État de connexion de l'utilisateur.
 * Convertit la chaîne de caractères du data-attribute HTML en véritable booléen.
 */
const IS_CONNECTED = document.body.dataset.connected === 'true';

/**
 * Point d'entrée principal.
 * Initialise les écouteurs d'événements et le badge une fois le DOM chargé.
 */
document.addEventListener('DOMContentLoaded', () => {    
    initShowRecipeDetail();
    updateBadgeCount(); 
});

/**
 * Gère la délégation d'événements globale pour les actions sur les recettes.
 * Évite de poser des écouteurs sur chaque bouton individuellement.
 */
function initShowRecipeDetail() {  
    document.addEventListener('click', async (e) => {
        const showButton = e.target.closest('.show-recipe');
        if (showButton) {
            const recipeId = showButton.dataset.recipeId;
            showRecipeDetail(recipeId);
            return; 
        }

        // Fermer en cliquant sur le bouton de fermeture
        const closeButton = e.target.closest('.close-recipe-detail');
        if (closeButton) {
            closeRecipeDetail();
            return; 
        }

        // Fermer en cliquant en dehors du conteneur
        const container = document.querySelector('.recipe-detail-container');
        if(container && container.style.display !== 'none' && !container.contains(e.target)) {
            closeRecipeDetail();
        }
        // Favoris
        const favoriteActionBtn = e.target.closest('.add-cancel-favorite');
        if (favoriteActionBtn) {
            await processFavoriteUpdate(favoriteActionBtn);
            return;
        }
       
        const clickedFavLink = e.target.closest('.btn-nav-fav');
        if (clickedFavLink) {
            handleGuestFavoritesNavigation(e, clickedFavLink);
            return; 
        }
    });
}

/**
 * Récupère le HTML des détails d'une recette via AJAX et l'affiche.
 * @param {string} recipeId - L'identifiant de la recette.
 */
function showRecipeDetail(recipeId) {
    fetch(`index.php?page=recipe&action=getRecipeDetail&recipe_id=${recipeId}`)
    .then(res => res.text())
    .then(html => {
        const container = document.querySelector('.recipe-detail-container');
        container.innerHTML = html;
        container.style.display = 'block';

        const favBtn = container.querySelector('.add-cancel-favorite');
        // SI L'UTILISATEUR N'EST PAS CONNECTÉ
        if (!IS_CONNECTED) {
            let guestFavs = JSON.parse(localStorage.getItem('guest_favorites')) || [];
            if (guestFavs.includes(recipeId)) {
                const favoriteActionBtn =container.querySelector('.add-cancel-favorite');
                updateBtnToFavorite(favoriteActionBtn);
            }
        }
    });
}

/**
 * Ferme la vue détaillée et nettoie le contenu pour libérer de la mémoire.
 */
function closeRecipeDetail() {
    const container = document.querySelector('.recipe-detail-container');
    if (container) {
        container.style.display = 'none';
        container.innerHTML = ''; 
    }
}

/**
 * Dirige l'action de favoris vers le bon système (BDD ou LocalStorage).
 * @param {HTMLElement} favBtn - Le bouton cliqué.
 */
async function processFavoriteUpdate(favBtn) {
    const recipeId = favBtn.dataset.recipeId;
    if (IS_CONNECTED) {
        try {
            const response = await fetch(`index.php?page=favorite&action=toggle&recipe_id=${recipeId}`);
            const data = await response.json();

            if (data.success) {
                if (data.isFavorite) {
                    updateBtnToFavorite(favBtn);
                } else {
                    updateBtnToNormal(favBtn);
                    removeCardIfInFavoritePage(recipeId);
                }
                await updateBadgeCount(); 
            }
        } catch (error) {
            console.error("Erreur détectée :", error);
        }
    } else {
        toggleGuestFavorite(recipeId, favBtn);
    }
}

/**
 * Ajoute ou retire un ID de recette du LocalStorage et met à jour l'interface.
 * @param {string} recipeId - ID de la recette.
 * @param {HTMLElement} favBtn - Le bouton à modifier.
 */
function toggleGuestFavorite(recipeId, favBtn){
    let guestFavs = JSON.parse(localStorage.getItem('guest_favorites')) || [];   

    if(guestFavs.includes(recipeId)){
        guestFavs = guestFavs.filter(favId => favId !== recipeId); //retire recipeId
        updateBtnToNormal(favBtn);
        removeCardIfInFavoritePage(recipeId);
    }else{
        guestFavs.push(recipeId);
        updateBtnToFavorite(favBtn);
    }
    localStorage.setItem('guest_favorites', JSON.stringify(guestFavs));
    updateBadgeCount(); // update du badge
}

/**
 * Modifie l'apparence du bouton pour l'état "Déjà en favori".
 */
function updateBtnToFavorite(btn) {
    btn.textContent = "Retirer des favoris";
    btn.classList.add('is-favorite', 'btn-danger');
    btn.classList.remove('btn-primary');
}

/**
 * Modifie l'apparence du bouton pour l'état "Normal" 
 */
function updateBtnToNormal(btn) {
    btn.textContent = "Ajouter en favoris";
    btn.classList.remove('is-favorite', 'btn-danger');
    btn.classList.add('btn-primary');
}


/**
 * Calcule le nombre de favoris et met à jour le badge de notification.
 * Gère l'affichage (caché si 0).
 */
async function updateBadgeCount() {
    const badge = document.querySelector('.favorites-badge');
    if (!badge) return;
    let count = 0;
    if (IS_CONNECTED) {
        // Mode connecté : On demande le compte au serveur
        try {
            const response = await fetch('index.php?page=favorite&action=getCount');
            const data = await response.json();
            count = data.count;
        } catch (e) {
            console.error("Erreur badge:", e);
        }
    } else {
        // Mode invité : LocalStorage
        const guestFavs = JSON.parse(localStorage.getItem('guest_favorites')) || [];
        count = guestFavs.length;
    }

    badge.textContent = count;
    badge.style.display = count > 0 ? 'inline-block' : 'none';
}


/**
 * @param {Event} e - L'objet événement pour stopper la redirection
 * @param {HTMLElement} element - Le lien cliqué
 * Redirige l'invité vers la page des favoris en incluant les IDs du localStorage
 */
function handleGuestFavoritesNavigation(e, element) {
    if (!IS_CONNECTED) {
        e.preventDefault();
        const guestFavs = JSON.parse(localStorage.getItem('guest_favorites')) || [];
        if (guestFavs.length > 0) {
            const ids = guestFavs.join(',');
            window.location.href = element.href + `&ids=${ids}`;
        } else {
            window.location.href = element.href + `&ids=none`;
        }
    }
}

/**
 * Supprime la carte de la recette (qui vient d'être retirer) de l'affichage si on est sur la page favoris.
 * @param {string} recipeId - ID de la recette à retirer.
 */
function removeCardIfInFavoritePage(recipeId) {
    // On vérifie si l'URL contient "favorite" (donc si on est sur la page des favoris)
    const isFavoritePage = window.location.href.includes('favorite');
    if (isFavoritePage) {
        closeRecipeDetail();
        const showBtn = document.querySelector(`.show-recipe[data-recipe-id="${recipeId}"]`);
        const card = showBtn ? showBtn.closest('.recipe-card') : null;

        if (card) {
            card.classList.add('recipe-card-fade-out'); // CSS de transition plus cool
            setTimeout(() => {
                card.remove();
                const countText = document.querySelector('.recipes-count');
                const remaining = document.querySelectorAll('.recipe-card').length;
                countText.textContent = `${remaining} recettes sauvegardées`;
                if (remaining === 0) {
                    const grid = document.querySelector('.recipes-grid'); 
                    if (grid) {
                        grid.innerHTML = `
                            <div class="empty-state">
                                <div class="empty-state-icon">🔍</div>
                                <h3>Aucune recette trouvée</h3>
                            </div>
                        `;
                    }
                }
                
            }, 300);
        }
    }
}