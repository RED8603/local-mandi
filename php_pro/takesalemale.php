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

  $id = $_GET['c'];
  $id9= date("Y-m-d", strtotime($id) );
  $pro_query ="SELECT * FROM stock_out
  WHERE s_outdate='$id9' and status='malsale' ";
  $select_pro = mysqli_query($con, $pro_query);

  while ($pro_row1 = mysqli_fetch_assoc($select_pro)) {

    ?>
    <form id="fupForm1" name="form1" method="post" dir="rtl">
      <tr>
        <td>
          <input  type="text" name="" id="id1" value="<?php echo $pro_row1['inv'] ; ?>">

        </td>
        <td>
          <input type="text" list="stock-in" name="" id="id4" value="<?php echo $name=$pro_row1['pname'] ;?>">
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
        <td>
          <input type="text" name="" value="<?php
          $pro_name ="SELECT * FROM sale_party WHERE cus_id='$name' ";
          $selecname = mysqli_query($con, $pro_name);
          $proname = mysqli_fetch_assoc($selecname); echo $proname['cus_uname'];?>">
        </td>
        <td >
          <input type="text" id="id9" name="" value="<?php echo $pro_row1['s_outdate'] ; ?>">
        </td>
        <td >
          <input type="text"  name="" value="<?php echo $pro_row1['ujins'] ; ?>">
        </td>
        <td>
          <input type="text" id="id5" name="" value="<?php echo $pro_row1['sale_nug'] ; ?>">
        </td>

        <td>
          <input type="text" id="id6" name="" value="<?php echo $pro_row1['rateee'] ; ?> ">
        </td>
        <td>

          <input type="text" id="id7" name="" value="<?php echo $pro_row1['laagana'] ; ?>">
        </td>

        <td>
          <input type="text" id="id8" name="" value="  <?php echo $pro_row1['diff_kata'] ; ?> ">
        </td>
        <td>
          <input type="text" name="" value=" <?php echo  ($pro_row1['rateee'] + $pro_row1['laagana']  ) *$pro_row1['sale_nug']?>">
        </td>
        <td>
          <!-- <button class="btn btn-outline-primary editbtn" data-id1='<?php //echo $pro_row1['id'] ; ?>' type="button" >Edit</button> -->
          <td align='center'><button Class='delete-btn btn btn-outline-danger' data-id='<?php echo $pro_row1['inv'] ; ?>' type='button'>Delete</button></td>
        </td>
      </tr>

    </form>




  <?php } ?>


</body>
</html>
