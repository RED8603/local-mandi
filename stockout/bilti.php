<?php
require_once '../include/database.php';

$id1=$_GET['id1'];
$datebill=$_GET['stockdate'];

$date= date("Y-m-d", strtotime($datebill));

$pname= "SELECT * FROM sale_party where cus_id='$id1'  ";
$selname = mysqli_query($con, $pname);
$rowname = mysqli_fetch_assoc($selname);
$proledger= "SELECT sum(saleamount + debitsss + cradits) as ledger from ledgers WHERE partycode ='$id1' and   dateledger<='$date' ";
$selectledg= mysqli_query($con, $proledger);
$proled = mysqli_fetch_assoc($selectledg);
if (!is_numeric($pro_row['curancy_type'])) {
  $deb = 0 ;
}else{
  $deb =$pro_row['curancy_type'] ;
}
if (!is_numeric($pro_row['op_amount'])) {
  $cr =  0 ;
}else{
  $cr = $pro_row['op_amount'] ;
}
if (!is_numeric($proled['ledger'])) {
  $le=0;
}else{
   $le= $proled['ledger'] ;
 }
 $pbal =$deb - $cr +  $le ;

$uname =$rowname['cus_uname'] .'|'. $pbal;

$val = array("uname"=>"$uname");
// print_r($val);
echo json_encode($val);
// print_r($val);
?>