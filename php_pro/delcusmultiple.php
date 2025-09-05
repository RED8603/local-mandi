<?php
require_once '../include/database.php';

if(isset($_POST["id"]))
{
 foreach($_POST["id"] as $id)
 {
  $query = "DELETE FROM sale_party WHERE id = '".$id."'";
  mysqli_query($con, $query);
 }
}
?>
