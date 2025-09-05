var cur = 0;

function addc(){

// cartid

cur += 1;
var bilstatus=$("#bilstatus").val();

document.getElementById("chide").value = cur;
var cname = document.getElementById("cname").value;
var urduname = document.getElementById("urduname").innerHTML;
var cnug = document.getElementById("cnug").value;
var crate = document.getElementById("crate").value;
var claga = document.getElementById("claga").value;
var c2rate = document.getElementById("c2rate").value;
var camo = document.getElementById("camo").value;
var cdate = document.getElementById("cdate").value;
var jins2 = document.getElementById("jins_code").value;
if(c2rate == 0){
 var kamo =crate; 
}else{
 var kamo =c2rate;
}
var khamamo = +cnug * +kamo ;
if(c2rate!=0){
var diffamo = +cnug * (+crate - +c2rate);
}else{
var diffamo =0;
}
if(bilstatus==1){
var check = "addrow";
}else if(bilstatus==2){
var check = "d-none";
}
var insert_row = document.getElementById("ctable").insertRow();
insert_row.innerHTML = "<tr id='trow"+cur+"'>"
+"<td class='addrow'  contentEditable='true' >" + "<input  type='text' class='form-control cdate'  name='cdate[]' id='cdate"+cur+"' value='"+cdate+"' placeholder='Date' >" + "</td>"
+"<td class='addrow ' contentEditable='true'>" +"<input  type='text' list='list' class='form-control cname'   name='cname[]' id='cname"+cur+"'  value='"+cname+"' >" +  "</td>"
+"<td class='addrow ' contentEditable='true'>" + "<input  type='text' class='form-control urduname'   name='urduname[]' id='urduname"+cur+"'  value='"+urduname+"' >" +  "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input   type='text' class='form-control cnug' onkeyup='creteamo2("+cur+");recalfun();sumexptotal();sumexpsumgrandtotal();'  name='cnug[]' id='cnug"+cur+"'  value='"+cnug+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input  type='text' class='form-control crate'  onkeyup='creteamo2("+cur+");recalfun();sumexptotal();sumexpsumgrandtotal();' name='crate[]' id='crate"+cur+"' value='"+crate+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input  type='text' class='form-control jins2'     name='jins2[]' id='jins2"+cur+"' value='"+jins2+"' >" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input  type='text'  class='form-control claga'  name='claga[]' id='claga"+cur+"' value='"+claga+"' placeholder='پیکنگ' >" + "</td>"

+"<td class='addrow ' contentEditable='true'>" + "<input  type='text' class='form-control c2rate' onkeyup='creteamo2("+cur+");recalfun();sumexptotal();sumexpsumgrandtotal();'  name='c2rate[]'  id='c2rate"+cur+"'  value='"+c2rate+"'  placeholder='Rate 2'>" + "</td>"
+"<td class='addrow' contentEditable='true'>" + "<input type='text' class='form-control khamamo'  name='khaammo[]'  id='khamamo"+cur+"'  value='"+khamamo+"'  placeholder='Amount 2'>" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input type='text' class='form-control camo'  name='camo[]'  id='camo"+cur+"'  value='"+camo+"'  placeholder='Amount'>" + "</td>"

+"<td class='addrow' contentEditable='true'>" + "<input type='hidden' class='form-control difamo '  name='difamo[]'  id='difamo"+cur+"'  value='"+diffamo+"'  placeholder='Dif Amo'>" + "<button type='button' class='btn btn-danger d-inline' name='button' onclick='cdelete(this);recalfun();sumexptotal();sumexpsumgrandtotal();'>X</button>" + "</td>"

+"</tr>";
const scrollContainer = document.querySelector('.scroll-container');
scrollContainer.scrollTop = scrollContainer.scrollHeight;





console.log(bilstatus);
if(bilstatus==1){
$("#cdate").select();

}else if(bilstatus==2){
$("#cdate").select();
}else if(bilstatus==3){
$("#cdate").select();
}


$("#cnug").val("");
$("#c2rate").val("");


$("#crate").val("");

// add total nug



var rows = 1000;

var subnug= 0;

var subamo= 0;

var laga= 0;


var diff = 0;


var editnug = $("#hidenug").val() ;

var edithidekhamo = $("#hidekhamo").val() ;

var edithidelagana = $("#hidelagana").val() ;
for (var i = 1; i <= rows; i++) {

var cnug = $("#cnug"+i).val() ;

var crate = $("#crate"+i).val() ;
var diffamo = $("#difamo"+i).val() ;


var rate2 = $("#c2rate"+i).val() ;
var amo = $("#khamamo"+i).val() ;
var claga = $("#claga"+i).val() ;





if (isNaN(amo)) {

amo =0 ;

}else{

subamo = +subamo + +amo   ;

}

if (isNaN(cnug)){

cnug = 0;

}else{

subnug = +cnug + +subnug  ;

}

var reslaga = +claga *  +cnug;



if (isNaN(reslaga)){

reslaga = 0;

}else{

laga = +reslaga + +laga;

}



if (isNaN(diffamo)){

diffamo = 0;

}else{

diff = +diffamo + +diff;

}


}

    gradtamo =+subamo ;

    gradtdiff=+diff ;


    grandnug  =+subnug ;

    grandlaga=+laga;

$("#salenugsum").val(grandnug);

$("#tsumamount").val(gradtamo);
$("#diffamo").val(+gradtdiff);

$("#avrg").val((+gradtamo/+grandnug).toFixed(1));



$("#tsumamountlagana").val(grandlaga);

var pnug = $('#tsumnag').val();

var sale = $('#salenugsum').val();





if (sale == pnug) {

$("#cam_perc").focus();

}



}

