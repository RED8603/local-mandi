<?php
require_once 'include/header.php';
$con=mysqli_connect("localhost","concynwx_errorhkdb","aRb)gng%6I4v","concynwx_error_hk");
mysqli_set_charset($con,"utf8mb4");
?>
<div id="content" dir="rtl" class="p-0 m-0">
  <div class="grid_container">
    <div class="grid_11 full_block m-0">
      <div class="widget_content " >
      <div class="grid_12">
            <div class="widget_wrap">
              <div class="widget_content">
                <table class="display " id="data_tbl_tools">
                  <thead>
                    <tr>
                      <th>
                        INV#
                      </th>

                      <th>
                        Date
                      </th>

                      <th>
                        Name
                      </th>

                      <th>
                        Marfat
                      </th>
                      <th >
                        Jins
                      </th>

                      <th>
                        Marka
                      </th>
                      <th>
                        Veh#
                      </th>
                      <th>
                        Nag
                      </th>
                      <th>
                        Amount
                      </th>
                      <th>
                        Exp
                      </th>
                      <th>
                        Credit Amount
                      </th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $fetch_pro ='SELECT * from stockin1 order by code_inv asc';
                    $run_pro  = mysqli_query($con,$fetch_pro);

                    while ($row_prduct =mysqli_fetch_assoc($run_pro)) {


                      ?>
                      <tr class="gradeX">

                        <td>
                          <?php   echo $invexp = $row_prduct['code_inv']; ?>
                        </td>

                        <td>
                          <?php echo $row_prduct['stockdate']; ?>
                        </td>

                        <td  class="urdu">
                          <?php
                          echo $name= $row_prduct['party_code'];
                          // $namep ="SELECT * from sale_party where cus_id='$name'";
                          // $namep  = mysqli_query($con,$namep);
                          // $rowname =mysqli_fetch_assoc($namep);
                          // echo    $rowname['cus_uname'] .
                          // $rowname['cus_name']    ;

                          ?>
                        </td>
                        <td class="urdu">
                          <?php echo $row_prduct['mname']; ?>
                        </td>

                        <td class="center" class="urdu">
                          <?php echo $row_prduct['ujins']; ?>
                        </td>
                        <td class="center" class="urdu">
                          <?php echo $row_prduct['marka']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['vehical']; ?>
                        </td>
                        <td class="center">
                          <?php   //echo $row_prduct['nag_party'] ?>
                        </td>

                        <td class="center">
                          <?php
                          $namexp ="SELECT sum(cams1 + mzdori1+ karya1+mazda+market1+ munshi) as sumexp from exp1 where purid='$invexp'";
                          $namexp  = mysqli_query($con,$namexp);
                          $rowexp =mysqli_fetch_assoc($namexp);
                          echo $sumexp= $rowexp['sumexp']   ; ?>
                        </td>
                        <td class="center">
                          <?php


                          echo  $rowexp['sumexp'];
                          ?>
                        </td>
                        <td dir="ltr"> <?php  //echo$row_prduct['saleamountexp'] ?> </td>
                        <?php  $_SESSION['status'] ?>
                        <td class="center <?php if($_SESSION['status']!=='owner'){echo "d-none";}?>">
                          <span><a class="action-icons c-edit" href="#" title="Edit">Edit</a></span>
                          <div class="btn_30_dark">
                            <a href="php_pro/get_sale_report1.php?inv=<?php echo $row_prduct['code_inv']; ?>">
                              <span class="icon printer_co"></span><span class="btn_link"></span></a>
                            </div>
                          </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

          </div>

        </div>
      </div>
    </div>
    <!-- <script type="text/javascript">

  </script> -->
  <?php require_once 'include/footer.php'; ?>
