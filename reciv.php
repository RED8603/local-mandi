<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro =1;
$pro_query = "SELECT inv_cr FROM rec_agari ORDER by 	inv_cr  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro=$pro_row['inv_cr'];
  $inv_pro++;
}
?>
<div class="row ">
	<div class='col-lg-12 col-sm-12 col-md-12'>
		<div class="widget_top">
			<h3 class="urdu" style="font-size:25px"> <span id='recamo'></span>اگراہی</h3>
		</div>
		<div class="widget_content" style='clear: both;'>

			<form method="post" class="form_container" dir="rtl">

				<div class="form-row">
					<div class="form-group col-md-1">
						<span class="" style="font-size:20px;">Inv#</span>
						<input class='form-control' name="inv" id="inc_agri"
							onfocusout="agri1();agri2();agri3();agri4();agri5();agri6();" required
							style="font-size:25px;" type="text" value="<?php echo $inv_pro ; ?>" />
					</div>
					<div class="form-group col-md-2">
						<span class="" style="font-size:20px;">Date#</span>
						<input class='form-control' name="date" onfocusout="takerec();takeamorec();" id="datevalue"
							required style="font-size:25px;" type="date" value="<?php
               echo $original_date = date('Y-m-d');
                // Creating timestamp from given date
                $timestamp = strtotime($original_date);
                // Creating new date format from that timestamp
                $new_date = date("d-m-Y", $timestamp);
                 $new_date; // Outputs: 31-03-2019
                ?>" />
					</div>
					<div class="form-group col-md-1">
						<span class="" style="font-size:20px;">Cus#</span>
						<input class='form-control' name="cus" list="part" style="font-size:25px;" required type="text"
							onfocusout="takepbal();takeleddr();oldloan();" id="party_code" autofocus />
					</div>
					
					<div class="form-group col-md-2">
						<span class=" urdu" style="font-size:20px;">نام</span>
						<input class='form-control' name="name" required readonly style="font-size:25px;" id="part_name"
							type="text" />
					</div>
					<div class="form-group col-md-2">
						<span class=" urdu" style="font-size:20px;">تفصیلات</span>
						<input class='form-control' name="nar" id="naragrai" required class="" style="font-size:25px;"
							type="text" />
					</div>
					<div class="form-group col-md-1 d-none">
						<span class="urdu">پرانی اگراھی <span id='idoldamo'></span></span>
						<input class='form-control' name="oldamo" required class="" style="font-size:25px;" id="oldamo"
							value='0' type="text" />
					</div>
					<div class="form-group col-md-1">
						<span class="urdu">اگراھی-RS</span>
						<input class='form-control' name="amo" required class="" style="font-size:25px;" value='0'
							onfocusout='balamount_sub();' id="amo" type="text" />
					</div>

					<div class="form-group col-md-1">
						<span class=" urdu">سابقہ رقم</span>
						<input class='form-control' name="pbal" readonly style="font-size:25px;" class=""
							id='pbalamount' type="text" />
					
					</div>
					<div class="form-group col-md-1">
						<span class="urdu">JV</span>
						<input class='form-control' type="text" id="cr_bank" list="part" name="type_currancy_cr"
							value="4002">
							<button class="btn btn-outline-danger" id="btnsave" type="button" name="save_product"><span
								class="urdu">Submit</span></button>
							<datalist id="part">
						<?php
                              $select_pro1 = mysqli_query($con, "SELECT * FROM sale_party ");
                              while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                ?>
						<option value="<?php echo $pro_row1['cus_id'] ?> "> <?php echo $pro_row1['cus_name'] ?>
							<?php echo $pro_row1['cus_uname'] ?></option>
						<?php } ?>
					</datalist>
					</div>


			</form>
		</div>
	</div>
</div>
</div>

<div class='row'>
	<div class="col-lg-6 col-sm-12 col-md-12">
		<h3 class="urdu" style='font-size:35px;float:none;text-align:center;'>اگراھی- رقم </h3>
		<table class="table table-bordered table-sm">
			<thead class="thead-dark">
				<tr>
					<th>INV</th>
					<th>DATE</th>
					<th>CODE</th>
					<th>NAME</th>
					<th>NARATION</th>
					<th>AMOUNT</th>
					<th>BANK</th>
					<th>Action</th>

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

<script type="text/javascript">
function oldloan() {

	var cus_name_id = document.getElementById('party_code').value;
	var datevalue = document.getElementById('datevalue').value;
	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {

			document.getElementById('idoldamo').innerHTML = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/recpbalance.php?c=" + cus_name_id + "&d=" + datevalue, true);
	xmlhttp.send();
}

function takeamorec() {
	var cus_name_id = document.getElementById('datevalue').value;
	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('recamo').innerHTML = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/fetch_recamo.php?c=" + cus_name_id, true);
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

function takerec() {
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
	xmlhttp.open("GET", "php_pro/fetch_rec.php?c=" + cus_name_id, true);
	xmlhttp.send();
}

function takerecinv() {
	var cus_name_id = document.getElementById('inc_agri').value;
	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('inc_agri').value = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/fetch_recinv.php?c=" + cus_name_id, true);
	xmlhttp.send();
}
// function checkfun() {
// alert('yes');
// }
window.onload = function() {
	takerec();
	takerecinv();
	takeamorec()
}
$(document).on("click", ".delrec", function() {
	if (confirm("Do you really want to delete this record ?")) {
		var studentId = $(this).data("id");
		var element = this;
		// alert(studentId);
		$.ajax({
			url: "php_pro/delrec.php",
			type: "GET",
			data: {
				inv: studentId
			},
			success: function(data) {
				// alert(data);
				if (data == 1) {
					takerecinv();
					alert("Data Successfully Deleted");
					takeamorec();
					$(element).closest("tr").fadeOut();
					takerecinv();
				} else {
					$("#error-message").html("Can't Delete Record.").slideDown();
					$("#success-message").slideUp();
				}
			}
		});
	}
});
$("#btnsave").on("click", function() {

	var inv = $("#inc_agri").val();
	var date = $("#datevalue").val();
	var cus = $("#party_code").val();
	var name = $("#part_name").val();
	var nar = $("#naragrai").val();
	var amo = $("#amo").val();
	var oldamo = $("#oldamo").val();

	var pbal = $("#pbalamount").val();
	var type_currancy_cr = $("#cr_bank").val();
	// alert(inv);
	if (inv == "" || amo == "") {
		alert("Please Fill inv or Amount ");
	} else {
		$.ajax({
			url: "php_pro/recin.php",
			type: "POST",
			data: {
				inv: inv,
				date: date,
				cus: cus,
				name: name,
				nar: nar,
				amo: amo,
				oldamo: oldamo,
				pbal: pbal,
				type_currancy_cr: type_currancy_cr
			},
			success: function(data) {
				if (data == 1) {
					// loadTable();
					// $(".form_container").trigger("reset");
					takerecinv();
					takerec();
					takeamorec();
					alert("Data Successfully Inserted");
					document.getElementById('party_code').focus();
					document.getElementById('party_code').value = "";
					document.getElementById('part_name').value = "";
					document.getElementById('naragrai').value = "";
					document.getElementById('oldamo').value = "";
					document.getElementById('amo').value = "";
					document.getElementById('pbalamount').value = "";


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