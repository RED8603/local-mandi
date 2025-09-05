
<?php
include_once '../include/database.php';

if (isset($_POST['save_product'])){

  //echo "Usman";

  $date = $_POST['date'];

  $inv = $_POST['inv'];

  $code_prod = $_POST['code_prod'];

  $pname =$_POST['pname'];

  $mname = $_POST['mname'];

  $jins= $_POST['jins'];

  $nag = $_POST['nag'];

  $marka= $_POST['marka'];

  $vno = $_POST['vno'];



  // end stockin
  $query2 ="INSERT INTO  stockin (code_inv,stockdate,party_code,pname,mname,ujins,vehical,nag_party,marka) VALUES ('$inv','$date','$code_prod' ,'$pname','$mname','$jins','$vno','$nag','$marka' ) ";

  $insert2 = mysqli_query($con, $query2)or die(mysqli_error($con));
  if ($insert2){
  $query3 ="INSERT INTO  ledgers (inv,partycode,typedata,marfat,dateledger,marka,veh_no,jins,amountnag) VALUES
  ('$inv','$code_prod','salebill','$mname','$date','$marka','$vno','$jins','$nag')";

  $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));

  if ($insert3){
  header("location:../c-bil?action=Date successfully Added&inv=$inv&pname=$code_prod&jins=$jins&nag=$nag&marka=$marka");
}else
        {
          header("location:../s-bil?action=Date successfully Added");
        }
    }

    };

    // ----------------------update stock in ------------------------------



    if (isset($_POST['updatebtn'])){

      //echo "Usman";

      $code_lab = $_POST['code_lab'];

      $labour = $_POST['labour'];

      $code_prod=$_POST['code_prod'];

      $pname = $_POST['pname'];

      $mname= $_POST['mname'];

      $jins= $_POST['jins'];

      $nag = $_POST['nag'];

      $pname= $_POST['pname'];

      $vno = $_POST['vno'];

      $mname= $_POST['mname'];

      $jins_code = $_POST['jins_code'];

      $jins_name = $_POST['jins_name'];

      $vehical = $_POST['vehical'];

      $nag_party = $_POST['nag_party'];

      $days = $_POST['days'];

      $rate= $_POST['rate'];

      $tamount = $_POST['tamount'];

      $laberamount = $_POST['laberamount'];

      $tlaber= $_POST['tlaber'];

      $totalnagp= $_POST['totalnagp'];


      $marka = $_POST['marka'];
      $purchi ="";
      $chalan = "";
      $nag = "";

      $room = "";

      $rack = "";
      $stockinid = "";

      // end stockin
      $query2 ="UPDATE  stockin  SET 	code_prod='$code_prod', mname''$mname', jins ='$jins', nag ='$nag', pname ='$pname', vno ='$vno', mname ='$mname',
      jins ='$jins_code', ujins ='$jins_name', vehical ='$vehical', nag_party ='$nag_party', days ='$days', rate ='$rate',
      tamount ='$tamount', laberamount ='$laberamount', tlaber ='$tlaber', totalnagp ='$totalnagp' WHERE  pname=$pname
      ";

      $insert2 = mysqli_query($con, $query2) or die(mysqli_error($con));
      if ($insert2) {
        $query3 ="UPDATE ledgers SET    	years='$code_prod', partycode='$nag',marfat='$mname',dateledger='$mname',jins='$jins_name',days='$days',amountnag='$nag_party',saleamount='$tamount',laber='$laberamount'
        WHERE inv='$pname' and typedata ='Stock-in' ";

        $insert3 = mysqli_query($con,$query3)or die(mysqli_error($con));

        if ($insert3){

          for ($i=0; $i <count($marka); $i++) {
            $marka_pro =$marka[$i];

            $purchi = $_POST['purchi'][$i];
            $stockinid =$_POST['stockinid'][$i];
            $chalan= $_POST['chalan'][$i];
            $nag = $_POST['nag'][$i];
            $room= $_POST['room'][$i];
            $rack= $_POST['rack'][$i];
            if (empty($marka_pro))

            {

              echo 'Empty Data Submited';

            }

            else

            {
              $query1 ="UPDATE stockin_details SET purchi='$jins',marka='$marka_pro',chalan='$chalan',nag='$nag',room='$room',rack='$rack' WHERE stockoutinv='$pname'  and id='$stockinid'";

              $insert1 = mysqli_query($con, $query1) or die(mysqli_error($con));


              if ($insert1)

              {
                header("location:../stock-in?action=Date are  successfully Updated");

              }  else

              {

                echo mysqli_error($con);

              }
            }}}}else{

              header("location:../stock-in?action=Sorry Somethings problems");
            }

          };
          ?>
