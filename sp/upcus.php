<?php
require_once '../include/database.php';

$id1=$_GET['id1'];
$pro_query="SELECT * FROM sale_party  where cus_id=$id1 ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
// $pro_row['wt'];
 $cus_name =$pro_row['cus_name'];
 $cus_uname =$pro_row['cus_uname'];
  $cus_add =$pro_row['cus_add'];
  $cus_city =$pro_row['cus_city'];
  $cus_phone =$pro_row['cus_phone'];
  $op_amount =$pro_row['op_amount'];
  $curancy_type =$pro_row['curancy_type'];
  $amo =$pro_row['amo'];
  $cus_date =$pro_row['cus_date'];
  $selectyearsuser =$pro_row['selectyearsuser'];
  $status =$pro_row['status'];
  $jins =$pro_row['jins'];
  $bank =$pro_row['bank'];
  $nar =$pro_row['nar'];
  $oldamo =$pro_row['oldamo'];
  $comission =$pro_row['comission'];



$val = array("v1"=>"$cus_name","v2"=> "$cus_uname","v3"=> "$cus_add","v4"=>"$cus_city","v5"=> "$cus_phone","v6"=> "$op_amount","v7"=>"$curancy_type","v8"=>"$amo","v9"=>"$cus_date","v10"=> "$selectyearsuser","v11"=> "$status","v12"=>"$jins","v13"=>"$bank","v14"=>"$nar","v15"=>"$oldamo","v16"=>"$comission");
// print_r($val);
echo json_encode($val);
?>