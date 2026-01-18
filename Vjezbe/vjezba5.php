<?php
$poruka = "";
$zamisljenBroj = rand(1, 9);

if (isset($_GET['broj'])) {
    $uneseniBroj = $_GET['broj'];

    if ($uneseniBroj == $zamisljenBroj) {
        $poruka = "<p style='color: green;'>Pogodak, probaj ponovo!</p>";
    } else {
        $poruka = "<p style='color: red;'>Krivo, probaj ponovo!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Igra – pogodi broj</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .box {
            width: 300px;
            padding: 20px;
            border: 1px solid #ccc;
        }

        button {
            padding: 6px 12px;
            border: none;
            cursor: pointer;
        }

        .ok {
            background: #5cb85c;
            color: #fff;
        }

        .bad {
            background: #d9534f;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Igra (pogodi broj)</h3>

    <form method="get">
        <label>
            Upiši jedan broj od 1 do 9:
            <input type="number" name="broj" min="1" max="9" required>
        </label>
        <br><br>
        <button type="submit">Pošalji</button>
    </form>

    <?php
        if ($poruka != "") {
            echo $poruka;
            echo "<p>Zamišljeni broj je $zamisljenBroj</p>";
        }
    ?>
</div>

</body>
</html>
