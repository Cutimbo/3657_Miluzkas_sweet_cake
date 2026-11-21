//Navbar
const menuBtn = document.getElementById("menuBtn");
const menuMovil = document.getElementById("menuMovil");

menuBtn.addEventListener("click", function () {
    menuMovil.classList.toggle("hidden");
    menuBtn.setAttribute("aria-expanded", String(!menuMovil.classList.contains("hidden")));
});

const enlacesMenu = menuMovil.querySelectorAll("a");

enlacesMenu.forEach(function (enlace) {
    enlace.addEventListener("click", function () {
        menuMovil.classList.add("hidden");
        menuBtn.setAttribute("aria-expanded", "false");
    });
});

//Carousel
const carousel = document.getElementById("carousel");
const anterior = document.getElementById("anterior");
const siguiente = document.getElementById("siguiente");

let posicion = 0;
const totalImagenes = carousel.children.length;

function mostrarImagen() {
    carousel.style.transform = "translateX(-" + (posicion * 100) + "%)";
}

siguiente.addEventListener("click", function() {
    posicion = (posicion + 1) % totalImagenes;
    mostrarImagen();
});

anterior.addEventListener("click", function() {
    posicion = (posicion - 1 + totalImagenes) % totalImagenes;
    mostrarImagen();
});

setInterval(function() {
    posicion = (posicion + 1) % totalImagenes;
    mostrarImagen();
}, 5000);