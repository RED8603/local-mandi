<!-- previous date cash all details -->

<!-- <h1></h1> -->

<?php

  require_once '../include/database.php';

  // if (isset($_GET['btn_cash'])) {
  $date = $_GET['date'];


   $prev_date =  date('Y-m-d', strtotime('-1 day', strtotime($date)));


    ?>
<?php



            $t_amount = 0 ;

            $query_debit = "SELECT *,sum(amo_cr) as amo_cr FROM cradits  WHERE   date_cr <= '$prev_date' and amo_cr > 0 GROUP BY cus_cr";

            $result3= mysqli_query($con,$query_debit) or die(mysqli_error($con));

            while ($row_debitcr= mysqli_fetch_assoc($result3)) {

              ?>

<?php  $row_debitcr['cus_cr'] . "(<span class='urdu' style='font-size:20px'>". $row_debitcr['nar_cr']   . "</span>)"  ?>
</td>

<td dir="ltr">
	<?php


                  $t_cradit  = $row_debitcr['amo_cr'] ;  ?>



	<?php

              $t_amount += $t_cradit ;

            };
            ?>

	<?php
              $query_nagdiout = "SELECT *,SUM(saleamount) as outsale FROM stock_out WHERE  pname='4002' and s_outdate <='$prev_date'    ";

              $result_out= mysqli_query($con,$query_nagdiout) or die(mysqli_error($con));

              $row_naqdi_out= mysqli_fetch_assoc($result_out);

              $queryop = "SELECT *,SUM(curancy_type - op_amount ) as opsale FROM sale_party WHERE  	cus_id='4002'   ";

              $resultop= mysqli_query($con,$queryop) or die(mysqli_error($con));

              $row_op= mysqli_fetch_assoc($resultop);

              $qulednaqdi = "SELECT *,SUM(cradits) as naq4002 FROM ledgers WHERE  	partycode='4002' and 	dateledger <='$prev_date'  and typedata='salebill'  ";
              $resnaqdi= mysqli_query($con,$qulednaqdi) or die(mysqli_error($con));
              $row_naqdi= mysqli_fetch_assoc($resnaqdi);

                 $naqdi_sale= $row_naqdi_out['outsale'] + $row_op['opsale'] + $row_naqdi['naq4002'];
                  ?>
</td>
<tr>
	<!-- <td class="urdu">باردانہ</td> -->
</tr>
<tr>
	<?php
              $query_nagdiwasoli = "SELECT SUM(amo_cr) FROM rec_agari    WHERE   date_cr<='$prev_date'   ";

              $resultwasoi= mysqli_query($con,$query_nagdiwasoli) or die(mysqli_error($con));

              $row_wasoli= mysqli_fetch_assoc($resultwasoi);

                 $naqdi = $row_wasoli['SUM(amo_cr)']; ?>
	<?php

            $t_amount_debit = 0 ;

            $query_debit_cr = "SELECT *,sum(amo_dr) as amo_dr FROM debits  WHERE  date_dr<='$prev_date' group by cus_dr ";

            $result_dr= mysqli_query($con,$query_debit_cr) or die(mysqli_error($con));

            while ($row_debit_dr= mysqli_fetch_assoc($result_dr)) {

              ?>

	<?php
                  $row_debit_dr['name_dr'] . "(<span class='urdu' style='font-size:20px'>". $row_debit_dr['nar_dr']   . "</span>)"  ?>
	</td>

	<td dir="ltr"> <?php



                  $t_debit = $row_debit_dr['amo_dr']  ;  ?>


		<?php

              $t_amount_debit += $t_debit ;

            };



            ?>







		<?php   $cradit =  $t_amount + $naqdi + $naqdi_sale;

                 abs($cradit) ?>




	<td> <?php

              $debit  =  $t_amount_debit; ?> </td>



	<?php



                $am = $cradit  - $debit;

                if ($am   > 0 ) {

                   '<sup class="urdu">(    جمع   ) </sup> ' . $am;

                }

                else{

                   ' <sup class="urdu">(  بنام   ) </sup> ' . $am * -1 ;



                }

                ?>

	</th>



</tr>

</table>

</div>

</div>





</div>

<?php //} ?>

</body>

</html>



<!-- --------------------------------------------------curent date cash  -->

<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../css/bootstrap.min.css">
	<link rel="stylesheet" href="print.css">

	<title>Document</title>

	<style media="screen">

	</style>

