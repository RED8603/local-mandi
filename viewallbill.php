<?php
require_once 'include/database.php';
if (empty($_SESSION['status'])) {
  header("location:login?action=Sorry your are not approved by Admin");
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
	<meta charset="utf-8">
	<title></title>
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
	<div id="content" class='container pt-5'>
		<button class='btn btn-primary' type="button" onclick="goBack()" name="button">Back Page</button>
		<table id="example" class="display" style="width:80%">
			<thead>
				<thead>
					<tr>
						<th>Option/INV</th>
						<th>Date/Name</th>
						<th>Jins</th>
						<th>Marka</th>
						<th>Veh#</th>
						<th>Nag</th>
						<th>Amount</th>
						<th>Exp</th>
						<th>Credit Amount</th>
				</thead>
			<tbody>
				<?php
				$status = $_GET['s'];
if(isset($_GET['pending']) && $status==1 ){
        $fetch_pro ="SELECT * from stockin where pending!=''  and party_code!='4011' and status_bill=1 order by code_inv desc";

}else if($status==1){
        $fetch_pro ="SELECT * from stockin where pending=''  and party_code!='4011' and status_bill=1 order by code_inv desc";

}elseif(isset($_GET['pending']) && $status==2){
        $fetch_pro ="SELECT * from stockin where  pending!='' and party_code!='4011' and status_bill=2 order by code_inv desc";

}elseif($status==2){
        $fetch_pro ="SELECT * from stockin where pending=''  and party_code!='4011' and status_bill=2 order by code_inv desc";
}elseif($status==3){
        $fetch_pro ="SELECT * from stockin where  status_bill=3 order by code_inv desc";
}
        $run_pro  = mysqli_query($con,$fetch_pro);
        while ($row_prduct =mysqli_fetch_assoc($run_pro)) {
          ?>
				<tr class="gradeX">
					<td class="center <?php if($_SESSION['status']!=='owner'){echo "d-none";}?>">

						<?php  echo $invexp = $row_prduct['code_inv'] ."/" ;
echo $row_prduct['stockdate'];?>
					</td>

					<td>
						<?php

              echo $name= $row_prduct['party_code'];
              $namep ="SELECT * from sale_party where cus_id='$name'";
              $namep  = mysqli_query($con,$namep);
              $rowname =mysqli_fetch_assoc($namep);
              echo    $rowname['cus_uname'] . $row_prduct['mname'] .
              $rowname['cus_name'];
              ?>
					</td>
					<td class="center">
						<?php echo $row_prduct['ujins']; ?>
					</td>
					<td class="center">
						<?php echo $row_prduct['marka']; ?>
					</td>
					<td class="center">
						<?php echo $row_prduct['vehical']; ?>
					</td>
					<td class="center">
						<?php echo $row_prduct['nag_party'] ?>
					</td>
					<td class="center">
						<?php

              $namexp ="SELECT sum(cams1 + mzdori1+ karya1+market1+ munshi1 + lcal + mazda + storeamount + naqadamo) as sumexp from exp where purid='$invexp'";
              $namexp  = mysqli_query($con,$namexp);
              $rowexp =mysqli_fetch_assoc($namexp);

              $sumexp= $rowexp['sumexp'] + $row_prduct['saleamountexp']  ;
              echo  abs($sumexp);
              ?>

					</td>
					<td class="center">
						<?php
              echo abs($rowexp['sumexp'])
              ?>
					</td>
					<td> <?php  echo abs($row_prduct['saleamountexp'])?> </td>
					<?php  $_SESSION['status'] ?>

				</tr>
				<?php } ?>
			</tbody>
			<tfoot>
				<tr>
					<th>Option/INV</th>
					<th>Name</th>
					<th>Jins</th>
					<th>Marka</th>
					<th>Veh#</th>
					<th>Nag</th>
					<th>Amount</th>
					<th>Exp</th>
					<th>Credit Amount</th>
				</tr>
			</tfoot>
		</table>
	</div>
	<script type="text/javascript">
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

	function goBack() {
		window.history.back();
	}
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