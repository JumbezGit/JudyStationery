<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php';
   $date = date('d/m/Y');
   $sqlcheck = "SELECT * FROM tbl_attendance Where Calender = '$date' and id ='$id' ";
   $rs = mysqli_query($conn, $sqlcheck);
   if (mysqli_num_rows($rs) <= 0) {
    echo '<script type="text/javascript"> 
    window.location.href = "attendanceCheck.php";
    </script>';
   }else {
   ?> 
  <div class="container">
<div class="row">
<div class="col-md-12 text-end mb-3">
        <?php 
        $notification = 5;
        if ($notification >= 1) {
        echo '<a href="comments.php">
        <span class="text-danger"><i class="fas fa-bell"></i> Message [1] </span></a>';
        }else {
        echo '<span class="text-secondary"><i class="fas fa-bell-slash"></i> Message ( 0 )</span></a>';
        }
        $date = date('d/m/Y');
        ?>
      </div>
</div>
    <div class="row" style="border-radius: 0;">
      <div class="col-xl-3 col-md-6">
        <div class="mb-3">
          <div class="card p-3 my-bg2 orange my-input">
            <div class="row align-items-center">
              <div class="col">
                <div>STATIONERIES</div>
                <div class="h5 text-center text-white fw-light fw-light">
                  <?php
                  $id = $_SESSION['id2'];
                  $sql = "SELECT SUM(income) FROM tbl_stationary_sales WHERE Calender = '$date' AND id ='$id' ";
                  $query = mysqli_query($conn, $sql);
                  $res = mysqli_fetch_assoc($query);
                  do {
                    $total1 = $res['SUM(income)'];
                    $res = mysqli_fetch_assoc($query);
                  } while ($res);
                  echo "Tsh. " . number_format($total1) . "/=";
                  ?>
                </div>
              </div>
              <div class="col-auto"><i class="fas fa-swatchbook fa-2x"></i></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class=" mb-3">
          <div class="card p-3 rounded-6 my-bg2 my-input">
            <div class="row align-items-center">
              <div class="col">
                <div>LIBRARY</div>
                <div class="h5 text-center text-white fw-light">
                  <?php
                  $id = $_SESSION['id2'];
                  $sql = "SELECT SUM(Income) FROM tbl_library_sales WHERE Calender = '$date'  AND id ='$id' ";
                  $query = mysqli_query($conn, $sql);
                  $res = mysqli_fetch_assoc($query);
                  do {
                    $total2 = $res['SUM(Income)'];
                    $res = mysqli_fetch_assoc($query);
                  } while ($res);
                  echo "Tsh. " . number_format($total2) . "/=";
                  ?>
                </div>
              </div>
              <div class="col-auto"> <i class="fas fa-film fa-2x"></i> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class=" mb-3">
          <div class="card p-3 rounded-6 my-bg2 my-input">
            <div class="row align-items-center">
              <div class="col">
                <div>SNACKS</div>
                <div class="h5 text-center text-white fw-light">
                  <?php
                  $sql = "SELECT SUM(Income) FROM tbl_snacks_sales WHERE Calender = '$date'  AND id ='$id' ";
                  $query = mysqli_query($conn, $sql);
                  $res = mysqli_fetch_assoc($query);
                  do {
                    $total3 = $res['SUM(Income)'];
                    $res = mysqli_fetch_assoc($query);
                  } while ($res);
                  echo "Tsh. " . number_format($total3) . "/=";
                  ?>
                </div>
              </div>
              <div class="col-auto"> <i class="fas fa-cookie-bite fa-2x"></i> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class=" mb-3">
          <div class="card p-3 rounded-6 my-bg2 my-input">
            <div class="row align-items-center">
              <div class="col">
                <div>SERVICES</div>
                <div class="h5 text-center text-white fw-light">
                  <?php
                  $id = $_SESSION['id2'];
                  $sql = "SELECT SUM(income) FROM tbl_services_sales WHERE Calender = '$date' AND id ='$id' ";
                  $query = mysqli_query($conn, $sql);
                  $res = mysqli_fetch_assoc($query);
                  do {
                    $total4 = $res['SUM(income)'];
                    $res = mysqli_fetch_assoc($query);
                  } while ($res);
                  echo "Tsh. " . number_format($total4) . "/=";
                  ?>
                </div>
              </div>
              <div class="col-auto"> <i class="fas fa-wrench fa-2x"></i> </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3 mb-3">
        <?php $income = ($total1 + $total2 + $total3 + $total4); ?>
        <span><i class="fas fa-donate"></i> Total income: Tsh.
          <?php echo number_format($income) ?>/=
        </span>
      </div>
      <div class="col-md-3 mb-3">
             <span><i class="fas fa-clock"></i>Today attendance: .
          <div id="demo"></div>
        </span>
      </div>
      <div class="col-md-3 mb-3">
        <?php $income = ($total1 + $total2 + $total3 + $total4); ?>
        <span><i class="fas fa-donate"></i> Total income: Tsh.
          <?php echo number_format($income) ?>/=
        </span>
      </div>
      <div class="col-md-3 mb-3">
        <?php $income = ($total1 + $total2 + $total3 + $total4); ?>
        <span><i class="fas fa-donate"></i> Total income: Tsh.
          <?php echo number_format($income) ?>/=
        </span>
      </div>
    </div>
  </div>
  <?php } ?>
  <?php include 'javascript.php';
   ?>