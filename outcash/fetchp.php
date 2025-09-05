<?php
include_once '../include/database.php';

$id = $_GET['id1'] ;
$date = $_GET['id2'] ;

$pro_query = "SELECT * FROM debits where  	inv_dr='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
 $name =$pro_row['cus_dr'];
$selname = mysqli_query($con, "SELECT * FROM sale_party where     cus_id ='$name'  ");
$pr= mysqli_fetch_assoc($selname);
  $id1 =$pro_row['date_dr'];//datevalue
  $id2 =$pro_row['cus_dr']; //party_code
  $id3 =$pr['cus_uname'];//part_name
  $id4 = $pro_row['nar_dr']; //nar_dr
  $id5 =$pro_row['amo_dr'];; //amo
  $id6 =$pro_row['type_currancy_dr'];  //bankdr
  $id7 =$pro_row['marfat'];  //bankdr


$val = array("id1"=>"$id1","id2"=> "$id2","id3"=> "$id3","id4"=>"$id4","id5"=> "$id5","id6"=> "$id6","id7"=>"$id7");
// print_r($val);
echo json_encode($val);
 ?>