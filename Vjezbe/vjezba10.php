<?php
$brojRijeci = null;
$ulazniNiz = "";

if (isset($_POST['recenica'])) {
    $ulazniNiz = $_POST['recenica'];
    $brojRijeci = str_word_count($ulazniNiz);
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Zadatak str_word_count</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .wrap {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }

        h2 span {
            color: #c026d3;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            font-size: 16px;
        }

        button {
            margin-top: 12px;
            padding: 8px 16px;
            cursor: pointer;
        }

        .rezultat {
            margin-top: 16px;
            color: #c026d3;
        }
    </style>
</head>
<body>

<div class="wrap">
    <h2>Zadatak <span>str_word_count</span></h2>

    <p>
        U zadatku se traži da se ispiše koliko je riječi u rečenici.
        Koristite naredbu <strong>str_word_count</strong>.
    </p>

    <form method="post">
        <label>Ulazni niz:</label>
        <input type="text" name="recenica" value="<?php echo htmlspecialchars($ulazniNiz); ?>" required>

        <button type="submit">ispiši broj riječi</button>
    </form>

    <?php if ($brojRijeci !== null): ?>
        <p class="rezultat">
            ulazni niz:
            <em><?php echo htmlspecialchars($ulazniNiz); ?></em>
            sadrži <strong><?php echo $brojRijeci; ?></strong> riječi.
        </p>
    <?php endif; ?>
</div>

</body>
</html>


