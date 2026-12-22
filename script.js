let premierNombre = "";
let deuxiemeNombre = "";
let operation = "";
let nouveauNombre = false;

const display = document.getElementById("display");

function ajouter(valeur) {

    if (nouveauNombre) {
        display.value = "";
        nouveauNombre = false;
    }

    display.value += valeur;
}

function choisirOperation(op) {

    if (display.value === "") return;

    premierNombre = display.value;
    operation = op;

    document.getElementById("nombre1").value = premierNombre;
    document.getElementById("operation").value = operation;

    display.value = "";
}

function effacer() {

    display.value = "";
    premierNombre = "";
    deuxiemeNombre = "";
    operation = "";

    document.getElementById("nombre1").value = "";
    document.getElementById("nombre2").value = "";
    document.getElementById("operation").value = "";
}

function supprimer() {

    display.value = display.value.slice(0, -1);
}

document.querySelector("form").addEventListener("submit", function(e) {

    if (premierNombre === "" || operation === "" || display.value === "") {
        e.preventDefault();
        return;
    }

    deuxiemeNombre = display.value;

    document.getElementById("nombre2").value = deuxiemeNombre;

});