</head>



<body dir="rtl" style='padding-top:12px;'>

	<?php

  require_once '../include/database.php';

   // if (isset($_GET['btn_cash'])) {



    $date = $_GET['date'];
     $next1 = date("Y-m-d", strtotime("$date +1 day"));
     $back1 = date("Y-m-d", strtotime("$date -1 day"));
     $next10 = date("Y-m-d", strtotime("$date +10 day"));
     $back10 = date("Y-m-d", strtotime("$date -10 day"));





    // $select_customer="SELECT * FROM stock_out WHERE  inv_customer ='$sr_no'";

    // $result2 = mysqli_query($con,$select_customer) or die(mysqli_error($con));





    ?>

	<div class="page p-2 " style="width:907px;margin:auto;border:1px solid;border-radius:10px;">
		<h4 class="urdu"
			style="text-align:center;padding:0px;margin:0px;font-size:55px;border:10px solid black;border-style:groove;">
			<?php echo $tital; ?>
		</h4>
		<br>
		<span class="urdu text-center">کیش بک</span>
		<span class="hidesate">
			<a style='text-decoration: none;' href="laber.php?date=<?php echo $next10; ?>" class="" type="button"
				name="button"><img width="50" height="50" src="../images/icon/10time.JPG" alt=""> </a>
			<a style='text-decoration: none;' href="laber.php?date=<?php echo $next1; ?>" class="" type="button"
				name="button"><img src="../images/icon/forword.JPG" alt=""> </a>
			<a style='text-decoration: none;' href="../index"><img src="../images/icon/home.JPG" alt=""></a>
			<a style='text-decoration: none;' href="laber.php?date=<?php echo $back1; ?>" class="" type="button"
				name="button"><img src="../images/icon/pre.JPG" alt=""> </a>
			<a style='text-decoration: none;' href="laber.php?date=<?php echo $back10; ?>"><img
					src="../images/icon/10time.JPG" width="50" height="50" alt=""> </a>
		</span>
		</h4>

		<span> </span>

		<span class="text-left">Today Date:<?php echo date("m-d-Y")  ?> </span>
		<span style="float:right">Cash Book Date:<?php echo $date  ?></span>
		<div class="row ">

			<div class="col-6 pl-0 ">

				<table id="customers">

					<tr>

						<th class="urdu " style="">تفصیل پارٹی</th>

						<td class="urdu">جمع</td>



					</tr>

					<tr>

						<td class="urdu">سابقہ کیش</td>

						<td dir="ltr">

							<?php

            echo     $p_bal =$am;
              //    if (  $am  > 0 ) {

              //  echo $am ;

            //  }else{

                // $query_cash = "SELECT * FROM sale_party  WHERE   cus_id='4002' ";
                //
                // $cash= mysqli_query($con,$query_cash) or die(mysqli_error($con));
                //
                // $row_cash= mysqli_fetch_assoc($cash) ;
                //
                // $am =   $row_cash['op_amount'] - $row_cash['curancy_type'] ;







                //
                // echo   abs($am)   ;
                //




              ; ?> </td>

					</tr>

					<?php



            $t_amount = 0 ;

            $query_debit = "SELECT *,sum(amo_cr) as amo_cr FROM cradits    WHERE   date_cr = '$date' and amo_cr > 0 GROUP BY cus_cr order by inv_cr desc";

            $result3= mysqli_query($con,$query_debit) or die(mysqli_error($con));

            while ($row_debitcr= mysqli_fetch_assoc($result3)) {
              $uname= $row_debitcr['cus_cr'];
              $fetch_ename ="SELECT * FROM sale_party   where cus_id='$uname'";
              $run_name  = mysqli_query($con,$fetch_ename);
              $row_name =mysqli_fetch_assoc($run_name);
                  $row_name['cus_uname'];
              ?>

					<tr>

						<td class='urdu' style='text-align:right;'>

							<?php
                   echo $row_debitcr['cus_cr'] . $row_name['cus_uname'] ."|". $row_debitcr['nar_cr']   ?>
						</td>

						<td dir="ltr">
							<?php
                  echo   $t_cradit  = $row_debitcr['amo_cr'] ;  ?>

						</td>



					</tr>

					<?php

              $t_amount += $t_cradit ;

            };



            ?>
					<tr>

						<td class="urdu">روکڑی نقدی کھاتہ</td>

						<td>
							<?php
                $queryopcurntdate = "SELECT *,SUM(curancy_type - op_amount ) as opsale FROM sale_party WHERE  	cus_id='4002'   ";

                $resultopdatecurnt= mysqli_query($con,$queryopcurntdate) or die(mysqli_error($con));

                $row_opdatecurnt= mysqli_fetch_assoc($resultopdatecurnt);
               $query_nagdiout = "SELECT *,SUM(saleamount) as outsale FROM stock_out WHERE  pname='4002'  AND s_outdate = '$date'  ";

              $result_out= mysqli_query($con,$query_nagdiout) or die(mysqli_error($con));
       
              $row_naqdi_out= mysqli_fetch_assoc($result_out);
              $qulednaqdi11 = "SELECT SUM(cradits) as naq4002 FROM ledgers WHERE  	partycode='4002' and 	dateledger='$date'  and typedata='salebill'";
              $resnaqdi11= mysqli_query($con,$qulednaqdi11) or die(mysqli_error($con));
              $row_naqdi11= mysqli_fetch_assoc($resnaqdi11);

              echo   $naqdi_sale= $row_naqdi_out['outsale']  + $row_naqdi11['naq4002'];
              ?></td>

					</tr>

					<tr>

						<td class="urdu">وصولی اگراھی</td>

						<td dir="ltr"><?php
              $query_nagdiwasoli = "SELECT SUM(amo_cr) FROM rec_agari    WHERE   date_cr='$date'   ";
              $resultwasoi= mysqli_query($con,$query_nagdiwasoli) or die(mysqli_error($con));
              $row_wasoli= mysqli_fetch_assoc($resultwasoi);
              echo   $naqdi = $row_wasoli['SUM(amo_cr)']; ?>
						</td>

					</tr>



				</table>



			</div>

			<div class="col-6 pr-0 ">

				<table id="customers" style="">

					<tr>



						<th class="urdu" style="">تفصیل پارٹی</th>

						<td class="urdu">بنام </td>

					</tr>

					<?php

            $t_amount_debit = 0 ;

  $query_debit_cr = "SELECT *,sum(amo_dr) as amo_dr FROM debits  WHERE  date_dr='$date' and amo_dr!=0 group by cus_dr order by inv_dr desc ";

            $result_dr= mysqli_query($con,$query_debit_cr) or die(mysqli_error($con));

            while ($row_debit_dr= mysqli_fetch_assoc($result_dr)) {
              $unamedr= $row_debit_dr['cus_dr'];
              $fetchdr ="SELECT * FROM sale_party   where cus_id='$unamedr'";
              $run_dr  = mysqli_query($con,$fetchdr);
              $row_dr =mysqli_fetch_assoc($run_dr);
              ?>

					<tr>

						<td class='urdu' style='text-align:right;'>

							<?php
                 echo $row_debit_dr['cus_dr'] .$row_dr['cus_uname'] ."|". $row_debit_dr['nar_dr'] ; ?>
						</td>

						<td dir="ltr"> <?php

                  echo

                  $t_debit = $row_debit_dr['amo_dr']  ;  ?>

						</td>



					</tr>

					<?php

              $t_amount_debit += $t_debit ;

            };
            ?>
				</table>



			</div>



		</div>

		<div class="row">

			<div class="col-6 pl-0 pt-1">

				<table id="customers">

					<tr>

						<td class="urdu">کل رقم</td>

						<td dir="ltr">

							<?php   $cradit = $p_bal + $t_amount + $naqdi + $naqdi_sale;

                echo abs($cradit) ?>

						</td>





					</tr>



				</table>

			</div>

			<div class="col-6 pr-0 pt-1">

				<table id="customers">

					<tr>



						<td class="urdu">کل رقم</td>



						<td> <?php echo

              $debit  =  $t_amount_debit; ?> </td>
					</tr>
				</table>

			</div>

		</div>

		<div class="row">

			<div class="col-12">

				<table id="customers">

					<tr class="">

						<th class="urdu pt-4" colspan="4">

							موجودہ کیش

							<?php



                $am = $cradit  - $debit;

                if ($am   > 0 ) {

                  echo '<sup class="urdu">(    جمع   ) </sup> ' . $am;

                }

                else{

                  echo ' <sup class="urdu">(  بنام   ) </sup> ' . $am * -1 ;



                }

                ?>

						</th>



					</tr>

				</table>

			</div>

		</div>





	</div>

	<?php //} ?>

</body>

</html>