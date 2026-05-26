const formulario = document.getElementById("formMascota");

formulario.addEventListener("submit", function(e){

    e.preventDefault();

    const datos = new FormData();

    datos.append("nombre", document.getElementById("nombre").value);
    datos.append("tipo", document.getElementById("tipo").value);
    datos.append("edad", document.getElementById("edad").value);

    fetch("registrar.php",{
        method:"POST",
        body:datos
    })
    .then(respuesta => respuesta.text())
    .then(resultado => {

        formulario.reset();

        cargarTabla();

    });

});

function cargarTabla(){

    fetch("obtener.php")
    .then(respuesta => respuesta.text())
    .then(data => {

        document.getElementById("tablaMascotas").innerHTML = data;

    });

}

cargarTabla();