<?php
include "db.php";

$id = $_GET['id'];

// DOHVAT KORISNIKA
$userSql = "SELECT * FROM users WHERE id=$id";
$userRes = mysqli_query($conn, $userSql);
$user = mysqli_fetch_assoc($userRes);

// DOHVAT DRŽAVA
$countriesSql = "SELECT * FROM countries";
$countries = mysqli_query($conn, $countriesSql);

// SPREMANJE PROMJENA
if (isset($_POST['save'])) {
    $first = $_POST['first_name'];
    $last  = $_POST['last_name'];
    $country = $_POST['country'];

    $update = "
    UPDATE users 
    SET first_name='$first',
        last_name='$last',
        country_id=$country
    WHERE id=$id
    ";

    mysqli_query($conn, $update);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Edit korisnika</title>

<style>
body { font-family: Arial; background:#f4f6f8; }
.box {
    width: 400px;
    margin: 40px auto;
    background:#fff;
    padding:20px;
    border-radius:8px;
}
input, select {
    width:100%;
    padding:8px;
    margin-bottom:12px;
}
button {
    padding:8px 14px;
}
</style>
</head>
<body>

<div class="box">
<h2>Edit korisnika</h2>

<form method="post">
    <input type="text" name="first_name"
           value="<?php echo $user['first_name']; ?>" required>

    <input type="text" name="last_name"
           value="<?php echo $user['last_name']; ?>" required>

    <select name="country">
        <?php while ($c = mysqli_fetch_assoc($countries)): ?>
            <option value="<?php echo $c['id']; ?>"
                <?php if ($c['id'] == $user['country_id']) echo "selected"; ?>>
                <?php echo $c['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit" name="save">Spremi</button>
</form>

</div>
</body>
</html>
