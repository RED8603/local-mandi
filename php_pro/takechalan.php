<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
  <title></title>
</head>
<body>
  <?php
  include_once '../include/database.php';
  $id = $_GET['c'] ;
  $pro_query ="SELECT * FROM stockout_details
  WHERE inv='$id'  ORDER BY `id` DESC  ";
  $select_pro = mysqli_query($con, $pro_query);
  while ($pro_row1 = mysqli_fetch_assoc($select_pro)) {
    ?>
      <tr>
        <td class="urdu">
            <?php echo $pro_row1['chalinv'] ; ?>
        </td>
        <td class="urdu">
            <?php echo $pro_row1['ujins'] ; ?>
        </td>
        <td>
          <?php echo $pro_row1['sale_nug'] ; ?>
        </td>
        <td>
          <?php echo $pro_row1['rateee'] ; ?>
        </td>
        <td>
          <?php echo  $pro_row1['sale_nug'] * $pro_row1['rateee'] ?>
        </td>
        <td>
          <button class="chlnbtn btn btn-outline-danger"  data-id='<?php echo $pro_row1['chalinv'] ; ?>'  type="button">X</button>
        </td>
      </tr>
      <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
        <a href="#" class="close float-left" data-dismiss="alert" aria-label="close">×</a>
      </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js" integrity="sha384-q2kxQ16AaE6UbzuKqyBE9/u/KzioAlnx2maXQHiDX9d4/zp8Ok3f+M7DPm+Ib6IU" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.min.js" integrity="sha384-pQQkAEnwaBkjpqZ8RU1fF1AKtTcHJwFl3pblpTlHXybJjHpMYo79HY3hIi4NKxyj" crossorigin="anonymous"></script>
  <?php } ?>

</body>
</html>
