<?php require_once '../include/database.php';

$id2=$_POST['id'];
    $sql_led = "DELETE FROM ledgers  WHERE inv='$id2' and typedata='salecus2'";
    $led= mysqli_query($con, $sql_led) or die (mysqli_error($con));
    if ($led) {
      $sql = "DELETE FROM stock_out  WHERE inv='$id2' and status='malsale'";
      if (mysqli_query($con, $sql) or die (mysqli_error($con))) {
            $sqlmalesale = "DELETE FROM ledgers    WHERE inv='$id2' and typedata='malsale'";
                    if (mysqli_query($con, $sqlmalesale) or die (mysqli_error($con))) {
                      echo 1;
          }
      }
    }

?>
