


<?php

include_once '../include/database.php';


$id =$_GET['c'];
$date =$_GET['d'];

$pro_query = "SELECT * FROM stockin where     purchi_no='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
 $pro_row['days'];
  $days= $pro_row['stockdate'];
 $date;
// $date1 = "2020-03-24";
// $date2 = "2020-06-26";
//
// $diff = abs(strtotime($date2) - strtotime($date1));
//
// $years = floor($diff / (365*60*60*24));
// $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
// $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
//
// printf("%d years, %d months, %d days\n", $years, $months, $days);
//


$date1=date_create("$date");
$date2=date_create("$days");
$diff=date_diff($date1,$date2);
echo $diff->format("%a ");
 ?>
