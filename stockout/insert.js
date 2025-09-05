$('#savecha,#pending').click(function(){


 	const submitBtn = document.getElementById('savecha');
	submitBtn.disabled = true;
	submitBtn.innerText = 'saving...';


      var buttonId = $(this).attr('id'); // Get the ID of the clicked button

  if (buttonId === 'savecha') {
       var pending="";
  } else if (buttonId === 'pending') {
        var pending=$("#pending").val();
  }

    var bilstatus=$("#bilstatus").val();

    var pinv= $("#pinv").val();
    var stockdate= $("#stockdate").val();
    var party_code= $("#party_code").val();
    var marfat_id= $("#marfat_id").val();
    var jins_code= $("#jins_code").val();
    var markain= $("#markain").val();
    var tsumnag= $("#tsumnag").val();
    var buyrate= $("#buyrate").val();

    var vahin= $("#vahin").val();

    var patner= $("#patner").val();
    var bcam= $("#bcam").val();
    var bardana= $("#bardana").val();
    var bardana1= $("#bardana1").val();
    var storekarya= $("#storekarya").val();
    var storename= $("#storename").val();
    var mazda_perc1= $("#mazda_perc1").val();
    //add exp
    var cam_perc= $("#cam_perc").val();
    var cam_perc2= $("#cam_perc2").val();
    var maz_perc= $("#maz_perc").val();
    var maz_perc1= $("#maz_perc1").val();
    var karaya_perc= $("#karaya_perc").val();
    var karaya_perc1= $("#karaya_perc1").val();
    var local_perc= $("#local_perc1").val();
    var munshi_perc= $("#munshi_perc").val();
    var munshi_perc1= $("#munshi_perc1").val();
    var market_perc= $("#market_perc").val();
    var market_perc1= $("#market_perc1").val();
    var naqadamo= $("#naqadamo").val();
    var salenugsum=$("#salenugsum").val();
    var tsumamountlagana=$("#tsumamountlagana").val();
    var texpvalue=$("#texpvalue").val();
    var tsumamount=$("#tsumamount").val();
    var sumexptotalvalue=$("#sumexptotalvalue").val();
    var editidupdate=$("#editidupdate").val();



    
// exp end

// add challan

var cdate = [];
var cname = [];
var urduname = [];
var cnug = [];
var crate = [];
var claga = [];

var c2rate = [];
var camo = [];
var jins2 = [];
$('.jins2').each(function(){
    jins2.push($(this).val());
});
$('.cdate').each(function(){
    cdate.push($(this).val());
});
$('.cname').each(function(){
    cname.push($(this).val());
});
$('.urduname').each(function(){
    urduname.push($(this).val());
});
$('.cnug').each(function(){
    cnug.push($(this).val());
});
$('.crate').each(function(){
    crate.push($(this).val());
});
$('.claga').each(function(){
    claga.push($(this).val());
});
$('.c2rate').each(function(){
    c2rate.push($(this).val());
});
$('.camo').each(function(){
    camo.push($(this).val());
});
$.ajax({
url:"stockout/insert.php",
method:"POST",
data:{
    pending:pending,
    bilstatus:bilstatus,

jins2:jins2,
cdate:cdate,
cname:cname,
urduname:urduname,
cnug:cnug ,
crate:crate,
claga:claga,
c2rate:c2rate,
camo:camo,  
pinv:pinv,
stockdate:stockdate,
party_code:party_code,
marfat_id:marfat_id,
jins_code:jins_code,
markain:markain,
tsumnag:tsumnag,
buyrate:buyrate,
vahin:vahin,
patner:patner,
bcam:bcam,
cam_perc:cam_perc,
cam_perc2:cam_perc2,
mazda_perc1:mazda_perc1,
maz_perc:maz_perc,
maz_perc1:maz_perc1,
karaya_perc:karaya_perc,
karaya_perc1:karaya_perc1,
local_perc:local_perc,
munshi_perc:munshi_perc,
munshi_perc1:munshi_perc1,
market_perc:market_perc,
market_perc1:market_perc1,

bardana:bardana,
bardana1:bardana1,
storename:storename,
storekarya:storekarya,



naqadamo:naqadamo,
salenugsum:salenugsum,
tsumamountlagana:tsumamountlagana,
texpvalue:texpvalue,
tsumamount:tsumamount,
sumexptotalvalue:sumexptotalvalue,
editidupdate:editidupdate
    },
success:function(data){
    if(data=='Bill Update'){

        bilstatus
        if(bilstatus==1){
            var stt ='salebill';
        }else if(bilstatus==2){
            var stt ='salemall';

        }else if(bilstatus==3){
            var stt ='khared';

        }
location.href = "createsalebil?"+stt;

    }else{
alert(data);

		// If fetching the invoice number fails, re-enable the button
				submitBtn.disabled = false;
				submitBtn.innerText = 'محفوظ کریں'; // Reset button text if needed
   
++pinv;
$("#pinv").val(pinv);

$("#party_code").focus().select();
$("#salenugsum").val("");

$("#tsumamountlagana").val("");
$("#texpvalue").val("");
$("#sumexptotalvalue").val("");
fetch_item_data();
// $("#ctable").trigger("reset");
$("#ctable > tr").remove();

// $(".addrow").text("");
// for(var i=0; i<= cur; i++)
// {
// $('tr#'+i+'').remove();
// }
// fetch_item_data();
} }
});
});

function fetch_item_data(){
var id1 = $('#stockdate').val();
var bilstatus = $('#bilstatus').val();
console.log(bilstatus);
$.ajax({
url: "stockout/allbill.php",
type: "GET",
data: { 
    id1: id1,
bilstatus:bilstatus 
},
success: function(data) {
$("#data_tbl_tools").html(data);
}

})
}