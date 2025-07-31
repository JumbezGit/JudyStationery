<header class="mb-2 my-bg2">
  <div class="container-fluid d-grid gap-3 align-items-center" style="grid-template-columns: 1fr 2fr;">
    <div>
      <!-- <div>
        <button type="button" onclick="openNav()" class="btn btn-warning default-warning-menu"><i
            class="fas fa-bars"></i><span></span></button>
      </div> --><i class="fas fa-clock"></i>
    <span id="demo"></span>
    </div>
    <?php
    $id = $_SESSION['id2'];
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
            <?php echo $_SESSION['Uname2']; ?>
          </span></a>
        <a class="hove" href="Logout.php">
          <!-- <ul class="dropdown-menu dropdown-menu-right text-center text-small p-1">
            <i class="fas fa-power-off text-danger" style="font-size: 100%;"></i> Sign out
            <i class="fas fa-power-off text-danger" style="font-size: 100%;"></i> Sett
          </ul> -->

          <ul class="dropdown-menu dropdown-menu-right rounded-0 shadow border-0 p-1" aria-labelledby="dropdownUser1" style="">
            <li><a class="dropdown-item" href="menu.php"><i class="fas fa-cog"> </i> Settings</a></li>
            <li><a class="dropdown-item" href="Logout.php"><i class="fas fa-sign-out"> </i> Sign out</a></li>
          </ul>
        </a>
      </div>
    </div>
  </div>
</header>
<div class="container">
  <div class="text-center">
  <span class="h4 ">JUDY STATIONERY MANAGEMENT SYSTEM</span>
  </div>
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