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

function closeSubCategories(container, icon) {
  container.style.display = 'none';
  container.innerHTML = '';
  icon.textContent = '▼';
}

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
