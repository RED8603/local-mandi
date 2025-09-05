


<?php

include_once '../include/database.php';
$inv_pro =1 ;
$pro_query = "SELECT inv_dr FROM debits where type_currancy_dr!='exp' ORDER by inv_dr  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['inv_dr'];
  $inv_pro++;
}
echo $inv_pro;
 ?>
