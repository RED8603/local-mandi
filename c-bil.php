<?php
require_once 'include/header.php';
require_once 'include/database.php';
$inv_pro =50000;
$pro_query = "SELECT 	inv FROM stock_out where status='malsale' ORDER by 	inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
  $inv_pro =$pro_row['inv'];
  $inv_pro++;
};
?>
<div id="content" dir="rtl" class="p-0 m-0">
  <div class="grid_container">
    <div class="grid_11 full_block m-0">
      <div class="widget_content " >
        <form action="" method="post" class="form_container">
          <div class="elem_extend">
            <ul  >
              <li class="m-0 p-0">
                <fieldset class="p-0 m-0">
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
                  <div id="error-message"></div>
                  <div id="success-message"></div>
                  <ul>
                    <li class="p-0 m-0">
                      <div class="form_grid_12">
                        <div class="form_input">
                          <form id="fupForm2" name="form2" method="post" dir="rtl">
                               <div class="form_grid_1 alpha m-0">
                            <span class="urdu" style='font-size:25px;'>انوائس </span>
                            <input style='font-size:25px;' class="edit-btn"  name="inv"<?php if ($_SESSION['status']!=='owner'){echo "readonly";}?> required type="text"
                            id="pinv"   value="" />
                          </div>
                          <div class="form_grid_2 alpha m-0" style='width:12%;'>

                            <span class="urdu" style='font-size:25px;'>تاریخ</span>
                            <input name="date" style='font-size:25px;' class="datepicker" onfocusout="takecurnchallan3();"  required id="stockdate" type="text"
                            value="<?php
                            $original_date = date('Y-m-d');
                            // Creating timestamp from given date
                            $timestamp = strtotime($original_date);
                            // Creating new date format from that timestamp
                            $new_date = date("d-m-Y", $timestamp);
                            echo $new_date; // Outputs: 31-03-2019
                            ?>"/>
                          </div>
                            <div class="form_grid_1 alpha m-0" style='width:8%'  >
                              <span class="  urdu" style='font-size:25px;'>نام</span>
                              <input  class="" autofocus list="stock-in" id="party_code" onkeyup='tid1();tid2();tid3();tid4();' style='font-size:25px;'  value=""   type="text"/>
                            </div>
                            <datalist class="" id="stock-in">
                              <?php
                              $pro_query1 ="SELECT * FROM sale_party where status!='PURCHASE' ";
                              $select_pro1 = mysqli_query($con, $pro_query1);
                              while ( $pro_row1 = mysqli_fetch_assoc($select_pro1)) {
                                ?>
                                <option value="<?php echo $pro_row1['cus_id'];?>"><?php echo $pro_row1['cus_name'] .  $pro_row1['cus_uname'] ?></option>
                                <?php
                              } ?>
                            </datalist>
                            <div class="form_grid_2 alpha m-0" >
                              <span class=" urdu" style='font-size:25px;'>#</span>
                              <input   class="urdu" readonly id="part_name" onfocusout='' style='font-size:25px;'  value=""   type="text"/>
                            </div>
                            <div class="form_grid_2 alpha m-0"  >
                              <span class="urdu" style='font-size:25px;'>جنس</span>
                              <input name="jins" class="urdu" style='font-size:25px;' onfocus="this.setSelectionRange(0, this.value.length);" id="jins_code" value=""  list="jinsss" type="text"/>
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
                            <div class="form_grid_1 alpha m-0"  >
                              <span class=" urdu" style='font-size:25px;'>نگ</span>
                              <input   class="" style='font-size:25px;'  id="id5" value="" onfocus="this.setSelectionRange(0, this.value.length);t_amountcus();"  type="text"/>
                            </div>
                            <div class="form_grid_2 alpha m-0"  >
                              <span class="urdu" style='font-size:25px;'>ریٹ</span>
                              <input   class="" style='font-size:25px;' onfocus="this.setSelectionRange(0, this.value.length);t_amountcus();" id="id6" value=""   type="text"/>
                            </div>
                            <div class="form_grid_1 alpha m-0"  >
                              <span class="  urdu" style='font-size:25px;'>لگانا</span>
                              <input  class="" style='font-size:25px;' id="id7" onfocus="this.setSelectionRange(0, this.value.length);t_amountcus();"  value="20"   type="text"/>
                            </div>
                            <div class="form_grid_1 alpha d-none"  >
                              <span class="  urdu" style='font-size:25px;'>فرق رقم</span>
                              <input   class="" style='font-size:25px;' onfocus="this.setSelectionRange(0, this.value.length);t_amountcus();"  id="id8" value="0"   type="text"/>
                            </div>
                            <div class="form_grid_1 alpha m-0"  >
                              <span class="  urdu" style='font-size:25px;'>ٹوٹل رقم</span>
                              <input   class=""  id="tamount" style='font-size:25px;' value=""   type="text"/>
                            </div>
                            <div class="form_grid_1 alpha m-0"  >
                              <span class="  urdu" style='font-size:25px;'>اگراھی جمع</span>

                              <button class="btn btn-outline-success" onclick="savefunsale2();"  type="button" name="button">Save/Edit</button>
                            </div>
                            <div class="alert alert-success alert-dismissible" id="success2" style="display:none;">

                              <a href="#" class="close float-left" data-dismiss="alert" aria-label="close">×</a>

                            </div>
                          </form>
                          <div class="form-group  col-sm-12 scroll-container" style="height: 500px; overflow-y: scroll; "  >
                          <table class="table"  >
                          <tbody id="table"  >

                        </tbody>

                      </table>
                      </div>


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

                    </div>
                  </div>
                  <span class="clear"></span>
                  <div class="" >
                    
                    <table class="display ">
                      <thead>
                        <th>TOTAL NUG</th>
                        <th id="tnug"></th>
                        <th>TOTAL LAGA</th>
                        <th id="tlaga"></th>
                        <th>TOTAL DIFF</th>
                        <th id="tdif"></th>
                        <th>TOTAL AMOUNT</th>
                        <th id="tamo"></th>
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
<input type="hidden" id='chide'>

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
  </div>
