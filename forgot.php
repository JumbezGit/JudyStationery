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
    <div class="auth-content ">
        <div class="card-border card shadow-sm" style="background-color: #e9e9e9">
            <div class="card-body p-2">
                <div style="text-align: center;"><img class="my-2 fa-spin" src="Assets/img/logo/judy.ico" alt="Judy-Logo"
                        style="width: 18%"> </div>
                <h5 class="text-center fw-light h5">RESET PASSWORD</h5>
                <form action="" method="POST" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <input type="text" class="form-control my-input shadow-sm" name="ZanId" placeholder="ZanId"
                                required autocomplete="off" maxlength="9" oninput="restrictInput(event)">
                        </div>
                        <div class="col-md-12 mb-3">
                            <input type="Email" class="form-control my-input shadow-sm" name="Email" placeholder="Email"
                                required autocomplete="off">
                        </div>
                        <div class="col-md-8 mb-3">
                            <input type="password" class="form-control my-input shadow-sm" id="new" name="password"
                                placeholder="New password" required autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-control form-switch shadow-sm"
                                style="border: none; border-radius:8px;">
                                <div class="ms-4">
                                    <input class="form-check-input " type="checkbox" onclick="myFunctionNew();"><br>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <input type="password" class="form-control my-input shadow-sm" id="new2" name="Rpassword"
                                placeholder="Repeate password" required autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-control form-switch shadow-sm"
                                style="border: none; border-radius:8px;">
                                <div class="ms-4">
                                    <input class="form-check-input " type="checkbox" onclick="myFunctionNew2();"><br>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="submit" name="reset" class="btn btn-success my-input shadow-sm w-100 ">
                                Save</button>
                        </div>
                        <div class="my-1">
                            <a href="index.php" style="text-decoration: none;"> Login here</a>
                        </div>
                        <div>
                            <p class="text-muted" style="text-align:center;">Copyright &copy; Judy Stationary </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<script src="assets/js/validation.js"></script>
<script src="assets/js/showpwd.js"></script>
</div>
</body>

<?php
include 'Assets/includes/connection.php';
if (isset($_POST['reset'])) {
    $Email = $_POST['Email'];
    $Identity = $_POST['ZanId'];
    $password = $_POST['password'];
    $Rpassword = $_POST['Rpassword'];

    if ((strlen($password) < 5)) {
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
        exit;
    }elseif ((strlen($Identity) < 9)) {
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
            exit;
    } elseif (!($password == $Rpassword)) {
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
        exit;
    }
    $sql = "SELECT * FROM tbl_users WHERE Email = '$Email' and Identity ='$Identity' ";
    $row = mysqli_query($conn, $sql);
    if (mysqli_num_rows($row) > 0) {
        $password = md5($password);
        $sql2 = "UPDATE tbl_users SET Password = '$password' WHERE Email = '$Email' and Identity ='$Identity' ";
        if (mysqli_query($conn, $sql2)) {
            echo '<script type="text/javascript"> 
            $(document).ready(function(){
              swal.fire({
                type:"success",
                text: "Password changed successfully",
                width:400,
                showConfirmButton: false,
                timer: 1500
              }).then(function(){
                window.location.href = "index.php";
              });
            });
            </script>';
            exit;
        }
    } else {
        echo '<script type="text/javascript"> 
        $(document).ready(function(){
          swal.fire({
            type:"error",
            text: "user not found",
            width:400,
            showConfirmButton: false,
            timer: 1500
          })
        });
        </script>';
        exit;
    }
}
?>