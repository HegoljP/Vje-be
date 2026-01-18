<?php
// Trenutni dan u tjednu (1 = ponedjeljak, 7 = nedjelja)
$danUTjednu = date('N');

// Trenutni sat (0–23)
$sat = date('G');

// Trenutni datum (m-d format)
$datum = date('m-d');

// Popis državnih praznika (HR – primjer)
$praznici = [
    '01-01', // Nova godina
    '01-06', // Sveta tri kralja
    '05-01', // Praznik rada
    '06-22', // Dan antifašističke borbe
    '08-05', // Dan pobjede
    '08-15', // Velika Gospa
    '11-01', // Svi sveti
    '12-25', // Božić
    '12-26'  // Sveti Stjepan
];

// Provjera praznika
if (in_array($datum, $praznici)) {
    $status = "Dućan je zatvoren (državni praznik).";
}

// Nedjelja
elseif ($danUTjednu == 7) {
    $status = "Dućan je zatvoren (nedjelja).";
}

// Subota (9–14)
elseif ($danUTjednu == 6) {
    if ($sat >= 9 && $sat < 14) {
        $status = "Dućan je otvoren (subota).";
    } else {
        $status = "Dućan je zatvoren (subota).";
    }
}

// Radni dani (8–20)
else {
    if ($sat >= 8 && $sat < 20) {
        $status = "Dućan je otvoren.";
    } else {
        $status = "Dućan je zatvoren.";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Radno vrijeme dućana</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .box {
            max-width: 400px;
            margin: 40px auto;
            padding: 24px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
            text-align: center;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Status dućana</h2>

    <p><strong>Trenutno vrijeme:</strong> <?php echo date('d.m.Y H:i'); ?></p>
    <p><strong>Status:</strong> <?php echo $status; ?></p>
</div>

</body>
</html>
