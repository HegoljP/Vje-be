<?php
$vijest = "";

if (isset($_COOKIE['vijest'])) {
    $vijest = $_COOKIE['vijest'];
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Kolačići</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .box {
            width: 400px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,.1);
        }
        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 16px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Kolačić</h2>

    <?php
    if ($vijest != "") {
        echo "<p>$vijest</p>";
    } else {
        echo "<p>Nema spremljene vijesti.</p>";
    }
    ?>

    <a href="news.php">Spremi vijest u kolačić</a>
</div>

</body>
</html>
