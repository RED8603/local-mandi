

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


    if ($pcode==''){
      $select_purchers ="SELECT * FROM  stock_out
 WHERE 	s_outdate >='$date1' AND 	s_outdate <='$date2'  ";
    }else{
      $select_purchers ="SELECT * FROM  stock_out
 WHERE 	s_outdate >='$date1' AND 	s_outdate <='$date2' and 	pcode ='$pcode'  ";
    }

    $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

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
      <h1  style="text-align:center;color:blue;">Maal Nakasi Register</h1>
      <h3 class="text-center" style="text-align:center;">From:<?php echo $date1  ?> To:   <?php echo $date2  ?></h3>
      <hr width='500px'>

      <span>  </span>

      <span class="text-left"> <?php echo date("m-d-y")  ?> </span>

      <div class="row ">

        <div class="col-6 ">

          <table  id="customers"  class="report-container">

            <thead   class="report-header">
              <tr style="padding-left:120px;">
                <th>Sr#</th>
                <th>Bill#</th>
                <th>Copy#</th>
                <th>Date Stock In</th>
                <th>Years </th>
                <th>Name</th>
                <!-- <th class='urdu'>نام</th> -->
                <th>Items</th>
                <th>QTY</th>
                <th>Out </th>
                <th>Stock</th>


                <th>Days</th>
                <th>Rate</th>
                <th>Total Amount</th>
                <th>Labour</th>
                <th>Details</th>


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
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>

                <th></th>

              </tr>
            </thead>

            <tbody>
              <?php
              $sr = 1 ;
              $qty = 0 ;
              $daysss= 0 ;
              $tamount = 0 ;
              $lab = 0 ;
              while ($row_sum= mysqli_fetch_assoc($result1)) {

                ?>
                <tr>
                  <td>  <?php echo $sr ; ?> </td>
                  <td> <?php echo $row_sum['inv'] ?> </td>
                  <td> <?php echo $row_sum['parchi_no'] ?> </td>

                  <td> <?php echo $row_sum['s_outdate'] ?> </td>
                  <td> <?php echo $row_sum['labyear'] ?> </td>
                  <td> <?php echo $row_sum['pname'] ?> </td>
                  <td class="urdu"> <?php echo $row_sum['ujins'] ?> </td>
                  <td> <?php echo $row_sum['party_nag'] ?> </td>
                  <td> <?php echo $row_sum['sale_nug'] ?> </td>
                  <td> <?php echo $row_sum['remnag'] ?> </td>

                  <td> <?php echo $row_sum['daysss'] ?> </td>
                  <td> <?php echo $row_sum['rateee'] ?> </td>
                  <td> <?php echo $row_sum['saleamount'] ?> </td>

                  <td> <?php echo $row_sum['totallab'] ?> </td>
                  <td> <?php echo $row_sum['msgdetails'] ?> </td>



                </tr>

                <?php
                $sr++;
                $qty +=$row_sum['party_nag'] ;
                $daysss+=$row_sum['daysss'];
                $tamount +=$row_sum['saleamount'];
                $lab +=$row_sum['totallab'];
              }  ?>
              <tr>
                <td colspan="7">Total</td>
                <td> <?php  echo $qty; ?></td>
                <td> <?php  //echo $daysss; ?></td>
                <td></td>
                <td> <?php echo $tamount;  ?> </td>
                <td><?php echo $lab; ?></td>
                <td></td>
                <td></td>
                <td></td>


              </tr>
            </tbody>
            <tfoot class="report-footer">

              <tr >

                <td  colspan='15' class="report-footer-cell">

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
