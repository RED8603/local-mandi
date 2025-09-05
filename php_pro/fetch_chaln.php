<?php require_once '../include/database.php';

$id1=$_POST['id1'];
$id2=$_POST['id2'];
$id3=$_POST['id3'];
$inv=$_POST['inv'];

$var=$_POST['id4'];
$jins=$_POST['jins'];


$id4= date("Y-m-d", strtotime($var) );
$sqlc="select * from stockout_details where (chalinv='$inv' )";
$resc=mysqli_query($con,$sqlc);
if (mysqli_num_rows($resc) > 0) {
  // output data of each row
  $rowc = mysqli_fetch_assoc($resc);
  //echo  $row['cus_id'];
  if ($inv==$rowc['chalinv'])
  {
    $sqlsdel = "DELETE FROM stockout_details  WHERE chalinv='$inv'";
    if (mysqli_query($con, $sqlsdel) or die (mysqli_error($con))) {
      $sql = "INSERT INTO stockout_details (inv,date_chl,sale_nug,rateee,ujins,chalinv) VALUES ('$id1','$id4','$id2','$id3','$jins','$inv')";
      if (mysqli_query($con, $sql) or die (mysqli_error($con))) {
        echo 1;
          }
  }
}
}else{
$sql = "INSERT INTO stockout_details (inv,date_chl,sale_nug,rateee,ujins,chalinv) VALUES ('$id1','$id4','$id2','$id3','$jins','$inv')";
if (mysqli_query($con, $sql) or die (mysqli_error($con))) {
  echo 1;
}else {
  echo  0;
}
}

?>
