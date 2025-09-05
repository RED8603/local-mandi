

<?php //error_reporting(0); ?>

<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="../assets/js/bootstrap.bundle.min.css"> -->


  <link rel="stylesheet" href="../php_pro/print.css">

  <title>mrshan67</title>

  <style media="screen">
  td{
    padding: 0px;
  }


</style>
</head>

<body dir="rtl" onload="OrderFunc()">

  <div class="pag"  style="width:907px;" >


    <button class="pbtn" style="border-radius: 12px;  background-color:rgb(67, 215, 67); /* Green */

    border: none;

    color: white;

    padding: 4px;

    text-align:center;

    font-size: 16px;

    margin: 4px 2px;
    cursor: pointer;" type="button" name="button" onclick="window.print()">Print Out</button>
    <h4 class="urdu" style="text-align:center;padding:0px;margin:0px;font-size:55px;border:10px solid black;border-style:groove;"><?php
    require_once '../include/database.php';

    echo $P1N; ?></h4>
    <p  style="text-align:center;padding:0px;margin:0px;font-size:25px;">  </p>
    <table id="customers"  class="report-container">

      <thead class="report-header">

        <tr>
          <!-- //<th class="urdu" style="font-size: 15px;">Sr#</th> -->
          <th class="urdu" style="font-size:18px;">نام</th>
          <th class="urdu" style="font-size:18px;" >کسٹمر نمبر</th>
          <th  class="">سابقہ بنام</th>
          <th  class="">بنام</th>
          <th class="urdu" style="font-size:18px;">وصولی</th>
          <th class="urdu" style="font-size:18px;">موجودہ بیلنس
          </th>
          <th  class="urdu" style="font-size:18px;">_______  بقایا</th>
        </tr>

      </thead>
      <span style="font-size:18px;"><?php
      $date = $_POST['date1'];
      echo $foDate = date("d-m-Y", strtotime($date));
      ?></span>
      <?php
      $city = $_POST['city'];
      $typeuser= $_POST['typeuser'];

      if ($city =="All") {
        $select_purchers ="SELECT  cus_add,cus_id, MAX(COALESCE(ledgers.bill,0)+ sale_party.curancy_type-sale_party.op_amount) AS result2
        FROM sale_party
        LEFT JOIN (SELECT partycode,SUM(saleamount + debitsss + cradits) AS bill   FROM ledgers
        GROUP BY partycode ) ledgers ON ledgers.partycode=sale_party.cus_id
        WHERE  sale_party.status='SALE'  GROUP BY cus_add ORDER BY cus_id ASC
        ";
        $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));
      }else{

        $select_purchers ="SELECT * FROM sale_party WHERE STATUS='SALE'  and  cus_add='$city' GROUP BY cus_add   ORDER BY cus_id ASC ";

        $result1 = mysqli_query($con,$select_purchers) or die(mysqli_error($con));

      }

      $sr = 1 ;



            $grand_sum_pre = 0 ;
            $grand_sum_cur = 0 ;
            $grand_sum_wasoli = 0 ;
            $grand_sum_current = 0 ;

      ?>


      <?php

      while($row_name = mysqli_fetch_assoc($result1) ){

        if ($city =="All") {
          $okagrai =$row_name['result2'];
        }else{
           $okagrai = 1;
        }

        // sum by city
        $sub_pre_amo = 0 ;
        $sub_currennt_amo = 0 ;
        $sub_wasoli_amo = 0 ;
        $sub_grant_amo = 0 ;


        if ($okagrai > 0) {

               $c_name= $row_name["cus_add"]
          ?>
          <tr>
            <th colspan="3" style="font-size:15px;"><?php echo  $c_name ?> </th>
          </tr>
          <script type="text/javascript">
          function OrderFunc(){
            // Get the list
            const tbody = document.querySelector(".myul");
            // Get its items as an array
            const lis = [...tbody.querySelectorAll("tr")];
            // Sort the array with localeCompare
            lis.sort((a, b) => a.textContent.localeCompare(b.textContent));
            // Move each of them to the end of the list; this
            // puts them back in order
            for (const tr of lis) {
              tbody.appendChild(tr);
            }
          }

          </script>
          <tbody class='myul'>



          <?php

          $sum_by_city = 0 ;

          $select_amo ="SELECT  *,SUM(curancy_type - op_amount) as opamocus FROM sale_party WHERE STATUS='SALE' AND cus_add='$c_name' and selectyearsuser='$typeuser' GROUP BY cus_id ORDER BY cus_id ASC ";
          $result_amo = mysqli_query($con,$select_amo) or die(mysqli_error($con));

          while($row_opamo= mysqli_fetch_assoc($result_amo)){
            $id_forsale = $row_opamo['cus_id'] ;
            $querforbal ="SELECT (debitsss + cradits) AS bill  FROM ledgers WHERE  partycode='$id_forsale' AND  dateledger<='$date'    ";
            $fetchbal = mysqli_query($con,$querforbal) or die(mysqli_error($con));
            $ledgeramo = 0 ;
            while ($row_bal= mysqli_fetch_assoc($fetchbal)) {
              // code...
              $ledgeramo +=$row_bal['bill'];
            }
            $ledgeramo ;
            $select_des ="SELECT  SUM(debitsss+cradits)  as debitsss FROM ledgers WHERE dateledger < '$date' and  partycode='$id_forsale'  GROUP BY partycode   ";
                  $result2 = mysqli_query($con,$select_des) or die(mysqli_error($con));
                  $row2 = mysqli_fetch_assoc($result2);
                   $pamo = $row_opamo['opamocus'] + $row2['debitsss'];
                   $selbanam ="SELECT  SUM(debitsss)  as debitsss FROM ledgers WHERE dateledger ='$date' and  partycode='$id_forsale'  GROUP BY partycode   ";
                   $resbnam = mysqli_query($con,$selbanam) or die(mysqli_error($con));
                   $rowbnama = mysqli_fetch_assoc($resbnam);
                    $pamobnam =  $rowbnama['debitsss']   ;
                    $selwasoli ="SELECT  SUM(cradits)  as cradits FROM ledgers WHERE dateledger ='$date' and  partycode='$id_forsale'  GROUP BY partycode   ";
                    $reswasoli = mysqli_query($con,$selwasoli) or die(mysqli_error($con));
                    $rowwasoli = mysqli_fetch_assoc($reswasoli);
                     $wasoli =  $rowwasoli['cradits']   ;




            if ($pamo !=0 ||  $pamobnam !=0 ||  $wasoli != 0  ) {
              ?>

              <tr id='trow'>
                <td>
                  <span class="urdu" style="float:right;font-size:20px;font-weight:bold;"><?php  echo $name= $row_opamo['cus_uname']  ;  ?></span>
                  <span style="font-size:15px;float:left;margin-right:12px;"><?php echo  $row_opamo['cus_phone']  ?> </span>
                </td>
                <td style='font-weight:bold;color:red;text-align:right;'><?php echo  $id_forsale; ?></td>

                <td dir="ltr" id='preamo'>
            <?php
                echo   $pamo;
                $sub_pre_amo +=$pamo ;
                ?>
              </td>

              <td id='curramo'><?php

              echo   $pamobnam   ;
              $sub_currennt_amo +=$pamobnam ;

              ?>
            </td>

              <td dir="ltr" style="font-size:18px;" id='wasoli'>
                <?php
              echo   $wasoli  ;
              $sub_wasoli_amo += $wasoli;

              ?>
              </td>

<td id='bnamamo'><?php echo   $tamosum =$pamo +  $pamobnam + $wasoli;
    $sub_grant_amo += $tamosum ; ?>
</td>


            <td ><span style="visibility: hidden;">muhAmmad usman 67 </span></td>

          </tr>

          <?php

          //$sum_by_city += $tam ;
          // echo "<br />";

          // function logoPath()
          // {
          //   global $logo_path;
          //   return $logo_path;
          // }
        // }
      }
    }
      ?>
      </tbody>
      <script type="text/javascript">

      // var something=<?php //echo json_encode($sum_by_city); ?>;
      // console.log(something);

      // var complex = <?php //echo json_encode($sum_by_city); ?>;
      // document.getElementById('cityval').innerHTML= complex;
      // console.log(complex);
      </script>

      <tr>

        <td colspan="2">

          Total amount

        </td>

        <td>
<?php echo     $sub_pre_amo;
$grand_sum_pre +=$sub_pre_amo;
 ?>
  </td>
        <td>
          <?php echo   $sub_currennt_amo;
          $grand_sum_cur += $sub_currennt_amo;

             ?>
        </td>
        <td>
          <?php echo $sub_wasoli_amo ;
          $grand_sum_wasoli += $sub_wasoli_amo ;

           ?>
        </td>
        <td>
          <?php echo $sub_grant_amo ;
            $grand_sum_current +=$sub_grant_amo ;
            ?>
        </td>
        </tr>


        <?php




      //  $grand_cum +=$sum_by_city ;
      };
      // code...

  }



    ?>


    <tr>

      <td class="urdu" colspan='2'> کل ٹوٹل رقم </td>
      <td><?php echo  $grand_sum_pre ; ?></td>
      <td><?php echo  $grand_sum_cur ; ?></td>
      <td><?php echo  $grand_sum_wasoli ; ?></td>
      <td><?php echo  $grand_sum_current ; ?></td>

    </tr>

    <?php  ?>
    <!-- <script type="text/javascript">
    window.onload = function(){
      hiderow();

    }
   function  hiderow(){
          var id1 =  document.getElementById('preamo').innerHTML;
          var id2 =  document.getElementById('curramo').innerHTML;
          var id3 =  document.getElementById('wasoli').innerHTML;
          var id4 =  document.getElementById('bnamamo').innerHTML;

          console.log(id1);
          console.log(id2);
          console.log(id3);
          console.log(id4);
          if (id1 ==0 && id2==0 && id3==0  ) {
            document.getElementById('trow').style.display="none";
          }

    }

    </script>-->
    <tfoot class="report-footer">

      <tr >

        <td  colspan='9' class="report-footer-cell">

          <div class="footer-info">

            <div class="">

              <p>Developed By<a href="https://usman.thewebconcept.com/" class="text-dark" target="_blank"> whatsapp :+923052653560 </a>© 2020</p>

            </div>

          </div>

        </td>

      </tr>

    </tfoot>

  </table>



</script>


</body>

</html>
