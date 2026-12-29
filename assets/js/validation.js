/**
 * Script de validation des formulaires
 * Validation côté client pour améliorer l'expérience utilisateur
 */

/**
 * Valide un email
 */
function validateEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Valide un mot de passe
 * Min 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre
 */
function validatePassword(password) {
    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    return regex.test(password);
}

/**
 * Valide un numéro de téléphone français
 */
function validatePhone(phone) {
    const regex = /^(?:(?:\+|00)33|0)\s*[1-9](?:[\s.-]*\d{2}){4}$/;
    return regex.test(phone.replace(/\s/g, ''));
}

/**
 * Valide un prix
 */
function validatePrice(price) {
    const regex = /^\d+(\.\d{1,2})?$/;
    return regex.test(price) && parseFloat(price) > 0;
}

/**
 * Valide un nombre entier positif
 */
function validatePositiveInteger(value) {
    return Number.isInteger(parseInt(value)) && parseInt(value) > 0;
}

/**
 * Ajoute une classe d'erreur à un champ
 */
function showFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.classList.add('is-invalid');
    
    let feedback = field.nextElementSibling;
    if (!feedback || !feedback.classList.contains('invalid-feedback')) {
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        field.parentNode.insertBefore(feedback, field.nextSibling);
    }
    
    feedback.textContent = message;
}

/**
 * Retire la classe d'erreur d'un champ
 */
function clearFieldError(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.classList.remove('is-invalid');
    field.classList.add('is-valid');
    
    const feedback = field.nextElementSibling;
    if (feedback && feedback.classList.contains('invalid-feedback')) {
        feedback.remove();
    }
}

/**
 * Validation en temps réel d'un champ email
 */
function setupEmailValidation(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.addEventListener('blur', function() {
        if (this.value && !validateEmail(this.value)) {
            showFieldError(fieldId, 'Veuillez entrer un email valide.');
        } else {
            clearFieldError(fieldId);
        }
    });
}

/**
 * Validation en temps réel d'un champ mot de passe
 */
function setupPasswordValidation(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.addEventListener('blur', function() {
        if (this.value && !validatePassword(this.value)) {
            showFieldError(fieldId, 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.');
        } else {
            clearFieldError(fieldId);
        }
    });
}

/**
 * Validation de confirmation de mot de passe
 */
function setupPasswordConfirmation(passwordId, confirmId) {
    const confirmField = document.getElementById(confirmId);
    if (!confirmField) return;
    
    confirmField.addEventListener('blur', function() {
        const password = document.getElementById(passwordId).value;
        if (this.value && this.value !== password) {
            showFieldError(confirmId, 'Les mots de passe ne correspondent pas.');
        } else {
            clearFieldError(confirmId);
        }
    });
}

/**
 * Validation en temps réel d'un champ téléphone
 */
function setupPhoneValidation(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.addEventListener('blur', function() {
        if (this.value && !validatePhone(this.value)) {
            showFieldError(fieldId, 'Veuillez entrer un numéro de téléphone valide.');
        } else {
            clearFieldError(fieldId);
        }
    });
}

/**
 * Validation en temps réel d'un champ prix
 */
function setupPriceValidation(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.addEventListener('blur', function() {
        if (this.value && !validatePrice(this.value)) {
            showFieldError(fieldId, 'Veuillez entrer un prix valide (ex: 10.50).');
        } else {
            clearFieldError(fieldId);
        }
    });
}

/**
 * Validation d'un formulaire complet
 */
function setupFormValidation(formId, rules) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Valider chaque champ selon les règles
        for (const [fieldId, validators] of Object.entries(rules)) {
            const field = document.getElementById(fieldId);
            if (!field) continue;
            
            const value = field.value.trim();
            
            // Vérifier si le champ est requis
            if (validators.required && !value) {
                showFieldError(fieldId, 'Ce champ est obligatoire.');
                isValid = false;
                continue;
            }
            
            // Valider selon le type
            if (value) {
                if (validators.type === 'email' && !validateEmail(value)) {
                    showFieldError(fieldId, 'Email invalide.');
                    isValid = false;
                } else if (validators.type === 'password' && !validatePassword(value)) {
                    showFieldError(fieldId, 'Mot de passe invalide.');
                    isValid = false;
                } else if (validators.type === 'phone' && !validatePhone(value)) {
                    showFieldError(fieldId, 'Téléphone invalide.');
                    isValid = false;
                } else if (validators.type === 'price' && !validatePrice(value)) {
                    showFieldError(fieldId, 'Prix invalide.');
                    isValid = false;
                } else {
                    clearFieldError(fieldId);
                }
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        form.classList.add('was-validated');
    });
}

// === Initialisation automatique ===
document.addEventListener('DOMContentLoaded', function() {
    // Configuration automatique pour les champs courants
    setupEmailValidation('email');
    setupPasswordValidation('password');
    setupPasswordConfirmation('password', 'confirm_password');
    setupPhoneValidation('phone');
    setupPriceValidation('price');
});




