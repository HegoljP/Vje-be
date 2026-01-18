<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Greška kod spajanja na bazu");
}

$rezultati = [];

if (isset($_POST['trazi'])) {
    $pojam = $_POST['trazi'];

    $sql = "SELECT name, lastname, username 
            FROM users 
            WHERE name LIKE '%$pojam%' 
            OR lastname LIKE '%$pojam%'";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $rezultati[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Tražilica korisnika</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .box {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,.1);
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
        }
        button {
            padding: 8px 14px;
            cursor: pointer;
        }
        .rezultat {
            margin-top: 16px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Tražilica korisnika</h2>

    <form method="post">
        <label>Unesite ime ili prezime:</label>
        <input type="text" name="trazi" required>
        <button type="submit">Pretraži</button>
    </form>

    <div class="rezultat">
        <?php if (!empty($rezultati)): ?>
            <h3>Rezultati:</h3>
            <?php foreach ($rezultati as $korisnik): ?>
                <p>
                    <?php
                        echo $korisnik['name'] . " " .
                             $korisnik['lastname'] .
                             " (" . $korisnik['username'] . ")";
                    ?>
                </p>
            <?php endforeach; ?>
        <?php elseif (isset($_POST['trazi'])): ?>
            <p>Nema rezultata.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
