<?php


require_once 'include/header.php';
require_once 'include/database.php';



?>


<div id="container " style='margin:100px;'>

    <h3 class="urdu" style="font-size:25px;text-align:center;">سیل بل وصٍاحت</h3>

    <form action="php_pro/get_sale_report.php" method="post" class="form_container left_label">

        <div class="form-row">
            <div class="form-group col-md-6 col-sm-12">
                <span class="label_intro" class="urdu" style="font-size:25px;">Code Party</span>

                <input class="urdu form-control" style="font-size:25px;" name="code_prod" type="text" list="stock-in"
                    id="pcode" autofocus value="" />
            </div>

            <datalist class="" id="stock-in">
                <?php
                              $pro_query1 = "select DISTINCT cus_id,cus_name,cus_uname FROM sale_party";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
   ?>
                <option value="<?php echo $pro_row1['cus_id'] ?>">
                    <?php echo $pro_row1['cus_uname'] .  $pro_row1['cus_name'] ?></option>
                <?php
                                  } ?>
            </datalist>

            <div class="form-group col-md-4 col-sm-12">
                <span class="label_intro" class="urdu" style="font-size:25px;"> Marfat</span>
                <input class="urdu form-control" style="font-size:25px;" list="marft" onkeyup="arabicValue(marftcode)"
                    name="marftcode" type="text" value="" />
            </div>
            <div class="form-group col-md-2">
                <span class="label_intro" class="urdu" style="font-size:25px;"> Veh#</span>
                <input class="urdu form-control" style="font-size:25px;" name="veh" type="text" value="all" />
            </div>
            <datalist class="" id=marft>
                <?php
                              $pro_query2 = "SELECT mname FROM stockin group by mname";
                              $select_pro2 = mysqli_query($con, $pro_query2);
                              while ( $pro_row2 = mysqli_fetch_assoc($select_pro2)) {
                                ?>
                <option value="<?php echo $pro_row2['mname'];?>"><?php echo $pro_row2['mname'];?></option>
                <?php
                                  } ?>
            </datalist>
            <div class="form-group col-md-6 col-sm-12">
                <span class="label_intro" style="font-size:25px;">Month/day/year</span>

                <input name="date1" style="font-size:25px;" required type="date" class="form-control"
                    value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <span class="label_intro" style="font-size:25px;">Date To </span>

                <input name="date2" style="font-size:25px;" required type="date" class="form-control"
                    value="<?php echo date('Y-m-d') ; ?>">
            </div>
            <button class="btn btn-outline-danger" type="submit" name="save_product"><span
                    class="urdu">Submit</span></button>

            <input class='btn btn-success' type="submit" name='save_product' value='PDF'>

            <span class="clear"></span>
        </div>
</div>
</li>



</div>


</form>
</div>
<!-- <script type="text/javascript">

  </script> -->
<?php require_once 'include/footer.php'; ?>