<?php

include_once '../include/database.php';

$var = $_POST['date'];
$date= date("Y-m-d", strtotime($var) );
$inv = $_POST['inv'];
$cus= $_POST['cus'];
$name= $_POST['name'];
$nar =$_POST['nar'];
$amo = $_POST['amo'];
$oldamo = $_POST['oldamo'];

$amoled = -($amo);
$pbal = $_POST['pbal'];
$type_currancy= $_POST['type_currancy_cr'];
$sql="SELECT * from rec_agari where (inv_cr='$inv')";
$res=mysqli_query($con,$sql);
if (mysqli_num_rows($res) > 0) {
  // output data of each row
  $row = mysqli_fetch_assoc($res);
  //echo  $row['cus_id'];
  if ($inv==$row['inv_cr'])
  {
    $delstockin ="DELETE FROM rec_agari WHERE inv_cr='$inv'";
    $delete = mysqli_query($con,$delstockin);
    if ($delete){
      $delstled ="DELETE FROM ledgers WHERE inv='$inv' and typedata='Agrai'";
      $deleteled = mysqli_query($con,$delstled);
      if ($deleteled) {
        $delstled2 ="DELETE FROM ledgers WHERE inv='$inv' and typedata='Agrai2'";
        $deleteled2 = mysqli_query($con,$delstled2);
        if ($deleteled2) {
          $query="INSERT INTO rec_agari (date_cr ,inv_cr ,  cus_cr ,  name_cr ,  nar_cr ,  amo_cr ,  pbal_cr ,  type_currancy_cr ) VALUES ('$date','$inv','$cus','$name','$nar','$amo','$pbal','$type_currancy')";
          $insert = mysqli_query($con, $query) or die(mysqli_error($con));
          if ($insert)
          {
            $query3 = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,cradits,oldamo) VALUES ('$inv','$cus','Agrai','$date','$nar','$amoled','$oldamo')";

            $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
            if ($insert3) {
              $queryledger = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,debitsss) VALUES ('$inv','$type_currancy','Agrai2','$date','$nar','$amo')";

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
  $query="INSERT INTO rec_agari ( date_cr ,inv_cr ,  cus_cr ,  name_cr ,  nar_cr ,  amo_cr ,  pbal_cr ,  type_currancy_cr  ) VALUES ('$date','$inv','$cus','$name','$nar','$amo','$pbal','$type_currancy')";
  $insert = mysqli_query($con, $query) or die(mysqli_error($con));
  if ($insert)
  {
    $query3 = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,cradits,oldamo) VALUES ('$inv','$cus','Agrai','$date','$nar','$amoled','$oldamo')";

    $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
    if ($insert3) {
      $queryledger = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,debitsss) VALUES ('$inv','$type_currancy','Agrai2','$date','$nar','$amo')";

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
