<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>JUDY STATIONARY</title>
  <script src="assets/sweetalert2/jquery-3.4.1.min.js"></script>
  <script src="assets/sweetalert2/sweetalert2.all.min.js"></script>
  <link rel="shortcut icon" type="image/x-icon" href="Assets/img/icons/swatchbook.svg">
  <link rel="stylesheet" type="text/css" href="Assets//bootstrap-5.0.2/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="Assets/Vendor/fontawesome/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="Assets/css/auth.css">
</head>

<body>
  <div class="wrapper">
    <div class="auth-content">
      <div class="card-border card shadow" style="background-color: #e9e9e9a2">
        <div class="card-body p-2">
          <div style="text-align: center;"><img class="my-1" src="Assets/img/logo/judy.ico" alt="Judy-Logo"
              style="width: 18%"> </div>
          <h5 class="text-center fw-light h4">Login</h5>
          <form method="POST" class="needs-validation" novalidate>
            <div class="row">
              <div class="mb-2">
                <label class="form-label">Username</label>
                <input type="text" class="form-control shadow-sm my-input" name="Uname" required autocomplete="on">
              </div>
              <div class="col-md-9">
                <label class="form-label">Password</label>
                <input type="password" class="form-control mb-3 shadow-sm my-input" id="myInput0" name="password"
                  required autocomplete="off">
              </div>
              <div class="col-md-3 mb-2">
                <label class="form-label text-center ms-2">show</label>
                <div class="form-check form-control form-switch shadow-sm" style="border: none; border-radius:8px;">
                  <div class="ms-2">
                    <input class="form-check-input " type="checkbox" onclick="myFunction();"><span class=" text-white">
                      <br>
                    </span>
                  </div>
                </div>
              </div>
              <div class="">
                <button type="submit" name="login" class="btn btn-success shadow-sm mb-2 w-100"
                  style="border-radius:8px;">
                  Login</button>
                <div class="row">
                  <div class="col mb-2">
                    <a href="account.php" style="text-decoration: none; color:#ff9a00" title="Create account"> Create
                      Account</a>
                  </div>
                  <div class="col mb-2">
                    <a href="forgot.php" style="text-decoration: none; color:#ff9a00" class="text-end"
                      title="Reset Password">Forgot password?</a>
                  </div>
                </div class="">
                <p class="text-muted mb-2" align="center">Judy Stationery Store </p>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script src="assets/js/validation.js"></script>
  <script src="assets/js/showpwd.js"></script>
</body>

<?php
include 'Assets/includes/connection.php';
if (isset($_POST['login'])) {
  $Uname = mysqli_real_escape_string($conn, $_POST['Uname']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);
  $password = md5($password);
  $sql = mysqli_query($conn, "SELECT * FROM  tbl_Users WHERE Uname = '$Uname'AND password = '$password' AND role ='Admin'");
  if (mysqli_num_rows($sql) > 0) {
    $data = mysqli_fetch_array($sql);
    $_SESSION['id1'] = $data['id'];
    $_SESSION['Uname1'] = $data['Uname'];
    $_SESSION['Fname1'] = $data['Fname'];
    $_SESSION['Email1'] = $data['Email'];
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"success",
        width: 400,
        text: "Welcome ' . $_SESSION['Uname1'] . '",
        showConfirmButton: false,
        timer: 1500
      }).then(function(){
        window.location.href = "admin/dashboard.php?success";
      });
    });
    </script>';
  } else if (isset($_POST['login'])) {
    $Uname = mysqli_real_escape_string($conn, $_POST['Uname']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $password = md5($password);
    $sql2 = mysqli_query($conn, "SELECT * FROM  tbl_Users WHERE Uname = '$Uname'AND password = '$password' AND role = 'User'");
    if (mysqli_num_rows($sql2) > 0) {
      $data = mysqli_fetch_array($sql2);
      $_SESSION['id2'] = $data['id'];
      $_SESSION['Uname2'] = $data['Uname'];
      $_SESSION['Fname2'] = $data['Fname'];
      echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
    position:"top-end",
    toast: true,
		width: 250,
		type:"success",
		title: "Welcome ' . $_SESSION['Uname2'] . '",
		showConfirmButton: false,
		timer: 3000,
		timerProgressBar: true,
      }).then(function(){
        window.location.href = "user/dashboard.php?success";
      });
    });
    </script>';
    } else {
      echo '<script type="text/javascript"> 
      $(document).ready(function(){
    swal.fire({
    position:"top-end",
    toast: true,
		width: 200,
		type:"error",
		title: "Incorrect Login",
		showConfirmButton: false,
		timer: 3000,
		timerProgressBar: true,
      }).then(function(){
        window.location.href = "index.php?success";
      });
    });
      </script>';
    }
  }
}
?>