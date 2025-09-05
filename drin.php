<?php

include_once '../include/database.php';

$var = $_POST['date'];
$date= date("Y-m-d", strtotime($var) );
$inv = $_POST['inv'];
$cus= $_POST['cus'];
$name= $_POST['name'];
$nar =$_POST['nar'];
$amo = $_POST['amo'];
$amoled = -($amo);
$pbal = $_POST['pbal'];
$type_currancy= $_POST['type_currancy_cr'];
$sql="SELECT * from debits where (	inv_dr='$inv'  )";
$res=mysqli_query($con,$sql);
if (mysqli_num_rows($res) > 0) {
  // output data of each row
  $row = mysqli_fetch_assoc($res);
  //echo  $row['cus_id'];
  if ($inv==$row['inv_dr'])
  {
    $delstockin ="DELETE FROM debits where type_currancy_dr!='exp' and inv_dr='$inv'";
    $delete = mysqli_query($con,$delstockin);
    if ($delete){
      $delstled ="DELETE FROM ledgers WHERE inv='$inv' and typedata='Debits'";
      $deleteled = mysqli_query($con,$delstled);
      if ($deleteled) {
        $delcr ="DELETE FROM ledgers WHERE inv='$inv' and typedata='Cradit'";
        $deletcr = mysqli_query($con,$delcr);
        if ($deletcr) {
          $query="INSERT INTO debits (date_dr ,  inv_dr ,  cus_dr ,  name_dr ,  nar_dr ,  amo_dr ,  pbal_dr ,  type_currancy_dr  ) VALUES ('$date','$inv','$cus','$name','$nar','$amo','$pbal','$type_currancy')";
      $insert = mysqli_query($con, $query) or die(mysqli_error($con));
      if ($insert)
      {
        $query3 = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,debitsss) VALUES ('$inv','$cus','Debits','$date','$nar','$amo')";

        $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
        if ($insert3) {
          $queryledger = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,cradits) VALUES ('$inv','$type_currancy','Cradit','$date','$nar','$amoled')";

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
  $query="INSERT INTO debits (date_dr ,  inv_dr ,  cus_dr ,  name_dr ,  nar_dr ,  amo_dr ,  pbal_dr ,  type_currancy_dr ) VALUES ('$date','$inv','$cus','$name','$nar','$amo','$pbal','$type_currancy')";
  $insert = mysqli_query($con, $query) or die(mysqli_error($con));
  if ($insert)
  {
    $query3 = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,debitsss) VALUES ('$inv','$cus','Debits','$date','$nar','$amo')";

    $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
    if ($insert3) {
      $queryledger = "INSERT INTO ledgers (inv,partycode,typedata,dateledger,nar,cradits) VALUES ('$inv','$type_currancy','Cradit','$date','$nar','$amoled')";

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
