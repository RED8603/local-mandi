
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

    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $lab_acc = 0 ;
    $select ="SELECT  sale_party.*,stockin.*, sale_party.op_amount,sale_party.cus_id,stockin.labin,stock_out.parchi_no,stock_out.lab,stock_out.samount,
    COALESCE(COALESCE(stock_out.lab,0) + COALESCE(stockin.labin,0) + COALESCE(stock_out.samount,0) ,0) + sale_party.op_amount result
    FROM sale_party
    LEFT JOIN (SELECT *,SUM(totallab) AS lab ,SUM(saleamount) AS samount FROM stock_out WHERE stock_out.s_outdate<='$date2' AND stock_out.s_outdate>='$date1'
    GROUP BY pcode) stock_out ON stock_out.pcode=sale_party.cus_id
    LEFT JOIN (SELECT *,SUM(tlaber) AS labin FROM stockin   WHERE stockin.stockdate<='$date2' AND stockin.stockdate>='$date1'
    GROUP BY party_code ) stockin ON stockin.party_code=sale_party.cus_id

    GROUP BY sale_party.cus_id ASC  ";
    $result = mysqli_query($con,$select) or die(mysqli_error($con));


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
      <h1  style="margin-left:333px;">Recivable Accounts</h1>
      <h3 class="text-center" style="margin-left:341px;">From:<?php echo $date1  ?> To:   <?php echo $date2  ?></h3>
      <hr width='500px'>

      <span>  </span>

      <span class="text-left"> <?php echo date("m-d-y") ?></span>

      <div class="row ">

        <div class="col-6 ">

          <table  id="customers"  class="report-container">

            <thead   class="report-header">
              <tr>
                <th colspan="7" style="font-size:25px;padding-right:624px;">Custumer Account</th>
              </tr>

              <tr style="" rowspan="2" >
                <th >Sr#</th>

                <th >Code#</th>
                <th style="font-size:30px">A/c Name</th>
                <th >2019-20</th>
                <th >2020-21</th>
                <th >2021-22</th>
                <th >Amount</th>
              </tr>


            </thead>

            <tbody>
              <?php
              // main party ledger
              $sr = 1;
              // sum total var
              $sum1920 = 0 ;
              $sum2021 = 0 ;
              $sum2122 = 0 ;
              // sum amount var
              $sumamount = 0 ;
              $sumx = 0 ;
              while ($row_sum= mysqli_fetch_assoc($result)) {
                if ($row_sum['result'] > 0 ) {

                  ?>
                  <tr>
                    <td><?php  echo $sr ; ?> </td>
                    <td> <?php echo $row_sum['cus_id'] ?> </td>
                    <td > <span style="float:left;"><?php echo $row_sum['cus_name'] ?></span> </td>
                    <td>  <?php if ($row_sum['laber_years'] == '2019-20'  ) {
                      echo   $x1= $row_sum['result'];
                      $sum1920+=$row_sum['result'];
                    }?>  </td>
                    <td><?php if ($row_sum['laber_years'] == '2020-21'  ) {
                      echo  $x2= $row_sum['result'];
                      $sum2021 +=$row_sum['result'];
                    }?>  </td>
                    <td><?php if ($row_sum['laber_years'] == '2021-22'  ) {
                      echo  $x3 = $row_sum['result'];
                      $sum2122+= $row_sum['result'];
                    }?>  </td>
                    <td>
                      <?php
                      echo   $x1+$x2+$x3 ;
                      $sumx +=  $x1+$x2+$x3 ;
                      ?>
                    </td>

                  </tr>

                  <?php   ++$sr;   // code...
                }} ?>



                <tr>
                  <td colspan="3" style="color:red;text-align:right;">Main Total</td>
                  <td><?php if($sum1920 > 0 ){echo  $grndres1 =  $sum1920 ;}else{$grndres1 = 0  ;} ?></td>
                  <td><?php if($sum2021 > 0 ){echo  $grndres1 =  $sum2021 ;}else{$grndres1 = 0  ;} ?></td>
                  <td><?php if($sum2122 > 0 ){echo  $grndres1 =  $sum2122 ;}else{$grndres1 = 0  ;} ?></td>

                  <td> <?php echo $sumx ; ?> </td>

                </tr>


              </tbody>
              <div class="page-footer" style="text-align:center;">
                <p>Soft contact<a href="https://usman.thewebconcept.com/" class="text-dark" target="_blank">whatsapp :+923052653560 </a>© 2020</p>

              </div>

              <tfoot class="report-footer">



              </tfoot>

            </table>



          </div>



        </div>




      </div>

    <?php } ?>
    <script type="text/javascript">
    myFunction();
    function myFunction(){
      window.print();
    }
    window.onafterprint = function(e){
    closePrintView();
    }

    function closePrintView(){
      window.location.href = '../reciv';
    }



    </script>
  </script>
</body>

</html>
