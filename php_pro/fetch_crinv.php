


<?php

include_once '../include/database.php';
$inv_pro =1000 ;
$pro_query = "SELECT inv_cr FROM cradits  ORDER by inv_cr  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['inv_cr'];
  $inv_pro++;
}
echo $inv_pro;
 ?>
