<?php
$odabranoVozilo = "";

if (isset($_POST['vozilo'])) {
    $odabranoVozilo = $_POST['vozilo'];
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Odabir vozila</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }

        .box {
            width: 300px;
            margin: 40px auto;
            background: #fff;
            padding: 24px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,.1);
        }

        label {
            display: block;
            margin: 8px 0;
            text-align: left;
        }

        button {
            margin-top: 16px;
            padding: 10px 20px;
            background: #2bbbad;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Označi vozilo:</h3>

    <form method="post">
        <label>
            <input type="radio" name="vozilo" value="Audi" required>
            Audi
        </label>

        <label>
            <input type="radio" name="vozilo" value="BMW">
            BMW
        </label>

        <label>
            <input type="radio" name="vozilo" value="Renault">
            Renault
        </label>

        <label>
            <input type="radio" name="vozilo" value="Citroen">
            Citroen
        </label>

        <button type="submit">POŠALJI</button>
    </form>

    <?php if ($odabranoVozilo != ""): ?>
        <p><strong>Odabrano vozilo:</strong> <?php echo $odabranoVozilo; ?></p>
    <?php endif; ?>
</div>

</body>
</html>
