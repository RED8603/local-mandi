<?php
require_once '../include/database.php';
if (isset($_POST['btn'])) {
  $date1 = $_POST['date1'];

  $select_purchi ="SELECT * FROM stockin WHERE   	purchi_no ='$date1' ";
  $select_pro = mysqli_query($con, $select_purchi);
  $pro_row = mysqli_fetch_assoc($select_pro);
  ?>
  <!-- <h1></h1> -->

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css"> -->

    <link rel="stylesheet" href="print.css">
    <title>mrshan67:</title>

  </head>
  <body dir="" >
    <!-- <div class="page"   style="width:907px;"> -->

    <div class="" dir="ltr">


      <div class="page-header" style="text-align: center">
        <h3 class="" style="text-align:center;border:1px solid;">

          <?php
          echo  $tital ;
          echo "<br />";
          echo $add;
          echo "<br />";
          echo $phn;      ?>
        </h3>
        <button class="pbtn" style="border-radius:6px;  background-color:rgb(67, 215, 67); /* Green */

        border: none;
        color: white;
        padding: 6px;
        text-align: center;
        text-decoration: none;
        margin: 4px 2px;
        cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
      </div>
      <div class="page-footer" style="text-align:center;">
        <p>Soft contact<a href="https://usman.thewebconcept.com/" class="text-dark" target="_blank">whatsapp :+923052653560 </a>© 2020</p>

      </div>

      <thead>
        <tr>
          <td>
            <!--place holder for the fixed-position header-->
            <div class="page-header-space">

            </div>
          </td>
        </tr>
      </thead>
      <tbody>



        <p>   <b> Name: </b><?php echo $pro_row['pname'] ?> </p>
        <p>  <b>Slip#:</b>  <?php echo $pro_row['purchi_no'] ?> </p>
        <p>   <b>Jins:</b>  <?php echo $pro_row['ujins'] ?> </p>
        <p>   <b>Total Nag:</b>  <?php echo $pro_row['nag_party'] ?> </p>

        <table id="customers"  dir="rtl" >


          <h4><span style="float:right;margin-top:-140px;">Date:<?php echo date('y-m-d')?></span> </h4>
          <?php
          $select_purchi1 ="SELECT * FROM stockin_details
          WHERE stockin_details.purchi='$date1' GROUP BY marka,chalan,room,rack";
          $select_pro1 =mysqli_query($con, $select_purchi1);
          ?>
          <tr >
            <th>#Sr</th>

            <th class="urdu" style="font-size:15px;">مارکہ</th>
            <th class="urdu" style="font-size:18px;">چلان
              نمبر</th>

              <th class="urdu" style="font-size:18px;">نگ</th>


              <th class="urdu"  style="font-size:18px;">نکاسي
                مال</th>
                <th class="urdu"  style="font-size:18px;">بقايا</th>
                <th class="urdu"  style="font-size:18px;">کمرہ
                  نمبر</th>

                  <th class="urdu"  style="font-size:18px;">ريک نمبر</th>


                </tr>
                <?php

                $pur = 1 ;
                $rate = 0 ;
                $t_nag = 0 ;
                $t_bal = 0 ;

                while ($pro_row1=mysqli_fetch_assoc($select_pro1)) {
                  $rm =  $pro_row1['room'];
                  $ra =  $pro_row1['rack'];
                  $sal =  $pro_row1['sale_nag'];
                  $ma = $pro_row1['marka'];
                  $cha = $pro_row1['chalan'];


                    $pro_query2="SELECT *,SUM(sale_nag) AS snag FROM stockout_details  WHERE  marka='$ma' and chalan='$cha' and room='$rm' and rack='$ra'
                    ";
                    $select_pro2 = mysqli_query($con, $pro_query2);
                    $pro_row2 = mysqli_fetch_assoc($select_pro2);
                  ?>
                  <tr>
                    <td>  <?php echo $pur; ?> </td>

                    <td  >  <?php echo $pro_row1['marka']; ?> </td>

                    <td>  <?php echo $pro_row1['chalan']; ?> </td>

                    <!-- actuale nag -->  <td>  <?php echo $pro_row1['nag'] ; ?> </td>
                    <!-- sale nag -->    <td>  <?php echo $remnag =$pro_row2['snag'] ; ?>  </td>
                    <!-- remain nag -->  <td> <?php echo $remnagamo=$sal - $pro_row2['snag'] ;  ?> </td>
                    <td>  <?php echo $pro_row1['room'] ?> </td>
                    <td>  <?php echo $pro_row1['rack'] ?> </td>


                  </tr>
                  <?php
                  $t_nag+= $pro_row1['sale_nag']  ;
                  $t_bal += $remnag;
                  $rate+= $remnagamo ;
                  $pur++ ;
                };
                ?>
                <tr>
                  <td colspan="3" class="urdu" style="font-size:18px;" >کل نگ</td>
                  <td> <?php echo $t_nag ; ?> </td>
                  <td>  <?php echo $t_bal ; ?> </td>
                  <td> <?php echo  $rate; ?> </td>
                  <td colspan="2"></td>

                </tr>

              </table>
              <?php
              $select_lab ="SELECT * FROM stockin WHERE   	purchi_no='$date1' ";

              $selectpro = mysqli_query($con, $select_lab);
              $lab_row = mysqli_fetch_assoc($selectpro);

              $sesum_lab ="SELECT sum(totallab) as lab FROM stock_out WHERE   	parchi_no='$date1' ";

              $selectsumlab = mysqli_query($con, $sesum_lab);
              $sumlab= mysqli_fetch_assoc($selectsumlab);
              $tlab = $lab_row['tlaber'] +  $sumlab['lab'];

              ?>
              <br>

            </tbody>
            <tfoot>
              <tr>
                <td>
                  <!--place holder for the fixed-position footer-->
                  <div class="page-footer-space"></div>
                </td>
              </tr>
            </tfoot>


          </table>

        </div>
        <!-- </div> -->

      </body>
      </html>
    <?php   }  ?>
