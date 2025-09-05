<?php
require_once '../include/database.php';
$id = $_GET['id1'];
 $status = $_GET['bilstatus'];

$date= date("Y-m-d", strtotime($id) );
$todate = date('Y-m-d');
 $fetch_pro ="SELECT s.*
 FROM stockin s
 LEFT JOIN (
	 SELECT inv, SUM(sale_nug) AS total_sale_nug
	 FROM stock_out
	 GROUP BY inv
 ) so ON s.code_inv = so.inv
 WHERE s.status_bill = '$status'
   AND (IFNULL(so.total_sale_nug, 0) <> s.nag_party)
 ORDER BY s.code_inv DESC;
 ";
$run_pro  = mysqli_query($con,$fetch_pro);
while ($row_prduct =mysqli_fetch_assoc($run_pro)) {
?>
<tr class='urdu2' id='inserttable'
	style='background-color:<?php if($row_prduct['pending']!=""){echo 'yellow';}else{echo 'lightblue';} ?>;'>
	<td class='urdu'>

		<input type="checkbox" name="checkbox[]" class='form-check-input' id=""
			value='<?php echo $row_prduct['code_inv']; ?>'>

	</td>
	<td>
		<?php   echo $invexp = $row_prduct['code_inv']; ?>
	</td>

	<td>
		<?php echo $row_prduct['stockdate']; ?>
	</td>

	<td>
		<?php
echo $name= $row_prduct['party_code'];
$namep ="SELECT * from sale_party where cus_id='$name'";
$namep  = mysqli_query($con,$namep);
$rowname =mysqli_fetch_assoc($namep);
echo    $rowname['cus_uname'] .
$rowname['cus_name'];
?>
	</td>

	<td class="center">
		<?php  
echo $mcode = $row_prduct['mname'];
if($status == 3 ){
	?>
		<table class=' urdu2' style='width:700px;'>
			<tr>
				<th>گاہک نام</th>
				<th> نگ</th>
				<th>جنس</th>
				<th>پیکنگ</th>

				<th>ریٹ</th>
				<th>ٹوٹل رقم</th>


			</tr>
			<?php
$rowcus  = mysqli_query($con,"SELECT * from stock_out where 	purch_inv='$invexp'");
;
while($fetchrow =mysqli_fetch_assoc($rowcus)){


						 ?>
			<tr>
				<td><?php  
							echo $name= $fetchrow['pname'];
$namep ="SELECT * from sale_party where cus_id='$name'";
$namep  = mysqli_query($con,$namep);
$rowname =mysqli_fetch_assoc($namep);
echo    $rowname['cus_uname'] ;

 ?></td>
				<td><?php echo $fetchrow['sale_nug']; ?></td>
				<td><?php echo $fetchrow['ujins']; ?></td>
				<td><?php echo $fetchrow['laagana']; ?></td>
				<td><?php echo $fetchrow['rateee']; ?></td>
				<td><?php echo $fetchrow['sale_nug'] * $fetchrow['rateee']; ?></td>

			</tr>
			<?php }?>
		</table>
		<?php


}

?>
	</td>
	<td class="center" class="urdu">
		<?php
$jcode = $row_prduct['ujins'];
$namep="SELECT * from product where code_product='$jcode'";
$fetchp  = mysqli_query($con,$namep);
$rowj=mysqli_fetch_assoc($fetchp);
echo $rowj['ename']  .$rowj['uname'];
?>
	</td>
	<td class="center">
		<?php  
echo $row_prduct['marka'];

?>
	</td>
	<td class="center">
		<?php  
echo  $row_prduct['vehical'];

?>
	</td>
	<td class="center">
		<?php   echo $row_prduct['nag_party'] ?>
	</td>



	<td> <?php  echo abs($row_prduct['saleamountexp'])?> </td>
	<?php  $_SESSION['status'] ?>
	<td class="center <?php if($_SESSION['status']!=='owner'){echo "d-none";}?>">
		<span><a class="action-icons c-edit"
				href="createsalebil?editid=<?php echo  $row_prduct['code_inv']; ?>&<?php if($status==1){echo 'salebill=ok';}else if($status==2){echo 'salemall=ok';}else if($status==3){echo 'khared=ok';}  ?>"
				title="Edit">Edit</a></span><span>
			<a onclick="return confirm('Are you sure want to delet Bill?')" class="action-icons c-delete"
				href="stockout/dilpur.php?id=<?php echo  $row_prduct['code_inv']; ?>&<?php if($status==1){echo 'salebill=ok';}else if($status==2){echo 'salemall=ok';}else if($status==3){echo 'khared=ok';}  ?>"
				title="delete">Delete</a>
		</span>

		<span
			class="badge rounded-pill text-bg-primary"><?php if($row_prduct['b_print']!=0){echo $row_prduct['b_print'];} ?></span>
		<div class="btn_30_dark">
			<?php if($status != 3 ){ ?>

			<!-- <a href="php_pro/get_sale_report.php?inv=<?php //echo $row_prduct['code_inv'];?>">
				<span class="icon printer_co"></span><span class="btn_link">print</span></a> -->
			<?php } ?>

		</div>


	</td>
</tr>
<?php } ?>