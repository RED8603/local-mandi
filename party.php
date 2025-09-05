<?php


require_once 'include/header.php';
require_once 'include/database.php';


$pro_query ="SELECT * FROM ledgers ORDER BY dateledger  ASC";
$select_pro = mysqli_query($con, $pro_query);

?>
<div id="container" style='margin:100px;' dir="rtl">
	<h3 style='text-align:center;'>Party Ledger</h3>
	<form class="" action="php_pro/party.php" method="post">

		<div class="form-row">
			<div class="form-group col-md-1 col-lg-1  col-sm-1">
				<div class="form-check form-check-inline">
					<input class="form-check-input urdu" type="checkbox" id="inlineCheckbox1" value="1" name="checkbox">
					<label class="form-check-label urdu" for="inlineCheckbox1">بنام</label>
				</div>
				<div class="form-check form-check-inline">
					<input class="form-check-input urdu" type="checkbox" id="inlineCheckbox2" value="2" name="checkbox">
					<label class="form-check-label urdu" for="inlineCheckbox2">جمع</label>
				</div>
			</div>


			<div class="form-group col-md-4 col-lg-2  col-sm-6">
				<span class='urdu'>پارٹی نام</span>

				<input type="text" class="form-control" name="code" list="part" onfocusout="take_party()" id="pcode"
					list="part" value="" autofocus placeholder="Code">

				<input type="text" readonly class="form-control" name="name" readonly id="pname" value=""
					placeholder="name">
			</div>
			<div class="form-group col-md-4 col-lg-2  col-sm-6">
				<span class='urdu'>معرفت</span>
				<input type="text" class="form-control" name="marka" list="marfat" value="All" placeholder="معرفت">
			</div>

			<datalist id="part">
				<?php
							$pro_query1 = "SELECT * FROM sale_party ";
							$select_pro1 = mysqli_query($con, $pro_query1);
							while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
								?>
				<option value="<?php echo $pro_row1['cus_id'] ?>"> <?php echo $pro_row1['cus_name'] ?>
					<?php echo $pro_row1['cus_uname'] ?></option>
				<?php } ?>
			</datalist>
			<datalist id="marfat">

			</datalist>
			<div class="form-group col-md-4 col-lg-2  col-sm-6">
				<span class='urdu'>تاریخ 1</span>
				<input type="date" class="form-control" name="date1" value="2022-01-01" placeholder="From" class="">
			</div>
			<div class="form-group col-md-4 col-lg-2  col-sm-6">
				<span class='urdu'>تاریخ2 </span>

				<input type="date" class="form-control" name="date2" placeholder="TO"
					value="<?php echo  date('Y-m-d');?>" class="">

				<div class="btn-group" role="group" aria-label="Basic mixed styles example">
					<button class="btn btn-primary m-5 urdu " name="btn" type="submit">لیجر بپاری </button>
					<button class="btn btn-primary m-5 urdu " name="btn_details" type="submit"> کھاتہ وضاحت </button>

					<button class="btn btn-success m-5 urdu " name="btn_cus" type="submit">لیجر کسٹمر </button>
				</div>


			</div>
	</form>
	<script>
	$(document).on("focusout", "#pcode", function() {

		var id1 = $('#pcode').val();

		$.ajax({

			url: "stockout/bazgar.php",

			type: "GET",

			data: {
				id1: id1
			},

			success: function(data) {


				$("#marfat").html(data);

			}

		})

	});
	</script>

</div>

<?php require_once 'include/footer.php'; ?>