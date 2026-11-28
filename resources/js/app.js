import './bootstrap';
import $ from 'jquery';
import * as bootstrap from 'bootstrap';

window.$ = $;
window.jQuery = $;
window.bootstrap = bootstrap;

// Валидация форм средствами Bootstrap (HTML5 constraint validation API)
document.querySelectorAll('.needs-validation').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
