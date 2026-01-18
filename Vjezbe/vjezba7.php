<?php
$poruka = "";
$prosjek = null;
$konacnaOcjena = null;

if (isset($_POST['kol1'], $_POST['kol2'])) {
    $kol1 = $_POST['kol1'];
    $kol2 = $_POST['kol2'];

    // Provjera raspona ocjena
    if ($kol1 < 1 || $kol1 > 5 || $kol2 < 1 || $kol2 > 5) {
        $poruka = "Ocjene moraju biti u rasponu od 1 do 5.";
    }
    // Ako je jedan kolokvij negativan
    elseif ($kol1 == 1 || $kol2 == 1) {
        $prosjek = ($kol1 + $kol2) / 2;
        $konacnaOcjena = 1;
    }
    // Inače računamo prosjek
    else {
        $prosjek = ($kol1 + $kol2) / 2;
        $konacnaOcjena = round($prosjek);
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Izračun ocjene</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .wrap {
            max-width: 400px;
            margin: 40px auto;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }

        h2 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
        }

        button {
            padding: 10px 16px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .rezultat {
            margin-top: 20px;
            padding: 12px;
            background: #eef2ff;
            border-radius: 8px;
        }

        .greska {
            color: red;
            margin-top: 12px;
        }
    </style>
</head>
<body>

<div class="wrap">
    <h2>Unos kolokvija</h2>

    <form method="post">
        <label>Ocjena I. kolokvija</label>
        <input type="number" name="kol1" min="1" max="5" required>

        <label>Ocjena II. kolokvija</label>
        <input type="number" name="kol2" min="1" max="5" required>

        <button type="submit">Izračunaj</button>
    </form>

    <?php if ($poruka): ?>
        <p class="greska"><?php echo $poruka; ?></p>
    <?php endif; ?>

    <?php if ($prosjek !== null): ?>
        <div class="rezultat">
            <p>Prosjek: <?php echo number_format($prosjek, 2); ?></p>
            <p>Konačna ocjena: <strong><?php echo $konacnaOcjena; ?></strong></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
