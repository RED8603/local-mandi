<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 1;
$pro_query = "SELECT id FROM user_info ORDER by id  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['id'];
  $inv_pro++;
}

?>




<div class="row" dir="rtl">
	<div class="col-lg-6">
		<form action='typeuser' method='post'>

			<div class="form-row">
				<div class="form-group col-md-4">
					<span class="urdu" style="font-weight:bold;">نام
						انگلش</span>
					<input name="ename_prod" style="font-size:20px;" required type="text" />
				</div>
				<div class="form-group col-md-2">
					<span class="urdu" style="font-weight:bold;">نام
						کھاتہ قسم </span>
					<input name="uname_prod" style="font-size:20px;" required class="urdu" onkeyup="arabicValue(text1)"
						id="text1" type="text" />
				</div>
				<div class="form-group col-md-4 ">
					<br>
					<br>
					<br>

					<button class="btn btn-outline-danger" type="submit" name="save_product"><span class="urdu">محفوظ
							کریں</span></button>
				</div>

			</div>
		</form>

	</div>



	<div class="col-lg-6">
		<table class="display data_tbl_search">
			<thead>
				<tr>
					<th>
						#
					</th>
					<th>
						Name
					</th>
					<th>
						اردو
					</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php

                      $fetch_pro ='SELECT * from user_info order by id desc';
                      $run_pro  = mysqli_query($con,$fetch_pro);
                      while ($row_prduct =mysqli_fetch_assoc($run_pro)) {


                        ?>
				<tr class="gradeX">

					<td>
						<?php echo $row_prduct['id']; ?>
					</td>
					<td>
						<?php echo $row_prduct['ename']; ?>
					</td>
					<td class="urdu">
						<?php echo $row_prduct['username']; ?>
					</td>


					<td class="center">
						<span><a class="action-icons c-delete"
								href="1usertype/deluser.php?inv=<?php echo $row_prduct['id'] ; ?>"
								title="delete">Delete</a></span>
					</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>

		<?php
       if(isset($_POST['save_product'])) {
              $ename_prod = $_POST['ename_prod'];
              $uname_prod = $_POST['uname_prod'];
                  $query="INSERT INTO user_info (ename,username) VALUES ('$ename_prod','$uname_prod')";
                  if (mysqli_query($con, $query) or die(mysqli_error($con)))
                  {
                    header("location:typeuser?action=Data are Successful Added");
                  }
                  else
                  {
                    header("location:typeuser?action=somthing wrongs");
                  }}

                ?>

	</div>
</div>

</div>
<!-- <script type="text/javascript">

    </script> -->
<?php require_once 'include/footer.php'; ?>