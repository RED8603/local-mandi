<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 4000;
$pro_query = "SELECT cus_id FROM sale_party   ORDER by cus_id  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['cus_id'];
  $inv_pro++;
};
?>


<div class="row " style='margin-right:5px;direction:rtl !important'>
	<div class="col-lg-6 col-md-6 col-sm-6" style='float:right !important;border:10px groove ;border-radius:10px;'>
		<ul>
			<li>


				<fieldset>
					<legend>
						<h3 class="urdu " style="font-size:30px;">ایڈ نیو کھاتہ</h3>
						<?php     if(isset($_GET['action'])){
                      // echo $_GET['done'];
                      echo
                      "<div class'hideMe' style='color:green;border:2px solid green;' >
                      $_GET[action]
                      </div>";
                    }
                    ?>
					</legend>
					<form action="" method="post" class="form_container" enctype="multipart/form-data">
						<div class="form-row">

						<div class="form-group  col-sm-3">
								<span class="urdu " style="font-size:20px;"> تصویر </span>
								<input name="image" class='form-control-file'
									 type="file"
									 />
							</div>
							<div class="form-group  col-sm-2">
								<span class="urdu " style="font-size:20px;">پارٹی نمبر</span>
								<input name="code_cus" class='form-control' style="font-size:25px;"
									<?php if ($_SESSION['status']!=='owner'){echo "readonly";}?> type="text"
									onfocusout="typeselectuser();takeusertypefetch();showbtn();" id="cus_id"
									value="<?php echo $inv_pro ;?>" />
							</div>
							<div class="form-group  col-sm-3">
								<span class="urdu " style="font-size:20px;">تاریخ</span>
								<input name="date" required class="datepicker form-control" style="font-size:25px;"
									value="<?php echo date("Y-m-d") ?>" id="dateparty" type="text" />
							</div>
							<div class="form-group  col-sm-2">
								<span class="urdu" style="font-size:20px;"> ٹائپ</span>
								<select class="form-control urdu2" name='status' id="selectoption">

									<?php
$seluser = mysqli_query($con,"SELECT * FROM user_info ");
while ($rowuser = mysqli_fetch_assoc($seluser)) {
?>
									<option value="<?php echo $rowuser['ename'] ;?>">
										<?php echo $rowuser['username'] ;?></option>
									<?php } ?>
								</select>
							</div>
							<div class="form-group  col-sm-2">
								<span class="urdu " style="font-size:20px;">اگراھی </span>
								<select class="form-control" name="year" style="font-size:20px;" id="useryear">
									<option value="new">NEW</option>
									<option value="dead">DEAD/OLD</option>
								</select>
							</div>
							<div class="form-group  col-sm-6 ">
								<span class="urdu" style="font-size:20px;">نام انگلش</span>
								<input name="name" class="form-control" autofocus style="font-size:25px;"
									onkeyup="myFunction()" id="cusname" type="text" />
							</div>
							<div class="form-group  col-sm-6">
								<span class=" urdu" style="font-size:20px;color:black;"> نام </span>
								<input name="uname" required style="font-size:25px;" dir="rtl"
									onkeyup="arabicValue(text1)" id="text1" class="urdu form-control" type="text" />
							</div>
							<div class="form-group  col-sm-6">
								<span class="urdu " style="font-size:25px;">پتہ Address</span>
								<input name="add" list='addlist' class="form-control" style="font-size:25px;"
									id="address" type="text" />
							</div>

							<div class="form-group  col-sm-3">
								<span class="urdu " style="font-size:25px;">فون نمبر#</span>
								<input name="phone" class="form-control" style="font-size:25px;" class=" " id="phnno"
									type="text" />
							</div>

							<div class="form-group  col-sm-1">
								<span class="urdu" style="font-size:25px;">جنس</span>
								<input name="jins" list="jinsss" class="form-control" style="font-size:20px;" class=" "
									id="jins" type="text" />
							</div>
							<div class="form-group  col-sm-1">
								<span class="urdu" style="font-size:25px;">کمیشن </span>
								<input name="comission" class="form-control" style="font-size:20px;" class=" "
									id="comission" type="text" />
							</div>
							<div class="form-group  col-sm-12">
								<span class="urdu" style="font-size:25px;">تفصیلات</span>
								<input name="nar" class="form-control" style="font-size:20px;" class="" id="nar"
									type="text" />
							</div>
							<datalist id="addlist">
								<?php
$select_jins = mysqli_query($con,"SELECT * FROM sale_party group by cus_add ");
while ($jins_row = mysqli_fetch_assoc($select_jins)) {
?>
								<option value="<?php echo $jins_row['cus_add'];?>">
									<?php echo $jins_row['cus_add'] ?> <?php echo $jins_row['cus_add'] ?>
								</option>
								<?php } ?>
							</datalist>
							<datalist id="jinsss">
								<?php
