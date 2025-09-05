<?php
include_once '../include/database.php';


if (isset($_GET['inv'])) {
  $inv = $_GET['inv'];
  $delstockin ="DELETE FROM exp WHERE purid='$inv'";
  $delete = mysqli_query($con,$delstockin);
  if ($delete) {
    $queryupdate="UPDATE ledgers SET  saleamount='0' WHERE inv='$inv' and typedata='salebill'";
    if (mysqli_query($con,$queryupdate)) {
      $querysalebil="UPDATE stockin SET  saleamountexp='0' WHERE 	code_inv='$inv'";
      if (mysqli_query($con,$querysalebil)) {
          $querydebit= "DELETE FROM debits   WHERE  inv_dr='$inv' and	type_currancy_dr='exp'";
          if (mysqli_query($con,$querydebit)) {
            $querydebit= "DELETE FROM ledgers    WHERE inv='$inv' and typedata='exp'";
            if (mysqli_query($con,$querydebit)) {
                header("location:../exp?action=Product Is Deleted Successful ");
              }
          }
            }
        }
        }
    
  else {
    header("location:../exp?action=something Error ");

  }
}

?>
