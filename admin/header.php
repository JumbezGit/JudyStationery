<header class="mb-2 my-bg2">
  <div class="container-fluid d-grid gap-3 align-items-center" style="grid-template-columns: 1fr 2fr;">
    <div class="dropdown">
      <div>
        <!-- <div class="text-warning">JUDY-MS</div> -->
        <button type="button" onclick="openNav()" class="btn btn-warning default-warning-menu"><i
            class="fas fa-bars"></i><span></span></button>
      </div>
    </div>
    <?php
    $id = $_SESSION['id1'];
    include '../Assets/includes/connection.php';
    $sql = "SELECT * FROM tbl_users WHERE id = '$id';";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $Image = $row['Image'];
    ?>
    <div class="d-flex align-items-center">
      <span class="w-100 me-3"></span>
      <div class="flex-shrink-0 dropdown">
        <a href="" class="nav-item nav-link text-white dropdown-toggle fw-light" data-toggle="dropdown">
          <span style="font-size: 155%"> <i class="fas fa-user-circle text-warning"></i> </span>
          <span class="h6 fw-light">
            <?php echo $_SESSION['Uname1']; ?>
          </span></a>
          <a class="" href="Logout.php">
          <ul class="dropdown-menu dropdown-menu-right text-center text-small p-1 my-1 shadow-sm my-input">
            <i class="fas fa-power-off text-danger" style="font-size: 100%;"></i> Sign
              out
          </ul></a>
        </div>
        <ul class="dropdown-menu text-small p-0 my-1 shadow-sm my-input" aria-labelledby="dropdownUser2"
          style="border:none;">
          <li><a class="dropdown-item text-dark fw-light" href="Logout.php"><i class="fas fa-power-off text-danger"
                style="font-size: 100%;"></i> Sign out</a>
              </li>
        </ul>
    </div> 
  </div>
</header>
<div class="container">
  <h4 class="text-center fw-light text-secondary">JUDY STATIONERY STORE MANAGEMENT SYSTEM</h4>
  <div class="row p-0 container">
    <div class="text-end col-md-6">
      <div class="text-secondary h6">
        <div id="demo"></div>
      </div>
    </div>
    <div class="text-end h6 col-md-6 mb-3 text-secondary">
      <i class="fas fa-calendar-alt"></i>
      <?php echo date("d-m-Y") ?>
    </div>
  </div>