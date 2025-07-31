<?php
include 'serviceSales.php';
$id = $_GET['id'];
    $sql4 = "DELETE FROM tbl_services_sales WHERE seId = '$id'";
    if (mysqli_query($conn, $sql4)) {
        echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "Iterm deleted successfully!",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "serviceSales.php";
    });
  });
  </script>';
    } else {
        echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"error",
      width: 400,
      text: "Something wrong!",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "serviceSales.php";
    });
  });
  </script>';
    }
?>
<!-- by JumbezSon -->