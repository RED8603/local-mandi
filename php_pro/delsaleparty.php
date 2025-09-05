<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $delstockin ="DELETE FROM sale_party WHERE cus_id='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    echo 1 ;
  }else {
    echo 0 ;
  }

}

?>
