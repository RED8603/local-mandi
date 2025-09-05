<?php

include_once '../include/database.php';

$var = $_POST['date'];
$date= date("Y-m-d", strtotime($var) );
$inv = $_POST['inv'];
$cus= $_POST['cus'];
$name= $_POST['name'];
$nar =$_POST['nar'];
$addmarfat =$_POST['addmarfat'];

$amo =$_POST['amo'];
$amoled = -($amo);

$pbal = $_POST['pbal'];
$type_currancy= $_POST['type_currancy_cr'];
$sql="SELECT * from cradits where (	inv_cr='$inv')";
$res=mysqli_query($con,$sql);
if (mysqli_num_rows($res) > 0) {
  // output data of each row
  $row = mysqli_fetch_assoc($res);
  //echo  $row['cus_id'];
  if ($inv==$row['inv_cr'])
  {
    $delstockin ="DELETE FROM cradits WHERE inv_cr='$inv'";
    $delete = mysqli_query($con,$delstockin);
    if ($delete){
      $delstled ="DELETE FROM ledgers WHERE inv='$inv' and typedata='Cradit'";
      $deleteled = mysqli_query($con,$delstled);
      if ($deleteled) {
        $delstleddr ="DELETE FROM ledgers WHERE inv='$inv' and typedata='Cradit2'";
        if ($deleteleddr = mysqli_query($con,$delstleddr)) {
          // code...
      $query="INSERT INTO cradits (date_cr ,inv_cr ,  cus_cr ,  name_cr ,  nar_cr ,  amo_cr ,  pbal_cr ,  type_currancy_cr,marfat ) VALUES ('$date','$inv','$cus','$name','$nar','$amo','$pbal','$type_currancy','$addmarfat')";
      $insert = mysqli_query($con, $query) or die(mysqli_error($con));
      if ($insert)
      {
        $query3 = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,cradits,marfat) VALUES ('$inv','$cus','Cradit','$date','$nar','$amoled','$addmarfat')";

        $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
        if ($insert3) {
          $queryledger = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,debitsss,marfat) VALUES ('$inv','$type_currancy','Cradit2','$date','$nar','$amo','$addmarfat')";

          $insertledger = mysqli_query($con,$queryledger)or die(mysqli_error($con));
          if ($insertledger) {
          echo 1;

          }
          else {
          echo 0;

          }
        }
        //echo "data inseret" ;
      }
        }

      }

    }else {
      echo 0;
    }
  }
}else{
  $query="INSERT INTO cradits ( date_cr ,inv_cr ,  cus_cr ,  name_cr ,  nar_cr ,  amo_cr ,  pbal_cr ,  type_currancy_cr,marfat  ) VALUES ('$date','$inv','$cus','$name','$nar','$amo','$pbal','$type_currancy','$addmarfat')";
  $insert = mysqli_query($con, $query) or die(mysqli_error($con));
  if ($insert)
  {
    $query3 = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,cradits,marfat) VALUES ('$inv','$cus','Cradit','$date','$nar','$amoled','$addmarfat')";

    $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
    if ($insert3) {
      $queryledger = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,debitsss,marfat) VALUES ('$inv','$type_currancy','Cradit2','$date','$nar','$amo','$addmarfat')";

      $insertledger = mysqli_query($con,$queryledger)or die(mysqli_error($con));
      if ($insertledger) {
      echo 1;

      }
      else {
      echo 0;

      }
    }
    //echo "data inseret" ;
  }
}
?>