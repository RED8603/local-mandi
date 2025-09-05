<?php
include_once '../include/database.php';


if (isset($_GET['id'])) {
  $inv = $_GET['id'];
  $delstockin ="DELETE FROM stockin WHERE code_inv='$inv'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    $delsalepur ="DELETE FROM ledgers WHERE inv='$inv' and  typedata='salebill2'";
     $delsalepur = mysqli_query($con,$delsalepur);
     if ($delsalepur) {
       $delstockled ="DELETE FROM ledgers WHERE inv='$inv' and  typedata='salebill'";
     $deleteled = mysqli_query($con,$delstockled);
     if ($deleteled) {
       $sql="select * from stock_out where (purch_inv='$inv' )";
       $res=mysqli_query($con,$sql);
       if (mysqli_num_rows($res) > 0) {
         // output data of each row
         $row = mysqli_fetch_assoc($res);
         //echo  $row['cus_id'];
         if ($inv==$row['purch_inv'])
         {
           $delsout ="DELETE FROM stock_out WHERE purch_inv='$inv' and status!='malsale'";
           $delstockout = mysqli_query($con,$delsout);
         }
       }else{
         $delsout ="DELETE FROM stockout_details WHERE inv='$inv'";
         $delstockout = mysqli_query($con,$delsout);
       }

       if ($delstockout) {
         $delsoutledger ="DELETE FROM ledgers WHERE inv='$inv' and typedata='sale-cus'";
         $delstockoutledger = mysqli_query($con,$delsoutledger);
         if ($delstockoutledger) {
           $delsexp ="DELETE FROM exp WHERE purid='$inv'";
           $delexp = mysqli_query($con,$delsexp);
           if ($delexp) {
             $delsexpledger ="DELETE FROM ledgers WHERE inv='$inv' and typedata='exp'";
             $delstocexpledger = mysqli_query($con,$delsexpledger);
             if ($delstocexpledger) {
               $querysalebil= "DELETE FROM debits   WHERE  inv_dr='$inv' and	type_currancy_dr='exp'";
               if (mysqli_query($con,$querysalebil)) {
               header("location:../stock-in?action=Product Is Deleted Successful ");
             }
             }
           }
         }
       }
     }
     }
  }
  else {
    header("location:../stock-in?action=something Error ");

  }
}

?>
