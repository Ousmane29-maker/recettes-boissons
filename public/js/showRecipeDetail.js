document.addEventListener('DOMContentLoaded', () => {    
    initShowRecipeDetail();
});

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
    });
}

function showRecipeDetail(recipeId) {
    fetch(`index.php?page=recipe&action=getRecipeDetail&recipe_id=${recipeId}`)
    .then(res => res.text())
    .then(html => {
        const container = document.querySelector('.recipe-detail-container');
        container.innerHTML = html;
        container.style.display = 'block';
    });
}

function closeRecipeDetail() {
    const container = document.querySelector('.recipe-detail-container');
    if (container) {
        container.style.display = 'none';
        container.innerHTML = ''; 
    }
}

