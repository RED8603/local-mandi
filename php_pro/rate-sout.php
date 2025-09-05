


<?php

// echo "<br />";

// $a  = 0 ;
// $b = 1.5 ;
// $days =49;
// $rate =50;
// while ($a < $days) {
//    $a += $b ;
// echo " $rate * $b = ";
// echo $res= $a  * $rate;
// // echo "<br />";
// // echo $res1= $rate  * 1.5;
//
// echo "<br />";
//
// }
// echo $res;
include_once '../include/database.php';


$datestockout =$_GET['d'];

$id = $_GET['c'];
$pro_query = "SELECT * FROM stockin where   purchi_no ='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
$days_in =$pro_row['days'];
if ($days_in == 0){
echo  $pro_row['rate'];
}else{
$rat = $pro_row['rate'];
$datestockin=$pro_row['stockdate'];
$date1=date_create("$datestockout");
$date2=date_create("$datestockin");
$diff=date_diff($date1,$date2);
 $offset=$diff->format("%a ");
// $days2 = 35 ;
// $rat = 4 ;
if ($offset <= 33) {
  echo $rat ;
}else{
  // days
$int=(int)$offset;

//rate by days
$a  = 33 ;
$c = 0 ;
$d = 0.5 ;
// $ratee = 120 ;
$b = 15 ;
$days = 34;
while ($a < $int) {
   $a += $b ;
 "* 1.5 =";
 $r = $a  * 1.5;
 "<br />";
 $c += $d ;
 $rate2= $c * $rat ;

}
echo $rate2 +  $rat ;
}
}




?>
