$(document).keydown(function(e) {

  // Set self as the current item in focus
  var self = $(':focus'),
  // Set the form by the current item in focus
  form = self.parents('form:eq(0)'),
  focusable;

  // Array of Indexable/Tab-able items
  focusable = form.find('input,select,button,textarea,table,div[contenteditable=true]').filter(':visible');

  function enterKey(){
    if (e.which === 13 && !self.is('textarea,div[contenteditable=true]')) { // [Enter] key

      // If not a regular hyperlink/button/textarea
      if ($.inArray(self, focusable) && (!self.is('a,button'))){
        // Then prevent the default [Enter] key behaviour from submitting the form
        e.preventDefault();
      } // Otherwise follow the link/button as by design, or put new line in textarea

      // Focus on the next item (either previous or next depending on shift)
      focusable.eq(focusable.index(self) + (e.shiftKey ? -1 : 1)).focus();

      return false;
    }
  }
  // We need to capture the [Shift] key and check the [Enter] key either way.
  if (e.shiftKey) { enterKey() } else { enterKey() }
});


var cur = 0;

function addItem(){

  cur += 1;

  document.getElementById("trows").value = cur;

  var insert_row = document.getElementById("table").insertRow();

  insert_row.innerHTML = "<tr id='trow"+cur+"' style='' >" +
  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' placeholder='نام' name='pcode[]' list='list'  value=''  id='party_code"+cur+"' onkeyup='takename(this.value,"+cur+");'   class='p-0' >" +

  "</td>" +
  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' placeholder='name' name='pname[]' readonly value=''   class='urdu p-0' id='part_name"+cur+"'  >" +

  "</td>" +

  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' placeholder='Nag' name='nagsale[]'  value='' onkeyup='total_nag("+cur+");checknag();hidebtnaddrow("+cur+");'   class='p-0' id='nag"+cur+"'  >" +

  "</td>" +
  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text'  style='font-size:16px;' name='rate_sale[]'  placeholder='RATE' value=''  onkeyup='t_amount_nag("+cur+");'   class='p-0' id='rate"+cur+"' >" +

  "</td>" +
  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' name='lagana[]'  placeholder='lagana' value='10'  onkeyup='t_amount_nag("+cur+");sum_lagana("+cur+");'   class='p-0' id='lgana"+cur+"' >" +

  "</td>" +
  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' name='diff[]'  placeholder='فر ق نگ' value=''  onkeyup='t_amount_nag("+cur+");sum_lagana("+cur+");tsumdif("+cur+")'   class='p-0' id='dif"+cur+"' >" +

  "</td>" +

  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' readonly name='tamou[]'  id='tamount"+cur+"'  onfocusout='sumTamo("+cur+");sum_lagana("+cur+");' value=''  placeholder='Total Amount' required class='p-0'> " +

  "</td>" +


  "<td >" +

  "<button class='addMoreFields '   id='hide_button"+cur+"' type='button'  onkeyup='addItem();'></button>" +

  "</td>" +

  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='button' class='removeFields' id='hide_edit_input"+cur+"' value='del'   ondblclick='deleteRow(this);total_nag("+cur+");sumTamo("+cur+");sum_lagana("+cur+");t_amount_nag("+cur+");;'>" +



  "</td>" +

  "</tr>";

}



// ------------------------------------------------------------------------------sale male nug --------------------------------------------

var cur = 0;
function addItem1(){

  cur += 1;

  document.getElementById("trows").value = cur;

  var insert_row = document.getElementById("table").insertRow();

  insert_row.innerHTML = "<tr id='trow"+cur+"' style='' >" +



  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' placeholder='Nag' name='nagsale[]'  value='' onkeyup='total_nag("+cur+");hidebtnaddrow("+cur+");'   class='p-0' id='nag"+cur+"'  >" +

  "</td>" +
  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text'  style='font-size:16px;' name='rate_sale[]'  placeholder='RATE' value=''  onkeyup='t_amount_nag("+cur+");'   class='p-0' id='rate"+cur+"' >" +

  "</td>" +
  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='text' style='font-size:16px;' readonly name='tamou[]'  id='tamount"+cur+"'  onfocusout='sumTamo("+cur+");sum_lagana("+cur+");' value=''  placeholder='Total Amount' required class='p-0'> " +

  "</td>" +


  "<td >" +

  "<button class='addMoreFields '   id='hide_button"+cur+"' type='button'  onkeyup='addItem();'></button>" +

  "</td>" +

  "<td style='padding:0px;padding-bottom:0px;'>" +

  "<input type='button' class='removeFields' id='hide_edit_input"+cur+"' value='del'   ondblclick='deleteRow(this);total_nag("+cur+");sumTamo("+cur+");sum_lagana("+cur+");t_amount_nag("+cur+");;'>" +



  "</td>" +

  "</tr>";

}
function deleteRow(btn){

  var row = btn.parentNode.parentNode;

  row.parentNode.removeChild(row);

}
function sumTamo(){
  var rows = document.getElementById('trows').value;
  var subtotal = 0;

  for (var i = 1; i <= rows; i++) {

    var nu1 = $("#nag"+i).val() ;
    var nu2 = $("#rate"+i).val() ;

    var  numm= +nu1 *  +nu2;


    if (isNaN(numm)){

      numm = 0;

    }

    else{

      subtotal = Number(numm) + Number(subtotal) ;
    }
  }

  $("#tsumamount").val(subtotal);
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

  $("#tsumamountlagana").val(subtotal);
}
function tsumdif(){
  var rows = document.getElementById('trows').value;
  var subtotal = 0;

  for (var i = 1; i <= rows; i++) {

    var numm1 = $("#dif"+i).val() ;
    var numm2 = $("#nag"+i).val() ;
    var numm= +numm1 * +numm2;

    if (isNaN(numm)){

      numm = 0;

    }

    else{

      subtotal = Number(numm) + Number(subtotal) ;
    }
  }

  $("#tsumamountdifff").val(subtotal);
}
function sumTdif(){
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

  $("#tsumdiffamount").val(subtotal);
}



function t_amount_nag(){
  var x1 = document.getElementById('id5').value;
  var x2 = document.getElementById('id6').value;
  var x3 = document.getElementById('id7').value;

  x4  = (+x3 + +x2).toFixed(0)  ;
  x5  =  +x4 * +x1;
  document.getElementById('tamount').value= x5;
}
function t_amount_nagchallan(){
  var x1 = document.getElementById('id5').value;
  var x2 = document.getElementById('id6').value;

  x5  =  +x1 * +x2;
  document.getElementById('tamount').value= x5;
}


var textbox = document.getElementById("party_code");

