<?php
$products = [
    "Toffee" => 2.99,
    "Mints" => 1.99,
    "Fudge" => 3,49,
];
?>
<h2>Price List</h2>
<table>
    <tr>
        <th>Ites</th>
        <th>Price</th>
    </tr>
    <?php foreach ($products as $item => $price) { ?>
    <tr>
        <td></td><?= $item ?></td>
        <td><?= $price ?></td>
    </tr>
<?php } ?>
</table> ...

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
