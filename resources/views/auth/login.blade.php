<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Iniciar Sesión</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

	<meta name="csrf-token" content="{{ csrf_token() }}"> @vite(['resources/css/app.css'])
</head>
<body>

	<button class="btn btn-outline-secondary theme-toggle-btn" id="theme-toggle">
    <i class="bi bi-moon"></i>
    <span>Modo Oscuro</span>
</button>

	<div class="container ">
		<div class="row justify-content-center">
			<div class="col-lg-8 col-xl-6">
				<div class="card shadow-lg border-0 rounded-4 overflow-hidden">
					<div class="row g-0">
						<div class="col-md-5 d-none d-md-block image-container bg-light"></div>
						<div class="col-12 col-md-7 p-4 form-container">
							<h2 class="text-center mb-4">Iniciar Sesión</h2>
							<form method="POST" action="{{ route('login') }}">
								@csrf
								<div class="mb-3">
									<label for="name" class="form-label">Usuario</label>
									<div class="input-group has-validation">
										<span class="input-group-text"><i class="bi bi-person"></i></span>
										<input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required> @error('name')
										<div class="invalid-feedback d-block">{{ $message }}</div>
										@enderror
									</div>
								</div>
								<div class="mb-3">
									<label for="password" class="form-label">Contraseña</label>
									<div class="input-group has-validation">
										<span class="input-group-text"><i class="bi bi-lock"></i></span>
										<input type="password" class="form-control" id="password" name="password" required>
										<button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
									</div>
									@error('password')
									<div class="invalid-feedback d-block">{{ $message }}</div>
									@enderror
								</div>
								<div class="d-grid mt-4">
									<button type="submit" class="btn btn-primary btn-lg">Entrar</button>
								</div>
							</form>
							<div class="text-center mt-4">
								<p class="text-muted mb-1">¿No tienes una cuenta?</p>
								<button type="button" class="btn btn-link create-account-link text-decoration-none p-0" data-bs-toggle="modal" data-bs-target="#registerModal">
                                Crear usuario nuevo
                            </button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true" data-bs-backdrop="true">
		<div class="modal-dialog modal-dialog-centered modal-sm">
			<div class="modal-content px-4 py-3 rounded-4 shadow-sm" style="max-width: 420px; margin: auto;">
				<div class="modal-header border-0 pb-2">
					<h5 class="modal-title fw-semibold" id="registerModalLabel">Crear Cuenta</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
				</div>
				<div class="modal-body pt-0">
					<div id="register-error-message" class="alert alert-danger d-none"></div>
					<form id="registerForm">
						<div class="mb-3">
							<label for="name-modal" class="form-label">Usuario</label>
							<div class="input-group">
								<span class="input-group-text"><i class="bi bi-person"></i></span>
								<input type="text" class="form-control" id="name-modal" name="name" required>
							</div>
						</div>
						<div class="mb-3">
							<label for="email-modal" class="form-label">Correo Electrónico</label>
							<div class="input-group">
								<span class="input-group-text"><i class="bi bi-envelope"></i></span>
								<input type="email" class="form-control" id="email-modal" name="email" required>
							</div>
						</div>
						<div class="mb-3">
							<label for="password-modal" class="form-label">Contraseña</label>
							<div class="input-group">
								<span class="input-group-text"><i class="bi bi-lock"></i></span>
								<input type="password" class="form-control" id="password-modal" name="password" required>
							</div>
						</div>
						<div class="mb-3">
							<label for="password-confirm-modal" class="form-label">Confirmar Contraseña</label>
							<div class="input-group">
								<span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
								<input type="password" class="form-control" id="password-confirm-modal" name="password_confirmation" required>
							</div>
						</div>
						<div class="d-grid mt-3">
							<button type="submit" class="btn btn-primary btn-sm">Registrar</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="successModalLabel">Registro Exitoso</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body" id="successModalBody"></div>
				<div class="modal-footer">
					<a href="{{ route('login.form') }}" class="btn btn-primary">Ir al Login</a>
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script>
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
		
		        function clearValidationErrors() {
		            document.querySelectorAll('#registerForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
		            document.querySelectorAll('#registerForm .invalid-feedback').forEach(el => el.remove());
		        }
		
		        if (registerForm) {
		            registerForm.addEventListener('submit', async function(event) {
		                event.preventDefault();
		
		                clearValidationErrors();
		                showGlobalRegisterError('');
		
		                const formData = new FormData(this);
		
		                try {
		                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
		
		                    const response = await fetch("{{ route('register') }}", {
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
		                                    // Eliminamos el mensaje de error anterior si existe
		                                    const existingError = input.nextElementSibling;
		                                    if (existingError && existingError.classList.contains('invalid-feedback')) {
		                                        existingError.remove();
		                                    }
		                                    // Insertamos el nuevo mensaje de error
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
		
	</script>
</body>
</html>