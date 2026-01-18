<?php
include "db.php";

$sql = "
SELECT users.id, users.first_name, users.last_name, countries.name AS country
FROM users
INNER JOIN countries ON users.country_id = countries.id
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Lista korisnika</title>

<style>
body { font-family: Arial; background:#f4f6f8; }
.box {
    width: 500px;
    margin: 40px auto;
    background:#fff;
    padding:20px;
    border-radius:8px;
}
.user {
    margin-bottom: 10px;
}
a {
    margin-left: 10px;
    text-decoration:none;
    color: blue;
}
</style>
</head>
<body>

<div class="box">
<h2>Korisnici</h2>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="user">
        👤 <?php echo $row['first_name']." ".$row['last_name']; ?>
        (<?php echo $row['country']; ?>)
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
    </div>
<?php endwhile; ?>

</div>
</body>
</html>
