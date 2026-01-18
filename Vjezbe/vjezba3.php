<?php

$naslov = "Vježba 1d — Forma i slika";
$autor  = "Ime Prezime";
$opis   = "Ovo je primjer stranice s GET formom, temom i odabirom slike.";


$tema  = isset($_GET['tema']) ? $_GET['tema'] : 'dark';
$slika = isset($_GET['slika']) ? $_GET['slika'] : 'php';
$prikaziOpis = isset($_GET['opis']);


$dozvoljeneSlike = ['php', 'server', 'code'];

if (!in_array($slika, $dozvoljeneSlike)) {
    $slika = 'php';
}

$putanjaSlike = "img/" . $slika . ".png";
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $naslov; ?></title>

    <style>
        :root {
            --bg-dark: #1f2933;
            --bg-light: #f3f4f6;
            --card-dark: #ffffff;
            --card-light: #ffffff;
            --text-dark: #111827;
            --text-light: #111827;
            --accent: #2563eb;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: <?php echo ($tema === 'light') ? 'var(--bg-light)' : 'var(--bg-dark)'; ?>;
            color: <?php echo ($tema === 'light') ? 'var(--text-light)' : 'var(--text-dark)'; ?>;
        }

        .wrap {
            max-width: 720px;
            margin: 48px auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 2rem;
        }

        p {
            margin-bottom: 16px;
            line-height: 1.6;
        }

        img {
            max-width: 100%;
            border-radius: 12px;
            margin-bottom: 16px;
        }

        form {
            margin-top: 24px;
        }

        fieldset {
            border: none;
            margin-bottom: 16px;
            padding: 0;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid var(--accent);
            border-radius: 10px;
            text-decoration: none;
            color: var(--accent);
            background: transparent;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--accent);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="wrap">
    <?php
        echo "<h1>$naslov</h1>";
        echo "<p>Autor: $autor</p>";
    ?>

    <img src="<?php echo $putanjaSlike; ?>" alt="Odabrana slika">

    <?php
        if ($prikaziOpis) {
            echo "<p>$opis</p>";
        }
    ?>

    <form method="get">
        <fieldset>
            <strong>Tema:</strong>
            <label>
                <input type="radio" name="tema" value="dark" <?php if ($tema === 'dark') echo 'checked'; ?>>
                Dark
            </label>
            <label>
                <input type="radio" name="tema" value="light" <?php if ($tema === 'light') echo 'checked'; ?>>
                Light
            </label>
        </fieldset>

        <fieldset>
            <strong>Slika:</strong>
            <select name="slika">
                <option value="php" <?php if ($slika === 'php') echo 'selected'; ?>>PHP</option>
                <option value="server" <?php if ($slika === 'server') echo 'selected'; ?>>Server</option>
                <option value="code" <?php if ($slika === 'code') echo 'selected'; ?>>Code</option>
            </select>
        </fieldset>

        <fieldset>
            <label>
                <input type="checkbox" name="opis" <?php if ($prikaziOpis) echo 'checked'; ?>>
                Prikaži opis
            </label>
        </fieldset>

        <button class="btn" type="submit">Primijeni odabir</button>
        <a class="btn" href="vjezba1c.php">Natrag na vježbu 1c</a>
    </form>
</div>

</body>
</html>


