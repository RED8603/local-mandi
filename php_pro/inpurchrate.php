


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$pro_query = "SELECT * FROM stockin where  code_inv='$id'";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo  $pro_row['rate_pur'] * $pro_row['nag_party'] ;

 ?>
