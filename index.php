<?php
$resultat = "";

if (isset($_POST['calculer'])) {

    $nombre1 = floatval($_POST['nombre1']);
    $nombre2 = floatval($_POST['nombre2']);
    $operation = $_POST['operation'];

    switch ($operation) {

        case "+":
            $resultat = $nombre1 + $nombre2;
            break;

        case "-":
            $resultat = $nombre1 - $nombre2;
            break;

        case "*":
            $resultat = $nombre1 * $nombre2;
            break;

        case "/":
            if ($nombre2 != 0) {
                $resultat = $nombre1 / $nombre2;
            } else {
                $resultat = "Impossible de diviser par zéro";
            }
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Calculatrice</h1>
        <p class="subtitle">Calculatrice simple et moderne</p>

        <form method="POST">

            <input type="text" id="display" placeholder="0" readonly>

            <input type="hidden" name="nombre1" id="nombre1">
            <input type="hidden" name="nombre2" id="nombre2">
            <input type="hidden" name="operation" id="operation">

            <div class="buttons">

                <button type="button" onclick="effacer()" class="special">AC</button>
                <button type="button" onclick="supprimer()" class="special">DEL</button>
                <button type="button" onclick="choisirOperation('/')" class="operator">÷</button>
                <button type="button" onclick="choisirOperation('*')" class="operator">×</button>

                <button type="button" onclick="ajouter('7')">7</button>
                <button type="button" onclick="ajouter('8')">8</button>
                <button type="button" onclick="ajouter('9')">9</button>
                <button type="button" onclick="choisirOperation('-')" class="operator">−</button>

                <button type="button" onclick="ajouter('4')">4</button>
                <button type="button" onclick="ajouter('5')">5</button>
                <button type="button" onclick="ajouter('6')">6</button>
                <button type="button" onclick="choisirOperation('+')" class="operator">+</button>

                <button type="button" onclick="ajouter('1')">1</button>
                <button type="button" onclick="ajouter('2')">2</button>
                <button type="button" onclick="ajouter('3')">3</button>
                <button type="submit" name="calculer" class="equal">=</button>

                <button type="button" onclick="ajouter('0')" class="zero">0</button>
                <button type="button" onclick="ajouter('.')">.</button>

            </div>

        </form>

        <?php if ($resultat !== ""): ?>
            <div class="resultat">
                Résultat : <?= htmlspecialchars((string)$resultat) ?>
            </div>
        <?php endif; ?>

    </div>

    <script src="script.js"></script>

</body>
</html>