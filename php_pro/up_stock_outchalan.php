


<?php

include_once '../include/database.php';


$id = $_GET['c'] ;
$pro_query = "SELECT * FROM stockout_details where  inv_stockout='$id'   ";
$select_pro = mysqli_query($con, $pro_query);

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <title></title>
</head>
<body>
  <table>
    <?php while ($pro_row = mysqli_fetch_assoc($select_pro)){
      ?>
      <div class="form_grid_2 d-none"  >
        <input name="idsout[]" required class=""  value="<?php echo  $pro_row['id'];?>"   type="text"/>
        <span class="label_intro ">ID for update #</span>
      </div>
      <div class="form_grid_2"  >
        <input name="marka[]" required class=""  value="<?php echo $m= $pro_row['marka'];?>"   type="text"/>
        <span class="label_intro ">Marka #</span>
      </div>
      <div class="form_grid_2 "  >
        <input name="chalan[]" required class=" "  value="<?php echo $ch = $pro_row['chalan'];?>"   type="text"/>
        <span class="label_intro ">Chalan #</span>
      </div>
      <div class="form_grid_2 "  >
        <input name="nag[]" readonly class=""  value="<?php echo $pro_row['nag'] ?>"   type="text"/>
        <span class="label_intro ">NAG #</span>
      </div>


      <div class="form_grid_1 "  >
        <input name="usnag[]" required class=""
        value="<?php
       echo  $pro_row['sale_nag'];
        ?>"
        type="text"/>
        <span class="label_intro ">update Sale</span>
      </div>
      <div class="form_grid_2 "  >
        <input name="room[]" readonly required class=""  value="<?php echo $pro_row['room'];?>"   type="text"/>
        <span class="label_intro ">Room #</span>
      </div>
      <div class="form_grid_2 "  >
        <input name="rack[]" readonly required class=" "  value="<?php echo $pro_row['rack'];?>"   type="text"/>
        <span class="label_intro ">Rack #</span>
      </div>

    <?php   }; ?>
  </table>
</body>
</html>
