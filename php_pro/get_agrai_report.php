<?php

if(isset($_POST['details'])){
//error_reporting(0);
require_once '../include/database.php';
?>

<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css"> -->


	<link rel="stylesheet" href="../php_pro/print.css">

	<title>usoftland اگراھی شیٹ</title>

	<style>
	td {
		padding: 0px;
	}

	@media print {
		@page {
			size: A4 portrait;
			margin: 10px 20px 0px 10px;
		}

		body {
			width: 210mm;
			height: 297mm;
			margin-top: 10px 10px 0px;
		}
	}
	</style>
</head>

<body dir="rtl" onload="OrderFunc()">

	<div class="pag" style="width:95%;">


		<button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */

    border: none;

    color: white;

    padding: 4px;

    text-align:center;

    font-size: 16px;

    margin: 4px 2px;
    cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
		<h4 class="urdu"
			style="text-align:center;padding:0px;margin:0px;font-size:55px;border:10px solid black;border-style:groove;"><?php
    

    echo $tital; ?></h4>
		<p style="text-align:center;padding:0px;margin:0px;font-size:25px;"> </p>
		<table id="customers" class="report-container">

			<thead class="report-header">

				<tr>

					<!-- //<th class="urdu" style="font-size: 15px;">Sr#</th> -->

					<th class="urdu" style="font-size:12px;font-weight:bold;"> نمبر</th>
					<th class="urdu" style="font-size:12px;font-weight:bold;">نام</th>

					<th class="urdu" style="font-size:12px;font-weight:bold;">سابقہ رقم</th>
					<th class="urdu" colspan="3" style="font-size:12px;font-weight:bold;">تفصیلات</th>
					<th class="urdu" style="font-size:12px;font-weight:bold;"> موجودہ بنام
					</th>
					<th colspan="" class="urdu" style="font-size:12px;font-weight:bold;">_______ بقایا</th>

				</tr>

			</thead>
			<span style="font-size:12px;"><?php
      $date = $_POST['date1'];
      echo $foDate = date("d-m-Y", strtotime($date));
      ?></span>
			<?php

      $city = $_POST['city'];
      $typeuser= $_POST['typeuser'];

      if ($city =="All") {
        $select_purchers ="SELECT  cus_add,cus_id, MAX(COALESCE(ledgers.bill,0)+ sale_party.curancy_type-sale_party.op_amount) AS result2
        FROM sale_party
        LEFT JOIN (SELECT partycode,SUM(saleamount + debitsss + cradits) AS bill   FROM ledgers
        GROUP BY partycode ) ledgers ON ledgers.partycode=sale_party.cus_id
        WHERE  sale_party.status='SALE'  GROUP BY cus_add ORDER BY cus_id ASC
        ";
        $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
      }else{

        $select_purchers ="SELECT * FROM sale_party WHERE STATUS='SALE'  and  cus_add='$city' GROUP BY cus_add   ORDER BY cus_id ASC ";

        $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

      }

      $sr = 1 ;

      $sub_total= 0 ;

      $cradit_total = 0 ;

      $debait_total = 0 ;
      $grandoldamo =  0 ;


      ?>


			<?php

      $grand_cum = 0 ;
      while($row_name = mysqli_fetch_assoc($result1) ){

        if ($city =="All") {
          $okagrai =$row_name['result2'];
        }else{
           $okagrai = 1;
        }
        if ($okagrai > 0) {

               $c_name= $row_name["cus_add"]
          ?>
			<tr>
				<th class='urdu' colspan="3" style="font-size:13px;font-weight:bold;"><?php echo  $c_name ?> </th>
			</tr>

			<tbody class='myul'>



				<?php

          $sum_by_city = 0 ;

          $select_amo ="SELECT  *,SUM(curancy_type - op_amount ) as opamocus FROM sale_party WHERE STATUS='SALE' AND cus_add='$c_name' and selectyearsuser='$typeuser' GROUP BY cus_id ORDER BY cus_id ASC ";
          $result_amo = mysqli_query($con,$select_amo) or die(mysqli_error($con));




          // $res = $ledgeramo + $nameopam;

          // $res = $row_bal['bill'];
          // $c_name = $row_name['cus_add'];

          // echo  array_unique($c_name);

          while($row_opamo= mysqli_fetch_assoc($result_amo)){
            $id_forsale = $row_opamo['cus_id'] ;
            $querforbal ="SELECT (debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$id_forsale' AND  dateledger<='$date'    ";
            $fetchbal = mysqli_query($con,$querforbal) or die(mysqli_error($con));
            $ledgeramo = 0 ;
            while ($row_bal= mysqli_fetch_assoc($fetchbal)) {
              // code...
              $ledgeramo +=$row_bal['bill'];
            }
            $ledgeramo ;
            if ($row_opamo['opamocus'] + $ledgeramo != 0   ) {
													   $queragrai ="SELECT dateledger, sum(cradits) AS agrai  FROM ledgers WHERE  partycode='$id_forsale' AND  dateledger<='$date'  and typedata='Agrai'  GROUP BY dateledger    ORDER BY  dateledger DESC LIMIT 1 ";
                $fetchagrai = mysqli_query($con,$queragrai) or die(mysqli_error($con));
                $row3= mysqli_fetch_assoc($fetchagrai);
                $row3['agrai'];
                $ledgeramo;
                $t_description;
                $agrai = $row3['agrai'];
              ?>

				<tr>
					<td style='font-weight:bold;color:red;text-align:right;'><?php echo  $id_forsale; ?></td>

					<td style='width:250px;'>
						<a style="font-weight:bold;float:right;" target='_blank'
							href="party.php?code=<?php  echo $row_opamo['cus_id'] ;  ?>">
							<span class="urdu" id='cus_name'
								style='float:right;font-size:15px;font-weight:bold;margin:0px;'>
								<?php  echo $name= $row_opamo['cus_uname'];?> </span>

							<br>


						</a>


						<a style='float:left;'>
							<span style='font-size:9px;float:right;'><?php echo  $row_opamo['cus_phone'];?>
							</span>
							<span style='float:left;'>
								<p style="font-size:9px;margin:0px;"><?php
							$formatted_cradit = date("d-m-Y", strtotime($row3["dateledger"]));
                if ($agrai != 0) {

                  echo    "("  . $formatted_cradit  . ")" ;
                }
                ?> </p>
								<p style="margin:0px;font-size:9px;"> <?php

                

                $agri = $row3['agrai'];
                echo    abs($agri);
                $cradit_total += $agri ;
                ?></p>
							</span>
						</a>



					</td>


					<td dir="ltr">
						<?php
                  $t_description = 0 ;
                  // $prev_date =  date('Y-m-d', strtotime('-1 day', strtotime($date)));

                  $select_des ="SELECT  dateledger,SUM(debitsss)  as debitsss FROM ledgers WHERE dateledger <='$date' and  partycode='$id_forsale'  GROUP BY partycode,dateledger    ORDER BY  dateledger DESC LIMIT 2 ";

                  $result2 = mysqli_query($con,$select_des) or die(mysqli_error($con));

                  while($row2 = mysqli_fetch_assoc($result2)){

                    $formattedDate = date("d-m-Y", strtotime($row2["dateledger"]));

                    ?>

						<div style="display: inline-block;">



							<span class="" style="margin:0px 0px 0px 0px;"><?php

                      $t_d = $row2['debitsss'] ;?>
							</span>

						</div>

						<?php

                  $t_description+= $t_d ;

                  //
                  // $t_description ;

                }

                $t_description ;

                ?>



						<?php echo   abs($ledgeramo +  $row_opamo['opamocus']  - $t_description  + $agrai) ; 
						$pamo =  $ledgeramo +  $row_opamo['opamocus']  - $t_description  + $agrai ; ?>
					</td>

					<td colspan="3">

						<?php

                $t_description = 0 ;
                // $prev_date =  date('Y-m-d', strtotime('-1 day', strtotime($date)));

                $select_des ="SELECT  dateledger,SUM(debitsss)  as debitsss FROM ledgers WHERE dateledger <='$date' and  partycode='$id_forsale' GROUP BY partycode,dateledger    ORDER BY  dateledger DESC LIMIT 2 ";

                $result2 = mysqli_query($con,$select_des) or die(mysqli_error($con));

                while($row2 = mysqli_fetch_assoc($result2)){

                  $formattedDate = date("d-m-Y", strtotime($row2["dateledger"]));
  $t_d = $row2['debitsss'] ;
		if($t_d !=0){
                  ?>
						<div style="display: inline-block;">

							<h6 class="" style="margin:0px 0px 0px 0px;font-size:10px;">(<?php echo $formattedDate ;

                    ?>)</h6>

							<span class="" style="margin:0px 0px 0px 0px;font-size:10px;">(<?php

                    
echo  $t_d 


                    ?>)</span>

						</div>

						<?php
}
                  $t_description+= $t_d ;

                  //
                  // $t_description ;

                }

                $t_description ;

                ?>

					</td>



					<td dir="ltr" class="urdu"> <span style="font-size:15px;font-weight:bold;">

							<?php

                // echo $t_description ;
                //   echo "<br /> ";
                // echo $sale_to ;
                // echo "<br />";
                // echo  $agri ;
                // echo "<br />";
                //   echo    $row_details['date_cr'];
                // break 1;

                // echo "<br />";
                echo  $tam = ($t_description - $agri + $pamo) ;
                ?> </span> </td>
					<!-- <script type="text/javascript">
                input[type="button"][value="0"] {
                visibility: hidden;
              }
            </script> -->

					<td style='width:80px;'><span style="visibility: hidden;">muhAmmad usman 67 </span></td>

				</tr>

				<?php

          $sum_by_city += $tam ;
          // echo "<br />";

          // function logoPath()
          // {
          //   global $logo_path;
          //   return $logo_path;
          // }
        }
      }
      ?>
			</tbody>
			<script type="text/javascript">
			// var something=<?php //echo json_encode($sum_by_city); ?>;
			// console.log(something);

			// var complex = <?php //echo json_encode($sum_by_city); ?>;
			// document.getElementById('cityval').innerHTML= complex;
			// console.log(complex);
			</script>

			<tr>

				<td colspan="6">

					Total amount

				</td>


				<td dir="ltr">

					<b> <span class="urdu " style="font-size:10px;font-weight:bold;">

							<?php
            echo $sum_by_city ;

            ?></span> </b>

				</td>



				<td></td>

			</tr>


			<?php




        $grand_cum +=$sum_by_city ;
      };
      // code...
    }



    ?>


			<tr>

				<td class="urdu" colspan="6"> کل ٹوٹل رقم </td>

				<!-- <td dir="ltr">
					<h3> <?php  // $cradit_total  ?></h3>
				</td> -->

				<td dir="ltr">
					<h3> <?php echo $grand_cum ?> </h3>
				</td>

				<td></td>


			</tr>
			<tr class="urdu" style="font-size:18px;">

				<td>سابقہ اگراھی </td>
				<td>
					<?php
        $sumamopre = 0 ;
        $preamo ="SELECT  *,SUM(curancy_type - op_amount) as opamocus FROM sale_party WHERE STATUS='SALE'  ";
        $respreamo = mysqli_query($con,$preamo) or die(mysqli_error($con));
        $rowpre= mysqli_fetch_assoc($respreamo);
        $balamo =$rowpre['opamocus'];
          $selamo="SELECT sum(debitsss + cradits) AS bill  FROM ledgers WHERE   dateledger<'$date'  and partycode IN (SELECT cus_id FROM sale_party  WHERE  STATUS='SALE')     ";
          $fetamo = mysqli_query($con,$selamo) or die(mysqli_error($con));
          $prebal= mysqli_fetch_assoc($fetamo);
            $ledgeramo =  $prebal['bill'];
          echo $sumamoexp = $ledgeramo  + $balamo;
         ?>
				</td>
				<td>وصولی</td>
				<td><?php
        $todaywasoli="SELECT sum(cradits) AS bill  FROM ledgers WHERE   dateledger='$date' and  partycode IN (SELECT cus_id FROM sale_party  WHERE  STATUS='SALE') ";
        $fettodaywasoli = mysqli_query($con,$todaywasoli) or die(mysqli_error($con));
        $rowwasoli= mysqli_fetch_assoc($fettodaywasoli);
        echo   $sumwaolis =$rowwasoli['bill'];
         ?>
				</td>
				<td>مال فروخت</td>
				<td><?php
      $todaysale="SELECT SUM(sale_nug * (rateee + laagana)) as bill FROM stock_out WHERE s_outdate = '$date' and pname!=4002 and pname!=4011 ";
      $fettoday = mysqli_query($con,$todaysale) or die(mysqli_error($con));
      $rowtoday= mysqli_fetch_assoc($fettoday);
      echo   $sumtodaymal = $rowtoday['bill'];
       ?></td>

				<td>موجودہ رقم </td>

				<td>
					<?php echo $sumamoexp + $sumtodaymal + $sumwaolis;    ?>
				</td>

			</tr>


			<?php  ?>
			<tfoot class="report-footer" style="margin:0px !important;">
				<tr style="margin:0px !important;">
					<td colspan='11' class="report-footer-cell" style="margin:0px !important;">
						<div class="footer-info" style="margin:0px !important;">
							<div class="" style="margin:0px !important;">
								<p class='urdu' style="margin:0px !important;font-size:8px;font-weight:bold;">سافٹ وئیر
									کیلے رابطہ کریں<a href="https://usoftland.com/" class="text-dark" target="_blank">
										:03052653560 </a>© 2020</p>

							</div>
						</div>
					</td>
				</tr>
			</tfoot>
		</table>



		<script type="text/javascript">
		// function OrderFunc() {
		// 	// Get all elements with the class "myul"
		// 	const tbodyList = document.querySelectorAll(".myul");

		// 	// Iterate over each "myul" element
		// 	tbodyList.forEach(tbody => {
		// 		// Get its items as an array
		// 		const trs = [...tbody.querySelectorAll("tr")];
		// 		// Sort the array based on the content of the second td
		// 		trs.sort((a, b) => {
		// 			const aText = a.querySelectorAll("td")[1].textContent;
		// 			const bText = b.querySelectorAll("td")[1].textContent;
		// 			return aText.localeCompare(bText);
		// 		});
		// 		// Move each of them to the end of the list; this
		// 		// puts them back in order
		// 		for (const tr of trs) {
		// 			tbody.appendChild(tr);
		// 		}
		// 	});
		// }

		function OrderFunc() {
			// Get all tbody elements with the class "myul"
			const tbodyList = document.querySelectorAll(".myul");

			tbodyList.forEach(tbody => {
				// Get all rows as an array
				const trs = [...tbody.querySelectorAll("tr")];

				// Sort based on the text inside the span with id="cus_name"
				trs.sort((a, b) => {
					const aText = a.querySelector("#cus_name")?.textContent.trim() || "";
					const bText = b.querySelector("#cus_name")?.textContent.trim() || "";
					return aText.localeCompare(bText, undefined, {
						sensitivity: 'base'
					});
				});

				// Append sorted rows back to the tbody
				trs.forEach(tr => tbody.appendChild(tr));
			});
		}
		</script>

</body>

</html>
<?php
}

