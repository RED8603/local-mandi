<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$pro_query = "SELECT * FROM marfat  where   marfat_id	 ='$id'";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro) ;
echo $pro_row['ename'];




 ?>
