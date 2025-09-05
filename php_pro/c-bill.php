
<?php
include_once '../include/database.php';

// if (isset($_POST['save_product'])){
//
//   //echo "Usman";
//
//   $date = $_POST['date'];
//
//   $pinv = $_POST['purinv'];
//
//   $inv = $_POST['cus_inv'];
//
//   $pname =$_POST['cus_id_sale'];
//   $rate = $_POST['rate'];
//   $jins= $_POST['jins'];
//   $rem= $_POST['rem_nag'];
//   $nag = $_POST['nag'];
//   $marka= $_POST['makra'];
//   $lgana = $_POST['lgana'];
//   $lgana2 = $_POST['lgana'] * $_POST['nag'];
//   $lgana3 =-$lgana2;
//   $tamount = $_POST['tamount'];
//   $diff = $_POST['diffamount'];
//   $diff2 =$_POST['diffamount'] *  $_POST['nag'];
//   $wasoli = $_POST['wasoli'];
//   // end stockout
//   $query2 ="INSERT INTO  stock_out ( inv ,  purch_inv ,  s_outdate ,pname,  ujins ,  marka ,  party_nag ,  sale_nug ,  rateee ,  laagana , diff_kata , saleamount,wasoli_by_challan ) VALUES('$inv','$pinv','$date','$pname','$jins','$marka','$rem','$nag','$rate','$lgana','$diff','$tamount','$wasoli' ) ";
//   $insert2 = mysqli_query($con, $query2)or die(mysqli_error($con));
//   if ($insert2){
//     $query3 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,jins,amountnag,saleamount,cradits) VALUES
//     ('$inv','$pname','sale-cus','$date','$jins','$nag','$tamount','$wasoli') ";
//     $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));
//       if ($insert3) {
//         $querylagna ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
//         ('$inv','$pname','4009','sale-cus','$date','$lgana3')";
//         $insertlgana = mysqli_query($con,$querylagna)or die(mysqli_error($con));
//         if ($insertlgana) {
//           $querydif ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
//           ('$inv','$pname','4008','sale-cus','$date','$diff2')";
//
//           $insertdif = mysqli_query($con,$querydif)or die(mysqli_error($con));
//           if ($insertdif) {
//             header("location:../c-bil?action=Date successfully Added&inv=$pinv&pname=$pname&jins=$jins&nag=$nag&marka=$marka");
//           }
//
//       }else{
//         header("location:../c-bil?action=There is Somethings problems ");
//       }
//     }else{
//         header("location:../c-bil?action=Cradit did not update Added");
//       }
//
// }else{
//    header("location:../c-bil?action=ledger did not inserted ");
//
// }
//
// };

