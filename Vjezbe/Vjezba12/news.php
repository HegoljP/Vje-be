<?php
setcookie(
    "vijest",
    "Ovo je vijest spremljena u kolačić.",
    time() + 3600
);

header("Location: index.php");
exit;
