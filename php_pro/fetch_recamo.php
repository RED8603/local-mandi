
<?php

include_once '../include/database.php';
$var =$_GET['c'];
$date= date("Y-m-d", strtotime($var) );


$pro_query ="SELECT sum(amo_cr) as rec FROM rec_agari where 	date_cr='$date'
";
$select_pro = mysqli_query($con, $pro_query);

$pro_row1 = mysqli_fetch_assoc($select_pro);
echo    $pro_row1['rec'];
?>
