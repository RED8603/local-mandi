<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $inv = $_GET['inv'];
  $delstockin ="DELETE FROM rec_agari WHERE inv_cr='$inv'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    $delstockled ="DELETE FROM ledgers WHERE inv='$inv' and  	typedata='Agrai'";
    $deleteled = mysqli_query($con,$delstockled);
    if ($deleteled) {
      $delstockled2 ="DELETE FROM ledgers WHERE inv='$inv' and  	typedata='Agrai2'";
      $deleteled2= mysqli_query($con,$delstockled2);
      if ($deleteled2) {
        echo 1;
      }
    }

  }else {
    echo 0 ;
  }

}

?>
