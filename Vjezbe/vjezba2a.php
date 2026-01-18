<?php
$naslov = "Vježba 1b – PHP i CSS";
$autor  = "Ime Prezime";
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

        .muted {
            font-size: 0.9rem;
            color: var(--muted);
        }


        a {
            color: var(--text);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid var(--accent);
            border-radius: 10px;
            color: var(--accent);
            text-decoration: none;
            transition: background 0.2s, color 0.2s, opacity 0.15s;
        }

        .btn:hover {
            background: var(--accent);
            color: #fff;
        }

        .btn:focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 2px;
        }

        .btn:active {
            opacity: 0.85;
        }

        @media (prefers-reduced-motion: reduce) {
            .btn {
                transition: none;
            }
        }
    </style>
</head>
<body>

    <div class="wrap">
        <?php
            echo "<h1>$naslov</h1>";
            echo "<p>Ovu stranicu izradio/la je $autor.</p>";
        ?>

        <a class="btn" href="https://www.php.net" target="_blank">
            Službena PHP dokumentacija
        </a>

        <p class="muted">
            Primjer stranice za vježbu 1b.
        </p>
    </div>

</body>
</html>

