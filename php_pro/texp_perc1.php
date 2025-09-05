


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$namexp ="SELECT sum(cams1 + mzdori1+ karya1+market1+ munshi1 + lcal + mazda + storeamount + naqadamo) as sumexp from exp where purid='$id'";
$namexp  = mysqli_query($con,$namexp);
$rowexp =mysqli_fetch_assoc($namexp);
echo $rowexp['sumexp'];


 ?>
