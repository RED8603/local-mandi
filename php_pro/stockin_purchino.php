


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$sql="SELECT * from stockin where purchi_no='$id'";
$res=mysqli_query($con,$sql);
if (mysqli_num_rows($res) > 0){
  // output data of each row
  $row = mysqli_fetch_assoc($res);
  //echo  $row['cus_id'];
  if ($id==$row['purchi_no'])
  {
    echo "disabled ,Caus Purchi No Already Excit";
  }
}
 ?>
