<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $delstockin ="DELETE FROM user_info WHERE id='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    header("location:../typeuser?action=typeuser Is Deleted Successful ");

  }else {
    header("location:../typeuser?action=something Error ");

  }

}

?>