<?php
// Funkcija koja provjerava je li broj prost
function jeProst($broj) {
    if ($broj <= 1) {
        return false;
    }

    for ($i = 2; $i <= sqrt($broj); $i++) {
        if ($broj % $i == 0) {
            return false;
        }
    }

    return true;
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Prosti brojevi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .wrap {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }
    </style>
</head>
<body>

<div class="wrap">
    <h2>Prosti brojevi manji od 100</h2>

    <p>
        <?php
        for ($i = 2; $i < 100; $i++) {
            if (jeProst($i)) {
                echo $i . " ";
            }
        }
        ?>
    </p>
</div>

</body>
</html>
