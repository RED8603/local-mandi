<?php
require_once '../include/database.php';
$id1=$_GET['id1'];
$pro_query="SELECT * FROM marfat where id=$id1 ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo $pro_row['uname'];

?>
