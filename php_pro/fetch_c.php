<?php require_once '../include/database.php';

$id1=$_POST['id1'];

$id4=$_POST['id4'];
$id5=$_POST['id5'];
$id6=$_POST['id6'];
$id7=$_POST['id7'];
$id8=$_POST['id8'];
$var = $_POST['id9'];
$id10 = $_POST['id10'];
$id11 = $_POST['id11'];

$id9= date("Y-m-d", strtotime($var) );

$ledrate=$id7+ $id6;
$ledid = ($id7+ $id6)* $id5;
$sqlc="select * from stock_out where (inv='$id10' )";
$resc=mysqli_query($con,$sqlc);
if (mysqli_num_rows($resc) > 0) {
  // output data of each row
  $rowc = mysqli_fetch_assoc($resc);
  //echo  $row['cus_id'];
  if ($id10==$rowc['inv'])
  {
    $sql_leddel = "DELETE FROM ledgers  WHERE inv_sale='$id10' and typedata='sale-cus'";
            $leddel= mysqli_query($con, $sql_leddel) or die (mysqli_error($con));
    if ($leddel) {
      $sqlsdel = "DELETE FROM stock_out  WHERE inv='$id10' and status!='malsale'";

      if (mysqli_query($con, $sqlsdel) or die (mysqli_error($con))) {
        $sql_ledlein = "INSERT INTO ledgers (inv_sale,inv,typedata,dateledger,partycode,debitsss,amountnag,jins,ratesale) VALUES ('$id10','$id1','sale-cus','$id9','$id4','$ledid','$id5','$id11','$ledrate')";
        $ledlein= mysqli_query($con, $sql_ledlein) or die (mysqli_error($con));
        if ($ledlein) {
          $sqls = "INSERT INTO stock_out (inv,purch_inv,s_outdate,pname,sale_nug,rateee,laagana,diff_kata,ujins) VALUES ('$id10','$id1','$id9','$id4','$id5','$id6','$id7','$id8','$id11')";
          if (mysqli_query($con, $sqls) or die (mysqli_error($con))) {
            echo 1;
          }
          else {
            echo 0;

          }
          mysqli_close($con);
        }
      }
      else {
      echo 0;
      }
      mysqli_close($con);
    }
  }
}else{

  $sql_led1 = "INSERT INTO ledgers (inv_sale,inv,typedata,dateledger,partycode,debitsss,amountnag,jins,ratesale) VALUES ('$id10','$id1','sale-cus','$id9','$id4','$ledid','$id5','$id11','$ledrate')";
  $led1= mysqli_query($con, $sql_led1) or die (mysqli_error($con));
  if ($led1) {
    $sql1 = "INSERT INTO stock_out (inv,purch_inv,s_outdate,pname,sale_nug,rateee,laagana,diff_kata,ujins) VALUES ('$id10','$id1','$id9','$id4','$id5','$id6','$id7','$id8','$id11')";

    if (mysqli_query($con, $sql1) or die (mysqli_error($con))) {

      echo 1;
    }
    else {
      echo 0;
    }
    mysqli_close($con);

  }

}



?>
