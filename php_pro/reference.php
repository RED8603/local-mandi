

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



  if (isset($_POST['save_product'])) {



    $date1 = $_POST['date1'];
    $date2 = $_POST['date2'];
    $pcode = $_POST['code_prod'];
    $pname = $_POST['pname'];

    $mcode = $_POST['marftcode'];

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
        <h1  style="text-align:center;color:blue;">View  Maal with Reference</h1>
        <h3 class="text-center" style="text-align:center">From:   <?php echo $date1  ?> To:   <?php echo $date2  ?></h3>
        <h2  style="text-align:center;">Name: <span style="color:blue;"><?php echo $pname; ?></span> </h2>
        <hr width='500px'>

        <span>  </span>

        <span class="text-left"> <?php echo date("m-d-y")  ?> </span>

        <div class="row ">
          <?php
          //

          ?>

          <div class="col-6 ">

            <table  id="customers"  class="report-container">

              <thead   class="report-header">
                <tr style="padding-left:120px;">
                  <th>Bill#</th>
                  <th>Copy#</th>
                  <th>Date Stock In</th>

                  <th>Challan</th>

                  <th>QTY IN</th>
                  <th>OUT</th>
                  <th>STOCK</th>
                </tr>
                <tr style="padding-left:120px;">
                  <th></th>
                  <th></th>
                  <th></th>
                  <th></th>
                  <th><input type="text" name="" value="" placeholder="Years"> </th>
                  <th><input type="text" name="" value="" placeholder="Name"></th>
                  <!-- <th class='urdu'>نام</th> -->
                  <th><input style="width:70px;padding:0px" type="text" name="" value="" placeholder="Items"></th>


                </tr>
              </thead>

              <tbody>

                <?php   if ($mcode =='') {
                    $selmarfat="SELECT * FROM stockin WHERE  party_code='$pcode' and  stockdate >='$date1' AND stockdate <='$date2' group by marfat_code";
                  }elseif($mcode !==''){
                    $selmarfat ="SELECT * FROM stockin WHERE marfat_code='$mcode' AND  party_code='$pcode' and  stockdate >='$date1' AND stockdate <='$date2' group by marfat_code";
                  }
                  $resmar = mysqli_query($con,$selmarfat) or die(mysqli_error($con));
                  while ($rowmarfat= mysqli_fetch_assoc($resmar)) {
                       $marfat=$rowmarfat['mname'];

                    $select_purchers ="SELECT * FROM stockin WHERE mname='$marfat' and stockdate >='$date1' AND stockdate <='$date2'  ";
                    } ?>
                    <tr>
                      <th colspan="7" style="text-align:left;font-size:22px;text-transform: uppercase;"><?php  echo $marfat; ?> </th>
                    </tr>
                <?php

                $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
                while ($row_sum= mysqli_fetch_assoc($result1)) {




                  ?>

                  <?php

                  // $sr = 1 ;
                  // $qty = 0 ;
                  // $daysss= 0 ;
                  // $tamount = 0 ;
                  // $lab = 0 ;
                  $pno=$row_sum['purchi_no'];
                  $selectchallan ="SELECT * FROM stockin_details WHERE purchi='$pno' ";
                  $reschal = mysqli_query($con,$selectchallan) or die(mysqli_error($con));

                  while ($rowchaln= mysqli_fetch_assoc($reschal)) {

                    $pout = $rowchaln['purchi']	;
                    $chlout = $rowchaln['chalan']	;
                    $mrka = $rowchaln['marka']	;




                    $outchallan ="SELECT sum(sale_nag) as nag  FROM stockout_details WHERE 	purchi='$pout' and chalan='$chlout' and marka ='$mrka' ";
                    $resout = mysqli_query($con,$outchallan) or die(mysqli_error($con));
                    $rowout= mysqli_fetch_assoc($resout);
                    ?>

                    <tr>

                      <td><?php echo $row_sum['code_inv'] ?> </td>
                      <td><?php echo $row_sum['purchi_no'] ?> </td>

                      <td><?php echo $row_sum['stockdate'] ?> </td>

                      <td > <?php echo $rowchaln['chalan'] ?> </td>
                      <td> <?php echo $rowchaln['nag'] ?></td>
                      <td> <?php echo $rowout['nag'] ?> </td>
                      <td> <?php echo $rowchaln['nag'] -   $rowout['nag']  ?> </td>


                    </tr>

                    <?php
                    // $sr++;
                    // $qty +=$row_sum['nag_party'] ;
                    // $daysss+=$row_sum['days'];
                    // $tamount +=$row_sum['tamount'];
                    // $lab +=$row_sum['tlaber'];
                    // code...
                  }}  // code...
                  ?>
                  <tr>
                    <td colspan="7">Total</td>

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

      <?php }

      ?>

    </body>

    </html>
