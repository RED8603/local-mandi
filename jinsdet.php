<?php


require_once 'include/header.php';
require_once 'include/database.php';


$pro_query = "SELECT 	* FROM stockin ORDER by 		stock_id  ASC";
$select_pro = mysqli_query($con, $pro_query);

?>
<div id="container">
	<fieldset>
		<legend class="urdu">چیک مال رپورٹ</legend>

		<div class="row">
			<div class="col-md-6 col-lg-2 col-sm-12">
				<form class="" action="php_pro/jinsdet.php" method="POST">
					<label for="" class='urdu'> پارٹی نام </label>
					<input type="text" class="form-control" name='pcode' list="part" value="all">
					<datalist id="part">
						<?php
							$pro_query1 = "SELECT * FROM sale_party where status='PURCHASE' ";
							$select_pro1 = mysqli_query($con, $pro_query1);
							while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
								?>
						<option value="<?php echo $pro_row1['cus_id'] ?>">
							<?php echo $pro_row1['cus_name'] ?><?php echo $pro_row1['cus_uname'] ?></option>
						<?php } ?>
					</datalist>
			</div>
			<div class="col-md-6 col-lg-2 col-sm-12">
				<label for="" class='urdu'> شہر</label>

				<input type="text" name="city" class="form-control" list="city" value="all">

				<datalist id="city">
					<?php
							$select_pro1 = mysqli_query($con, "SELECT * FROM sale_party where status='PURCHASE' group by cus_add ");
							while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
								?>
					<option value="<?php echo $pro_row1['cus_add'] ?>">
						<?php echo $pro_row1['cus_add'] ?><?php echo $pro_row1['cus_add'] ?></option>
					<?php } ?>
				</datalist>
			</div>
			<div class="col-md-6 col-lg-2 col-sm-12">
				<label for="" class='urdu'> جنس </label>

				<input type="text" name="jins" class="form-control" list="jinsss" value="all">

				<datalist id="jinsss">
					<?php
							$jisn_query = "SELECT * FROM product ";
							$select_jins = mysqli_query($con,$jisn_query);
							while ($jins_row = mysqli_fetch_assoc($select_jins)) {
								?>
					<option value="<?php echo $jins_row['uname'] ?>"> <?php echo $jins_row['ename'] ?>
						<?php echo $jins_row['code_product'] ?></option>
					<?php } ?>
				</datalist>
			</div>
			<div class="col-md-6 col-lg-2 col-sm-12">
				<label for="" class='urdu'> گاڈی نمبر </label>
				<input type="text" name="veh" class="form-control" value="all">
			</div>

			<div class="col-md-6 col-lg-2 col-sm-12">
				<label for="" class='urdu'> تاریخ 1 </label>

				<input type="date" name="date1" class="form-control" value="<?php echo date('Y-m-d'); ?>" autofocus
					placeholder="From" class="">
			</div>
			<div class="col-md-6 col-lg-2 col-sm-12">
				<label for="" class='urdu'> تاریخ 2 </label>

				<input type="date" name="date2" class="form-control" placeholder="TO"
					value="<?php echo date('Y-m-d'); ?>" class="">
				<button class="btn btn-primary m-5" name="btn" type="submit">بل تلاش کریں</button>
			</div>
			</form>
		</div>
	</fieldset>

</div>




</body>


</html>