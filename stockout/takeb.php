<?php
require_once '../include/database.php';
$id1=$_GET['id1'];
$original_date = $id1;
$timestamp = strtotime($original_date);
$new_date = date("Y-m-d", $timestamp);
 $new_date; // Outputs: 31-03-2019
$pro_query="SELECT * FROM bilti  where  bdate='$new_date' ";
$select_pro = mysqli_query($con, $pro_query);
while ($pro_row = mysqli_fetch_assoc($select_pro)) {
  $codep=$pro_row['codep'];
  $pname= "SELECT * FROM sale_party where cus_id='$codep'  ";
  $selname = mysqli_query($con, $pname);
  $rowname = mysqli_fetch_assoc($selname);
  $name=$rowname['cus_uname'] .  $rowname['cus_name'];
?>
<option value="<?php echo $pro_row['codeb'] ;?>"><?php echo $name ?></option>
<?php } ?>
