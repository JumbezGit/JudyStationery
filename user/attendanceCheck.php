<?php session_start(); ?>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>JUDY STATIONARY</title>
  <script src="../assets/sweetalert2/jquery-3.4.1.min.js"></script>
  <script src="../assets/sweetalert2/sweetalert2.all.min.js"></script>
  <link rel="shortcut icon" type="image/x-icon" href="Assets/img/icons/swatchbook.svg">
  <link rel="stylesheet" type="text/css" href="../Assets//bootstrap-5.0.2/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="../Assets/Vendor/fontawesome/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="../Assets/css/auth.css">
</head>
<style>
  body {
    background-image: url("../assets/img/backgrounds/authBackground2.jpg");
    background-color: #e9e9e9;
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: cover;
}
</style>
<body>
  
  <div class="wrapper">
    <div class="auth-content ">
      <div class="card-body ">
        <div style="text-align: center;" class="my-2"><img class="shake-image" src="../assets/img/icons/Fingerprint.png" alt="Judy-Logo"
            style="width: 100px"> </div>
        <div class="text-dark h5 text-center mb-3">
          <div id="demo" class="mb-3"></div>
          <h6 class="text-center mb-3"></h6>
        </div>
        <form method="POST" class="needs-validation" novalidate>
          <div class="row">
            <div class="text-center">
              <button type="submit" name="submit" class="btn btn-outline-dark shadow mb-3 rounded-0">
               Sign Attendance</button>
              <div class="row">
              </div class="">
              <!-- <p class="text-muted mb-2" align="center">Copyright &copy; Judy Stationery Store </p> -->
            </div>
        </form>
      </div>
    </div>
  </div>
  </div>
  <?php
  include '../Assets/includes/connection.php';
  if (isset($_POST['submit'])) {
      $date = date('d/m/Y');
      $attendTime = date("H:i:s"); // 24-hour format for comparison
      $id = $_SESSION['id2'];
      $threshold = "08:30:00";
      $status = ($attendTime <= $threshold) ? "Early" : "Late";

      $sql = "INSERT INTO tbl_attendance (Calender, attendTime, Status, id)
      VALUES ('$date', '$attendTime', '$status', '$id')";
      if (mysqli_query($conn, $sql)) {
        echo '<script type="text/javascript"> 
        $(document).ready(function(){

swal.fire({
    position:"top-end",
    toast: true,
		width: 250,
		type:"success",
		title: "attendance success",
		showConfirmButton: false,
		timer: 3000,
		timerProgressBar: true,
      }).then(function(){
        window.location.href = "dashboard.php";
      });
    });
      </script>';
      }
      mysqli_close($conn);
  }
?>
 <script>
    setInterval(myTimer, 1000);
    function myTimer() {
      const d = new Date();
      document.getElementById("demo").innerHTML = d.toLocaleTimeString();
    }
  </script>
</body>