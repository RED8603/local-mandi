<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro =1;
$pro_query = "SELECT 	code_inv FROM stockin ORDER by 	code_inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro =$pro_row['code_inv'];
  $inv_pro++;
};
?>
<div id="content" dir="rtl" class="p-0 m-0">
  <div class="grid_container">
    <div class="grid_11 full_block m-0">
      <div class="widget_content " >
        <form action="" method="post" class="form_container">
          <div class="elem_extend">
            <ul>
              <li class="m-0 p-0">
                <fieldset class="p-0 m-0">
                  <legend>Add Stock <input width="150px" type="text" list="pending" >
                  </legend>
                  <datalist  id="pending" >
                    <?php
                    $pro_query1 = "SELECT * FROM exp where karya1=0 ";
                    $select_pro1 = mysqli_query($con, $pro_query1);
                    while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                      ?>
                      <option value="<?php echo $pro_row1['purid'] ?>"><?php echo $pro_row1['purid'] ?></option>
                    <?php } ?>
                  </datalist>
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
                    <li class="p-0 m-0">
                      <div class="form_grid_12">
                        <div class="form_input">

                          <div class="form_grid_1 alpha p-0">
                            <span class="urdu" style='font-size:16px;'>انوائس </span>
                            <input style='font-size:16px;'   name="inv"<?php if ($_SESSION['status']!=='owner'){echo "readonly";}?> required type="text"
                            onfocusout='pename();takejinsfun();pnag();puename();takemarft();takemarka();tvahno();tmunshi();takemuns1();takecom();takecom1();takelab();takelab2();takekarya();takemarkt();takemarket1();takelcl();takemaz();takestorename();takestoreamo();takenaqdi();taketlagan();taketdif();taketexp();takegrandamo();takecurnchallan();takekhamamo();' id="pinv"   value="<?php echo $inv_pro ;?>" />
                          </div>
                          <div class="form_grid_2 alpha">
                            <span class="urdu" style='font-size:16px;'>تاریخ</span>
                            <input name="date" style='font-size:16px;' autofocus class="datepicker"  required id="stockdate" type="text"
                            value="<?php
                            $original_date = date('Y-m-d');
                            // Creating timestamp from given date
                            $timestamp = strtotime($original_date);
                            // Creating new date format from that timestamp
                            $new_date = date("d-m-Y", $timestamp);
                            echo $new_date; // Outputs: 31-03-2019
                            ?>"/>
                          </div>
                          <div class="form_grid_1"  >
                            <span class="urdu" style='font-size:16px;'>کسٹمر</span>
                            <input name="code_pur" class="urdu" style='font-size:16px;' required   id="party_code" list="part" type="text"/>
                          </div>
                          <div class="form_grid_2"  >
                            <span class="  urdu" style='font-size:16px;'>نام</span>
                            <input name="name" class="urdu" style='font-size:16px;' readonly required   id="part_name"  type="text"/>
                          </div>
                          <datalist  id="part" >
                            <?php
                            $pro_query1 = "SELECT * FROM sale_party where status='PURCHASE' ";
                            $select_pro1 = mysqli_query($con, $pro_query1);
                            while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                              ?>
                              <option value="<?php echo $pro_row1['cus_id'] ?>"> <?php echo $pro_row1['cus_name'] ?><?php echo $pro_row1['cus_uname'] ?></option>
                            <?php } ?>
                          </datalist>
                          <div class="form_grid_2 alpha" >
                            <span class="  urdu" style='font-size:16px;'>معرفت</span>
                            <input name="mname" style='font-size:16px;' class="urdu" list="marfat" 
                            onkeyup="arabicValue(marfat_id)"   id="marfat_id" value=""  type="text"/>
                          </div>

                          <datalist  id="marfat" >
                            <?php
                            $mar_query = "SELECT * FROM sale_party where status='PURCHASE'";
                            $select_mar = mysqli_query($con, $mar_query);
                            while ($mar_row = mysqli_fetch_assoc($select_mar)) {
                              ?>
                              <option value="<?php echo $mar_row['cus_uname'];?>"> <?php echo $mar_row['cus_name'] ?><?php echo $mar_row['cus_id'] ?></option>
                            <?php } ?>
                          </datalist>
                          <div class="form_grid_1 alpha"  >
                            <span class="urdu" style='font-size:16px;'>جنس</span>
                            <input name="jins"  class="urdu" style='font-size:16px;'onClick="" id="jins_code" value=""  list="jinsss" type="text"/>
                          </div>

                          <datalist  id="jinsss" >
                            <?php
                            $jisn_query = "SELECT * FROM product ";
                            $select_jins = mysqli_query($con,$jisn_query);
                            while ($jins_row = mysqli_fetch_assoc($select_jins)) {
                              ?>
                              <option value="<?php echo $jins_row['uname'] ?>"> <?php echo $jins_row['ename'] ?>  <?php echo $jins_row['code_product'] ?></option>
                            <?php } ?>
                          </datalist>
                          <div class="form_grid_1 alpha"  >
                            <span class=" urdu" style='font-size:16px;' >مارکہ</span>
                            <input name="marka"  list="marka_list"  class=" "id="markain" style='font-size:16px;' value=""    type="text"/>
                          </div>

                          <datalist  id="marka_list" >
                            <?php
                            $marka_query = "SELECT marka FROM stockin group by marka";
                            $select_marka = mysqli_query($con,$marka_query);
                            while ($marka_row = mysqli_fetch_assoc($select_marka)) {
                              ?>
                              <option value="<?php echo $marka_row['marka'] ?>"><?php echo $marka_row['marka'] ?></option>
                            <?php } ?>
                          </datalist>
                          <div class="form_grid_1 alpha"  >
                            <span class="  urdu" style='font-size:16px;'>نگ</span>
                            <input name="nag" required class="" style='font-size:16px;' id="tsumnag" value=""   type="text"/>
                          </div>
                          <div class="form_grid_1 alpha"  >
                            <span class="  urdu" style='font-size:16px;'>گاڈی نمبر</span>
                            <input name="vno" required class="" id="vahin" style='font-size:16px;' value=""   type="text"/>
                          </div>
                          <span class="clear"></span>
                          <form class="form_container" id="saleform" name="form1" method="post" dir="rtl">
                            <div class="form_grid_1 alpha"  >
                              <span class=" urdu" style='font-size:16px;'>inv</span>
                              <input  class="edit-btn" onkeyup='taketlagan();taketdif();taketexp();takegrandamo();takecurnchallan();takekhamamo();takesalenag();'   id="invi"  style='font-size:16px;'  value=""   type="text"/>
                            </div>

                            <div class="form_grid_3 alpha">
                              <span class="urdu" style='font-size:18px;' id="urduname">نام</span>
                              <input  class=""  list="stock-in" id="id4" autocomplete="off" onfocusout='this.setSelectionRange(0, this.value.length);checknag();' style='font-size:16px;'  value=""   type="text"/>
                            </div>


                            <div class="form_grid_1 alpha"  >
                              <span class=" urdu" style='font-size:16px;'>نگ</span>
                              <input   class="" style='font-size:16px;' onfocusout="t_amount_nag();total_nag();this.setSelectionRange(0, this.value.length);" id="id5" value=""   type="text"/>
                            </div>
                            <div class="form_grid_1 alpha"  >
                              <span class="urdu" style='font-size:16px;'>ریٹ</span>
                              <input   class="" style='font-size:16px;' autocomplete="off" onfocusout="t_amount_nag();this.setSelectionRange(0, this.value.length);" id="id6" value=""   type="text"/>
                            </div>
                            <div class="form_grid_2 alpha"  >
                              <span class=" urdu" style='font-size:16px;'>جنس</span>
                              <input   class="urdu" id="jinssale" list="jinsss" onfocusout='taketlagan();taketdif();taketexp();takegrandamo();takecurnchallan();takekhamamo();takesalenag();' style='font-size:16px;'  value=""   type="text"/>
                            </div>
                            <div class="form_grid_1 alpha"  >
                              <span class="  urdu" style='font-size:16px;'>لگانا</span>
                              <input  class="" style='font-size:16px;' id="id7"  onkeyup="t_amount_nag();" value="20"   type="text"/>
                            </div>
                            <div class="form_grid_1 alpha"  >
                              <span class="  urdu" style='font-size:16px;'>فرق رقم</span>
                              <input   class="" style='font-size:16px;' onkeyup="t_amount_nag();" id="id8" value="0"   type="text"/>
                            </div>
                            <div class="form_grid_2 alpha"  >
                              <span class="  urdu" style='font-size:16px;'>ٹوٹل رقم</span>
                              <span  id="tamount"></span>
                            </div>
                            <div class="form_grid_1 alpha"  >
                              <button class="btn btn-outline-success" onclick="savefunsale();"  type="button" name="button">Save/Edit</button>
                            </div>
                            <div class="alert alert-success alert-dismissible" id="success1" style="display:none;">

                              <a href="#" class="close float-left" data-dismiss="alert" aria-label="close">×</a>

                            </div>
                          </form>
                          <table class="table" style=" width: 100%;
                          display:block;" >
                          <tbody id="table" style="height: 150px;
                          display: inline-block;
                          width: 100%;
                          padding: 0px;
                          overflow: auto;" >

                        </tbody>

                      </table>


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

                      <div class="form_grid_2 alpha">
                        <span class="urdu">منشیانہ</span>

                        <input name="munshi1" id="munshi_perc"   type="text" class="urdu p-0 m-0" onfocusout='munshi();sumexptotal();sumexpsumgrandtotal();totavg();takejinslab();takejinscom();'  style="font-size:16px;"    value=""  placeholder="منشیانہ"/>

                        <input name="munshi2"  id="munshi_perc1"  type="text" class="urdu p-0 m-0" onfocusout='munshi112();sumexptotal();sumexpsumgrandtotal();totavg();'  style="font-size:16px;"    value="0"  placeholder="منشیانہ"/>
                      </div>

                      <div class="form_grid_2 alpha">
                        <span class="urdu">کمیشن</span>

                        <input name="cam1" id="cam_perc" class="urdu p-0 m-0" style="font-size:16px;" type="text" onfocusout='perc();sumexptotal();sumexpsumgrandtotal();totavg();'   placeholder="کمیشن"  />

                        <input name="cam2"  id="inv_w_perc"  class="urdu p-0 m-0" style="font-size:16px;" type="text"   onfocusout='perc1();sumexptotal();sumexpsumgrandtotal();totavg();'  value="0" placeholder="کمیشن" />
                      </div>

                      <datalist class="" id="stock-in">
                        <?php

                        $pro_query1 = "select DISTINCT cus_id,cus_name,cus_uname FROM sale_party where status='SALE'";
                        $select_pro1 = mysqli_query($con, $pro_query1);
                        while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                          ?>
                          <option value="<?php echo $pro_row1['cus_id'] ?>"><?php echo $pro_row1['cus_name'] ; ?></option>
                          <?php
                        } ?>
                      </datalist>
                      <div class="form_grid_2 alpha">
                        <span class="urdu">مزدوری</span>
                        <input name="maz1"  id="maz_perc" class="urdu p-0 m-0" onfocusout="mazdori();sumexptotal();sumexpsumgrandtotal();totavg();" style="font-size:16px;"   type="text" placeholder="مزدوری"/>
                        <input name="maz2"  id="maz_perc1" class="urdu p-0 m-0" onfocusout="mazdori1();sumexptotal();sumexpsumgrandtotal();totavg();"  style="font-size:16px;" value="0"  type="text" placeholder="مزدوری"/>

                      </div>
                      <div class="form_grid_2 alpha">
                        <span class="urdu">کرایہ</span>

                        <input name="karya1"   type="text" id="karaya_perc" onfocusout='karaya();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:16px;"    value=""  placeholder="کرایہ"/>
                        <input name="karya2"   type="text" id="karaya_perc1" onfocusout='karaya1();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:16px;"    value="0"  placeholder="کرایہ"/>
                      </div>

                      <div class="form_grid_2 alpha">
                        <span class="urdu">مارکیٹ فیس</span>

                        <input name="mrket1"  id="market_perc" type="text" onfocusout='market();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:16px;"    value=""  placeholder="مارکیٹ فیس	"/>
                        <input name="mrket2" id="market_perc1"  type="text" onfocusout='market1()' class="urdu p-0 m-0" style="font-size:16px;"    value="0"  placeholder="مارکٹ فیس	"/>

                      </div>

                      <div class="form_grid_2 alpha">
                        <span class="urdu">باردانہ </span>

                        <input name="local1"  id="local_perc" type="text" onfocusout='market();oninputlocal();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:16px;"    value=""  placeholder=" باردانہ	"/>
                        <input name="local_perc1" id="local_perc1"  type="text" readonly class="urdu p-0 m-0" style="font-size:16px;"    value="0"  placeholder=" لوکل	"/>

                      </div>

                      <div class="form_grid_2 alpha">
                        <span class="urdu">مزدا </span>

                        <input name="mazda1"  id="mazda_perc" type="text" onfocusout='market();oninputmazda();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:16px;"    value=""  placeholder="مزدا 	"/>
                        <input name="mazda2" id="mazda_perc1"  type="text" onfocusout='market1()' readonly class="urdu p-0 m-0" style="font-size:16px;"    value="0"  placeholder=" مزدا	"/>

                      </div>

                      <div class="form_grid_2 alpha">
                        <span class="urdu">سٹور نام </span>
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
                        <input name="storename" type="text"  list="store" id="storename"  class="urdu p-0 m-0" style="font-size:16px;"    value=""  placeholder=""/>
                        <input name="storeamo" id="storekarya"  type="text" onfocusout='market1();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:16px;"    value="0"  placeholder="سٹور کرایہ"/>

                      </div>

                      <div class="form_grid_2 alpha">
                        <span class="urdu">  نقد اداہیگی </span>
                        <input name="naqadamo"  id="naqadamo" type="text" onfocusout='market();sumexptotal();sumexpsumgrandtotal();totavg();' class="urdu p-0 m-0" style="font-size:16px;"    value=""  placeholder="نقد اداہیگی 	"/>
                      </div>

                      <div class="form_grid_8" id="addrow">

                        <button  class="btn_30_dark  btn btn-outline-danger"   type="submit" name="add_stock1" >
                          <span class="icon printer_co"></span><span class="btn_link">print</span></button>

                          <button  class="btn btn-outline-danger"     type="submit" name="add_sale" ><span >Save Sale Customer</span></button>

                        </div>
                        <div class="form_grid_2">
                          <span class="urdu">کل نگ </span>
                          <input name="snug" readonly id="salenugsum"  type=""  value="0" >
                        </div>
                        <div class="form_grid_2">
                          <span class="urdu">لگانا </span>
                          <input name="lgana" readonly id="tsumamountlagana"  type=""  value="0" >
                        </div>
                        <div class="form_grid_2">
                          <span class="urdu">فر ق رقم </span>
                          <input name="tsumamountdifff" readonly id="tsumamountdifff"  type=""  value="0" >
                        </div>
                        <div class="form_grid_2">
                          <span class="urdu">کل خرچہ</span>
                          <input type="" readonly id="texpvalue" name="" value="">
                        </div>
                        <div class="form_grid_2">
                          <span class="urdu">خام رقم </span>
                          <input type="" name="" readonly id="tsumamount"  value="">
                        </div>
                        <div class="form_grid_2">
                          <span class="urdu">صافی رقم	 </span>
                          <input type="" name="safiamo" readonly id="sumexptotalvalue"  value="">
                        </div>



                      </div>
                    </div>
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

                  </li>
                </ul>

              </fieldset>
            </li>
          </ul>

        </div>


      </form>
      <datalist class="" id="list">
        <?php
        $pro_pname = "select DISTINCT	cus_id,cus_name,cus_uname FROM sale_party  where status='SALE'";
        $selectname = mysqli_query($con, $pro_pname);
        while ( $proname= mysqli_fetch_assoc($selectname)) {
          ?>
          <option value="<?php echo $proname['cus_id'] ?>"><?php echo $proname['cus_name'] . $proname['cus_uname'] ; ?></option>
          <?php
        } ?>
      </datalist>
      <?php



      if (isset($_POST['add_sale'])){
        $var = $_POST['date'];
        $date= date("Y-m-d", strtotime($var) );

        $inv = $_POST['inv'];

        $code_pur = $_POST['code_pur'];


        $mname = $_POST['mname'];

        $jins= $_POST['jins'];

        $nag = $_POST['nag'];

        $marka= $_POST['marka'];

        $vno = $_POST['vno'];



        $cam1 = $_POST['cam1'];
        $cam2 = $_POST['cam2'];
        $cam_ledger= $cam2 * -1;
        $local_perc1= $_POST['local_perc1'];
        $locled= $local_perc1 * -1;

        $karya1= $_POST['karya1'];
        $karyaledger=$_POST['karya1']   * -1;

        $labu= $_POST['maz1'];
        $labu2= $_POST['maz2'];
        $labu2_ledger =$labu2 * -1;
        $mrket1= $_POST['mrket1'];
        $mrket2= $_POST['mrket2'];
        $market_ledger =$mrket2 * -1;
        $munshi1= $_POST['munshi1'];
        $munshi2= $_POST['munshi2'];
        $munshi_ledger=$munshi2 * -1;
        $mazda2= $_POST['mazda2'];
        $mazda2_ledger=$mazda2 * -1;
        $storename= $_POST['storename'];
        $storeamo= $_POST['storeamo'];
        $storeamo2= $_POST['storeamo']*-1;

        $naqadamo= $_POST['naqadamo'];
        $naqadamoledger=($naqadamo) * -1;

        $khamamount1 = $_POST['safiamo'];

        $khamamount = -($khamamount1);

        // ------------------------------
        $lgana = $_POST['lgana'];
        $lganaledger =-$lgana;
        $difamo = $_POST['tsumamountdifff'];
        $diffraamo =-$difamo;
        $pcode = $_POST['pcode'];
        $nagsale ="";
        $rate_sale = "";
        $lagana = "";
        $tamou="";
        $diff="";

        $sql="select * from stockin where (code_inv='$inv' )";
        $res=mysqli_query($con,$sql);
        if (mysqli_num_rows($res) > 0) {
          // output data of each row
          $row = mysqli_fetch_assoc($res);
          //echo  $row['cus_id'];
          if ($inv==$row['code_inv'])
          {
            $delstockin ="DELETE FROM exp WHERE purid='$inv'";
            $delete = mysqli_query($con,$delstockin);
            if ($delete) {
              $queryupdate="DELETE FROM  ledgers  WHERE inv='$inv' and typedata='salebill'";
              if (mysqli_query($con,$queryupdate)) {
                $querysalebil="DELETE FROM stockin   WHERE 	code_inv='$inv'";
                if (mysqli_query($con,$querysalebil)) {
                  $querydebit= "DELETE FROM ledgers    WHERE inv='$inv' and typedata='exp'";
                  if (mysqli_query($con,$querydebit)) {
                    $query2 ="INSERT INTO  stockin (code_inv,stockdate,party_code,mname,ujins,vehical,nag_party,marka,saleamountexp) VALUES ('$inv','$date','$code_pur' ,'$mname','$jins','$vno','$nag','$marka','$khamamount' ) ";

                    $insert2 = mysqli_query($con, $query2)or die(mysqli_error($con));
                    if ($insert2){
                      $query3 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,marfat,marka,veh_no,jins,amountnag) VALUES
                      ('$inv','$code_pur','salebill','$date','$khamamount','$mname','$marka','$vno','$jins','$nag')";
                      $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
                      if ($insert3){
                        $queryexp ="INSERT INTO  exp ( exp_date ,  cams ,  cams1 ,  mzdori ,  mzdori1 ,  karya1 , market ,market1 ,  munshi ,  munshi1 , purid ,lcal ,mazda,storename,storeamount,naqadamo) VALUES ('$date','$cam1','$cam2' ,'$labu','$labu2','$karya1','$mrket1','$mrket2','$munshi1','$munshi2',
                          '$inv','$local_perc1','$mazda2','$storename','$storeamo','$naqadamo' ) ";
                          $insertexp = mysqli_query($con,$queryexp)or die(mysqli_error($con));
                          if ($insertexp){
                            $querycom ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                            ('$inv','4010','salebill','$date','$cam_ledger','$nag')";
                            $insertcom = mysqli_query($con,$querycom)or die(mysqli_error($con));
                            if ($insertcom){
                              $querymunshi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                              ('$inv','4003','salebill','$date','$munshi_ledger','$nag')";
                              $insertmunshi = mysqli_query($con,$querymunshi)or die(mysqli_error($con));
                              if ($insertmunshi){
                                $querylabour ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                ('$inv','4007','salebill','$date','$labu2_ledger','$nag')";
                                $insertlab = mysqli_query($con,$querylabour)or die(mysqli_error($con));
                                if ($insertlab){
                                  $querymarket ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                  ('$inv','4001','salebill','$date','$market_ledger','$nag')";
                                  $insertmarkt = mysqli_query($con,$querymarket)or die(mysqli_error($con));
                                  if ($insertmarkt){
                                    $querykarya ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                    ('$inv','4000','salebill','$date','$karyaledger','$nag')";
                                    $insertkarya = mysqli_query($con,$querykarya)or die(mysqli_error($con));
                                    if ($insertkarya){
                                      $queryledger ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                      ('$inv','4009','salebill','$date','$lganaledger','$nag')";
                                      $insertlagana = mysqli_query($con, $queryledger)or die(mysqli_error($con));
                                      if ($insertlagana){
                                        $querydiff ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                        ('$inv','4008','salebill','$date','$diffraamo','$nag')";
                                        $insertdif = mysqli_query($con, $querydiff)or die(mysqli_error($con));
                                        if ($insertdif){
                                          $querynaqdi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                          ('$inv','4002','salebill','$date','$naqadamoledger','$nag')";
                                          $insertnaq = mysqli_query($con, $querynaqdi)or die(mysqli_error($con));
                                          if ($insertnaq){
                                            $querystore ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                            ('$inv','$storename','salebill','$date','$storeamo2','$nag')";
                                            $insertstore = mysqli_query($con, $querystore)or die(mysqli_error($con));
                                            if ($insertstore){
                                              $querymazdi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                              ('$inv','4005','salebill','$date','$mazda2_ledger','$nag')";
                                              $insertmaz = mysqli_query($con, $querymazdi)or die(mysqli_error($con));

                                                if ($insertmaz){
                                                    $b4013 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                                    ('$inv','4013','salebill','$date','$locled','$nag')";
                                                    $b4013in =  mysqli_query($con,$b4013)or die(mysqli_error($con));

                                                    if ($b4013in){
                                                      header("location:stock-in?action=Date successfully Added&inv=$pinv&pname=$pname&jins=$jins&nag=$nag&marka=$marka");

                                                    }

                                                }
                                              // mulite row add--------------------------
                                            }
                                          }
                                        }
                                      }
                                    }
                                  }
                                }
                              }
                            }
                          }
                        }else
                        {
                          header("location:../stock-in?action=Date successfully Added");
                        }
                      }



                    }
                  }
                }
              }
            }
          }else{
            // ----------------------------insert chllan --------------------------------------
            $query2 ="INSERT INTO  stockin (code_inv,stockdate,party_code,mname,ujins,vehical,nag_party,marka,saleamountexp) VALUES ('$inv','$date','$code_pur' ,'$mname','$jins','$vno','$nag','$marka','$khamamount' ) ";

            $insert2 = mysqli_query($con, $query2)or die(mysqli_error($con));
            if ($insert2){
              $query3 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,marfat,marka,veh_no,jins,amountnag) VALUES
              ('$inv','$code_pur','salebill','$date','$khamamount','$mname','$marka','$vno','$jins','$nag')";

              $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));

              if ($insert3){
                $queryexp ="INSERT INTO  exp ( exp_date ,  cams ,  cams1 ,  mzdori ,  mzdori1 ,  karya1 , market ,market1 ,  munshi ,  munshi1 , purid ,lcal ,mazda,storename,storeamount,naqadamo) VALUES ('$date','$cam1','$cam2' ,'$labu','$labu2','$karya1','$mrket1','$mrket2','$munshi1','$munshi2',
                  '$inv','$local_perc1','$mazda2','$storename','$storeamo','$naqadamo' ) ";

                  $insertexp = mysqli_query($con,$queryexp)or die(mysqli_error($con));

                  if ($insertexp){
                    $querycom ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                    ('$inv','4010','salebill','$date','$cam_ledger','$nag')";

                    $insertcom = mysqli_query($con,$querycom)or die(mysqli_error($con));

                    if ($insertcom){
                      $querymunshi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                      ('$inv','4003','salebill','$date','$munshi_ledger','$nag')";

                      $insertmunshi = mysqli_query($con,$querymunshi)or die(mysqli_error($con));

                      if ($insertmunshi){
                        $querylabour ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                        ('$inv','4007','salebill','$date','$labu2_ledger','$nag')";

                        $insertlab = mysqli_query($con,$querylabour)or die(mysqli_error($con));

                        if ($insertlab){
                          $querymarket ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                          ('$inv','4001','salebill','$date','$market_ledger','$nag')";

                          $insertmarkt = mysqli_query($con,$querymarket)or die(mysqli_error($con));

                          if ($insertmarkt){
                            $querykarya ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                            ('$inv','4000','salebill','$date','$karyaledger','$nag')";

                            $insertkarya = mysqli_query($con,$querykarya)or die(mysqli_error($con));

                            if ($insertkarya){
                              $queryledger ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                              ('$inv','4009','salebill','$date','$lganaledger','$nag')";

                              $insertlagana = mysqli_query($con, $queryledger)or die(mysqli_error($con));
                              if ($insertlagana){
                                $querydiff ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                ('$inv','4008','salebill','$date','$diffraamo','$nag')";

                                $insertdif = mysqli_query($con, $querydiff)or die(mysqli_error($con));
                                if ($insertdif){
                                  $querynaqdi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                  ('$inv','4002','salebill','$date','$naqadamoledger','$nag')";

                                  $insertnaq = mysqli_query($con, $querynaqdi)or die(mysqli_error($con));
                                  if ($insertnaq){
                                    $querystore ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                    ('$inv','$storename','salebill','$date','$storeamo2','$nag')";
                                    $insertstore = mysqli_query($con, $querystore)or die(mysqli_error($con));
                                    if ($insertstore){
                                      $querymazdi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                      ('$inv','4005','salebill','$date','$mazda2_ledger','$nag')";
                                      $insertmaz =  mysqli_query($con,$querymazdi)or die(mysqli_error($con));

                                      if ($insertmaz){
                                          $b4013 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES
                                          ('$inv','4013','salebill','$date','$locled','$nag')";
                                          $b4013in =  mysqli_query($con,$b4013)or die(mysqli_error($con));

                                          if ($b4013in){
                                            header("location:stock-in?action=Date successfully Added&inv=$pinv&pname=$pname&jins=$jins&nag=$nag&marka=$marka");

                                          }

                                      }
                                    }
                                  }
                                }
                              }
                            }
                          }
                        }
                      }
                    }
                  }
                }else
                {
                  header("location:../stock-in?action=Date successfully Added");
                }
              }





            }
          }

          ?>
          <div class="grid_12">
            <div class="widget_wrap">
              <div class="widget_content">
                <table class="display" id="data_tbl_tools">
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
                      <th>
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
                      <th>Option</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $fetch_pro ='SELECT * from stockin where stockdate = DATE(NOW()) order by code_inv asc';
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

                        <td>
                          <?php
                          echo $name= $row_prduct['party_code'];
                          $namep ="SELECT * from sale_party where cus_id='$name'";
                          $namep  = mysqli_query($con,$namep);
                          $rowname =mysqli_fetch_assoc($namep);
                          echo    $rowname['cus_uname'] .
                          $rowname['cus_name'];

                          ?>
                        </td>

                        <td class="center">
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
                          <?php   echo $row_prduct['nag_party'] ?>
                        </td>

                        <td class="center">
                          <?php

                          $namexp ="SELECT sum(cams1 + mzdori1+ karya1+market1+ munshi1 + lcal + mazda + storeamount + naqadamo) as sumexp from exp where purid='$invexp'";
                          $namexp  = mysqli_query($con,$namexp);
                          $rowexp =mysqli_fetch_assoc($namexp);

                          $sumexp= $rowexp['sumexp'] + $row_prduct['saleamountexp']  ;
                          echo  abs($sumexp);
                          ?>

                        </td>
                        <td class="center">
                          <?php
                          echo abs($rowexp['sumexp'])
                          ?>
                        </td>
                        <td> <?php  echo abs($row_prduct['saleamountexp'])?> </td>
                        <?php  $_SESSION['status'] ?>
                        <td class="center <?php if($_SESSION['status']!=='owner'){echo "d-none";}?>">
                          <span><a class="action-icons c-edit" href="#" title="Edit">Edit</a></span><span><a class="action-icons c-delete" href="php_pro/dilpur.php?id=<?php echo  $row_prduct['code_inv'];; ?>" title="delete">Delete</a></span>
                          <div class="btn_30_dark">
                            <a href="php_pro/get_sale_report.php?inv=<?php echo $row_prduct['code_inv'];?>">
                              <span class="icon printer_co"></span><span class="btn_link">print</span></a>
                            </div>
                            <div class="btn_30_blue">
                              <a href="https://wa.me/+92<?php echo$rowname['cus_phone'];?>?text=<?php echo abs($row_prduct['saleamountexp']).  $rowname['cus_uname'] ?>">
                                <i class="fab fa-whatsapp-square"></i><span class="btn_link">Send SMS</span></a>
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

      <script type="text/javascript">
      $(document).on("focusout","#pinv", function(){

        var id1 = $('#pinv').val();
        $.ajax({
          url: "load-update-date.php",
          type: "POST",
          data: {
            id1: id1
          },
          success: function(data) {
            $("#stockdate").val(data);
          }
        })
      });
      $('#part_name').keyup(function () {
        if ($('#party_code').val() == '') {
          alert('Name Required');
          $('#party_code').focus();
        }
      });
      $('#markain').keyup(function () {
        if ($('#jins_code').val() == '') {
          alert('JINS Required');
          $('#jins_code').focus();
        }
      });
      $('#vahin').keyup(function () {
        if ($('#tsumnag').val() == '') {
          alert('nug Required');
          $('#tsumnag').focus();
        }
      });
      // function  ch_input(){
      //   var  x1 = document.getElementById("id4").value;
      //   if (x1=='') {
      //     alert('Name Required Please Enter name');
      //     $('#id4').focus();
      //   }
      // }
        $('#id5').keyup(function () {
          if ($('#id4').val() == '') {
            alert('Name Required Please Fill');
            $('#id4').focus();
          }
        });
      $('#id6').keyup(function () {
        if ($('#id5').val() == '') {
          alert('Name Required');
          $('#id5').focus();
        }
      });
      $('#id7').keyup(function () {
        if ($('#id6').val() == '') {
          alert('Name Required');
          $('#id6').focus();
        }
      });
      window.onload = function(){
        takeinvsale1();
      }

      $(document).on("focusout",".edit-btn", function(){

        var id1 = $('#invi').val();
        $.ajax({
          url: "load-update-form.php",
          type: "POST",
          data: {
            id1: id1
          },
          success: function(data) {
            $("#id4").val(data);
          }
        })
      });
      $(document).on("focusout",".edit-btn", function(){
        var id1 = $('#invi').val();
        $.ajax({
          url: "load-update-form1.php",
          type: "POST",
          data: {
            id1: id1
          },
          success: function(data) {
            $("#id5").val(data);
          }
        })
      });
      $(document).on("focusout",".edit-btn", function(){
        var id1 = $('#invi').val();
        $.ajax({
          url: "load-update-form2.php",
          type: "POST",
          data: {
            id1: id1
          },
          success: function(data) {
            $("#id6").val(data);
          }
        })
      });

      $(document).on("focusout",".edit-btn", function(){

        var id1 = $('#invi').val();
        $.ajax({
          url: "load-update-form4.php",
          type: "POST",
          data: {
            id1: id1
          },
          success: function(data) {
            $("#id8").val(data);
          }
        })
      });
      $(document).on("focusout",".edit-btn", function(){
        var id1 = $('#invi').val();
        $.ajax({
          url: "load-update-form5.php",
          type: "POST",
          data: {
            id1: id1
          },
          success: function(data) {
            $("#tamount").html(data);

          }
        })
      });



      //Hide Modal Box

      $(document).on("click",".delbtn", function(){
        if(confirm("Do you really want to delete this record ?")){
          var studentId =$(this).data("id");
          // var studentId2 =$(this).data("id2");
          var element = this;
          alert(studentId);
          $.ajax({
            url: "php_pro/dilcus.php",
            type : "GET",
            data : {
              id2 : studentId
              // id3 : studentId2
            },
            success : function(data){
              // alert(data);
              if(data == 1){
                alert("Data Successfully Deleted")
                takeinvsale1();
                $(element).closest("tr").fadeOut();
              }else{
                alert("Data are Not Deleted");
              }
            }
          });
        }
      });
      </script>
      <?php require_once 'include/footer.php'; ?>