// if (isset($_POST['save_product'])){

  $date = $_POST['date'];
  $pcode = $_POST['pcode'];
  $nagsale ="";
  $rate_sale = "";
  $lagana = "";
  $difrr = "";
  $jins= "";
  $tamou="";
  $invcus ="";
  for ($i=0; $i <count($pcode); $i++) {
    $pcode_pro =$pcode[$i];
    $invcus = $_POST['pid'][$i];
    $jins = $_POST['jins'][$i];
    $nagsale = $_POST['nagsale'][$i];
    $rate_sale = $_POST['rate_sale'][$i];
    $lagana= $_POST['lagana'][$i];
    $lagana2= -$nagsale * $lagana ;
    $rate_salelaga = $rate_sale + $lagana;
    $difrr= $_POST['diff'][$i];
    $difrr2= -($difrr * $nagsale);
    $tamou= ($rate_sale + $lagana) *  $nagsale;
    $saleamo= - ($rate_sale * $nagsale)  ;
                      $sqldel="SELECT inv from stock_out where inv='$invcus' ";
                      $res=mysqli_query($con,$sqldel);
                      if (mysqli_num_rows($res) > 0) {
                        // output data of each row
                        $row = mysqli_fetch_assoc($res);
                        //echo  $row['cus_id'];
                        if ($invcus==$row['inv']){
                          $sql_led = "DELETE FROM ledgers   WHERE inv='$invcus' and typedata='salecus2'";
                          $led= mysqli_query($con, $sql_led) or die (mysqli_error($con));
                          if ($led) {
                            $sql = "DELETE FROM stock_out  WHERE inv='$invcus' and status='malsale'";
                            if (mysqli_query($con, $sql) or die (mysqli_error($con))) {
                                  $sqlmalesale = "DELETE FROM ledgers    WHERE inv='$invcus' and typedata='malsale'";
                                          if (mysqli_query($con, $sqlmalesale) or die (mysqli_error($con))) {
                                            $query1 ="INSERT INTO  stock_out (inv,s_outdate,pname,ujins,sale_nug,rateee,laagana ,diff_kata,status  ) VALUES('$invcus','$date','$pcode_pro','$jins','$nagsale',
                                              '$rate_sale','$lagana','$difrr','malsale' ) ";

                                            $insert1 = mysqli_query($con, $query1) or die(mysqli_error($con));
                                            if ($insert1)

                                            {
                                              $query2 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,jins,amountnag,debitsss,ratesale) VALUES
                                              ('$invcus','$pcode_pro','salecus2','$date','$jins','$nagsale','$tamou','$rate_salelaga') ";
                                              $insert2 = mysqli_query($con, $query2) or die(mysqli_error($con));
                                              if ($insert2)
                                              {
                                                $querylagna ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,cradits,jins,amountnag,ratesale) VALUES
                                                ('$invcus','$pcode_pro','4009','malsale','$date','$lagana2','$jins','$nagsale','$rate_sale')";
                                                $insert3 = mysqli_query($con, $querylagna) or die(mysqli_error($con));
                                                if ($insert3)
                                                {
                                                  $querydif ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,cradits,jins,amountnag,ratesale) VALUES
                                                  ('$invcus','$pcode_pro','4008','malsale','$date','$difrr2','$jins','$nagsale','$rate_sale')";
                                                  $insertdiff = mysqli_query($con, $querydif) or die(mysqli_error($con));
                                                  if ($insertdiff)
                                                  {
                                                    $querysalemale ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,cradits,jins,amountnag,ratesale) VALUES
                                                    ('$invcus','$pcode_pro','4011','malsale','$date','$saleamo','$jins','$nagsale','$rate_sale')";
                                                    $insertsale = mysqli_query($con, $querysalemale) or die(mysqli_error($con));
                                                    if ($insertsale)
                                                    {
                                                      header("location:../c2?action=Date successfully Added&inv=$pinv&pname=$pname&jins=$jins&nag=$nag&marka=$marka");
                                                    }
                                                  }
                                                }

                                              }

                                            }
                                }
                            }
                          }

                      }
                    }else{
// insert data-------------------------------------------------------------

      $query1 ="INSERT INTO  stock_out (inv,s_outdate,pname,ujins,sale_nug,rateee,laagana ,diff_kata,status  ) VALUES('$invcus','$date','$pcode_pro','$jins','$nagsale','$rate_sale','$lagana','$difrr','malsale' ) ";

      $insert1 = mysqli_query($con, $query1) or die(mysqli_error($con));
      if ($insert1)
      {
        $query2 ="INSERT INTO  ledgers (inv,partycode,typedata,dateledger,jins,amountnag,debitsss,ratesale) VALUES
        ('$invcus','$pcode_pro','salecus2','$date','$jins','$nagsale','$tamou','$rate_salelaga') ";
        $insert2 = mysqli_query($con, $query2) or die(mysqli_error($con));
        if ($insert2)
        {
          $querylagna ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,cradits,jins,amountnag,ratesale) VALUES
          ('$invcus','$pcode_pro','4009','malsale','$date','$lagana2','$jins','$nagsale','$rate_sale')";
          $insert3 = mysqli_query($con, $querylagna) or die(mysqli_error($con));
          if ($insert3)
          {
            $querydif ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,cradits,jins,amountnag,ratesale) VALUES
            ('$invcus','$pcode_pro','4008','malsale','$date','$difrr2','$jins','$nagsale','$rate_sale')";
            $insertdiff = mysqli_query($con, $querydif) or die(mysqli_error($con));
            if ($insertdiff)
            {
              $querysalemale ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,cradits,jins,amountnag,ratesale) VALUES
              ('$invcus','$pcode_pro','4011','malsale','$date','$saleamo','$jins','$nagsale','$rate_sale')";
              $insertsale = mysqli_query($con, $querysalemale) or die(mysqli_error($con));
              if ($insertsale)
              {
                header("location:../c2?action=Date successfully Added&inv=$pinv&pname=$pname&jins=$jins&nag=$nag&marka=$marka");
              }
            }
          }

        }

      }
    // ---------------------------insert--------------------------
  }
  }
// }


?>
