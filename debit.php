<?php


require_once 'include/header.php';
require_once 'include/database.php';

?>
<div class="row">
	<div class='col-lg-12 col-sm-12 col-md-12'>
		<div class="widget_top">
			<h1 class="urdu" style="font-size:35px;"><span id='dramo'></span>/ بنام </h1>

		</div>
		<div class="widget_content" style='clear:both;'>
			<form class="form_container " dir="rtl">
				<div class="form-row">
					<div class="form-group col-md-1">
						<span class="urdu" style="font-size:20px;">انوائس#</span>
						<input class='form-control' name="inv" id="inc_agri" onfocusout="takeleddr();" type="text"
							style="font-size:25px;" value="" />
					</div>
					<div class="form-group col-md-2">

						<span class="urdu">تاریخ#</span>
						<input class='form-control' name="date" class="datapicker" style="font-size:25px;"
							onfocusout="takedr();takedramo();" id="datevalue" value="<?php
      echo  $original_date = date('Y-m-d');
        // Creating timestamp from given date
        $timestamp = strtotime($original_date);
        // Creating new date format from that timestamp
        $new_date = date("d-m-Y", $timestamp);
         $new_date; // Outputs: 31-03-2019
        ?>" type="date" />
					</div>
					<div class="form-group col-md-2">

						<span class="urdu"> <input class='form-control urdu' name="name" readonly id="part_name"
								placeholder="نام پارٹی " style="font-size:15px;margin-top:-9px;" type="text" /></span>
						<input class='form-control' name="cus" list="part" style="font-size:25px;" type="text"
							onfocusout="takepbal();takeleddr();" id="party_code" autofocus />
					</div>


					<div class="form-group col-md-2">

						<span class="urdu " style="font-size:20px;">تفصیلات</span>
						<input class='form-control' list='bank' name="nar" id="nar_dr" class="" style="font-size:25px;"
							type="text" />
					</div>
					<div class="form-group col-md-2">

						<span class="urdu " style="font-size:20px;">بزگر معرفت</span>
						<input class='form-control' list='marfat' name="marfat" id="addmarfat" class=""
							style="font-size:25px;" type="text" />
					</div>
					<div class="form-group col-md-1">

						<span class="urdu " style="font-size:20px;">بنام Rs</span>
						<input class='form-control' name="amo" class="" style="font-size:25px;" id="amo"
							onfocusout='balamount_add();' type="text" />
					</div>
					<div class="form-group col-md-1">
						<span class="urdu " style="font-size:20px;">سابقہ رقم</span>
						<input class='form-control' name="pbal" readonly style="font-size:25px;" class=""
							id="pbalamount" type="text" />
						<button class="btn btn-outline-danger" id="btnsave" type="button" name="save_product"><span
								class="urdu">Submit</span></button>
					</div>
					<div class="form-group col-md-1 d-none">
						<span class="urdu " style="font-size:25px;">BANK</span>
						<input class='form-control' type="text" list="bank" id="bankdr" name="type_currancy_cr"
							value="4002">

					</div>
					<datalist id="part">
						<?php
                              $pro_query1 ="SELECT * FROM sale_party ";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                ?>
						<option value="<?php echo $pro_row1['cus_id'] ?>">
							<?php echo $pro_row1['cus_name'] ?><?php echo $pro_row1['cus_uname'] ?></option>
						<?php } ?>
					</datalist>
					<datalist id="marfat">

					</datalist>
					<span class="clear"></span>


				</div>

		</div>
		</form>
	</div>
</div>

<div class='row'>
	<div class="col-lg-6 col-sm-12 col-md-12">
		<h3 class="urdu" style='font-size:35px;float:none;text-align:center;'>بنام رقم </h3>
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
					<th>انوائس</th>
					<th>تاریخ</th>
					<th> بزگرنام </th>
					<th>تفصیلات</th>
					<th>بنام </th>
					<th>جمع </th>
				</tr>

			</thead>
			<tbody id="table1">

			</tbody>
		</table>
	</div>

</div>


</div>

<script>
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


function takedramo() {
	var cus_name_id = document.getElementById('datevalue').value;
	if (window.XMLHttpRequest) {
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('dramo').innerHTML = this.responseText;
		}
	};
	xmlhttp.open("GET", "php_pro/fetch_dramo.php?c=" + cus_name_id, true);
	xmlhttp.send();
}

function takedr() {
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
	xmlhttp.open("GET", "php_pro/fetch_dr.php?c=" + cus_name_id, true);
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

function takedrinv() {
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
	xmlhttp.open("GET", "php_pro/fetch_drinv.php?c=" + cus_name_id, true);
	xmlhttp.send();
}


$(document).on("focusout", "#inc_agri", function() {
	var id1 = $('#inc_agri').val();
	var id2 = $('#datevalue').val();

	$.ajax({
		url: "outcash/fetchp.php",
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
			$("#nar_dr").val(arrayErr.id4);
			$("#amo").val(arrayErr.id5);
			$("#bankdr").val(arrayErr.id6);
			$("#addmarfat").val(arrayErr.id7);


		}
	})
});


// function checkfun() {
// alert('yes');
// }
window.onload = function() {
	takedrinv();
	takedr();
	takedramo();
}

$(document).on("click", ".deldr", function() {
	if (confirm("Do you really want to delete this record ?")) {
		var studentId = $(this).data("id");
		var element = this;
		// alert(studentId);
		$.ajax({
			url: "php_pro/delcradit.php",
			type: "GET",
			data: {
				inv: studentId
			},
			success: function(data) {
				// alert(data);
				if (data == 1) {
					alert("Data Successfully Deleted")
					$(element).closest("tr").fadeOut();
					takedrinv();
					takedramo();
				} else {
					alert("Data are Not Deleted");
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
	var nar = $("#nar_dr").val();
	var addmarfat = $("#addmarfat").val();

	var amo = $("#amo").val();
	var pbal = $("#pbalamount").val();
	var type_currancy_cr = $("#bankdr").val();
	// alert(inv);
	if (inv == "" || amo == "") {
		alert("Please Fill inv or Amount ");
	} else {
		$.ajax({
			url: "php_pro/drin.php",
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

					takedrinv();
					takedr();
					takedramo();
					alert("Data Successfully Inserted");
					document.getElementById('party_code').focus();
					document.getElementById('party_code').value = "";
					document.getElementById('part_name').value = "";
					document.getElementById('nar_dr').value = "";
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