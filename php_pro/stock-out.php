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
  $pro_query ="SELECT * FROM stock_out
  WHERE purch_inv='$id' ORDER BY id DESC ";
  $select_pro = mysqli_query($con, $pro_query);

  while ($pro_row1 = mysqli_fetch_assoc($select_pro)) {

    ?>
    <tr>
      <td class="d-none">
        <?php echo  $idle=$pro_row1['purch_inv'] ; ?>
        <?php echo  $pro_row1['id'] ; ?>
        <?php
        echo    $name = $pro_row1['pname'] ;
        echo  $saleamo=  ($pro_row1['rateee'] + $pro_row1['laagana'] ) * $pro_row1['sale_nug']  ;
        $led ="SELECT * FROM ledgers
        WHERE inv='$idle' and  typedata='sale-cus' and partycode='$name' and saleamount='$saleamo'  ";
        $selectled = mysqli_query($con, $led);
        $proledg = mysqli_fetch_assoc($selectled);
        echo $proledg['id'];
        ?>

      </td>
      <td class="pt-0 pb-0 pr-0 pl-5">
        <?php echo $pro_row1['inv'] ;?>
      </td>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo $name;?>
      </td>
      <datalist class="" id="stock-in">
        <?php
        $pro_query1 = "select DISTINCT cus_id,cus_name,cus_uname FROM sale_party where status='SALE'";
        $select_pro1 = mysqli_query($con, $pro_query1);
        while ( $pro_rowname = mysqli_fetch_assoc($select_pro1)) {
          ?>
          <option value="<?php echo $pro_rowname['cus_id'] ?>"><?php echo $pro_rowname['cus_name'] .  $pro_rowname['cus_uname'] ?></option>
          <?php
        } ?>
      </datalist>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php
        $pro_name ="SELECT * FROM sale_party WHERE cus_id='$name' ";
        $selecname = mysqli_query($con, $pro_name);
        $proname = mysqli_fetch_assoc($selecname); echo $proname['cus_uname'];?>
      </td>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo $pro_row1['ujins'] ; ?>
      </td>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo $pro_row1['sale_nug'] ; ?>
      </td>
      <td class="d-none">
        <?php echo $pro_row1['s_outdate'] ; ?>
      </td>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo $pro_row1['rateee'] ; ?>
      </td>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo $pro_row1['laagana'] ; ?>
      </td>

      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo $pro_row1['diff_kata'] ; ?>
      </td>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo   ($pro_row1['rateee'] - $pro_row1['diff_kata']) * $pro_row1['sale_nug'] ; ?>
      </td>

      <td class="pt-0 pb-0 pr-5 pl-5">
        <?php echo  $saleamo?>
      </td>
      <td class="pt-0 pb-0 pr-5 pl-5">
        <button class="delbtn btn btn-outline-danger p-0" data-id='<?php echo $pro_row1['inv'] ;?>' data-id2="<?php echo $proledg['id'] ;?>" type="button" >X</button>
      </td>
    </tr>
    <div class="alert alert-success alert-dismissible" id="success1" style="display:none;">
      <a href="#" class="close float-left" data-dismiss="alert" aria-label="close">×</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js" integrity="sha384-q2kxQ16AaE6UbzuKqyBE9/u/KzioAlnx2maXQHiDX9d4/zp8Ok3f+M7DPm+Ib6IU" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.min.js" integrity="sha384-pQQkAEnwaBkjpqZ8RU1fF1AKtTcHJwFl3pblpTlHXybJjHpMYo79HY3hIi4NKxyj" crossorigin="anonymous"></script>
  <?php } ?>
</body>
</html>
