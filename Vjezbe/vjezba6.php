<?php
$rezultat = "";

if (isset($_GET['a'], $_GET['b'], $_GET['op'])) {
    $a = $_GET['a'];
    $b = $_GET['b'];
    $op = $_GET['op'];

    switch ($op) {
        case '+':
            $rezultat = $a + $b;
            break;

        case '-':
            $rezultat = $a - $b;
            break;

        case '*':
            $rezultat = $a * $b;
            break;

        case '/':
            if ($b != 0) {
                $rezultat = $a / $b;
            } else {
                $rezultat = "Dijeljenje s nulom nije dozvoljeno";
            }
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator (Switch naredba)</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .box {
            width: 300px;
            padding: 20px;
            border: 1px solid #ddd;
        }

        input[type="number"] {
            width: 100%;
            margin-bottom: 12px;
            padding: 6px;
        }

        .btns button {
            padding: 8px 12px;
            margin-right: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .rezultat {
            margin-top: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Kalkulator (Switch naredba)</h3>

    <form method="get">
        <label>Upiši prvi broj *</label>
        <input type="number" name="a" required>

        <label>Upiši drugi broj *</label>
        <input type="number" name="b" required>

        <div class="btns">
            <button type="submit" name="op" value="+">+</button>
            <button type="submit" name="op" value="-">−</button>
            <button type="submit" name="op" value="*">*</button>
            <button type="submit" name="op" value="/">/</button>
        </div>
    </form>

    <div class="rezultat">
        Rezultat:
        <?php
            if ($rezultat !== "") {
                echo $rezultat;
            }
        ?>
    </div>
</div>

</body>
</html>
