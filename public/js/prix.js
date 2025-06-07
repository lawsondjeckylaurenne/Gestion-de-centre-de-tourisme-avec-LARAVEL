 // Objet contenant les prix des différentes combinaisons de villes de départ et de destination
 var prices = {
    "Lome-Paris": 500,
    "Lome-Bruxelles": 600,
    "Lome-Pekin": 1000,
    "Accra-Paris": 550,
    "Accra-Bruxelles": 650,
    "Accra-Pekin": 1100,
    "Dakar-Paris": 450,
    "Dakar-Bruxelles": 550,
    "Dakar-Pekin": 900,
    // Ajoutez d'autres combinaisons de villes et leurs prix ici
};

// Fonction pour mettre à jour le prix en fonction des sélections de l'utilisateur
function updatePrice() {
    var depart = document.getElementById("depart").value;
    var destination = document.getElementById("destination").value;
    var options = document.getElementById("options").value;
    var priceInput = document.getElementById("prix");
    
    // Vérifier si les deux villes de départ et de destination sont sélectionnées
    if (depart !== "Choisir..." && destination !== "Choisir...") {
        // Construire la clé pour accéder au prix correspondant dans l'objet "prices"
        var key = depart + "-" + destination;
        
        // Vérifier si la combinaison de villes existe dans l'objet "prices"
        if (prices.hasOwnProperty(key)) {
            var selectedOptionPrice = prices[key];
            
            // Multiplier le prix par 2 si l'option est "Aller-retour"
            if (options === "Aller-retour") {
                selectedOptionPrice *= 2;
            }
            
            // Mettre à jour le prix dans l'élément d'entrée "prix"
            priceInput.value = selectedOptionPrice;
        } else {
            priceInput.value = ""; // Effacer le prix si la combinaison de villes n'est pas trouvée
        }
    } else {
        priceInput.value = ""; // Effacer le prix si les deux villes ne sont pas sélectionnées
    }
}

// Ajouter un gestionnaire d'événements "change" à chaque sélection pour mettre à jour le prix
document.getElementById("depart").addEventListener("change", updatePrice);
document.getElementById("destination").addEventListener("change", updatePrice);
document.getElementById("options").addEventListener("change", updatePrice);

// Appeler updatePrice pour mettre à jour le prix initial lorsque la page est chargée
updatePrice();