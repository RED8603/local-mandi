<?php
require_once '../include/database.php';
$id1=$_GET['id1'];
$id2=$_GET['id2'];
$selcom = mysqli_query($con, "SELECT * FROM sale_party where cus_id='$id2'  ");
$pro_com = mysqli_fetch_assoc($selcom);
$com2 =$pro_com['comission'];
$pro_query="SELECT * FROM product where uname='$id1'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
 $uname =$pro_row['uname'];

	if($com2==0){
 $com = $pro_row['com'];
	}else{
 $com =$com2;
	}
 $mun = $pro_row['mun'];
 $market = $pro_row['market'];
 $karyaa = $pro_row['karyaa'];
 $labour = $pro_row['labour'];



$val = array("uname"=>"$uname","com"=> "$com","mun"=> "$mun","market"=>"$market","karyaa"=>"$karyaa","labour"=>"$labour");
echo json_encode($val);

?>