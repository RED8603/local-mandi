<?php
include_once '../include/database.php';
$id = $_GET['c'] ;
$var =$_GET['d'];
$date= date("Y-m-d", strtotime($var));
$pro_query = "SELECT * from sale_party WHERE cus_id ='$id' ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
$proledger= "SELECT sum(oldamo) as ledger from ledgers WHERE partycode ='$id' and  
 dateledger <='$date' ";
$selectledg= mysqli_query($con, $proledger);
$proled = mysqli_fetch_assoc($selectledg);
echo  $pro_row['oldamo'] - $proled['ledger'] ;
?>
