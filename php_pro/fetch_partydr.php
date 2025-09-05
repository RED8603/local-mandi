


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$pro_query = "SELECT * FROM sale_party where   cus_id='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo $pro_row['curancy_type'];
 ?>
