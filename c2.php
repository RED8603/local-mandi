<?php


require_once 'include/header.php';
require_once 'include/database.php';

$inv_pro = 0;
$pro_query = "SELECT 	inv FROM stock_out where status='malsale' ORDER by inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro = $pro_row['inv'];
  // $inv_pro++;
}
?>
<div id="content">
  <div class="grid_container">
    <div class="grid_11 full_block">
      <div class="widget_wrap">
        <div class="widget_top P-0" >
          <span class="h_icon list"></span>
          <h6>Input Field</h6>
          <h3 class="urdu" style="font-size:35px;">سیل مال </h3>
        </div>

        <div class="widget_content">
          <form action="php_pro/c-bill.php" method="post" class="form_container">
            <div class=" ">
              <input name="" id='invcus'   type="number"  value="<?php echo $inv_pro ; ?>" />
              <input type="" autofocus   id='jinareal'  name="jins" list='jinsfetcht'>
              <input    type="date"   name="date" value="<?php echo date('Y-m-d') ?>">
              <input type="button" name="button" onkeyup="addItem();cus_idinv();" class="btn btn-outline-success  urdu  p-2 inputs"  name="" value=" +Add Sale Nug">
            </div>
            <script type="text/javascript">
            //
            // function tnagcheck(){
            //
            //   var x1 =  document.getElementById("tsumnag").innerHTML;
            //   var x2 =  document.getElementById("reamount").value;
            //
            //   if (+x1 > +x2) {
            //     alert('No more Nag')     ;
            //   }
            //
            //
            //   document.getElementById("invid"+cur).value=x3
            // };
            function cus_idinv(){

              var x1 =  document.getElementById("invcus").value;
              var x2 =  document.getElementById("trows").value;

              var x3 =    +x1 + +x2;


              document.getElementById("invid"+cur).value=x3
            };



            var cur = 0;

            function addItem(){

              cur += 1;

              document.getElementById("trows").value = cur;

              var insert_row = document.getElementById("table").insertRow();

              insert_row.innerHTML = "<tr id='trow"+cur+"'  >" +
              "<td style='padding:0px;padding-bottom:0px;'>" +

              "<input type='text' style='font-size:16px;' placeholder='id' readonly name='pid[]'  value=''  id='invid"+cur+"'  class='p-0' >" +
              "</td>" +
              "<td style='padding:0px;padding-bottom:0px;'>" +
              "<input type='text' style='font-size:16px;' placeholder='نام' name='pcode[]' list='list'  value=''  id='party_code"+cur+"' onkeyup='takename(this.value,"+cur+");takejins("+cur+");'   class='p-0' >" +

              "</td>" +
              "<td style='padding:0px;padding-bottom:0px;'>" +
              "<p class='urdu' style='font-size:15px;' id='part_name"+cur+"' ></p>" +

              "</td>" +
              "<td style='padding:0px;padding-bottom:0px;'>" +

              "<input type='text' style='font-size:16px;' placeholder='jins' name='jins[]'  value='' list='jinsfetcht'    class='p-0' id='jins"+cur+"'  >" +

              "</td>" +

              "<td style='padding:0px;padding-bottom:0px;'>" +

              "<input type='text' style='font-size:16px;' placeholder='Nag' name='nagsale[]'  value='' onkeyup='total_nag11("+cur+");t_amount_nag11("+cur+");'   class='p-0' id='nag"+cur+"'  >" +

              "</td>" +

              "<td style='padding:0px;padding-bottom:0px;'>" +

              "<input type='text'  style='font-size:16px;' name='rate_sale[]'  placeholder='RATE' value=''  onkeyup='t_amount_nag11("+cur+");'   class='p-0' id='rate"+cur+"' >" +

              "</td>" +
              "<td style='padding:0px;'>" +

              "<input type='text' style='font-size:16px;' name='lagana[]'  placeholder='lagana' value='10'  onkeyup='t_amount_nag11("+cur+");sum_lagana("+cur+");'   class='p-0' id='lgana"+cur+"' >" +

              "</td>" +
              "<td style='padding:0px;display:none;'>" +

              "<input type='text' style='font-size:16px;' name='diff[]'  placeholder='فر ق نگ' value='0'  readonly onkeyup='t_amount_nag11("+cur+");sum_lagana("+cur+");tsumdif("+cur+");sumTamo("+cur+");'   class='p-0' id='diffra"+cur+"' >" +

              "</td>" +

              "<td style='padding:0px;'>" +

              "<input type='text' style='font-size:16px;' readonly name='tamou[]'  id='tamount"+cur+"'  onfocusout='sumTamo("+cur+");sum_lagana("+cur+");' value=''  placeholder='Total Amount' required class='p-0'> " +

              "</td>" +
              "<td style='padding:0px;'>" +
              "<button   class='addMoreFields'    id='hide_button"+cur+"' type='button'  onkeyup='addItem();cus_idinv();'></button>" +
              "</td>" +
              "<td style='padding:0px;'>" +
              "<input type='button'  class='removeFields' id='hide_edit_input"+cur+"' value='d'   ondblclick='deleteRow(this);total_nag11("+cur+");sumTamo("+cur+");sum_lagana("+cur+");t_amount_nag11("+cur+");;'>" +

              "</td>" +
              "</tr>";
            }

            function  takejins(cur){
              var x1 = document.getElementById('jinareal').value;
              document.getElementById('jins'+cur).value= x1;
            }
            function t_amount_nag11(cur){
              var x1 = document.getElementById('nag'+cur).value;
              var x2 = document.getElementById('rate'+cur).value;
              var x3 = document.getElementById('lgana'+cur).value;
              var dif = document.getElementById('diffra'+cur).value;

              x4  = (+x3 + +x2).toFixed(0)  ;
              x5  =  +x4 * +x1;
              x6 = +x5 + +dif ;
              document.getElementById('tamount'+cur).value= x6;
            }

            function sum_lagana(){
              var rows = document.getElementById('trows').value;
              var subtotal = 0;

              for (var i = 1; i <= rows; i++) {

                var numm1 = $("#lgana"+i).val() ;
                var numm2 = $("#nag"+i).val() ;
                var numm= +numm1 * +numm2;

                if (isNaN(numm)){

                  numm = 0;

                }

                else{

                  subtotal = Number(numm) + Number(subtotal) ;
                }
              }

              $("#tsumamountlagana").html(subtotal);
            }
            function tsumdif(){
              var rows = document.getElementById('trows').value;
              var subtotal = 0;

              for (var i = 1; i <= rows; i++) {

                var numm = $("#diffra"+i).val() ;



                if (isNaN(numm)){

                  numm = 0;

                }

                else{

                  subtotal = Number(numm) + Number(subtotal) ;
                }
              }

              $("#tsumdiffamount").html(subtotal);
            }


            function total_nag11(){
              var rows = document.getElementById('trows').value;
              var subtotal = 0;

              for (var i = 1; i <= rows; i++) {

                var numm = $("#nag"+i).val() ;

                if (isNaN(numm)){
                  numm = 0;
                }
                else{
                  subtotal = Number(numm) + Number(subtotal)   ;

                }
              }
              $("#tsumnag").html(subtotal);
            }
            function sumTamo(){
              var rows = document.getElementById('trows').value;
              var subtotal = 0;

              for (var i = 1; i <= rows; i++) {

                var numm = $("#tamount"+i).val() ;



                if (isNaN(numm)){

                  numm = 0;

                }

                else{

                  subtotal = Number(numm) + Number(subtotal) ;
                }
              }

              $("#tsumamount").html(subtotal);
            }
            function takename(str,cur){

              document.getElementById("party_code"+cur).Value;

              if (window.XMLHttpRequest) {

                // code for IE7+, Firefox, Chrome, Opera, Safari

                xmlhttp = new XMLHttpRequest();

              }

              xmlhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                  document.getElementById("part_name"+cur).innerHTML=this.responseText; }  };

                  xmlhttp.open("GET","php_pro/fetch_partyname.php?c="+str,true);

                  xmlhttp.send();

                }
                </script>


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
                <datalist class="" id="jinsfetcht">
                  <?php
                  $pro_jins = "select DISTINCT	uname,ename,code_product FROM product ";
                  $selectjins = mysqli_query($con, $pro_jins);
                  while ( $projins= mysqli_fetch_assoc($selectjins)) {
                    ?>
                    <option value="<?php echo $projins['uname'] ?>"><?php echo $projins['ename'] . $projins['code_product'] ; ?></option>
                    <?php
                  } ?>
                </datalist>


                <ul>
                  <li>

                    <div class="">
                      <div class="form_input">
                        <div class="form_grid_2" id="addrow">

                        </div>
                        <input type="hidden" id="trows">
                        <table id="table" class="table" style="height: 250px;
                        display: inline-block;
                        width: 100%;
                        padding: 0px;
                        overflow: auto;" >

                      </table>
                      <button  class="btn btn-outline-danger"  id="hidbtn" type="submit" name="save_product" ><span class="urdu">Submit</span></button>

                      <span class="clear"></span>
                      <div class="" >
                        <div class="urdu">
                          ٹوٹل نگ<span class='p-4' id='tsumnag'></span>
                          ٹوٹل رقم<span class='p-4' id='tsumamount'></span>
                          ٹوٹل لگانا<span class='p-4' id='tsumamountlagana'></span>
                          فرق رقم<span class='p-4' id='tsumdiffamount'></span>


                        </div>
                        <table class="display ">
                          <thead>
                            <th>inv</th>
                            <th>Date</th>
                            <th>Cus</th>
                            <th>Jins</th>
                            <th>Date</th>
                            <th>Nag</th>
                            <th>Rate</th>
                            <th>Lagana</th>
                            <th>Diff</th>
                            <th>Total amount</th>
                            <th>Del </th>
                          </thead>
                          <tbody>
                            <?php
                            $proinv = "SELECT 	* FROM stock_out where status='malsale' ORDER BY inv DESC";
                            $selectinv= mysqli_query($con, $proinv);
                            while ( $proinv = mysqli_fetch_assoc($selectinv)) {
                              ?>
                              <tr>
                                <td><?php echo $proinv['inv'] ?></td>
                                <td><?php echo $proinv['s_outdate'] ?></td>
                                <td class='urdu'><?php
                                echo $idname= $proinv['pname'];
                                $proname = "SELECT 	* FROM sale_party where cus_id='$idname' ";
                                $select_name = mysqli_query($con, $proname);
                                $pro = mysqli_fetch_assoc($select_name);
                              echo  $pro['cus_uname'];

                                ?></td>
                                <td><?php echo $proinv['ujins'] ?></td>
                                <td><?php echo $proinv['sale_nug'] ?></td>
                                <td><?php echo $proinv['rateee'] ?></td>
                                <td><?php echo $proinv['laagana'] ?></td>
                                <td><?php echo $proinv['diff_kata'] ?></td>
                                <td><?php echo (($proinv['rateee'] - $proinv['diff_kata'] + $proinv['laagana']) * $proinv['sale_nug'] ) ?></td>
                                <td> <button type="button" data-id='<?php echo $proinv['inv'] ?>' class='delete-btn btn btn-outline-danger' name="button">Delete</button> </td>

                              </tr>
                              <?php

                            } ?>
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
    <script type="text/javascript">
    $(document).on("click",".delete-btn", function(){
      if(confirm("Do you really want to delete this record ?")){
        var studentId = $(this).data("id");
        var element = this;

        $.ajax({
          url: "php_pro/dilcus2.php",
          type : "POST",
          data : {id : studentId},
          success : function(data){
            // alert(data);
            if(data == 1){
              $(element).closest("tr").fadeOut();
              alert('Data Successfully Deleted');
            }else{
              $("#error-message").html("Can't Delete Record.").slideDown();
              $("#success-message").slideUp();
            }
          }
        });
      }
    });
  </script>
  <?php require_once 'include/footer.php'; ?>
