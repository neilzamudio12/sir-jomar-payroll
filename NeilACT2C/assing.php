<?php


$item = "Ballpen";
$quantity = 10;
$price_per_item = 20;
$discount_rate = 0.10; 
$amount_paid = 300;


$total_before_discount = $quantity * $price_per_item;
$discount = $total_before_discount * $discount_rate;
$total_after_discount = $total_before_discount - $discount;
$change = $amount_paid - $total_after_discount;


echo "Item: $item<br>";
echo "Quantity: $quantity<br>";
echo "Price per item: ₱$price_per_item<br>";
echo "Total before discount: ₱$total_before_discount<br>";
echo "Discount (10%): ₱$discount<br>";
echo "Total after discount: ₱$total_after_discount<br>";
echo "Amount paid: ₱$amount_paid<br>";
echo "Change: ₱$change";

?>