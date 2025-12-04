<?php 
$user = "John Paul";
$greet = "Welcome back, ".$user.".";
$product = "Lollipop";
$cost = 6.00;
$totals = [];

for ($counter=1; $counter < 11; $counter++){
    $subtotal = $cost * $counter;
    $discountPercent = $counter * 4;
    $discountAmount = $subtotal * ($discountPercent/100);
    $totals[$counter] = $subtotal - $discountAmount;
}
?>
<!-- David, John Paul S. WD-201 -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candy Store Christmas Discount</title>
    <link rel="stylesheet" ref="css/styles.css">
</head>
<?php include "includes/header.php"?>
<body>
    <p><?php if($user){echo $greet;}?></p>
    <h2>LOLLIPOP DISCOUNTS</h2>

    <table>
        <tr>
            <th>PACKS</th>
            <th>PRICE</th>
        </tr>
        <?php foreach ($totals as $qty => $price):?>
        <?php $packs = ($qty == 1) ? "pack" : "packs"; ?>
        <tr>
            <td><?php echo $qty . " " . $packs ?></td>
            <td>$<?php echo number_format($price, 2)?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
<?php include "includes/footer.php"?>
</html>