<?php
include_once 'include/database.php';
$_id1 = $_POST["id1"];
$sql = "SELECT * FROM stock_out
WHERE inv='$_id1'";
$result = mysqli_query($con, $sql) or die("SQL Query Failed.");
$row = mysqli_fetch_assoc($result);
 $name = $row['pname'];
$sqlname = "SELECT * FROM sale_party
WHERE cus_id='$name'";
$resultname= mysqli_query($con, $sqlname) or die("SQL Query Failed.");
$rowname = mysqli_fetch_assoc($resultname);
echo $rowname['cus_uname'];

?>
