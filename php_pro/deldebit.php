<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $delstockin ="DELETE FROM cradits WHERE inv_cr='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete){
    $delstled ="DELETE FROM ledgers WHERE inv='$purchino' and typedata='Cradit'";
    $deleteled = mysqli_query($con,$delstled);
    if ($deleteled) {
      $delstleddeb ="DELETE FROM ledgers WHERE inv='$purchino' and typedata='Cradit2'";
      $deleteledd = mysqli_query($con,$delstleddeb);
      if ($deleteledd) {
      echo 1;
      }
  }

  }else {
echo 0;
  }

}

?>
