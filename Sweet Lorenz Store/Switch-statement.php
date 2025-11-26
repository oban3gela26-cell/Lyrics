<?php
$day = 'Monday';

switch ($day) {
    case 'Monday':
        $offer = '20% off chocolates';
        break;
    case 'Tuesday':
        $offer = '20% off mints';
        break;
    default:
        $offer = 'Buy three packs, get one free';
        break;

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



