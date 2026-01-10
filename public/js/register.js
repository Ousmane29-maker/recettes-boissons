/**
 * Script de gestion de l'inscription utilisateur
 *
 * Fonctionnalités :
 * - Validation des champs côté client (login, password, email, etc.)
 * - Affichage des messages d'erreur en temps réel
 * - Gestion de l'envoi du formulaire via fetch vers le serveur
 * - Traitement des erreurs serveur (ex: login déjà utilisé)
 */


/**
 * Retourne une fonction qui valide une valeur par regex et retourne un message si invalide
 */
const matchesRegex = (regex, msg) => (val) => (!val) ? "" : (regex.test(val) ? "" : msg);

const rules = {
    login: (val) => {
        if (!val.trim()) return "Le login est obligatoire.";
        return /^[a-zA-Z0-9._]{3,20}$/.test(val) ? "" : "identifiant invalide (3 à 20 caractères).";
    },
    password: (val) => {
        if (val.length < 8) return "Minimum 8 caractères.";
        if (!/[A-Z]/.test(val)) return "Il faut au moins une majuscule.";
        if (!/[0-9]/.test(val)) return "Il faut au moins un chiffre.";
        if (!/[!@#$%^&*(),.?":{}|<>]/.test(val)) return "Il faut un caractère spécial.";
        return "";
    },
    date_naissance: (val) => {
        if (!val) return "";
        const date = new Date(val);
        if (date > new Date()) return "Date dans le futur !";
        if (date.getFullYear() < 1900) return "Année invalide.";
        return "";
    },
    nom:    matchesRegex(/^[a-zA-ZÀ-ÿ\s'-]{2,}$/, "Nom invalide (2 lettres min)."),
    prenom: matchesRegex(/^[a-zA-ZÀ-ÿ\s'-]{2,}$/, "Prénom invalide (2 lettres min)."),
    ville:  matchesRegex(/^[a-zA-ZÀ-ÿ\s'-]{2,}$/, "Ville invalide (2 lettres min)."),
    email:  matchesRegex(/^[^\s@]+@[^\s@]+\.[^\s@]+$/, "Format email invalide."),
    cp:     matchesRegex(/^\d{5}$/, "5 chiffres requis."),
    tel:    matchesRegex(/^(?:(?:\+|00)33|0)\s*[1-9](?:[\s.-]*\d{2}){4}$/, "Téléphone invalide.")
};

/**
 * Valide un élément spécifique et affiche son message d'erreur
 */
function validateInput(input) {
    const errorSpan = document.getElementById(`error-${input.id}`);
    if (!errorSpan || !rules[input.id]) return true;

    const val = input.value.trim();

    // Si le champ est vide ET requis (ex: Register)
    if (val === "" && input.hasAttribute('required')) {
        errorSpan.textContent = "Ce champ est obligatoire.";
        return false;
    }

    //GESTION DU VIDE OK : Si le champ est vide ET non requis (ex: Profil)
    if (val === "" && !input.hasAttribute('required')) {
        errorSpan.textContent = "";
        return true; 
    }

    const message = rules[input.id](val);
    errorSpan.textContent = message;
    
    return message === "";
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    if(form){
        form.addEventListener('focusout', (e) => {
            if (e.target.tagName === 'INPUT') {
                validateInput(e.target);
            }
        });
        form.addEventListener('submit', handleFormSubmit);
    }
    
});

/**
 * Gestion de la soumission du formulaire : vérifie tous les champs avant envoi
 */
async function handleFormSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const inputs = form.querySelectorAll('input');
    
    // On valide tout avant d'envoyer
    let isAllValid = true;
    inputs.forEach(input => {
        if (!validateInput(input)) isAllValid = false;
    });

    if (isAllValid) {
        sendData(form);
    }
}


/**
 * Envoi les données du formulaire au serveur via fetch
 */
async function sendData(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    try {
        const response = await fetch('index.php?page=user&action=subscribe', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await response.json();
        if (result.success) {
            window.location.href = "index.php?page=user&action=showLoginPage&success=1"
        } else {
            handleServerError(result);
        }
    } catch (error) {
        alert("Connexion au serveur impossible. Vérifiez votre connexion.");
    }
}
/**
 * Gère les erreurs renvoyées par le PHP (ex: Login déjà utilisé)
 */
function handleServerError(result) {
    if (result.field) {
        const errorSpan = document.getElementById(`error-${result.field}`);
        if (errorSpan) {
            errorSpan.textContent = result.message;
        }
    } 
}