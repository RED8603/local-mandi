<?php error_reporting(0); ?>
<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css">



  <link rel="stylesheet" href="print.css">

  <title>mrshan67 +923052653560</title>

  <style media="screen">

  </style>

</head>



<body >

  <?php

  require_once '../include/database.php';
  if (isset($_GET['btn'])) {

    $date1 = $_GET['date'];


    ?>
    <button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */

    border: none;

    color: white;

    padding: 4px;

    text-align:center;

    font-size: 16px;

    margin: 4px 2px;

    cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
    <div class="page"  style="width:950px;" >
      <h1 style="text-align:center;color:blue;">  <?php echo $tital ?> </h1>
      <h1  style="text-align:center;color:red;margin:0px;">Cash Book</h1>
      <u style="font-size:18px;color:blue">From:<?php echo $date1  ?> </u>
      <br>

      <span class="text-left"> <?php echo date("m-d-y") ?></span>

      <div class="row ">

        <div class="col-12 ">

          <table  id="customers"  class="report-container">

            <thead   class="report-header">
              <tr style="" rowspan="2" >


                <th colspan="" style="font-size:30px">A/c Name Credit</th>
                <th colspan="">Amount</th>
                <th colspan="" style="font-size:30px">A/c Name Debit</th>
                <th colspan="">Amount</th>
              </tr>

            </thead>

            <tbody>
              <?php
              $select_purchers12 ="SELECT * FROM `ledgers` where  dateledger ='$date1' and  typedata='Cradit' ";

              $result2 = mysqli_query($con,$select_purchers12) or die(mysqli_error($con));

              ?>


              <?php
              $casr = 0 ;
              while ($row_sum2= mysqli_fetch_assoc($result2)) { ?>
                <tr>

                  <td style="text-align:left">
                    <h4 class="p-0" style="margin:0px;"><?php
                    $cunamecr =$row_sum2['partycode'] ;
                    $pnamecr="SELECT * FROM sale_party where  cus_id='$cunamecr' ";

                    $prescr = mysqli_query($con,$pnamecr) or die(mysqli_error($con));
                    $prowcr = mysqli_fetch_assoc($prescr);
                    echo  $prowcr['cus_name'];?></h4>
                    <p style="margin:0px;"><?php echo $row_sum2['nar'] ?></p>
                  </td>
                  <td style="margin:0px;padding:0px;"><?php echo $row_sum2['cradits'];
                  $casr+= $row_sum2['cradits'] ;
                  $cr =$casr  * -1 ; ?>	</td>
                </tr>
              <?php }; ?>

              <?php
              $select_dr ="SELECT * FROM `ledgers` where  dateledger ='$date1' and typedata='debits' ";
              $resultdr = mysqli_query($con,$select_dr) or die(mysqli_error($con));
              ?>
              <?php
              $dr=0;  while ($row_sumdr= mysqli_fetch_assoc($resultdr)) { ?>
                <tr>
                  <td style="text-align:left">
                    <h4 class="p-0" style="margin:0px;"><?php
                    $cuname =$row_sumdr['partycode'] ;
                    $pname ="SELECT * FROM sale_party where  cus_id='$cuname' ";

                    $pres = mysqli_query($con,$pname) or die(mysqli_error($con));
                    $prow= mysqli_fetch_assoc($pres);
                    echo  $prow['cus_name'];

                    ?></h4>
                    <p style="margin:0px;"><?php echo $row_sumdr['nar'] ?></p>
                  </td>
                  <td><?php echo $row_sumdr['debitsss']  ; $dr+= $row_sumdr['debitsss'] ; ?>	</td>
                </tr>
              <?php  }?>
              <tr>
                <td style="color:red;text-align:right;">Total</td>
                <td> <?php echo  $cr; ?> </td>

                <td style="color:red;text-align:right;">Total</td>
                <td> <?php echo $dr; ?> </td>
              </tr>
              <tr>
                <td style="color:red;text-align:right;" colspan="3">Total Cash</td>

                <td> <?php echo  $tcash= $cr + $dr   ; ?> </td>
              </tr>
              <tr>
                <td style="color:red;text-align:right;" colspan="3">Ex: Cash</td>

                <td> <?php
                $excashcr="SELECT SUM(cradits) as cr FROM ledgers WHERE	dateledger<'$date1' AND typedata ='Cradit'";
                $rescr = mysqli_query($con,$excashcr) or die(mysqli_error($con));
                $excr= mysqli_fetch_assoc($rescr);


                $excashdr="SELECT SUM(debitsss) as dr FROM ledgers WHERE	dateledger<'$date1' AND typedata ='debits'";
                $resdr = mysqli_query($con,$excashdr) or die(mysqli_error($con));
                $exdr= mysqli_fetch_assoc($resdr);
                echo    $ex_cash= $exdr['dr'] - $excr['cr']  ;

                ?> </td>
              </tr>
              <tr>
                <td style="color:red;text-align:right;" colspan="3">Cash In Hand</td>

                <td> <?php echo $ex_cash + $tcash ; ?> </td>
              </tr>
              <?php
              ?>
            </tbody>
            <tfoot class="report-footer">
              <tr>
                <td  colspan='12' class="report-footer-cell">
                  <div class="footer-info">

                    <div class="">

                      <p>Developed By<a href="https://usman.thewebconcept.com/" class="text-dark" target="_blank">The concepts Academy & college sadhar +92 306 1132355 whatsapp :+923052653560 </a>© 2020</p>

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
  <script type="text/javascript">
  // myFunction();
  // function myFunction(){
  //   window.print();
  // }
  // window.onafterprint = function(e){
  // closePrintView();
  // }
  //
  // function closePrintView(){
  //   window.location.href = '../trilbal';
  // }

</script>
</body>

</html>
