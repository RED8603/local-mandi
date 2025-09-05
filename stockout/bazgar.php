<?php

require_once '../include/database.php';

$id1=$_GET['id1'];

$select_mar = mysqli_query($con, "SELECT * FROM ledgers where partycode='$id1' group by marfat");

while ($mar_row = mysqli_fetch_assoc($select_mar)) {

?>

<option value="<?php echo $mar_row['marfat'];?>">

	<?php echo $mar_row['marfat'] ?></option>

<?php } ?>