function delrow(btn){

  if(confirm("Do you want to delete row")){

  var row = btn.parentNode.parentNode;

  row.parentNode.removeChild(row);



}

}

function cdelete(btn){
  if(confirm("Do you want to delete row")){
    var row = btn.parentNode.parentNode;
    row.parentNode.removeChild(row);
}
}
// start calculation
function  recalfun(){
var rows = 1000;
var subnug= 0;
var subamo= 0;
var diff= 0;


var editnug = $("#hidenug").val() ;
var edithidekhamo = $("#hidekhamo").val() ;
var edithidelagana = $("#hidelagana").val() ;
for (var i = 1; i <= rows; i++) {

var cnug = $("#cnug"+i).val() ;

var crate = $("#crate"+i).val() ;

var rate2 = $("#c2rate"+i).val() ;

var amo = $("#khamamo"+i).val() ;

var diffamo = $("#difamo"+i).val() ;


// if (rate2==0) {

// var  amo = +cnug * +crate;

// }else{

// var  amo = +cnug * +rate2;

// }

if (isNaN(amo)) {

amo =0 ;

}else{

subamo = +subamo + +amo  ;

}

if (isNaN(cnug)){

cnug = 0;

}else{

subnug = +cnug + +subnug  ;

}

if (isNaN(diffamo)){

diffamo = 0;

}else{

diff = +diffamo + +diff;

}




}

$("#salenugsum").val(subnug);

$("#tsumamount").val(subamo);

$("#diffamo").val(+diff);

$("#avrg").val((+subamo/+subnug).toFixed(1));





}

// end calculation


