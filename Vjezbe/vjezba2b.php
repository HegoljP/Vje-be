<?php
$naslov = "PHP dokument — vježba 1c";
$autor = "Ime Prezime";
$opis = "Ova stranica služi za ponavljanje osnova PHP-a i povezivanje s HTML-om.";
$linkInfo = "https://www.php.net";
$linkNatrag = "vjezba1b.php";
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $naslov; ?></title>

    <style>
        :root {
            --bg: #1f2933;
            --card: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --accent: #2563eb;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            font-size: 16px;
        }

        .wrap {
            max-width: 720px;
            margin: 48px auto;
            background: var(--card);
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

        footer {
            margin-top: 24px;
            font-size: 0.9rem;
            color: var(--muted);
        }

        .btn {
            display: inline-block;
            margin-right: 12px;
            padding: 10px 16px;
            border: 1px solid var(--accent);
            border-radius: 10px;
            color: var(--accent);
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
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
            echo "<p>$opis</p>";
            echo "<p>Autor stranice: $autor</p>";
        ?>

        <a class="btn" href="<?php echo $linkInfo; ?>" target="_blank">
            Saznaj više o PHP-u
        </a>

        <a class="btn" href="<?php echo $linkNatrag; ?>">
            Natrag na vježbu 1b
        </a>

        <footer>
            &copy; <?php echo date('Y'); ?>
        </footer>
    </div>

</body>
</html>

<!-- vjezba1c.php -->
