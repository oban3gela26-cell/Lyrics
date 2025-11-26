<?php
$packs = 5;
$price = 1.99;
?>
...
<h2>Sweet Lorenz store</h2>
<p>
   <?php
   do {
    echo $packs;
    echo ' packs cost $';
    echo $price * $packs;
    echo '<br>';
    $packs--;
} while ($packs > 0);
    ?>
</p>
?>
<!DOCTYPE html>
<html lang= "en">
<head>
    <meta charset="UTF-8">
    <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Sweet Lorenz Store</title>
</head>
   <?php include'Using include.php'; ?>
</html>