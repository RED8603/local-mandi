<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 200;
$pro_query = "SELECT marfat_id FROM marfat ORDER by marfat_id  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['marfat_id'];
  $inv_pro++;
}

?>



<div class="widget_content">
	<h3>Add new Marfat</h3>

	<form action="" method="post" class="form_container left_label">
		<div class="elem_extend">
			<ul>
				<li>
					<fieldset>
						<legend>Add Marfat</legend>
						<?php
                    if(isset($_GET['action'])){
                      // echo $_GET['done'];
                      echo
               "<div class'hideMe' >
                   $_GET[action]
               </div>";
                    }
                    ?>
						<ul>
							<li>
								<div class="form_grid_12">
									<div class="form_input">
										<div class="form_grid_1 alpha">
											<span class="urdu"># بزگر</span>

											<input name="code_prod" required type="text" autofocus
												value="<?php echo $inv_pro;?>" />
										</div>
										<div class="form_grid_4 " dir="rtl">
											<span class="urdu" id='unameb' style="font-size:18px;color:black;">نام
												زمیندار
											</span>
											<input name="zamndar" list="part" style="font-size:18px;" class="urdu"
												id="party_code" type="text" />

										</div>
										<datalist id="part">
											<?php
$pro_query1 = "SELECT * FROM sale_party where status='PURCHASE' ";
$select_pro1 = mysqli_query($con, $pro_query1);
while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
?>
											<option value="<?php echo $pro_row1['cus_id'] ?>">
												<?php echo $pro_row1['cus_name'] ?><?php echo $pro_row1['cus_uname'] ?>
											</option>
											<?php } ?>
										</datalist>
										<div class="form_grid_4 " dir="rtl">
											<span class=" urdu " style="font-size:18px;color:black;">معرفت
											</span>
											<input name="uname_marf" style="font-size:18px;" required class="urdu"
												onkeyup="arabicValue(text1)" id="text1" type="text" />

										</div>
										<button class="btn btn-outline-danger" type="submit" name="save_product"><span
												class="urdu">محطوظ کریں</span></button>

										<span class="clear"></span>
									</div>
								</div>

							</li>
							<div class="widget_content">
								<table class="display data_tbl_search">
									<thead>
										<tr>
											<th>
												code
											</th>
											<th>
												نام زمیندار
											</th>
											<th class="urdu">
												نام (URDU)
											</th>

											<th></th>
										</tr>
									</thead>
									<tbody>
										<?php

                      $fetch_pro ='SELECT * from marfat order by marfat_id asc';
                      $run_pro  = mysqli_query($con,$fetch_pro);
                      while ($row_prduct =mysqli_fetch_assoc($run_pro)) {
                        ?>
										<tr class="gradeX">

											<td>
												<?php echo $row_prduct['marfat_id']; ?>
											</td>
											<td>
												<?php 
                        echo $name= $row_prduct['ename'];
$namep  = mysqli_query($con,"SELECT * from sale_party where cus_id='$name'");
$rowname =mysqli_fetch_assoc($namep);
echo    $rowname['cus_uname'] ;
                         ?>
											</td>
											<td class="urdu">
												<?php echo $row_prduct['uname']; ?>
											</td>
											<td class="center">
												<span><a class="action-icons c-edit" href="#"
														title="Edit">Edit</a></span><span><a
														class="action-icons c-delete"
														href="php_pro/delmarft.php?inv=<?php  echo $row_prduct['marfat_id']; ?>"
														title="delete">Delete</a></span>
											</td>
										</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>

						</ul>

					</fieldset>
				</li>
			</ul>

		</div>


	</form>

	<?php


            if (!$con) {
              echo 'ERROR';
            }
            elseif(isset($_POST['save_product'])) {
              $code_prod = $_POST['code_prod'];
              $ename_prod = $_POST['zamndar'];
              $uname_prod = $_POST['uname_marf'];


              $sql="select * from marfat where (marfat_id='$code_prod' );";
              $res=mysqli_query($con,$sql);
              if (mysqli_num_rows($res) > 0) {
                // output data of each row
                $row = mysqli_fetch_assoc($res);
                //echo  $row['cus_id'];
                if ($code_prod==$row['marfat_id'])
                {
                  header("location:marft?action=something Error  marft  name Already excit");

                }
             
                }
                else{
                  $query="INSERT INTO marfat (marfat_id,ename,uname) VALUES ('$code_prod','$ename_prod','$uname_prod')";
                  $insert = mysqli_query($con, $query) or die(mysqli_error($con));
                  if ($insert==1)
                  {
                    //echo "data inseret" ;
                    header("location:marft?action=Data are Successful Added");

                  }

                  else
                  {
                    //echo " somthing problems";
                    header("location:marft?action=somthing wrongs");

                    // header("location:dashboard0?action=somethings problems ");
                  }
                }};

               
                ?>

</div>
</div>
</div>
</div>
</div>
<!-- <script type="text/javascript">

    </script> -->

<script type="text/javascript" src="js/user_shan67.js"></script>

<?php require_once 'include/footer.php'; ?>