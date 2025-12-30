document.addEventListener('DOMContentLoaded', () => {
    const profileForm = document.getElementById('profile-form');
    if (!profileForm) return;

    // Gestion du mode Édition 
    const btnEditMode = document.getElementById('btn-edit-mode');
    const btnCancel = document.getElementById('btn-cancel');
    const editActions = document.getElementById('edit-actions');
    const viewModes = document.querySelectorAll('.view-mode');
    const editModes = document.querySelectorAll('.edit-mode');

    btnEditMode.addEventListener('click', () => {
        viewModes.forEach(el => el.classList.add('d-none'));
        btnEditMode.classList.add('d-none');
        editModes.forEach(el => el.classList.remove('d-none'));
        editActions.classList.remove('d-none');
    });

    btnCancel.addEventListener('click', () => {
        // On fait l'inverse : on remet l'affichage texte
        viewModes.forEach(el => el.classList.remove('d-none'));
        btnEditMode.classList.remove('d-none');

        editModes.forEach(el => el.classList.add('d-none'));
        editActions.classList.add('d-none');
    });
    // Validation en temps réel 
    profileForm.addEventListener('focusout', (e) => {
        if (e.target.tagName === 'INPUT') {
            validateInput(e.target);
        }
    });


    profileForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const inputs = profileForm.querySelectorAll('input:not(.d-none)');
        
        let isAllValid = true;
        inputs.forEach(input => {
            if (!validateInput(input)) isAllValid = false;
        });

        if (isAllValid) {
            profileForm.submit(); 
        }
    });
});