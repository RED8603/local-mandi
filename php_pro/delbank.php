<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $inv = $_GET['inv'];
  $delstockin ="DELETE FROM banks_details WHERE bank_id='$inv'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {

      // code...
      header("location:../bank?action=Product Is Deleted Successful ");


  }else {
    header("location:../bank?action=something Error ");

  }

}

?>
