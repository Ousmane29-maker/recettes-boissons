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
    document.addEventListener('click', (e) => {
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
        if (container.style.display !== 'none' && !container.contains(e.target)) {
            closeRecipeDetail();
            return;
        }
        // Favoris
        const favoriteActionBtn = e.target.closest('.add-cancel-favorite');
        if (favoriteActionBtn) {
            processFavoriteUpdate(favoriteActionBtn);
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
function processFavoriteUpdate(favBtn) {
    const recipeId = favBtn.dataset.recipeId;
    if (IS_CONNECTED) { 
        // Mode connecté : Envoi au serveur PHP (Base de données)
        fetch(`index.php?page=favorite&action=toggle&recipe_id=${recipeId}`) 
            .then(res => res.json())
            .then(data => {
                if(data.status === 'added') {
                    updateBtnToFavorite(favBtn);
                } else {
                    updateBtnToNormal(favBtn);
                }
            });
        // TODO: Gerer le badge pour ce cas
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
function updateBadgeCount() {
    const badge = document.querySelector('.favorites-badge');
    if (!badge) return;

    const guestFavs = JSON.parse(localStorage.getItem('guest_favorites')) || [];
    const count = guestFavs.length;

    badge.textContent = count;
    badge.style.display = count > 0 ? 'inline-block' : 'none';
}