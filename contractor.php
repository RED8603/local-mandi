<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 1000;
$pro_query = 'SELECT * from sale_party where status="contractor" order by cus_id asc';
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['cus_id'];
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
          <h3>Add new Contractor</h3>

          <form action="" method="post" class="form_container left_label">
            <div class="elem_extend">
              <ul>
                <li>
                  <fieldset>
                    <legend>Add jins</legend>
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
                            <div class="form_grid_2 alpha">
                              <input name="code_cus" required type="text"   value="<?php echo $inv_pro ; ?>" id="cus_id"   <?php if ($_SESSION['status']!=='owner'){echo "readonly";}?> onfocusout="partyname();unameparty();addparty();cityname();phn();datep();takeamount();hidebtnsubmint();showbtn();"  />
                              <span class="label_intro">Code contractor</span>
                            </div>
                            <div class="form_grid_5 alpha">
                              <input name="name" autofocus id="cusname" required type="text"/>
                              <span class="label_intro">Name</span>
                            </div>
                            <div class="form_grid_5 alpha">
                              <input name="uname"  dir="rtl" onkeyup="arabicValue(text1)" id="text1" class="urdu" required type="text"/>
                              <span class=" urdu  "  style="font-size:25px;color:black;"> نام   </span>
                            </div>
                            <div class="form_grid_6 alpha" dir="  "  >
                              <input name="add" required class=""  id="address"    type="text"/>
                              <span class="label_intro ">Address</span>
                            </div>
                            <div class="form_grid_6 alpha"  >
                              <input name="city" required class="" id="namecity"   type="text"/>
                              <span class="label_intro ">City</span>
                            </div>
                            <div class="form_grid_6 alpha" dir="  "  >
                              <input name="phone" required class=" " id="phnno"   type="text"/>
                              <span class="label_intro ">Phone#</span>
                            </div>
                            <div class="form_grid_6 "  >
                              <input name="date" required class="datepicker" id="dateparty"  value="<?php echo date("d-m-y") ?>"   type="text"/>
                              <span class="label_intro ">Date</span>
                            </div>
                            <div class="form_grid_3 alpha"  >
                              <input name="ope_amount" required class=" " id="opamount" value=""   type="text"/>
                              <span class="label_intro ">Opening Amount</span>
                            </div>
                            <div class="form_grid_3 alpha"  >
                              <select class="" name="type_currancy">
                                <option value="rs">Rs(Pakistan)</option>
                              </select>
                            </div>

                            <span class="clear"></span>
                            <button  class="btn btn-outline-danger" id="rembtn" type="submit" name="save_product" ><span class="urdu">Submit</span></button>
                            <button  class="d-none btn btn-outline-success" id="updatebtn"  type="submit" name="update_product" ><span class="urdu">Update</span></button>


                          </div>
                        </div>
                      </li>
                      <li>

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
                        Contractor code
                      </th>
                      <th>
                        Contractor Name
                      </th>
                      <th class="urdu">

                        نام
                      </th>
                      <th>
                        Address
                      </th>
                      <th>
                        City
                      </th>
                      <th>
                        Phone#
                      </th>
                      <th>
                        Opening Amount
                      </th>
                      <th>
                        Currency-type
                      </th>
                      Amount

                      <th>
                        Date
                      </th>
                      <th>
                        Amount
                      </th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $fetch_pro ='SELECT * from sale_party where status="contractor" order by cus_id asc';
                    $run_pro  = mysqli_query($con,$fetch_pro);
                    while ($row_prduct =mysqli_fetch_assoc($run_pro)) {


                      ?>
                      <tr class="gradeX">

                        <td>
                          <?php   echo $row_prduct['cus_id']; ?>
                        </td>
                        <td>
                          <?php echo $row_prduct['cus_name']; ?>
                        </td>
                        <td class="urdu">
                          <?php echo $row_prduct['cus_uname']; ?>
                        </td>
                        <td >
                          <?php echo $row_prduct['cus_add']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['cus_city']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['cus_phone']; ?>
                        </td>

                        <td class="center">
                          <?php echo $row_prduct['op_amount']; ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['curancy_type']; ?>
                        </td>
                        <td class="center">
                          <?php   echo $row_prduct['cus_date'] ?>
                        </td>
                        <td class="center">
                          <?php echo $row_prduct['amo']; ?>
                        </td>

                        <td class="center <?php if ($_SESSION['status']!=='owner'){echo "d-none";}?>">
                          <span><a class="action-icons c-edit" href="#" title="Edit">Edit</a></span><span><a class="action-icons c-delete" href="php_pro/delsaleparty.php?inv=<?php  echo $row_prduct['cus_id'] ?>" title="delete">Delete</a></span>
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
            $code_cus = $_POST['code_cus'];
            $name = $_POST['name'];
            $uname = $_POST['uname'];

            $add= $_POST['add'];
            $city =$_POST['city'];
            $phone = $_POST['phone'];
            $date = $_POST['date'];
            $ope_amount = $_POST['ope_amount'];

            $type_currancy= $_POST['type_currancy'];
            $amo= $_POST['amo'];


            $sql="select * from sale_party where (cus_id='$code_cus' or cus_name='$name' or cus_uname = '$uname' )";
            $res=mysqli_query($con,$sql);
            if (mysqli_num_rows($res) > 0) {
              // output data of each row
              $row = mysqli_fetch_assoc($res);
              //echo  $row['cus_id'];
              if ($code_cus==$row['cus_id'])
              {
                header("location:contractor?action=something Error  contractor  Code Already excit");

              }
              elseif($name==$row['cus_name'])
              {
                //  echo  $row['uname_prod'];
                header("location:contractor?action=something Error  contractor  name Already excit");

                //header("location:../dashboard0?action=Username Already Existe  ");
              }
              elseif($uname==$row['cus_uname'])
              {
                //  echo  $row['uname_prod'];
                header("location:contractor?action=something Error  contractor  name Already excit");

                //header("location:../dashboard0?action=Username Already Existe  ");
              }
            }
            else{
              $query="INSERT INTO sale_party(cus_id,cus_name,cus_uname,cus_add,cus_city,cus_phone,op_amount,curancy_type,amo,cus_date,status) VALUES ('$code_cus','$name','$uname','$add','$city','$phone','$ope_amount',
                '$type_currancy','$amo','$date','contractor')";
                $insert = mysqli_query($con, $query) or die(mysqli_error($con));
                if ($insert==1)
                {
                  //echo "data inseret" ;
                  header("location:contractor?action=Data are Successful Added");

                }

                else
                {
                  //echo " somthing problems";
                  header("location:contractor?action=somthing wrongs");

                  // header("location:dashboard0?action=somethings problems ");
                }
              }};
              if(isset($_POST['update_product'])){
                $code_cus= $_POST['code_cus'];
                $name = $_POST['name'];
                $uname = $_POST['uname'];

                $add= $_POST['add'];
                $city =$_POST['city'];
                $phone = $_POST['phone'];
                $date = $_POST['date'];
                $ope_amount = $_POST['ope_amount'];

                $query="UPDATE sale_party SET  cus_name='$name',cus_uname='$uname', cus_add='$add' ,cus_city='$city',cus_phone='$phone',cus_date='$date',op_amount='$ope_amount'
                where cus_id='$code_cus'";
                if (mysqli_query($con,$query)) {
                  header("location:contractor?action=Data are Successful update");
                }
                else {
                  header("location:contractor?action=somthing wrongs");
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