</div>
</div>
<!-- <button onclick='addc()'>click add </button> -->
<script type="text/javascript">
// add row js
var cur = 0;

function addc(){
cur += 1;
document.getElementById("chide").value = cur;
var pinv = document.getElementById("pinv").value;
var stockdate = document.getElementById("stockdate").value;
var party_code = document.getElementById("party_code").value;
var part_name = document.getElementById("part_name").value;
var jins_code = document.getElementById("jins_code").value;
var id5 = document.getElementById("id5").value;
var id6 = document.getElementById("id6").value;
var id7 = document.getElementById("id7").value;
var tamount = document.getElementById("tamount").value;

var insert_row = document.getElementById("table").insertRow();
insert_row.innerHTML = "<tr id='trow"+cur+"'>"
+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;' type='text' class='form-control cdate'  name='pinv[]' id='pinv"+cur+"' value='"+pinv+"' placeholder='Date' >" + "</td>"
+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;' type='text' list='list' class='form-control stockdate'   name='stockdate[]' id='stockdate"+cur+"'  value='"+stockdate+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;' type='text' class='form-control party_code'   name='party_code[]' id='party_code"+cur+"'  value='"+party_code+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;'  type='text' class='form-control part_name'   name='cnug[]' id='part_name"+cur+"'  value='"+part_name+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;'  type='text' class='form-control jins_code'   name='jins_code[]' id='crate"+cur+"' value='"+jins_code+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;'  type='text' class='form-control id5'   name='id5[]' id='id5"+cur+"' value='"+id5+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;'  type='text' min='0' class='form-control id6'   name='id6[]' id='id6"+cur+"' value='"+id6+"' placeholder='لگانا' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;' type='text' class='form-control id7'   name='id7[]'  id='id7"+cur+"'  value='"+id7+"'  placeholder='Rate 2'>" + "</td>"
+"<td class='addrow' contentEditable='true'>" + "<input style='font-size:16px;width:110px;' type='text' class='form-control tamount'  name='tamount[]'  id='tamount"+cur+"'  value='"+tamount+"'  placeholder='Amount 2'>" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<button type='button' class='delete-btn btn btn-outline-danger' data-id='"+pinv+"' class='btn btn-danger' name='button' onclick='cdelete(this);'>X</button>" + "</td>"

+"</tr>";
const scrollContainer = document.querySelector('.scroll-container');
scrollContainer.scrollTop = scrollContainer.scrollHeight;
}
function cdelete(btn){
  if(confirm("Do you want to delete row")){
    var row = btn.parentNode.parentNode;
    row.parentNode.removeChild(row);
}
}

  $('#part_name').keyup(function () {
                        if ($('#party_code').val() == '') {
                          alert('Name Required');
                          $('#party_code').focus();
                        }
                      });

$(document).on("focusout",".edit-btn", function(){
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu1.php",
    type: "POST",
    data: {
      id1: id1
    },
    success: function(data) {
      $("#party_code").val(data);
    }
  })
});
$(document).on("focusout",".edit-btn", function(){
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu2.php",
    type: "POST",
    data: {
      id1: id1
    },
    success: function(data) {
      $("#part_name").val(data);
    }
  })
});
$(document).on("focusout",".edit-btn", function(){
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu3.php",
    type: "POST",
    data: {
      id1: id1
    },
    success: function(data) {
      $("#jins_code").val(data);
    }
  })
});
$(document).on("focusout",".edit-btn", function(){
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu4.php",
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
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu5.php",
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
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu6.php",
    type: "POST",
    data: {
      id1: id1
    },
    success: function(data) {
      $("#id7").val(data);
    }
  })
});
$(document).on("focusout",".edit-btn", function(){
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu8.php",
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
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu9.php",
    type: "POST",
    data: {
      id1: id1
    },
    success: function(data) {
      $("#tamount").val(data);
    }
  })
});
$(document).on("focusout",".edit-btn", function(){
  var id1 = $('#pinv').val();
  $.ajax({
    url: "cu10.php",
    type: "POST",
    data: {
      id1: id1
    },
    success: function(data) {
      $("#stockdate").val(data);
    }
  })
});
window.onload = function(){
  takeinvsale();takecurnchallan3();tid1();tid2();tid3();tid4();
}

$(document).on("click",".delete-btn", function(){
  if(confirm("Do you really want to delete this record ?")){
    var studentId = $(this).data("id");
    var element = this;
// alert(studentId);
    $.ajax({
      url: "php_pro/dilcus2.php",
      type : "POST",
      data : {id : studentId},
      success : function(data){
        // alert(data);
        if(data == 1){
          takeinvsale();tid1();tid2();tid3();tid4();
          $(element).closest("tr").fadeOut();
        }else{
          $("#error-message").html("Can't Delete Record.").slideDown();
          $("#success-message").slideUp();
        }
      }
    });
  }
});
</script>
<script type="text/javascript" src="js1/jquery.js"></script>
<?php require_once 'include/footer.php'; ?>
