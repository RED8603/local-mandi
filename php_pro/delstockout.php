<?php
include_once '../include/database.php';
if (isset($_GET['inv'])){
  $purchino=$_GET['inv'];
  // $updasalenag=$_GET['salenag'];
  // $stockindetails=$_GET['parchino'];
  $pro_query1 ="DELETE FROM stockout_details WHERE inv_stockout='$purchino'";
  $select_pro1 = mysqli_query($con, $pro_query1) or die(mysqli_error($con));
      if ($select_pro1){
        $delstoledger ="DELETE FROM ledgers WHERE inv='$purchino' and typedata='Stock-out'";
        $delled = mysqli_query($con,$delstoledger);
        if ($delled){
          $delstockin ="DELETE FROM stock_out WHERE inv='$purchino'";
          $delete = mysqli_query($con,$delstockin);
          if ($delete) {
              header("location:../stock-out?action=Stock Is Deleted Successfully");
            }else {
              header("location:../stock-out?action=something Error");
            }
          }
        }
    else {
      header("location:../stock-out?action=something Error");
    }
  }
?>
