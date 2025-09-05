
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
      <h1 class="urdu text-center"> اگراہی شیٹ <?php echo $date  ?></h1>
      <span>  </span>
      <span class="text-left"> <?php echo date("m-d-y")  ?> </span>

      <div class="row ">
        <div class="col-12 pl-0">
          <table id="customers"  style=";">
            <tr>
              <th class="urdu" style="width:25px;">#</th>
              <tH class="urdu" style="width:150px;">تاریخ</th>
                <th class="" style="padding:0px;margin:0px;width:25px;">inv#</th>
                <th class="urdu" style="">نام</th>
                <th class="urdu" style="">جمع</th>
                <th class="urdu" style="">کل رقم</th>
              </tr>
              <?php
              $pro_seleparty ="SELECT * FROM rec_agari  where date_cr='$date'  group by cus_cr ORDER by 	date_cr  ASC";
              $select_party = mysqli_query($con, $pro_seleparty);
              $sr = 1 ;
              $amo_sum=0;
              while ($row_party = mysqli_fetch_assoc($select_party)){
                ?>
                <tr>
                  <td class="urdu"> <?php echo $sr; ?> </td>
                  <td > <?php echo $row_party['date_cr']; ?> </td>

                  <td class="urdu"> <?php echo $row_party['inv_cr']; ?> </td>
                  <td class="urdu"> <?php
                  $namecus= $row_party['cus_cr'];
                  $pro_name ="SELECT * FROM sale_party  where cus_id='$namecus'";
                  $selectname = mysqli_query($con, $pro_name);
                  $rowname = mysqli_fetch_assoc($selectname);
                  echo  $rowname['cus_uname'];
                  ; ?> </td>
                  <td class="urdu"> <?php echo $row_party['amo_cr']; ?> </td>

                  <td dir="ltr" class="urdu"><?php echo $amo_sum += $row_party['amo_cr']; ?></td>
                </tr>
                <?php
                // code...
                $sr++;
              }
              ?>
              <tr>
                <td class="urdu" colspan="5">ٹوٹل رقم</td>
                <td class="urdu">   <?php echo $amo_sum; ?> </td>
              </tr>
              <tfoot class="report-footer">

                <tr >

                  <td  colspan='10' class="report-footer-cell">

                    <div class="footer-info">

                      <div class="">

                        <p>Developed By<a  style="color:blue;"href="https://usman.thewebconcept.com/" target="_blank">M.Usman 03052653560 </a>© 2020</p>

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
