<?php
require_once 'include/header.php';
require_once 'include/database.php';
$inv_pro =1000;
$pro_query = "SELECT 	inv_cr FROM cradits ORDER by 	inv_cr  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro=$pro_row['inv_cr'];
  $inv_pro++;
}
?>
<div class="row">
	<div class='col-lg-12 col-sm-12 col-md-12'>
		<div class="widget_top">
			<span class="h_icon list"></span>
			<h1 class='urdu' style="font-size:35px;"><span id='cramo'></span>کیش جمع</h1>
		</div>
		<div class="widget_content " style='clear:both'>
			<form method="post" class="form_container" dir='rtl'>
				<div class="form-row">
					<div class="form-group col-md-1">
						<span class="urdu" style="font-size:20px;">انوائس#</span>
						<input class='form-control' name="inv" id="inv_cr" required style="font-size:25px;" type="text"
							value="<?php echo $inv_pro ; ?>" />
					</div>
					<div class="form-group col-md-2 ">
						<span class="urdu" style="font-size:20px;">تاریخ</span>
						<input class='form-control' name="date" style="font-size:25px;" required id="datevalue" value="<?php
          echo  $original_date = date('Y-m-d');
            // Creating timestamp from given date
            $timestamp = strtotime($original_date);
            // Creating new date format from that timestamp
            $new_date = date("d-m-Y", $timestamp);
             $new_date; // Outputs: 31-03-2019
            ?>" type="date" onfocusout='takecramo();takecr();' />
					</div>
					<div class="form-group col-md-2">
						<span class="urdu">
							<input class='form-control' name="name" placeholder="نام پارٹی "
								style="font-size:15px;margin-top:-9px;" readonly required id="part_name"
								type="text" /></span>
						<input class='form-control' name="cus" style="font-size:25px;" list="part" required type="text"
							onfocusout="takepbal();takeleddr();" id="party_code" autofocus />
					</div>
					<datalist id="part">
						<?php
                              $pro_query1 ="SELECT * FROM sale_party ";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                ?>
						<option value="<?php echo $pro_row1['cus_id'] ?> "> <?php echo $pro_row1['cus_name'] ?>
							<?php echo $pro_row1['cus_uname'] ?></option>
						<?php } ?>
					</datalist>

					<div class="form-group col-md-2">
						<span class="urdu " style="font-size:20px;">تفصیلات</span>
						<input class='form-control' name="nar" required class="" style="font-size:25px;" id="cr_nar"
							type="text" />
					</div>
					<div class="form-group col-md-2">

						<span class="urdu " style="font-size:20px;">بزگر معرفت</span>
						<input class='form-control' list='marfat' name="marfat" id="addmarfat" class=""
							style="font-size:25px;" type="text" />
					</div>
					<div class="form-group col-md-1">
						<span class="urdu " style="font-size:20px;">جمع RS</span>
						<input class='form-control' name="amo" required style="font-size:25px;" class=""
							onfocusout='balamount_sub();' id="amo" type="text" />
					</div>
					<div class="form-group col-md-1">
						<span class="urdu " style="font-size:20px;">سابقہ رقم</span>
						<input class='form-control' name="pbal" readonly style="font-size:25px;" class=""
							id='pbalamount' type="text" />
					</div>
					<div class="form_grid_3 alpha d-none">
						<span class="urdu " style="font-size:20px;">BANK</span>
						<input class='form-control' type="text" id="cr_bank" list="bank" name="type_currancy_cr"
							value="4002">
						<datalist id="bank">
							<?php
                                $pro_query1 ="SELECT * FROM sale_party  where  status!='PURCHASE' and status!='SALE'";
                                $select_pro1 = mysqli_query($con, $pro_query1);
                                while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                  ?>
							<option value="<?php echo $pro_row1['cus_id'] ?>"> <?php echo $pro_row1['cus_name'] ?>
								<?php echo $pro_row1['cus_uname'] ?></option>
							<?php } ?>
						</datalist>
						<datalist id="marfat">

						</datalist>
					</div>
					<div class="form-group col-md-1" id="namabank">

						<button class="btn btn-outline-danger" type="button" id="btnsave" name="save_product"><span
								class="urdu">Submit</span></button>
					</div>

				</div>

			</form>
		</div>
	</div>
</div>



