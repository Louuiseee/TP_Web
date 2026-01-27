<?php
// Vérifier si le formulaire a été soumis en GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {

    // Récupérer les données du formulaire
    $size = isset($_GET['size']) ? (int)$_GET['size'] : 0;
    $isFilled = isset($_GET['isFilled']) ? (int)$_GET['isFilled'] : 1;
    $character = isset($_GET['character']) ? $_GET['character'] : '*';

    echo "<h2>Dessin du triangle</h2>";

    // Vérifier que la taille est correcte
    if ($size <= 0) {
        echo "<p>Veuillez entrer une taille supérieure à 0.</p>";
    } else {
        echo "<pre>";
        for ($i = 1; $i <= $size; $i++) {
            // Espaces pour centrer le triangle
            echo str_repeat(" ", $size - $i);

            if ($isFilled) {
                // Triangle plein
                echo str_repeat($character, 2 * $i - 1);
            } else {
                // Triangle vide (bordures seulement)
                if ($i == 1) {
                    echo $character; // sommet
                } elseif ($i == $size) {
                    // dernière ligne, plein
                    echo str_repeat($character, 2 * $i - 1);
                } else {
                    echo $character; // bord gauche
                    echo str_repeat(" ", 2 * $i - 3); // espaces intérieurs
                    echo $character; // bord droit
                }
            }

            echo "\n"; // nouvelle ligne
        }
        echo "</pre>";
    }

    // Lien pour revenir
    echo '<p><a href="tp4.php">Retour au TP4</a></p>';

} else {
    echo "<p>Le formulaire n’a pas été soumis.</p>";
}
?>
