

<!-- <h1></h1> -->



<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css">


  <link rel="stylesheet" href="print.css">

  <title>mrshan67</title>

  <style media="screen">

  </style>

</head>



<body >

  <?php

  require_once '../include/database.php';



  if (isset($_POST['btn'])) {

    $date1 = $_POST['date1'];
    $date2 = $_POST['date2'];
    $pcode = $_POST['code'];

    $selectstockin ="SELECT stockin.*,SUM(stockin.nag_party),stock_out.lab,stock_out.amount,stock_out.snag , COALESCE(stock_out.snag,0) - SUM(stockin.nag_party)   result FROM stockin
    LEFT JOIN (SELECT *,SUM(sale_nug) AS snag ,SUM(saleamount) AS amount,SUM(totallab * 2) AS lab FROM stock_out  WHERE ujins='$pcode' GROUP BY pcode,stock_out.ujins) stock_out ON stock_out.pcode=stockin.party_code
    WHERE stockin.ujins='$pcode' AND stockdate >='$date1' AND stockdate <='$date2' GROUP BY party_code ,stockin.ujins";

    $result1 = mysqli_query($con,$selectstockin) or die(mysqli_error($con));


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
      <h1  style="text-align:center;color:blue;">Stock Jins Wise</h1>
      <h3 class="text-center" style="margin-left:341px;">From:   <?php echo $date1  ?> To:   <?php echo $date2  ?></h3>
      <hr width='500px'>

      <span>  </span>

      <span class="text-left"> <?php echo date("m-d-y")  ?> </span>

      <div class="row ">

        <div class="col-6 ">

          <table  id="customers"  class="report-container">

            <thead   class="report-header">
              <tr style="padding-left:120px;">
                <th>Sr#</th>

                <th>Name</th>
                <!-- <th class='urdu'>نام</th> -->
                <th>Items</th>
                <th>QTY</th>
                <th>Out</th>
                <th>Stock</th>
                <th>Amt</th>


              </tr>
            </thead>

            <tbody>
              <?php
              $sr = 1 ;
              $qty = 0 ;
              $out= 0 ;
              $stock = 0 ;
              $am = 0 ;

              while ($row_sum= mysqli_fetch_assoc($result1)) {

                ?>
                <tr>
                  <td><?php echo $sr ; ?> </td>

                  <td> <?php
                  echo  $row_sum['pname'];
                  ?> </td>
                  <td> <?php echo  $row_sum['ujins'] ; ?> </td>
                  <td> <?php echo  $row_sum['SUM(stockin.nag_party)'] ;
                   $qty+= $row_sum['SUM(stockin.nag_party)'] ;?> </td>
                  <td> <?php
                  echo  $row_sum['snag'];
                  $out+=$row_sum['snag'];  ?> </td>
                  <td > <?php
                echo  $row_sum['result'] * -1 ;
                   $stock+= $row_sum['result'] * -1; ?> </td>
                  <td> <?php
                   echo $row_sum['amount'] ;
                    $am+=  $row_sum['amount'] ;   ?> </td>
                </tr>

                <?php
  $sr++;
              }

               ?>
              <tr>
                <td colspan="3">Total</td>

                <td>  <?php echo $qty ; ?> </td>
                <td><?php echo $out ; ?></td>
                <td> <?php echo $stock;  ?> </td>
                <td><?php echo $am ; ?></td>

              </tr>
            </tbody>
            <tfoot class="report-footer">

              <tr >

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

</body>

</html>
