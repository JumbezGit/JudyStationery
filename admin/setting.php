<?php include'navigation.php' ?>
  <!-- page begin -->
  <div class="container-fluid">
    <h6 class="text-muted text-start"> <i class="text-warning fas fa-cog fa-spin" style=" font-size: 25px;"> </i> | Settings </h6>
  </div>
  <!-- page container -->
  <!-- buttons container -->
  <div class="container my-2">
    <div class="row p-2">
      <div class="col-md-2">
        <a href="#"><button class="btn btn-warning form-select w-100 zero fw-light" align="center"> Profile</button></a> 
      </div>
      <div class="col-md-2">
        <a href="change.php"><button class="btn btn-dark w-100 zero fw-light" align="center"> Password</button></a>
      </div>
    </div>
  </div>
  <!-- / buttons -->
  <div class="container">
   <div class="card shadow bg-dark">
    <h6 class="text-white fw-light modal-header zero bg-warning">PROFILE</h6>
    <div class="p-2">
      <div class="main-body"> 
        <!-- /Breadcrumb -->
        <?php 
        $id = $_SESSION['id2'];
        $sql = "SELECT * FROM tbl_users WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $Fname    = $row['Fname'];
        $Mname    = $row['Mname'];
        $Lname    = $row['Lname'];
        $Uname    = $row['Uname'];
        $Email    = $row['Email'];
        $Phone    = $row['Phone'];
        $Gender   = $row['Gender'];
        $Address  = $row['Address'];
        $Identity = $row['Identity'];
        $Image = $row['Image'];
        ?>
        <div class="row gutters-sm p-2">
          <div class="col-md-4 mb-3">
            <div class="card shadow-sm border">
              <div class="card-body">
                <div class="d-flex flex-column align-items-center text-center"> <img class="shadow-sm" src="../Assets/img/profiles/<?php echo $Image ?>" alt="Passport Size" style="width: 115px; height: 151px; ">
                  <div class="mt-3">
                    <h6 class="text-uppercase text-warning"><?php echo "$Fname "," $Mname"," $Lname"; ?></h6>
                    <p class="text-secondary mb-1">Judy Stationary Worker</p>
                    <p class="text-muted mb-1 font-size-sm">At, Fuoni, Migombani</p>
                    <p class="text-muted mb-1font-size-sm">Zanzibar, Tanzania</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-8">
            <div class="card mb-3 shadow-sm border">
              <div class="card-body">
                <!-- row 1 -->
                <div class="row mb-3">
                  <div class="col-md-3 mb-0">
                    <h6 class="mb-0"><i class='fas fa-user text-start'></i>Full Name:</h6>
                  </div>
                  <div class="col-md-3 text-secondary text-uppercase mb-2"> 
                    <?php echo "$Fname "," $Mname ", " $Lname" ; ?> </div>
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fa fa-calendar-Alt'></i>
                      Date of Birth:</h6>
                    </div>
                    <div class="col-sm-3 text-secondary text-uppercase"> <?php  ?>XX/XX/XXXX</div>
                  </div>

                  <!-- row 2 -->
                  <div class="row mb-3">
                    <div class="col-md-3 mb-0">
                      <h6 class="mb-0"><i class='fas fa-envelope'></i> Email:</h6>
                    </div>
                    <div class="col-md-3 text-secondary mb-2"> <?php echo "$Email"; ?></div>
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fas fa-graduation-cap'></i> Education:</h6>
                    </div>
                    <div class="col-md-3 text-secondary text-uppercase"> Empty </div>
                  </div>

                  <!-- row 3 -->
                  <div class="row mb-3">
                    <div class="col-md-3 mb-0">
                      <h6 class="mb-0"><i class='fas fa-venus-mars'></i> Gender:</h6>
                    </div>
                    <div class="col-md-3 text-secondary mb-2"> <?php echo "$Gender"; ?></div>
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fa fa-restroom'></i> Meritul Status:</h6>
                    </div>
                    <div class="col-md-3 text-secondary text-uppercase"> Empty </div>
                  </div>
                  <!-- row 4 -->
                  <div class="row mb-4">
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fa fa-phone'></i> Phone:</h6>
                    </div>
                    <div class="col-md-3 text-secondary mb-2"><?php echo "$Phone"; ?></div>
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fa fa-brain'></i> Skills:</h6>
                    </div>
                    <div class="col-md-3 text-secondary text-uppercase"> Empty </div>
                  </div>
                  <!-- row 5 -->
                  <div class="row mb-3">
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fas fa-home'></i> Address:</h6>
                    </div>
                    <div class="col-md-3 text-secondary text-uppercase"> <?php echo "$Address"; ?> </div>
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fab fa-zhihu'></i> Language:</h6>
                    </div>
                    <div class="col-sm-3 text-secondary text-uppercase"> Empty </div>
                  </div>
                  <!-- row 6 -->
                  <div class="row mb-4">
                    <div class="col-md-3">
                      <h6 class="mb-0"><i class='fas fa-map-marked-alt'></i> Country:</h6>
                    </div>
                    <div class="col-md-3 text-secondary text-uppercase"> <?php echo "$Address"; ?> </div>
                    <div class="row my-2">
                      <div class="col-md-4"> <a class="btn btn-primary w-50 zero" target="__blank" href="setting.php">Edit</a> </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php
        $id = $_SESSION[ 'id2' ];
        if ( isset( $_POST[ 'submit' ] ) ) {
          $Section = $_POST[ 'Section' ];
          $Comment = $_POST[ 'Comment' ];
          $sql = "INSERT INTO Comments (Section,Comment,Calender,id)
          VALUES ('$Section','$Comment',CURDATE(),'$id')";
          if ( mysqli_query( $conn, $sql ) ) {
            echo "<script type='text/javascript'>alert('Library Completed succsessfuly!.');</script>";
            echo '<script>window.location.href = "Comments.php";</script>';
          } else {
            echo "<script type='text/javascript'>alert('Sorry Sold incompleted');</script>";
            echo '<script>window.location.href = "Comments.php";</script>';
          }
          mysqli_close( $conn );
        }
        ?>
        <?php include 'js.php'?>