<?php require_once '../include/database.php'; ?>
<!DOCTYPE html>

<html lang="en">

<head>
	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="../css/bootstrap.min.css">

	<link rel="stylesheet" href="../js/bootstrap.bundle.min.css">
	<link rel="stylesheet" href="print.css">
	<title>usoftland</title>
	<style>
	@page {
		size: 100% portrait;
		margin: 0px 5mm;
	}

	@media print {

		body,
		.container,
		.row,
		.col,
		.page_party,
		.print-area {
			width: 100% !important;
			max-width: 100% !important;
			margin: 0 !important;
			padding: 0 !important;
		}

		.tit {
			width: 100% !important;
		}

		tr>th,
		td {
			padding: 0px !important;
			margin: 0px !important;
		}
	}

	* {
		font-weight: bold;
	}

	h3 {
		padding: 0px !important;
		margin: 0px !important;

	}

	th,
	tr>td {
		font-size: 15px !important;
		border-width: 3px;
	}
	</style>
</head>

<body dir='rtl'>

	<button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */
    border: none;

    color: white;

    padding: 4px;

    text-align:center;

    font-size: 16px;

    margin: 4px 2px;

    cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
	<div class="page_party container">
		<h4 class="urdu tit"
			style="text-align:center;padding:0px;margin:0px;font-size:45px;border:10px solid black;border-style:groove;">
			<?php echo $tital; ?>
		</h4>

		<?php
		if(!isset($_POST['btn_details'])){
  
		if(isset($_GET['code'])){
			   $pcode = $_GET['code'];
    $select_purchers ="SELECT * FROM sale_party WHERE  cus_id='$pcode'  ";
    $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
    $row_sum= mysqli_fetch_assoc($result1) ;
 $select_ledger ="SELECT *,(saleamount + debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$pcode'  ORDER BY dateledger ASC ,inv asc  ";
		}
  if (isset($_POST['btn']) || isset($_POST['btn_cus'])) {
    $var1 = $_POST['date1'];
    $date1= date("Y-m-d", strtotime($var1) );
    $var2= $_POST['date2'];
    $date2= date("Y-m-d", strtotime($var2) );
    $pcode = $_POST['code'];
     $marka =$_POST['marka'];
    $checkbox =$_POST['checkbox'];
    $select_purchers ="SELECT * FROM sale_party WHERE  cus_id='$pcode'  ";
    $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
    $row_sum= mysqli_fetch_assoc($result1) ;
if($marka=='All'){
if($_POST['checkbox']==1) {
 $select_ledger ="SELECT *,(saleamount + debitsss) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2' and debitsss > 0  ORDER BY dateledger ASC ,inv asc  ";
}else if($_POST['checkbox']==2){
 $select_ledger ="SELECT *,(cradits) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2' and cradits < 0    ORDER BY dateledger ASC ,inv asc  ";
}else{
	if(isset($_POST['btn_cus'])){
	$select_ledger =	"SELECT 
   *,
    CASE 
        WHEN typedata = 'sale-cus' THEN SUM(saleamount + debitsss + cradits) 
        ELSE (saleamount + debitsss + cradits) 
    END AS bill,
				CASE 
        WHEN typedata = 'sale-cus' THEN SUM(debitsss) 
        ELSE (debitsss) 
    END AS debitsss,
    CASE 
        WHEN typedata = 'sale-cus' THEN SUM(amountnag) 
        ELSE amountnag 
    END AS amountnag
FROM ledgers
WHERE partycode = '$pcode' 
AND dateledger BETWEEN '$date1' AND '$date2'
GROUP BY 
    CASE WHEN typedata = 'sale-cus' THEN dateledger ELSE id END
ORDER BY dateledger ASC, id ASC;
";
	}else{
$select_ledger ="SELECT *,(saleamount + debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2'   ORDER BY dateledger ASC ,inv asc  ";

	}
	 
}
}else{
 $select_ledger ="SELECT *,(saleamount + debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2' AND marfat='$marka'   ORDER BY dateledger ASC ,inv asc  ";
}
		}
    $ledg = mysqli_query($con,$select_ledger) or die(mysqli_error($con));
    ?>
		<p class="text-center m-0">From: <?php echo date("d-m-Y", strtotime($date1)); ?> To:
			<?php echo date("d-m-Y", strtotime($date2));  ?></p>
		<p class="text-center urdu m-0"> نام: <?php echo $row_sum['cus_uname'] ;?></p>
		<img src="../uploads/<?php echo $row_sum['img_name'] ?>" style='border-radius:50%;width:120px;' alt="">
		<hr width='500px'>

		<div class="row">
			<span class="text-right urdu" style='font-size:10px;font-weight:bold;'> تاریخ
				پرنٹ<?php echo date("d-m-Y")  ?>
			</span>
			<div class="col-12 ">

				<table id="customers" class="report-container">

					<thead class="report-header">
						<tr>
							<th>#</th>
							<th>inv</th>
							<!-- <th ></th> -->
							<th class="urdu">تاریخ</th>
							<th class="urdu">تفصیل پارٹی</th>
							<th class="urdu">معرفت -مارکہ </th>

							<!-- <th class="urdu">مارکہ</th> -->

							<th class="urdu">جنس</th>
							<th class="urdu">گاڑی نمبر</th>
							<th class="urdu">نگ</th>
							<th class="urdu">ریٹ</th>
							<?php
                if($row_sum['oldamo']>0){
                ?>
							<th class='urdu'>پرانی اگرھی</th>
							<?php } ?>
							<th class="urdu">بنام</th>
							<th class="urdu">جمع</th>
							<th class="urdu">رقم</th>
						</tr>
					</thead>

					<tbody>
						<tr>
							<td> </td>
							<td> OP </td>
							<td></td>
							<!-- <td><?php ?> </td> -->
							<td class="urdu"> سابقہ رقم </td>
							<td class="urdu"> </td>
							<!-- <td></td> -->
							<td></td>
							<td></td>

							<td></td>
							<td></td>
							<?php
                if($row_sum['oldamo']>0){
                ?>
							<th class='urdu'>
								<?php echo $opoldamo = $row_sum['oldamo']; ?>
							</th>
							<?php } ?>
							<?php
                 $selpre ="SELECT *,sum(saleamount + debitsss + cradits) AS bill,sum(saleamount +debitsss) AS db , sum(cradits) AS cr  FROM ledgers WHERE  partycode='$pcode' and  dateledger<'$date1'   ";
                $ledpre = mysqli_query($con,$selpre) or die(mysqli_error($con));
                $ledpreamo=mysqli_fetch_assoc($ledpre);
                $pamosum =  $ledpreamo['bill'];
            

                ?>
							<td></td>
							<td></td>
							<td class='urdu' style="font-size:15px;">
								<?php
																	if ($row_sum['status'] == 'exp' && $marka != 'All') {
    $pbal = 0;
} else{
                    $pbal =$row_sum['curancy_type'] - $row_sum['op_amount'] + $pamosum ;
																		}
                  echo abs($pbal);
                  if ($pbal < 0) {
                    echo 'جمع' ;
                  }else{
                    echo 'بنام';
                  }
                  ?>
							</td>

						</tr>
						<?php
              $sr = 1 ;
              $cr_amo = 0 ;
              $dr_amo = 0 ;
              $nag = 0 ;
              $salamo = 0 ;
              $balamount= 0 ;
              $oldamo= 0 ;

              while ($ledger=mysqli_fetch_assoc($ledg)) {
				if($ledger['bill'] !=0){
                ?>
						<tr>
							<td><?php  echo  $sr; ?></td>
							<td><?php echo $inv = $ledger['inv'] ?></td>
							<!-- <td><?php //echo $ledger['typedata'] ?></td> -->

							<td>
								<?php echo $formatted_date = date("d-m-Y", strtotime($ledger['dateledger']));?></td>

							<td class="urdu"><?php  echo  $ledger['nar']; 
							if($row_sum['status']=='Store Khata'){
							$ledquerry=	"SELECT cus_uname FROM sale_party WHERE cus_id = ( SELECT party_code FROM stockin WHERE code_inv =$inv)";
                            $ledpre = mysqli_query($con,$ledquerry) or die(mysqli_error($con));
                            $ledname=mysqli_fetch_assoc($ledpre); 
							echo 	$ledname['cus_uname'];
														
							}
							
							 ?> </td>
							<td class="urdu" style="font-size:16px;"> <?php 
							$ledmarka = mysqli_query($con,"SELECT * FROM stockin WHERE code_inv='$inv'") or die(mysqli_error($con));
                            $marka=mysqli_fetch_assoc($ledmarka);
							echo $ledger['marfat'].'-'.$marka['marka'];
                            ?> </td>
							<!-- <td class="urdu" style="font-size:16px;"> <?php //echo $ledger['marka'] ?> </td> -->
							<td class="urdu" style="font-size:16px;"><?php echo  $ledger['jins'];  ?></td>
							<td><?php echo $ledger['veh_no'] ?></td>
							<td>
								<!-- for nug -->
								<?php
                    echo $ledger['amountnag'];
                    $nag += $ledger['amountnag'];
                    ?>
							</td>
							<td>
								<?php
                    echo  $ledger['ratesale'];
                    ;?>
							</td>
							<?php
                if($row_sum['oldamo']>0){
                ?>
							<th class='urdu'>
								<?php echo $ledger['oldamo'] ;
                
                $oldamo += $ledger['oldamo'];
                ?>
							</th>
							<?php } ?>
							<td>
								<?php
								  if ($ledger['typedata'] =='salebill' and $ledger['cradits'] > 0 ) {
                      echo number_format(abs($ledger['cradits']));
                      $dr_amo +=abs( $ledger['cradits']);
                    
                    }elseif ($ledger['typedata'] =='sale-cus' ) {
                      echo   number_format(abs($ledger['debitsss']));
                      $dr_amo +=abs($ledger['debitsss']);
                    }elseif ($ledger['typedata'] =='Agrai2') {
                      echo   number_format(abs($ledger['debitsss']));
                      $dr_amo +=abs($ledger['debitsss']);
                    }elseif ($ledger['typedata'] =='Debits') {
           echo  number_format(abs($ledger['debitsss']));
                      $dr_amo +=abs($ledger['debitsss']);
                    }elseif($ledger['typedata'] =='salebill2') {
          echo   number_format(abs($ledger['debitsss']));
                      $dr_amo +=abs($ledger['debitsss']);
                    }elseif($ledger['typedata'] =='Debits2') {
         echo           number_format(abs($ledger['debitsss']));
                      $dr_amo +=abs($ledger['debitsss']);
                    }elseif($ledger['typedata'] =='salecus2') {
                       echo           number_format(abs($ledger['debitsss']));
                      $dr_amo +=abs($ledger['debitsss']);
                    }
                    ?>
							</td>
							<td dir="ltr">
								<?php
                    if ($ledger['typedata'] =='salebill' and $ledger['cradits'] < 0 ) {
                      echo number_format(abs($ledger['cradits']));
                      $cr_amo +=abs( $ledger['cradits']);
                    }elseif ($ledger['typedata'] =='Agrai') {
                      echo number_format(abs($ledger['cradits']));
                      $cr_amo +=abs( $ledger['cradits']);
                    }
                    elseif ($ledger['typedata'] =='Cradit') {
                      echo number_format(abs($ledger['cradits']));
                      $cr_amo +=abs( $ledger['cradits']);
                    }
                    elseif ($ledger['typedata'] =='malsale') {
                      echo number_format(abs($ledger['cradits']));
                      $cr_amo +=abs( $ledger['cradits']);
                    }elseif ($ledger['typedata'] =='Cr1') {
                      echo number_format(abs($ledger['cradits']));
                      $cr_amo +=abs( $ledger['cradits']);
                    }elseif ($ledger['typedata'] =='Cradit2') {
                      echo number_format(abs($ledger['cradits']));
                      $cr_amo +=abs( $ledger['cradits']);
                    }
                    ?> </td>
							<td>
								<?php
                      // echo $dr_amo ;
                      // echo "<br />";
                      // echo      $cr_amo;
                      // echo "<br />";
                      // echo         $pbal ;
                      // echo "<br />";

                      $balamount +=$ledger['bill'];

                      $gsum = $pbal + $balamount;
                      ++$sr;
                      ?>
								<span> <?php
                      echo    number_format(abs($gsum));   ?> </span>
								<span class='urdu' style="text-align:right;font-size:18px;"> <?php


                      if ($gsum < 0) {
                        echo 'جمع' ;
                      }else{
                        echo 'بنام';
                      }
                      ; ?></span>
							</td>

						</tr>

						<?php } }?>
						<tr>


							<td colspan="5">کل رقم </td>
							<!-- <td></td> -->
							<!-- <td></td> -->
							<td> </td>


							<td><?php //echo $stockinlab + $out_amo_in;  ?></td>
							<td> <?php echo number_format($nag) ; ?></td>
							<td> </td>
							<?php
                if($row_sum['oldamo']>0){
                ?>
							<td style='font-size:20px;font-weight:bold;'>
								<?php echo number_format($opoldamo - $oldamo); ?> </td>
							<?php } ?>
							<?php if($pbal > 0){$drval = $pbal ; }else{$crval = $pbal;} ?>
							<td><?php echo  number_format(abs($dr_amo)); ?>
							</td>
							<td> <?php echo  number_format(abs($cr_amo)); ?>
							</td>
							<td>
								<span><?php  
								 if($balamount==0){
                                   echo number_format(abs($pbal));
								   $st = $pbal;
								}else{
									echo   number_format(abs($gsum));
									  $st =  $gsum;
								}?> </span>
								<span class='urdu' style="text-align:right;font-size:18px;"> <?php

                    if ($st < 0) {
                      echo 'جمع' ;
                    }else{
                      echo 'بنام';
                    }    // code...
                    ; ?>
								</span>

							</td>
						</tr>
					</tbody>
				</table>
				<?php }else{ 
		  $var1 = $_POST['date1'];
    $date1= date("Y-m-d", strtotime($var1) );
    $var2= $_POST['date2'];
    $date2= date("Y-m-d", strtotime($var2) );
    $pcode = $_POST['code'];
     $marka =$_POST['marka'];
    $checkbox =$_POST['checkbox'];
    $selcus ="SELECT * FROM sale_party WHERE  cus_id='$pcode'  ";
    $result1 = mysqli_query($con,$selcus) or die(mysqli_error($con));
    $row_sum= mysqli_fetch_assoc($result1) ;
if($marka=='All'){
if($_POST['checkbox']==1) {
 $select_ledger ="SELECT *,(saleamount + debitsss) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2' and debitsss > 0  ORDER BY dateledger ASC ,inv asc  ";
}else if($_POST['checkbox']==2){
 $select_ledger ="SELECT *,(cradits) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2' and cradits < 0    ORDER BY dateledger ASC ,inv asc  ";
}else{
 $select_ledger ="SELECT *,(saleamount + debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2'   ORDER BY dateledger ASC ,inv asc  ";
}
}else{
 $select_ledger ="SELECT *,(saleamount + debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$pcode' AND dateledger>='$date1' AND  dateledger<='$date2' AND marfat='$marka'   ORDER BY dateledger ASC ,inv asc  ";
}
       $ledg = mysqli_query($con,$select_ledger) or die(mysqli_error($con));

      $ledgers = [];
while ($row = mysqli_fetch_assoc($ledg)) {
    $ledgers[] = $row;
			
}

// Now use foreach to iterate

				?>
				<p class="text-center p-0 m-0" style="text-align:center;">From:
					<?php echo date("d-m-Y", strtotime($date1)); ?>
					To:
					<?php echo date("d-m-Y", strtotime($date2));  ?></p>
				<p class="text-center urdu m-0 p-0" style="text-align:center;"> نام:
					<?php echo $row_sum['cus_uname'] ;?></p>

				<hr width='500px'>

				<span> </span>

				<span class="text-right urdu" style='font-size:10px;font-weight:bold;'> تاریخ
					پرنٹ<?php echo date("d-m-Y")  ?>
				</span>
				<div class="row urdu">
					<div class="col-6">
						<table class='table table-bordered table-sm' style="border-width:4px">

							<tr>
								<th>انوائس</th>
								<th>تاریخ</th>
								<th>تفصیل</th>
								<th>جمع رقم</th>
							</tr>
							<tr>
								<?php
                 $selpre ="SELECT *,sum(saleamount + debitsss + cradits) AS bill,sum(saleamount +debitsss) AS db , sum(cradits) AS cr  FROM ledgers WHERE  partycode='$pcode' and  dateledger<'$date1'   ";
                $ledpre = mysqli_query($con,$selpre) or die(mysqli_error($con));
                $ledpreamo=mysqli_fetch_assoc($ledpre);
                $pamosum =  $ledpreamo['bill'];
                  $preamobal =$row_sum['curancy_type'] - $row_sum['op_amount'] + $pamosum ;
            

                ?>


								<th colspan='3'>سابقہ رقم </th>
								<th><?php  if ($preamobal < 0) {
                  echo abs($preamobal);

                    echo 'جمع' ;

																				$pramocr = $preamobal;
                  } ?></th>
							</tr>
							<?php
							
										$nugt = 0 ;
							$crt = 0 ;
							 foreach ($ledgers as $ledger):
							   $balcur=  $ledger['debitsss'] + $ledger['cradits'] ;
							 if ($balcur < 0): ?>
							<tr>
								<td><?php echo $ledger['inv']; ?></td>
								<td><?php echo $ledger['dateledger']; ?></td>
								<td><?php echo '<span class="ml-2 mr-2">'. $ledger['jins'].'</span>'. $ledger['nar'] .'<span class="ml-2 mr-2">'. $ledger['marfat'] .'</span>'.$ledger['amountnag'] ; ?>
								</td>
								<td><?php echo number_format(abs($balcur)); ?></td>
							</tr>
							<?php
								$nugt +=	$ledger['amountnag'];
						$crt +=	$balcur;

							
							 endif; ?>
							<?php endforeach; ?>
							<tr>
								<td colspan='2'>کل نگ رقم</td>
								<td><?php echo $nugt; ?></td>
								<td><?php echo number_format(abs($crt +$pramocr)); ?></td>

							</tr>
						</table>
					</div>
					<div class="col-6">
						<table class='table table-bordered table-sm' style="border-width:4px">
							<tr>
								<th>انوائس</th>
								<th>تاریخ</th>
								<th>تفصیل</th>
								<th>بنام رقم</th>
							</tr>
							<th colspan='3'>سابقہ رقم </th>
							<th><?php  if ($preamobal > 0) {
                  echo $preamobal;

                    echo 'بنام' ;
																				$pramodr = $preamobal;

                  } ?></th>
							<?php
							$nugt = 0 ;
							$drt = 0 ;
foreach ($ledgers as $ledger) {
 $balcur=  $ledger['debitsss'] + $ledger['cradits'] ;

	if( $balcur > 0){

 ?>
							<tr>
								<td><?php echo  $ledger['inv']  ?></td>
								<td><?php echo $ledger['dateledger']  ?></td>
								<td><?php echo '<span class="ml-2 mr-2">'.$ledger['jins'] .'</span>'. $ledger['nar'] .'<span class="ml-2 mr-2">'. $ledger['marfat'] .'</span>'. $ledger['marka'] ;if($ledger['amountnag'] !=0){  echo $ledger['amountnag'] .'X' .$ledger['ratesale'];}  ?>
								</td>
								<td><?php echo number_format($balcur) ?></td>
							</tr>

							<?php 
						$nugt +=	$ledger['amountnag'];
						$drt +=	$balcur;

								}}?>
							<tr>
								<td colspan='2'>کل نگ رقم</td>
								<td><?php echo $nugt; ?></td>
								<td><?php echo  number_format($drt + $pramodr); ?></td>

							</tr>
						</table>

					</div>
				</div>

				<div class="row urdu">
					<div class="col-12">
						<table class='table table-bordered'>
							<tr>
								<td>کل رقم</td>
								<td><?php  $st =($crt +$pramocr) + ($drt + $pramodr); echo number_format(abs($st));  if($st < 0 ){echo 'جمع';}else{echo 'بنام';}?>
								</td>
							</tr>
						</table>
					</div>
				</div>
			</div>



			<?php }
				?>
			<p class="urdu" style="font-size: 12px;page-break-after: always;text-align:center;">Usoft<a
					href="https://usoftland.com/" class="text-dark" target="_blank"> سافٹ
					وئیر کیلے رابطہ کریں
					03052653560</a></p>


		</div>
	</div>
	</div>


</body>

</html>