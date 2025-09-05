<!-- <h1></h1> -->
<?php   require_once '../include/database.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../css/bootstrap.min.css">
	<link rel="stylesheet" href="print.css">
	<title><?php echo $tital.date('Y-m-d'); ?></title>
</head>

<body dir="rtl">
	<?php
if (isset($_POST['checkbox'])) {
      $selectedRows = $_POST['checkbox']; // Array of checkbox values
	 foreach ($selectedRows as $row) {
				 $update_query = "UPDATE stockin SET b_print =b_print + 1 WHERE code_inv = '$row'";
        mysqli_query($con, $update_query) or die(mysqli_error($con));
			}
  
    // Create placeholders for each value
    $placeholders = "'" . implode("','", $selectedRows) . "'";

    // Construct the query
    $select_purchers = "SELECT * FROM stockin WHERE code_inv IN ($placeholders) order by  code_inv asc";
  

	
							}elseif (isset($_POST['save_product'])) {

      $date1 = $_POST['date1'];

      $date2 = $_POST['date2'];

      $sr_no = $_POST['code_prod'];
      $veh = $_POST['veh'];
      $marfat = $_POST['marftcode'];
      // $avgam = $_POST['avgdet'];

      // $select_customer="SELECT * FROM sale_customer WHERE  inv_customer ='$sr_no'";

      // $result2 = mysqli_query($con,$select_customer) or die(mysqli_error($con));
      if ($sr_no =='' and  $marfat =='' and $veh == 'all') {
        $select_purchers ="SELECT * FROM stockin WHERE stockdate >= '$date1' AND stockdate <= '$date2' and party_code!='4011' and pending=''   order by  code_inv asc ";
      }elseif ($sr_no =='' and  $marfat =='' ) {
        $select_purchers ="SELECT * FROM stockin WHERE   vehical='$veh' and stockdate >= '$date1' AND stockdate <= '$date2' and party_code!='4011' and pending=''   order by  code_inv asc ";
      }elseif($marfat =='' and $veh == 'all'){
        $select_purchers ="SELECT * FROM stockin WHERE stockdate >= '$date1' AND stockdate <= '$date2 ' and party_code!='4011'
         and  party_code='$sr_no' and pending=''   order by  code_inv asc";
      }elseif($marfat =='' ){
        $select_purchers ="SELECT * FROM stockin WHERE  stockdate >= '$date1' AND  stockdate <= '$date2' and  party_code='$sr_no' and vehical='$veh'  order by  code_inv asc ";
      }else{
        $select_purchers ="SELECT * FROM stockin WHERE stockdate >= '$date1' AND stockdate <= '$date2' and 	mname='$marfat' and party_code='$sr_no' and vehical='$veh'  order by  code_inv asc ";
      }
					
							}

     	 $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

      while ($row1 = mysqli_fetch_assoc($result1)) { 

        ?>
	<div class="page" style="width:640px;margin-right:150px !important;">
		<div class="row">
			<div style='height:250px;'>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<span class="urdu " style="font-size:22px;font-weight:bold;float:right;"> تاریخ<b>
						:</b><?php echo  $row1['stockdate'] ; ?></span>
				<span class="urdu  float-end" style="font-size:30px"> بل نمبر :<b>
					</b><?php echo $pinv = $row1['code_inv'] ; ?></span>

			</div>
			<div class="col-3">
				<!-- <p class="urdu " style="text-align:right;"> <b style="font-size:20px;"> ٹوٹل نگ
					</b>:<?php //echo $row1['nag_party'] ; ?> </p> -->

				<p class="urdu" style="text-align:right;"> <b style="font-size:25px;font-weight:bold;"> گاڑی
						نمبر:</b><?php echo $row1['vehical'] ; ?> </p>
			</div>
			<div class="col-6 urdu ">

				<b>
					<span style="font-size:35px;float:right;">محترمی جناب:</span>
					<b>
						<u><span class="urdu" style="font-size:27px;float:right;"> <?php   $name =  $row1['party_code'];
        $pro_name ="SELECT * FROM sale_party WHERE cus_id='$name' ";
        $selecname = mysqli_query($con, $pro_name);
        $proname = mysqli_fetch_assoc($selecname);
        echo $proname['cus_uname'];   ?> </span></u></b>
					<u> <span style="font-size:27px;float:right">،<?php

          echo $row1['mname'];
          ?> </span></u>
					<!-- <span class="urdu" style="float:left"> <b style="font-size:20px;">ٹریڈ
							مارکہ</b>:<?php //echo $row1['marka'] ; ?></span> -->

				</b>
			</div>

			<div class="col-3">
				<p class="urdu " style="text-align:left;"> <b style="font-size:22px;"> ٹوٹل نگ
					</b>:<?php echo $row1['nag_party'] ; ?> </p>


			</div>
		</div>



		<div class="row " style="">

			<div class="col-7 pr-5 pb-0">
				<table id="customers">
					<tr>
						<th style="padding:0px;font-size:22px;font-weight:bold;" class="urdu"> نگ</th>
						<th style="padding:0px;font-size:22px;font-weight:bold;" class="urdu"> جنس</th>
						<!-- <th style="padding:0px;font-size:22px;font-weight:bold;" class="urdu"> پیکنگ</th> -->

						<th style="padding:0px;font-size:22px;font-weight:bold;" class="urdu"> ریٹ</th>
						<th style="padding:0px;font-size:22px;font-weight:bold;" class="urdu"> رقم</th>

					</tr>
					<?php
                  $id = $row1['code_inv'];

                  $sr_sale = 1 ;
                  $t = 0 ;
                  $nagsum = 0;
                  $sql="select * from stock_out where (purch_inv='$id' )";
                  $res=mysqli_query($con,$sql);
                  if (mysqli_num_rows($res) > 0) {
                    // output data of each row
                    $row = mysqli_fetch_assoc($res);
                    //echo  $row['cus_id'];
                    if ($id==$row['purch_inv'])
                    {
                      $select_sale ="SELECT *, SUM(sale_nug) AS sale_nug, IF(diff_kata = 0, rateee, diff_kata) AS res FROM stock_out WHERE purch_inv = $id GROUP BY res ORDER BY CAST(res AS UNSIGNED) DESC;
 ";
                      $sale = mysqli_query($con,$select_sale) or die(mysqli_error($con));

                    }
                  }else{
                    $select_sale ="SELECT * FROM stockout_details WHERE  inv=$id ORDER by rateee desc ";
                    $sale = mysqli_query($con,$select_sale) or die(mysqli_error($con));

                  }
                  while($row_name = mysqli_fetch_assoc($sale)){
                    ?>
					<?php if (isset($_GET['det'])) {
                      $_GET['det'] ;
                    }
                    ?>


					<tr class="">

						<td style="padding:0px;border:none;"> <b style="font-size:18px;padding:0px;">
								<?php  echo   $nag = $row_name['sale_nug']  ?></b> </td>
						<td class="urdu" style="font-size:18px;padding:0px;border:none;"><b>
								<?php  echo  $row_name['ujins']  ?> </b></td>
						<!-- <td class="urdu" style="font-size:18px;padding:0px;border:none;">
							<b><?php  //echo  $row_name['laagana']; ?> </b>
						</td> -->



						<td style="padding:0px;border:none;"> <b style="font-size:18px;padding:0px;"> <?php
                    if ($row_name['diff_kata'] == 0 ) {
                      echo $rate = $row_name['rateee'];
                    }else {
                                  echo $rate =$row_name['diff_kata'];
                    }

                      ?> </b></td>
						<td style="padding:0px;border-bottom:none;border-right:none;border-top:none;"> <b
								style="font-size:18px;padding:0px;"><?php  echo    $t_amount = $rate * $nag ; ?></b>
						</td>

					</tr>

					<?php  $sr_sale++;

                  $nagsum  += $row_name['sale_nug'] ;
                  $t  +=  $t_amount;
                } ?>
					<?php


                ?>

					<tr style='background:rgb(244 227 161);'>
						<td> <b style="font-size:18px;"><?php  echo $nagsum ?></b> </td>

						<td colspan="2"></td>
						<td> <b style="font-size:18px;"> <?php  echo round($t)  ?></b> </td>
					</tr>

				</table>
			</div>
			<div class="col-5 pl-0 ">
				<table id="customers">
					<tr>
						<th class="urdu" colspan="2" style="font-weight:bold;padding:10px 20px ; "> تفصیل خرچہ</th>
					</tr>
					<?php
                        $selectexp ="SELECT * FROM exp WHERE  purid='$pinv'  ";
                        $resultexp = mysqli_query($con,$selectexp) or die(mysqli_error($con));
                        $rowexp = mysqli_fetch_assoc($resultexp); ?>
					<tr>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">
								کمیشن </td>
						</b>
						<td> <b style="font-size:20px;padding:0px"> <?php echo $a= $rowexp['cams1'] ; ?></b></td>
					</tr>

					<tr>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">
								کرایہ </td>
						</b>
						<td> <b style="font-size:20px;padding:0px"><?php echo  $c =$rowexp['karya1'] ; ?> </b> </td>
					</tr>
					<tr style='display:none;'>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">باردانہ</td>
						</b>

						<td> <b style="font-size:20px;"> <?php echo $bardana1 =$rowexp['bardana1'] ; ?></b></td>

					</tr>




					<tr style='display:none;'>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">
								خرچہ </td>
						</b>
						<td> <b style="font-size:20px;padding:0px"><?php echo  $e =$rowexp['mazda'] ; ?> </b> </td>
					</tr>

					<tr>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">مزدوری</td>
						</b>

						<td> <b style="font-size:20px;"> <?php echo $b =$rowexp['mzdori1'] ; ?></b></td>

					</tr>
					<tr>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">مارکیٹ فیس</td>
						</b>

						<td style="font-size:20px;"> <b> <?php echo $g =$rowexp['market1'] ; ?></b></td>

					</tr>
					<tr>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">منشیانہ</td>
						</b>
						<td> <b style="font-size:20px;"><?php echo $f = $rowexp['munshi1'] ; ?></b> </td>

					</tr>


					<tr style="display:none;">
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;"> بل نقدادایگی</td>
						</b>
						<td> <b style="font-size:20px;"><?php echo $i = $rowexp['naqadamo'] ; ?></b> </td>

					</tr>



					<tr>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">سٹور کرایہ</td>
						</b>

						<td style="font-size:20px;"> <b> <?php echo $h =$rowexp['storeamount'] ; ?></b></td>

					</tr>
					<tr>
						<b>
							<td class="urdu" style="font-size:18px;font-weight:bold;">
								مزدا کرایہ </td>
						</b>
						<td> <b style="font-size:20px;padding:0px"><?php echo  $d =$rowexp['lcal'] ; ?> </b> </td>
					</tr>

					<tr>
						<th class="urdu" style="font-size:18px;font-weight:bold;"> کل خرچہ </th>

						<td> <b style="font-size:20px;">
								<?php echo $texp = $a + $b +  $c + $d + $e  + $f + $g + $h + $i + $bardana1;; ?>
							</b> </td>
					</tr>
					<tr>
						<th colspan="2" style="padding-top:130px;text-align:right;border:none;" class="urdu"></th>
					</tr>
					<tr>
						<th class="urdu" style="font-size:30px;font-weight:bold;">خام رقم </th>
						<td style="font-size:30px;"> <b> <?php

                                  $khamrqm = $t;
                                  echo  round($khamrqm)
                                  ?></b></td>
					</tr>
					<tr>
						<th class="urdu" style="font-size:30px;font-weight:bold;"> کل خرچہ </th>
						<td style="font-size:30px;"> <b> <?php 
                                  echo round($texp)  ?></b></td>
					</tr>
					<!-- <tr>
                                <th class="urdu" style="font-size:20px;">  نقدادایگی    </th>
                                <td><?php //echo $row1['amount_purchesser'] ; ?></td>

                              </tr> -->
					<tr>
						<th class="urdu" style="font-size:30px;background-color:lightgray;font-weight:bold;"> صافی رقم
						</th>
						<td style="font-size:30px;background-color:lightgray;"> <b>
								<?php echo $gtamo =round($khamrqm - $texp) ; ?> </b></td>

					</tr>

				</table>
				<!-- <p style='text-align:center;font-size:45px;margin-top:10px;' class='urdu'>کل جمع رقم :
					<span><?php //echo $gtamo ; ?></span>
				</p> -->
			</div>
			<h6 class='urdu' style='font-size:17px;float:right;font-weight:bold;'>سافٹ وئیر کیلے رابطہ
				کریں|usoft:03052653560</h6>
		</div>
	</div>
	<!-- <footer style="page-break-after:always;"> </footer> -->

	<?php } ?>
	<script>
	myFunction();

	function myFunction() {
		window.print();
	}
	</script>
</body>

</html>