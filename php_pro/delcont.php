<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $delstockin ="DELETE FROM cus_tab WHERE cus_id='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete){
    header("location:../contractor?action=Contractor Is Deleted Successful ");

  }else {
    header("location:../contractor?action=something Error ");

  }

}

?>
