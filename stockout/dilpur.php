<?php
include_once '../include/database.php';

if (isset($_GET['id'])) {
  $inv = $_GET['id'];
  if(isset($_GET['salemall'])){
$st ='salemall=ok';
  }else if(isset($_GET['salebill'])){
$st ='salebill=ok';

  }
  else if(isset($_GET['khared'])){
$st ='khared=ok';

  }
  $delstockin ="DELETE FROM stockin WHERE code_inv='$inv'";
  if (mysqli_query($con,$delstockin)) {
       $delstockled ="DELETE FROM ledgers WHERE inv='$inv' and  typedata='salebill'";
     if (mysqli_query($con,$delstockled)) {
            $delsout ="DELETE FROM stock_out WHERE purch_inv='$inv' ";
       if (mysqli_query($con,$delsout)) {
         $delsoutledger ="DELETE FROM ledgers WHERE inv='$inv' and typedata='sale-cus'";
         $delstockoutledger = mysqli_query($con,$delsoutledger);
         if ($delstockoutledger) {
           $delsexp ="DELETE FROM exp WHERE purid='$inv'";
           $delexp = mysqli_query($con,$delsexp);
           if ($delexp) {
             header("location:../createsalebil?action=Product Is Deleted Successful &$st");
           }
           }
         }
       }
     }
  }
  else {
    header("location:../createsalebil?action=something Error ");

  }

?>