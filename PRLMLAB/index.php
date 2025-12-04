<?php 
$user = "John Paul";
$pagbati = "Hello, ".$user.".";
$offer = [
    $item = "Chocolate",
    $qty = 5,
    $price = 5,
    $discount = 4
];
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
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
    <h1>! MULTI-BUY OFFER !</h1>
        <a class="button">Save $<?= $saving?></a>
    <p><?php echo $pagbati?></p><br>
    <p>Buy <?= $offer[1]?> packs of <?= $offer[0]?> for $<?= $offer_price?></p>
    <p>(usual price $<?= $reg_price?>)</p>
</body>
<?php include "includes/footer.php"?>
</html>