<?php
include_once 'include/database.php';
$_id1 = $_POST["id1"];
$sql = "SELECT * FROM stock_out
WHERE inv='$_id1'";
$result = mysqli_query($con, $sql) or die("SQL Query Failed.");
$row = mysqli_fetch_assoc($result);
 echo $row['sale_nug'] *( ($row['rateee'] - $row['diff_kata']) + $row['laagana'] );

?>
