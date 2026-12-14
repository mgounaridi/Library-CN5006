// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Βασικός έλεγχος εγκυρότητας φορμών από την πλευρά του πελάτη (Client-side validation)
 */
document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form[novalidate]');

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            // Έλεγχος ταύτισης κωδικών στη φόρμα εγγραφής
            const passwordInput = form.querySelector('#password');
            const confirmInput = form.querySelector('#confirm_password');

            if (passwordInput && confirmInput) {
                if (confirmInput.value !== passwordInput.value) {
                    confirmInput.setCustomValidity('Οι κωδικοί πρόσβασης δεν ταιριάζουν.');
                } else {
                    confirmInput.setCustomValidity('');
                }
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        });

        // Καθαρισμός custom μηνύματος μόλις ο χρήστης ξαναγράψει στην επιβεβαίωση κωδικού
        const confirmInput = form.querySelector('#confirm_password');
        const passwordInput = form.querySelector('#password');
        if (confirmInput && passwordInput) {
            const syncValidity = () => {
                if (confirmInput.value === passwordInput.value) {
                    confirmInput.setCustomValidity('');
                } else {
                    confirmInput.setCustomValidity('Οι κωδικοί πρόσβασης δεν ταιριάζουν.');
                }
            };
            confirmInput.addEventListener('input', syncValidity);
            passwordInput.addEventListener('input', syncValidity);
        }
    });
});