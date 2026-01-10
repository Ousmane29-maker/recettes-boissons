/**
 * Script de gestion dynamique des breadcrumbs dans RecettesBoissons
 */

document.addEventListener('DOMContentLoaded', () => {
  initBreadcrumbToggles();
});

/**
 * Utilisation de la délégation d'événements sur le document.
 * WHY : Permet de gérer les boutons créés dynamiquement via AJAX sans 
 * avoir à réattacher des écouteurs, tout en optimisant l'usage mémoire.
 */
function initBreadcrumbToggles() {
  document.addEventListener('click', (e) => {
    const button = e.target.closest('.breadcrumb-toggle');
    if (!button) 
        return;
    toggleSubCategories(button);
  });
}


/**
 * Ouvre ou ferme les sous-catégories associées à un bouton.
 * @param {HTMLElement} button - Bouton cliqué
 */
function toggleSubCategories(button) {
  const foodId = button.dataset.foodId;
  const currentPath = button.dataset.path;
  const container = button.parentElement.querySelector('.subcategories-container'); // Récupère "le bon" conteneur des sous-catégories
  const icon = button.querySelector('.toggle-icon');

  if (container.style.display === 'block') {
    closeSubCategories(container, icon);
    return;
  }

  loadSubCategories(foodId, currentPath, container, icon);
}


/**
 * Ferme le conteneur des sous-catégories et réinitialise l'icône.
 * @param {HTMLElement} container - Conteneur des sous-catégories
 * @param {HTMLElement} icon - Icône toggle associée
 */
function closeSubCategories(container, icon) {
  container.style.display = 'none';
  container.innerHTML = '';
  icon.textContent = '▼';
}


/**
 * Charge les sous-catégories via AJAX et les affiche.
 * @param {number} foodId - ID de l'aliment
 * @param {string} currentPath - Chemin breadcrumb courant
 * @param {HTMLElement} container - Conteneur où afficher les sous-catégories
 * @param {HTMLElement} icon - Icône toggle associée
 */
function loadSubCategories(foodId, currentPath, container, icon) {
  icon.textContent = '⏳';

  fetch(`index.php?page=recipe&action=getSubCategories&food_id=${foodId}`)
    .then(res => res.json()) // Parse la réponse JSON en objet JavaScript
    .then(data => {
      renderSubCategories(data, currentPath, container, icon);
    })
    .catch(() => {
      container.innerHTML = '<div class="subcategories-error">Erreur de chargement</div>';
      container.style.display = 'block';
      icon.textContent = '▼';
    });
}


/**
 * Rendu HTML des sous-catégories
 * @param {Object} data - Objet JSON renvoyé par le serveur
 * @param {string} currentPath - Chemin breadcrumb courant
 * @param {HTMLElement} container - Conteneur où afficher les sous-catégories
 * @param {HTMLElement} icon - Icône toggle associée
 */
function renderSubCategories(data, currentPath, container, icon) {
  let html = '';

  if (data.success && data.subCategories.length > 0) {
    html = '<ul class="subcategories-list">';
    data.subCategories.forEach(subCat => {
      const newPath = `${currentPath}-${subCat.food_id}`;
      html += `
        <li class="subcategory-item">
          <a href="index.php?page=recipe&action=list&path=${newPath}">
            ${subCat.food_name}
          </a>
        </li>
      `;
    });
    html += '</ul>';
  } else {
    html = '<div class="subcategories-empty">Aucune sous-catégorie disponible</div>';
  }

  container.innerHTML = html;
  container.style.display = 'block';
  icon.textContent = '▲';
}
