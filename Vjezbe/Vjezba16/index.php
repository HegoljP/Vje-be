<?php
include "db.php";
$poruka = "";

if (isset($_POST['submit'])) {
    $first = $_POST['first_name'];
    $last  = $_POST['last_name'];
    $email = $_POST['email'];
    $user  = $_POST['username'];
    $pass  = $_POST['password'];
    $country = $_POST['country'];

    if (strlen($user) < 5 || strlen($user) > 10) {
        $poruka = "Username mora imati 5–10 znakova";
    } elseif (strlen($pass) < 4) {
        $poruka = "Password mora imati najmanje 4 znaka";
    } else {
        $pass = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users 
        (first_name, last_name, email, username, password, country)
        VALUES
        ('$first','$last','$email','$user','$pass','$country')";

        if (mysqli_query($conn, $sql)) {
            $poruka = "Registracija uspješna!";
        } else {
            $poruka = "Greška u registraciji";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Form</title>

<style>
body { font-family: Arial; background:#f4f6f8; }
.box {
    width: 400px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
}
input, select {
    width: 100%;
    padding: 8px;
    margin-bottom: 12px;
}
button {
    width: 100%;
    padding: 10px;
    background: #4caf50;
    color: #fff;
    border: none;
}
.error { color: red; }
.success { color: green; }
</style>
</head>

<body>

<div class="box">
<h2>Registration Form</h2>

<form method="post">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <select name="country">
        <option value="">molimo odaberite</option>
        <option value="Hrvatska">Hrvatska</option>
        <option value="Njemačka">Njemačka</option>
        <option value="Austrija">Austrija</option>
    </select>

    <button type="submit" name="submit">Submit</button>
</form>

<?php
if ($poruka) {
    echo "<p class='success'>$poruka</p>";
}
?>

</div>
</body>
</html>
