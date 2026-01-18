<?php
$conn = mysqli_connect("localhost", "root", "", "relacija_db");
if (!$conn) {
    die("Greška s bazom");
}

$sql = "
SELECT users.first_name, users.last_name, countries.name AS country
FROM users
INNER JOIN countries ON users.country_id = countries.id
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Korisnici i države</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f8;
}
.box {
    width: 400px;
    margin: 40px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}
.user {
    margin-bottom: 10px;
}
.country {
    color: green;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="box">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="user">
            👤 <?php echo $row['first_name']." ".$row['last_name']; ?>
            (<span class="country"><?php echo $row['country']; ?></span>)
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
