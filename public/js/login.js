/**
 * Script de gestion de la connexion utilisateur et synchronisation des favoris
 */

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');

    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(loginForm);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('index.php?page=user&action=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (result.success) {
                    await syncLocalFavorites();
                    window.location.href = "index.php?page=home";
                } else {
                    const errorDisplay = document.getElementById('login-error');
                    errorDisplay.textContent = result.message;
                    document.getElementById('password').value = "";
                    document.getElementById('password').focus();
                }
            } catch (error) {
                console.error("Erreur de connexion:", error);
                const errorDisplay = document.getElementById('login-error');
                if (errorDisplay) {
                    errorDisplay.textContent = "Impossible de se connecter au serveur . Veuillez vérifier votre connexion internet ou réessayer plus tard.";
                }
            }
        });
    }
});

/**
 * Synchronise les favoris stockés localement avec la base de données
 */
async function syncLocalFavorites() {
    const storageKey = 'guest_favorites';
    const localFavs = JSON.parse(localStorage.getItem(storageKey)) || [];
    if (localFavs.length > 0) {
        try {
            const response = await fetch('index.php?page=user&action=syncFavorites', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ recipe_ids: localFavs })
            });
            const result = await response.json();
            if (result.success) {
                console.log("Favoris synchronisés avec succès.");
                localStorage.removeItem(storageKey);
            }
        } catch (error) {
            console.error("Erreur lors de la synchronisation des favoris :", error);
        }
    }
}