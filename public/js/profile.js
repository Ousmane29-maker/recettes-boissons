/**
 * Script de gestion du profil utilisateur
 */

document.addEventListener('DOMContentLoaded', () => {
    const profileForm = document.getElementById('profile-form');
    if (!profileForm) return;

    const btnEditMode = document.getElementById('btn-edit-mode');
    const btnCancel = document.getElementById('btn-cancel');
    const editActions = document.getElementById('edit-actions');
    const viewModes = document.querySelectorAll('.view-mode');
    const editModes = document.querySelectorAll('.edit-mode');
    const errorLogin = document.getElementById('error-login');

    // GESTION AUTO DES ERREURS AU CHARGEMENT ---
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('error')) {
        
        viewModes.forEach(el => el.classList.add('d-none'));
        btnEditMode.classList.add('d-none');
        editModes.forEach(el => el.classList.remove('d-none'));
        editActions.classList.remove('d-none');
        
        // On marque le champ login comme invalide visuellement
        const loginInput = document.getElementById('login');
        if (loginInput) loginInput.classList.add('is-invalid');
    }

    // LISTENERS
    btnEditMode.addEventListener('click', () => {
        viewModes.forEach(el => el.classList.add('d-none'));
        btnEditMode.classList.add('d-none');
        editModes.forEach(el => el.classList.remove('d-none'));
        editActions.classList.remove('d-none');
    });

    btnCancel.addEventListener('click', () => {
        viewModes.forEach(el => el.classList.remove('d-none'));
        btnEditMode.classList.remove('d-none');
        editModes.forEach(el => el.classList.add('d-none'));
        editActions.classList.add('d-none');
        if(errorLogin) errorLogin.textContent = "";
    });

    profileForm.addEventListener('focusout', (e) => {
        if (e.target.tagName === 'INPUT') {
            validateInput(e.target);
        }
    });

    profileForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const inputs = profileForm.querySelectorAll('.edit-mode:not(.d-none) input, input.edit-mode:not(.d-none)');
        let isAllValid = true;
        inputs.forEach(input => {
            if (!validateInput(input)) {
                isAllValid = false;
            }
        });

        if (errorLogin && errorLogin.textContent.trim() !== "") {
            isAllValid = false;
            const loginInput = document.getElementById('login');
            loginInput.classList.add('is-invalid');
        }

        if (isAllValid) {
            profileForm.submit(); 
        }
    });
});