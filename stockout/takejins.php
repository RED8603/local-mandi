<?php
require_once '../include/database.php';
$bid=$_GET['id1'];
$marfitid=$_GET['id2'];
$pid=$_GET['id3'];
$pro_query="SELECT * FROM marfat where id=$marfitid and codeb=$bid and pcode=$pid ";
$select_pro = mysqli_query($con, $pro_query);
while ($pro_row = mysqli_fetch_assoc($select_pro)) {
$name=$pro_row['jins'];
$proname="SELECT * FROM product where codeb=$name ";
$selname = mysqli_query($con, $proname);
$namerow = mysqli_fetch_assoc($selname);
?>
<option value="<?php echo $pro_row['jins']; ?>"><?php echo $namerow['ename'] . $namerow['uname'] ; ?></option>
<?php } ?>
