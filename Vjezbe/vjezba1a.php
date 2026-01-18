<?php
$naslov = "Moja prva PHP stranica";
$autor = "Ime Prezime";
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $naslov; ?></title>
</head>
<body>

    <?php
        echo "<h1>$naslov</h1>";
        echo "<p>Ovu stranicu izradio/la je $autor.</p>";
    ?>

    <a href="https://www.php.net" target="_blank">Posjeti službenu PHP stranicu</a>

</body>
</html>


