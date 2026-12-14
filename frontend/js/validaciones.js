document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const alerta = document.getElementById('alertaLogin');
    if (alerta && params.get('error')) {
        const msgs = {
            campos_vacios: 'Completa usuario y contraseña.',
            credenciales: 'Usuario o contraseña incorrectos.',
            no_autenticado: 'Debes iniciar sesión para acceder a esa página.'
        };
        alerta.textContent = msgs[params.get('error')] || 'Error de acceso.';
        alerta.classList.remove('d-none');
    }

    const formLogin = document.getElementById('formLogin');
    if (formLogin) {
        formLogin.addEventListener('submit', (e) => {
            const u = document.getElementById('usuario').value.trim();
            const p = document.getElementById('password').value.trim();
            if (!u || !p) {
                e.preventDefault();
                alerta.textContent = 'Todos los campos del login son obligatorios.';
                alerta.classList.remove('d-none');
            }
        });
    }
});
