
<tbody>
            <?php

            include_once '../include/database.php';
            $var =$_GET['c'];
            $date= date("Y-m-d", strtotime($var) );


            $pro_query ="SELECT * FROM cradits where 	date_cr='$date'
            ";
            $select_pro = mysqli_query($con, $pro_query);

            while ($pro_row1 = mysqli_fetch_assoc($select_pro)) {

              ?>

              <tr>
                <td>
                  <?php echo $pro_row1['inv_cr'];?>
                </td>
                <td>
                  <?php echo $pro_row1['date_cr'];?>
                </td>
                <td>
                  <?php echo $pro_row1['cus_cr']?>
                </td>

                <td >
                  <span class="urdu">  <?php echo $pro_row1['name_cr']?></span>
                
                </td>
                <td >
                  <span class="urdu"><?php echo $pro_row1['nar_cr'] ; ?></span>
                  
                </td>
                <td >
                  <span class='urdu'><?php echo $pro_row1['marfat'] ; ?></span>
                  
                </td>
                <td>
                  <?php echo $pro_row1['amo_cr'] ; ?>
                </td>

                <td>
                  <?php
                  echo $bname = $pro_row1['type_currancy_cr'] ;

                  $pro_name ="SELECT * FROM sale_party WHERE cus_id='$bname' ";
                  $selecname = mysqli_query($con, $pro_name);
                  $proname = mysqli_fetch_assoc($selecname); echo $proname['cus_uname'];
                  ?>
                </td>
                <td>
                  <button class="delcr btn btn-outline-danger" data-id='<?php echo $pro_row1['inv_cr'] ; ?>' type="button" >X</button>
                </td>

              </tr>

            <?php } ?>
          </tbody>
        </table>
  
