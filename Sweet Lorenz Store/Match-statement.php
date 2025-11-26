<?php
$day = 'Monday';

$offer = match ($day) {
    'Monday' => '20% off Cotton Candy',
    'Saturday', 'Sunday' => 'Toffee',
    default => '10% off your entire order',
        
}
?>
<!DOCTYPE html>
<html lang= "en">
<head>
    <meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Sweet Lorenz Store</title>
</head>
    <body>
        <h1>Sweet Lorenz Store</h1>
        <h2>Offers on <?= $day;?></h2>
        <p><?= $offer ?></p>
    </body>
    <?php include'Using include.php'; ?>
</html>
