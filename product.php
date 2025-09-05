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

    <div class="grid_11 full_block">
      <div class="widget_wrap">
        <div class="widget_top">
          <span class="h_icon list"></span>
          <h6>Form</h6>
        </div>
        <div class="widget_content">
          <form action="" method="post" class="form_container left_label">
            <div class="elem_extend">
              <ul>
                <li>
                  <fieldset>
                    <legend class="urdu" style='font-size:25px;'>
                  نیو جنس
                      </legend>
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
                        <div class="row">
                        <div class="col-10">
                        <div class="form-row">
                            <div class="form-group col-md-1">
                            <span class="urdu" style='font-size:25px;font-weight:bold;'> کوڈ جنس</span>
                            <input   class="" name='code_prod' list="product" style='font-size:20px;font-weight:bold;' value="<?php echo $inv_pro; ?>"  id='item'   type="text"/>
                            </div>
                          <div class="form-group col-md-2">
                            <span class="urdu" style="font-size:25px;font-weight:bold;">نام انگلش</span>
                              <input name="ename_prod"  style="font-size:20px;" required type="text"/>
                            </div>
                            <div class="form-group col-md-3">
                                <span class="urdu" style="font-size:25px;font-weight:bold;">نام جنس</span>
                              <input name="uname_prod" style="font-size:20px;" required class="urdu"  onkeyup="arabicValue(text1)" id="text1"  type="text"/>
                            </div>
                            <div class="form-group col-md-1">
                                <span class="urdu" style="font-size:25px;font-weight:bold;">کمیشن</span>
                              <input name="com" style="font-size:20px;" required class="urdu"   type="text"/>
                            </div>
                            <div class="form-group col-md-1">
                                <span class="urdu" style="font-size:25px;font-weight:bold;">مزدوری</span>
                              <input name="lab" style="font-size:20px;" required class="urdu"   type="text"/>
                            </div>
                            <div class="form-group col-md-1">
                                <span class="urdu" style="font-size:25px;font-weight:bold;">مارکیٹ</span>
                              <input name="market" style="font-size:20px;" required class="urdu"   type="text"/>
                            </div>
                            <div class="form-group col-md-1">
                                <span class="urdu" style="font-size:25px;font-weight:bold;">منشیانہ</span>
                              <input name="mun" style="font-size:20px;" required class="urdu"   type="text"/>
                            </div>

                            <div class="form-group col-md-1">
                                <span class="urdu" style="font-size:25px;font-weight:bold;">کرایہ</span>
                              <input name="kar" style="font-size:20px;" required class="urdu"   type="text"/>
                            </div>
                            <div class="form-group col-md-1 pl-5">
                              <span class="urdu" style="font-size:25px;font-weight:bold;">Save</span>

                              <button  class="btn btn-outline-danger"  type="submit" name="save_product" ><span class="urdu">Submit</span></button>
                            </div>

                          </div>
                        </div>
                      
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
                          کمیشن
                        </th>
                        <th>
                          مزدوری
                        </th>
                        <th>
                          کرایہ
                        </th>
                        <th>
                          منشیانہ
                        </th>
                        <th>
                          مارکیٹ
                        </th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php

                      $fetch_pro ='SELECT * from product order by code_product desc';
                      $run_pro  = mysqli_query($con,$fetch_pro);
                      while ($row_prduct =mysqli_fetch_assoc($run_pro)) {


                        ?>
                        <tr class="gradeX">

                          <td>
                            <?php echo $row_prduct['code_product']; ?>
                          </td>
                          <td>
                            <?php echo $row_prduct['ename']; ?>
                          </td>
                          <td class="urdu">
                            <?php echo $row_prduct['uname']; ?>
                          </td>
                          <td class="center">
                            <?php echo $row_prduct['com']; ?>
                          </td>
                          <td class="center">
                            <?php echo $row_prduct['labour']; ?>
                          </td>
                          <td class="center">
                            <?php echo $row_prduct['karyaa']; ?>
                          </td>
                          <td class="center">
                            <?php echo $row_prduct['mun']; ?>
                          </td>
                          <td class="center">
                            <?php echo $row_prduct['market']; ?>
                          </td>

                          <td class="center">
                            <span><a class="action-icons c-edit" href="#" title="Edit">Edit</a></span><span><a class="action-icons c-delete" href="php_pro/delproduct.php?inv=<?php echo $row_prduct['code_product'] ; ?>" title="delete">Delete</a></span>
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
              $com  = $_POST['com'];
              $kar  = $_POST['kar'];
              $mun  = $_POST['mun'];
              $market  = $_POST['market'];
              $lab = $_POST['lab'];
             echo $sql="SELECT * from product where code_product=$code_prod ";
              $res=mysqli_query($con,$sql);
              if (mysqli_num_rows($res) > 0) {
                echo "matched";
               $row = mysqli_fetch_assoc($res);
               $code = $row['code_product'];
              if($code_prod==$code){
                 $delpro ="DELETE FROM product WHERE code_product=$code_prod";
                if (mysqli_query($con,$delpro)){
                    $query="INSERT INTO product (code_product,ename,uname,labour,karyaa,com,mun,market) 
                    VALUES ('$code_prod','$ename_prod','$uname_prod','$lab','$kar','$com','$mun','$market')";
                    if (mysqli_query($con,$query) or die(mysqli_error($con)))
                    { 
                      header("location:product?action=Data are Successful Updated");
                    }
                  }
                  }
                 }
                else{
                  // echo "not matched";
                  $query="INSERT INTO product (code_product,ename,uname,labour,karyaa,com,mun,market) VALUES ('$code_prod','$ename_prod','$uname_prod','$lab','$kar','$com','$mun','$market')";
                  if (mysqli_query($con, $query) or die(mysqli_error($con)))
                  {
                    header("location:product?action=Data are Successful Added");
                  }
                  else
                  {
                    header("location:product?action=somthing wrongs");
                  }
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
