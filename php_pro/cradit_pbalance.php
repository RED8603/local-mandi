

<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$var =$_GET['d'];
$date= date("Y-m-d", strtotime($var));
$pro_query = "SELECT * from sale_party WHERE cus_id ='$id' ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);

$proledger= "SELECT sum(saleamount + debitsss + cradits) as ledger from ledgers WHERE partycode ='$id' and   dateledger <='$date' ";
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
echo $deb - $cr +  $le ;
?>
