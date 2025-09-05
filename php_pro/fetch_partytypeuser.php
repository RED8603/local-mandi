<?php
include_once '../include/database.php';
$id = $_GET['c'] ;

$seluser = mysqli_query($con, "SELECT * FROM user_info   ");
while($userrow = mysqli_fetch_assoc($seluser)){

$pro_query = "SELECT * FROM sale_party where   cus_id='$id'  ";
$select_pro = mysqli_query($con, $pro_query);
$pro_row = mysqli_fetch_assoc($select_pro);
  ?>
<option value="<?php echo  $userrow['ename'];?>"
	<?php if ($pro_row['status']== $userrow['ename']) {echo 'SELECTED'; } ?>>
	<?php echo  $userrow['username'];?></option>
<?php } ?>