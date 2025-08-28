<?php
$rate_per_unit = 550;
$subject1_units = 3;
$subject2_units = 5;
$subject3_units = 4;
$total_units = $subject1_units + $subject2_units + $subject3_units;
$total_tuition = $rate_per_unit * $total_units;


if ($total_tuition >= 5000 && $total_tuition < 7999.99 ) {
    $discount = $total_tuition * 0.05;
} 
elseif ($total_tuition >= 8000 && $total_tuition < 9999.99) {
    $discount = $total_tuition * 0.10;
}
elseif ($total_tuition >= 10000 ) {
    $discount = $total_tuition * 0.15;
} 
else {
    $discount = 0;
}

$final_tuition = $total_tuition - $discount;
echo "total units: " .$total_units."<br>";
echo "total tuition: " .$total_tuition. "<br>";
echo "discount: " .$discount. "<br>";
echo "final tuition:" .$final_tuition. "<br>";



?>