<?php


require_once 'include/header.php';
require_once 'include/database.php';


$pro_query = "SELECT 	* FROM stockin ORDER by stock_id  ASC";
$select_pro = mysqli_query($con, $pro_query);

?>
<div id="content">
	<div class="grid_container">

		<div class="grid_12">

			<div class="widget_wrap">
				<div class="widget_top">
					<span class="h_icon blocks_images"></span>
					<h6>Table</h6>
				</div>

				<div class="widget_content">
					<h3>Cehck Copy Details</h3>
					<form class="" action="php_pro/purchi.php" method="post">
						<input type="text"  name="date1" id="copyno1" onchange="copynofetch()" value=""  list="copyno" required autofocus placeholder="Slip #" >
						<input type="text" name="date2" placeholder="Invoice #" required id="invno"  value="">
						<button  class="btn btn-outline-primary m-5 " name="btn"  type="submit">Print-out</button>
					</form>
					<datalist  id="copyno" >
						<?php
						$pro_query1 = "SELECT distinct  purchi_no  FROM stockin ";
						$select_pro1 = mysqli_query($con, $pro_query1);
						while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
							?>
							<option value="<?php echo $pro_row1['purchi_no'] ?> ">Purchino:</option>
						<?php } ?>
					</datalist>
					<table class="display" id="data_tbl_tools">

						<thead>
							<tr>
								<th>
									Labour #
								</th>
								<th>
									Account
								</th>
								<th>
									Years
								</th>
								<th >
									Product
								</th>
								<th>
									Slip#
								</th>
								<th>
									labour amount
								</th>
								<th>
									Total Labour
								</th>
								<th>
									Total Nag
								</th>
							</tr>
						</thead>
						<tbody>
							<?php while ( $pro_row = mysqli_fetch_assoc($select_pro)) {

								?>
								<tr class="gradeC">
									<td>
										<?php
										echo 	$pro_row['code_lab']	;
										?>
									</td>
									<td>
										<?php
										echo 	$pro_row['laber']	;
										?>

									</td>
									<td>
										<?php
										echo 	$pro_row['laber_years']	;
										?>
									</td>
									<td   class="urdu">
										<?php
										echo $pro_row['ujins'] ?>
									</td>

									<td class="center">
										<?php
										echo 	$pro_row['purchi_no']	;
										?>
									</td>


									<td>
										<?php
										echo 	$pro_row['laberamount']	;
										?>
									</td>
									<td class="center">
										<?php
										echo 	$pro_row['tlaber']	;
										?>
									</td>
									<td class="center">
										<?php
										echo 	$pro_row['totalnagp']	;
										?>
									</td>
								</tr>
							<?php } ?>
						</tbody>
						<tfoot>
							<tr>
								<th>
									Labour #
								</th>
								<th>
									Account
								</th>
								<th>
									Years
								</th>
								<th>
									Slip#
								</th>
								<th>
									labour amount
								</th>
								<th>
									Total Labour
								</th>
								<th>
									Total Nag
								</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>

	</div>
	<span class="clear"></span>
</div>

<?php
 $pro_query1 = "SELECT 	* FROM stock_out ORDER by 	id  ASC";
$select_pro1 = mysqli_query($con, $pro_query1);
 ?>
<div class="grid_container">

	<div class="grid_12">

		<div class="widget_wrap">
			<div class="widget_top">
				<span class="h_icon blocks_images"></span>
				<h6>Table</h6>
			</div>

			<div class="widget_content">
				<h3> Stock Out Labour</h3>
				<form class="" action="php_pro/laber.php" method="get">
					<input type="text" name="date1" value="<?php echo date('y-m-d') ?> " autofocus placeholder="From" class="datepicker">
					<input type="text" name="date2" placeholder="TO"   value=" <?php echo date('y-m-d') ?> " class="datepicker">
					<button  class="btn btn-outline-primary m-5 " name="btn" type="submit">Print-out</button>
				</form>
				<table class="display" id="data_tbl_tools">

					<thead>
						<tr>
							<th>
								Labour #
							</th>
							<th>
								Account
							</th>
							<th>
								Years
							</th>
							<th >
								Product
							</th>
							<th>
								Slip#
							</th>
							<th>
								labour amount
							</th>
							<th>
								Total Labour
							</th>
							<th>
								Total Nag
							</th>
						</tr>
					</thead>
					<tbody>
						<?php while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {

							?>
							<tr class="gradeC">
								<td>
									<?php
									echo 	$pro_row1['lab_code']	;
									?>
								</td>
								<td>
									<?php
									echo 	$pro_row1['accountlab']	;
									?>

								</td>
								<td>
									<?php
									echo 	$pro_row1['labyear']	;
									?>
								</td>
								<td   class="urdu">
									<?php
									echo $pro_row1['ujins'] ?>
								</td>

								<td class="center">
									<?php
									echo 	$pro_row1['parchi_no']	;
									?>
								</td>


								<td>
									<?php
									echo 	$pro_row1['laberamount']	;
									?>
								</td>
								<td class="center">
									<?php
									echo 	$pro_row1['totallab']	;
									?>
								</td>
								<td class="center">
									<?php
									echo 	$pro_row1['sale_nug']	;
									?>
								</td>
							</tr>
						<?php } ?>
					</tbody>
					<tfoot>
						<tr>
							<th>
								Labour #
							</th>
							<th>
								Account
							</th>
							<th>
								Years
							</th>
							<th>
								Slip#
							</th>
							<th>
								labour amount
							</th>
							<th>
								Total Labour
							</th>
							<th>
								Total Nag
							</th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

</div>
<span class="clear"></span>
</div>
</div>



<script type="text/javascript">
function copynofetch(){
	var cus_name_id = document.getElementById('copyno1').value;

	if (window.XMLHttpRequest) {

		// code for IE7+, Firefox, Chrome, Opera, Safari

		xmlhttp = new XMLHttpRequest();

	}

	xmlhttp.onreadystatechange = function() {

		if (this.readyState == 4 && this.status == 200) {

			document.getElementById('invno').value= this.responseText;

		}

	};

	xmlhttp.open("GET","php_pro/copyno.php?c="+cus_name_id,true);



	xmlhttp.send();

}

</script>
</body>

</html>
