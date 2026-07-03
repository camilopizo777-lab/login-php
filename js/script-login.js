
const formulario = document.querySelector("form");


formulario.addEventListener("submit", function (e) {

    let correo = document.querySelector('input[name="correo"]').value.trim();
    let password = document.querySelector('input[name="password"]').value.trim();


    if (correo === "" || password === "") {
        alert("Todos los campos son obligatorios.");
        e.preventDefault();
        return;
    }

    let expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!expresionCorreo.test(correo)) {
        alert("Ingrese un correo electrónico válido.");
        e.preventDefault();
        return;
    }

    if (password.length < 8) {
        alert("La contraseña debe tener al menos 8 caracteres.");
        e.preventDefault();
        return;
    }

});
