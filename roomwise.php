<?php


require_once 'include/header.php';
require_once 'include/database.php';
$pro_query ="SELECT * FROM `stockin_details` ORDER BY `room` ASC";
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
					<h3>Details Room Wise</h3>
					<form class="" action="php_pro/jinswisedetils.php" method="post">
						<select class="" name="">
							<option value="2019-20">2019-20</option>
							<option value="2020-21">2020-21</option>
						</select>
						<input type="text" name="code" list="part" value="" autofocus placeholder="Code" >
						<datalist  id="part" >
							<?php
							$pro_query1 = "SELECT * FROM `stockin_details` ORDER BY `room` ASC";
							$select_pro1 = mysqli_query($con, $pro_query1);
							while ($pro_row1 = mysqli_fetch_assoc($select_pro1)){
								?>
								<option value="<?php echo $pro_row1['ename'] ?>"></option>
							<?php } ?>
						</datalist>
						<input type="text" name="date1" value="01/01/2019"  placeholder="From" class="">
						<input type="date" name="date2" placeholder="TO" value="<?php echo date('yy-m-d');?>" class="">
						<button  class="btn btn-outline-primary m-5 " name="btn" type="submit">Print-out</button>
					</form>
					<table class="display" id="data_tbl_tools">
						<thead>
							<tr>
								<th>purchi#</th>
								<th>
									Room #
								</th>
								<th>
									Marka
								</th>
								<th>
										Chalan
								</th>
								<th >
										Nag
								</th>
								<th>
									rack#
								</th>
							</tr>
						</thead>
						<tbody>
							<?php while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
								?>
								<tr class="gradeC">
									<td>
										<?php
										echo 	$pro_row['purchi']	;
										?>
									</td>
									<td>
										<?php
										echo 	$pro_row['room']	;
										?>

									</td>
									<td>
										<?php
										echo 	$pro_row['marka']	;
										?>
									</td>
									<td >
										<?php
										echo $pro_row['chalan'] ?>
									</td>

									<td>
										<?php
										echo 	$pro_row['nag']	;
										?>
									</td>


									<td>
										<?php
										echo 	$pro_row['rack']	;
										?>
									</td>

								</tr>
							<?php } ?>
						</tbody>
						<tfoot>
							<tr>
								<th>purchi#</th>
								<th>
									Room #
								</th>
								<th>
									Marka
								</th>
								<th>
										Chalan
								</th>
								<th >
										Nag
								</th>
								<th>
									rack#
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




</body>

<!-- Mirrored from www.lab.westilian.com/bingo-admin/table.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:18 GMT -->
</html>
