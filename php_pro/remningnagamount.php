


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$pro_query = "SELECT sum(sale_nug) as nag FROM stock_out where purch_inv='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);

$pro_sin = "SELECT * FROM stockin where code_inv='$id'  ";
$select_in = mysqli_query($con, $pro_sin);
$pro_in = mysqli_fetch_assoc($select_in);
echo   $pro_in['nag_party'] - $pro_row['nag'];
 ?>
