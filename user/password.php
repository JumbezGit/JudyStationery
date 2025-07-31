<?php include 'asside.php' ?>
<div id="body" class="active">
  <?php
  include 'header.php';
  ?>
  <div class="container">
    <div class="">
      <div class="row p-2">
        <div class="col-md-2 mb-3">
          <a href="menu.php">
            <li class="link  w-100 "> <i class="fas fa-list"></i> Menu</li>
          </a>
        </div>
        
      </div>
    </div>
    <div class="col-md-6 my-input shadow-sm my-bg4">
    <div class="">
      <form method="POST" action="" class="needs-validation" novalidate>
        <div class="card-body ">
          <div class="col-md-12 mb-3 text-center">
          <a href="#">
            <li class="link  w-100 my-active "> <i class="fas fa-lock"></i> Change passwords</li>
          </a>
        </div>
          <div class="row">
            <div class="col-md-7 mb-3">
              <label class="form-label">Old Password:</label>
              <input class="form-control my-input shadow-sm" id="old" type="password" name="opword" required>
            </div>
            <div class="col-md-2 mb-3">
              <label class="form-label">Show:</label>
              <div class="form-check form-control form-switch shadow-sm" style="border: none; border-radius:8px;">
                <div class="ms-3">
                  <input class="form-check-input " type="checkbox" onclick="myFunctionOld();">
                  <br>
                </div>
              </div>
            </div>
            <div class="col-md-7 mb-2">
              <label class="form-label">New Password:</label>
              <input class="form-control my-input shadow-sm " id="new" type="password" name="pword" required>
            </div>
            <div class="col-md-2 mb-2">
              <label class="form-label">Show:</label>
              <div class="form-check form-control form-switch shadow-sm" style="border: none; border-radius:8px;">
                <div class="ms-3">
                  <input class="form-check-input " type="checkbox" onclick="myFunctionNew();">
                  <br>
                </div>
              </div>
            </div>
            <div class="col-md-7 mb-3">
              <label class="form-label">Confirm Password:</label>
              <input class="form-control my-input shadow-sm" id="new2" type="password" name="cpword" required>
            </div>
            <div class="col-md-2 mb-3">
              <label class="form-label">Show:</label>
              <div class="form-check form-control form-switch shadow-sm" style="border: none; border-radius:8px;">
                <div class="ms-3">
                  <input class="form-check-input " type="checkbox" onclick="myFunctionNew2();">
                  <br>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <button type="submit" name="reset" class="btn btn-success fw-light"
                style="border: none; border-radius:8px;"> Change</button>
            </div>
            <div>
      </form>
    </div>
  </div>

    <?php
    $id = $_SESSION['id2'];
    if (isset($_POST["reset"])) {
      $opword = $_POST["opword"];
      $pword = $_POST['pword'];
      $cpword = $_POST['cpword'];
      $check = md5($opword);
      $query = "SELECT * FROM tbl_users WHERE id = '$id' and Password = '$check' ";
      $res = mysqli_query($conn, $query);
      if (mysqli_num_rows($res) == 1) {
        if ($pword != $cpword) {
          echo '<script type="text/javascript"> 
      $(document).ready(function(){
        swal.fire({
          type:"warning",
          text: " Passwords does not match. ",
          width:400,
          showConfirmButton: false,
          timer: 1500
        }).then(function(){
          window.location.href = "password.php";
        });
      });
      </script>';
        } else {
          if ((strlen($pword) < 5) || (strlen($cpword) < 5)) {
            echo '<script type="text/javascript"> 
        $(document).ready(function(){
          swal.fire({
            type:"warning",
            text: " Password is too short ",
            width:400,
            showConfirmButton: false,
            timer: 1500
          })
        });
        </script>';
          } elseif (!($pword == '') || !($cpword == '')) {
            $pword = md5($pword);
            $sql = "UPDATE tbl_users SET Password ='$pword' WHERE id = '$id'";
            if (mysqli_query($conn, $sql)) {
              echo '<script type="text/javascript"> 
          $(document).ready(function(){
            swal.fire({
              type:"success",
              text: " Password has been changed successfully. New password will be effective upon new login. ",
              width:400,
              showConfirmButton: false,
              timer: 2000
            }).then(function(){
              window.location.href = "password.php";
            });
          });
          </script>';
              mysqli_close($conn);
              exit;
            }

          }
        }
      } else {
        echo '<script type="text/javascript"> 
          $(document).ready(function(){
            swal.fire({
              type:"warning",
              text: "Incorrect old password.",
              width:400,
              showConfirmButton: false,
              timer: 1500
            })
          });
          </script>';
      }
    }
    ?>
  </div>
</div>

<?php include 'javascript.php' ?>