<div class='row'>
	<div class="col-lg-6 col-sm-12 col-md-12">
		<h3 class="urdu" style='font-size:35px;float:none;text-align:center;'>جمع رقم </h3>
		<table class="table table-bordered table-sm">
			<thead class="thead-dark">
				<tr>
					<th>انوائس</th>
					<th>تاریخ</th>
					<th>کوڈ</th>
					<th>نام</th>
					<th>وضاحت </th>
					<th>معرفت </th>

					<th>رقم</th>
					<th>بینک</th>

				</tr>
			</thead>
			<tbody id="table">


			</tbody>
		</table>
	</div>

	<div class="col-lg-6 col-sm-12 col-md-12">
		<h3 class="urdu" style='font-size:35px;float:none;text-align:center;'>کھاتہ پارٹی لیجر</h3>
		<table class="table table-bordered table-sm">
			<thead class="thead-dark">
				<tr>
					<th>INV</th>
					<th>DATE</th>
					<th>NARATION</th>
					<th>بنام </th>
					<th>جمع </th>
					<th>Balance</th>
				</tr>

			</thead>
			<tbody id="table1">

			</tbody>
		</table>
	</div>

</div>



</div>
</div>
</div>
<script type="text/javascript">
$(document).on("focusout", "#party_code", function() {

	var id1 = $('#party_code').val();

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

function takecramo() {
	var cus_name_id = document.getElementById('datevalue').value;
	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('cramo').innerHTML = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/fetch_cramo.php?c=" + cus_name_id, true);
	xmlhttp.send();
}

function takeleddr() {
	var cus_name_id = document.getElementById('datevalue').value;
	var pcode = document.getElementById('party_code').value;

	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('table1').innerHTML = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/fetch_drled.php?c=" + cus_name_id + "&d=" + pcode, true);
	xmlhttp.send();
}

function takecr() {
	var cus_name_id = document.getElementById('datevalue').value;
	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('table').innerHTML = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/fetch_cr.php?c=" + cus_name_id, true);
	xmlhttp.send();
}

function takecrinv() {
	var cus_name_id = document.getElementById('inv_cr').value;
	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('inv_cr').value = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/fetch_crinv.php?c=" + cus_name_id, true);
	xmlhttp.send();
}
// function checkfun() {
// alert('yes');
// }
window.onload = function() {
	takecr();
	takecrinv();
	takecramo();
}
$(document).on("click", ".delcr", function() {
	if (confirm("Do you really want to delete this record ?")) {
		var studentId = $(this).data("id");
		var element = this;
		// alert(studentId);
		$.ajax({
			url: "php_pro/deldebit.php",
			type: "GET",
			data: {
				inv: studentId
			},
			success: function(data) {
				// alert(data);
				if (data == 1) {
					alert("Data Successfully Deleted")
					$(element).closest("tr").fadeOut();
					takecrinv();
					takecramo();
				} else {
					$("#error-message").html("Can't Delete Record.").slideDown();
					$("#success-message").slideUp();
				}
			}
		});
	}
});

$(document).on("focusout", "#inv_cr", function() {
	var id1 = $('#inv_cr').val();
	var id2 = $('#datevalue').val();

	$.ajax({
		url: "outcash/fetchcr.php",
		type: "GET",
		data: {
			id1: id1,
			id2: id2
		},
		success: function(data) {
			var arrayErr = $.parseJSON(data);
			$("#datevalue").val(arrayErr.id1);
			$("#party_code").val(arrayErr.id2);
			$("#part_name").val(arrayErr.id3);
			$("#cr_nar").val(arrayErr.id4);
			$("#amo").val(arrayErr.id5);
			$("#bankdr").val(arrayErr.id6);
			$("#addmarfat").val(arrayErr.id7);


		}
	})
});


$("#btnsave").on("click", function() {

	var inv = $("#inv_cr").val();
	var date = $("#datevalue").val();
	var cus = $("#party_code").val();
	var name = $("#part_name").val();
	var nar = $("#cr_nar").val();
	var amo = $("#amo").val();
	var pbal = $("#pbalamount").val();
	var type_currancy_cr = $("#cr_bank").val();
	var addmarfat = $("#addmarfat").val();

	// alert(inv);
	if (inv == "" || amo == "") {
		alert("Please Fill inv or Amount ");
	} else {
		$.ajax({
			url: "php_pro/crin.php",
			type: "POST",
			data: {
				inv: inv,
				date: date,
				cus: cus,
				name: name,
				nar: nar,
				addmarfat: addmarfat,

				amo: amo,
				pbal: pbal,
				type_currancy_cr: type_currancy_cr
			},
			success: function(data) {
				if (data == 1) {
					// loadTable();

					takecrinv();
					takecr();
					takecramo();
					alert("Data Successfully Inserted");
					document.getElementById('party_code').focus();
					document.getElementById('party_code').value = "";
					document.getElementById('part_name').value = "";
					document.getElementById('cr_nar').value = "";
					document.getElementById('amo').value = "";

				} else {
					alert("Data Not Inserted");
				}

			}
		});
	}
})
</script>
<script type="text/javascript" src="js1/jquery.js"></script>

<?php require_once 'include/footer.php'; ?>