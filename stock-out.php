<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro =1;
$pro_query = "SELECT 	inv FROM stock_out ORDER by 	inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro =$pro_row['inv'];
  $inv_pro++;
};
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
          <h3>STOCK-OUT</h3>

          <form action="php_pro/stockout.php" method="post" class="form_container ">
            <div class="elem_extend">
              <ul>
                <li>
                  <fieldset>
                    <legend>Add Stock</legend>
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

                          <div class="form_input" >
                            <div class="form_grid_1 alpha p-0">
                              <input  name="code_lab"  type="text"   readonly value="2653560" />
                              <span class="label_intro"> lab.Code</span>
                            </div>
                            <div class="form_grid_2 alpha ">
                              <select class="" name="labour">
                                <option value="0">Select Laber</option>

                                <option value="Labour Account" selected >Labour Account</option>
                              </select>

                            </div>
                            <div class="form_grid_1 ">
                              <input name="laber_years" required   id="yearsout"  type="text"/>
                              <span class="label_intro">Years</span>

                            </div>
                            <div class="form_grid_1 alpha p-0">
                              <input  name="code_inv" required type="text"  onfocusout="oudate();outpcode();outpname();outjins();outpnag();outdays();outparchi();outsnag();outrate();outamount();outlab();outtlab();outremnag();outdetils();chalanout();showbtn();hidebtnsubmint();hidepurchi();hidepurchi1();" id="invout"  value="<?php echo $inv_pro ; ?>" />
                              <span class="label_intro">iNVIOCE</span>
                            </div>
                            <div class="form_grid_2 alpha">
                              <input name="stockdate" class=""  required type="text" id="datsstock" onfocusout="salenagfetch();" value="<?php echo date('yy-m-d');?>"/>
                              <span class="label_intro">year-month-day</span>
                            </div>

                            <div class="form_grid_1"  >
                              <input name="party_code" required   id="party_code" list="part" type="text"/>
                              <span class="label_intro ">Party Code</span>
                            </div>
                            <datalist  id="part" >
                              <?php
                              $pro_query1 = "SELECT * FROM sale_party ";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                ?>
                                <option value="<?php echo $pro_row1['cus_id'] ?> "> <?php echo $pro_row1['cus_name'] ?>  <?php echo $pro_row1['cus_uname'] ?></option>
                              <?php } ?>
                            </datalist>
                            <div class="form_grid_3 alpha" dir="">
                              <input name="pname" required class="" id="partynamestockout"     type="text"/>
                              <span class="label_intro ">Party Name </span>
                            </div>

                            <div class="form_grid_1 alpha"  dir="rtl" >
                              <input name="jins_name" required class="urdu" id="jins_name" style="font-size:15px;"  value=""   type="text"/>
                              <span class="label_intro urdu ">جنس</span>
                            </div>
                            <div class="form_grid_1 alpha"  >
                              <input name="nag_party" required class=""  id="pnag" value=""   type="text"/>
                              <span class="label_intro ">Party NUG</span>
                            </div>
                            <div class="form_grid_1 alpha"  >
                              <input name="nag_party" required class=""  id="totalnag" value=""   type="text"/>
                              <span class="label_intro "> ToTAL NUG</span>
                            </div>
                            <div class="form_grid_1 alpha"  >
                              <input name="days" required class=" "  value="" id="amount_days"   type="text"/>
                              <span class="label_intro  ">Days</span>
                            </div>
                            <div class="form_grid_2 alpha" id='hiideparchi'>
                              <input name="purchi_no" autofocus id="purchi_value" value="0" list="purchino" onfocusout="takestockout();partynameout();partycode();jins();tnag();days_total();rate_stock_out();amount_stockout();labourstockout();total_lab();pnagin();inyear();"  required type="text"/>
                              <span class="label_intro" > Parchi No </span>
                            </div>
                            <div class="form_grid_2 alpha d-none" id="showparchi">
                              <input class="" name="purchi_no1"  id="purchi_value2" value="0" list="purchino"   required type="text"/>
                              <span class="label_intro" > Parchi No Update </span>
                            </div>
                            <datalist  id="purchino" >
                              <?php
                              $pro_query1 = "SELECT * FROM stockin ";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                ?>
                                <option value="<?php echo $pro_row1['purchi_no'] ?> "> <?php echo $pro_row1['stock_id'] ?>  <?php echo $pro_row1['code_inv'] ?></option>
                              <?php } ?>
                            </datalist>

                            <div class="form_grid_2 alpha"  >
                              <input name="salenag" required class="" onfocusout="subnag();required_nag();hide_subbtn();" id="nag_per" value=""   type="text"/>
                              <span class="label_intro ">NUG</span>
                            </div>


                            <div class="form_grid_2 alpha  d-none" >
                              <input name="sale_nagforupdate"  class="" id="sale_nagforupdate" value="0"   type="text"/>
                              <span class="label_intro ">Sale NUG for update</span>
                            </div>



                            <div class="form_grid_2 "  >
                              <input name="rate" required class="" onkeyup="multinag();hide_subbtn();" id="rate" value=""   type="text"/>
                              <span class="label_intro ">Rate</span>
                            </div>
                            <div class="form_grid_2 "  >
                              <input name="tamount" required class=" "  value=""  id="t_amount"  type="text"/>
                              <span class="label_intro ">Amount</span>
                            </div>
                            <span class="clear"></span>





                            <div class="form_grid_2 alpha"  >
                              <input name="laberamount" required class=""  id="laberamo" value="" onkeyup="laber_total()"    type="text"/>
                              <span class="label_intro">Labour Amount</span>
                            </div>
                            <div class="form_grid_2 "  >
                              <input name="tlaber" required class=" "  value="" id="tlaber" type="text"/>
                              <span class="label_intro ">Total Labour</span>
                            </div>
                            <div class="form_grid_2 "  >
                              <input name="totalnagp" required class=" "  value="0" id="inv_nag"   type="text"/>
                              <span class="label_intro ">Total Nag</span>
                            </div>
                            <div class="form_grid_3"  >
                              <input name="msgforcopy"  class=""  value="" id="details"   type="text"/>
                              <span class="label_intro ">Details</span>
                            </div>
                            
                            <div class="form_grid_12" id="fetch_stock">
                            </div>


                          <div class="form_grid_3">

                            <button  class="btn btn-outline-primary"  id="savebtn1" type="submit" name="add_stock" ><span >Save Stock</span></button>
                            <button  class="btn btn-outline-success d-none"  id="updatebtn"   type="submit" name="updatebtn" ><span >Update</span></button>
                          </div>
                          <div class="form_grid_3">
                            <button  class="btn btn-outline-success "  id="rembtn"   type="submit" name="add_stock_print" ><span >Save and print Stock</span></button>
                          </div>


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
                    <th >
                      slip#
                    </th>
                    <th>
                      No #
                    </th>
                    <th>
                      Name
                    </th>

                    <th>
                      Product
                    </th>

                    <th>
                      Party  Nag
                    </th>
                    <th>
                      Days
                    </th>
                    <th>
                      Rate
                    </th>
                    <th>
                      Sale Nag
                    </th>
                    <th>
                      rem. Nag
                    </th>
                    <th>
                      Amount
                    </th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php

                  $fetch_pro ='SELECT * from stock_out order by inv asc';
                  $run_pro  = mysqli_query($con,$fetch_pro);
                  while ($row_prduct =mysqli_fetch_assoc($run_pro)) {


                    ?>
                    <tr class="gradeX">

                      <td>
                        <?php echo $row_prduct['inv']; ?>
                      </td>
                      <td>
                        <?php echo $row_prduct['s_outdate']; ?>
                      </td>
                      <td >
                        <?php echo $row_prduct['parchi_no']; ?>
                      </td>
                      <td >
                        <?php echo $row_prduct['pcode']; ?>
                      </td>
                      <td class="center">
                        <?php echo $row_prduct['pname']; ?>
                      </td>


                      <td class="center" class="urdu">
                        <?php echo $row_prduct['ujins']; ?>
                      </td>

                      <td class="center">
                        <?php   echo $row_prduct['party_nag'] ?>
                      </td>
                      <td class="center">
                        <?php echo $row_prduct['daysss']; ?>
                      </td>
                      <td class="center">
                        <?php echo $row_prduct['rateee']; ?>
                      </td>
                      <td class="center">
                        <?php echo $row_prduct['sale_nug']; ?>
                      </td>
                      <td class="center">
                        <?php echo $row_prduct['remnag']; ?>
                      </td>
                      <td class="center">
                        <?php echo $row_prduct['saleamount']; ?>
                      </td>

                      <td class="center">
                        <span><a class="action-icons c-approve" href="php_pro/printinvstockout.php?inv=<?php echo $row_prduct['inv'];  ?>" original-title="Print">Approve</a></span>
                        <span><a class="action-icons c-edit" href="#" title="Edit">Edit</a></span><span><a class="action-icons c-delete" href="php_pro/delstockout.php?inv=<?php echo $row_prduct['inv'];  ?>&parchino=<?php echo $row_prduct['parchi_no'];  ?>&salenag=<?php echo $row_prduct['sale_nug'];  ?>" title="delete">Delete</a></span><span><a class="action-icons c-add" href="#" title="Add">Add</a></span>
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
<!-- <script type="text/javascript">

</script> -->
<?php require_once 'include/footer.php'; ?>
