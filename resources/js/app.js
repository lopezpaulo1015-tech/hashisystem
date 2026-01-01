import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------
    // LÓGICA DE CAMBIO DE TEMA
    // ----------------------------------------------------
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;
    
    if (themeToggle) {
        const themeIcon = themeToggle.querySelector('i');
        const themeText = themeToggle.querySelector('span');

        const savedTheme = localStorage.getItem('theme');
        
        if (savedTheme) {
            body.className = savedTheme;
        } else {
            body.className = 'dark-theme';
            localStorage.setItem('theme', 'dark-theme');
        }

        if (body.classList.contains('dark-theme')) {
            themeIcon.classList.replace('bi-moon', 'bi-sun');
            themeText.textContent = 'Modo Claro';
        } else {
            themeIcon.classList.replace('bi-sun', 'bi-moon');
            themeText.textContent = 'Modo Oscuro';
        }

        themeToggle.addEventListener('click', () => {
            if (body.classList.contains('dark-theme')) {
                body.classList.remove('dark-theme');
                body.classList.add('light-theme');
                themeIcon.classList.replace('bi-sun', 'bi-moon');
                themeText.textContent = 'Modo Oscuro';
                localStorage.setItem('theme', 'light-theme');
            } else {
                body.classList.remove('light-theme');
                body.classList.add('dark-theme');
                themeIcon.classList.replace('bi-moon', 'bi-sun');
                themeText.textContent = 'Modo Claro';
                localStorage.setItem('theme', 'dark-theme');
            }
        });
    }

    // ----------------------------------------------------
    // LÓGICA DE MOSTRAR/OCULTAR CONTRASEÑA
    // ----------------------------------------------------
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        const passwordIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            passwordIcon.classList.toggle('bi-eye');
            passwordIcon.classList.toggle('bi-eye-slash');
        });
    }

    // ----------------------------------------------------
    // LÓGICA DE REGISTRO AJAX (EN UN MODAL)
    // ----------------------------------------------------
    const registerForm = document.getElementById('registerForm');
    const registerModalElement = document.getElementById('registerModal');
    const registerModal = new bootstrap.Modal(registerModalElement);
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    const successModalBody = document.getElementById('successModalBody');
    
    function showGlobalRegisterError(message) {
        const errorContainer = document.getElementById('register-error-message');
        if (errorContainer) {
            errorContainer.textContent = message;
            errorContainer.classList.remove('d-none');
        }
    }
    
    // Función para limpiar errores de validación de los campos y el contenedor global
    function clearValidationErrors() {
        document.querySelectorAll('#registerForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('#registerForm .invalid-feedback').forEach(el => el.remove());

        // --- CAMBIO AQUÍ: Limpiamos también el contenedor de errores global
        const errorContainer = document.getElementById('register-error-message');
        if (errorContainer) {
            errorContainer.textContent = '';
            errorContainer.classList.add('d-none');
        }
    }

    if (registerForm) {
        registerForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            
            // Esta llamada ahora es más completa y debería eliminar cualquier error
            clearValidationErrors();
            
            const formData = new FormData(this);

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const response = await fetch("/register", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();
                
                if (!response.ok) {
                    if (response.status === 422 && result.errors) {
                        for (const field in result.errors) {
                            const input = document.querySelector(`#registerForm [name="${field}"]`);
                            if (input) {
                                input.classList.add('is-invalid');
                                const existingError = input.nextElementSibling;
                                if (existingError && existingError.classList.contains('invalid-feedback')) {
                                    existingError.remove();
                                }
                                input.insertAdjacentHTML('afterend', `<div class="invalid-feedback d-block">${result.errors[field][0]}</div>`);
                            }
                        }
                    } else {
                        showGlobalRegisterError(result.message || 'Ocurrió un error inesperado. Por favor, inténtalo de nuevo.');
                    }
                } else {
                    registerModal.hide();
                    successModalBody.textContent = result.success || '¡Tu cuenta ha sido creada con éxito!';
                    successModal.show();
                    
                    registerModalElement.addEventListener('hidden.bs.modal', function () {
                        registerForm.reset();
                        clearValidationErrors();
                    }, { once: true });
                }
            } catch (error) {
                console.error('Error:', error);
                showGlobalRegisterError('Ocurrió un error en la conexión. Por favor, inténtalo de nuevo.');
            }
        });
    }
});