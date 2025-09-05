<?php
require_once 'include/database.php';
if (empty($_SESSION['status'])) {
  header("location:login?action=Sorry your are not approved by Admin");
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <title></title>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/fixedheader/3.1.9/js/dataTables.fixedHeader.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
</head>
<body>
  <div id="content" class='container pt-5' >
    <button class='btn btn-primary' type="button"  onclick="goBack()" name="button">Back Page</button>
    <a  class='btn btn-outline-success' href="index">HOME</a>
    <a  class='btn btn-outline-primary' href="stock-in">Sale Male</a>
    <a  class='btn btn-outline-primary' href="sale-party">Add Customer</a>
    <table id="example" class="display" style="width:80%">
      <thead>
        <tr>
          <th>Del/img</th>
          <th>Name</th>
          <th>Address</th>
          <th>Phone</th>
          <th>Opening Cr</th>
          <th>Opening Dr</th>
          <th>Date</th>
          <th>Nar</th>
          <th>User</th>
          <th>Account #</th>
        </tr>
      </thead>
      <?php
      $fetch_pro ="SELECT * from sale_party where status!='exp'  order by cus_id asc";
      $run_pro  = mysqli_query($con,$fetch_pro);
      while ($row_prduct =mysqli_fetch_assoc($run_pro)) {
        ?>
        <tr >
          <td><button type="submit" id="btndel" class="btn btn-outline-danger" data-id="<?php echo $row_prduct['cus_id'];?>" >X</button>
          <img src="uploads/<?php echo $row_prduct['img_name'] ?>" style='border-radius:50%;width:70px;' alt=""></td>
          <td>

            <?php   echo $row_prduct['cus_id'] .$row_prduct['cus_name'].  $row_prduct['cus_uname']; ?>
          </td>
          <td>
            <?php echo $row_prduct['cus_add']; ?>
          </td>
          <td>
            <?php echo $row_prduct['cus_phone']; ?>
          </td>
          <td class="center">
            <?php echo $row_prduct['op_amount']; ?>
          </td>
          <td class="center urdu" >
            <?php
            echo $row_prduct['curancy_type'];
            ?>
          </td>
          <td class="center">
            <?php   echo $row_prduct['cus_date'] ?>
          </td>
          <td class="center">
            <?php   echo $row_prduct['nar'] ?>
          </td>
          <td class="center">
            <?php echo $row_prduct['status']; ?>
          </td>
          <td class="center">
            <?php echo $row_prduct['selectyearsuser']; ?>

          </td>
        </tr>
      <?php } ?>
    </tbody>
    <tfoot>
      <tr>
        <th>Del</th>

        <th>Name</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Opening Cr</th>
        <th>Opening Dr</th>
        <th>Date</th>
        <th>User</th>
        <th>Account #</th>
      </tr>
    </tfoot>
  </table>
</div>
<script type="text/javascript">
$(document).on("click","#btndel", function(){
    //var studentId = $(this).data("id");
// alert(studentId);
  if(confirm("Do you really want to delete this record ?")){
    var studentId = $(this).data("id");
    var element = this;

    $.ajax({
      url: "php_pro/delsaleparty.php",
      type : "GET",
      data : {inv : studentId},
      success : function(data){
        // alert(data);
        if(data == 1){
          alert("Date Successfuly Deleted");
          $(element).closest("tr").fadeOut();
        }else{
          $("#error-message").html("Can't Delete Record.").slideDown();
          $("#success-message").slideUp();
        }
      }
    });
  }
});
function goBack() {
  window.history.back();
}
$(document).ready(function() {
  // Setup - add a text input to each footer cell
  $('#example thead tr').clone(true).appendTo( '#example thead' );
  $('#example thead tr:eq(1) th').each( function (i) {
    var title = $(this).text();
    $(this).html( '<input type="text" placeholder="Search '+title+'" />' );

    $( 'input', this ).on( 'keyup change', function () {
      if ( table.column(i).search() !== this.value ) {
        table
        .column(i)
        .search( this.value )
        .draw();
      }
    } );
  } );

  var table = $('#example').DataTable( {
    orderCellsTop: true,
    fixedHeader: true
  } );
} );
</script>

</body>
</html>
