<?php error_reporting(0); ?>
<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css">



  <link rel="stylesheet" href="print.css">

  <title>usman03052653560</title>

  <style media="screen">

  </style>

</head>



<body >

  <?php

  require_once '../include/database.php';
  if (isset($_GET['btn'])) {

    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];

    $select_purchers ="SELECT sale_party.*, sale_party.op_amount,sale_party.cus_id,stockin.labin,stock_out.parchi_no,stock_out.lab,stock_out.samount,cradits.cradit,debits.amo_dr,
    COALESCE(COALESCE(stock_out.lab,0)  + COALESCE(stock_out.samount,0) - COALESCE(cradits.cradit,0) +  COALESCE(debits.debit,0) ,0) + sale_party.op_amount result2
    FROM sale_party
    LEFT JOIN (SELECT *,SUM(totallab * 2) AS lab ,SUM(saleamount) AS samount FROM stock_out WHERE stock_out.s_outdate<='$date2' AND stock_out.s_outdate>='$date1'
    GROUP BY pcode) stock_out ON stock_out.pcode=sale_party.cus_id
    LEFT JOIN (SELECT *,SUM(tlaber) AS labin FROM stockin   WHERE stockin.stockdate<='$date2' AND stockin.stockdate>='$date1'
    GROUP BY party_code ) stockin ON stockin.party_code=sale_party.cus_id

    LEFT JOIN (SELECT *,SUM(amo_cr) AS cradit FROM cradits WHERE cradits.date_cr<='$date2' AND cradits.date_cr>='$date1'
    GROUP BY cus_cr) cradits ON cradits.cus_cr=sale_party.cus_id


    LEFT JOIN (SELECT *,SUM(amo_dr) AS debit FROM debits  WHERE debits.date_dr<='$date2' AND debits.date_dr>='$date1'
    GROUP BY cus_dr) debits ON debits.cus_dr=sale_party.cus_id
    WHERE STATUS='Sale-Party'  GROUP BY sale_party.cus_id ASC  ";

    $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));



    // sum of sale
    $sumsale ="SELECT sale_party.*, sale_party.op_amount,sale_party.cus_id,stockin.labin,stock_out.parchi_no,stock_out.lab,stock_out.samount,cradits.cradit,debits.amo_dr,
    COALESCE(COALESCE(stock_out.lab,0)  + COALESCE(stock_out.samount,0) - COALESCE(cradits.cradit,0) +  COALESCE(debits.debit,0) ,0) + sale_party.op_amount result2
    FROM sale_party
    LEFT JOIN (SELECT *,SUM(totallab * 2) AS lab ,SUM(saleamount) AS samount FROM stock_out WHERE stock_out.s_outdate<='$date2' AND stock_out.s_outdate>='$date1'
    GROUP BY pcode) stock_out ON stock_out.pcode=sale_party.cus_id
    LEFT JOIN (SELECT *,SUM(tlaber) AS labin FROM stockin   WHERE stockin.stockdate<='$date2' AND stockin.stockdate>='$date1'
    GROUP BY party_code ) stockin ON stockin.party_code=sale_party.cus_id

    LEFT JOIN (SELECT *,SUM(amo_cr) AS cradit FROM cradits WHERE cradits.date_cr<='$date2' AND cradits.date_cr>='$date1'
    GROUP BY cus_cr) cradits ON cradits.cus_cr=sale_party.cus_id


    LEFT JOIN (SELECT *,SUM(amo_dr) AS debit FROM debits  WHERE debits.date_dr<='$date2' AND debits.date_dr>='$date1'
    GROUP BY cus_dr) debits ON debits.cus_dr=sale_party.cus_id
    WHERE STATUS='Sale-Party'   GROUP BY sale_party.cus_id ASC ";

    $saleamou = mysqli_query($con,$sumsale) or die(mysqli_error($con));
    $salesumm = 0 ;
    // $cashcr = 0 ;
    // $cashdr = 0 ;
    while ($row_sumsale= mysqli_fetch_assoc($saleamou)) {
      $salesumm +=  $row_sumsale['samount'];
      // echo     $cashcr +=  $row_sumsale['cradit'];
      // echo     $cashdr +=  $row_sumsale['amo_dr'];
      // echo     $cashinhandche=$cashcr -  $cashdr ;

      //$cashinhand=abs($cashinhandche) ;

    }




    // cash in hand



    $cashinhnd1 ="SELECT * FROM debits";
    $debitsum = mysqli_query($con,$cashinhnd1) or die(mysqli_error($con));
    $cashcdr= 0 ;
    while ($row_sumcash= mysqli_fetch_assoc($debitsum)) {
      $cashcdr +=$row_sumcash['amo_dr'];
      //echo "<br />";
    }
    $cashinhnd2 ="SELECT * FROM cradits";
    $craditsum = mysqli_query($con,$cashinhnd2) or die(mysqli_error($con));
    $cashcr = 0 ;
    while ($row_car= mysqli_fetch_assoc($craditsum)) {

      $cashcr +=$row_car['amo_cr'];
    }
      $cashinhanc =$cashcdr  - $cashcr;
    //  for all contractor


    // sum of sale
    $contr ="SELECT sale_party.*, sale_party.op_amount,sale_party.cus_id,stockin.labin,stock_out.parchi_no,stock_out.lab,stock_out.samount,cradits.cradit,debits.amo_dr,
    COALESCE(COALESCE(stock_out.lab,0)  + COALESCE(stock_out.samount,0) - COALESCE(cradits.cradit,0) +  COALESCE(debits.debit,0) ,0) + sale_party.op_amount result2
    FROM sale_party
    LEFT JOIN (SELECT *,SUM(totallab * 2) AS lab ,SUM(saleamount) AS samount FROM stock_out WHERE stock_out.s_outdate<='$date2' AND stock_out.s_outdate>='$date1'
    GROUP BY pcode) stock_out ON stock_out.pcode=sale_party.cus_id
    LEFT JOIN (SELECT *,SUM(tlaber) AS labin FROM stockin  WHERE stockin.stockdate<='$date2' AND stockin.stockdate>='$date1'
    GROUP BY party_code ) stockin ON stockin.party_code=sale_party.cus_id

    LEFT JOIN (SELECT *,SUM(amo_cr) AS cradit FROM cradits  WHERE cradits.date_cr<='$date2' AND cradits.date_cr>='$date1'
    GROUP BY cus_cr) cradits ON cradits.cus_cr=sale_party.cus_id


    LEFT JOIN (SELECT *,SUM(amo_dr) AS debit FROM debits WHERE debits.date_dr<='$date2' AND debits.date_dr>='$date1'
    GROUP BY cus_dr) debits ON debits.cus_dr=sale_party.cus_id
    WHERE STATUS='contractor' AND cus_id!='1000' AND cus_id!='1001' AND cus_id!='1002' AND cus_id!='1003' GROUP BY sale_party.cus_id ASC  ";

    $fetchcontr = mysqli_query($con,$contr) or die(mysqli_error($con));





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
      <h1  style="margin-left:363px;">Trial Balance</h1>
      <h3 class="text-center" style="margin-left:341px;">From:<?php echo $date1  ?> To:   <?php echo $date2  ?></h3>
      <hr width='500px'>

      <span>  </span>

      <span class="text-left"> <?php echo date("m-d-y") ?></span>

      <div class="row ">

        <div class="col-12 ">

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
                $select_purchers12 ="SELECT   sale_party.op_amount,sale_party.cus_id,stockin.labin,stock_out.parchi_no,stock_out.lab,stock_out.samount,
                COALESCE(COALESCE(stock_out.lab,0) + COALESCE(stockin.labin,0) + COALESCE(stock_out.samount,0) ,0) + sale_party.op_amount result
                FROM sale_party
                LEFT JOIN (SELECT *,SUM(totallab) AS lab ,SUM(saleamount) AS samount FROM stock_out WHERE stock_out.s_outdate<='$date2' AND stock_out.s_outdate>='$date1'
                GROUP BY pcode) stock_out ON stock_out.pcode=sale_party.cus_id
                LEFT JOIN (SELECT *,SUM(tlaber) AS labin FROM stockin   WHERE stockin.stockdate<='$date2' AND stockin.stockdate>='$date1'
                GROUP BY party_code ) stockin ON stockin.party_code=sale_party.cus_id

                GROUP BY sale_party.cus_id ASC ";

                $result2 = mysqli_query($con,$select_purchers12) or die(mysqli_error($con));
                $labinvar = 0 ;
                $laboutvar = 0 ;

                while ($row_sum2= mysqli_fetch_assoc($result2)) {
                  $labinvar+=$row_sum2['labin'] ;

                  $laboutvar+=$row_sum2['lab'] ;

                  $lab_acc = $labinvar + $laboutvar ;
                }
                if ($lab_acc > 0  or $lab_acc < 0  ) {

                  ?>
                  <!-- contractor -->
                  <tr>
                    <th colspan="12" style="padding-right:591px;font-size:25px;">CONTRACTOR ACCOUNT</th>
                  </tr>

                  <tr>
                    <td>1001</td>
                    <td colspan='9' style="font-size:20px;text-align:left;">Labour Account</td>
                    <td>
                      <?php if ( $lab_acc< 0) {echo  $lab_acc1 = $lab_acc ;  }else{$lab_acc1 = 0 ;} ?> </td>
                      <td>
                        <?php if ($lab_acc > 0) {echo  $lab_acc2 = $lab_acc ;}else{$lab_acc2 = 0 ;}?>
                      </td>
                    </tr>
                    <tr>
                      <td>1000</td>
                      <td colspan='9' style="font-size:20px;text-align:left;">Stock in labour</td>
                      <td>
                        <?php if ( $labinvar > 0)  {echo   $sinlab1=$labinvar - $laboutvar  ;  }else{$sinlab1 = 0 ;} ?> </td>
                        <td>
                          <?php if ($labinvar < 0) {echo   $sinlab2=$labinvar - $laboutvar  ;   }else{$sinlab2 = 0 ;} ?>
                        </td>
                      </tr>
                      <tr>

                        <td>1002</td>
                        <td colspan="9" style="font-size:20px;text-align:left;">CASH IN HAND</td>
                        <td>

                          <?php
                       if ($cashinhanc > 0 ) {
                       echo    $cashinhanc ;
                             $cash1 =$cashinhanc;
                          }else{?>
                        </td>
                        <td>
                          <?php
                        echo   $cashinhanc * -1 ;
                              $cash2= $cashinhanc  ;
                          } ?>
                         </td>
                        </tr>
                        <tr>
                          <tr>

                            <td>1003</td>
                            <td colspan="9" style="font-size:20px;text-align:left;">Sale</td>
                            <td>   <?php if ($salesumm < 0 ) {
                              echo $sale1  =  $salesumm ;
                            }else{$sale1  = 0 ;} ?> </td>
                            <td>
                              <?php if ($salesumm > 0 ) {
                                echo  $sale2  = $salesumm ;
                              }else{$sale2 = 0 ;} ?> </td>
                            </tr>
                            <?php
                            while ($contractor= mysqli_fetch_assoc($fetchcontr)) {
                              ?>
                              <tr>

                                <td> <?php echo $contractor['cus_id'] ?> </td>
                                <td colspan="9" style="font-size:20px;text-align:left;"><?php echo $contractor['cus_name'] ?></td>
                                <td><?php if ( $contractor['result2'] > 0 ) {
                                  echo $contrac1  =  $contractor['result2'] * -1 ;
                                }else{$contrac1  = 0 ;} ?> </td>
                                <td>
                                  <?php if ($contractor['result2'] < 0 ) {
                                    echo  $contrac2  = $contractor['result2'] * -1 ;
                                  }else{$contrac2 = 0 ;} ?> </td>
                                </tr>
                              <?php } ?>

                              <tr>

                                <td colspan="10" style="color:red;text-align:right;">Main Total</td>

                                <td> <?php if($lab_acc > 0 ){echo $gr_lab1= $lab_acc1 + $sinlab1 + $sale1 + $cash1 +$contrac1  ;}else{$gr_lab1 = 0  ;} ?> </td>
                                <td> <?php if($lab_acc > 0 ){echo $gr_lab2= $lab_acc2 + $sinlab2 + $sale2 + $cash2  +$contrac2;}else{$gr_lab2 = 0  ;} ?> </td>
                              </tr>

                              <!-- party -->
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
                            $withoutlabour=0;
                            while ($row_sum= mysqli_fetch_assoc($result1)) {
                              if ($row_sum['result2'] > 0) {

                                ?>
                                <tr>

                                  <td> <?php echo $row_sum['cus_id'] ?> </td>

                                  <td colspan="9" style="font-size:20px;text-align:left;"> <?php echo $row_sum['cus_name'] ?></span> </td>


                                  <td> <?php
                                  if ( $row_sum['result2'] > 0 ) {
                                    echo $row_sum['result2'];

                                  }
                                  ?> </td>

                                  <td> <?php   if ( $row_sum['result2'] < 0 ) {
                                    echo $row_sum['result2'];

                                  } ?> </td>

                                </tr>


                                <?php
                                $saleamount +=$row_sum['result2']  ;

                                $withoutlabour +=$row_sum['result2'] - $row_sum['lab'] ;
                              }};

                              if ($saleamount > 0  or $saleamount < 0 ) {

                                ?>
                                <tr>
                                  <td colspan="10" style="color:red;text-align:right;">Main Total</td>
                                  <td> <?php if($saleamount > 0 ){echo  $grndres1 =  $saleamount ;}else{$grndres1 = 0  ;} ?> </td>
                                  <td> <?php if($saleamount < 0 ){echo  $grndres2 =  $saleamount ;}else{$grndres2 = 0  ;} ?> </td>
                                </tr>


                                <tr>
                                  <td colspan="10" style="color:red;text-align:right;"> Grand Total</td>
                                  <td> <?php if(  $dr= $gr_lab1 + $salegra1 + $grndres1   ){echo $dr ;} ?> </td>
                                  <td> <?php if ( $cr= $gr_lab2 + $salegra2 + $grndres2  ){echo $cr ;} ?> </td>
                                </tr>

                              <?php  } ?>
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
