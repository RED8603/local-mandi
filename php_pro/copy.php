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



        <p>   <b> Name:  </b><?php echo $pro_row['pname'] ?> </p>
        <p>  <b>Slip#:</b>  <?php echo $pro_row['purchi_no'] ?> </p>
        <p>   <b>Jins:</b>  <?php echo $pro_row['ujins'] ?> </p>
        <p>   <b>Total Nag:</b>  <?php echo $pro_row['nag_party'] ?> </p>

        <table id="customers"  dir="rtl" >


          <h4><span style="float:right;margin-top:-140px;">Date:<?php echo date('y-m-d')?></span> </h4>
          <?php
          $select_purchi1 ="SELECT * FROM stock_out WHERE parchi_no ='$date1'  ";

          $select_pro1 = mysqli_query($con, $select_purchi1);
          ?>
          <tr >
            <th>#Sr</th>

            <th class="urdu" style="font-size:15px;">تاریخ</th>
            <th class="urdu" style="font-size:18px;">کل دن</th>

            <th class="urdu" style="font-size:18px;">کل نگ</th>


            <th class="urdu"  style="font-size:18px;">ریٹ</th>
            <th class="urdu"  style="font-size:18px;">رقم</th>

          </tr>
          <?php

          $pur = 1 ;
          $rate = 0 ;
          $t_nag = 0 ;
          $t_bal = 0 ;

          while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {

            ?>
            <tr>
              <td>  <?php echo $pur; ?> </td>

              <td  >  <?php echo $pro_row1['s_outdate']; ?> </td>

              <td>  <?php echo $pro_row1['daysss']; ?> </td>

              <td>  <?php echo $pro_row1['sale_nug'] ; ?> </td>
              <td>  <?php echo $pro_row1['rateee'] ; ?>  </td>

              <td>  <?php echo $pro_row1['saleamount'] ?> </td>

            </tr>
            <?php
            $t_nag+= $pro_row1['sale_nug'] ;
            $t_bal += $pro_row1['saleamount'] ;
            $rate+=$pro_row1['rateee'];
            $pur++ ;
          };
          ?>
          <tr>
            <td colspan="3" class="urdu" style="font-size:18px;" >کل نگ</td>
            <td> <?php echo $t_nag ; ?> </td>
            <td>  <?php echo $rate ; ?> </td>
            <td> <?php echo $t_bal; ?> </td>

          </tr>

        </table>
        <?php
        $select_lab ="SELECT * FROM stockin WHERE   	purchi_no='$date1' ";

        $selectpro = mysqli_query($con, $select_lab);
        $lab_row = mysqli_fetch_assoc($selectpro);

        $sesum_lab ="SELECT * FROM stock_out WHERE parchi_no='$date1' ";

        $selectsumlab = mysqli_query($con, $sesum_lab);
        $sumlab= mysqli_fetch_assoc($selectsumlab);
        $tlab = ($lab_row['laberamount'] * 2) *  $sumlab['sale_nug'];

        ?>
        <br>
        <b><span>Labour</span>  </b>  <u><?php echo $tlab ; ?> </u>
        <br>
        <b><span>Gra.Tot</span>  </b>  <u><?php echo $tlab +  $t_bal; ?> </u>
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
