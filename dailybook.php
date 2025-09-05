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

					<h3 class="urdu" style="font-size:30px;">رو‍‍‍‍‍‍‍‍‍‍‍زنامچہ بک</h3>
				</div>
				<div class="widget_content">
					<form class="" action="php_pro/dailybook.php" method="get">
						<input type="date" name="date" value="<?php echo date('Y-m-d');?>" autofocus placeholder="From" class="">

						<button  class="btn btn-outline-primary m-5 " name="btn_cash" type="submit">Print-out</button>
					</form>


				</div>
			</div>
		</div>

	</div>
	<span class="clear"></span>
</div>

<?php
//  $pro_query1 = "SELECT 	* FROM stock_out ORDER by 	id  ASC";
// $select_pro1 = mysqli_query($con, $pro_query1);
 ?>

<span class="clear"></span>
</div>
</div>




</body>

<!-- Mirrored from www.lab.westilian.com/bingo-admin/table.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:18 GMT -->
</html>
