
const formulario = document.getElementById("formRegistro");


formulario.addEventListener("submit", function (e) {

    let nombre = document.getElementById("nombre").value.trim();
    let correo = document.getElementById("correo").value.trim();
    let password = document.getElementById("password").value;
    let confirmar = document.getElementById("confirmar").value;


    if (nombre === "" || correo === "" || password === "" || confirmar === "") {
        alert("Todos los campos son obligatorios.");
        e.preventDefault();
        return;
    }


    let expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!expresionCorreo.test(correo)) {
        alert("Ingrese un correo válido.");
        e.preventDefault();
        return;
    }


    if (password.length < 8) {
        alert("La contraseña debe tener mínimo 8 caracteres.");
        e.preventDefault();
        return;
    }


    if (password !== confirmar) {
        alert("Las contraseñas no coinciden.");
        e.preventDefault();
        return;
    }

});