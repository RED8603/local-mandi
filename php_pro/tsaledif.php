


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$date= date("Y-m-d", strtotime($id) );
$pro_query =  "SELECT 	sum(sale_nug * diff_kata) as amo FROM stock_out where status='malsale' and s_outdate='$date' ORDER by 	inv  ASC  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);

 ?>
 <th>  <?php echo $pro_row['amo']; ?></th>
