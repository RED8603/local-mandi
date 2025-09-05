<?php
require_once '../include/database.php';
$id1=$_GET['id1'];
$pro_query="SELECT * FROM marfat where codeb=$id1 ";
$select_pro = mysqli_query($con, $pro_query);
while ($pro_row = mysqli_fetch_assoc($select_pro)) {
     $mid =$pro_row['id'];
     $bno =$pro_row['codeb'];

     $sin="SELECT sum(sale_nug) as nug FROM stock_out where bno=$bno and  mno=$mid ";
     $selin = mysqli_query($con, $sin);
     $proin = mysqli_fetch_assoc($selin);
     $salenug =$proin['nug'];
     $remnug =$pro_row['mnug'] - $proin['nug'];
?>
<option value="<?php echo $pro_row['id']; ?>"><?php echo $pro_row['ename'] . $pro_row['uname'] ."Tnug=" .  $pro_row['mnug'] ."/Snug=" . $salenug . "R=" . $remnug; ?></option>
<?php } ?>
