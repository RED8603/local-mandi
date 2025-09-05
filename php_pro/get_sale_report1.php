
<!-- <h1></h1> -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="print.css">
  <title>Document</title>
  <style media="screen">

  </style>
</head>

<body dir="rtl" >
  <div class="page "  style="width:950px;padding-bottom:12px;" >
    <?php
    $con=mysqli_connect("localhost","concynwx_errorhkdb","aRb)gng%6I4v","concynwx_error_hk");
    mysqli_set_charset($con,"utf8mb4");

    if (isset($_POST['save_product'])) {

      $date1 = $_POST['date1'];

      $date2 = $_POST['date2'];

      $sr_no = $_POST['code_prod'];

      $marfat = $_POST['marftcode'];
      $avgam = $_POST['avgdet'];

      // $select_customer="SELECT * FROM sale_customer WHERE  inv_customer ='$sr_no'";

      // $result2 = mysqli_query($con,$select_customer) or die(mysqli_error($con));
      if ($sr_no =='' and  $marfat =='') {
        $select_purchers ="SELECT * FROM stockin1 WHERE stockdate >= '$date1' AND stockdate <= '$date2'  ";
      }elseif($marfat ==''){
        $select_purchers ="SELECT * FROM stockin1 WHERE stockdate >= '$date1' AND stockdate <= '$date2' and  party_code='$sr_no'  ";
      }elseif($sr_no ==''){
        $select_purchers ="SELECT * FROM stockin1 WHERE stockdate >= '$date1' AND stockdate <= '$date2' and  	mname='$marfat'  ";
      }else{
        $select_purchers ="SELECT * FROM stockin1 WHERE stockdate >= '$date1' AND stockdate <= '$date2' and  	mname='$marfat' and party_code='$sr_no'  ";
      }


      $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

      while ($row1 = mysqli_fetch_assoc($result1)) {

        ?>
        <div class="row">
          <div class="col-6">
            <b><span class="urdu" style="font-size:40px;float:right"> حوالہ نمبر :</span>
              <u><span class="urdu" style="font-size:35px;float:right;"> <?php echo $row1['mname']  ?> </span></u></b>
            </div>
            <div class="col-6">

              <span class="urdu " style="font-size:25px" >تاریخ:<?php echo $row1['stockdate'] ; ?></span></b>
            </div>

            <div class="col-6 urdu ">
              <b>
                <span style="font-size:40px;float:right;"> محترمی جناب:</span>
                <u> <span style="font-size:35px;float:right" > <?php

                $name =  $row1['party_code'];
                $pro_name ="SELECT * FROM sale_party WHERE cus_id='$name' ";
                $selecname = mysqli_query($con, $pro_name);
                $proname = mysqli_fetch_assoc($selecname);
                echo $proname['cus_uname'];
                ?> </span></u>
              </b>
            </div>
            <div class="col-6">
              <span class="urdu" style="font-size:30px;float:right"> <b style="font-size:40px;">مارکہ</b>:<?php echo $row1['marka'] ; ?></span>
              <span class="urdu" style="font-size:30px;float:right"> <b style="font-size:40px;">جنس</b>:<?php echo $row1['ujins'] ; ?></span>

            </div>
          </div>

          <div class="row">
            <div class="col-12 pb-3">
              <table id="customers">
                <tr>
                  <th class="urdu" style=";border:none;border-bottom:2px dotted;">

                  </tr>
                </table>
                <div class="col-12 text-justify ">
                  <span class="urdu float-right " style="padding-left:150px;padding-right:28px;font-size:35px" >  <b>  انوائس نمبر:</b><?php echo $pinv= $row1['code_inv'] ; ?></span>
                  <span class="urdu "   style="padding-left:0;padding-right:-13px;font-size:35px;"> <b> گاڑی نمبر:</b><?php echo $row1['vehical'] ; ?> </span>
                  <span class="urdu "   style="padding-left:0;padding-right:224px;font-size:35px;">  <b> ٹوٹل نگ  </b>:<?php echo $row1['nag_party'] ; ?> </span>
                </div>


              </div>
            </div>
            <?php

            // $select_customer="SELECT * FROM sale_customer WHERE  inv_customer ='$sr_no'";
            // $result2 = mysqli_query($con,$select_customer) or die(mysqli_error($con));

            ?>
            <div class="row " style="padding-bottom:0px;">
              <div class="col-4 pl-0 ">
                <table id="customers" style=";" >
                  <tr>
                    <th class="urdu"  colspan="2"style=""> تفصیل خرچہ</th>
                  </tr>
                  <?php
                  $selectexp ="SELECT * FROM exp1 WHERE exp_date >= '$date1' AND exp_date <= '$date2' and  	purid='$pinv'  ";
                  $resultexp = mysqli_query($con,$selectexp) or die(mysqli_error($con));
                  $rowexp = mysqli_fetch_assoc($resultexp); ?>
                  <tr>
                    <b>
                      <td class="urdu" style="font-size:35px;">
                        کمیشن		</td></b>
                        <td> <b style="font-size:25px;padding:0px"> <?php echo $b= $rowexp['cams1'] ; ?></b></td>
                      </tr>
                      <tr>
                        <b><td class="urdu" style="font-size:35px;">
                          کرایہ	</td></b>
                          <td> <b style="font-size:25px;padding:0px"><?php echo  $a =$rowexp['karya1'] ; ?> </b> </td>
                        </tr>
                        <tr>
                          <b>  <td class="urdu" style="font-size:35px;">مزدوری</td></b>

                          <td>  <b style="font-size:25px;"> <?php echo $c =  $rowexp['mzdori1'] ; ?></b></td>

                        </tr>
                        <tr>
                          <b><td class="urdu" style="font-size:35px;">مارکیٹ فیس</td></b>

                          <td style="font-size:25px;"> <b> <?php echo $d =$rowexp['market1'] ; ?></b></td>

                        </tr>

                        <tr>
                          <b>
                            <td class="urdu" style="font-size:35px;">منشیانہ</td></b>
                            <td> <b style="font-size:25px;"><?php echo $e = $rowexp['munshi'] ; ?></b> </td>

                          </tr>
                          <tr>
                            <b>
                              <td class="urdu" style="font-size:35px;">
                                لوکل
                                کرایہ	</td></b>
                                <td> <b style="font-size:25px;"> <?php echo $f= $rowexp['mazda'] ; ?></b> </td>

                              </tr>
                              <tr>
                                <b>
                                  <td class="urdu" style="font-size:35px;">
                                    سٹور
                                    کرایہ	</td></b>
                                    <td> <b style="font-size:25px;"> <?php
                                    $g=  $rowexp['storeamount'] ;
                                    if ($g > 0 ) {
                                      echo $g=  $rowexp['storeamount'] ;
                                      // code...
                                    }else {
                                      $g = 0 ;
                                    }
                                    ?>
                                  </b></td>

                                </tr>
                                <tr>
                                  <th class="urdu" style="font-size:35px;"> کل خرچہ	</th>

                                  <td> <b style="font-size:25px;"> <?php echo $texp = $a + $b +  $c + $d + $e + $f + $g ; ?> </b> </td>
                                </tr>
                                <tr>
                                  <th colspan="2" style="padding-top:76px;text-align:right;border:none;" class="urdu" ></th>
                                </tr>
                                <tr>
                                  <th class="urdu" style="font-size:35px;">خام رقم	</th>
                                  <td style="font-size:25px;"> <b> <?php
                                  $id = $row1['code_inv']  ;
                                  $selectreqm="SELECT *,sum(rateee * sale_nug) as sum FROM stock_out1 WHERE  purch_inv=$id ";
                                  $salereq = mysqli_query($con,$selectreqm) or die(mysqli_error($con));
                                  $rowreqm = mysqli_fetch_assoc($salereq);
                                  echo  $khamrqm = $rowreqm['sum'];
                                  ?></b></td>
                                </tr>
                                <tr>
                                  <th class="urdu" style="font-size:35px;"> کل خرچہ	</th>
                                  <td style="font-size:25px;"> <b> <?php echo $texp = $a + $b +  $c + $d + $e + $f + $g ; ?></b></td>
                                </tr>
                                <!-- <tr>
                                <th class="urdu" style="font-size:20px;">  نقدادایگی		</th>
                                <td><?php //echo $row1['amount_purchesser'] ; ?></td>

                              </tr> -->
                              <tr>
                                <th class="urdu" style="font-size:35px;"> صافی رقم	</th>
                                <td style="font-size:25px;">  <b> <?php echo $khamrqm  - $texp  ; ?>  </b></td>

                              </tr>

                              <tr>
                                <th colspan="2" style="text-align:right;border:dashed 2px ;"><h2 class="urdu" style="font-size:35px;">دستخط</h2></th>
                              </tr>


                            </table>
                          </div>
                          <div class="col-8 pr-5 pb-0">
                            <table id="customers" style=";" >
                              <tr>

                                <th class="urdu" style=""> نگ</th>

                                <th class="urdu" style=""> ریٹ</th>
                                <th class="urdu" style=""> رقم</th>

                              </tr>
                              <?php
                              $id = $row1['code_inv']  ;

                              $sr_sale = 1 ;
                              $t = 0 ;
                              $nagsum = 0;
                              $select_sale ="SELECT * FROM stock_out1 WHERE  purch_inv=$id ";
                              $sale = mysqli_query($con,$select_sale) or die(mysqli_error($con));
                              while($row_name = mysqli_fetch_assoc($sale)){
                                ?>
                                <tr class="<?php  if($avgam=='avg') { echo 'd-none';
                                } ?>">


                                <td style="padding:0px;"> <b style="font-size:25px;padding:0px;"> <?php  echo   $nag = $row_name['sale_nug']  ?></b> </td>

                                <td style="padding:0px;"> <b style="font-size:25px;padding:0px;"> <?php  echo $rate = $row_name['rateee'] ; ?> </b></td>
                                <td style="padding:0px;"> <b style="font-size:25px;padding:0px;"><?php  echo    $t_amount = $rate * $nag ; ?></b>  </td>


                              </tr>
                              <?php  $sr_sale++;

                              $nagsum  += $row_name['sale_nug'] ;
                              $t  +=  $t_amount;
                            } ?>
                            <?php


                            ?>

                            <tr>
                              <td></td>
                              <td> <b style="font-size:25px;"><?php  echo $nagsum ?></b> </td>
                              <td class='urdu'>  <b><?php
                              if($avgam=='avg'){
                                echo $row1['ujins'];
                              } ?> </b> </td>
                              <td></td>
                              <td> <b style="font-size:25px;"> <?php  echo $t ?></b> </td>
                            </tr>

                          </table>
                        </div>
                      </div>
                      <footer>
                        <h6>Soft:Created by(+923052653560 )Shahzad Arshad (0300-7933903)  </h6>
                      </footer>
                      <script type="text/javascript">
                      // myFunction();
                      // function myFunction(){
                      //   window.print();
                      // }
                      // window.onafterprint = function(e){
                      //   closePrintView();
                      // }
                      //
                      // function closePrintView(){
                      //   window.location.href = '../s-bil';
                      // }
                      </script>

                    </div>

                  </body>
                  </html>
                <?php   }}
                ;

                $con=mysqli_connect("localhost","concynwx_errorhkdb","aRb)gng%6I4v","concynwx_error_hk");
                mysqli_set_charset($con,"utf8mb4");
                if (isset($_GET['inv'])) {?>


                  <!-- inv for each print -->
                  <!DOCTYPE html>
                  <html lang="en">
                  <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <link rel="stylesheet" href="../css/bootstrap.min.css">
                    <link rel="stylesheet" href="print.css">
                    <title>Document</title>
                    <style media="screen">

                    </style>
                  </head>

                  <body dir="rtl" >
                    <div class="page "  style="width:950px;padding-bottom:12px;" >
                      <?php



                      $inv =  $_GET['inv'] ;

                      // $select_customer="SELECT * FROM sale_customer WHERE  inv_customer ='$sr_no'";

                      // $result2 = mysqli_query($con,$select_customer) or die(mysqli_error($con));

                      $select_purchers ="SELECT * FROM stockin1 WHERE code_inv ='$inv'  ";

                      $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

                      while ($row1 = mysqli_fetch_assoc($result1)) {

                        ?>
                        <div class="row">
                          <div class="col-6">
                            <b><span class="urdu" style="font-size:40px;float:right"> حوالہ نمبر :</span>
                              <u><span class="urdu" style="font-size:35px;float:right;"> <?php echo $row1['mname']  ?> </span></u></b>
                            </div>
                            <div class="col-6">

                              <span class="urdu " style="font-size:25px" >تاریخ:<?php echo $row1['stockdate'] ; ?></span></b>
                            </div>

                            <div class="col-6 urdu ">
                              <b> <span style="font-size:40px;float:right;"> محترمی جناب:</span>
                                <u> <span style="font-size:35px;float:right" > <?php    $name =  $row1['party_code'];
                                $pro_name ="SELECT * FROM sale_party WHERE cus_id='$name' ";
                                $selecname = mysqli_query($con, $pro_name);
                                $proname = mysqli_fetch_assoc($selecname);
                                echo $proname['cus_uname']; ?> </span></u></b>
                              </div>
                              <div class="col-6">
                                <span class="urdu" style="font-size:30px;float:right"> <b style="font-size:40px;">مارکہ</b>:<?php echo $row1['marka'] ; ?></span>
                                <span class="urdu" style="font-size:30px;float:left"> <b style="font-size:40px;">جنس</b>:<?php echo $row1['ujins'] ; ?></span>

                              </div>
                            </div>


                            <div class="row">
                              <div class="col-12 pb-3">
                                <table id="customers">
                                  <tr>
                                    <th class="urdu" style=";border:none;border-bottom:2px dotted;">
                                    </th>
                                  </tr>
                                </table>
                                <div class="col-12 text-justify ">
                                  <span class="urdu float-right " style="padding-left:150px;padding-right:28px;font-size:35px" >  <b>  انوائس نمبر:</b><?php echo $pinv= $row1['code_inv'] ; ?></span>
                                  <span class="urdu "   style="padding-left:0;padding-right:-13px;font-size:35px;"> <b> گاڑی نمبر:</b><?php echo $row1['vehical'] ; ?> </span>
                                  <span class="urdu "   style="padding-left:0;padding-right:224px;font-size:35px;">  <b> ٹوٹل نگ  </b>:<?php echo $row1['nag_party'] ; ?> </span>
                                </div>


                              </div>
                            </div>
                            <?php

                            // $select_customer="SELECT * FROM sale_customer WHERE  inv_customer ='$sr_no'";
                            // $result2 = mysqli_query($con,$select_customer) or die(mysqli_error($con));

                            ?>
                            <div class="row " style="padding-bottom:0px;">
                              <div class="col-4 pl-0 ">
                                <table id="customers" style=";" >
                                  <tr>
                                    <th class="urdu"  colspan="2"style=""> تفصیل خرچہ</th>
                                  </tr>
                                  <?php
                                  $selectexp ="SELECT * FROM exp1 WHERE 	purid='$pinv'  ";
                                  $resultexp = mysqli_query($con,$selectexp) or die(mysqli_error($con));
                                  $rowexp = mysqli_fetch_assoc($resultexp); ?>
                                  <tr>
                                    <b>
                                      <td class="urdu" style="font-size:35px;">
                                        کمیشن		</td></b>
                                        <td> <b style="font-size:25px;padding:0px"> <?php echo $b= $rowexp['cams1'] ; ?></b></td>
                                      </tr>
                                      <tr>
                                        <b><td class="urdu" style="font-size:35px;">
                                          کرایہ	</td></b>
                                          <td> <b style="font-size:25px;padding:0px"><?php echo  $a =$rowexp['karya1'] ; ?> </b> </td>
                                        </tr>
                                        <tr>
                                          <b>  <td class="urdu" style="font-size:35px;">مزدوری</td></b>

                                          <td>  <b style="font-size:25px;"> <?php echo $c =$rowexp['mzdori1'] ; ?></b></td>

                                        </tr>
                                        <tr>
                                          <b><td class="urdu" style="font-size:35px;">مارکیٹ فیس</td></b>

                                          <td style="font-size:25px;"> <b> <?php echo $d =$rowexp['market1'] ; ?></b></td>

                                        </tr>

                                        <tr>
                                          <b>
                                            <td class="urdu" style="font-size:35px;">منشیانہ</td></b>
                                            <td> <b style="font-size:25px;"><?php echo $e = $rowexp['munshi'] ; ?></b> </td>

                                          </tr>
                                          <tr>
                                            <b>
                                              <td class="urdu" style="font-size:35px;">
                                                لوکل
                                                کرایہ	</td></b>
                                                <td> <b style="font-size:25px;"> <?php echo $f=  $rowexp['mazda'] ; ?></b> </td>

                                              </tr>
                                              <tr>
                                                <b>
                                                  <td class="urdu" style="font-size:35px;">
                                                    سٹور
                                                    کرایہ	</td></b>
                                                    <td> <b style="font-size:25px;"> <?php
                                                    $g=  $rowexp['storeamount'] ;
                                                    if ($g > 0 ) {
                                                      echo $g=  $rowexp['storeamount'] ;
                                                      // code...
                                                    }else {
                                                      $g = 0 ;
                                                    }
                                                    ?>
                                                  </b></td>

                                                </tr>
                                                <tr>
                                                  <th class="urdu" style="font-size:35px;"> کل خرچہ	</th>

                                                  <td> <b style="font-size:25px;"> <?php echo $texp = $a + $b +  $c + $d + $e + $f + $g ; ?> </b> </td>
                                                </tr>
                                                <tr>
                                                  <th colspan="2" style="padding-top:30px;text-align:right;border:none;" class="urdu" ></th>
                                                </tr>
                                                <tr>
                                                  <th class="urdu" style="font-size:35px;">خام رقم	</th>
                                                  <td style="font-size:25px;"> <b> <?php
                                                  $id = $row1['code_inv']  ;
                                                  $selectreqm="SELECT *,sum(rateee * sale_nug) as sum FROM stock_out1 WHERE  purch_inv=$id ";
                                                  $salereq = mysqli_query($con,$selectreqm) or die(mysqli_error($con));
                                                  $rowreqm = mysqli_fetch_assoc($salereq);
                                                  echo  $khamrqm = $rowreqm['sum'];
                                                  ?></b></td>
                                                </tr>
                                                <tr>
                                                  <th class="urdu" style="font-size:35px;"> کل خرچہ	</th>
                                                  <td style="font-size:25px;"> <b> <?php echo $texp = $a + $b +  $c + $d + $e + $f + $g ; ?></b></td>
                                                </tr>
                                                <!-- <tr>
                                                <th class="urdu" style="font-size:20px;">  نقدادایگی		</th>
                                                <td><?php //echo $row1['amount_purchesser'] ; ?></td>

                                              </tr> -->
                                              <tr>
                                                <th class="urdu" style="font-size:35px;"> صافی رقم	</th>
                                                <td style="font-size:25px;">  <b> <?php echo $khamrqm  - $texp  ; ?>  </b></td>

                                              </tr>

                                              <tr>
                                                <th colspan="2" style="text-align:right;border:dashed 2px ;"><h2 class="urdu" style="font-size:35px;">دستخط</h2></th>
                                              </tr>


                                            </table>
                                          </div>
                                          <div class="col-8 pr-5 pb-0">
                                            <div class="row">
                                              <?php
                                              $id = $row1['code_inv']  ;

                                              $sr_sale = 1 ;
                                              $t = 0 ;
                                              $nagsum = 0;
                                              $select_sale ="SELECT * FROM stock_out1 WHERE  purch_inv=$id ";
                                              $sale = mysqli_query($con,$select_sale) or die(mysqli_error($con));
                                              $sr  = 0 ;
                                              while($row_name = mysqli_fetch_assoc($sale)){
                                                ?>
                                                <?php if (isset($_GET['det'])) {
                                                  $_GET['det'] ;
                                                }
                                                ?>

                                                <div class="col-3">
                                                  <table id="customers" style=";" >

                                                    <tr  style="<?php if ($sr > 3) {
                                                      echo "display:none;";
                                                    } ?>">
                                                    <th  style="padding:0px;font-size:18px;" class="urdu" style=""> نگ</th>
                                                    <th  style="padding:0px;font-size:18px;" class="urdu" style=""> ریٹ</th>
                                                    <th  style="padding:0px;font-size:18px;" class="urdu" style=""> رقم</th>
                                                  </tr>

                                                  <tr class="  <?php
                                                  $_GET['det'] ;
                                                  if ($_GET['det'] =="viewavg") {
                                                    echo 'd-none';
                                                  }
                                                  ?> ">

                                                  <td style="padding:0px;" > <b style="font-size:18px;padding:0px;"> <?php  echo   $nag = $row_name['sale_nug'] ; ?></b> </td>
                                                  <td style="padding:0px;"> <b style="font-size:18px;padding:0px;"> <?php  echo $rate = $row_name['rateee'] ; ?> </b></td>
                                                  <td style="padding:0px;"> <b style="font-size:18px;padding:0px;"><?php  echo    $t_amount = $rate * $nag ; ?></b>  </td>

                                                </tr>
                                                <?php  $sr_sale++;

                                                $nagsum  += $row_name['sale_nug'] ;
                                                $t  +=  $t_amount;
                                                $sr++;
                                                ?>
                                              </table>
                                            </div>
                                          <?php  }
                                          ?>

                                        </div>
                                        <table class="table">
                                          <thead>
                                            <tr>
                                              <th></th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <tr>
                                              <td class="urdu">ٹوٹل نگ </td>
                                              <td> <b style="font-size:18px;"><?php  echo $nagsum ?></b> </td>
                                              <td class="urdu"><b style="font-size:25px;"> <?php
                                              if (isset($_GET['det']) =='viewavg') {
                                                echo $row1['ujins'];
                                              }
                                              ?> </b>   </td>
                                              <td class="urdu">خام رقم	</td>
                                              <td> <b style="font-size:18px;"> <?php  echo $t ?></b> </td>
                                            </tr>
                                          </tbody>
                                        </table>

                                      </div>



                                    </table>

                                  </div>
                                  <footer>
                                    <h6>Soft:Created by(+923052653560 )Shahzad Arshad (0300-7933903)  </h6>
                                  </footer>
                                  <script type="text/javascript">
                                  // myFunction();
                                  // function myFunction(){
                                  //   window.print();
                                  // }
                                  // window.onafterprint = function(e){
                                  //   closePrintView();
                                  // }
                                  //
                                  // function closePrintView(){
                                  //   window.location.href = '../s-bil';
                                  // }
                                  </script>



                                </div>

                              </body>
                              </html>
                            <?php   }}
                            ; ?>
