/**
 * Gestion du menu Mobile (Burger)
 */
document.addEventListener('DOMContentLoaded', () => {
    const burger = document.getElementById('burger-icon');
    const menu = document.getElementById('nav-menu');

    if (burger && menu) {
        burger.addEventListener('click', (e) => {
            // Empêche la propagation si nécessaire
            e.stopPropagation();
            
            menu.classList.toggle('active');
            burger.classList.toggle('open');
        });

        // Fermer le menu si on clique en dehors
        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !burger.contains(e.target)) {
                menu.classList.remove('active');
                burger.classList.remove('open');
            }
        });
    }
});