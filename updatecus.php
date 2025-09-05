<?php
require_once 'include/database.php';
if (empty($_SESSION['status'])) {
  header("location:login?action=Sorry your are not approved by Admin");
}
?>
<!doctype html>
<html>

<head>
	<title>Update Cud Id</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

	<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
	<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/fixedheader/3.1.9/js/dataTables.fixedHeader.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous">
	</script>
</head>

<body>
	<?php

    $alert= "";
        if(isset($_POST['but_update'])){
            if(isset($_POST['update'])){
                foreach($_POST['update'] as $updateid){

                    $cus_id = $_POST['cus_id_'.$updateid];
                    $cus_name = $_POST['ename_'.$updateid];
                    $cus_uname = $_POST['uname_'.$updateid];
                    $cus_add = $_POST['add_'.$updateid];
                  $cus_phone   = $_POST['phone_'.$updateid];
                  $op_amount   = $_POST['opamo_'.$updateid];
                  $curancy_type   = $_POST['cur_'.$updateid];
                  $cus_date   = $_POST['cus_date_'.$updateid];
                    $status = $_POST['status_'.$updateid];
                    $selectyearsuser = $_POST['year_'.$updateid];


                    if($cus_id !='' && $cus_name != '' ){
                        $updateUser = "UPDATE sale_party SET cus_id='$cus_id',cus_name='$cus_name',cus_uname='$cus_uname',cus_add='$cus_add',cus_phone='$cus_phone',op_amount='$op_amount',curancy_type='$curancy_type'
                        ,cus_date='$cus_date',selectyearsuser='$selectyearsuser',status='$status' WHERE id='$updateid'";
                        mysqli_query($con,$updateUser);
                    }

                }
                $alert = '<div class="alert alert-success" role="alert">Records successfully updated</div>';
            }
        }
 ?>
	<div class='container' id="content">
		<h1>Update </h1>
		<form method='post' action=''><?php echo $alert; ?>
			<span><input type='submit' value='Update Selected Records' class="btn btn-success" name='but_update'></span>
			<span><input type='submit' value='Delete ' id='btn_delete' class="btn btn-danger"></span>
			<span> <a class="btn btn-primary" href="sale-part">Add New Customer</a> </span>
			<table id="example" class="table table-bordered">
				<thead>
					<tr style='background: whitesmoke;' style='width:3px !important !important'>
						<th>Check</th>
						<th>Cus_id</th>
						<th>Opening Cr</th>
						<th>Opening Dr</th>
						<th>EName</th>
						<th>UName</th>
						<th>Address</th>
						<th>Phone</th>

						<th>Date</th>
						<th>User</th>
						<th>Account #</th>
					</tr>
				</thead>
				<tbody>
					<?php
                    $query = "SELECT * from sale_party  order by cus_id asc";
                    $result = mysqli_query($con,$query);

                    while($row = mysqli_fetch_array($result) ){
                        $id =  $row['id'];
                        $cus_id =  $row['cus_id'];
$opamo = $row['op_amount'];
                        $cur = $row['curancy_type'];
                        $ename = $row['cus_name'];
                        $uname = $row['cus_uname'];
                        $add = $row['cus_add'];
                        $phone = $row['cus_phone'];
                        
                        $cus_date = $row['cus_date'];
                        $status = $row['status'];
                        $year = $row['selectyearsuser'];
                    ?>
					<tr>
						<td><input type='checkbox' name='update[]' value='<?= $id ?>'><?= $id ?></td>
						<td><input type='text' name='cus_id_<?= $id ?>' value='<?= $cus_id ?>'><span
								style='font-size:3px !important'><?= $cus_id ?></span></td>
						<td><input type='text' name='opamo_<?= $id ?>' value='<?= $opamo ?>'><span
								style='font-size:3px !important;'><?= $opamo ?></span></td>
						<td><input type='text' name='cur_<?= $id ?>' value='<?= $cur ?>'><span
								style='font-size:3px !important;'><?= $cur ?></span></td>
						<td><input type='text' name='ename_<?= $id ?>' value='<?= $ename ?>'><span
								style='font-size:3px !important;'><?= $ename ?></span></td>
						<td><input type='text' name='uname_<?= $id ?>' value='<?= $uname ?>'><span
								style='font-size:3px !important;'><?= $uname ?></span></td>
						<td><input type='text' name='add_<?= $id ?>' value='<?= $add ?>'><span
								style='font-size:3px !important;'><?= $add ?></span></td>
						<td><input type='text' name='phone_<?= $id ?>' value='<?= $phone ?>'><span
								style='font-size:3px !important;'><?= $phone ?></span></td>

						<td><input type='text' name='cus_date_<?= $id ?>' value='<?= $cus_date ?>'><span
								style='font-size:3px !important;'><?= $cus_date ?></span></td>
						<td><input type='text' name='status_<?= $id ?>' value='<?= $status ?>'><span
								style='font-size:3px !important;'><?= $status ?></span></td>
						<td><input type='text' name='year_<?= $id ?>' value='<?= $year ?>'><span
								style='font-size:3px !important;'><?= $year ?></span></td>
					</tr>
					<?php
                    }
                    ?>
				</tbody>
				<tfoot>
					<tr>
						<th>Check</th>
						<th>Cus_id</th>
						<th>EName</th>
						<th>UName</th>
						<th>Address</th>
						<th>Phone</th>
						<th>Opening Cr</th>
						<th>Opening Dr</th>
						<th>Date</th>
						<th>User</th>
						<th>Account #</th>
					</tr>
				</tfoot>
			</table>
		</form>
	</div>
	<script type="text/javascript">
	$(document).ready(function() {
		$('#btn_delete').click(function() {
			if (confirm("Are you sure you want to delete this?")) {
				var id = [];
				$(':checkbox:checked').each(function(i) {
					id[i] = $(this).val();
				});
				if (id.length === 0) //tell you if the array is empty
				{
					alert("Please Select atleast one checkbox");
				} else {
					$.ajax({
						url: 'php_pro/delcusmultiple.php',
						method: 'POST',
						data: {
							id: id
						},
						success: function() {
							alert(id)
							for (var i = 0; i < id.length; i++) {
								$('tr#' + id[i] + '').css('background-color', '#ccc');
								$('tr#' + id[i] + '').fadeOut('slow');
							}
						}

					});
				}
			} else {
				return false;
			}
		});
	});

	$(document).ready(function() {
		// Check/Uncheck ALl
		$('#checkAll').change(function() {
			if ($(this).is(':checked')) {
				$('input[name="update[]"]').prop('checked', true);
			} else {
				$('input[name="update[]"]').each(function() {
					$(this).prop('checked', false);
				});
			}
		});
		// Checkbox click
		$('input[name="update[]"]').click(function() {
			var total_checkboxes = $('input[name="update[]"]').length;
			var total_checkboxes_checked = $('input[name="update[]"]:checked').length;

			if (total_checkboxes_checked == total_checkboxes) {
				$('#checkAll').prop('checked', true);
			} else {
				$('#checkAll').prop('checked', false);
			}
		});
	});

	$(document).ready(function() {
		// Setup - add a text input to each footer cell
		$('#example thead tr').clone(true).appendTo('#example thead');
		$('#example thead tr:eq(1) th').each(function(i) {
			var title = $(this).text();
			$(this).html('<input type="text" placeholder="Search ' + title + '" />');

			$('input', this).on('keyup change', function() {
				if (table.column(i).search() !== this.value) {
					table
						.column(i)
						.search(this.value)
						.draw();
				}
			});
		});

		var table = $('#example').DataTable({
			orderCellsTop: true,
			fixedHeader: true
		});
	});
	</script>
</body>

</html>