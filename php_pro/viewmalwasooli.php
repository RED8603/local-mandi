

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
    $mcode = $_POST['marftcode'];

    if ($pcode=='' and  $mcode==''){
      $select_purchers ="SELECT * FROM stockin WHERE stockdate >='$date1' AND stockdate <='$date2'";
    }elseif($mcode=='') {
      $select_purchers ="SELECT * FROM stockin WHERE stockdate >='$date1' AND stockdate <='$date2' and party_code ='$pcode'  ";
    }else{
      $select_purchers ="SELECT * FROM stockin WHERE stockdate >='$date1' AND stockdate <='$date2' and party_code ='$pcode' and  marfat_code='$mcode' ";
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
      <h1  style="text-align:center;color:blue;">MAAL WASOOLI REGISTER</h1>
      <h3 class="text-center" style="text-align:center">From:   <?php echo $date1  ?> To:   <?php echo $date2  ?></h3>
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
                <th>Days</th>
                <th>Rate</th>
                <th>Total Amount</th>
                <th>Labour</th>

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
                  <td> <?php echo $row_sum['code_inv'] ?> </td>
                  <td> <?php echo $row_sum['purchi_no'] ?> </td>

                  <td> <?php echo $row_sum['stockdate'] ?> </td>
                  <td> <?php echo $row_sum['laber_years'] ?> </td>
                  <td> <?php echo $row_sum['pname'] ?> </td>
                  <td class="urdu"> <?php echo $row_sum['ujins'] ?> </td>
                  <td> <?php echo $row_sum['nag_party'] ?> </td>
                  <td> <?php echo $row_sum['days'] ?> </td>
                  <td> <?php echo $row_sum['rate'] ?> </td>
                  <td> <?php echo $row_sum['tamount'] ?> </td>

                  <td> <?php echo $row_sum['tlaber'] ?> </td>

                </tr>

                <?php
                $sr++;
                $qty +=$row_sum['nag_party'] ;
                $daysss+=$row_sum['days'];
                $tamount +=$row_sum['tamount'];
                $lab +=$row_sum['tlaber'];
              }  ?>
              <tr>
                <td colspan="7">Total</td>
                <td> <?php  echo $qty; ?></td>
                <td> <?php  //echo $daysss; ?></td>
                <td></td>
                <td> <?php echo $tamount;  ?> </td>
                <td><?php echo $lab; ?></td>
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
