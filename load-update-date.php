<?php
include_once 'include/database.php';
$_id1 = $_POST["id1"];
$sql = "SELECT * FROM stockin WHERE code_inv='$_id1'";
$result = mysqli_query($con, $sql) or die("SQL Query Failed.");

if (mysqli_num_rows($result) > 0) {
  // output data of each row
  $row = mysqli_fetch_assoc($result);

  //echo  $row['cus_id'];
  if ($_id1==$row['code_inv'])
  {
    echo $row['stockdate'];
  }
}else{
  $original_date = date('Y-m-d');
  // Creating timestamp from given date
  $timestamp = strtotime($original_date);
  // Creating new date format from that timestamp
  $new_date = date("d-m-Y", $timestamp);
  echo $new_date; // Outputs: 31-03-2019
}
?>
