<?php require_once '../include/database.php';

$id2=$_GET['id2'];
// $id3=$_GET['id3'];
    $sql_led = "DELETE FROM ledgers   WHERE inv_sale='$id2'";
            $led= mysqli_query($con, $sql_led) or die (mysqli_error($con));
    if ($led) {
      $sql = "DELETE FROM stock_out  WHERE 	inv='$id2' and status!='malsale'";

      if (mysqli_query($con, $sql) or die (mysqli_error($con))) {

         echo 1;
      }
      else {
    echo 0;

      }
      mysqli_close($con);

    }


?>
