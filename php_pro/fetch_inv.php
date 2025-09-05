<?php

include_once '../include/database.php';

$inv_pro =50000;
$pro_query = "SELECT 	inv FROM stock_out where status='malsale' ORDER by 	inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro =$pro_row['inv'];
  $inv_pro++;
};
echo $inv_pro;

 ?>
