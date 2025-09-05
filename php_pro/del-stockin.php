<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $stockinid =$_GET['ledinv'];

  $delstockin ="DELETE FROM stockin WHERE purchi_no='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    $delstockindet ="DELETE FROM stockin_details WHERE purchi='$purchino'";
    $del = mysqli_query($con,$delstockindet);
    if ($del) {
      $delstockledger ="DELETE FROM ledgers WHERE inv='$stockinid' and typedata='Stock-in' ";
      $del_ledger= mysqli_query($con,$delstockledger) or mysqli_error($con);
      if ($del_ledger){
        header("location:../stock-in?action=Stock Is Deleted Successful ");
        // code...
      }else{
        header("location:../stock-in?action=ledger Not del");

      }

  }else {
    header("location:../stock-in?action=something Error");

  }
  }
}

?>
