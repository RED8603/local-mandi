<?php require_once '../include/database.php';

$id2=$_POST['id2'];


      $sql = "DELETE FROM stockout_details  WHERE chalinv='$id2'";

      if (mysqli_query($con, $sql) or die (mysqli_error($con))) {
echo 1;
      }
      else {
echo 0;
      }

      mysqli_close($con);








?>
