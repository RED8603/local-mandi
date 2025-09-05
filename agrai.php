<?php


require_once 'include/header.php';
require_once 'include/database.php';


$pro_query = "SELECT 	* FROM stockin ORDER by 		stock_id  ASC";
$select_pro = mysqli_query($con, $pro_query);

?>
<div id="content">
	<div class="grid_container">

		<div class="grid_11">

			<div class="widget_wrap">
				<div class="widget_top">
					<span class="h_icon blocks_images"></span>
					<h3 class="urdu" style="font-size:25px;">سیل مال رپورٹ</h3>
				</div>

				<div class="widget_content">
					<form class="" action="php_pro/get_agrai_report.php" method="post">
						<select class="" name="typeuser">
							<option value="new">NEW</option>
							<option value="dead">DEAD</option>
						</select>
						<input type="text" list="city" name="city" value="All" autofocus placeholder="From" class="">

						<input type="date" name="date1" placeholder="TO"   value="<?php echo date('Y-m-d'); ?>" class="">
						<button  class="btn btn-outline-primary m-5" name="details" type="submit">اگراھی</button>
						<button  class="btn btn-outline-primary m-5 " name="withdaily" type="submit">اگراھی بنام کھاتہ</button>
					</form>

					<datalist class="" id="city">
						<?php

						$pro_query1 = "select DISTINCT cus_add FROM sale_party";
						$select_pro1 = mysqli_query($con, $pro_query1);
						while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
							?>
							<option value="<?php echo $pro_row1['cus_add'] ?>"><?php echo $pro_row1['cus_add'] ; ?></option>
							<?php
						} ?>
					</datalist>


			</div>




		</body>

		<!-- Mirrored from www.lab.westilian.com/bingo-admin/table.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:18 GMT -->
		</html>
