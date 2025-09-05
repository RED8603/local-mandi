


<?php

include_once '../include/database.php';

if (isset($_GET['c'])) {

$id = $_GET['c'] ;
$pro_query = "SELECT * FROM stockin where     purchi_no ='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo $pro_row['tamount'];
// code...
}
 ?>
