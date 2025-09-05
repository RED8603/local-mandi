


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$pro_query = "SELECT sum(sale_nug) as nug FROM stock_out where  purch_inv='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo  $name = $pro_row['nug'];

 ?>