$(document).ready(function(){

$("#crate").keyup(function(){

var tqty = $('#salenugsum').val();

var pnug = $('#tsumnag').val();

if (+tqty == +pnug) {

var alerted = localStorage.getItem('alerted') || '';

if (alerted != 'yes') {

alert("Nug Are Complete");

localStorage.setItem('alerted','yes');

}

}else if (+tqty > +pnug) {

alert('Error!No more qty Available');

$("#cnug").val("");



$("#cnug").select();

var rows = document.getElementById('chide').value;

var subnug= 0;

for (var i = 1; i <= rows; i++) {

var cnug = $("#cnug"+i).val() ;

if (isNaN(cnug)){

cnug = 0;

}else{

subnug = +cnug + +subnug ;

}

}

$("#salenugsum").val(subnug);

}



// alert('hello');

});

$("#cnug").focusout(function(){

var tqty = $('#cnug').val();

var pnug = $('#salenugsum').val();

var res = +tqty + +pnug;

$("#salenugsum").val(res);

// alert('hello');

});



$("#vahin").focusout(function(){

$("#item").select();

// alert('hello');

});

// fectch exp in stockin mall biltimall

$(document).on("focusout","#item", function(){

var id1 = $('#item').val();



$.ajax({

url: "biltimall/pname.php",

type: "GET",

data: {

id1: id1

},

success: function(data) {

// $("#stockdate").val(data);

var arrayErr=$.parseJSON(data);

$("#itemname").val(arrayErr.uname);

$("#itemename").val(arrayErr.ename);





}

})

});

// fectch Refrence in stockin mall biltimall


$(document).on("focusout","#party_code", function(){
var id1 = $('#party_code').val();

$.ajax({

url: "stockout/bilti.php",

type: "GET",

data: { id1: id1},

success: function(data) {

var arrayErr=$.parseJSON(data);

$("#unameb").html(arrayErr.uname);



}

})

});


$(document).on("focus","#party_code", function(){
    // alert('hello');
var id1 = $('#party_code').val();

$.ajax({
url: "stockout/takepur.php",
type: "GET",
data: { id1: id1},
success: function(data) {
$("#part").html(data);
// console.log(data);
}
})
});
$(document).on("focus","#cname", function(){
    // alert('hello');
var id1 = $('#party_code').val();

$.ajax({
url: "stockout/takecus.php",
type: "GET",
data: { id1: id1},
success: function(data) {
$("#list").html(data);
console.log(data);
}
})
});
$(document).on("focusout","#stockdate", function(){

var id1 = $('#stockdate').val();

$.ajax({

url: "stockout/takeb.php",

type: "GET",

data: { id1: id1},

success: function(data) {

$("#bilti").html(data);

}

})

});

$(document).on("focusout","#jins_code", function(){
var id1 = $('#jins_code').val();
var id2 = $('#party_code').val();

$.ajax({
url: "stockout/takejuname.php",
type: "GET",
data: { 
  
  id1: id1,
  id2: id2
  
  },
success: function(data) {
var arrayErr=$.parseJSON(data);
$("#juname").html(arrayErr.uname);
$("#cam_perc").val(arrayErr.com);
$("#munshi_perc").val(arrayErr.mun);
$("#market_perc").val(arrayErr.market);
// $("#karaya_perc").val(arrayErr.karyaa);
$("#maz_perc").val(arrayErr.labour);
}
})
});
// take  bapari name

$(document).on("focusout","#party_code", function(){

var id1 = $('#party_code').val();

$.ajax({

url: "stockout/bazgar.php",

type: "GET",

data: { id1: id1},

success: function(data) {


$("#marfat").html(data);

}

})

});


// take bazgar

// $(document).on("focusout","#jins_code", function(){
// var id1 = $('#jins_code').val();
// $.ajax({
// url: "stockout/takejuname.php",
// type: "GET",
// data: { id1: id1},
// success: function(data) {
// var arrayErr=$.parseJSON(data);
// $("#juname").html(arrayErr.uname);
// $("#cam_perc").val(arrayErr.com);
// $("#munshi_perc").val(arrayErr.mun);
// $("#market_perc").val(arrayErr.market);
// // $("#karaya_perc").val(arrayErr.karyaa);
// $("#maz_perc").val(arrayErr.labour);
// }
// })
// });
// take  bapari name



$(document).on("focusout","#cname", function(){

var id1 = $('#cname').val();
var datebil = $('#stockdate').val();


$.ajax({

url: "stockout/salename.php",

type: "GET",

data: { id1: id1,datebil:datebil},

success: function(data) {

$("#urduname").html(data);

}

})

});





});