if(isset($_POST['withdaily']))
{

?>

<?php //error_reporting(0); ?>

<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css"> -->


	<link rel="stylesheet" href="../php_pro/print.css">

	<title>usoft</title>

	<style media="screen">
	td {
		padding: 0px;
	}
	</style>
</head>

<body dir="rtl" onload="OrderFunc()">

	<div class="pag" style="width:907px;">


		<button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */

    border: none;

    color: white;

    padding: 4px;

    text-align:center;

    font-size: 16px;

    margin: 4px 2px;
    cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
		<h4 class="urdu"
			style="text-align:center;padding:0px;margin:0px;font-size:55px;border:10px solid black;border-style:groove;"><?php
    require_once '../include/database.php';

    echo $P1N; ?></h4>
		<p style="text-align:center;padding:0px;margin:0px;font-size:25px;"> </p>
		<table id="customers" class="report-container">

			<thead class="report-header">

				<tr>
					<!-- //<th class="urdu" style="font-size: 15px;">Sr#</th> -->
					<th class="urdu" style="font-size:18px;">نام</th>
					<th class="urdu" style="font-size:18px;">کسٹمر نمبر</th>
					<th class="">سابقہ بنام</th>
					<th class="">بنام</th>
					<th class="urdu" style="font-size:18px;">وصولی</th>
					<th class="urdu" style="font-size:18px;">موجودہ بیلنس
					</th>
					<th class="urdu" style="font-size:18px;">_______ بقایا</th>
				</tr>

			</thead>
			<span style="font-size:18px;"><?php
      $date = $_POST['date1'];
      echo $foDate = date("d-m-Y", strtotime($date));
      ?></span>
			<?php
      $city = $_POST['city'];
      $typeuser= $_POST['typeuser'];

      if ($city =="All") {
        $select_purchers ="SELECT  cus_add,cus_id, MAX(COALESCE(ledgers.bill,0)+ sale_party.curancy_type-sale_party.op_amount) AS result2
        FROM sale_party
        LEFT JOIN (SELECT partycode,SUM(saleamount + debitsss + cradits) AS bill   FROM ledgers
        GROUP BY partycode ) ledgers ON ledgers.partycode=sale_party.cus_id
        WHERE  sale_party.status='SALE'  GROUP BY cus_add ORDER BY cus_id ASC
        ";
        $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
      }else{

        $select_purchers ="SELECT * FROM sale_party WHERE STATUS='SALE'  and  cus_add='$city' GROUP BY cus_add   ORDER BY cus_id ASC ";

        $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

      }

      $sr = 1 ;



            $grand_sum_pre = 0 ;
            $grand_sum_cur = 0 ;
            $grand_sum_wasoli = 0 ;
            $grand_sum_current = 0 ;

      ?>


			<?php

      while($row_name = mysqli_fetch_assoc($result1) ){

        if ($city =="All") {
          $okagrai =$row_name['result2'];
        }else{
           $okagrai = 1;
        }

        // sum by city
        $sub_pre_amo = 0 ;
        $sub_currennt_amo = 0 ;
        $sub_wasoli_amo = 0 ;
        $sub_grant_amo = 0 ;


        if ($okagrai > 0) {

               $c_name= $row_name["cus_add"]
          ?>
			<tr>
				<th colspan="3" style="font-size:15px;"><?php echo  $c_name ?> </th>
			</tr>

			<tbody class='myul'>



				<?php

          $sum_by_city = 0 ;

          $select_amo ="SELECT  *,SUM(curancy_type - op_amount) as opamocus FROM sale_party WHERE STATUS='SALE' AND cus_add='$c_name' and selectyearsuser='$typeuser' GROUP BY cus_id ORDER BY cus_id ASC ";
          $result_amo = mysqli_query($con,$select_amo) or die(mysqli_error($con));

          while($row_opamo= mysqli_fetch_assoc($result_amo)){
            $id_forsale = $row_opamo['cus_id'] ;
            $querforbal ="SELECT (debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$id_forsale' AND  dateledger<='$date'    ";
            $fetchbal = mysqli_query($con,$querforbal) or die(mysqli_error($con));
            $ledgeramo = 0 ;
            while ($row_bal= mysqli_fetch_assoc($fetchbal)) {
              // code...
              $ledgeramo +=$row_bal['bill'];
            }
            $ledgeramo ;
            $select_des ="SELECT  SUM(debitsss+cradits)  as debitsss FROM ledgers WHERE dateledger < '$date' and  partycode='$id_forsale'  GROUP BY partycode   ";
                  $result2 = mysqli_query($con,$select_des) or die(mysqli_error($con));
                  $row2 = mysqli_fetch_assoc($result2);
                   $pamo = $row_opamo['opamocus'] + $row2['debitsss'];
                   $selbanam ="SELECT  SUM(debitsss)  as debitsss FROM ledgers WHERE dateledger ='$date' and  partycode='$id_forsale'  GROUP BY partycode   ";
                   $resbnam = mysqli_query($con,$selbanam) or die(mysqli_error($con));
                   $rowbnama = mysqli_fetch_assoc($resbnam);
                    $pamobnam =  $rowbnama['debitsss']   ;
                    $selwasoli ="SELECT  SUM(cradits)  as cradits FROM ledgers WHERE dateledger ='$date' and  partycode='$id_forsale'  GROUP BY partycode   ";
                    $reswasoli = mysqli_query($con,$selwasoli) or die(mysqli_error($con));
                    $rowwasoli = mysqli_fetch_assoc($reswasoli);
                     $wasoli =  $rowwasoli['cradits']   ;




            if ($pamo !=0 ||  $pamobnam !=0 ||  $wasoli != 0  ) {
              ?>

				<tr id='trow'>
					<td>
						<span class="urdu"
							style="float:right;font-size:20px;font-weight:bold;"><?php  echo $name= $row_opamo['cus_uname']  ;  ?></span>
						<span
							style="font-size:15px;float:left;margin-right:12px;"><?php echo  $row_opamo['cus_phone']  ?>
						</span>
					</td>
					<td style='font-weight:bold;color:red;text-align:right;'><?php echo  $id_forsale; ?></td>

					<td dir="ltr" id='preamo'>
						<?php
                echo   $pamo;
                $sub_pre_amo +=$pamo ;
                ?>
					</td>

					<td id='curramo'><?php

              echo   $pamobnam   ;
              $sub_currennt_amo +=$pamobnam ;

              ?>
					</td>

					<td dir="ltr" style="font-size:18px;" id='wasoli'>
						<?php
              echo   $wasoli  ;
              $sub_wasoli_amo += $wasoli;

              ?>
					</td>

					<td id='bnamamo'><?php echo   $tamosum =$pamo +  $pamobnam + $wasoli;
    $sub_grant_amo += $tamosum ; ?>
					</td>


					<td><span style="visibility: hidden;">muhAmmad usman 67 </span></td>

				</tr>

				<?php

          //$sum_by_city += $tam ;
          // echo "<br />";

          // function logoPath()
          // {
          //   global $logo_path;
          //   return $logo_path;
          // }
        // }
      }
    }
      ?>
			</tbody>
			<script type="text/javascript">
			// var something=<?php //echo json_encode($sum_by_city); ?>;
			// console.log(something);

			// var complex = <?php //echo json_encode($sum_by_city); ?>;
			// document.getElementById('cityval').innerHTML= complex;
			// console.log(complex);
			</script>

			<tr>

				<td colspan="2">

					Total amount

				</td>

				<td>
					<?php echo     $sub_pre_amo;
$grand_sum_pre +=$sub_pre_amo;
 ?>
				</td>
				<td>
					<?php echo   $sub_currennt_amo;
          $grand_sum_cur += $sub_currennt_amo;

             ?>
				</td>
				<td>
					<?php echo $sub_wasoli_amo ;
          $grand_sum_wasoli += $sub_wasoli_amo ;

           ?>
				</td>
				<td>
					<?php echo $sub_grant_amo ;
            $grand_sum_current +=$sub_grant_amo ;
            ?>
				</td>
			</tr>


			<?php




      //  $grand_cum +=$sum_by_city ;
      };
      // code...

  }



    ?>


			<tr>

				<td class="urdu" colspan='2'> کل ٹوٹل رقم </td>
				<td><?php echo  $grand_sum_pre ; ?></td>
				<td><?php echo  $grand_sum_cur ; ?></td>
				<td><?php echo  $grand_sum_wasoli ; ?></td>
				<td><?php echo  $grand_sum_current ; ?></td>
				<?php
  $selNaqdi ="SELECT  SUM(debitsss)  as debitsss FROM ledgers WHERE dateledger ='$date' and  partycode='4002' and typedata='sale-cus'  or  typedata='salecus2'     ";
  $res4002 = mysqli_query($con,$selNaqdi) or die(mysqli_error($con));
   $row4002 = mysqli_fetch_assoc($res4002) ;
;
   ?>
				<td class="urdu">نقدی <?php echo  $row4002['debitsss'] ?> </td>
			</tr>

			<?php  ?>
			<!-- <script type="text/javascript">
    window.onload = function(){
      hiderow();

    }
   function  hiderow(){
          var id1 =  document.getElementById('preamo').innerHTML;
          var id2 =  document.getElementById('curramo').innerHTML;
          var id3 =  document.getElementById('wasoli').innerHTML;
          var id4 =  document.getElementById('bnamamo').innerHTML;

          console.log(id1);
          console.log(id2);
          console.log(id3);
          console.log(id4);
          if (id1 ==0 && id2==0 && id3==0  ) {
            document.getElementById('trow').style.display="none";
          }

    }

    </script>-->
			<tfoot class="report-footer">

				<tr>

					<td colspan='9' class="report-footer-cell">

						<div class="footer-info">

							<div class="">

								<p class='urdu' style='font-weight:bold;font-sixe:10px;'>سافٹ وئیر کیلے رابطہ کریں<a
										href="#" class="text-dark" target="_blank">usoft:03052653560 </a>© 2020</p>

							</div>

						</div>

					</td>

				</tr>

			</tfoot>

		</table>


		<script type="text/javascript">
		function OrderFunc() {
			// Get all elements with the class "myul"
			const tbodyList = document.querySelectorAll(".myul");

			// Iterate over each "myul" element
			tbodyList.forEach(tbody => {
				// Get its items as an array
				const trs = [...tbody.querySelectorAll("tr")];
				// Sort the array based on the content of the second td
				trs.sort((a, b) => {
					const aText = a.querySelectorAll("td")[0].textContent;
					const bText = b.querySelectorAll("td")[0].textContent;
					return aText.localeCompare(bText);
				});
				// Move each of them to the end of the list; this
				// puts them back in order
				for (const tr of trs) {
					tbody.appendChild(tr);
				}
			});
		}
		</script>

</body>

</html>
<?php }
?>