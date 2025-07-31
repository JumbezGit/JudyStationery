<?php include'library.php';
include '../assets/includes/connection.php';
$id = $_GET[ 'id' ];
$sql = "DELETE FROM tbl_library_sales WHERE Lid = '$id'";
if ( mysqli_query( $conn, $sql ) ) {
  echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "Iterm deleted successfully",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "library.php";
    });
  });
  </script>';
}else{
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
      window.location.href = "library.php";
    });
  });
  </script>';
}
?>
<!-- by JumbezSon -->