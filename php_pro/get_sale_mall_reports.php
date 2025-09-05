<?php
require_once '../include/database.php';
if (isset($_POST['parchi'])) {
  ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="print.css">
	<title>Usoftland</title>
</head>

<body>
	<div class="page2">
		<div class="purchi_bill" dir="rtl" style="width:290px;">
			<?php   
					 if (!empty($_POST['checkbox'])) {
        $selectedRows = $_POST['checkbox'];

       foreach ($selectedRows as $row) {
     
        

          ?>

			<h4 class="urdu"
				style="text-align:center;padding:0px;margin:0px;font-size:28px;border:5px solid black;border-style:dashed;"><?php

        echo $tital; ?>
				<span style='font-size:15px !important;'>(<?php echo $ad; ?>)</span>
				<p style='font-size:15px !important;margin:0px;'><?php echo $ow1; ?></p>
				<p style='font-size:15px !important;margin:0px;'><?php echo $p1 ."،". $p2; ?></p>
				<p style='font-size:15px !important;margin:0px;'><?php echo $ow2 .",". $p3; ?></p>
				<p style='font-size:15px !important;margin:0px;'><?php echo $ow3 .",". $p4; ?></p>

			</h4>

			<table id="customers" class="parchi_print">
				<tr>
					<th class="" colspan="6"> <span class="urdu pl-5" style="font-size:16px;"><?php
            $name = $row;
            $query_name = "SELECT * FROM sale_party WHERE cus_id ='$name'  ";
            $fetchname = mysqli_query($con , $query_name);
            $rowname= mysqli_fetch_assoc($fetchname);
            echo  $rowname['cus_uname'];
            ?> </span> <span style="float:left;margin-top:12px;font-size:16px;"><?php
            $datetoday =$row1['s_outdate'] ;;
           $date=date_create("$datetoday");
           echo date_format($date,"d-m-Y");
            ?></span> </th>

				</tr>
				<tr>
					<th class="urdu" style="font-size:16px;">#Sr</th>
					<th class="urdu" style="font-size:16px;">مارکہ</th>
					<th class="urdu" style="font-size:16px;">جنس</th>
					<th class="urdu" style="font-size:16px;">نگ</th>

					<th class="urdu" style="font-size:16px;">ریٹ</th>

					<th class="urdu" style="font-size:16px;">رقم</th>

				</tr>

				<?php



          $pur = 1 ;

          $t_nag  = 0 ;

          $t_bal = 0 ;
          $date1 =$_POST['date1'] ;

          $datetoday =$_POST['date2'] ;

     $query_purchi = "SELECT * FROM stock_out WHERE pname ='$row'  and s_outdate>='$date1' and  s_outdate<='$datetoday'";

          $fetch = mysqli_query($con , $query_purchi);

          while($row2= mysqli_fetch_assoc($fetch)){

            ?>

				<tr>

					<td> <?php echo $pur; ?> </td>

					<td> <?php

              $purchid=$row2['purch_inv'];
              $query_id = "SELECT * FROM stockin WHERE code_inv='$purchid'  ";

              $fetchid = mysqli_query($con , $query_id);
              $rowmarka= mysqli_fetch_assoc($fetchid);
              echo  $rowmarka['marka'];
              ?> </td>



					<td class="urdu" style="font-size:20px;"><?php echo $row2['ujins']; ?> </td>



					<td> <?php echo $row2['sale_nug']; ?> </td>



					<td> <?php echo $row2['rateee'] + $row2['laagana'] ; ?> </td>

					<td> <?php echo  $row2['sale_nug'] * ( $row2['rateee'] + $row2['laagana']) ;  ?> </td>



				</tr>

				<?php

            $t_nag+= $row2['sale_nug'] ;

            $t_bal+= $row2['sale_nug'] * ($row2['rateee'] + $row2['laagana']) ;



            $pur++ ;

          }; ?>

				<tr>

					<td colspan="3" class="urdu" style="font-size:18px;"> کل نگ</td>

					<td> <?php echo $t_nag ?> </td>

					<td class="urdu" style="font-size:18px;">

						کل رقم</td>

					<td> <?php echo $t_bal; ?> </td>
				</tr>
				<tr>


					<td colspan="6" class="urdu" style="font-size:18px;">

						<a class="btn btn-primary"
							href="sms:<?php echo$phn;?>?body=تاریخ:<?php echo $datetoday ."%0D%0A". "کل بنام :".$t_bal ."%0D%0A". "مہر محمد شفیق چوہدری محمد شریف" .':ZST175B'?> ">Send
							SMS</a>


						کل رقم <span> <?php echo $t_bal; ?></span>
					</td>

				</tr>
				<tr>
					<th colspan="5" style='text-align:left;border:none !important'>سابقہ بنام </th>
					<th style='text-align:left;border:none !important;font-size:20px'><?php
            $pro_query = "SELECT * from sale_party WHERE cus_id ='$name' ";
            $select_pro = mysqli_query($con, $pro_query);
            $pro_row = mysqli_fetch_assoc($select_pro);
            $proledger= "SELECT sum(saleamount + debitsss + cradits) as ledger from ledgers WHERE partycode ='$name' and   dateledger < '$datetoday' ";
            $selectledg= mysqli_query($con, $proledger);
            $proled = mysqli_fetch_assoc($selectledg);
            if (!is_numeric($pro_row['curancy_type'])) {
              $deb = 0 ;
            }else{
              $deb =$pro_row['curancy_type'] ;
            }
            if (!is_numeric($pro_row['op_amount'])) {
              $cr =  0 ;
            }else{
              $cr = $pro_row['op_amount'] ;
            }
            if (!is_numeric($proled['ledger'])) {
              $le=0;
            }else{
               $le= $proled['ledger'] ;
             }
              $preamo =$deb - $cr +  $le ;
             $subamo =$preamo  ;
        if ($subamo <=0 ) {
        echo   $printamo = 0 ;
        }else{
          echo $printamo = $subamo;
        }        ?></th>
				</tr>
				<tr>
					<th colspan="5" style='text-align:left;border:none !important;'>وصولی </th>
					<th style='text-align:left;border:none !important;font-size:20px;'><?php
$pro_query = "SELECT * FROM rec_agari where  cus_cr='$name' and date_cr='$datetoday'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
echo  $wasoli =$pro_row['amo_cr'];
                     $endamo = $t_bal + $printamo -$wasoli ;
       ?></th>
				</tr>
				<?php $phn=$rowname['cus_phone']; ?>
				<tr>
					<th colspan="5" style='text-align:left;border:none !important'>کل بنام بقایا
						<a class="btn btn-primary"
							href="sms:<?php echo$phn;?>?body=تاریخ:<?php echo $datesms ."%0D%0A". "کل بنام :".$endamo ."%0D%0A". $tital . $P1 . $marka ;?> ">Send
							SMS</a>
					</th>
					<th style='text-align:left;border:none !important;font-size:20px;'><?php echo $endamo ;  ?></th>
				</tr>





			</table>

			<!-- <h1>==========</h1> -->

			<hr style="margin-top:10px;border:2px solid; ">
			<footer class="p-0 page-break-after:always;">
				<h6 class="mt-0" style="text-align:center;margin:0px;">Software By Usoft:(03052653560 ) </h6>
			</footer>
			<?php       }; ?>

		</div>

	</div>



</body>

</html>

<?php   }
} ;
if (isset($_POST['parchi_print'])) {
  $date1 = $_POST['date1'];
  $date2 = $_POST['date2'];
					

  ?>
<!-- <h1></h1> -->
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../css/bootstrap.min.css">
	<link rel="stylesheet" href="print.css">

	<title>Usoftland</title>
	<style media="screen">
	.wrapper {
		-webkit-column-count: 3;
		column-count: 3;
		column-gap: 0;
		width: 100vw;
	}

	.wrapper div {
		display: inline-block;
		width: 100%;
		vertical-align: top;
		padding: 10px;
	}
	</style>
</head>

<body>
	<div class="report-header" class="report-container">
		<button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */

  border: none;

  color: white;

  padding: 4px;

  text-align:center;

  font-size: 16px;

  margin: 4px 2px;
  cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
		<h4 class="urdu"
			style="text-align:center;padding:20px;margin:0px;font-size:55px;border:10px solid black;border-style:groove;">
			<?php echo $P1N; ?></h4>
		<h1 class="urdu "
			style='text-align:center;padding:15px;font-weight:bold;background-color:#8b6de5;color:white;margin:0px 35px;'>
			بنام اگراھی روزمرہ /<?php echo $date1; ?></h1>
	</div>
	<div class="wrapper" dir="rtl">
		<?php  
        $endamo = 0;
        $endnug = 0;

    	 if (!empty($_POST['checkbox'])) {
        $selectedRows = $_POST['checkbox'];

       foreach ($selectedRows as $row) {
          ?>
		<div class="item">

			<table id="customers">
				<tr>
					<th class="" colspan="6"> <span class="urdu pl-5" style="font-size:25px;"><?php
            $name =$row;
            $query_name = "SELECT * FROM sale_party WHERE cus_id ='$name'  ";
            $fetchname = mysqli_query($con , $query_name);
            $rowname= mysqli_fetch_assoc($fetchname);
            echo  $rowname['cus_uname'];
            ?> </span> <span style="float:left;margin-top:12px;font-size:16px;"><?php
            $datetoday =$_POST['date1'];
           $date=date_create("$datetoday");
           echo date_format($date,"d-m-Y");
            ?></span> </th>

				</tr>
				<tr>
					<th class="urdu " style="font-size:16px;">#Sr</th>
					<th class="urdu" style="font-size:16px;">مارکہ</th>
					<th class="urdu" style="font-size:16px;">جنس</th>
					<th class="urdu" style="font-size:16px;">نگ</th>
					<th class="urdu" style="font-size:16px;">ریٹ</th>
					<th class="urdu" style="font-size:16px;">رقم</th>
				</tr>

				<?php
          $pur = 1 ;
          $t_nag  = 0 ;
          $t_bal = 0 ;
          $name =$row ;
          $query_purchi = "SELECT * FROM stock_out WHERE pname='$name'  and s_outdate>='$datetoday'  and s_outdate <='$date2'    ";
          $fetch = mysqli_query($con , $query_purchi);
          while($row2= mysqli_fetch_assoc($fetch)){
            ?>
				<tr>
					<td> <?php echo $pur; ?> </td>
					<td><?php
              $purchid=$row2['purch_inv'];
              $query_id = "SELECT * FROM stockin WHERE code_inv='$purchid'  ";
              $fetchid = mysqli_query($con , $query_id);
              $rowmarka= mysqli_fetch_assoc($fetchid);
              echo  $rowmarka['marka'];
              ?> </td>
					<td class="urdu" style="font-size:25px;"><?php echo $row2['ujins']; ?> </td>
					<td> <?php echo $row2['sale_nug']; ?> </td>
					<td> <?php echo $row2['rateee'] + $row2['laagana'] ; ?> </td>
					<td style='font-size:25px;font-weight:bold;'>
						<?php echo  $row2['sale_nug'] * ( $row2['rateee'] + $row2['laagana']) ;  ?> </td>
				</tr>
				<?php
            $t_nag+= $row2['sale_nug'] ;
            $t_bal+= $row2['sale_nug'] * ($row2['rateee'] + $row2['laagana']) ;
            $pur++ ;
          }; ?>
				<tr>
					<td colspan="3" class="urdu" style="font-size:18px;"> کل نگ</td>
					<td> <?php echo $t_nag ?> </td>
					<td class="urdu" style="font-size:18px;"> کل رقم</td>
					<td style='font-size:25px;font-weight:bold;'> <?php echo $t_bal; ?> </td>
				</tr>
				<tr>
					<td colspan="6" class="urdu" style="font-size:18px;"> کل رقم <span> <?php echo $t_bal; ?></span>
					</td>
				</tr>
			</table>

			<!-- <h1>==========</h1> -->

			<!-- <hr style="margin-top:10px;border:2px solid "> -->

		</div>

		<?php    
      $endamo +=$t_bal;
      $endnug +=$t_nag;

    
    }; ?>

	</div>
	<footer class="p-0">
		<span>کل نگ</span>
		<span> <?php echo $endnug ;?></span>
		<span>کل رقم</span>
		<span> <?php echo $endamo ;?></span>
	</footer>
</body>

</html>

<?php   } }  ?>