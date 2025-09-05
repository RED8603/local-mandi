<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $purchino = $_GET['inv'];
  $delstockin ="DELETE FROM product WHERE code_product='$purchino'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    header("location:../product?action=Product Is Deleted Successful ");

  }else {
    header("location:../product?action=something Error ");

  }

}

?>