function creteamo(){
var x1 = document.getElementById('cnug').value;
var x2 = document.getElementById('crate').value;
var clagana = document.getElementById('claga').value;






res = +x1 * (+x2 + +clagana);
document.getElementById('camo').value=res.toFixed(0);
}
function rateavrg(){
var x1 = document.getElementById('cnug').value;
var x2 = document.getElementById('camo').value;
var clagana = document.getElementById('claga').value;



res =  (+x2 / +x1) - +clagana;
document.getElementById('crate').value=res.toFixed(0)
}

function creteamo2(cur) {
var x1=document.getElementById("cnug"+cur).value;
var x2 =document.getElementById("crate"+cur).value;
var claga = document.getElementById('claga'+cur).value;

var rate2 = document.getElementById('c2rate'+cur).value;

res =  +x1 * (+x2 + +claga);
if(rate2==0){
res2 = +x1 * +x2;
res3 = 0;

}else{
res2 = +x1 * +rate2;

res3 = +x1 * (+x2 - +rate2);

}

  document.getElementById("camo"+cur).value=res;
  document.getElementById("khamamo"+cur).value=res2;
  document.getElementById("difamo"+cur).value=res3;

}



function perc(){

var  show_rate_nag_amount = document.getElementById('tsumamount').value;

var  cam_perc = document.getElementById('cam_perc').value;

remaningamount	 =  (+cam_perc / 100  * +show_rate_nag_amount).toFixed(0);

document.getElementById('cam_perc2').value = remaningamount;

}

function perc1(){

var  cam_perc = document.getElementById('cam_perc2').value;

var  show_rate_nag_amount = document.getElementById('tsumamount').value;

remaningamount	 =(+cam_perc / +show_rate_nag_amount  *  100) .toFixed(1);

document.getElementById('cam_perc').value = remaningamount;

}

function mazdori(){

var  tsumnag = document.getElementById('tsumnag').value;

var  maz_perc = document.getElementById('maz_perc').value;

remaningamount	 = (+maz_perc * +tsumnag).toFixed(0);

document.getElementById('maz_perc1').value = remaningamount;

}

function mazdori1(){

var  maz_perc1 = document.getElementById('maz_perc1').value;

var  tsumnag = document.getElementById('tsumnag').value;

remaningamount	 =(+maz_perc1 / +tsumnag ) .toFixed(1);

document.getElementById('maz_perc').value = remaningamount;



}





function karaya(){

var  tsumnag = document.getElementById('tsumnag').value;

var  karaya_perc = document.getElementById('karaya_perc').value;

remaningamount	 = (+karaya_perc  * +tsumnag).toFixed(0);

document.getElementById('karaya_perc1').value = remaningamount;

}



function karaya1(){

var  karaya_perc1 = document.getElementById('karaya_perc1').value;

var  tsumnag = document.getElementById('tsumnag').value;

remaningamount	 =(+karaya_perc1 / +tsumnag).toFixed(1);

document.getElementById('karaya_perc').value = remaningamount;

}







function oninputlocal() {
var x = document.getElementById("local_perc").value;
var  tsumnag = document.getElementById('tsumnag').value;
remaningamount	 = (+x  * +tsumnag) .toFixed(0);
document.getElementById("local_perc1").value = remaningamount;

}

function oninputlocal1() {

var x = document.getElementById("local_perc1").value;
var  tsumnag = document.getElementById('tsumnag').value;
remaningamount	 = ( +x  / +tsumnag) .toFixed(1);

document.getElementById("local_perc").value = remaningamount;

}


