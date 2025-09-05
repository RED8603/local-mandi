


<?php

include_once '../include/database.php';


$id =$_GET['c'];
$pro_query = "SELECT stockin.nag_party, stock_out.snag, COALESCE(stock_out.snag,0) - stockin.nag_party   result FROM stockin
 LEFT JOIN (SELECT parchi_no,SUM(sale_nug) AS snag FROM stock_out  WHERE parchi_no='$id' GROUP BY parchi_no ) stock_out ON stock_out.parchi_no=stockin.purchi_no
 WHERE stockin.purchi_no='$id'
  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo  $pro_row['result'] * -1;
// $id = '350';
// $pro_query = "SELECT * FROM  where    ";
// $select_pro = mysqli_query($con, $pro_query);
// $pro_row = mysqli_fetch_assoc($select_pro);
//
// $sql="SELECT * from stock_out where parchi_no='$id'";
// $res=mysqli_query($con,$sql);
// if (mysqli_num_rows($res) > 0){
//   // output data of each row
//   $row = mysqli_fetch_assoc($res);
//   //echo  $row['cus_id'];
//    $pa=$row['parchi_no'];
//   if ($id=$pa)
//   {
//     $pro_query = "SELECT * FROM stock_out WHERE  parchi_no='$id' ORDER BY id DESC LIMIT 1";
//     $select_pro = mysqli_query($con, $pro_query);
//     $pro_row = mysqli_fetch_assoc($select_pro);
//     echo $pro_row['remnag'];
//   }
//   else
//   {
//     echo "<script>
//     alert('Sorry something went wrong');
//     </script> ";
//   }
// }else{
//
// }
?>
