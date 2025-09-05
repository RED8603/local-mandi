<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 1;
$pro_query = "SELECT code_product FROM product ORDER by code_product  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['code_product'];
  $inv_pro++;
}
?>


<div id="content">
  <div class="grid_container">

    <div class="grid_12 full_block">
      <div class="widget_wrap">
        <div class="widget_top">
          <span class="h_icon list"></span>
          <h6>Form</h6>
        </div>
        <div class="widget_content">
          <h3>View Maal Stock-OUT</h3>

          <form action="php_pro/viewmalout.php" method="post" class="form_container left_label">
            <div class="elem_extend">
              <ul>
                <li>
                  <fieldset>
                    <legend>View out</legend>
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
                          <div class="form_input">


                            <span class="clear"></span>
                          </div>
                        </div>
                        <div class="form_grid_12">
                          <div class="form_input">
                            <div class="form_grid_2 alpha">
                              <input name="code_prod"  type="text" list="stock-in"  onchange="take_party()" id="pcode" autofocus  value="" />
                              <span class="label_intro">Code Party</span>
                            </div>

                            <datalist class="" id="stock-in">
                              <?php

                              $pro_query1 = "select DISTINCT party_code,pname,purchi_no FROM stockin";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
   ?>
                              <option value="<?php echo $pro_row1['party_code'] ?>"><?php echo $pro_row1['pname'] .  $pro_row1['purchi_no'] ?></option>
                              <?php
                                  } ?>
                            </datalist>
                                                      <div class="form_grid_10 alpha">
                              <input name="pname" id="pname"   type="text"/>
                              <span class="label_intro">Party Name </span>
                            </div>
                            <div class="form_grid_2 alpha">
                              <input name="marftcode" id="mcode" onchange="take_marfat();"  type="text"  list="marft" value="" />
                              <span class="label_intro">Code Marfat</span>
                            </div>
                            <datalist class="" id=marft>
                              <?php

                              $pro_query2 = "select DISTINCT marfat_code,mname FROM stockin";
                              $select_pro2 = mysqli_query($con, $pro_query2);
                              while ( $pro_row2 = mysqli_fetch_assoc($select_pro2)) {
   ?>
                              <option value="<?php echo $pro_row2['marfat_code'] ?>"><?php echo $pro_row2['mname'] ?></option>
                              <?php
                                  } ?>
                            </datalist>
                            <div class="form_grid_10 alpha">
                              <input name="mname" id="mmarft_name"  type="text"/>
                              <span class="label_intro">Marfat</span>
                            </div>
                            <div class="form_grid_6 alpha">
                              <input name="date1"  required type="date"/ class="" value="<?php echo date('yy-m-d'); ?>">
                              <span class="label_intro">Month/day/year</span>
                            </div>
                            <div class="form_grid_6 alpha">
                              <input name="date2"  required type="date"/ class="" value="<?php echo date('yy-m-d') ; ?>">
                              <span class="label_intro">Date To </span>
                            </div>
                            <button  class="btn btn-outline-danger"  type="submit" name="save_product" ><span class="urdu">Submit</span></button>

                            <span class="clear"></span>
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
                        Product code
                      </th>
                      <th>
                        Product Name
                      </th>
                      <th>
                        Product Name (URDU)
                      </th>
                      <th>
                        Days
                      </th>
                      <th>
                        Labour
                      </th>
                      <th>
                        Store Karya
                      </th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $fetch_pro ='SELECT * from product order by code_product asc';
                    $run_pro  = mysqli_query($con,$fetch_pro);
                    while ($row_prduct =mysqli_fetch_assoc($run_pro)) {


                      ?>
                      <tr class="gradeX">

                        <td>
                          <?php   echo $row_prduct['code_product']; ?>
                        </td>
                        <td>
                          <?php echo $row_prduct['ename']; ?>
                        </td>
                        <td class="urdu">
                          <?php echo $row_prduct['uname']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['days']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['labour']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['karyaa']; ?>
                        </td>

                        <td class="center">
                          <span><a class="action-icons c-edit" href="#" title="Edit">Edit</a></span><span><a class="action-icons c-delete" href="#" title="delete">Delete</a></span><span><a class="action-icons c-add" href="#" title="Add">Add</a></span><span><a class="action-icons c-approve" href="#" title="Approve">Approve</a></span><span><a class="action-icons c-suspend" href="#" title="Suspend">Suspend</a></span><span><a class="action-icons c-pending" href="#" title="Pending">Pending</a></span><span><a class="action-icons c-Delete" href="#" title="Delete">Delete</a></span>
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
