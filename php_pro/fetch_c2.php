<?php require_once '../include/database.php';

$id1=$_POST['id1'];
$id4=$_POST['id4'];
$id5=$_POST['id5'];
$id6=$_POST['id6'];
$id7=$_POST['id7'];
$id8=$_POST['id8'];
$var = $_POST['id9'];
$id10 = $_POST['id10'];
$bag = $_POST['bag'];
$legbag=-($bag);
$lgana =-($id5 * $id7);
$diff =-($id5 * $id8);
$id9= date("Y-m-d", strtotime($var) );
$ledid = (($id7+ ($id6 - $id8 ))* $id5) ;
$salepurin = -($id5 * $id6) ;

$ledrate = ($id7+ $id6);

$sql="select * from stock_out where (inv='$id1' )";
$res=mysqli_query($con,$sql);
if (mysqli_num_rows($res) > 0) {
  // output data of each row
  $row = mysqli_fetch_assoc($res);
  //echo  $row['cus_id'];
  if ($id1==$row['inv'])
  {
    $delstockin ="DELETE FROM stock_out where inv='$id1'";
    $delete = mysqli_query($con,$delstockin);
    if ($delete) {
      $delstockledg ="DELETE FROM ledgers where inv='$id1' and typedata='salecus2'";
      $deleteled = mysqli_query($con,$delstockledg);
      if ($deleteled) {
        $delmalsale ="DELETE FROM ledgers where inv='$id1' and typedata='malsale'";
        $delmale = mysqli_query($con,$delmalsale);
        if ($delmale) {
          $sql_led = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,debitsss,amountnag,jins,ratesale) VALUES ('$id1','salecus2','$id9','$id4','$ledid','$id5','$id10','$ledrate')";
          $led= mysqli_query($con, $sql_led) or die (mysqli_error($con));
          if ($led) {
            $sqlout = "INSERT INTO stock_out (inv,s_outdate,pname,sale_nug,rateee,laagana,diff_kata,status,ujins) VALUES ('$id1','$id9','$id4','$id5','$id6','$id7','$id8','malsale','$id10')";
            $sout=mysqli_query($con,$sqlout) or die (mysqli_error($con));
            if ($sout){
              $sqllagan = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,cradits,amountnag,jins) VALUES ('$id1','malsale','$id9','4009','$lgana','$id5','$id10')";
              $lagain = mysqli_query($con, $sqllagan) or die (mysqli_error($con));
              if ($lagain) {
                $sqldif = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,cradits,amountnag,jins) VALUES ('$id1','malsale','$id9','4008','$diff','$id5','$id10')";
                $difin =mysqli_query($con, $sqldif) or die (mysqli_error($con));
                if ($difin) {
                  $salepur = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,cradits,amountnag,jins) VALUES ('$id1','malsale','$id9','4011','$salepurin','$id5','$id10')";
                  $saleinpur =mysqli_query($con, $salepur) or die (mysqli_error($con));
                  if ($saleinpur) {
                    echo 1;
                  }

                }
              }
            }
          }
        }
      }
    }

  }
}else{
  $sql_led = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,debitsss,amountnag,jins,ratesale) VALUES ('$id1','salecus2','$id9','$id4','$ledid','$id5','$id10','$ledrate')";
  $led= mysqli_query($con, $sql_led) or die (mysqli_error($con));
  if ($led) {
    $sqlout = "INSERT INTO stock_out (inv,s_outdate,pname,sale_nug,rateee,laagana,diff_kata,status,ujins) VALUES ('$id1','$id9','$id4','$id5','$id6','$id7','$id8','malsale','$id10')";
    $sout=mysqli_query($con,$sqlout) or die (mysqli_error($con));
    if ($sout){
      $sqllagan = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,cradits,amountnag,jins) VALUES ('$id1','malsale','$id9','4009','$lgana','$id5','$id10')";
      $lagain = mysqli_query($con, $sqllagan) or die (mysqli_error($con));
      if ($lagain) {
        $sqldif = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,cradits,amountnag,jins) VALUES ('$id1','malsale','$id9','4008','$diff','$id5','$id10')";
        $difin =mysqli_query($con, $sqldif) or die (mysqli_error($con));
        if ($difin) {
          $salepur = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,cradits,amountnag,jins) VALUES ('$id1','malsale','$id9','4011','$salepurin','$id5','$id10')";
          $saleinpur =mysqli_query($con, $salepur) or die (mysqli_error($con));
          if ($saleinpur) {
            echo 1;
          }
        }
      }
    }
  }

}



?>