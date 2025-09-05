


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$inv = $_GET['d'] ;

$pro_query = "SELECT * FROM stock_out where  inv='$inv'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo   $pro_row['sale_nug'] ;
 ?>
