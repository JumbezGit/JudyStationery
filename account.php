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
      <div class="card-border card shadow-sm" style="background-color: #e9e9e9">
        <div class="p-2">
          <div style="text-align: center;"><img class="my-2 fa-spin" src="Assets/img/logo/judy.ico" alt="Judy-Logo"
              style="width: 18%"> </div>
          <h5 class="text-center fw-light">REGISTER</h5>
          <form method="POST" class="needs-validation" novalidate>
            <div class="row">
              <div class="col-md-6 mb-2">
                <input type="text" class="form-control shadow-sm" placeholder="Fist Name" name="Fname" required
                  style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-6 mb-2">
                <input type="text" class="form-control shadow-sm " placeholder="Middle Name" name="Mname" required
                  style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-6 mb-2">
                <input type="text" class="form-control shadow-sm " name="Lname" placeholder="Last Name" required
                  style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-6 mb-2">
                <input type="text" class="form-control shadow-sm " placeholder="Username" name="Uname" required
                  style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-6 mb-2">
                <input type="text" class="form-control shadow-sm " placeholder="Address" name="Address" required
                  style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-6 mb-2 ">
                <select name="Gender" id="" class="form-control shadow-sm text-muted" required=""
                  style="border: none; border-radius:8px;">
                  <option value="" selected disabled>Gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
              </div>
              <div class="col-md-6 mb-2">
                <input type="text" class="form-control shadow-sm " name="Phone" maxlength="10" placeholder="Phone"
                  oninput="restrictInput(event)" required style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-6 mb-2">
                <input type="text" class="form-control shadow-sm " maxlength="9" placeholder="Zan ID" name="Identity"
                  oninput="restrictInput(event)" required style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-12 mb-2">
                <input type="email" class="form-control shadow-sm " placeholder="Email" name="Email" required
                  style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-8 mb-2">
                <input type="password" class="form-control shadow-sm " id="myInput0" placeholder="Password" name="Password"
                  required style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-4 mb-2">
                <div class="form-check form-control form-switch shadow-sm" style="border: none; border-radius:8px;">
                  <div class="ms-4">
                    <input class="form-check-input " type="checkbox" onclick="myFunction();"><span class=" text-white">
                      <br>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-md-8 mb-2">
                <input type="password" class="form-control shadow-sm " id="myInput2" placeholder="Repeat password"
                  name="Rpassword" required style="border: none; border-radius:8px;">
              </div>
              <div class="col-md-4 mb-2">
                <div class="form-check form-control form-switch shadow-sm" style="border: none; border-radius:8px;">
                  <div class="ms-4">
                    <input class="form-check-input " type="checkbox" onclick="myFunction2();"><br>
                  </div>
                </div>
              </div>
              <div class="col-md-12 mb-2 ">
                <button type="submit" name="submit" class="btn btn-success w-100 "
                  style="border: none; border-radius:8px;"> Register</button>
              </div>
              <div class="col-md-6 ms-2">
                <a href="index.php" style="text-decoration: none;">Login here</a>
                </a>
              </div>
            </div>
            <p class="text-muted mb-2 text-sm" align="center">Copyright &copy; Judy Stationary Store </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>

<?php
include 'Assets/includes/connection.php';
if (isset($_POST['submit'])) {
  $Fname = $_POST['Fname'];
  $Mname = $_POST['Mname'];
  $Lname = $_POST['Lname'];
  $Uname = $_POST['Uname'];
  $Gender = $_POST['Gender'];
  $Address = $_POST['Address'];
  $Email = $_POST['Email'];
  $Phone = $_POST['Phone'];
  $Identity = $_POST['Identity'];
  $Password = $_POST['Password'];
  $Rpassword = $_POST['Rpassword'];
  $sql1 = "SELECT * FROM tbl_users WHERE Uname = '$Uname'";
  $sql2 = "SELECT * FROM tbl_users WHERE Email = '$Email'";
  $sql3 = "SELECT * FROM tbl_users WHERE Phone = '$Phone'";
  $sql4 = "SELECT * FROM tbl_users WHERE Identity = '$Identity'";
  $row1 = mysqli_query($conn, $sql1);
  $row2 = mysqli_query($conn, $sql2);
  $row3 = mysqli_query($conn, $sql3);
  $row4 = mysqli_query($conn, $sql4);
  if (mysqli_num_rows($row1) > 0) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: "Username exist",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } elseif (mysqli_num_rows($row2) > 0) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: "Email exist",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } elseif (mysqli_num_rows($row3) > 0) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: "Phone number exist",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } elseif ((strlen($Phone) < 10)) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: "Phone number is too short",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } elseif (mysqli_num_rows($row4) > 0) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: "ZanId exist",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } elseif ((strlen($Identity) < 9)) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: " ZanId is too short",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } elseif ((strlen($Password) < 5)) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: " Password is too short",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } elseif (!($Password == $Rpassword)) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        text: "Password does not matched",
        width:400,
        showConfirmButton: false,
        timer: 1500
      })
    });
    </script>';
  } else {
    $Password = md5($Password);
    $sql = "INSERT INTO tbl_users (Fname,Mname,Lname,Uname,Gender,Address,Email,Phone,Identity,Password)
        VALUES ('$Fname','$Mname','$Lname','$Uname','$Gender','$Address','$Email','$Phone','$Identity','$Password')";
    if (mysqli_query($conn, $sql)) {
      echo '<script type="text/javascript"> 
      $(document).ready(function(){
        swal.fire({
          type:"success",
          width: 400,
          text: "Account created succsessfuly",
          showConfirmButton: false,
          timer: 1500
        }).then(function(){
          window.location.href = "index.php";
        });
      });
      </script>';
    } else {
      echo '<script type="text/javascript"> 
      $(document).ready(function(){
        swal.fire({
          type:"error",
          width: 400,
          text: "Error!! Please try again leter",
          showConfirmButton: false,
          timer: 1500
        })
      });
      </script>';
    }
    mysqli_close($conn);
  }
}
?>
<script src="assets/js/validation.js"></script>
<script src="assets/js/showpwd.js"></script>