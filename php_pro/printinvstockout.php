<?php
require_once '../include/database.php';
if (isset($_GET['inv'])) {
  $date1 = $_GET['inv'];

  $select_purchi ="SELECT * FROM stock_out WHERE   inv='$date1' ";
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
    <!-- <div class="page"   > -->

    <div class="" dir="ltr" style="width:325px;">


      <div class="page-header" style="text-align:center;width:325px;" >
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
      <!-- <div class="page-footer" style="text-align:center;width:325px;">
      <p>Soft contact<a href="https://usman.thewebconcept.com/" class="text-dark" target="_blank">whatsapp :+923052653560 </a>© 2020</p>

    </div> -->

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



      <p style="margin-top:0px;margin-bottom:0px;"><b> Name: </b> <span class="urdu"> <?php
        $uname = $pro_row['pname'];
        $selectuname ="SELECT cus_uname FROM sale_party WHERE   cus_name='$uname' ";

        $select_pro1 = mysqli_query($con,$selectuname);
        $pro_row1 = mysqli_fetch_assoc($select_pro1);
      echo  $pro_row1['cus_uname'];

       ?> </p></span>
      <p style="margin-top:0px;margin-bottom:0px;">   <b> Inv#: </b><?php echo $pro_row['inv'] ?> </p>
      <p style="margin-top:0px;margin-bottom:0px;">   <b>Slip#:</b>  <?php echo $pro_row['parchi_no'] ?> </p>
      <p style="margin-top:0px;margin-bottom:0px;">   <b>Jins:</b>  <?php echo $pro_row['ujins'] ?> </p>
      <p style="margin-top:0px;margin-bottom:0px;">   <b>Total Nag:</b>  <?php echo $pro_row['sale_nug'] ?> </p>

      <table id="customers"  dir="rtl" >


        <h4><span  style="float:right;margin-top:-122px;">Date:<?php echo date('d-m-y')?></span> </h4>
        <?php
        $select_purchi1 ="SELECT * FROM stockout_details WHERE inv_stockout='$date1'  ";
        $select_pro1 = mysqli_query($con, $select_purchi1);
        ?>
        <tr >
          <th>#Sr</th>

          <th class="urdu" style="font-size:15px;">مارکہ</th>
          <th class="urdu" style="font-size:18px;">چلان
            نمبر</th>

            <th class="urdu" style="font-size:18px;">نگ</th>


            <th class="urdu"  style="font-size:18px;">کمرہ
              نمبر</th>

              <th class="urdu"  style="font-size:18px;">ريک نمبر</th>


            </tr>
            <?php

            $pur = 1 ;
            $rate = 0 ;
            $t_nag = 0 ;
            $t_bal = 0 ;

            while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
              if ($pro_row1['sale_nag']  != 0 ) {

                ?>
                <tr>
                  <td>  <?php echo $pur; ?> </td>

                  <td  >  <?php echo $pro_row1['marka']; ?> </td>

                  <td>  <?php echo $pro_row1['chalan']; ?> </td>
                  <td>  <?php echo $pro_row1['sale_nag'] ; ?> </td>
                  <td>  <?php echo $pro_row1['room'] ?> </td>
                  <td>  <?php echo $pro_row1['rack'] ?> </td>


                </tr>
                <?php
                $t_nag+= $pro_row1['sale_nag'] ;

                $rate+=  $pro_row1['nag']   - $pro_row1['sale_nag']  ;
                $pur++ ;
              }};
              ?>
              <tr>
                <td colspan="3" class="urdu" style="font-size:18px;" >کل نگ</td>
                <td> <?php echo $t_nag ; ?> </td>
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
            Deliver To:<?php echo $pro_row['msgdetails'] ?>
            <br>
            Date/Time:<?php
            date_default_timezone_set("Asia/Karachi");
            echo date("h:i:sa") ?>
            <br>
            <br>
            Signature:<hr>
            <br>
            <span class="urdu">شکايت کي صورت ميں رابطہ
              کريں  </span><span> <?php  echo  $phn ?> </span>

              <p>Soft contact<a href="https://usman.thewebconcept.com/" class="text-dark" target="_blank">whatsapp:+923052653560 </a>© 2020</p>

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
        <script type="text/javascript">
        // myFunction();
        // function myFunction(){
        //   window.print();
        // }
        window.onafterprint = function(e){
        closePrintView();
        }

        function closePrintView(){
          window.location.href = '../stock-out';
        }
        </script>
      </body>
      </html>
    <?php   }  ?>
