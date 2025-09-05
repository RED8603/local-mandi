


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$pro_query = "SELECT * FROM stockin where  		code_inv='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);

$name = $pro_row['saleamountexp'];
echo $amo=-($name)
 ?>
