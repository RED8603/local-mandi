<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 1;
$pro_query = "SELECT 	code_inv FROM stockin ORDER by code_inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['code_inv'];
  $inv_pro++;
}

?>
<div id="content" >
  <div class="grid_container">
    <div class="grid_12 full_block">
      <div class="widget_wrap">
        <div class="widget_top P-0" >
          <span class="h_icon list"></span>
          <h6>Input Field</h6>
          <h3 class="urdu" style="font-size:35px;">سیل مال </h3>
        </div>
        <div class="widget_content">
          JINS:
          <input  class="URDU" type="text" name="" id="takejins" value="<?php if(isset($_GET['jins'])){echo $_GET['jins'];}?>">
          NAG:
          <input  class="URDU" type="text" name="" id="nag_party" value="<?php if(isset($_GET['nag'])){echo $_GET['nag'];}?>">
          MARKA:
          <input  class="URDU" type="text" name="" id="marka_p" value="<?php if(isset($_GET['marka'])){echo $_GET['marka'];}?>">
          Total Sale Nag:
          <input  class="URDU" id='tsumnag' type="text" name="" value="0">
          Purchase Rate:
          <input  class="URDU" id="purchrate" onfocusout='takepurchase();' name="prate" type="" value="">
          <form action="php_pro/exp.php" method="post" class="form_container">
            NAME:
            <input  class="URDU" type="" name="pidname" id="name_pur" value="<?php if(isset($_GET['pname'])){echo $_GET['pname'];}?>">
            <input  class="URDU" type="hidden" name="pidid" id="name_id" value="<?php if(isset($_GET['pname'])){echo $_GET['pname'];}?>">

            Total Amount:
            <input  class="URDU" id="tsumamount" type="" name="puramount" value="0">
            Date:
            <input  class="URDU" name="date" type="date" value="<?php echo date('yy-m-d') ?>">


            <ul>

              <li>
                <div class="">
                  <div class="form_input">
                    <div class="form_grid_2 alpha">
                      <input  name="inv_pur" class="URDU" id="pinv"  list="invp" type="text" onfocusout='takepurid();pename();takejinsfun();pnag();pmarkatake();tsalenag();tamountp();p_idfetch();' autofocus  placeholder='Purchaser Inv:' value="<?php if(isset($_GET['inv'])){echo $_GET['inv'];}?>">
                    </div>
                    <input type="hidden" name="pname_ledger" id="takepid" value="">
                    <datalist class="" id="invp">
                      <?php

                      $pro_query1 = "select DISTINCT code_inv,party_code FROM stockin";
                      $select_pro1 = mysqli_query($con, $pro_query1);
                      while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                        ?>
                        <option value="<?php echo $pro_row1['code_inv'] ?>"><?php echo $pro_row1['party_code'] ?></option>
                        <?php
                      } ?>
                    </datalist>
                    <br><br>
                    <div class="form_grid_2 alpha">
                      <input name="munshi1" id="munshi_perc"   type="text" class="urdu p-0 m-0" onfocusout='munshi();sumexptotal();sumexpsumgrandtotal();totavg();takejinslab();takejinscom();'  style="font-size:20px;"    value=""  placeholder="منشیانہ"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="munshi2"  id="munshi_perc1"  type="text" class="urdu p-0 m-0" onfocusout='munshi112();sumexptotal();sumexpsumgrandtotal();totavg();'  style="font-size:20px;"    value="0"  placeholder="منشیانہ"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">منشیانہ  </span>
                    </div>
                    <br><br>
                    <div class="form_grid_2 alpha">
                      <input name="cam1" id="cam_perc" class="urdu p-0 m-0" style="font-size:20px;" type="text" onfocusout='perc();sumexptotal();sumexpsumgrandtotal();totavg();'   placeholder="کمیشن"  />
                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="cam2"  id="inv_w_perc"  class="urdu p-0 m-0" style="font-size:20px;" type="text"   onfocusout='perc1();sumexptotal();sumexpsumgrandtotal();totavg();'  value="0" placeholder="کمیشن" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">کمیشن</span>
                    </div>
                    <br><br>

                    <datalist class="" id="stock-in">
                      <?php

                      $pro_query1 = "select DISTINCT cus_id,cus_name,cus_uname FROM sale_party";
                      $select_pro1 = mysqli_query($con, $pro_query1);
                      while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                        ?>
                        <option value="<?php echo $pro_row1['cus_id'] ?>"><?php echo $pro_row1['cus_name'] .  $pro_row1['cus_uname'] ?></option>
                        <?php
                      } ?>
                    </datalist>
                    <div class="form_grid_2 alpha">
                      <input name="maz1"  id="maz_perc" class="urdu p-0 m-0" onfocusout="mazdori();sumexptotal();sumexpsumgrandtotal();totavg();" style="font-size:20px;"   type="text" placeholder="مزدوری"/>

                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="maz2"  id="maz_perc1" class="urdu p-0 m-0" onfocusout="mazdori1();sumexptotal();sumexpsumgrandtotal();totavg();"  style="font-size:20px;" value="0"  type="text" placeholder="مزدوری"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">مزدوری</span>
                    </div>
                    <br><br>
                    <div class="form_grid_2 alpha">
                      <input name="karya1"   type="text" id="karaya_perc" onfocusout='karaya();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:20px;"    value=""  placeholder="کرایہ"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="karya2"   type="text" id="karaya_perc1" onfocusout='karaya1();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:20px;"    value="0"  placeholder="کرایہ"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">کرایہ</span>
                    </div>
                    <br><br>

                    <div class="form_grid_2 alpha">
                      <input name="mazdori1" id="mazda_perc" onfocusout='oninputmazda();sumexptotal();sumexpsumgrandtotal();totavg();' type="text" class="urdu p-0 m-0" style="font-size:20px;"   placeholder="مزدا"  value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="mazdori2" id="mazda_perc1"  type="text" class="urdu p-0 m-0" style="font-size:20px;"   placeholder="مزدا"  value="0" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">مزدا</span>
                    </div>
                    <br><br>
                    <div class="form_grid_2 alpha">
                      <input name="bardana" id="bardana" onfocusout='bardana_fun();oninputmazda();sumexptotal();sumexpsumgrandtotal();totavg();oninputlocal();' type="text" class="urdu p-0 m-0" style="font-size:20px;"   placeholder="باردانہ "  value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="bardana1" id="bardana1"   onfocusout='bardana_fun1();oninputmazda();sumexptotal();sumexpsumgrandtotal();totavg();oninputlocal();' type="text" class="urdu p-0 m-0" style="font-size:20px;"   placeholder=" باردانہ"  value="0" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">باردانہ </span>
                    </div>
                    <br><br>
                    <div class="form_grid_2 alpha">
                      <input name="mrket1"  id="market_perc" type="text" onfocusout='market();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:20px;"    value=""  placeholder="مارکیٹ فیس	"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="mrket2" id="market_perc1"  type="text" onfocusout='market1()' class="urdu p-0 m-0" style="font-size:20px;"    value="0"  placeholder="مارکیٹ فیس	"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">مارکیٹ فیس </span>
                    </div>
                    <br><br>


                    <div class="form_grid_2 alpha">
                      <input name="sname" id=""  list="store" type="text" class="urdu p-0 m-0"  style="font-size:20px;"    value=""  placeholder="سٹور نام"/>
                    </div>
                    <datalist class="" id="store">
                      <?php

                      $pro_query1 = "select DISTINCT cus_id,cus_uname,cus_name FROM sale_party where 	status='Store'";
                      $select_pro1 = mysqli_query($con, $pro_query1);
                      while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                        ?>
                        <option value="<?php echo $pro_row1['cus_id'] ?>"><?php echo $pro_row1['cus_name'] ?><?php echo $pro_row1['cus_uname'] ?></option>
                        <?php
                      } ?>
                    </datalist>
                    <div class="form_grid_2 alpha">
                      <input name="storeamount"  id="storekarya"  type="text" class="urdu p-0 m-0" onfocusout='sumexptotal();sumexpsumgrandtotal();totavg();'  style="font-size:20px;"    value=""  placeholder="سٹور کرایہ"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">سٹور  </span>
                    </div>
                    <br><br>
                    <div class="form_grid_2 alpha">
                      <input name="name_cusnaqadagi"   type="text" onfocusout='market();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:20px;"    value=""  placeholder="نام"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <input name="naqadamo" id="naqadamo"  type="text" onfocusout='sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:20px;"    value="0"  placeholder="نقد اداہیگی"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">نقد اداہیگی  </span>
                    </div>
                    <br><br>
                    <div class="form_grid_2 alpha">
                      <input name="kharcha" id="kharcha"  type="text" onfocusout='sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:20px;"    value="0"  placeholder="خرچہ"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class='urdu' style="font-size:25px;">خرچہ  </span>
                    </div>
                    <br><br>
                    <button  class="btn btn-outline-danger"  type="submit" name="save_product" ><span class="urdu">Submit</span></button>
                    <span class="clear"></span>

                  </div>
                </div>
              </li>
            </ul>
            Total Exp:
            <input type="" id="texpvalue" name="" value="">
            Total Amount:
            <input type="" id="sumexptotalvalue" name="tamountforpurchaser" value="">
            Avg:
            <input  name="" id="avgidtot" type="" value="">
          </form>
          <div class="grid_12">
            <div class="widget_wrap">
              <div class="widget_top">
                <span class="h_icon blocks_images"></span>
                <h6>Only search filterable table </h6>
              </div>
              <div class="widget_content">
                <table class="display" id="data_tbl_tools">
                  <thead>
                    <tr>
                      <th>
                        Pur-inv
                      </th>
                      <th>
                        Name
                      </th>
                      <th>
                        Name
                      </th>
                      <th>
                        Date
                      </th>
                      <th>
                        NAQAD
                      </th>
                      <th>
                        KHARCHA
                      </th>
                      <th>
                        Total exp
                      </th>


                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $fetch_pro ='SELECT * FROM exp order by id desc';
                    $run_pro  = mysqli_query($con,$fetch_pro);
                    while ($row_prduct=mysqli_fetch_assoc($run_pro)) {


                      ?>
                      <tr class="gradeX">

                        <td>
                          <?php echo $a =$row_prduct['purid']; ?>
                        </td>
                        <td>
                          <?php
                          $b =$row_prduct['exp_date'];
                          $fetchuname ="SELECT * FROM stockin WHERE code_inv='$a' ";
                          $rununame  = mysqli_query($con,$fetchuname);
                          $row_uname =mysqli_fetch_assoc($rununame);
                          echo $unameforeng =$row_uname['party_code'];
                          ?>
                        </td>
                        <td>
                          <?php
                          $b =$row_prduct['exp_date'];
                          $fetchename ="SELECT * FROM sale_party WHERE cus_id='$unameforeng' ";
                          $runename  = mysqli_query($con,$fetchename);
                          $row_ename =mysqli_fetch_assoc($runename);
                          echo   $row_ename['cus_name'];
                          ?>
                        </td>
                        <td>
                          <?php echo $b = $row_prduct['exp_date']; ?>
                        </td>

                          <?php


                           ?>
                           <td class="center">
                             <?php
                          echo   $naqadamo =   $row_prduct['naqadamo'];

                              ?>
                           </td>
                           <td class="center">
                             <?php
                          echo   $kharcha=   $row_prduct['kharcha'];

                              ?>
                           </td>

                        <td class="center">

                          <?php

                           echo    $row_prduct['cams1'] + $row_prduct['karya1'] + $row_prduct['mzdori1'] + $row_prduct['market1']  +  $row_prduct['munshi1'] + $row_prduct['bardana1'] + $row_prduct['storeamount'] +$kharcha + $naqadamo  ?>
                        </td>
                        <td class="center <?php if($_SESSION['status']!=='owner'){echo "d-none";}?>">
                          <span><a class="action-icons c-delete" href="php_pro/dilexp.php?inv=<?php echo  $row_prduct['purid'];; ?>" title="delete">Delete</a></span>
                          <div class="btn_30_dark" >
                            <a title="print with Details" href="php_pro/get_sale_report.php?inv=<?php echo $row_prduct['purid']; ?>">
                              <span class="icon printer_co" ></span><span class="btn_link" ></span></a>
                            </div>
                            <div class="btn_30_blue">
                              <a title="print with Avg" href="php_pro/get_sale_report.php?inv=<?php echo $row_prduct['purid']; ?>&det=viewavg">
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
    </div>

    <?php require_once 'include/footer.php'; ?>
