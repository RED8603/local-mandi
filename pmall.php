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


<div id="content">
  <div class="grid_container">

    <div class="grid_12 full_block">
      <div class="widget_wrap">
        <div class="widget_top">
          <span class="h_icon list"></span>
          <h3 class="urdu" style="font-size:35px;">  ایڈ لدان مال </h3>
        </div>
        <div class="widget_content">

          <form action="php_pro/s-bil.php" method="post" class="form_container left_label">
            <div class="elem_extend">
              <ul>
                <li>
                  <fieldset>
                    <legend>Add new Maal</legend>
                    <?php
                    if(isset($_GET['action'])){
                      // echo $_GET['done'];
                      echo
                      "<div class'hideMe' >
                      $_GET[action]
                      </div>";
                    }
                    ?>
                    <ul>
                      <li>
                        <div class="form_grid_12">

                        </div>
                        <div class="form_grid_12">
                          <div class="form_input">
                            <div class="form_grid_4 alpha">
                              <input name="date"  required type="date" class="" value="<?php echo date('yy-m-d') ; ?>">
                              <span class="urdu" style="font-size:18px">تاریخ </span>
                            </div>
                            <div class="form_grid_2 alpha">
                              <input name="inv"  type="text" class="URDU p-0 m-0" style="font-size:25px;" autofocus  value="<?php echo $inv_pro;  ?>" />
                              <span class="urdu" style="font-size:30px">انوائس نمبر </span>
                            </div>
                            <div class="form_grid_5 alpha">
                              <input name="code_prod" class="URDU p-0 m-0" style="font-size:25px;"  type="text" list="stock-in"  onchange="take_party()" id="pcode" autofocus  value="" />
                              <span class="urdu" style="font-size:30px">کسٹمر </span>
                            </div>

                            <datalist class="" id="stock-in">
                              <?php

                              $pro_query1 = "select DISTINCT cus_id,cus_name,cus_uname FROM sale_party where status ='PURCHASE'";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                ?>
                                <option value="<?php echo $pro_row1['cus_id'] ?>"><?php echo $pro_row1['cus_name'] .  $pro_row1['cus_uname'] ?></option>
                                <?php
                              } ?>
                            </datalist>

                            <div class="form_grid_3 alpha">
                              <input name="mname" id="mcode" class="urdu" style="font-size:25px;" onchange="take_marfat();"  type="text"  list="marft" value="" />
                              <span class="urdu" style="font-size:30px;">معرفت</span>
                            </div>
                            <datalist class="" id=marft>
                              <?php

                              $pro_query2 = "select DISTINCT marfat_id,ename,	uname FROM marfat";
                              $select_pro2 = mysqli_query($con, $pro_query2);
                              while ( $pro_row2 = mysqli_fetch_assoc($select_pro2)) {
                                ?>
                                <option class="urdu" value="<?php echo $pro_row2['uname'] ?>"><?php echo $pro_row2['marfat_id'] ?><?php echo $pro_row2['ename'] ?></option>
                                <?php
                              } ?>
                            </datalist>

                            <div class="form_grid_3 alpha">
                              <input class="urdu" style="font-size:25px;" name="jins"  list="jins"  type="text"/>
                              <span class="urdu" style="font-size:30px;">جنس</span>
                            </div>
                            <datalist class="" id=jins>
                              <?php

                              $pro_query3 = "select DISTINCT code_product,uname,ename FROM product";
                              $select_pro3 = mysqli_query($con, $pro_query3);
                              while ( $pro_row3 = mysqli_fetch_assoc($select_pro3)) {
                                ?>
                                <option value="<?php echo $pro_row3['uname'] ?>"><?php echo $pro_row3['code_product'] ?><?php echo $pro_row3['ename'] ?></option>
                                <?php
                              } ?>
                            </datalist>
                            <div class="form_grid_2 alpha">
                              <input name="nag" class="URDU p-0 m-0" style="font-size:25px;"   type="text"/>
                              <span class="urdu" style="font-size:30px;">نگ </span>
                            </div>
                            <div class="form_grid_2 alpha">
                              <input name="rate" class="URDU p-0 m-0" style="font-size:25px;"   type="text"/>
                              <span class="urdu" style="font-size:30px;">ریٹ </span>
                            </div>
                            <div class="form_grid_2 alpha">
                              <input name="tamount" class="URDU p-0 m-0" style="font-size:25px;"   type="text"/>
                              <span class="urdu" style="font-size:30px;">کل رقم </span>
                            </div>
                            <div class="form_grid_2 alpha">
                              <input name="vno"  class="URDU p-0 m-0" style="font-size:25px;"  type="text"/>
                              <span class="urdu" style="font-size:30px;"> مدرسہ کرایہ</span>
                            </div>

                            <div class="form_grid_2 alpha">
                              <input name="vno"  class="URDU p-0 m-0" style="font-size:25px;"  type="text"/>
                              <span class="urdu" style="font-size:30px;"> ٹیلی فون </span>
                            </div>
                            <div class="form_grid_2 alpha">
                              <input name="marka" class="URDU p-0 m-0" style="font-size:25px;"   type="text"/>
                              <span class="urdu" style="font-size:30px;">م‍‍‍‍‍‍‍‍‍‍‍زدوری </span>
                            </div>
                            <div class="form_grid_4 alpha">
                              <input name="vno"  class="URDU p-0 m-0" style="font-size:25px;"  type="text"/>
                              <span class="urdu" style="font-size:30px;">گاڑی نمبر</span>
                            </div>



                            <span class="clear"></span>
                            <button  class="btn btn-outline-danger"  type="submit" name="save_product" ><span class="urdu">Submit</span></button>
                          </div>
                        </div>
                      </li>


                    </ul>
                    <ul>
                      <li>

                        <div class="form_grid_12">
                          <div class="form_input">

                            <!-- <button type="reset" class="btn_small btn_gray"><span>Reset</span></button>
                            <button type="submit" class="btn_small btn_blue"><span>Submit</span></button>
                            <button type="reset" class="btn_small btn_blue"><span>Reset</span></button>
                            <button type="submit" class="btn_small btn_orange"><span>Submit</span></button>
                            <button type="reset" class="btn_small btn_orange"><span>Reset</span></button> -->
                          </div>
                        </div>
                      </li>
                    </ul>
                  </fieldset>
                </li>
              </ul>

            </div>


          </form>
          <div class="grid_12">
            <div class="widget_wrap">
              <div class="widget_top">
                <span class="h_icon blocks_images"></span>
                <h6>Only search filterable table </h6>
              </div>
              <div class="widget_content">
                <table class="display data_tbl_search">
                  <thead>
                    <tr>
                      <th>
                      INV#
                      </th>
                      <th>
                      Date
                      </th>
                      <th>
                     Name(URDU)
                      </th>
                      <th>
                       MARFAT
                      </th>
                      <th>
                        JINS
                      </th>

                      <th>
                        NAG
                      </th>
                      <th>
                        MARKA
                      </th>
                      <th>
                        VEHCAIL #
                      </th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $fetch_pro ='SELECT * FROM stockin order by code_inv asc';
                    $run_pro  = mysqli_query($con,$fetch_pro);
                    while ($row_prduct =mysqli_fetch_assoc($run_pro)) {


                      ?>
                      <tr class="gradeX">

                        <td>
                          <?php   echo $row_prduct['code_inv']; ?>
                        </td>
                        <td>
                          <?php echo $row_prduct['stockdate']; ?>
                        </td>
                        <td class="urdu">
                          <?php echo $row_prduct['party_code']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['mname']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['ujins']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['nag_party']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['marka']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['vehical']; ?>
                        </td>

                        <td class="center">
                        <span><a class="action-icons c-delete" href="php_pro/dilpur.php?id=<?php   echo $row_prduct['code_inv']; ?>" title="delete">Delete</a></span>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <?php


          if (!$con) {
            echo 'ERROR';
          }
          elseif(isset($_POST['save_product'])) {
            $code_prod = $_POST['code_prod'];
            $ename_prod = $_POST['ename_prod'];
            $uname_prod = $_POST['uname_prod'];
            $days  = $_POST['days'];
            $labour = $_POST['labour'];
            $karaya = $_POST['karaya'];

            $sql="select * from product where (code_product='$code_prod' or ename='$ename_prod' or uname= '$uname_prod');";
            $res=mysqli_query($con,$sql);
            if (mysqli_num_rows($res) > 0) {
              // output data of each row
              $row = mysqli_fetch_assoc($res);
              //echo  $row['cus_id'];
              if ($code_prod==$row['code_product'])
              {
                header("location:product?action=something Error  product  name Already excit");

              }
              elseif($ename_prod==$row['ename'])
              {
                //  echo  $row['uname_prod'];
                header("location:product?action=something Error  product  name Already excit");

                //header("location:../dashboard0?action=Username Already Existe  ");
              }elseif ($uname_prod == $row['uname']) {
                // header("location:../dashboard0?action=name  Already Existe  ");
                header("location:product?action=something Error  product urdu name Already excit");

              }}
              else{
                $query="INSERT INTO product (code_product,ename,uname,days,labour,karyaa) VALUES ('$code_prod','$ename_prod','$uname_prod','$days','$labour','$karaya')";
                $insert = mysqli_query($con, $query) or die(mysqli_error($con));
                if ($insert==1)
                {
                  //echo "data inseret" ;
                  header("location:product?action=Data are Successful Added");

                }

                else
                {
                  //echo " somthing problems";
                  header("location:product?action=somthing wrongs");

                  // header("location:dashboard0?action=somethings problems ");
                }
              }};

              if(isset($_POST['upename_prod'])){
                $uname_prod = $_POST['uname_prod'];
                $u_name =$_POST['u_name'];
                $city_name = $_POST['city_name'];
                $a_no = $_POST['a_no'];
                $v_type= $_POST['v_type'];
                $c_type=$_POST['c_type'];
                $p_no = $_POST['p_no'];
                $balance= $_POST['balance'];
                $str_type=$_POST['str1'];
                $query= "UPename_prod customers_details SET uname_prod='$uname_prod', u_name='$u_name',city_name='$city_name', b_no='$a_no' ,v_type='$v_type', c_type='$c_type' ,c_phone='$p_no', c_balance='$balance',str_type ='$str_type' where id= '$delte_id '";
                if (mysqli_query($con,$query)) {
                  header("location:dashboard0?action=Data are Successful upename_prod");
                }
                else {
                  header("location:dashboard0?action=somthing wrongs");
                }
              }
              ?>

            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- <script type="text/javascript">

  </script> -->
  <?php require_once 'include/footer.php'; ?>
