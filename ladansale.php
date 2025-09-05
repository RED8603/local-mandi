<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 1;
$pro_query = "SELECT 	inv FROM stock_out ORDER by inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['inv'];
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

          NAME:
          <input  class="URDU" id="name" type="text" name="" value="<?php if(isset($_GET['pname'])){echo $_GET['pname'];}?>">
          JINS:
          <input  class="URDU" id="takejins" type="text" name="" value="<?php if(isset($_GET['jins'])){echo $_GET['jins'];}?>">
          NAG:
          <input  class="URDU" type="text" name="" id="nag_party" value="<?php if(isset($_GET['nag'])){echo $_GET['nag'];}?>">
          MARKA:
          <input  class="URDU" id="marka_p" type="text" name="" value="<?php if(isset($_GET['marka'])){echo $_GET['marka'];}?>">
          Total Sale Nag:
          <input  class="URDU" id='tsumnag' type="text" name="" value="0">
          Total Amount:
          <input  class="URDU" id="tsumamount" type="text" name="" value="0">
          Total Diffrence:
          <input  class="URDU" id="tsumdiffamount" type="text" name="" value="0">
          REMAINING NAG:
          <input  class="URDU" id="reamount" type="text" name="" value="0">

          <form action="php_pro/c-bill.php" method="post" class="form_container">
            <div class="form_grid_2 alpha">
              <input  class="URDU" id="pinv"  type="text" list="invp" autofocus  onfocusout='pname();takejinsfun();pnag();pmarkatake();tsalenag();tamountp();tdiff();cusjins();markajins();takecurnchallan();' placeholder="Purchasr inv no" name="purinv" value="<?php if(isset($_GET['inv'])){echo $_GET['inv'];}?>">
            </div>
            <datalist class="" id="invp">
              <?php
              $pro_query1 = "select DISTINCT code_inv,party_code FROM stockin ";
              $select_pro1 = mysqli_query($con, $pro_query1);
              while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                ?>
                <option value="<?php echo $pro_row1['code_inv'] ?>"><?php echo $pro_row1['party_code'] ; ?></option>
                <?php
              } ?>
            </datalist>
            <input  class="URDU"  type="date" onfocusout="remnag();" name="date" value="<?php echo date('yy-m-d') ?>">
            <ul>

              <li>
                <div class="">
                  <div class="form_input">
                    <div class="form_grid_1 alpha">
                      <span class="urdu" style="font-size:30px">کسٹمر</span>

                      <input name="cus_inv" class="urdu p-0 m-0" style="font-size:20px;" type="text"   value="<?php echo $inv_pro ; ?>" />

                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px">کسٹمر</span>
                      <input name="name" class="urdu p-0 m-0" style="font-size:20px;" type="text" list="stock-in"  onfocusout="take_party()" id="pcode"   value="" />
                    </div>

                    <datalist class="" id="stock-in">
                      <?php

                      $pro_query1 = "select DISTINCT cus_id,cus_name,cus_uname FROM sale_party where status='SALE'";
                      $select_pro1 = mysqli_query($con, $pro_query1);
                      while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                        ?>
                        <option value="<?php echo $pro_row1['cus_id'] ?>"><?php echo $pro_row1['cus_name'] .  $pro_row1['cus_uname'] ?></option>
                        <?php
                      } ?>
                    </datalist>
                    <div class="form_grid_1 alpha">
                      <span class="urdu " style="font-size:30px;">نگ </span>
                      <input name="nag"  id="nag" class="urdu p-0 m-0" onkeyup="check_nag();" style="font-size:20px;"   type="text"/>
                    </div>
                    <div class="form_grid_1 alpha">
                      <span class="urdu" style="font-size:30px;">ریٹ</span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>

                    <div class="form_grid_1 alpha">
                      <span class="urdu" style="font-size:30px;">کل رقم</span>
                      <input name="tamount" id="tamount" onfocusout='tsumfetch()' type="text" class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <button  class="btn btn-outline-danger"  id="hidbtn" type="submit" name="save_product" ><span class="urdu">Submit</span></button>
                    <button  class="btn btn-outline-success d-none" id="showbtn"  type="submit" name="save_next" ><span class="urdu">Save And Next</span></button>
                    <span class="clear"></span>
                    <div class="" >
                      <table class="display ">
                        <thead>
                          <th>inv</th>
                          <th>Cus</th>
                          <th>Nag</th>
                          <th>Rate</th>
                          <th>Total amount</th>
                          <th>Del </th>
                        </thead>
                        <tbody id="take_by_per">

                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>
              </li>

            </ul>
          </form>
        </div>

    </div>
  </div>
</div>

<?php require_once 'include/footer.php'; ?>
