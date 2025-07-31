<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row text-end p-2">
    <?php 
        $notification = 0;
        if ($notification >= 1) {
        echo '<a href="comments.php">
        <span class="text-primary"><i class="fas fa-bell"></i> Notifications ( 0 )</span></a>';
        }else {
        echo '<span class="text-secondary"><i class="fas fa-bell-slash"></i> Notifications ( 0 )</span></a>';
        }
        $date = date('d/m/Y');
        ?>
    </div>
    <div class="row p-2">
      <div class="col-xl-3 col-md-6 mb-2">
        <div class="card-body my-input text-white bg-primary" style="cursor: pointer;">
          <div class="row align-items-center">
            <div class="col">
              <div class="">STATIONERY</div>
              <div class="text-center">
                <?php
                
                $sql = "SELECT SUM(income) FROM tbl_Stationary_Sales WHERE Calender = '$date'";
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
            <div class="col-auto"><i class="fas fa-swatchbook fa-2x"></i> </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-2">
        <div class="card-body my-input text-white bg-success" style="cursor: pointer;">
          <div class="row align-items-center">
            <div class="col">
              <div class="">LIBRARY</div>
              <div class="text-center">
                <?php
                $sql = "SELECT SUM(Income) FROM tbl_Library_Sales WHERE Calender = '$date'";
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
            <div class="col-auto"> <i class=" fas fa-film fa-2x "></i> </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-2">
        <div class="card-body my-input text-dark bg-warning" style="cursor: pointer;">
          <div class="row align-items-center">
            <div class="col mr-2">
              <div class="">SNACKS</div>
              <div class="text-center">
                <?php
                $sql = "SELECT SUM(Income) FROM tbl_Snacks_Sales WHERE Calender = '$date'";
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
            <div class="col-auto"> <i class=" fas fa-cookie-bite fa-2x "></i> </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-2">
        <div class="card-body my-input text-white bg-danger" style="cursor: pointer;">
          <div class="row align-items-center">
            <div class="col mr-2">
              <div class="">SERVICES </div>
              <div class="text-center">
                <?php
                $sql = "SELECT SUM(income) FROM tbl_services_sales WHERE Calender = '$date'";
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
            <div class="col-auto"> <i class=" fas fa-wrench fa-2x "></i> </div>
          </div>
        </div>
      </div>
    </div>
    <div class="my-input">
      <div class="row p-2">
        <div class="col-md-6">
          <div class="col-md-12 my-bg4 shadow-sm my-input p-3 mb-3" style="cursor: pointer;">
            <div class="">
              <canvas id="myChart1"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="col-md-12 my-bg4 shadow-sm my-input p-3 mb-3" style="cursor: pointer;">
            <div class="">
              <canvas id="myChart2"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      $('#datepicker').datepicker({
        dateFormat: 'dd/mm/yyyy',
        language: 'en',
        startDate: new Date(),
        enDate: '+1w',
      });
    </script>
  </div>
  <script src="../assets/chart.js/js/Chart.bundle.min.js"></script>
  <?php
  include 'dashCharts.php';
  include 'javascript.php' ?>