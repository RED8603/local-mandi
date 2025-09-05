<?php //error_reporting(0); ?>
<!DOCTYPE html>

<html lang="en">

<head>
	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

	<link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css">
	<link rel="stylesheet" href="print.css">
	<title>usoft</title>
	<style media="screen">
	</style>
</head>

<body dir='rtl'>
	<?php
  require_once '../include/database.php';
  if (isset($_POST['btn'])) {
    $date1 = $_POST['date1'];
    $date2= $_POST['date2'];
    $jins = $_POST['jins'];
    $veh = $_POST['veh'];
    $city = $_POST['city'];

    $pcode= $_POST['pcode'];

    if ($jins=='all' AND $pcode =='all' AND $veh=='all') {
					 if($city=='all'){
      $select_ledger ="SELECT * FROM stockin WHERE  	 stockdate>='$date1' AND  stockdate<='$date2'   ORDER BY stockdate ASC  ";
						}else{
      $select_ledger ="SELECT stockin.*, sale_party.cus_add FROM stockin
JOIN sale_party ON stockin.party_code = sale_party.cus_id WHERE  stockin.stockdate >= '$date1'  AND stockin.stockdate <= '$date2'  AND sale_party.cus_add = '$city' ORDER BY stockin.stockdate ASC;";
						}
    }elseif($jins=='all' AND  $veh=='all'){
      $select_ledger ="SELECT * FROM stockin WHERE  	party_code='$pcode' AND stockdate>='$date1' AND  stockdate<='$date2'   ORDER BY stockdate ASC ";
    }elseif($jins=='all' AND $pcode =='all'){
      $select_ledger ="SELECT * FROM stockin WHERE  	 vehical='$veh'  AND stockdate>='$date1' AND  stockdate<='$date2'   ORDER BY stockdate ASC ";
    }else{
      $select_ledger ="SELECT * FROM stockin WHERE 	party_code='$pcode'  and  ujins='$jins' and 	 vehical='$veh'  AND stockdate>='$date1' AND  stockdate<='$date2'   ORDER BY stockdate ASC ";

				}
    $ledg = mysqli_query($con,$select_ledger) or die(mysqli_error($con));
    ?>
	<button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */
    border: none;

    color: white;

    padding: 4px;

    text-align:center;

    font-size: 16px;

    margin: 4px 2px;

    cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
	<div class="page_party" style="width:auto;">
		<p class="text-center urdu" style="text-align:center;font-size:15px;">بقری کھاتہ<?php echo $date1  ?> To:
			<?php echo $date2  ?></p>
		<span class="text-left"> <?php echo date("m-d-Y")  ?> </span>
		<div class="row">
			<div class="col-6 ">
				<table id="customers" class="report-container">
					<thead class="report-header">
						<tr style="padding-left:120px;">
							<th>#</th>
							<th>inv</th>
							<!-- <th ></th> -->
							<th class="urdu" style='font-size:12px;'>تاریخ</th>
							<th class="urdu" style='font-size:12px;'>نام</th>
							<th class="urdu" style='font-size:12px;'>معرفت </th>
							<th class="urdu" style='font-size:12px;'>مارکہ</th>
							<th class="urdu" style='font-size:12px;'>جنس</th>
							<th class="urdu" style='font-size:12px;'>گاڑی نمبر</th>
							<th class="urdu" style='font-size:12px;'>نگ</th>
							<th class="urdu" style='font-size:12px;'>منشیانہ </th>
							<th class="urdu" style='font-size:12px;'>کمیشن</th>
							<th class="urdu" style='font-size:12px;'>مزدوری</th>
							<th class="urdu" style='font-size:12px;'>کرایہ</th>
							<th class="urdu" style='font-size:12px;'>مارکیٹ فیس</th>
							<th class='urdu' style='font-size:12px;'>کیل اخبار
							</th>

							<th class='urdu' style='font-size:12px;'>خرچہ</th>
							<th class='urdu' style='font-size:12px;'>سٹور</th>
							<th class='urdu' style='font-size:12px;'> باردانہ
							</th>
							<th class='urdu' style='font-size:12px;'>کل خرچہ</th>
							<th class="urdu" style='font-size:12px;'>خام رقم</th>
							<th class="urdu" style='font-size:12px;'>صافی رقم</th>
						</tr>
					</thead>

					<tbody>

						<?php
              $sr = 1 ;
              $gnug = 0 ;
              $gmun = 0 ;
              $gcom = 0 ;
              $gmaz = 0 ;
              $gkarya = 0 ;
              $gmarket = 0 ;
              $glocal = 0 ;
              $gmazda= 0 ;
              $gstore= 0 ;
              $gexp = 0 ;
            $gkham= 0 ;
            $grandamo= 0 ;
            $gbardana = 0 ;


              while ($ledger=mysqli_fetch_assoc($ledg)) {
                ?>
						<tr>
							<td><?php  echo  $sr; ?></td>
							<td><?php echo $inv = $ledger['code_inv'] ?></td>
							<td><?php echo $ledger['stockdate'] ?></td>
							<td class='urdu' style='text-align:right;font-size:15px;width:95px;'><?php  $pname = $ledger['party_code'];
                  $selname="SELECT * FROM sale_party WHERE  	cus_id='$pname'  ";
                  $resname = mysqli_query($con,$selname) or die(mysqli_error($con));
                  $rowname= mysqli_fetch_assoc($resname ) ;
                  echo $rowname['cus_uname']; ?></td>
							<td class='urdu' style='font-size:15px;'><?php  echo  $ledger['mname'];  ?> </td>
							<td><?php  echo  $ledger['marka'];  ?> </td>
							<td class="urdu" style="font-size:16px;"> <?php echo $ledger['ujins'] ?> </td>
							<td><?php  echo  $ledger['vehical'];  ?> </td>
							<td class="urdu" style="font-size:16px;"> <?php echo $ledger['nag_party'] ;
                   $gnug += $ledger['nag_party'];?> </td>
							<?php
                  $selexp="SELECT * FROM exp WHERE  	purid='$inv'  ";
                  $resexp = mysqli_query($con,$selexp) or die(mysqli_error($con));
                  $rowexp= mysqli_fetch_assoc($resexp) ;
                  ?>
							<td style="font-size:16px;">
								<?php echo $a1=  $rowexp['munshi1']; $gmun+=$rowexp['munshi1'];  ?></td>
							<td style="font-size:16px;"><?php echo $a2 = $rowexp['cams1']; $gcom+=$rowexp['cams1']; ?>
							</td>
							<td style="font-size:16px;">
								<?php echo $a3 = $rowexp['mzdori1']; $gmaz+=$rowexp['mzdori1'];  ?></td>
							<td style="font-size:16px;">
								<?php echo $a4= $rowexp['karya1'];  $gkarya +=$rowexp['karya1']; ?></td>
							<td style="font-size:16px;">
								<?php echo $a5   = $rowexp['market1']; $gmarket+=$rowexp['market1'];  ?></td>
							<td style="font-size:16px;"><?php echo $a6 = $rowexp['lcal']; $glocal+=$rowexp['lcal']; ?>
							</td>
							<td style="font-size:16px;">
								<?php echo $a7 =$rowexp['mazda']; $gmazda +=$rowexp['mazda'];  ?></td>
							<td style="font-size:16px;">
								<?php echo $a8 = $rowexp['storeamount'];$gstore +=$rowexp['storeamount'];  ?></td>
							<td style="font-size:16px;">
								<?php echo $a9 = $rowexp['bardana1'];$gbardana +=$rowexp['bardana1'];  ?></td>
							<td><?php echo  $texp =$a1 + $a2 + $a3 + $a4 + $a5 + $a6 + $a7 +$a8 + $a9 ; $gexp += $texp; ?>
							</td>
							<td>
								<!-- for nug -->
								<?php
                    
                        $select_sale ="SELECT *, SUM(sale_nug) AS sale_nug, IF(diff_kata = 0, rateee, diff_kata) AS res FROM stock_out WHERE purch_inv = $inv GROUP BY res ORDER BY CAST(res AS UNSIGNED) DESC;
 ";
                        $sale = mysqli_query($con,$select_sale) or die(mysqli_error($con));
																								$grandkhamamo = 0 ;
                      while($row_name = mysqli_fetch_assoc($sale)){
																							  $nag = $row_name['sale_nug'] ;
                     if ($row_name['diff_kata'] == 0 ) {
                       $rate = $row_name['rateee'];
                      }else {
                                    $rate =$row_name['diff_kata'];
                     }

                       $t_amount = $rate * $nag;
                      $grandkhamamo  +=$t_amount;
																						}
                      echo $grandkhamamo;


                       $gkham +=$grandkhamamo;

                      ?>
							</td>
							<td>
								<?php
                      echo  $sumgrandamo= $grandkhamamo -  $texp;
                      $grandamo+=$sumgrandamo;
                      ;?>
							</td>

						</tr>

						<?php $sr++;} ?>
						<tr style='color:red;'>


							<td colspan="5">Total</td>
							<!-- <td></td> -->
							<td></td>
							<td> </td>
							<td><?php //echo $stockinlab + $out_amo_in;  ?></td>
							<td> <?php echo $gnug ; ?></td>
							<td> <?php echo $gmun; ?> </td>

							<td> <?php echo $gcom; ?> </td>
							<td> <?php echo $gmaz; ?> </td>
							<td> <?php echo $gkarya; ?> </td>
							<td> <?php echo $gmarket; ?> </td>
							<td> <?php echo $glocal; ?> </td>
							<td> <?php echo $gmazda; ?> </td>
							<td> <?php echo $gstore; ?> </td>
							<td> <?php echo $gbardana; ?> </td>

							<td><?php echo $gexp; ?></td>
							<td> <?php echo $gkham; ?> </td>
							<td> <?php echo $grandamo; ?> </td>
						</tr>
						<tr style="padding-left:120px;">
							<th>#</th>
							<th>inv</th>
							<!-- <th ></th> -->
							<th class="urdu" style='font-size:12px;'>تاریخ</th>
							<th class="urdu" style='font-size:12px;'>نام</th>
							<th class="urdu" style='font-size:12px;'>معرفت </th>
							<th class="urdu" style='font-size:12px;'>مارکہ</th>
							<th class="urdu" style='font-size:12px;'>جنس</th>
							<th class="urdu" style='font-size:12px;'>گاڑی نمبر</th>
							<th class="urdu" style='font-size:12px;'>نگ</th>
							<th class="urdu" style='font-size:12px;'>منشیانہ </th>
							<th class="urdu" style='font-size:12px;'>کمیشن</th>
							<th class="urdu" style='font-size:12px;'>مزدوری</th>
							<th class="urdu" style='font-size:12px;'>کرایہ</th>
							<th class="urdu" style='font-size:12px;'>مارکیٹ فیس</th>
							<th class='urdu' style='font-size:12px;'>کیل اخبار
							</th>

							<th class='urdu' style='font-size:12px;'>خرچہ</th>
							<th class='urdu' style='font-size:12px;'>سٹور</th>
							<th class='urdu' style='font-size:12px;'> باردانہ
							</th>
							<th class='urdu' style='font-size:12px;'>کل خرچہ</th>
							<th class="urdu" style='font-size:12px;'>خام رقم</th>
							<th class="urdu" style='font-size:12px;'>صافی رقم</th>
						</tr>
					</tbody>
					<tfoot class="report-footer">
						<tr>
							<td colspan='21' class="report-footer-cell">
								<div class="footer-info">

									<div class="">

										<p style='text-align:center;'>سافٹ وئیر کیلے رابطہ کریں<a
												href="https://usoft-agency.com/" class="text-dark" target="_blank">
												Usoft:03052653560</a>© 2020</p>

									</div>

								</div>

							</td>

						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

	<?php } ?>

</body>

</html>