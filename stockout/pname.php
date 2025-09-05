<?php
require_once '../include/database.php';

$id1=$_GET['id1'];

$pro_query="SELECT * FROM product  where code_product=$id1 ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
// $pro_row['wt'];
 $uname =$pro_row['uname'];
 $ename =$pro_row['ename'];
  $labour =$pro_row['labour'];
  $karyaa =$pro_row['karyaa'];
  $com =$pro_row['com'];
  $mun =$pro_row['mun'];
  $market =$pro_row['market'];

$val = array("com"=>"$com","uname"=> "$uname","labour"=> "$labour","karyaa"=>"$karyaa","mun"=> "$mun","market"=> "$market","ename"=>"$ename");
// print_r($val);
echo json_encode($val);
?>
