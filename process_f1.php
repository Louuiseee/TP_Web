<?php
// Vérifier si le formulaire a été soumis en POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupérer les langues (sélection multiple)
    $languages = isset($_POST['languages']) ? $_POST['languages'] : [];

    // Récupérer les compétences (cases à cocher)
    $competences = isset($_POST['competences']) ? $_POST['competences'] : [];

    echo "<h2>Résultat du formulaire :</h2>";

    // Afficher les langues
    if (!empty($languages)) {
        echo "<p><strong>Langues parlées :</strong></p><ul>";
        foreach ($languages as $langue) {
            echo "<li>" . htmlspecialchars($langue) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p><strong>Langues parlées :</strong> Aucune sélection</p>";
    }

    // Afficher les compétences
    if (!empty($competences)) {
        echo "<p><strong>Compétences en informatique :</strong></p><ul>";
        foreach ($competences as $competence) {
            echo "<li>" . htmlspecialchars($competence) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p><strong>Compétences en informatique :</strong> Aucune sélection</p>";
    }

} else {
    echo "<p>Veuillez soumettre le formulaire du premier TP.</p>";
}
?>
