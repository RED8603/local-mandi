<?php
require_once '../include/database.php';
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../css/bootstrap.min.css">
	<!-- <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css"> -->

	<link rel="stylesheet" href="print.css">
	<title><?php echo $tital.$usman ?></title>
	<style media="screen">
	</style>
</head>

<body dir="rtl">
	<?php

  if (isset($_GET['details'])) {

    $date = $_GET['date1'];
    $city = $_GET['city'];
    $usertype = $_GET['usertype'];



    ?>
	<div class="container" style="width:auto;">
		<h1 class="urdu text-center"> بیلنس شیٹ ---- <?php echo $date  ?></h1>

		<button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */

      border: none;

      color: white;

      padding: 4px;

      text-align:center;

      font-size: 16px;

      margin: 4px 2px;
      cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
		<h4 class="urdu"
			style="text-align:center;padding:0px;margin:0px;font-size:55px;border:10px solid black;border-style:groove;">
			<?php echo $tital; ?>
		</h4>
		<span class="text-left"> <?php echo date("d-m-Y");?></span>
		<div class="row">
			<div class="col-lg-6">
				<table id="customers" class="report-container">
					<thead class="report-header">
						<tr>
							<th class="urdu" style="">تفصیل پارٹی</th>
							<tH class="urdu">جمع</th>
						</tr>
					</thead>
				</table>
			</div>
			<div class="col-lg-6">
				<table id="customers" class="report-container">
					<thead class="report-header">
						<tr>
							<th class="urdu" style="">تفصیل پارٹی</th>
							<tH class="urdu">بنام</th>
						</tr>
					</thead>
					<?php 
					if($usertype=='all'){
						
					
                     $pro_opnin = "SELECT * FROM sale_party  where status='SALE'";
                     $selectope = mysqli_query($con, $pro_opnin);
                     $ograiamo = 0;
                     while($row_open= mysqli_fetch_assoc($selectope)){
                         $pid =$row_open['cus_id'];
                         $proledgeragrai = "SELECT 	SUM(debitsss  + cradits) AS aggrai FROM  ledgers  WHERE dateledger <='$date' and partycode='$pid' ";
                         $selectledgeragrai = mysqli_query($con, $proledgeragrai);
                         $rowledgeragrai = mysqli_fetch_assoc($selectledgeragrai);
                           $ograiamo += $rowledgeragrai['aggrai'] + $row_open['curancy_type'] - $row_open['op_amount'] ."</br>";
                     } 
                    ?>
					<tr>
						<td class="urdu" dir="rtl" style='text-align:right;'>اگراھي</td>
						<td> <?php
                          
            echo   $ograiamo;
                // -----------
                ?>
						</td>

					</tr>
					<?php }?>
				</table>
			</div>
		</div>
		<?php
        $sumcramo = 0 ;
        $sumdramo = 0 ;


				if($usertype =='all'){
           $prostatus = "SELECT 	* FROM sale_party  where status!='SALE' group by status ORDER by status  ASC";
					}else{
           $prostatus = "SELECT 	* FROM sale_party  where status='$usertype'  group by status ORDER by 	status  ASC";

					}
           $selstatus = mysqli_query($con, $prostatus);
      
           while ($rowstatus = mysqli_fetch_assoc($selstatus)) {
      ?>
		<div class="row">
			<div class="col-lg-12">
				<table id="customers" class="report-container">
					<thead class="report-header">
						<tr>
							<th style="text-transform:uppercase;border:5px groove red;">
								<h2 style='float: right;color:blue;' class="urdu">
									<?php    $St =$rowstatus['status'];
         $typepro  = mysqli_query($con,"SELECT * FROM user_info where ename='$St' ");
       $rowtype =mysqli_fetch_assoc($typepro); 
							echo $rowtype['username'];
                            ?>
								</h2>

							</th>
						</tr>
					</thead>
				</table>

			</div>
		</div>

		<div class="row ">

			<div class="col-6 pl-0">
				<table id="customers" class="report-container">
					<thead>
						<tr>
							<th class="urdu" style="">تفصیل پارٹی


								<?php  if($St =="netcash"){Echo "دستی" ; }else{ ECHO "کھاتہ" ; } ?></th>
							<th class='urdu'>شہر</th>
							<tH class="urdu">جمع</th>
						</tr>
					</thead>
					<?php

					if($city =='all'){
              $pro_seleparty = "SELECT 	* FROM sale_party  where status='$St' ORDER by 	cus_id  ASC";
					}else{
              $pro_seleparty = "SELECT 	* FROM sale_party  where status='$St' and cus_add='$city' ORDER by 	cus_id  ASC";

					}
              $select_party = mysqli_query($con, $pro_seleparty);
              $sumcr=0;
              while ($row_party = mysqli_fetch_assoc($select_party)) {
                $id=$row_party['cus_id'];
                $proledger = "SELECT 	SUM(saleamount + debitsss + cradits) AS sale FROM  ledgers  WHERE dateledger <='$date' and partycode='$id'";
                $selectledger = mysqli_query($con, $proledger);
                $rowledger = mysqli_fetch_assoc($selectledger);
                $varamount= $rowledger['sale'] + $row_party['curancy_type'] - $row_party['op_amount'];
                if ($varamount < 0) {
                  ?>
					<tr>
						<td class="urdu" style='text-align:right;'> <a href="party.php?code=<?php echo $id;?>"
								target="_blank" rel="noopener noreferrer"><?php echo $row_party['cus_uname']; ?></a>
						</td>
						<td class='urdu' style='font-size:17px;'>
							<?php echo $row_party['cus_add']; ?>
						</td>
						<td dir="ltr" style='text-align:right;'><?php echo abs($varamount) ;$sumcr+=$varamount; ?>
						</td>
					</tr>
					<?php
                }    // code...
              } ?>
					<tr>
						<td class="urdu" colspan='2'>کل رقم</td>
						<td dir="ltr"> <?php
                echo abs($sumcr) ; 
                $sumcramo +=$sumcr;
                
                
                ?> </td>
					</tr>
				</table>

			</div>
			<div class="col-6 pr-0">
				<table id="customers" class="report-container">
					<thead>
						<tr>
							<th class="urdu" style="">تفصیل پارٹی</th>
							<th class='urdu'>شہر</th>
							<tH class="urdu">بنام</th>
						</tr>
					</thead>
					<?php
					
					if($city =='all'){
              $pro_seleparty = "SELECT 	* FROM sale_party  where status='$St' ORDER by 	cus_id  ASC";
					}else{
              $pro_seleparty = "SELECT 	* FROM sale_party  where status='$St' and cus_add='$city' ORDER by 	cus_id  ASC";

					}   $select_party = mysqli_query($con, $pro_seleparty);
              $sumdr=0;
              while ($row_party = mysqli_fetch_assoc($select_party)) {
                $id=$row_party['cus_id'];
                $proledger = "SELECT 	SUM(saleamount + debitsss + cradits) AS sale FROM  ledgers  WHERE   dateledger <='$date' and partycode='$id'";
                $selectledger = mysqli_query($con, $proledger);
                $rowledger = mysqli_fetch_assoc($selectledger);
                $varamount= $rowledger['sale'] + $row_party['curancy_type'] - $row_party['op_amount'];
                if ($varamount > 0) {
                  ?>
					<tr>
						<td class="urdu" style='text-align:right;'> <a href="party.php?code=<?php echo $id;?>"
								target="_blank" rel="noopener noreferrer"><?php echo $row_party['cus_uname']; ?></a>
						</td>
						<td class='urdu' style='font-size:17px;'>
							<?php echo $row_party['cus_add']; ?>
						</td>
						<td dir="ltr" style='text-align:right;'><?php echo abs($varamount) ;  $sumdr+=$varamount; ?>
						</td>
					</tr>
					<?php  }    // code...
              } ?>
					<tr>

						<td class="urdu" colspan='2'>کل رقم</td>

						<td> <?php echo   $sumdr   ; $sumdramo +=$sumdr;?> </td>

					</tr>
				</table>

			</div>

		</div>

		<?php } ?>
		<div class="row">
			<div class="col-lg-12">
				<table id="customers">
					<tr>
						<td class='urdu' colspan='2'>کل جمع رقم </td>
						<td><?php echo $tcr =$sumcramo;?></td>
						<td class="urdu" colspan='2'>کل بنام رقم </td>
						<td><?php echo  $tdb =$sumdramo + $ograiamo;?></td>

					</tr>
					<tr>
						<td class="urdu" colspan="4">
							فرق رقم

						</td>
						<td colspan="2" dir="ltr">
							<?php
                  echo  $tdb + $tcr ;  ?>
						</td>
					</tr>

				</table>
			</div>
		</div>


	</div>
	<?php } ?>
</body>

</html>