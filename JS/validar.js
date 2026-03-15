document.addEventListener('DOMContentLoaded', function () {

    const correo          = document.getElementById('correo');
    const nombreUsuario   = document.getElementById('nombre_usuario');
    const contrasena      = document.getElementById('contrasena');
    const repitContrasena = document.getElementById('repit_contrasena');
    const btnGuardar      = document.getElementById('btn-guardar');

    const errorCorreo     = document.getElementById('error-correo');
    const errorNombre     = document.getElementById('error-nombre');
    const errorContrasena = document.getElementById('error-contrasena');
    const errorRepit      = document.getElementById('error-repit');

    
    const regexCorreo = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9\-]{2,}\.[a-zA-Z]{3,}$/;

    function mostrarError(input, errorEl, mensaje) {
        errorEl.textContent = mensaje;
        errorEl.classList.add('visible');
        input.classList.add('input-error');
        input.classList.remove('input-ok');
        btnGuardar.disabled = true;
    }

    function limpiarError(input, errorEl) {
        errorEl.classList.remove('visible');
        input.classList.remove('input-error');
        input.classList.add('input-ok');
        verificarTodo();
    }

    function verificarTodo() {
        const hayErrores   = document.querySelectorAll('.error-msg.visible').length > 0;
        const camposLlenos = correo.value.trim() !== '' &&
                             nombreUsuario.value.trim() !== '' &&
                             contrasena.value !== '' &&
                             repitContrasena.value !== '';
        btnGuardar.disabled = hayErrores || !camposLlenos;
    }

    // valida en tiempo real igual que el codigo original
    correo.addEventListener('input', function () {
        const val = correo.value.trim();
        if (val === '') { mostrarError(correo, errorCorreo, 'El correo no puede estar vacío'); return; }
        if (!regexCorreo.test(val)) { mostrarError(correo, errorCorreo, 'Correo inválido'); return; }
        fetch('verificar.php?tipo=correo&valor=' + encodeURIComponent(val))
            .then(r => r.json())
            .then(data => data.existe
                ? mostrarError(correo, errorCorreo, 'Correo inválido o correo ya existe')
                : limpiarError(correo, errorCorreo));
    });

    nombreUsuario.addEventListener('input', function () {
        const val = nombreUsuario.value.trim();
        if (val === '') { mostrarError(nombreUsuario, errorNombre, 'El nombre de usuario no puede estar vacío'); return; }
        fetch('verificar.php?tipo=nombre_usuario&valor=' + encodeURIComponent(val))
            .then(r => r.json())
            .then(data => data.existe
                ? mostrarError(nombreUsuario, errorNombre, 'Nombre de usuario ya existe')
                : limpiarError(nombreUsuario, errorNombre));
    });

    contrasena.addEventListener('input', function () {
        if (contrasena.value.length > 0 && contrasena.value.length <= 4) {
            mostrarError(contrasena, errorContrasena, 'Contraseña tiene que ser mayor a 4 caracteres');
        } else {
            limpiarError(contrasena, errorContrasena);
        }
        if (repitContrasena.value !== '') {
            repitContrasena.value !== contrasena.value
                ? mostrarError(repitContrasena, errorRepit, 'No coinciden las contraseñas')
                : limpiarError(repitContrasena, errorRepit);
        }
    });

    repitContrasena.addEventListener('input', function () {
        repitContrasena.value !== contrasena.value
            ? mostrarError(repitContrasena, errorRepit, 'No coinciden las contraseñas')
            : limpiarError(repitContrasena, errorRepit);
    });

});