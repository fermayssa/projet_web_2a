document.addEventListener("DOMContentLoaded", function() {
    // Validation de formulaire
    function formulaire(event) {
        event.preventDefault(); // Empêche immédiatement l'envoi du formulaire

        let nom = document.getElementById("nomCategorie").value;
        let r1 = document.getElementById("result1");

        // Vérification de la longueur du nom
        if (nom.length < 3) {
            r1.innerHTML = "Le nom doit contenir au moins 3 caractères.";
            r1.style.color = "red";
        } else {
            r1.innerHTML = "Succès";
            r1.style.color = "green";

            // Si la validation réussit, soumettre le formulaire
            document.getElementById("addCategorie").submit(); // Soumettre manuellement
        }
    }

    // Attacher l'événement submit pour valider
    document.getElementById("addCategorie").addEventListener("submit", formulaire);
});
