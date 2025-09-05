<?php


require_once 'include/header.php';
require_once 'include/database.php';


$pro_query = "SELECT 	* FROM stockin ORDER by 		stock_id  ASC";
$select_pro = mysqli_query($con, $pro_query);

?>
<div id="content" dir='rtl'>

	<div class="grid_11">

		<div class="widget_top">
			<span class="h_icon blocks_images"></span>
			<h3 class="urdu" style="font-size:25px;"> گاہک رپورٹ </h3>
		</div>

		<div class="widget_content">
			<form id="myForm" method="POST">
				<div class="form-row">
					<div class="col-lg-4 col-md-6 col-sm-6">
						<select class="form-control" id="name_id" name='byname'>
							<option value="all">All</option>
							<?php
							$pro_query1 = "SELECT * FROM sale_party where status='sale' ";
							$select_pro1 = mysqli_query($con, $pro_query1);
							while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
								?>
							<option value="<?php echo $pro_row1['cus_id'] ?>">
								<?php echo $pro_row1['cus_name'] . $pro_row1['cus_uname'] ; ?></option>
							<?php
							} ?>
						</select>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<input type="date" name="date1" class='form-control'
							value="<?php if($_POST['date1']){echo $_POST['date1'];}else{ echo date('Y-m-d');} ?>"
							placeholder="From" class="">
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<input type="date" name="date2" placeholder="TO"
							value="<?php if($_POST['date2']){echo $_POST['date2'];}else{ echo date('Y-m-d'); }?>"
							class="form-control">

					</div>
					<div class="col-lg-4 col-md-6 col-sm-6">
						<button class="btn btn-primary urdu" name="parchi"
							onclick="setAction('php_pro/get_sale_mall_reports.php')" type="submit">پرچی</button>
						<button class="btn btn-success urdu" name="parchi_print"
							onclick="setAction('php_pro/get_sale_mall_reports.php')" type="submit">چٹھہ </button>
						<button class="btn btn-primary  urdu" name="details" onclick="setAction('salemall.php')"
							type="submit">بنام اگراھی </button>
					</div>
				</div>





		</div>
		<table class="table">
			<tr>
				<th style="font-size: 15px;"> <span class="urdu"># تمام
						چیک کریں</span> <input type="checkbox" class='form-check-input' name="checkedall" id="checkAll"
						onclick="toggleCheckboxes(this)"></th>
				<th style="font-size:25px;"> <span class="urdu">نام</span> </th>
				<th style="font-size:25px;"><span class="urdu">نگ</span> </th>
				<th style="font-size:25px;"> <span class="urdu">بنام /رقم</span></th>
			</tr>
			<?php
if (isset($_POST['details'])) {

  $date1 = $_POST['date1'];

  $date2 = $_POST['date2'];
} else{
$date1 = date('Y-m-d');

  $date2 = date('Y-m-d');
}
  $select_purchers ="SELECT  pname ,SUM(sale_nug * (rateee + laagana)) as t_amount_customer ,SUM(sale_nug) AS nag_customer

  FROM stock_out

  WHERE  s_outdate >= '$date1' AND s_outdate <= '$date2'

  GROUP BY 	pname  ";

  $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
        $sr = 1 ;
        $nag_total= 0 ;
        $balanc_total = 0 ;
        while($row_name = mysqli_fetch_assoc($result1)){

          ?>

			<tr>

				<td><input type="checkbox" name="checkbox[]" class='form-check-input' id=""
						value='<?php echo $row_name['pname']; ?>'></td>

				<td>
					<span class="urdu"><?php
            $name = $row_name['pname'];
            $query_name = "SELECT * FROM sale_party WHERE cus_id ='$name'  ";
            $fetchname = mysqli_query($con , $query_name);
            $rowname= mysqli_fetch_assoc($fetchname);
            echo   $rowname['cus_uname'];
            ?>
					</span>
				</td>

				<td><?php  echo $row_name['nag_customer'];  ?></td>

				<td><?php  echo $row_name['t_amount_customer'] ;

            $sr++;



            $balanc_total +=  $row_name['t_amount_customer']  ;

            $nag_total +=  $row_name['nag_customer']  ;



          } ; ?></td>



			</tr>



			<tr>

				<td class="urdu">ٹوٹل نگ</td>

				<td> <?php  echo $nag_total ;?> </td>
				<td class="urdu">ٹوٹل رقم بنام</td>

				<td> <?php   echo   $balanc_total  ; ?></td>

			</tr>

		</table>





		</script>

		</form>

		</body>

		</html>

		<?php    ?>
		</table>
	</div>

	<script>
	function setAction(action) {
		document.getElementById('myForm').action = action;
	}

	function toggleCheckboxes(source) {
		// Get all checkboxes with the name 'checkbox[]'
		const checkboxes = document.querySelectorAll('input[name="checkbox[]"]');
		checkboxes.forEach(checkbox => {
			checkbox.checked = source.checked;
		});
	}
	</script>


	</body>

	<!-- Mirrored from www.lab.westilian.com/bingo-admin/table.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:18 GMT -->

	</html>