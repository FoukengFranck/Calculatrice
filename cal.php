<?php
// Initialisation des variables
$num1 = $num2 = $operation = "";
$resultat = "";

// Vérifie si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupère les valeurs envoyées via POST
    $num1 = isset($_POST['num1']) ? floatval($_POST['num1']) : 0;
    $num2 = isset($_POST['num2']) ? floatval($_POST['num2']) : 0;
    $operation = $_POST['operation'] ?? '';

    // Vérifie qu'une opération a été sélectionnée
    if (!empty($operation)) {
        // Effectue le calcul selon l'opération
        switch ($operation) {
            case 'addition':
                $resultat = $num1 + $num2;
                break;
            case 'soustraction':
                $resultat = $num1 - $num2;
                break;
            case 'multiplication':
                $resultat = $num1 * $num2;
                break;
            case 'division':
                if ($num2 != 0) {
                    $resultat = $num1 / $num2;
                } else {
                    $resultat = "Erreur : division par zéro";
                }
                break;
            default:
                $resultat = "Opération invalide";
                break;
        }
    } else {
        $resultat = "Veuillez sélectionner une opération.";
    }
}
?>
