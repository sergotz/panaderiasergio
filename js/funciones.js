function mensajeBienvenida() {
    alert("Bienvenido a Panadería Dulce Tentación");
}
function seleccionarProducto(nombre) {
    alert("Has seleccionado: " + nombre);
}
function ampliarImagen(imagen) {
    let visor = document.getElementById("visor");
    let imagenAmpliada = document.getElementById("imagen-ampliada");
    visor.style.display = "flex";
    imagenAmpliada.src = imagen.src;
    imagenAmpliada.alt = imagen.alt;
}
function cerrarImagen() {
    document.getElementById("visor").style.display = "none";
}
document.getElementById("formPedido").addEventListener("submit", function(event) {
    event.preventDefault();
    let nombre = document.getElementById("nombre").value;
    let producto = document.getElementById("producto").value;
    let cantidad = document.getElementById("cantidad").value;
    alert("Gracias " + nombre + ". Tu pedido de " + cantidad + " " + producto + " ha sido registrado.");
});