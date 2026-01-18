<?php
$c = null;

if (isset($_GET['a']) && isset($_GET['b'])) {
    $a = $_GET['a'];
    $b = $_GET['b'];

    $c = (3 * $a - $b) / 2;
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Izračun varijable c</title>
</head>
<body>

    <form method="get">
        <p>
            Vrijednost a:
            <input type="number" name="a" required>
        </p>

        <p>
            Vrijednost b:
            <input type="number" name="b" required>
        </p>

        <button type="submit">Pošalji</button>
    </form>

    <?php if ($c !== null): ?>
        <p><strong>Rezultat (c):</strong> <?php echo $c; ?></p>
    <?php endif; ?>

</body>
</html>
