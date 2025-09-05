
<?php
include_once '../include/database.php';

if (isset($_POST['save_product'])){

  //echo "Usman";

  $date = $_POST['date'];

  $pinv =$_POST['inv_pur'];
  $pname =$_POST['pidid'];
  // $inv = $_POST['inv'];
  $cam1 = $_POST['cam1'];

  $cam2 = $_POST['cam2'];
  $cam_ledger= $cam2 * -1;

  $maz1= $_POST['maz1'];

  $maz2 =$_POST['maz2'];
  $maz_ledger=$maz2 * -1;
  $karya1= $_POST['karya1'];
  $karya2= $_POST['karya2'];
  $local1= $_POST['local1'];
  $mazdori1= $_POST['mazdori1'];
  $mazdori1_ledger =$mazdori1 * -1;
  $karya_ledger =($local1 + $karya2 + $mazdori1 ) * -1;
  $mrket1= $_POST['mrket1'];
  $mrket2= $_POST['mrket2'];
  $market_ledger =$mrket2 * -1;
  $munshi1= $_POST['munshi1'];
  $munshi2= $_POST['munshi2'];
  $munshi_ledger=$munshi2 * -1;
  $sname= $_POST['sname'];
  $storeamount= $_POST['storeamount'] ;
  $storeamountlegder= $_POST['storeamount'] * -1 ;


  $puramount= $_POST['tamountforpurchaser'] * -1;
  $bardana =$_POST['bardana'];
  $bardana1 =$_POST['bardana1'];
  $bardanaledger =$_POST['bardana1'] *-1;

  $name_cusnaqadagi	=$_POST['name_cusnaqadagi'];
  $naqadamo=$_POST['naqadamo'];
  $kharcha=$_POST['kharcha'];
  $ledger_cashnaqadi = -($naqadamo+ $kharcha);

  $DEBIT =($naqadamo+ $kharcha);

  // end stockin
  $query2 ="INSERT INTO  exp ( exp_date ,  cams ,  cams1 ,  mzdori ,  mzdori1 ,  kraya ,  karya1 ,  lcal ,  mazda ,  market ,  market1 ,  munshi ,  munshi1 ,  purid ,   storename ,  storeamount,	bardana,	bardana1,name_cusnaqadagi,naqadamo,kharcha ) VALUES ('$date','$cam1','$cam2' ,'$maz1','$maz2','$karya1','$karya2','$local1','$mazdori1','$mrket1','$mrket2',
    '$munshi1','$munshi2','$pinv','$sname','$storeamount','$bardana','$bardana1','$name_cusnaqadagi','$naqadamo','$kharcha' ) ";
    $insert2 = mysqli_query($con, $query2)or die(mysqli_error($con));
    if ($insert2) {
      $queryup_party ="UPDATE stockin SET   saleamountexp='$puramount' WHERE  code_inv='$pinv' ";
      $insertupparty= mysqli_query($con, $queryup_party)or die(mysqli_error($con));
      if ($insertupparty){
        $querycoms ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
        ('$pinv','$pname','4010','exp','$date','$cam_ledger')";
        $insertcom = mysqli_query($con,$querycoms)or die(mysqli_error($con));
        if ($insertcom) {
          $querylabour ="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
          ('$pinv','$pname','4007','exp','$date','$maz_ledger')";
          $insertlab = mysqli_query($con,$querylabour)or die(mysqli_error($con));
          if ($insertlab) {
            $queryKARAYA="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
            ('$pinv','$pname','4000','exp','$date','$karya_ledger')";
            $insertkarya = mysqli_query($con,$queryKARAYA)or die(mysqli_error($con));
            if ($insertkarya) {
              $queryMARKET="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
              ('$pinv','$pname','4001','exp','$date','$market_ledger')";
              $insertmarket = mysqli_query($con,$queryMARKET)or die(mysqli_error($con));
              if ($insertmarket) {
                $queryMUNSHNIA="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
                ('$pinv','$pname','4003','exp','$date','$munshi_ledger')";
                $insertmunshi = mysqli_query($con,$queryMUNSHNIA)or die(mysqli_error($con));

                if ($insertmunshi) {
                  $uppartledger ="UPDATE ledgers SET   	saleamount='$puramount' WHERE  inv='$pinv' and typedata='salebill' ";
                  $ledgerupdate= mysqli_query($con, $uppartledger)or die(mysqli_error($con));
                  if ($ledgerupdate) {
                    $querystorename="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
                    ('$pinv','$pname','$sname','exp','$date','$storeamountlegder')";
                    $insertstore = mysqli_query($con,$querystorename)or die(mysqli_error($con));

                    if ($insertstore) {
                      $querybardana="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
                      ('$pinv','$pname','4013','exp','$date','$bardanaledger')";
                      $insertbardana = mysqli_query($con,$querybardana)or die(mysqli_error($con));
                      if ($insertbardana) {
                          $querykarcha="INSERT INTO  ledgers (inv,nar,partycode,typedata,dateledger,saleamount) VALUES
                          ('$pinv','$pname','4002','exp','$date','$ledger_cashnaqadi')";
                          $insertkarcha = mysqli_query($con,$querykarcha)or die(mysqli_error($con));
                          if ($insertkarcha) {
                            if ($insertbardana) {
                                $queryDEBIT="INSERT INTO  debits (inv_dr,cus_dr,nar_dr,date_dr,amo_dr,type_currancy_dr) VALUES
                                ('$pinv','$pname','$pname','$date','$DEBIT','exp')";
                                $insertDEBIT = mysqli_query($con,$queryDEBIT)or die(mysqli_error($con));
                                if ($insertDEBIT) {
                                  header("location:../exp?action=Date successfully Added&inv=$pinv&pname=$code_prod&jins=$jins&nag=$nag&marka=$marka");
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
      header("location:../exp?action=Date successfully Added");
    }
  };

  // ----------------------update stock in ------------------------------



        ?>
