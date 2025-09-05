<?php
require_once '../include/database.php';
   $fetch_pro ='SELECT * FROM sale_party  ORDER BY cus_id desc';
         $run_pro  = mysqli_query($con,$fetch_pro);
       while ($row_prduct =mysqli_fetch_assoc($run_pro)) {
                      ?>
<tr>
	<td style='width:150px;text-align:right'>
		<?php  echo  $row_prduct['cus_name']; ?>
	</td>
	<td style='width:150px;'>
		<p class="urdu">
			<?php  echo  $row_prduct['cus_uname']; ?>

		</p>
	</td>
	<td>
		<?php echo $row_prduct['cus_id']; ?>
	</td>


	<td class="center">
		<?php echo $row_prduct['op_amount']; ?>
	</td>
	<td class="center ">
		<?php
                          echo $row_prduct['curancy_type'];
                          ?>
	</td>
	<td class="center">
		<?php echo $row_prduct['cus_phone']; ?>
	</td>

	<td class="urdu">
		<?php  $type = $row_prduct['status']; 
         $typepro  = mysqli_query($con,"SELECT * FROM user_info where ename='$type' ");
       $rowtype =mysqli_fetch_assoc($typepro); 
							echo $rowtype['username'];
							?>
	</td>
	<td>
		<?php echo $row_prduct['comission']; ?>
	</td>
	<?php //if ($row_prduct['status']!=='exp'): ?>

	<script type="text/javascript" src="js1/jquery.js"></script>
	<td class="center<?php if ($_SESSION['status']!=='owner' ){echo "d-none";}?>">
		<span class="<?php if ($row_prduct['status']=='exp' ){echo "d-none";}?>">
			<!-- <span class='delete' data-id='<?= $row_prduct['cus_id'] ;?>'>Delete</span> -->
			<!-- <a class="btn btn-outline-danger" href="php_pro/delsaleparty.php?inv=">x</a> -->
			<button type="submit" id="btndel" class="btn btn-outline-danger p-0 m-0"
				data-id="<?php echo $row_prduct['cus_id'];?>">X</button>

	</td>
	<!-- <?php //endif; ?> -->
</tr>
<?php } ?>