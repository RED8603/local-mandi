				<?php

include_once '../include/database.php';



$pro_query1 = "SELECT * FROM sale_party where status='SALE' OR cus_id=4002 ";

$select_pro1 = mysqli_query($con, $pro_query1);

while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {

?>

				<option value="<?php echo $pro_row1['cus_id'] ?>">

					<?php echo $pro_row1['cus_uname'] ; echo $pro_row1['cus_name'] ;?>

				</option>

				<?php } ?>