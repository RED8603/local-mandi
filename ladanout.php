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
          <h3 class="urdu" style="font-size:35px;">  ایڈ لدان مال </h3>
        </div>
        <div class="widget_content">

          <form action="php_pro/c-bill.php" method="post" class="form_container">


            <input  class="URDU"  type="date" onfocusout="remnag();" name="date" value="<?php echo date('yy-m-d') ?>">
            <ul>

              <li>
                <div class="">
                  <div class="form_input">
                    <div class="form_grid_1 alpha">
                      <span class="urdu" style="font-size:30px">Inv#</span>

                      <input name="cus_inv" class="urdu p-0 m-0" style="font-size:20px;" type="text"   value="<?php echo $inv_pro ; ?>" />

                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px">کیٹگری</span>
                      <input name="name" class="urdu p-0 m-0" style="font-size:20px;" type="text" list="stock-in"  onfocusout="take_party()" id="pcode"   value="" />
                    </div>


                    <div class="form_grid_2 alpha">
                      <span class="urdu " style="font-size:30px;">گاڑی نمبر </span>
                      <input name="nag"  id="nag" class="urdu p-0 m-0" onkeyup="check_nag();" style="font-size:20px;"   type="text"/>
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px">پارٹی</span>
                      <input name="name" class="urdu p-0 m-0" style="font-size:20px;" type="text" list="stock-in"  onfocusout="take_party()" id="pcode"   value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;"> پروڈکٹ</span>
                      <input name="diffamount" id="diffam" onfocusout="sumdiff();"  type="text" class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">مقدار</span>
                      <input name="lgana"   type="text" id='lgana' class="urdu p-0 m-0" style="font-size:20px;"    value="10" />
                    </div>
                    <div class="form_grid_1 alpha">
                      <span class="urdu" style="font-size:30px;">ریٹ</span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;"> چندا مسجد</span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">کرایہ</span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                        ٹیلی فون
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                    م‍‍‍‍‍‍‍‍‍‍‍زدوری
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                  جگا ٹیکس
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                  سوتری
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                  باردانہ
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                  صدقہ
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                  قربانی
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>

                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                  کل خرچہ
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>

                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
                 لدان خرید رقم
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
                    </div>
                    <div class="form_grid_2 alpha">
                      <span class="urdu" style="font-size:30px;">
              ٹوٹل
                      </span>
                      <input name="rate"   type="text" id="rate" onfocusout='t_amount_nag();hide_btn();show_btn();' class="urdu p-0 m-0" style="font-size:20px;"    value="" />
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
                          <th>Lagana</th>
                          <th>Total amount</th>
                          <th>Diff</th>
                          <th>Wasoli</th>
                          <th>Jins</th>
                          <th>Munshi Name</th>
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
