<?php
session_start();

$_SESSION['vijest'] = "Ovo je vijest spremljena u sjednicu.";

header("Location: index.php");
exit;
