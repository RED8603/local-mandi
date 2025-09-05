<?php
require_once '../include/database.php';

if(isset($_POST['pinv'])){
    if (isset($_POST) && !empty($_POST)) {
$var = $_POST['stockdate'];

$pending = $_POST['pending'];
$bilstatus = $_POST['bilstatus'];


$date= date("Y-m-d", strtotime($var) );
$inv = $_POST['pinv'];
$code_pur = $_POST['party_code'];
$mname = $_POST['marfat_id'];
$jins = $_POST['jins_code'];
$marka = $_POST['markain'];
$nag = $_POST['tsumnag'];
$buyrate = $_POST['buyrate'];
$vno = $_POST['vahin'];
$bcam = $_POST['bcam'];
$patner = $_POST['patner'];
$tsumamount = $_POST['tsumamount'];
$campartner=($tsumamount / 100)*$bcam;
$ledpartner = -$campartner;
$cam1 = $_POST['cam_perc'];
$cam2 = $_POST['cam_perc2'];
$cam_ledger= ($cam2 - $campartner) * -1;

$bardana1 =$_POST['bardana1'];
$bardana =$_POST['bardana'];

$storename =$_POST['storename'];
$storekarya =$_POST['storekarya'];


$storekaryalad =-$storekarya;
$bardanaled =-$bardana1;

$local_perc1= $_POST['local_perc'];

$locled= $local_perc1 * -1;

$karya1= $_POST['karaya_perc1'];

$karyaledger=$_POST['karaya_perc1']   * -1;


$labu= $_POST['maz_perc'];

$labu2= $_POST['maz_perc1'];

$labu2_ledger =$labu2 * -1;

$mrket1= $_POST['market_perc'];

$mrket2= $_POST['market_perc1'];

$market_ledger =$mrket2 * -1;

$munshi1= $_POST['munshi_perc'];
$munshi2= $_POST['munshi_perc1'];
$munshi_ledger=$munshi2 * -1;
$mazda2= $_POST['mazda_perc1'];
$mazda2_ledger=$mazda2 * -1;
$khamamount1 = $_POST['sumexptotalvalue'];
$texpvalue = $_POST['texpvalue'];
$naqadamo = $_POST['naqadamo'];
$naqled = -$naqadamo;
$khamamount = -($khamamount1);

$tsumamount = -($tsumamount);

$texpvalue = -($texpvalue);

$editid =$_POST['editidupdate'];

if ($editid !="") {

$inv_pro=$_POST['editidupdate'];
$delstockin ="DELETE FROM stockin WHERE code_inv='$inv_pro'";
if (mysqli_query($con,$delstockin)) {
$delstockled ="DELETE FROM ledgers WHERE inv='$inv_pro' and  typedata='salebill'";
if (mysqli_query($con,$delstockled)) {
$delsout ="DELETE FROM stock_out WHERE  purch_inv='$inv_pro' ";
if (mysqli_query($con,$delsout)) {
$delsoutledger ="DELETE FROM ledgers WHERE inv='$inv_pro' and typedata='sale-cus'";
if (mysqli_query($con,$delsoutledger)) {
$delsexp ="DELETE FROM exp WHERE purid='$inv_pro'";
if (mysqli_query($con,$delsexp)) {
//update bill
$query2 ="INSERT INTO  stockin (code_inv,stockdate,party_code,mname,ujins,vehical,nag_party,marka,saleamountexp,pending,status_bill,patner,bcam) VALUES ('$inv_pro','$date','$code_pur' ,'$mname','$jins','$vno','$nag','$marka','$khamamount','$pending','$bilstatus','$patner','$bcam') ";

if (mysqli_query($con, $query2)or die(mysqli_error($con))){

$query3 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,marfat,marka,veh_no,jins,amountnag) VALUES('$inv_pro','$code_pur','salebill','$date','$khamamount','$mname','$marka','$vno','$jins','$nag')";

if (mysqli_query($con,$query3)or die(mysqli_error($con))){
$queryexp ="INSERT INTO  exp ( exp_date,cams,  cams1 ,  mzdori ,  mzdori1 ,  karya1 , market ,market1,munshi,munshi1,purid ,lcal ,mazda,naqadamo,bardana,bardana1,storename,storeamount) VALUES ('$date','$cam1','$cam2','$labu','$labu2','$karya1','$mrket1','$mrket2','$munshi1','$munshi2','$inv_pro','$local_perc1','$mazda2','$naqadamo','$bardana','$bardana1','$storename','$storekarya') ";
if (mysqli_query($con,$queryexp)or die(mysqli_error($con))){

$querycom ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4010','salebill','$date','$cam_ledger','$nag')";

if (mysqli_query($con,$querycom)or die(mysqli_error($con))){

$querymunshi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4003','salebill','$date','$munshi_ledger','$nag')";

if (mysqli_query($con,$querymunshi)or die(mysqli_error($con))){

$querylabour ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4007','salebill','$date','$labu2_ledger','$nag')";

if (mysqli_query($con,$querylabour)or die(mysqli_error($con))){

$querymarket ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4001','salebill','$date','$market_ledger','$nag')";

if (mysqli_query($con,$querymarket)or die(mysqli_error($con))){

$querykarya ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4000','salebill','$date','$karyaledger','$nag')";

if (mysqli_query($con,$querykarya)or die(mysqli_error($con))){

$querymazdi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4005','salebill','$date','$mazda2_ledger','$nag')";

if (mysqli_query($con,$querymazdi)or die(mysqli_error($con))){

$s4015 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4015','salebill','$date','$locled','$nag')";

if (mysqli_query($con,$s4015)or die(mysqli_error($con))){
$s4002 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4016','salebill','$date','$naqled','$nag')";

if (mysqli_query($con,$s4002)or die(mysqli_error($con))){
   // bardana 
    $s4012 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4012','salebill','$date','$bardanaled','$nag')";

if (mysqli_query($con,$s4012)or die(mysqli_error($con))){
     $storeamo ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','$storename','salebill','$date','$storekaryalad','$nag')";

if (mysqli_query($con,$storeamo)or die(mysqli_error($con))){
    $partneramo ="INSERT INTO  ledgers (inv,partycode,typedata,nar,dateledger,cradits,amountnag) VALUES ('$inv_pro','$patner','salebill','واپسی کمیشن','$date','$ledpartner','$nag')";

    if (mysqli_query($con,$partneramo)or die(mysqli_error($con))){
$cdate = $_POST['cdate'];
for ($i=0; $i <count($cdate); $i++) {
$vardate =$cdate[$i];
$datesale= date("Y-m-d", strtotime($vardate) );
$cname = $_POST['cname'][$i];
$cnug= $_POST['cnug'][$i];
$crate = $_POST['crate'][$i];
$claga= $_POST['claga'][$i];
$jins2= $_POST['jins2'][$i];

$rateled = $crate + $claga;
$laga = -($cnug * $claga);
$c2rate= $_POST['c2rate'][$i];
if ($c2rate > 0 ) {
$difamo =-(($crate - $c2rate)* $cnug);
}else{
$difamo = 0 ;
}
$camo= $_POST['camo'][$i];

$queryout ="INSERT INTO stock_out(purch_inv,s_outdate,pname,sale_nug,rateee,diff_kata,laagana,saleamount,ujins,marka) VALUES ('$inv_pro','$datesale','$cname','$cnug','$crate','$c2rate','$claga','$camo','$jins2','$marka')";

if (mysqli_query($con,$queryout)or die(mysqli_error($con))){

$queled4009 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag,jins,marka) VALUES ('$inv_pro','4009','salebill','$datesale','$laga','$cnug','$jins2','$marka')";

if (mysqli_query($con,$queled4009)or die(mysqli_error($con))){

$b4013 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag,jins) VALUES ('$inv_pro','4008','salebill','$datesale','$difamo','$cnug','$jins2')";

if (mysqli_query($con,$b4013)or die(mysqli_error($con))){

$ledcus ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,debitsss,amountnag,ratesale,jins) VALUES ('$inv_pro','$cname','sale-cus','$datesale','$camo','$cnug','$rateled','$jins2')";

if (mysqli_query($con,$ledcus)or die(mysqli_error($con))){
}

}
}

}
}
echo  "Bill Update";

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

}

}


}
}
}
}
}


}

else{



$inv_pro =1;

$pro_query = "SELECT code_inv FROM stockin ORDER by 	code_inv  ASC";

$select_pro = mysqli_query($con, $pro_query);

while ( $pro_row = mysqli_fetch_assoc($select_pro)) {

$inv_pro =$pro_row['code_inv'];

$inv_pro++;

};

$query2 ="INSERT INTO  stockin (code_inv,stockdate,party_code,mname,ujins,vehical,nag_party,marka,saleamountexp,pending,status_bill,patner,bcam) VALUES ('$inv_pro','$date','$code_pur' ,'$mname','$jins','$vno','$nag','$marka','$khamamount','$pending','$bilstatus','$patner','$bcam') ";

if (mysqli_query($con, $query2)or die(mysqli_error($con))){

$query3 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,marfat,marka,veh_no,jins,amountnag) VALUES('$inv_pro','$code_pur','salebill','$date','$khamamount','$mname','$marka','$vno','$jins','$nag')";

if (mysqli_query($con,$query3)or die(mysqli_error($con))){
    
$queryexp ="INSERT INTO  exp ( exp_date,cams,  cams1 ,  mzdori ,  mzdori1 ,  karya1 , market ,market1,munshi,munshi1,purid ,lcal ,mazda,naqadamo,bardana,bardana1,storename,storeamount) VALUES ('$date','$cam1','$cam2','$labu','$labu2','$karya1','$mrket1','$mrket2','$munshi1','$munshi2','$inv_pro','$local_perc1','$mazda2','$naqadamo','$bardana','$bardana1','$storename','$storekarya') ";
if (mysqli_query($con,$queryexp)or die(mysqli_error($con))){

$querycom ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4010','salebill','$date','$cam_ledger','$nag')";

if (mysqli_query($con,$querycom)or die(mysqli_error($con))){

$querymunshi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4003','salebill','$date','$munshi_ledger','$nag')";

if (mysqli_query($con,$querymunshi)or die(mysqli_error($con))){

$querylabour ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4007','salebill','$date','$labu2_ledger','$nag')";

if (mysqli_query($con,$querylabour)or die(mysqli_error($con))){

$querymarket ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4001','salebill','$date','$market_ledger','$nag')";

if (mysqli_query($con,$querymarket)or die(mysqli_error($con))){

$querykarya ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4000','salebill','$date','$karyaledger','$nag')";

if (mysqli_query($con,$querykarya)or die(mysqli_error($con))){

$querymazdi ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4005','salebill','$date','$mazda2_ledger','$nag')";

if (mysqli_query($con,$querymazdi)or die(mysqli_error($con))){

$s4015 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4015','salebill','$date','$locled','$nag')";

if (mysqli_query($con,$s4015)or die(mysqli_error($con))){
$s4002 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4016','salebill','$date','$naqled','$nag')";

if (mysqli_query($con,$s4002)or die(mysqli_error($con))){
    // bardana 
    $s4012 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','4012','salebill','$date','$bardanaled','$nag')";

if (mysqli_query($con,$s4012)or die(mysqli_error($con))){

     $storeamo ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag) VALUES ('$inv_pro','$storename','salebill','$date','$storekaryalad','$nag')";

    if (mysqli_query($con,$storeamo)or die(mysqli_error($con))){
        $partneramo ="INSERT INTO  ledgers (inv,partycode,typedata,nar,dateledger,cradits,amountnag) VALUES ('$inv_pro','$patner','salebill','واپسی کمیشن','$date','$ledpartner','$nag')";
    if (mysqli_query($con,$partneramo)or die(mysqli_error($con))){

$cdate = $_POST['cdate'];

for ($i=0; $i <count($cdate); $i++) {
$vardate =$cdate[$i];
$datesale= date("Y-m-d", strtotime($vardate) );
$cname = $_POST['cname'][$i];
$cnug= $_POST['cnug'][$i];
$crate = $_POST['crate'][$i];
$claga= $_POST['claga'][$i];
$jins2= $_POST['jins2'][$i];
$rateled = $crate + $claga;
$laga = -($cnug * $claga);
$c2rate= $_POST['c2rate'][$i];
if ($c2rate > 0 ) {
$difamo =-(($crate - $c2rate)* $cnug);
}else{
$difamo = 0 ;
}
$camo= $_POST['camo'][$i];

$queryout ="INSERT INTO stock_out(purch_inv,s_outdate,pname,sale_nug,rateee,diff_kata,laagana,saleamount,ujins,marka) VALUES ('$inv_pro','$datesale','$cname','$cnug','$crate','$c2rate','$claga','$camo','$jins2','$marka')";

if (mysqli_query($con,$queryout)or die(mysqli_error($con))){

$queled4009 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag,jins,marka) VALUES ('$inv_pro','4009','salebill','$datesale','$laga','$cnug','$jins2','$marka')";

if (mysqli_query($con,$queled4009)or die(mysqli_error($con))){

$b4013 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,cradits,amountnag,jins) VALUES ('$inv_pro','4008','salebill','$datesale','$difamo','$cnug','$jins2')";

if (mysqli_query($con,$b4013)or die(mysqli_error($con))){

$ledcus ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,debitsss,amountnag,ratesale,jins) VALUES ('$inv_pro','$cname','sale-cus','$datesale','$camo','$cnug','$rateled','$jins2')";

if (mysqli_query($con,$ledcus)or die(mysqli_error($con))){
}

}

}
}
}
echo  "Bill Save";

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

}

}

}
}

}

?>