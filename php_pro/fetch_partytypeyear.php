<?php
include_once '../include/database.php';
$id = $_GET['c'] ;
$pro_query = "SELECT * FROM sale_party where   cus_id='$id'  ";
$select_pro = mysqli_query($con, $pro_query);

$pro_row = mysqli_fetch_assoc($select_pro);
?>
<option value="new" <?php if ($pro_row['selectyearsuser']=='new') {echo "selected";} ?>>NEW---</option>
<option value="dead" <?php if ($pro_row['selectyearsuser']=='dead') {echo "selected";} ?>>DEAD/OLD</option>