<?php
include 'wakalaCustomers.php';
$id = $_GET['id'];
    $sql4 = "DELETE FROM tbl_wakala_customers WHERE custID = '$id'";
    if (mysqli_query($conn, $sql4)) {
        echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "success",
      showConfirmButton: false,
      timer: 2000,
    }).then(function(){
      window.location.href = "wakalaCustomers.php";
    });
  });
  </script>';
    } else {
        echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"error",
      width: 400,
      text: "something wrong",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 2000,
    }).then(function(){
      window.location.href = "wakalaCustomers.php";
    });
  });
  </script>';
    }
?>
<!-- by JumbezSon -->