$jisn_query = "SELECT * FROM product ";
$select_jins = mysqli_query($con,$jisn_query);
while ($jins_row = mysqli_fetch_assoc($select_jins)) {
?>
								<option value="<?php echo $jins_row['uname'] ?>">
									<?php echo $jins_row['ename'] ?> <?php echo $jins_row['code_product'] ?>
								</option>
								<?php } ?>
							</datalist>
							<div class="form-group  col-sm-4">
								<span class="urdu" style="font-size:25px;">بینک اکاونٹ</span>
								<input name="bank" class="form-control" style="font-size:25px;" class=" " id="bank"
									type="text" />
							</div>

							<div class="form-group  col-sm-3">
								<span class="urdu " style="font-size:25px;">جمع رقم</span>
								<input name="ope_amount" class="form-control" id="opamount" style="font-size:25px;"
									value="0" type="text" />
							</div>
							<div class="form-group  col-sm-2 d-none">
								<span class="urdu " style="font-size:25px;">پرانی اگراھی</span>
								<input name="oldamo" readonly class="form-control" id="oldamo" style="font-size:25px;"
									value="0" type="text" />
							</div>
							<div class="form-group  col-sm-3">
								<span class="urdu " style="font-size:25px;">بنام</span>
								<input name="opamount_cr" class="form-control" onfocusout='calloan()' id="opamount_cr"
									style="font-size:25px;" value="0" type="text" />
							</div>

							<div class="form-group  col-sm-3">
								<span class="urdu " style="font-size:25px;">محفوظ</span>
								<button class="btn btn-outline-danger" id="rembtn" type="submit"
									name="save_product"><span class="urdu">محفوظ کریں</span></button>
								<button class="d-none btn btn-outline-success" id="updatebtn" type="submit"
									name="update_product"><span class="urdu">Update</span></button>
							</div>
					</form>
				</fieldset>
			</li>
		</ul>
	</div>
	<div class="col-lg-6 col-md-6 col-sm-6">
		<table class="table  table-responsive table-bordered 	table-primary border-danger" style="height: 700px;display: inline-block;width: 100%;
            padding: 0px;
            overflow: auto;" id="myTable">
			<thead>
				<tr class="urdu2">
					<th>
						نام
					</th>
					<th>
						#
					</th>

					<?php
                                $samo = "SELECT sum(op_amount) as cr, sum(curancy_type) as dr FROM sale_party  ";
                                $selamo = mysqli_query($con, $samo);
                               $rowamo= mysqli_fetch_assoc($selamo);
?>
					<th>
						جمع_رقم <br>
						<?php echo $rowamo['cr'] ;?>
					</th>
					<th>
						بنام_رقم <br>
						<?php echo $rowamo['dr'] ;?>
					</th>
					<th>
						فون_نمبر#
					</th>

					<th>
						تاریخ
					</th>
					<th>
						کھاتہ قسم
					</th>
					<th>
						کمیشن
					</th>

					<th></th>
				</tr>
			</thead>
			<tbody id='tabledate'>
			</tbody>
		</table>
	</div>
</div>

<script type="text/javascript">
function myFunction() {
	var input, filter, table, tr, td, i, txtValue;
	input = document.getElementById("cusname");
	filter = input.value.toUpperCase();
	table = document.getElementById("myTable");
	tr = table.getElementsByTagName("tr");
	for (i = 0; i < tr.length; i++) {
		td = tr[i].getElementsByTagName("td")[0];
		if (td) {
			txtValue = td.textContent || td.innerText;
			if (txtValue.toUpperCase().indexOf(filter) > -1) {
				tr[i].style.display = "";
			} else {
				tr[i].style.display = "none";
			}
		}
	}
}

$(document).on("focusout", "#cus_id", function() {
	var id1 = $('#cus_id').val();
	$.ajax({
		url: "sp/upcus.php",
		type: "GET",
		data: {
			id1: id1
		},
		success: function(data) {
			// $("#stockdate").val(data);
			var arrayErr = $.parseJSON(data);
			$("#dateparty").val(arrayErr.v9);

			$("#cusname").val(arrayErr.v1);
			$("#text1").val(arrayErr.v2);
			$("#address").val(arrayErr.v3);
			$("#phnno").val(arrayErr.v5);
			$("#jins").val(arrayErr.v12);
			$("#nar").val(arrayErr.v14);
			$("#bank").val(arrayErr.v13);
			$("#opamount").val(arrayErr.v6);
			$("#oldamo").val(arrayErr.v15);
			$("#opamount_cr").val(arrayErr.v7);

			$("#comission").val(arrayErr.v16);



		}
	})
});

window.onload = function() {
	takecus();
}

