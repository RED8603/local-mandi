<!-- <h1></h1> -->
<?php //error_reporting(0); ?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../css/bootstrap.min.css">
	<!-- <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css"> -->

	<link rel="stylesheet" href="print.css">
	<title>usoft</title>
	<style media="screen">
	</style>
</head>

<body dir="rtl">
	<?php
  require_once '../include/database.php';

  if (isset($_GET['btn_cash'])) {

    $date = $_GET['date'];

    ?>
	<div class="page" style="width:907px;">
		<h1 class="urdu text-center"> رو‍‍‍‍‍‍‍‍‍‍‍زنامچہ ---- <?php echo $date  ?></h1>
		<span> </span>
		<span class="text-left"> <?php echo date("m-d-y")  ?> </span>

		<div class="row ">
			<div class="col-6 pl-0">
				<table id="customers" style=";">
					<tr>
						<th class="urdu" style="">تفصیل پارٹی</th>
						<tH class="urdu">جمع</th>
					</tr>
					<tr>
						<th class="urdu">سابقہ کیش</th>
						<th>
							<?php
                  $prev_date =  date('Y-m-d', strtotime('-1 day', strtotime($date)));
                  $p4002 = "SELECT 	* FROM sale_party  where  cus_id='4002' ";
                  $sel4002 = mysqli_query($con, $p4002);
                  $row4002 = mysqli_fetch_assoc($sel4002);
                   $pre4002  = ($row4002['curancy_type'] - $row4002['op_amount']);
                   $pro_selecrpre ="SELECT 	partycode,sum(-cradits) AS sale FROM  ledgers  WHERE dateledger<='$prev_date' and partycode IN (SELECT cus_id FROM sale_party where status!='SALE' and cus_id!='4002') group by partycode  ";
                   $selectcrpre = mysqli_query($con, $pro_selecrpre);
                   $sumcrpre=0;
                   while ($row_partypre = mysqli_fetch_assoc($selectcrpre)) {
                     $row_partypre['partycode'];
                      $varcrpre = $row_partypre['sale'] ;
                    if ($varcrpre > 0 ) {
                      $varcrpre . "</br>";
                      $row_partypre['partycode'];
                          $sumcrpre+=$varcrpre . "</br>";
                    }

                     }
                    $query_pr = "SELECT SUM(amo_cr) FROM rec_agari    WHERE   date_cr<='$prev_date'   ";
                    $resultpr= mysqli_query($con,$query_pr) or die(mysqli_error($con));
                    $row_wasolipr= mysqli_fetch_assoc($resultpr);
                    $wasolipr =$row_wasolipr['SUM(amo_cr)'];
                     $wasolipr . "</br>";
                    $pre4002 . "</br>";
                    $sumcrpre . "</br>";

                    $crpr =$sumcrpre  + $wasolipr   + ($pre4002);
                       ?>
							<!-- for cradit -->


							<?php
                  $proledgeragrai = "SELECT 	SUM(debitsss) AS aggrai FROM  ledgers   WHERE dateledger<='$prev_date' and   partycode!='4002'  and 	typedata='sale-cus'   ";
                  $selectledgeragrai = mysqli_query($con, $proledgeragrai);
                  $rowledgeragrai = mysqli_fetch_assoc($selectledgeragrai);

                  // -----------for customer khared bil agrai
                   $prosalemale = "SELECT  SUM(debitsss) AS aggraimalesale FROM  ledgers
                    WHERE dateledger <='$prev_date' and   typedata='salecus2' and   partycode!='4002' ";
                  $selmalesale = mysqli_query($con, $prosalemale);
                  $rowmalesale = mysqli_fetch_assoc($selmalesale);
                  $sumagari=  $rowledgeragrai['aggrai'] +  $rowmalesale['aggraimalesale']  ;

                  // for customer 2
                  $pro_selepartypre = "SELECT partycode,sum(debitsss) AS saledr FROM ledgers WHERE dateledger<='$prev_date' and partycode IN (SELECT cus_id FROM sale_party where status!='SALE' and cus_id!='4002') group by  partycode";
                  $select_partypr = mysqli_query($con, $pro_selepartypre);
                  $sumdrpr=0;
                  while ($row_partypr = mysqli_fetch_assoc($select_partypr)) {
                    $idddr=+$row_partypr['partycode'] . "</br>";
                    $varamountdrpr= $row_partypr['saledr'] ;
                    if ($varamountdrpr > 0) {
                      $row_partypr['partycode'];
                       $varamountdrpr ."</br>" ;
                        $sumdrpr+=$varamountdrpr;
                    }    // code...
                  }
                  $totalpr= $sumagari + $sumdrpr ."</br>";
                ?>
							<?php

                // echo  abs($pamo = $crpr  +  $totalpr);
                echo  $pamo = $crpr  -  $totalpr  ;
                     ?>

						</th>
					</tr>
					<?php
              $pro_selecr ="SELECT 	partycode,sum(cradits) AS sale FROM  ledgers  WHERE dateledger='$date' and partycode IN (SELECT cus_id FROM sale_party where status!='SALE' and cus_id!='4002') group by partycode ";
              $selectcr = mysqli_query($con, $pro_selecr);
              $sumcr=0;
              while ($row_party = mysqli_fetch_assoc($selectcr)) {
                $row_party['partycode'];
                $varcr= $row_party['sale'] ;
                if ($varcr < 0) {
                  ?>
					<tr>
						<td class="urdu">
							<?php
                  $idcr=$row_party['partycode'];
                    $urdunamecr="SELECT * FROM sale_party where  cus_id='$idcr'";
                    $selurname = mysqli_query($con, $urdunamecr);
                    $rowcr = mysqli_fetch_assoc($selurname);
                  echo  $rowcr['cus_uname'];

                     ?> </td>
						<td dir="ltr"><?php echo abs($varcr) ."</br>" ;
                      $sumcr+=-$varcr; ?></td>
					</tr>

					<?php
                }    // code...
              } ?>
					<tr>
						<!-- its not add in sum -->
						<td class="urdu">نقدی کھاتہ</td>
						<td style='color:red'> <?php
                $salenaqdi = "SELECT 	SUM(saleamount) AS salenaqdi FROM  stock_out  WHERE s_outdate='$date' and pname='4002' ";
                $selectnaqdi = mysqli_query($con, $salenaqdi);
                $rownaqdi = mysqli_fetch_assoc($selectnaqdi);
                $qulednaqdi = "SELECT *,SUM(cradits) as naq4002 FROM ledgers WHERE  	partycode='4002' and 	dateledger ='$date'  and typedata='salebill'  ";
                $resnaqdi= mysqli_query($con,$qulednaqdi) or die(mysqli_error($con));
                $row_naqdi= mysqli_fetch_assoc($resnaqdi);

                echo $rownaqdi['salenaqdi']  ; ?></td>
						<!-- its not add in sum -->
					</tr>
					<tr>

						<td class="urdu">وصولی</td>

						<td dir="ltr"><?php
                $query_nagdiwasoli = "SELECT SUM(amo_cr) FROM rec_agari    WHERE   date_cr='$date'   ";

                $resultwasoi= mysqli_query($con,$query_nagdiwasoli) or die(mysqli_error($con));

                $row_wasoli= mysqli_fetch_assoc($resultwasoi);

                echo   $wasoli = $row_wasoli['SUM(amo_cr)'] ."</br>";
                  $sumcr ."</br>";
                  -$pamo ."</br>";
                  $wasoli ."</br>";
              $cr  = $sumcr + ($pamo) + $wasoli ;
              ?>
						</td>

					</tr>
				</table>

			</div>
			<div class="col-6 pr-0">
				<table id="customers" style="">
					<tr>
						<th class="urdu" style="">تفصیل پارٹی</th>
						<th class="urdu">بنام </th>
					</tr>
					<tr>
						<td class="urdu" dir="rtl">اگراھي</td>

						<td>
							<?php
            $proledgeragrai = "SELECT 	SUM(debitsss  + cradits) AS aggrai FROM  ledgers   WHERE dateledger ='$date' and   partycode!='4002'  and 	typedata='sale-cus'   ";
            $selectledgeragrai = mysqli_query($con, $proledgeragrai);
            $rowledgeragrai = mysqli_fetch_assoc($selectledgeragrai);
            // -----------for customer khared bil agrai
             $prosalemale = "SELECT  SUM(debitsss  + cradits) AS aggraimalesale FROM  ledgers
              WHERE dateledger ='$date' and   typedata='salecus2' and   partycode!='4002' ";
            $selmalesale = mysqli_query($con, $prosalemale);
            $rowmalesale = mysqli_fetch_assoc($selmalesale);
            // -----------
            echo   $sumagri=  $rowledgeragrai['aggrai'] +   $rowmalesale['aggraimalesale']  ;
            // -----------
            ?>
						</td>
						<?php
              $pro_seleparty = "SELECT partycode,sum(debitsss + cradits) AS saledr FROM ledgers WHERE dateledger='$date' and partycode IN (SELECT cus_id FROM sale_party where status!='SALE' and cus_id!='4002') group by partycode order by inv DESC";
              $select_party = mysqli_query($con, $pro_seleparty);
              $sumdr=0;
              while ($row_party = mysqli_fetch_assoc($select_party)) {
                $idddr=+$row_party['partycode'] . "</br>";
                $varamountdr= $row_party['saledr'] ;
                if ($varamountdr > 0) {
                  ?>
					<tr>
						<td class="urdu"> <?php  $row_party['partycode'];

                    $iddr=$row_party['partycode'];
                       $urdunamedr="SELECT * FROM sale_party where  cus_id='$iddr'";
                      $seldrname = mysqli_query($con, $urdunamedr);
                      $rowdr = mysqli_fetch_assoc($seldrname);
                    echo  $rowdr['cus_uname'];

                       ?> </td>
						</td>
						<td dir="ltr"><?php echo abs($varamountdr) ;  $sumdr+=$varamountdr; ?></td>
					</tr>
					<?php  }    // code...
              } ?>
				</table>

			</div>

		</div>
		<div class="row">
			<div class="col-6 pl-0">
				<table id="customers">
					<tr>
						<td class="urdu">کل رقم</td>
						<td dir="ltr"> <?php


                echo $cr ; ?> </td>
					</tr>

				</table>
			</div>
			<div class="col-6 pr-0">
				<table id="customers">
					<tr>
						<td class="urdu">کل رقم</td>
						<td> <?php echo  $totalsum= $sumdr + $sumagri ;?> </td>
					</tr>
				</table>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<table id="customers">
					<tr>
						<td class="urdu" colspan="2">
							موجودہ کیش

						</td>
						<td class="urdu pt-4" colspan="4">

							<?php
                    $dailybook= $cr  - $totalsum;
                  if ($dailybook   < 0 ) {
                    echo '<sup class="urdu">(    جمع   ) </sup> ' . abs($dailybook);
                  }
                  else{
                    echo ' <sup class="urdu">(  بنام   ) </sup> ' . abs($dailybook)  ;
                  }

                  ?>

						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
	<?php } ?>
</body>

</html>