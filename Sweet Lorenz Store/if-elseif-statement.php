<?php
$stock = 10;
$ordered = 5;

if ($stock  > 0) {
    $message = 'in stock';
} elseif ($ordered > 0) {
    $message = 'Coming Soon';
} else {
    $message = 'Sold out';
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
        <h2>Cotton Candy</h2>
        <p><?= $message ?></p>
    </body>
    <?php include'Using include.php'; ?>
</html>



