<tbody style="height:350px;overflow:scroll;">
            <?php

            include_once '../include/database.php';
            $var =$_GET['c'];
            $date= date("Y-m-d", strtotime($var) );


            $pro_query ="SELECT * FROM debits where 	date_dr='$date' ORDER BY inv_dr DESC
            ";
            $select_pro = mysqli_query($con, $pro_query);

            while ($pro_row1 = mysqli_fetch_assoc($select_pro)) {

              ?>

              <tr>
                <td>
                  <?php echo $pro_row1['inv_dr'];?>
                </td>
                <td>
                  <?php echo $pro_row1['date_dr'];?>
                </td>
                <td>
                  <?php echo $pro_row1['cus_dr']?>
                </td>

                <td class="urdu" style="float:none !important;">
                  <?php echo $pro_row1['name_dr']?>
                </td>
                <td >
                  <?php echo $pro_row1['nar_dr'] ; ?>
                </td>
                <td >
                  <?php echo $pro_row1['marfat'] ; ?>
                </td>
                <td>
                  <?php echo $pro_row1['amo_dr'] ; ?>
                </td>

                <td>
                  <?php
                  echo $bname = $pro_row1['type_currancy_dr'] ;

                  $pro_name ="SELECT * FROM sale_party WHERE cus_id='$bname' ";
                  $selecname = mysqli_query($con, $pro_name);
                  $proname = mysqli_fetch_assoc($selecname); echo $proname['cus_uname'];
                  ?>
                </td>
                <td>
                  <button class="deldr btn btn-outline-danger" data-id='<?php echo $pro_row1['inv_dr'] ; ?>' type="button" >X</button>
                </td>

              </tr>


          

            <?php } ?>
          </tbody>
 
