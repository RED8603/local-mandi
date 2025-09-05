<?php


require_once 'include/header.php';
require_once 'include/database.php';


$pro_query = "SELECT 	* FROM stockin ORDER by 		stock_id  ASC";
$select_pro = mysqli_query($con, $pro_query);

?>
<div id="content">
	<div class="grid_container">

		<div class="grid_12">

			<div class="widget_wrap">
				<div class="widget_top">
					<span class="h_icon blocks_images"></span>
					<h6>Table</h6>
				</div>

				<div class="widget_content">
					<h3>View Trial Balance</h3>
					<form class="" action="php_pro/tbalance.php" method="GET">
						<input type="date" name="date1" value="2019-01-01" autofocus placeholder="From" class="">
						<input type="date" name="date2" placeholder="TO"   value="<?php echo date('yy-m-d'); ?>" class="">
						<button  class="btn btn-outline-primary m-5" name="btn" type="submit">Print-out</button>
					</form>

				</div>


				<?php


				$select_purchers ="SELECT *,stockin.purchi_no,stockin.party_code,stockin.pname,stockin.tlaber,stock_out.parchi_no,stock_out.totallab,stock_out.saleamount,
				COALESCE(COALESCE(stock_out.totallab,0 ) + COALESCE(stock_out.saleamount,0) , 0) + stockin.tlaber result
				FROM stockin
				LEFT JOIN (SELECT *,SUM(totallab) AS lab FROM stock_out
				GROUP BY parchi_no    )
				stock_out ON stock_out.parchi_no = stockin.purchi_no
				ORDER BY stockin.purchi_no ASC ";

				$result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

				?>

				<div class="page" >
					<h1  style="margin-left:363px;">Trial Balance</h1>
					<hr width='500px'>

					<span>  </span>

					<span class="text-left"> <?php echo date("m-d-y") ?></span>

					<div class="row ">

						<div class="col-6 ">

							<table  id="customers"  class="report-container">

								<thead   class="report-header">
									<tr style="" rowspan="2" >

										<th >Code#</th>
										<th colspan="9" style="font-size:30px">A/c Name</th>
										<th colspan="2">Closing</th>
									</tr>
									<tr>
										<tD colspan="10"></td>
											<th>Dr.</th>
											<th>Cr.</th>
										</tr>

									</thead>

									<tbody>
										<?php
										$lab_acc = 0 ;
										$select_purchers12 ="SELECT  stockin.purchi_no,stockin.party_code,stockin.pname,stockin.tlaber,stock_out.parchi_no,stock_out.totallab,stock_out.saleamount,
										COALESCE(stock_out.totallab,0 ) + stockin.tlaber result2
										FROM stockin
										LEFT JOIN (SELECT *,SUM(totallab) AS lab FROM stock_out
										GROUP BY parchi_no  )
										stock_out ON stock_out.parchi_no = stockin.purchi_no

										ORDER BY stockin.purchi_no ASC ";

										$result2 = mysqli_query($con,$select_purchers12) or die(mysqli_error($con));
										while ($row_sum2= mysqli_fetch_assoc($result2)) {
											$lab_acc+=$row_sum2['result2'] ;
										}
										if ($lab_acc > 0  or $lab_acc < 0  ) {

											?>
											<tr>
												<th colspan="12" style="padding-right:591px;font-size:25px;">CONTRACTOR ACCOUNT</th>

											</tr>

											<tr>

												<td>12000</td>
												<td colspan='9' style="font-size:20px;text-align:left;">Labour Account</td>
												<td> <?php if ($lab_acc < 0) {
													echo   $lab_acc ;
												} ?> </td>
												<td>
													<?php if ($lab_acc > 0) {echo   $lab_acc ;   } ?>
												</td>
											</tr>
											<tr>
												<td colspan="10" style="color:red;text-align:right;">Main Total</td>
												<td> <?php if($lab_acc < 0 ){echo   $gr_lab1=  $lab_acc ;}else{$gr_lab1 = 0  ;} ?> </td>
												<td> <?php if($lab_acc > 0 ){echo   $gr_lab2=  $lab_acc ;}else{$gr_lab2 = 0  ;} ?> </td>
											</tr>
											<tr>
												<th colspan="12" style="font-size:25px;padding-right:624px;">CUSTOMER ACCOUNT</th>
											</tr>
											<?php
										}
										;
										$sr = 1 ;
										$qty = 0 ;
										$daysss= 0 ;
										$tamount = 0 ;
										$lab = 0 ;
										$saleamount = 0 ;
										$res = 0 ;
										while ($row_sum= mysqli_fetch_assoc($result1)) {

											?>
											<tr>

												<td> <?php echo $row_sum['party_code'] ?> </td>

												<td colspan="9" style="font-size:20px;text-align:left;"> <?php echo $row_sum['pname'] ?> <span> <?php echo $row_sum['nag_party'] ?></span> </td>


												<td> <?php
												if ( $row_sum['result'] > 0 ) {
													echo $row_sum['result'];

												}
												?> </td>

												<td> <?php   if ( $row_sum['result'] < 0 ) {
													echo $row_sum['result'];

												} ?> </td>

											</tr>


											<?php
											$sr++;
											$res+= $row_sum['result'];
											$qty +=$row_sum['nag_party'] ;
											$daysss+=$row_sum['days'];
											$tamount +=$row_sum['tamount'];
											$lab +=$row_sum['tlaber'];
											$saleamount +=$row_sum['saleamount'];
										};

										if ($saleamount > 0  or $saleamount < 0 ) {


											?>
											<tr>
												<td colspan="10" style="color:red;text-align:right;">Main Total</td>
												<td> <?php if($res > 0 ){echo  $grndres1 =  $res ;}else{$grndres1 = 0  ;} ?> </td>
												<td> <?php if($res < 0 ){echo  $grndres2 =  $res ;}else{$grndres2 = 0  ;} ?> </td>
											</tr>
											<tr>
												<th colspan="12" style="font-size:25px;padding-right:624px;">SALE ACCOUNT</th>
											</tr>
											<tr>

												<td>12001</td>
												<td colspan="9" style="font-size:20px;text-align:left;">Sale</td>
												<td>   <?php if ($saleamount < 0 ) {
													echo    $saleamount  ;
												}  ?> </td>
												<td>
													<?php if ($saleamount > 0 ) {
														echo $saleamount ;
													} ?> </td>
												</tr>
												<tr>
													<td colspan="10" style="color:red;text-align:right;">Main Total</td>
													<td> <?php if($saleamount < 0 ){echo $salegra1 = $saleamount ;}else{$salegra1 = 0  ;} ?> </td>
													<td> <?php if($saleamount > 0 ){echo $salegra2 = $saleamount ;}else{$salegra2 = 0; } ?> </td>
												</tr>


												<tr>
													<td colspan="10" style="color:red;text-align:right;"> Grand Total</td>
													<td> <?php if(  $dr= $gr_lab1 + $salegra1 + $grndres1   ){echo $dr ;} ?> </td>
													<td> <?php if ( $cr= $gr_lab2 + $salegra2 + $grndres2  ){echo $cr ;} ?> </td>
												</tr>

											<?php  } ?>
										</tbody>
									</table>



								</div>



							</div>




						</div>



					</body>

					</html>


				</div>




			</body>

			<!-- Mirrored from www.lab.westilian.com/bingo-admin/table.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:18 GMT -->
			</html>
