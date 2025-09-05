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



<body>

  <?php

  require_once '../include/database.php';
  if (isset($_GET['btn'])) {

    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $year_se = $_GET['year_se'];
    $code = $_GET['code'];
    $name= "SELECT * from sale_party where cus_id='$code' ";
    $quename =mysqli_query($con,$name) or die(mysqli_error($con));
    $rowname= mysqli_fetch_assoc($quename);
    // cash in hand
    $cashinhnd1 ="SELECT * FROM stockin WHERE laber_years='$year_se' AND stockdate >='$date1' AND stockdate <='$date2' AND party_code='$code'";
    $debitsum = mysqli_query($con,$cashinhnd1) or die(mysqli_error($con));
    $cashcdr= 0 ;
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
      <h1  style="text-align:center;font-size:45px;"><?php echo $tital ?></h1>
      <h3 class="text-center" style="margin-left:341px;">From:<?php echo $date1  ?> To:   <?php echo $date2  ?></h3>
      <p style="text-align:center;font-size:25px">Party Name:<?php echo $rowname['cus_name']?></p>
      <hr width='500px'>
      <span>  </span>

      <span class="text-left"> <?php echo date("m-d-y") ?></span>

      <div class="row">

        <div class="col-12 ">

          <table  id="customers"  class="report-container">

            <thead   class="report-header">
              <tr  style="font-size:30px" rowspan="2" >

                <th >Date</th>
                <th >Parchi#</th>
                <th >Product</th>
                <th>Qty</th>
                <th>Nakas</th>
                <th>Total amount</th>

              </tr>

            </thead>

            <tbody>

              <!-- contractor -->
              <?php
              $tnug = 0 ;
              $tsalenug = 0 ;
              $tamo = 0 ;

                while ($row_sumcash= mysqli_fetch_assoc($debitsum)) {
                ?>

                <tr style="font-size:20px;">
                  <td><?php echo $row_sumcash['stockdate'] ?></td>
                  <td><?php echo  $pno =$row_sumcash['purchi_no']  ?></td>
                  <td><?php echo $row_sumcash['ujins']  ?></td>
                  <td><?php echo  $row_sumcash['nag_party'];
                  $tnug  += $row_sumcash['nag_party']
                    ?></td>

                  <td><?php
                  $nakq= "SELECT  sum((laberamount * 2) * sale_nug) as lab,sum(sale_nug) as nug ,sum(sale_nug * rateee) as nakas from stock_out where parchi_no='$pno' ";
                  $que =mysqli_query($con,$nakq) or die(mysqli_error($con));
                  $rowsum= mysqli_fetch_assoc($que);
                echo  $rowsum['nug'];
                    $tsalenug += $rowsum['nug'];
                  echo  $rowsum['lab'];
                  ?></td>
                  <td><?php echo  $rowsum['nakas'] + $rowsum['lab']; ?></td>
                </tr>
                <?php   $tamo +=$rowsum['nakas']+ $rowsum['lab'];
                //echo "<br />";
              } ?>
              <tr  style="font-size:20px;">
                <td colspan="3" style="color:red;text-align:right;"> Grand Total</td>
                <td><?php echo $tnug; ?></td>
                <td><?php echo $tsalenug; ?></td>
                <td><?php echo $tamo; ?></td>
              </tr>


            </tbody>
            <tfoot class="report-footer">

              <tr>
                <td  colspan='12' class="report-footer-cell">

                  <div class="footer-info">

                    <div class="">

                      <p><?php echo $profile; ?></p>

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
