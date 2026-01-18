<?php
$conn = mysqli_connect("localhost", "root", "", "relacija_db");
if (!$conn) {
    die("Greška pri spajanju na bazu");
}
