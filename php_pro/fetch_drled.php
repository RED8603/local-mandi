<table>

	<tbody>
		<?php
            include_once '../include/database.php';
            $var =$_GET['c'];
            $pcode  = $_GET['d'];
            $date= date("Y-m-d", strtotime($var) );
            $select_purchers ="SELECT * FROM sale_party WHERE  cus_id='$pcode'  ";
            $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
            $row_sum= mysqli_fetch_assoc($result1) ;
             $sel ="SELECT *,(saleamount + debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$pcode' AND  dateledger<='$date'   ORDER BY dateledger desc ,inv asc limit 30";
            $ledg = mysqli_query($con,$sel) or die(mysqli_error($con));
            $dr = 0 ;
            $cr = 0 ;
            $amo = 0 ;
            $grandamo  = 0;
            $pbal =$row_sum['curancy_type'] - $row_sum['op_amount']  ;
            // echo abs($pbal);

            while ($pro_row1 = mysqli_fetch_assoc($ledg)) {
              if( $pro_row1['bill'] != 0 ){
             
              ?>
		<tr>
			<td>
				<?php echo $pro_row1['inv'];?>
			</td>
			<td>
				<?php echo $pro_row1['dateledger'];?>
			</td>
			<td>
				<?php echo  $pro_row1['marfat'];?>
			</td>

			<td>
				<?php echo $pro_row1['nar'] ;?>
			</td>

			<td>
				<?php echo $pro_row1['debitsss'];
                  $dr +=$pro_row1['debitsss'];
                  ?>
			</td>
			<td>
				<?php echo $pro_row1['cradits'];
                  $cr +=$pro_row1['cradits'];
                  ?>
			</td>

		</tr>

		<?php } }?>
		<tr>
			<td colspan='3'></td>Total</td>
			<td> <?php echo $dr; ?> </td>
			<td> <?php echo $cr; ?> </td>
		</tr>
	</tbody>
</table>