function takecus() {
	var cus_name_id = document.getElementById('cusname').value;
	if (window.XMLHttpRequest) {
		xmlhttp = new XMLHttpRequest();
	}
	xmlhttp.onreadystatechange = function() {
		if (this.readyState == 4 && this.status == 200) {
			document.getElementById('tabledate').innerHTML = this.responseText;
		}
	};
	xmlhttp.open("GET", "sp/spfetch.php?c=" + cus_name_id, true);
	xmlhttp.send();

}

$(document).on("click", "#btndel", function() {
	//var studentId = $(this).data("id");
	// alert(studentId);
	if (confirm("Do you really want to delete this record ?")) {
		var studentId = $(this).data("id");
		var element = this;

		$.ajax({
			url: "php_pro/delsaleparty.php",
			type: "GET",
			data: {
				inv: studentId
			},
			success: function(data) {
				// alert(data);
				if (data == 1) {
					alert("Date Successfuly Deleted");
					$(element).closest("tr").fadeOut();
				} else {
					$("#error-message").html("Can't Delete Record.").slideDown();
					$("#success-message").slideUp();
				}
			}
		});
	}
});
</script>
<?php


              if (!$con) {
                echo 'ERROR';
              }
              elseif(isset($_POST['save_product'])) {
                $code_cus = $_POST['code_cus'];

                $name = $_POST['name'];
                $uname = $_POST['uname'];
                $add= $_POST['add'];
                $city =$_POST['city'];
                $phone = $_POST['phone'];
                $date = $_POST['date'];
                $jins = $_POST['jins'];
                $nar = $_POST['nar'];
                $oldamo = $_POST['oldamo'];
				$comission =$_POST['comission'];
                $bank = $_POST['bank'];
                $ope_amount = $_POST['ope_amount'];
                // alert opamount_cr it use for bnam amount
                $type_currancy= $_POST['opamount_cr'];
                $amo= $_POST['amo'];
                $selectyearsuser =$_POST['year'];
                $status =$_POST['status'];
				$uploadDir = "uploads/";
				if (isset($_FILES['image'])) {
					$imageName = basename($_FILES['image']['name']);
					$targetFile = $uploadDir . $imageName;
					move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
				}else{
					$imageName = "";
				}
                $sql="select * from sale_party where (cus_id='$code_cus' or cus_name='$name')";
                $res=mysqli_query($con,$sql);
                if (mysqli_num_rows($res) > 0) {
                  // output data of each row
                  $row = mysqli_fetch_assoc($res);
                  //echo  $row['cus_id'];
                 if($name==$row['cus_name'] or $uname==$row['cus_name']  )
                  {
                    //  echo  $row['uname_prod'];
                    header("location:sale-part?action=Something Error  Name Already excit");

                    //header("location:../dashboard0?action=Username Already Existe  ");
                  }

                }
                else{
                  $query="INSERT INTO sale_party (img_name,cus_id,cus_name,cus_uname,cus_add,cus_city,cus_phone,op_amount,curancy_type,amo,cus_date,selectyearsuser,status,jins,bank,nar,oldamo,comission) VALUES ('$imageName','$code_cus','$name','$uname','$add','$city','$phone','$ope_amount','$type_currancy','$amo','$date','$selectyearsuser','$status','$jins','$bank','$nar','$oldamo','$comission')";
                  $insert = mysqli_query($con, $query) or die(mysqli_error($con));

                  if ($insert) {
                    // code...
                    header("location:sale-part?action=Data are Successful Added");
                  }

                  else
                  {
                    //echo " somthing problems";
                    header("location:sale-part?action=somthing wrongs");

                    // header("location:dashboard0?action=somethings problems ");
                  }
                }
              }
              if(isset($_POST['update_product'])){
                $code_cus = $_POST['code_cus'];
                $name = $_POST['name'];
                $uname = $_POST['uname'];
                $add= $_POST['add'];
                $city =$_POST['city'];
                $phone = $_POST['phone'];
                $nar = $_POST['nar'];
                $oldamo = $_POST['oldamo'];
                $date = $_POST['date'];
				$comission =$_POST['comission'];
                $ope_amount = $_POST['ope_amount'];
                $opamount_cr = $_POST['opamount_cr'];
                $selectyearsuser=$_POST['year'];
                $status=$_POST['status'];
                $query="UPDATE sale_party SET  cus_name='$name',cus_uname='$uname', cus_add='$add' ,cus_city='$city',cus_phone='$phone',cus_date='$date',op_amount='$ope_amount',curancy_type='$opamount_cr',selectyearsuser	='$selectyearsuser',status='$status',jins='$jins',bank='$bank',nar='$nar',oldamo='$oldamo',comission='$comission'
                where cus_id='$code_cus' ";
                if (mysqli_query($con,$query)) {
                  header("location:sale-part?action=Data are Successful update");
                }
                else {
                  header("location:sale-part?action=somthing wrongs");
                }
              }
              ?>
<?php require_once 'include/footer.php'; ?>