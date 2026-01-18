<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "registration_db"
);

if (!$conn) {
    die("Greška pri spajanju na bazu");
}