textbox.addEventListener("input", function(e){



  var isInputEvent = (Object.prototype.toString.call(e).indexOf("InputEvent") > - 1);



  if(!isInputEvent){

    var cus_name_id = document.getElementById('party_code').value;

    if (window.XMLHttpRequest) {

      // code for IE7+, Firefox, Chrome, Opera, Safari

      xmlhttp = new XMLHttpRequest();

    }

    xmlhttp.onreadystatechange = function() {

      if (this.readyState == 4 && this.status == 200) {

        document.getElementById('part_name').value= this.responseText;

      }

    };

    xmlhttp.open("GET","php_pro/fetch_partyname.php?c="+cus_name_id,true);

    xmlhttp.send();}

  },

  false);



  var textbox = document.getElementById("id4");

  textbox.addEventListener("input", function(e){



    var isInputEvent = (Object.prototype.toString.call(e).indexOf("InputEvent") > - 1);



    if(!isInputEvent){

      var cus_name_id = document.getElementById('id4').value;

      if (window.XMLHttpRequest) {

        // code for IE7+, Firefox, Chrome, Opera, Safari

        xmlhttp = new XMLHttpRequest();

      }

      xmlhttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {

          document.getElementById('urduname').value= this.responseText;

        }

      };

      xmlhttp.open("GET","php_pro/fetch_partyname.php?c="+cus_name_id,true);

      xmlhttp.send();}

    },

    false);



    var textbox = document.getElementById("marfat_id");

    textbox.addEventListener("input", function(e){



      var isInputEvent = (Object.prototype.toString.call(e).indexOf("InputEvent") > - 1);



      if(!isInputEvent){

        var cus_name_id = document.getElementById('marfat_id').value;

        if (window.XMLHttpRequest) {

          // code for IE7+, Firefox, Chrome, Opera, Safari

          xmlhttp = new XMLHttpRequest();

        }

        xmlhttp.onreadystatechange = function() {

          if (this.readyState == 4 && this.status == 200) {

            document.getElementById('marfat_name').value= this.responseText;

          }

        };

        xmlhttp.open("GET","php_pro/fetch_marfatname.php?c="+cus_name_id,true);

        xmlhttp.send();}

      },

      false);



      var textbox = document.getElementById("jins_code");

      textbox.addEventListener("input", function(e){



        var isInputEvent = (Object.prototype.toString.call(e).indexOf("InputEvent") > - 1);



        if(!isInputEvent){

          var cus_name_id = document.getElementById('jins_code').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('jins_name').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/fetch_jinnsname.php?c="+cus_name_id,true);

          xmlhttp.send();}

        },

        false);


        function multinag(){
          var nag = document.getElementById('nag_per').value;

          var rate = document.getElementById('rate').value;


          ratee_amount  =(parseInt(nag) *  parseInt(rate)  ).toFixed(1) ;

          document.getElementById('t_amount').value = ratee_amount;

        }
        function subnag(){
          var sale_nag = document.getElementById('nag_per').value;
          var tnag = document.getElementById('totalnag').value;

          amount  =( parseInt(tnag) -  parseInt(sale_nag)  ).toFixed(0) ;

          document.getElementById('tsumnag').value = amount;

        }
        // $(function(){
        //
        //  var inp.Val= $("#totalnag").val();
        //  if (inp.val().length > 0) {
        // alert("There is No more Nag available");
        // $("#purchi_value").focus();
        //
        // }
        // or
        // if($("#totalnag").val()==''){
        //
        //   alert("BOx Empty");
        //
        // }
        function required_nag()
        {
          var empt = document.getElementById('totalnag').value;

          if (empt <= 0)
          {
            alert("No more Nag Available");
            return true;

          }
          else
          {
            //alert('Code has accepted : you can try another');
            return false;
          }
        }
        function hide_subbtn()
        {
          var val  = document.getElementById('totalnag').value;
          if (val == 0)
          {
            document.getElementById("savebtn").remove();
          }
        }

        function laber_total(){
          var nag = document.getElementById('nag_per').value;
          var rate = document.getElementById('laberamo').value;

          ratee_amount  =( parseInt(nag)  * parseInt(rate)  ).toFixed(1) ;
          if (!isNaN) {
            ratee_amount = 0;
          }
          document.getElementById('tlaber').value = ratee_amount;

        }
        function take_purchi(cur1) {

          var values =document.getElementById("purchi_value").value;

          document.getElementById("purchi"+cur1).value=values;
        }

        function takestockout(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('fetch_stock').innerHTML= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/stock-out.php?c="+cus_name_id,true);

          xmlhttp.send();

        }
        function stockin_val(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('party_code').innerHTML= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/stockin_purchino.php?c="+cus_name_id,true);

          xmlhttp.send();

        }
        // }
        // function take_room(cur1) {
        //
        //   var values =document.getElementById("room").value;
        //
        //   document.getElementById("room1"+cur1).value=values;
        // }
        // function take_rack(cur1) {
        //
        //   var values =document.getElementById("rack").value;
        //
        //   document.getElementById("rack1"+cur1).value=values;
        // }
        // function totalendnag(){
        //   var row1 = document.getElementById('t_nag').value;
        //   var row2 = document.getElementById('tsumnag').value;
        //   remaningamount	 = (parseInt(row2) +  parseInt(row1))  .toFixed(0);
        //
        //   document.getElementById('tsumnag').value = remaningamount;
        //
        //
        // }
        function total_nag(){

          var x1 = document.getElementById('id5').value;
          var x2 = document.getElementById('salenugsum').value;
          var             x3= +x1 + +x2 ;
          document.getElementById('salenugsum').value= x3;
        }


        function checknag() {
          var x1 = document.getElementById('tsumnag').value;
          var x2 = document.getElementById('salenugsum').value;
          if (+x1 <= +x2) {
            $.alert({
              title: 'Alert!',
              content: 'No more Nug Available',
              onDestroy: function() {
                // here the button key 'hey' will be used as the text.
                $('#munshi_perc').focus();
              }
            });
            return false;
          }
        }
        function nugcheck() {
          var x1 = document.getElementById('tsumnag').value;
          var x2 = document.getElementById('salenugsum').value;
          if (+x1 < +x2) {
            alert('Nug Are Complete');
          }
        }

        //
        // $(document).ready(function() {
        //
        //
        //
        //   $('.inputs').keypress(function (e) {
        //
        //     if (e.which === 13) {
        //
        //       e.preventDefault();
        //
        //       var index = $('.inputs').index(this) + 1;
        //
        //       $('.inputs').eq(index).focus();
        //
        //     }
        //
        //   });
        //
        //
        //
        //
        //
        // });


        // stock output
        function partycode(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('party_code').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/pcode-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }
        function partynameout(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('partynamestockout').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/pname-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }

        function jins(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('jins_name').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/jins-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }

        function pnagin(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('pnag').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/pnag-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }

        function inyear(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('yearsout').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/year-sout.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function tnag(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('totalnag').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/nag-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }



        function days_total(){
          var cus_name_id = document.getElementById('purchi_value').value;
          var datestock = document.getElementById('datsstock').value;


          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('amount_days').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/days-sout.php?c="+cus_name_id+"&d="+datestock,true);

          xmlhttp.send();

        }


        function rate_stock_out(){
          var cus_name_id = document.getElementById('purchi_value').value;
          var datestock = document.getElementById('datsstock').value;


          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('rate').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/rate-sout.php?c="+cus_name_id+"&d="+datestock,true);

          xmlhttp.send();

        }



        function amount_stockout(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('t_amount').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/amount-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }







        function labourstockout(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('laberamo').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/labour-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }


        function total_lab(){
          var cus_name_id = document.getElementById('purchi_value').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('tlaber').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/tlabour-sout.php?c="+cus_name_id,true);

          xmlhttp.send();

        }
        // viewmallreport
        function take_party(){
          var cus_name_id = document.getElementById('pcode').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('pcode').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/fetch_partyname.php?c="+cus_name_id,true);


          xmlhttp.send();

        }

        function take_marfat(){
          var cus_name_id = document.getElementById('mcode').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('mmarft_name').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/fetch_marfatname.php?c="+cus_name_id,true);



          xmlhttp.send();

        }



        function take_bank(){
          var cus_name_id = document.getElementById('banckid').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('namabank').innerHTML= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/bankname.php?c="+cus_name_id,true);



          xmlhttp.send();

        }
        // saleparty update

        function partyname(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('cusname').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partyname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        // take sale party namein
        function partyname_account(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('cusname').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partynameenglis.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        // ----------------------
        function unameparty(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('text1').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partynameu.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function addparty(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('address').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partyaddress.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function pename(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('party_code').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function puename(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('part_name').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outuname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        // -------------------------------------
        function takemarft(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('marfat_id').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inmarkft.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takemarka(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('markain').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inmarka.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function takerate(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('purchrate').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inpurrate.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function tvahno(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('vahin').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/incvah.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function tcono(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('conin').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/incont.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function tmunshi(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('munshi_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inmunshi.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takemuns1(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('munshi_perc1').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inmunshi1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function takecom(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('cam_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/incam_perc.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takecom1(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('inv_w_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/incam_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takelab(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('maz_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inmaz_perc.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takelab2(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('maz_perc1').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inmaz_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takekarya(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('karaya_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inkaraya_perc.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function takemarkt(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('market_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inmarket_perc.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takemarket1(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('market_perc1').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/market_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takelcl(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('local_perc1').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/lcl_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takemaz(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('mazda_perc1').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/mazda_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takestorename(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('storename').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/sname_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takestoreamo(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('storekarya').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/samo_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takenaqdi(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('naqadamo').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/naqdi_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function taketlagan(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumamountlagana').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/tlagana_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function taketdif(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumamountdifff').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/tdif_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function taketexp(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('texpvalue').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/texp_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takegrandamo(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('sumexptotalvalue').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/grnadsum_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takekhamamo(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/khamamo_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takekhamamo1(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/khamamo_perc2.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function taketamonug(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('salenugsum').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/chalnnug2.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takesalenag(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('salenugsum').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/salenug_perc1.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function take_amopur(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/inpurchrate.php?c="+cus_name_id,true);
          xmlhttp.send();
        }



        // -----------------------------------
        function p_idfetch(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('name_id').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outid.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function cityname(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('namecity').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partycityname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function phn(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('phnno').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partyphn.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function datep(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('dateparty').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partydate.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takeamount(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('opamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partyamo.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function typeselectuser(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('selectoption').innerHTML= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partytypeuser.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function takeusertypefetch(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('useryear').innerHTML= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partytypeyear.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takeamount_dr(){
          var cus_name_id = document.getElementById('cus_id').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('opamount_cr').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/fetch_partydr.php?c="+cus_name_id,true);
          xmlhttp.send();
        }



        // -----------------------------stockin--------------------------------
        function datein(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('stockdate').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_date.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function parchiin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('purchi_value').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_parchi.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function codein(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('party_code').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_code.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function namein(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('part_name').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_pname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function marfin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('marfat_id').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_mcode.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function marnamein(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('marfat_name').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_mname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function jinsin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('jins_code').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_jins.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function jinsnamein(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('jins_name').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_jinsname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function vehin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('veh').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_veh.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function nug(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('nag_per').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_nag.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function daysin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('days').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_days.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function ratein(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('rate').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_rat.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function amoin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('t_amount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_amo.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function labin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('laberamo').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_labin.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function tlabin(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tlaber').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_tlabin.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function totalnag(){
          var cus_name_id = document.getElementById('invin').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumnag').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_in_tsumnag.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function chalanin(){
          var cus_name_id = document.getElementById('invin').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('fetch_stockinchalan').innerHTML= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/up_stock_inchalan.php?c="+cus_name_id,true);

          xmlhttp.send();

        }



        // remove sale submit btndd
        // function hidebtnsubmint(){
        //   // document.getElementById('rembtn').addClass()='';
        //   //document.getElementById("").disabled = true;
        //   var element = document.getElementById("rembtn");
        //   element.classList.add("d-none");
        //
        // }
        function showbtn(){
          var element = document.getElementById("updatebtn");
          element.classList.remove("d-none");
        }
        function hideaddrow(){
          var element = document.getElementById("addrow");
          element.classList.add("d-none");
        }
        function hidepurchi(){
          var element = document.getElementById("hiideparchi");
          element.classList.add("d-none");
        }
        function hidepurchi1(){
          var element =document.getElementById("showparchi");
          element.classList.remove("d-none");
        }





        function salenagfetch(){
          var cus_name_id = document.getElementById('purchi_value').value;
          var inv = document.getElementById('invout').value;

          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('sale_nagforupdate').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_salenag.php?c="+cus_name_id+"&d="+inv,true);
          xmlhttp.send();
        }



        //--------------------------------------------------stock out update----------------------------------
        function oudate(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('datsstock').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_date.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function outpcode(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('party_code').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_pcode.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function outpname(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('partynamestockout').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_pname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function takepurid(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('takepid').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outid.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takejinslab(){
          var cus_name_id = document.getElementById('takejins').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('maz_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/takejins.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takejinscom(){
          var cus_name_id = document.getElementById('takejins').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('cam_perc').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/takecoms.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function outjins(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('jins_name').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_jins.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function outpnag(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('totalnag').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_totalpnag.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function outdays(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('amount_days').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_days.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function outparchi(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('purchi_value2').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_parchi.php?c="+cus_name_id,true);
          xmlhttp.send();
        }



        function outsnag(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('nag_per').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_snag.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function outrate(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('rate').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_raate.php?c="+cus_name_id,true);
          xmlhttp.send();
        }



        function outamount(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('t_amount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_amount.php?c="+cus_name_id,true);
          xmlhttp.send();
        }







        function outlab(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('laberamo').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_lab.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function outtlab(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tlaber').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_tlab.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function outremnag(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumnag').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_remnag.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function outdetils(){
          var cus_name_id = document.getElementById('invout').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('details').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/up_out_det.php?c="+cus_name_id,true);
          xmlhttp.send();
        }





        function chalanout(){
          var cus_name_id = document.getElementById('invout').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('fetch_stock').innerHTML= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/up_stock_outchalan.php?c="+cus_name_id,true);

          xmlhttp.send();

        }





        //--------------------------------------cradit balance-------------------------
        function takepbal(){
          var cus_name_id = document.getElementById('party_code').value;
          var datevalue = document.getElementById('datevalue').value;



          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('pbalamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/cradit_pbalance.php?c="+cus_name_id+"&d="+datevalue,true);
          xmlhttp.send();
        }
        // ------------------------------------------------stock out mandiiii ------------------------
        function pname(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('name').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outname.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function pnameid(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('idname').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outid.php?c="+cus_name_id,true);
          xmlhttp.send();
        }

        function takejinsfun(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('jins_code').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/takejinsfun.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function cusjins(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('jinsfetch').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/takejinsfun.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function markajins(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('makrajins').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outmarka.php?c="+cus_name_id,true);
          xmlhttp.send();
        }


        function pnag(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumnag').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/taknag.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function pmarkatake(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('marka_p').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outmarka.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function tsalenag(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumnag').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outsalenag.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function tamountp(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/outsaleamount.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function tdiff(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('tsumdiffamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/diffamount.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function remnag(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('reamount').value= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/remningnagamount.php?c="+cus_name_id,true);
          xmlhttp.send();

        }


        // -------------------------------------------------------------------------------
        function balamount_sub(){
          var x1 = document.getElementById('amo').value;
          var x2 = document.getElementById('pbalamount').value;
          var x3 = x2 - x1 ;
          document.getElementById('pbalamount').value= x3;

        }
        function balamount_add(){
          var x1 = document.getElementById('amo').value;
          var x2 = document.getElementById('pbalamount').value;

          x3  =parseInt(x1) +  parseInt(x2)   ;

          document.getElementById('pbalamount').value= x3;

        }

        // sum diffam
        function bagsum(){
          var x1 = document.getElementById('bagid').value;
          var x2 = document.getElementById('tamount').value;

          x3  =parseInt(x1) +  parseInt(x2)   ;

          document.getElementById('tamount').value= x3;

        }


        // hide btn show btn
        function hide_btn(){
          var x1 = document.getElementById('reamount').value;
          var x2 = document.getElementById('nag').value;

          if  (x1 == x2) {
            var element = document.getElementById("hidbtn");
            element.classList.add("d-none");
          }


        }

        function show_btn(){
          var x1 = document.getElementById('reamount').value;
          var x2 = document.getElementById('nag').value;

          if  (x1 == x2) {
            var element = document.getElementById("showbtn");
            element.classList.remove("d-none");
          }

        }

        // rate value for sabzmandi
        // function t_amount_nag(){
        //   var x1 = document.getElementById('nag').value;
        //   var x2 = document.getElementById('rate').value;
        //   var x3 = document.getElementById('lgana').value;
        //
        //
        //   x4  = (parseInt(x3) +  parseInt(x2)   ) ;
        //   x5  =  x4 * x1;
        //
        //
        //
        //   document.getElementById('tamount').value= x5;
        //
        // }
        function tsumfetch(){
          var x1 = document.getElementById('tsumamount').value;
          var x2 = document.getElementById('tamount').value;


          x3  =parseInt(x1) +  parseInt(x2) ;




          document.getElementById('tsumamount').value= x3;

        }
        function check_nag(){
          var x1 = document.getElementById('nag').value;
          var x2 = document.getElementById('reamount').value;
          if ( +x1 > +x2) {
            alert('wrongs Attemps');
          }

        }
        // -------------------------------------------------------------------------------
        // exp calcucaltions
        function takepurchase(){
          var x1 = document.getElementById('tsumnag').value;
          var x2 = document.getElementById('purchrate').value;


          x3  =x1 *  x2;




          document.getElementById('tsumamount').value= x3;

        }

        function perc(){

          var  show_rate_nag_amount = document.getElementById('tsumamount').value;

          var  cam_perc = document.getElementById('cam_perc').value;



          remaningamount	 = (parseInt(cam_perc) / 100  * parseInt(show_rate_nag_amount))  .toFixed(0);

          document.getElementById('inv_w_perc').value = remaningamount;



        }

        function perc1(){

          var  inv_w_perc = document.getElementById('inv_w_perc').value;

          var  show_rate_nag_amount = document.getElementById('tsumamount').value;



          remaningamount	 =(inv_w_perc / show_rate_nag_amount  *  100) .toFixed(1);

          document.getElementById('cam_perc').value = remaningamount;



        }

        function mazdori(){

          var  tsumnag = document.getElementById('tsumnag').value;

          var  maz_perc = document.getElementById('maz_perc').value;



          remaningamount	 = (parseInt(maz_perc)   * parseInt(tsumnag))  .toFixed(0);

          document.getElementById('maz_perc1').value = remaningamount;



        }

        function mazdori1(){

          var  maz_perc1 = document.getElementById('maz_perc1').value;

          var  tsumnag = document.getElementById('tsumnag').value;



          remaningamount	 =(maz_perc1 / tsumnag ) .toFixed(1);

          document.getElementById('maz_perc').value = remaningamount;



        }



        function bardana_fun(){


          var  bardana = document.getElementById('bardana').value;




          document.getElementById('bardana1').value = bardana;



        }

        function bardana_fun1(){

          var  bardana1 = document.getElementById('bardana1').value;



          document.getElementById('bardana').value = bardana1;



        }
        function karaya(){

          var  tsumnag = document.getElementById('tsumnag').value;

          var  karaya_perc = document.getElementById('karaya_perc').value;



          remaningamount	 = (parseInt(karaya_perc)* parseInt(tsumnag))  .toFixed(0);

          document.getElementById('karaya_perc1').value = karaya_perc;



        }

        function karaya1(){

          var  karaya_perc1 = document.getElementById('karaya_perc1').value;

          var  tsumnag = document.getElementById('tsumnag').value;



          remaningamount	 =(karaya_perc1/ tsumnag).toFixed(1);

          document.getElementById('karaya_perc').value = karaya_perc1;



        }



        function oninputlocal() {

          var x = document.getElementById("local_perc").value;

          document.getElementById("local_perc1").value = x;

        }

        function oninputmazda() {

          var x = document.getElementById("mazda_perc").value;

          document.getElementById("mazda_perc1").value = x;

        }

        function market(){

          var  tsumnag = document.getElementById('tsumnag').value;

          var  market_perc = document.getElementById('market_perc').value;



          remaningamount	 = (market_perc  * tsumnag) .toFixed(0);

          document.getElementById('market_perc1').value = remaningamount;



        }

        function market1(){

          var  market_perc1 = document.getElementById('market_perc1').value;

          var  tsumnag = document.getElementById('tsumnag').value;



          remaningamount	 =(market_perc1 / tsumnag).toFixed(1);

          document.getElementById('market_perc').value = remaningamount;



        }

        function munshi(){

          var  tsumnag = document.getElementById('tsumnag').value;

          var  munshi_perc = document.getElementById('munshi_perc').value;



          remaningamount	 = (munshi_perc * tsumnag) .toFixed(0);

          document.getElementById('munshi_perc1').value = remaningamount;



        }

        function munshi112(){

          var  munshi_perc1 = document.getElementById('munshi_perc1').value;

          var  tsumnag = document.getElementById('tsumnag').value;

          remaningamount	 =(munshi_perc1 / tsumnag)  .toFixed(1);

          document.getElementById('munshi_perc').value = remaningamount;

        }


        // sum of exp
        function sumexptotal(){




          var  a  = document.getElementById('local_perc1').value;
          var  b  = document.getElementById('mazda_perc1').value;

          var  c = document.getElementById('market_perc1').value;
          var  d = document.getElementById('munshi_perc1').value;

          var  e = document.getElementById('storekarya').value;

          var  x = document.getElementById('inv_w_perc').value;
          var  y = document.getElementById('maz_perc1').value;
          var  z = document.getElementById('karaya_perc1').value;
          var  naqadamo = document.getElementById('naqadamo').value;


          remaningamount= +a + +b + +c + +d + +e + +x + +y + +z  + +naqadamo  ;
          document.getElementById('texpvalue').value = remaningamount;


        }
        function sumexpsumgrandtotal(){


          var  texpvalue= document.getElementById('texpvalue').value;
          var  tsumamount = document.getElementById('tsumamount').value;


          remaningamount= (+tsumamount) - ( +texpvalue) ;
          document.getElementById('sumexptotalvalue').value = remaningamount;
        }
        function totavg(){

          var  x = document.getElementById('tsumamount').value;

          var  y = document.getElementById('tsumnag').value;


          remaningamount=(+x / +y).toFixed(0) ;
          document.getElementById('avgidtot').value = remaningamount;
        }


        function takecurnchallan(){
          var cus_name_id = document.getElementById('pinv').value;
          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('table').innerHTML= this.responseText;
            }
          };
          xmlhttp.open("GET","php_pro/stock-out.php?c="+cus_name_id,true);
          xmlhttp.send();
        }
        function takecurnchallan1(){
          var cus_name_id = document.getElementById('pinv').value;


          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('table').innerHTML= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/takechalan.php?c="+cus_name_id,true);

          xmlhttp.send();

        }
        function takecurnchallan3(){
          var cus_name_id = document.getElementById('stockdate').value;


          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('table').innerHTML= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/takesalemale.php?c="+cus_name_id,true);

          xmlhttp.send();

        }
        function take_party(){
          var cus_name_id = document.getElementById('pcode').value;

          if (window.XMLHttpRequest) {

            // code for IE7+, Firefox, Chrome, Opera, Safari

            xmlhttp = new XMLHttpRequest();

          }

          xmlhttp.onreadystatechange = function() {

            if (this.readyState == 4 && this.status == 200) {

              document.getElementById('pname').value= this.responseText;

            }

          };

          xmlhttp.open("GET","php_pro/fetch_partyname.php?c="+cus_name_id,true);


          xmlhttp.send();

        }

        function cr_date(){
          var cus_name_id = document.getElementById('inv_cr').value;

          if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
          }
          xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              document.getElementById('datevalue').value= this.responseText;  }
            };
            xmlhttp.open("GET","php_pro/cr_up1.php?c="+cus_name_id,true);
            xmlhttp.send();
          }
          function cr_cusid(){
            var cus_name_id = document.getElementById('inv_cr').value;

            if (window.XMLHttpRequest) {
              // code for IE7+, Firefox, Chrome, Opera, Safari
              xmlhttp = new XMLHttpRequest();
            }
            xmlhttp.onreadystatechange = function() {
              if (this.readyState == 4 && this.status == 200) {
                document.getElementById('party_code').value= this.responseText;  }
              };
              xmlhttp.open("GET","php_pro/cr_up2.php?c="+cus_name_id,true);
              xmlhttp.send();
            }
            function cr_cusname(){
              var cus_name_id = document.getElementById('inv_cr').value;

              if (window.XMLHttpRequest) {
                // code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp = new XMLHttpRequest();
              }
              xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                  document.getElementById('part_name').value= this.responseText;  }
                };
                xmlhttp.open("GET","php_pro/cr_up3.php?c="+cus_name_id,true);
                xmlhttp.send();
              }
              function cr_nafunr(){
                var cus_name_id = document.getElementById('inv_cr').value;

                if (window.XMLHttpRequest) {
                  // code for IE7+, Firefox, Chrome, Opera, Safari
                  xmlhttp = new XMLHttpRequest();
                }
                xmlhttp.onreadystatechange = function() {
                  if (this.readyState == 4 && this.status == 200) {
                    document.getElementById('cr_nar').value= this.responseText;  }
                  };
                  xmlhttp.open("GET","php_pro/cr_up4.php?c="+cus_name_id,true);
                  xmlhttp.send();
                }
                function cr_bal(){
                  var cus_name_id = document.getElementById('inv_cr').value;

                  if (window.XMLHttpRequest) {
                    // code for IE7+, Firefox, Chrome, Opera, Safari
                    xmlhttp = new XMLHttpRequest();
                  }
                  xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                      document.getElementById('amo').value= this.responseText;  }
                    };
                    xmlhttp.open("GET","php_pro/cr_up5.php?c="+cus_name_id,true);
                    xmlhttp.send();
                  }
                  function cr_dram(){
                    var cus_name_id = document.getElementById('inv_cr').value;

                    if (window.XMLHttpRequest) {
                      // code for IE7+, Firefox, Chrome, Opera, Safari
                      xmlhttp = new XMLHttpRequest();
                    }
                    xmlhttp.onreadystatechange = function() {
                      if (this.readyState == 4 && this.status == 200) {
                        document.getElementById('cr_bank').value= this.responseText;  }
                      };
                      xmlhttp.open("GET","php_pro/cr_up6.php?c="+cus_name_id,true);
                      xmlhttp.send();
                    }
                    // ------------------------------------agrai update -------------------------------------
                    function agri1(){
                      var cus_name_id = document.getElementById('inc_agri').value;

                      if (window.XMLHttpRequest) {
                        // code for IE7+, Firefox, Chrome, Opera, Safari
                        xmlhttp = new XMLHttpRequest();
                      }
                      xmlhttp.onreadystatechange = function() {
                        if (this.readyState == 4 && this.status == 200) {
                          document.getElementById('datevalue').value= this.responseText;  }
                        };
                        xmlhttp.open("GET","php_pro/agrai_up1.php?c="+cus_name_id,true);
                        xmlhttp.send();
                      }
                      function agri2(){
                        var cus_name_id = document.getElementById('inc_agri').value;

                        if (window.XMLHttpRequest) {
                          // code for IE7+, Firefox, Chrome, Opera, Safari
                          xmlhttp = new XMLHttpRequest();
                        }
                        xmlhttp.onreadystatechange = function() {
                          if (this.readyState == 4 && this.status == 200) {
                            document.getElementById('party_code').value= this.responseText;  }
                          };
                          xmlhttp.open("GET","php_pro/agrai_up2.php?c="+cus_name_id,true);
                          xmlhttp.send();
                        }
                        function agri3(){
                          var cus_name_id = document.getElementById('inc_agri').value;

                          if (window.XMLHttpRequest) {
                            // code for IE7+, Firefox, Chrome, Opera, Safari
                            xmlhttp = new XMLHttpRequest();
                          }
                          xmlhttp.onreadystatechange = function() {
                            if (this.readyState == 4 && this.status == 200) {
                              document.getElementById('part_name').value= this.responseText;  }
                            };
                            xmlhttp.open("GET","php_pro/agrai_up3.php?c="+cus_name_id,true);
                            xmlhttp.send();
                          }
                          function agri4(){
                            var cus_name_id = document.getElementById('inc_agri').value;

                            if (window.XMLHttpRequest) {
                              // code for IE7+, Firefox, Chrome, Opera, Safari
                              xmlhttp = new XMLHttpRequest();
                            }
                            xmlhttp.onreadystatechange = function() {
                              if (this.readyState == 4 && this.status == 200) {
                                document.getElementById('naragrai').value= this.responseText;  }
                              };
                              xmlhttp.open("GET","php_pro/agrai_up4.php?c="+cus_name_id,true);
                              xmlhttp.send();
                            }
                            function agri5(){
                              var cus_name_id = document.getElementById('inc_agri').value;

                              if (window.XMLHttpRequest) {
                                // code for IE7+, Firefox, Chrome, Opera, Safari
                                xmlhttp = new XMLHttpRequest();
                              }
                              xmlhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                  document.getElementById('amo').value= this.responseText;  }
                                };
                                xmlhttp.open("GET","php_pro/agrai_up5.php?c="+cus_name_id,true);
                                xmlhttp.send();
                              }

                              function agri6(){
                                var cus_name_id = document.getElementById('inc_agri').value;

                                if (window.XMLHttpRequest) {
                                  // code for IE7+, Firefox, Chrome, Opera, Safari
                                  xmlhttp = new XMLHttpRequest();
                                }
                                xmlhttp.onreadystatechange = function() {
                                  if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('cr_bank').value= this.responseText;  }
                                  };
                                  xmlhttp.open("GET","php_pro/agrai_up6.php?c="+cus_name_id,true);
                                  xmlhttp.send();
                                }


                                // --------------------------------------------------------debit update----------------------

                                function drfun1(){
                                  var cus_name_id = document.getElementById('inc_agri').value;

                                  if (window.XMLHttpRequest) {
                                    // code for IE7+, Firefox, Chrome, Opera, Safari
                                    xmlhttp = new XMLHttpRequest();
                                  }
                                  xmlhttp.onreadystatechange = function() {
                                    if (this.readyState == 4 && this.status == 200) {
                                      document.getElementById('datevalue').value= this.responseText;  }
                                    };
                                    xmlhttp.open("GET","php_pro/dr_up1.php?c="+cus_name_id,true);
                                    xmlhttp.send();
                                  }
                                  function drfun2(){
                                    var cus_name_id = document.getElementById('inc_agri').value;

                                    if (window.XMLHttpRequest) {
                                      // code for IE7+, Firefox, Chrome, Opera, Safari
                                      xmlhttp = new XMLHttpRequest();
                                    }
                                    xmlhttp.onreadystatechange = function() {
                                      if (this.readyState == 4 && this.status == 200) {
                                        document.getElementById('party_code').value= this.responseText;  }
                                      };
                                      xmlhttp.open("GET","php_pro/dr_up2.php?c="+cus_name_id,true);
                                      xmlhttp.send();
                                    }
                                    function drfun3(){
                                      var cus_name_id = document.getElementById('inc_agri').value;

                                      if (window.XMLHttpRequest) {
                                        // code for IE7+, Firefox, Chrome, Opera, Safari
                                        xmlhttp = new XMLHttpRequest();
                                      }
                                      xmlhttp.onreadystatechange = function() {
                                        if (this.readyState == 4 && this.status == 200) {
                                          document.getElementById('part_name').value= this.responseText;  }
                                        };
                                        xmlhttp.open("GET","php_pro/dr_up3.php?c="+cus_name_id,true);
                                        xmlhttp.send();
                                      }
                                      function drfun4(){
                                        var cus_name_id = document.getElementById('inc_agri').value;

                                        if (window.XMLHttpRequest) {
                                          // code for IE7+, Firefox, Chrome, Opera, Safari
                                          xmlhttp = new XMLHttpRequest();
                                        }
                                        xmlhttp.onreadystatechange = function() {
                                          if (this.readyState == 4 && this.status == 200) {
                                            document.getElementById('nar_dr').value= this.responseText;  }
                                          };
                                          xmlhttp.open("GET","php_pro/dr_up4.php?c="+cus_name_id,true);
                                          xmlhttp.send();
                                        }
                                        function drfun5(){
                                          var cus_name_id = document.getElementById('inc_agri').value;

                                          if (window.XMLHttpRequest) {
                                            // code for IE7+, Firefox, Chrome, Opera, Safari
                                            xmlhttp = new XMLHttpRequest();
                                          }
                                          xmlhttp.onreadystatechange = function() {
                                            if (this.readyState == 4 && this.status == 200) {
                                              document.getElementById('amo').value= this.responseText;  }
                                            };
                                            xmlhttp.open("GET","php_pro/dr_up5.php?c="+cus_name_id,true);
                                            xmlhttp.send();
                                          }
                                          function drfun6(){
                                            var cus_name_id = document.getElementById('inc_agri').value;

                                            if (window.XMLHttpRequest) {
                                              // code for IE7+, Firefox, Chrome, Opera, Safari
                                              xmlhttp = new XMLHttpRequest();
                                            }
                                            xmlhttp.onreadystatechange = function() {
                                              if (this.readyState == 4 && this.status == 200) {
                                                document.getElementById('bankdr').value= this.responseText;  }
                                              };
                                              xmlhttp.open("GET","php_pro/dr_up6.php?c="+cus_name_id,true);
                                              xmlhttp.send();
                                            }
                                            // urdu keybord
                                            // -------------------------------------------sale male challan insert-------------------------------------------

                                            function savefunsale() {
                                              var id1 = document.getElementById("pinv").value;
                                              var id4 = document.getElementById("id4").value;
                                              var id5 = document.getElementById("id5").value;
                                              var id6 = document.getElementById("id6").value;
                                              var id7 = document.getElementById("id7").value;
                                              var id8 = document.getElementById("id8").value;
                                              var id9 = document.getElementById("stockdate").value;
                                              var id10 = document.getElementById("invi").value;
                                              var id11 = document.getElementById("jins_code").value;

                                              // Returns successful data submission message when the entered information is stored in database.
                                              var dataString = 'id1=' + id1 +  '&id4=' + id4 + '&id5=' + id5 + '&id6=' + id6 + '&id7=' + id7 + '&id8=' + id8 + '&id9=' + id9 +'&id10='+id10+'&id11='+id11;
                                              if (id1 == '' ) {
                                                alert("Please Fill All Fields");
                                              } else {
                                                // AJAX code to submit form.
                                                $.ajax({
                                                  type: "POST",
                                                  url: "php_pro/fetch_c.php",
                                                  data: dataString,
                                                  cache: false,
                                                  success: function(html) {
                                                    alert("Data Successful  Inserted");
                                                    takecurnchallan();
                                                      takeinvsale1();
                                                      takesalenag();
                                                      checknag();

                                                    $("#saleform").trigger("reset");

                                                    document.getElementById('invi').focus();
                                                  }
                                                });
                                              }
                                              return false;
                                            }
                                            function tid1(){
                                              var cus_name_id = document.getElementById('stockdate').value;

                                              if (window.XMLHttpRequest) {
                                                // code for IE7+, Firefox, Chrome, Opera, Safari
                                                xmlhttp = new XMLHttpRequest();
                                              }
                                              xmlhttp.onreadystatechange = function() {
                                                if (this.readyState == 4 && this.status == 200) {
                                                  document.getElementById('tnug').innerHTML= this.responseText;  }
                                                };
                                                xmlhttp.open("GET","php_pro/tsalenug.php?c="+cus_name_id,true);
                                                xmlhttp.send();
                                              }
                                              function tid2(){
                                                var cus_name_id = document.getElementById('stockdate').value;

                                                if (window.XMLHttpRequest) {
                                                  // code for IE7+, Firefox, Chrome, Opera, Safari
                                                  xmlhttp = new XMLHttpRequest();
                                                }
                                                xmlhttp.onreadystatechange = function() {
                                                  if (this.readyState == 4 && this.status == 200) {
                                                    document.getElementById('tlaga').innerHTML= this.responseText;  }
                                                  };
                                                  xmlhttp.open("GET","php_pro/tsalelaga.php?c="+cus_name_id,true);
                                                  xmlhttp.send();
                                                }
                                                function tid3(){
                                                  var cus_name_id = document.getElementById('stockdate').value;

                                                  if (window.XMLHttpRequest) {
                                                    // code for IE7+, Firefox, Chrome, Opera, Safari
                                                    xmlhttp = new XMLHttpRequest();
                                                  }
                                                  xmlhttp.onreadystatechange = function() {
                                                    if (this.readyState == 4 && this.status == 200) {
                                                      document.getElementById('tdif').innerHTML= this.responseText;  }
                                                    };
                                                    xmlhttp.open("GET","php_pro/tsaledif.php?c="+cus_name_id,true);
                                                    xmlhttp.send();
                                                  }
                                                  function tid4(){
                                                    var cus_name_id = document.getElementById('stockdate').value;

                                                    if (window.XMLHttpRequest) {
                                                      // code for IE7+, Firefox, Chrome, Opera, Safari
                                                      xmlhttp = new XMLHttpRequest();
                                                    }
                                                    xmlhttp.onreadystatechange = function() {
                                                      if (this.readyState == 4 && this.status == 200) {
                                                        document.getElementById('tamo').innerHTML= this.responseText;  }
                                                      };
                                                      xmlhttp.open("GET","php_pro/tsaleamo.php?c="+cus_name_id,true);
                                                      xmlhttp.send();
                                                    }
                                                    function savefunsale2() {
                                                      var id1 = document.getElementById("pinv").value;
                                                      var id4 = document.getElementById("party_code").value;
                                                      var id5 = document.getElementById("id5").value;
                                                      var id6 = document.getElementById("id6").value;
                                                      var id7 = document.getElementById("id7").value;
                                                      var id8 = document.getElementById("id8").value;
                                                      var id9 = document.getElementById("stockdate").value;
                                                      var id10 = document.getElementById("jins_code").value;


                                                      // Returns successful data submission message when the entered information is stored in database.
                                                      var dataString = 'id1=' + id1 +  '&id4=' + id4 + '&id5=' + id5 + '&id6=' + id6 + '&id7=' + id7 + '&id8=' + id8 + '&id9=' + id9 +'&id10='+id10;
                                                      if (id1 == '' ) {
                                                        alert("Please Fill All Fields");
                                                      } else {
                                                        // AJAX code to submit form.
                                                        $.ajax({
                                                          type: "POST",
                                                          url: "php_pro/fetch_c2.php",
                                                          data: dataString,
                                                          cache: false,
                                                          success: function(html) {
                                                            if (html==1) {
                                                              takecurnchallan3();
                                                              takeinvsale();
                                                              tid1();tid2();tid3();tid4();
                                                              $(".form_container").trigger("reset");
                                                              alert('Data Are Successfully Insertd');
                                                              document.getElementById('party_code').focus();
                                                            }else{
                                                              alert('Some things Problems');

                                                            }

                                                          }
                                                        });
                                                      }
                                                      return false;
                                                    }


                                                    // ------------------------------------------------------------challan-------------------------------------
                                                    function savefunchalan() {
                                                      var id1 = document.getElementById("pinv").value;
                                                      var id2 = document.getElementById("id5").value;
                                                      var id3 = document.getElementById("id6").value;
                                                      var id4 = document.getElementById("stockdate").value;
                                                      var jins = document.getElementById("subjins").value;


                                                      // Returns successful data submission message when the entered information is stored in database.
                                                      var dataString = 'id1=' + id1 +  '&id2=' + id2 + '&id3=' + id3 + '&id4=' + id4 +'&jins='+jins;
                                                      if (id1 == '' ) {
                                                        alert("Please Fill All Fields");
                                                      } else {
                                                        // AJAX code to submit form.
                                                        $.ajax({
                                                          type: "POST",
                                                          url: "php_pro/fetch_chaln.php",
                                                          data: dataString,
                                                          cache: false,
                                                          success: function(html) {

                                                            document.getElementById('id5').focus();
                                                            taketamonug();
                                                            $("#fupForm1").trigger("reset");

                                                          }
                                                        });
                                                      }
                                                      return false;
                                                    }
                                                    //   $(document).on("click",".editbtn",function(){
                                                    //   var id3 =$("#id4").val();
                                                    //   alert(id3);
                                                    // })

                                                    // var id2 = document.getElementById("id2").value;
                                                    // var id3 = document.getElementById("id3").value;
                                                    //
                                                    // var id4 = document.getElementById("id4").value;
                                                    // var id5 = document.getElementById("id5").value;
                                                    // var id6 = document.getElementById("id6").value;
                                                    // var id7 = document.getElementById("id7").value;
                                                    // var id8 = document.getElementById("id8").value;
                                                    // var id9 = document.getElementById("stockdate").value;

                                                    // Returns successful data submission message when the entered information is stored in database.
                                                    // var dataString = 'id1=' + id1 +  '&id4=' + id4 + '&id5=' + id5 + '&id6=' + id6 + '&id7=' + id7 + '&id8=' + id8 + '&id9=' + id9 + '&id2='+ id2 + '&id3='+id3;
                                                    // if (id1 == '' ) {
                                                    //   alert("Please Fill All Fields");
                                                    // } else {
                                                    //   // AJAX code to submit form.
                                                    //   $.ajax({
                                                    //     type: "POST",
                                                    //     url: "php_pro/fetch_cupdate.php",
                                                    //     data: dataString,
                                                    //     cache: false,
                                                    //     success: function(html) {
                                                    //       $.alert({
                                                    //         title: 'Alert!',
                                                    //         content: 'Delte Data Done',
                                                    //         onDestroy: function() {
                                                    //           // here the button key 'hey' will be used as the text.
                                                    //           $('#id4').focus();
                                                    //         }
                                                    //       });
                                                    //       return false;
                                                    //     }
                                                    //   });
                                                    // }
                                                    // return false;
                                                    // }
                                                    // --------------------------------update------------------------------------------
                                                    // function check() {
                                                    //   alret('hello');
                                                    // }

                                                    // -----------------------------------------------------delete---------------------------------


                                                    function takeinvsale(){
                                                      var cus_name_id = document.getElementById('party_code').value;
                                                      if (window.XMLHttpRequest) {
                                                        // code for IE7+, Firefox, Chrome, Opera, Safari
                                                        xmlhttp = new XMLHttpRequest();
                                                      }
                                                      xmlhttp.onreadystatechange = function() {
                                                        if (this.readyState == 4 && this.status == 200) {
                                                          document.getElementById('pinv').value= this.responseText;
                                                        }
                                                      };
                                                      xmlhttp.open("GET","php_pro/fetch_inv.php?c="+cus_name_id,true);
                                                      xmlhttp.send();
                                                    }
                                                    function takeinvsale1(){
                                                      var cus_name_id = document.getElementById('party_code').value;
                                                      if (window.XMLHttpRequest) {
                                                        // code for IE7+, Firefox, Chrome, Opera, Safari
                                                        xmlhttp = new XMLHttpRequest();
                                                      }
                                                      xmlhttp.onreadystatechange = function() {
                                                        if (this.readyState == 4 && this.status == 200) {
                                                          document.getElementById('invi').value= this.responseText;
                                                        }
                                                      };
                                                      xmlhttp.open("GET","php_pro/fetch_inv1.php?c="+cus_name_id,true);
                                                      xmlhttp.send();
                                                    }




                                                    var yas;
                                                    function arabicValue(txt) {
                                                      yas = txt.value;
                                                      yas = yas.replace(/`/g, "~");
                                                      yas = yas.replace(/0/g, "0");
                                                      yas = yas.replace(/1/g, "1");
                                                      yas = yas.replace(/2/g, "2");
                                                      yas = yas.replace(/3/g, "3");
                                                      yas = yas.replace(/4/g, "4");
                                                      yas = yas.replace(/5/g, "5");
                                                      yas = yas.replace(/6/g, "6");
                                                      yas = yas.replace(/7/g, "7");
                                                      yas = yas.replace(/8/g, "8");
                                                      yas = yas.replace(/9/g, "9");
                                                      yas  = yas.replace(/q/g, "ق");
                                                      yas  = yas.replace(/w/g, "و");
                                                      yas  = yas.replace(/e/g, "ع");
                                                      yas  = yas.replace(/r/g, "ر");
                                                      yas  = yas.replace(/t/g, "ت");
                                                      yas  = yas.replace(/y/g, "ے");
                                                      yas  = yas.replace(/u/g, "ء");
                                                      yas  = yas.replace(/i/g, "ی");
                                                      yas  = yas.replace(/o/g, "ہ");
                                                      yas  = yas.replace(/p/g, "پ");
                                                      yas  = yas.replace(/\[/g, "[");
                                                      yas  = yas.replace(/a/g, "ا");
                                                      yas  = yas.replace(/s/g, "س");
                                                      yas  = yas.replace(/d/g, "د");
                                                      yas  = yas.replace(/f/g, "ف");
                                                      yas  = yas.replace(/g/g, "گ");
                                                      yas  = yas.replace(/h/g, "ھ");
                                                      yas  = yas.replace(/j/g, "ج");
                                                      yas  = yas.replace(/k/g, "ک");
                                                      yas  = yas.replace(/l/g, "ل");
                                                      yas = yas.replace(/\;/g, "؛");
                                                      yas  = yas.replace(/\'/g, "'");
                                                      yas  = yas.replace(/z/g, "‍‍‍‍‍‍‍‍‍‍‍ز");
                                                      yas  = yas.replace(/x/g, "ش");
                                                      yas  = yas.replace(/c/g, "چ");
                                                      yas  = yas.replace(/v/g, "ط");
                                                      yas  = yas.replace(/b/g, "ب");
                                                      yas  = yas.replace(/n/g, "ن");
                                                      yas  = yas.replace(/m/g, "م");
                                                      yas  = yas.replace(/\,/g, "،");
                                                      yas  = yas.replace(/\./g, "۔");
                                                      yas  = yas.replace(/\//g, "ظ");
                                                        yas  = yas.replace(/~/g, " ّ");
                                                        yas  = yas.replace(/Q/g, "َۂ");
                                                        yas  = yas.replace(/W/g, "ً");
                                                        yas  = yas.replace(/E/g, "ُذ");
                                                        yas  = yas.replace(/R/g,"ڑٌ");
                                                        yas  = yas.replace(/T/g, "ٹ");
                                                        yas  = yas.replace(/Y/g, "ّّّّّّّّّّّّّّّّّّّّّّّّ");
                                                        yas  = yas.replace(/U/g, "ؤ");
                                                        yas  = yas.replace(/I/g, "~");
                                                        yas  = yas.replace(/O/g, "ۃ");
                                                        yas  = yas.replace(/P/g, "");
                                                        yas  = yas.replace(/A/g, "آِ");
                                                        yas  = yas.replace(/S/g, "صٍ");
                                                        yas  = yas.replace(/D/g, "ڈ");
                                                        yas  = yas.replace(/F/g, "ي");
                                                        yas  = yas.replace(/G/g, "غ");
                                                        yas  = yas.replace(/H/g, "ح");
                                                        yas  = yas.replace(/J/g, "ض");
                                                        yas  = yas.replace(/K/g, "خ");
                                                        yas  = yas.replace(/L/g, "");
                                                        yas  = yas.replace(/Z/g, "ذ‍‍‍‍‍‍‍‍‍‍‍‍‍‍‍‍‍‍‍‍‌‌‌‌‌‌‌‌‌‌");
                                                        yas  = yas.replace(/X/g, "ژْ‌‌‌‌‌‌");
                                                        yas  = yas.replace(/C/g, "ْ‌‌‌‌‌‌‌‌ث");
                                                        yas  = yas.replace(/V/g, "ظْ‌‌‌‌‌‌‌‌");

                                                        yas  = yas.replace(/B/g, "");
                                                        yas  = yas.replace(/N/g, "ں");
                                                        yas  = yas.replace(/M/g, "،");

                                                        txt.value = yas;
                                                      }
