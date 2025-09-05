<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $delstockin ="DELETE FROM debits where type_currancy_dr!='exp' and inv_dr='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete){
    $delstled ="DELETE FROM ledgers WHERE inv='$purchino' and typedata='Debits'";
    $deleteled = mysqli_query($con,$delstled);
    if ($deleteled) {
      $delstledcr="DELETE FROM ledgers WHERE inv='$purchino' and typedata='Debits2'";
      $deleteledcr = mysqli_query($con,$delstledcr);
      if ($deleteledcr) {
    echo 1;
    }
 }

  }else {
echo 0;
  }

}

?>
