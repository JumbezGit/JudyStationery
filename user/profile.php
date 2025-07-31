<?php include 'asside.php' ?>
<div id="body" class="active  ">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row p-2">
      <div class="col-md-2 mb-3">
        <a href="menu.php">
          <li class="link  w-100 "> <i class="fas fa-list"></i> Menu</li>
        </a>
      </div>
    </div>
    <div class="main-body">
      <?php
      $id = $_SESSION['id2'];
      $sql = "SELECT * FROM tbl_users WHERE id = '$id';";
      $result = mysqli_query($conn, $sql);
      $row = mysqli_fetch_assoc($result);
      $Fname = $row['Fname'];
      $Mname = $row['Mname'];
      $Lname = $row['Lname'];
      $Uname = $row['Uname'];
      $Email = $row['Email'];
      $Phone = $row['Phone'];
      $Gender = $row['Gender'];
      $Dob = $row['Dob'];
      $Mstatus = $row['Mstatus'];
      $Address = $row['Address'];
      $Identity = $row['Identity'];
      $Image = $row['Image'];
      ?>
      <div class="row">
        <div class="col-md-4 mb-3">
          <div class=" my-input my-bg4 shadow-sm">
            <div class="card-body">
              <div class="d-flex flex-column align-items-center text-center"> <img class="my-input"
                  src="../Assets/img/profiles/<?php echo $Image ?>" alt="Passport Size"
                  style="width: 115px; height: 151px; ">
                <div class="mt-3">
                  <h6 class="text-uppercase">
                    <?php echo "$Fname ", " $Mname", " $Lname"; ?>
                  </h6>
                  <p class="text-secondary mb-1">Judy Stationery Staff</p>
                  <p class="text-muted mb-1 font-size-sm">Kinuni</p>
                  <p class="text-muted mb-1font-size-sm">Zanzibar, Tanzania</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-8">
          <div class="my-bg4 mb-3 my-input shadow-sm">

                <?php
                $sql = "SELECT * FROM tbl_users  where  id = '$id' and status  = 'Confirmed'";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                if ($row <= 0) {
                  ?>
                  <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-4 mb-3">
                        <label>First Name:</label>
                        <input type="text" class="form-control my-input shadow-sm " value='<?php echo "$Fname"; ?>'
                          name="Fname" placeholder="Empty" required>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Middle Name:</label>
                        <input type="text" class="form-control my-input shadow-sm " value='<?php echo "$Mname"; ?>'
                          name="Mname" placeholder="Empty" required>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Last Name:</label>
                        <input type="text" class="form-control my-input shadow-sm " value='<?php echo "$Lname"; ?>'
                          name="Lname" placeholder="Empty" required>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Date of Birth:</label>
                        <input type="text" class="form-control my-input shadow-sm" placeholder="Empty"
                          oninput="restrictInput(event)" maxlength="10" value='<?php if ($Dob == '0000-00-00') {
                            echo "";
                          } else {
                            echo "$Dob";
                          } ?>' name="Dob" id="datepicker" required>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Gender:</label>
                        <select name="Gender" class="form-control shadow-sm my-input" required="">
                          <?php
                          if ($Gender == 'Male') {
                            echo '<option value="' . $Gender . '" selected class="my-input"> ' . $Gender . ' ';
                            echo '<option value="Female">Female</option>';
                          } else {
                            echo '<option value="' . $Gender . '" selected > ' . $Gender . ' ';
                            echo '<option value="Male">Male</option>';
                          }
                          ?>
                        </select>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>User Name:</label>
                        <input type="text" class="form-control my-input shadow-sm" placeholder="Empty" name="Uname"
                          value='<?php echo "$Uname"; ?>'  required="">
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Email:</label>
                        <input type="email" class="form-control my-input shadow-sm" placeholder="Empty" name="Email"
                          value='<?php echo "$Email"; ?>'  required="">
                      </div>
    
                      <div class="col-md-4 mb-3">
                        <label>Address:</label>
                        <input type="text" class="form-control my-input shadow-sm" placeholder="Empty" name="Address"
                          value='<?php echo "$Address"; ?>'  required="">
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Phone:</label>
                        <input type="text" class="form-control my-input shadow-sm " name="Phone" maxlength="10"
                          placeholder="Empty" value='<?php echo "0", "$Phone"; ?>' oninput="restrictInput(event)"
                          required="">
                      </div>
    
                      <div class="col-md-4 mb-3">
                        <label>Zan Identity:</label>
                        <input type="text" class="form-control my-input shadow-sm " maxlength="9" placeholder="Empty"
                          value='<?php echo "$Identity"; ?>' name="Identity" oninput="restrictInput(event)" required=""
                          style="border: none; border-radius:8px;">
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Meritul Status:</label>
                        <select name="Mstatus" id="" class="form-control shadow-sm shadow-sm my-input" required="">
                          <?php
                          if ($Mstatus == 'Single') {
                            echo '<option value="' . $Mstatus . '" selected class="my-input"> ' . $Mstatus . ' ';
                            echo '<option value="Female">Married</option>';
                          } else {
                            echo '<option value="' . $Mstatus . '" selected > ' . $Mstatus . ' ';
                            echo '<option value="Male">Single</option>';
                          }
                          ?>
                        </select>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label class="form-label mb-0 ">Passport Size:</label>
                        <input type="file" class="form-control my-input shadow-sm fw-light " accept="image/jpeg" name="file"
                          required="">
                      </div>
                      <div class="row ">
                        <div class="col-md-4">
                          <input class="btn btn-success my-input fw-light w-100" type="submit" name="submit"
                            value="Confirm">
                        </div>
                      </div>
                    </div>
                    </div>
                </form>
                  <?php           
                }else {
                  echo '
                  <div class="card-body">
                  <div class="row">
                    <div class="col-md-4 mb-3">
                      <label>First Name</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value= '.$Fname.' ?>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label>Middle Name</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Mname.'>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label>Last Name</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Lname.'>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label>Date of Birth</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Dob.'>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label>Gender</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Gender.'>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label>User Name</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Uname.'>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label>Email</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Email.'>
                    </div>
  
                    <div class="col-md-4 mb-3">
                      <label>Address</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Address.'>
                    </div>
                    <div class="col-md-4 mb-3">
                      <label>Phone</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Phone.'>
                    </div>
  
                    <div class="col-md-4 mb-3">
                      <label>Zan Identity</label>
                      <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Identity.'>
                    </div>
                    <div class="col-md-4 mb-3">
                    <label>Meritul Status</label>
                    <input type="text" class="form-control my-input  bg-white" readonly="" value='.$Mstatus.'>
                    </div>
                    <div class="col-md-4 mb-3">
                  </div>
                </div>';
                } 
                ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php
  $id = $_SESSION['id2'];
  if (isset($_POST['submit'])) {
    $Fname = $_POST['Fname'];
    $Mname = $_POST['Mname'];
    $Lname = $_POST['Lname'];
    $Uname = $_POST['Uname'];
    $Email = $_POST['Email'];
    $Phone = $_POST['Phone'];
    $Gender = $_POST['Gender'];
    $Dob = $_POST['Dob'];
    $Mstatus = $_POST['Mstatus'];
    $Address = $_POST['Address'];
    $Identity = $_POST['Identity'];
    $Status = 'Confirmed';


    if ($_FILES['file']['name'] != "") {
      $path = $_FILES['file']['name'];
      $pathto = "../assets/img/profiles/" . $path;
      move_uploaded_file($_FILES['file']['tmp_name'], $pathto)
        or die("Image fail to upload!");
    }
    $sql2 = "UPDATE tbl_users SET 
    Fname = '$Fname', Mname = '$Mname', Lname = '$Lname', Uname = '$Uname', Email = '$Email', Phone = '$Phone',
    Gender = '$Gender', Dob = '$Dob', Mstatus = '$Mstatus', Address = '$Address', Identity = '$Identity',
    Image = '$path', Status = '$Status' WHERE id = '$id'";

    if (mysqli_query($conn, $sql2)) {
      echo "<script type='text/javascript'>alert('Stationary has been updated Successfully!');</script>";
      echo '<script>window.location.href = "profile.php";</script>';
    } else {
      echo "<script type='text/javascript'>alert('Error');</script>";
      echo '<script>window.location.href = "profile.php";</script>';
      exit;
    }
  }
  ?>
  <script>
    $('#datepicker').datepicker({
      dateFormat: 'dd/mm/yyyy',
      language: 'en',
      startDate: new Date(),
      enDate: '+1w',
    });
  </script>
  <?php include 'javascript.php' ?>