function oninputmazda() {

var x = document.getElementById("mazda_perc").value;
var  tsumnag = document.getElementById('tsumnag').value;
remaningamount	 = (+x  * +tsumnag) .toFixed(0);
document.getElementById("mazda_perc1").value = remaningamount;

}
function oninputmazda1() {

var x = document.getElementById("mazda_perc1").value;
var  tsumnag = document.getElementById('tsumnag').value;
remaningamount	 = (+x  / +tsumnag) .toFixed(1);
document.getElementById("mazda_perc").value = remaningamount;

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

remaningamount=(+market_perc1 / +tsumnag).toFixed(1);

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
function bardanafun(){
var  munshi_perc1 = document.getElementById('bardana').value;
var  tsumnag = document.getElementById('tsumnag').value;
remaningamount	 =(munshi_perc1 * tsumnag).toFixed(0);
document.getElementById('bardana1').value = remaningamount;
}
function bardanafun1(){
var  munshi_perc1 = document.getElementById('bardana1').value;
var  tsumnag = document.getElementById('tsumnag').value;
remaningamount	 =(+munshi_perc1 / +tsumnag).toFixed(1);
document.getElementById('bardana').value = remaningamount;
}

function addvalue(){
  var  buyrate = document.getElementById('buyrate').value;
  var  tsumnag = document.getElementById('tsumnag').value;
  document.getElementById('buyamo').value =(+buyrate * +tsumnag).toFixed(1);
  document.getElementById('sumexptotalvalue').value =(+buyrate * +tsumnag).toFixed(1);

  }
// function sumexptotal(){
// var  a  = document.getElementById('local_perc1').value;
// var  b  = document.getElementById('mazda_perc1').value;
// var  c = document.getElementById('market_perc1').value;
// var  d = document.getElementById('munshi_perc1').value;
// var  e = document.getElementById('storekarya').value;
// var  x = document.getElementById('inv_w_perc').value;
// var  y = document.getElementById('maz_perc1').value;
// var  z = document.getElementById('karaya_perc1').value;
// var  naqadamo = document.getElementById('naqadamo').value;
// remaningamount= +a + +b + +c + +d + +e + +x + +y + +z  + +naqadamo  ;
// document.getElementById('texpvalue').value = remaningamount;
// }





function sumexptotal(){

var  a  = document.getElementById('local_perc1').value;

var  b  = document.getElementById('mazda_perc1').value;

var  c = document.getElementById('market_perc1').value;

var  d = document.getElementById('munshi_perc1').value;

var  x = document.getElementById('cam_perc2').value;

var  y = document.getElementById('maz_perc1').value;

var  z = document.getElementById('karaya_perc1').value;

var  bardana = document.getElementById('bardana1').value;

var  naqadamo = document.getElementById('naqadamo').value;
var  storekarya = document.getElementById('storekarya').value;

remaningamount= +a + +b + +c + +d + +x + +y + +z  + +naqadamo  + +bardana + +storekarya;
document.getElementById('texpvalue').value = remaningamount;


}

function sumexpsumgrandtotal(){

var  texpvalue= document.getElementById('texpvalue').value;

var  tsumamount = document.getElementById('tsumamount').value;

remaningamount= (+tsumamount) - ( +texpvalue) ;
var tqty = $('#salenugsum').val();

var pnug = $('#tsumnag').val();

if (+tqty == +pnug) {
  document.getElementById('sumexptotalvalue').value = remaningamount;
}else{
  document.getElementById('sumexptotalvalue').value = 0;
}

}





// delete edit value

function delnug(del){

var nug=document.getElementById('hidenug').value;

var  res =+nug - +del;

document.getElementById('hidenug').value=res;

document.getElementById('salenugsum').value=res;



}

function dellaga(del){

var nug=document.getElementById('hidelagana').value;

var  res =  +nug - +del;

document.getElementById('hidelagana').value=res;

document.getElementById('tsumamountlagana').value=res;



}

function delkhamamo(del){

var nug=document.getElementById('hidekhamo').value;

var  res =+nug - +del ;

document.getElementById('hidekhamo').value=res;

document.getElementById('tsumamount').value=res;



}

// let dotPressed = false;
// let zeroPressed = false;

// document.addEventListener("keydown", function(event) {
//     if (event.key === ".") {
//         dotPressed = true;
//     }
//     if (event.key === "0") {
//         zeroPressed = true;
//     }
   
//     // Check if both keys are pressed
//     if (dotPressed && zeroPressed) {
//         event.preventDefault(); // Prevent any default action
//         document.getElementById("savecha").click(); // Trigger the button
//     }

  
// });

// document.addEventListener("keyup", function(event) {
//     if (event.key === ".") {
//         dotPressed = false;
//     }
//     if (event.key === "0") {
//         zeroPressed = false;
//     }
  
// });
