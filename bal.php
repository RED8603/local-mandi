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
					<span class="urdu">چیک کریں بیلنس شیٹ</span>
				</div>

				<div class="widget_content">
					<form class="" action="php_pro/bal.php" method="GET">
						<div class="form-row">
							<div class="col-lg-3 col-md-4 col-sm-6">
								<span class='urdu'>کھاتہ قسم </span>
								<select name="usertype" id="" class='urdu form-control'>
									<option value="all">All</option>
									<?php
						$seluser  = mysqli_query($con, "SELECT * FROM user_info");
						while ( $rowuser  = mysqli_fetch_assoc($seluser)) {
							?>
									<option value="<?php echo $rowuser['ename'] ?>"><?php echo $rowuser['username'] ; ?>
									</option>
									<?php
						} ?>
								</select>
							</div>
							<div class="col-lg-3 col-md-4 col-sm-6">
								<span class='urdu'> تاریخ</span>

								<input type="date" name="date1" placeholder="TO" value="<?php echo date('Y-m-d'); ?>"
									class="form-control">
							</div>
				<div class="col-lg-3 col-md-4 col-sm-6 <?php if(!isset($_GET['balp'])) {echo 'd-none';}?>">
								
								<span class='urdu'> شہر </span>

								<select name="city" class='form-control'>
									<option value="all">All</option>
									<?php
						$selcity = mysqli_query($con, "SELECT * FROM sale_party group by cus_add");
						while ( $rowcity = mysqli_fetch_assoc($selcity)) {
							?>
									<option value="<?php echo $rowcity['cus_add'] ?>">
										<?php echo $rowcity['cus_add'] ; ?>
									</option>
									<?php
						} ?>
								</select>
								

							</div>
							<button class="btn btn-outline-primary m-5 urdu" name="details" type="submit">بیلنس شیٹ</button>
						</div>



					</form>
					<datalist class="" id="city">

					</datalist>


				</div>




				</body>

				<!-- Mirrored from www.lab.westilian.com/bingo-admin/table.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:18 GMT -->

				</html>