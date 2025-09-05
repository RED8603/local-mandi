
<!-- <h1></h1> -->
<?php //error_reporting(0); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <!-- <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css"> -->

  <link rel="stylesheet" href="print.css">
  <title>mrshan67</title>
  <style media="screen">
  </style>
</head>

<body dir="rtl">
  <?php
  require_once '../include/database.php';

  if (isset($_GET['btn_cash'])) {

    $date = $_GET['date'];


    ?>
    <div class="page"  style="width:907px;" >
      <h1 class="urdu text-center"> سیل مال جنس رپورٹ  <?php echo $date  ?></h1>
      <span>  </span>
      <span class="text-left"> <?php echo date("m-d-y")  ?> </span>

      <div class="row ">
        <div class="col-12 pl-0">
          <table id="customers"  style=";">

            <?php
            $pro_seleparty ="SELECT * FROM stock_out  where s_outdate='$date'  group by pname ORDER by 	s_outdate  ASC";
            $select_party = mysqli_query($con, $pro_seleparty);
            $sr = 1 ;
            $amo_sum_grandsum=0;
            while ($row_party = mysqli_fetch_assoc($select_party)){
              ?>
              <tr>
                <th class="urdu" style="text-align:right" colspan="3"><?php
                $namecus= $row_party['pname'];
                $pro_name ="SELECT * FROM sale_party  where cus_id='$namecus'";
                $selectname = mysqli_query($con, $pro_name);
                $rowname = mysqli_fetch_assoc($selectname);
                echo  $rowname['cus_uname'];
                ; ?></th>
                <tr>
                  <th class="urdu" style="">جنس</th>
                  <th class="urdu" style="">نگ</th>
                  <th class="urdu" style="">کل رقم</th>
                </tr>

              </tr>
              <?php
              $projins="SELECT *,sum(sale_nug) as nag,sum( sale_nug *(laagana + (rateee - diff_kata))) as amo  FROM stock_out  where pname='$namecus'  group by ujins ORDER by 	s_outdate  ASC";
              $selectjins = mysqli_query($con, $projins);

              $amo_sum=0;
              while ($rowjins = mysqli_fetch_assoc($selectjins)){ ?>
                <tr>

                  <td class="urdu"><?php echo $rowjins['ujins']; ?>  </td>
                  <td class="urdu"> <?php echo $rowjins['nag']; ?> </td>

                  <td dir="ltr" class="urdu"><?php
                  echo $amo_sum += $rowjins['amo'];
                  $amo_sum_grandsum+=$rowjins['amo']; ?></td>
                </tr>
                <?php
                // code...
                $sr++;
              }}
              ?>
              <tr>
                <td class="urdu" colspan="2">ٹوٹل رقم</td>
                <td class="urdu">   <?php echo $amo_sum_grandsum; ?> </td>
              </tr>
              <tfoot class="report-footer">

                <tr >

                  <td  colspan='6' class="report-footer-cell">

                    <div class="footer-info">

                      <div class="">

                        <p>Developed By<a  style="color:blue;"href="https://usman.thewebconcept.com/" target="_blank">Soft By Muhammad Usman whatsapp :+923052653560 </a>© 2020</p>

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
