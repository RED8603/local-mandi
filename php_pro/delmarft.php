<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $delstockin ="DELETE FROM marfat WHERE marfat_id='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    header("location:../marft?action=Marft Is Deleted Successful ");

  }else {
    header("location:../marft?action=something Error ");

  }

}

?>
