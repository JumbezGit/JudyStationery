<?php
include 'stationerySales.php';
$id = $_GET['id'];

$sql2 = "SELECT * FROM tbl_stationary_sales WHERE Sid = '$id'";
$result2 = mysqli_query($conn, $sql2);
$row2 = mysqli_fetch_assoc($result2);
$Quantity2 = $row2['Quantity'];
$Sname = $row2['Sname'];
$Iterm_id = $row2['Iterm_id'];

$sql = "SELECT * FROM tbl_stationary WHERE Iterm_id = '$Iterm_id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$Quantity1 = $row['Quantity'];

$Quantity3 = $Quantity1 + $Quantity2;

$sql3 = "UPDATE tbl_stationary SET Quantity = '$Quantity3' WHERE Iterm_id = '$Iterm_id' ";
if (mysqli_query($conn, $sql3)) {

	$sql4 = "DELETE FROM tbl_stationary_sales WHERE Sid = '$id'";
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
      window.location.href = "stationerySales.php";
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
      window.location.href = "stationerySales.php";
    });
  });
  </script>';
	}
}
?>
<!-- by JumbezSon -->