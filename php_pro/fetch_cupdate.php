<?php require_once '../include/database.php';

$id1=$_POST['id1'];
$id2=$_POST['id2'];
$id3=$_POST['id3'];
$id4=$_POST['id4'];
$id5=$_POST['id5'];
$id6=$_POST['id6'];
$id7=$_POST['id7'];
$id8=$_POST['id8'];
$var = $_POST['id9'];
$id9= date("Y-m-d", strtotime($var) );

$ledid = ($id7+ $id6)* $id5;


    $sql_led = "DELETE FROM ledgers    WHERE id='$id3'";
            $led= mysqli_query($con, $sql_led) or die (mysqli_error($con));
    if ($led) {
      $sql = "DELETE FROM stock_out  WHERE id='$id2'";

      if (mysqli_query($con, $sql) or die (mysqli_error($con))) {

        $sql_led = "INSERT INTO ledgers (inv,typedata,dateledger,partycode,saleamount) VALUES ('$id1','sale-cus','$id9','$id4','$ledid')";
                $led= mysqli_query($con, $sql_led) or die (mysqli_error($con));
        if ($led) {
          $sql = "INSERT INTO stock_out (purch_inv,s_outdate,pname,sale_nug,rateee,laagana,diff_kata) VALUES ('$id1','$id9','$id4','$id5','$id6','$id7','$id8')";

          if (mysqli_query($con, $sql) or die (mysqli_error($con))) {

             echo "Form Submitted succesfully";
          }
          else {
            die('Invalid query: ' . mysql_error()); // show  the error

          }

          mysqli_close($con);

        }

      }
      else {
        die('Invalid query: ' . mysql_error()); // show  the error

      }

      mysqli_close($con);

    }







?>
