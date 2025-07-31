<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <h6 class="modal-header my-input my-bg fw-light p-2" style="border:none;"><i class="fas fa-money-bill">
      </i> ATTENDANCE
    </h6>
    <div class="row p-2">
      <div class="col-md-2 mb-3">
        <a href="menu.php">
          <li class="link  w-100 "> <i class="fas fa-list"></i> Menu</li>
        </a>
      </div>
      <div class="col-md-2 mb-3">
        <a href="#php">
          <li class="link  w-100 "> <i class="fas fa-history"></i> History</li>
        </a>
      </div>
    </div>

    <?php
    $sql2 = "SELECT * FROM tbl_attendance";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);
    if ($row2 >= 1) {
      ?>
      <div class="table-responsive my-bg4 shadow-sm p-3 my-input">
        <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
          <thead>
            <tr class="my-bg2 text-uppercase">
              <th class="fw-light">S/N</th>
              <th class="fw-light">Date</th>
              <th class="fw-light">Time</th>
              <th class="fw-light">Status</th>
            </tr>
          </thead>
          <tbody class="text-secondary tex-upper table-responsive">
            <?php
            $sql = "SELECT * FROM tbl_attendance";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            $sn = 1;
            do {
              $Calender = $row['Calender'];
              $attendTime = $row['attendTime'];
              $status = $row['Status'];
              $datetime = new DateTime($attendTime);
              $id = $row['id'];
              echo '<tr>';
              echo '<td>' . $sn . '</td>';
              echo '<td>' . $Calender . '</td>';
              echo '<td>' . $datetime->format("h:i:s A") . '</td>';
              echo '<td class="text-center">' . $status . '</td>';
              ?>
              <?php
              echo '</tr>';
              $sn++;
              $row = mysqli_fetch_assoc($result);
            } while ($row);
            ?>
          </tbody>
        </table>
      </div>
      <?php
    } else {
      echo '<div class="alert alert-white mb-3 text-center h5" role="alert">
      <img class="brand" src="../Assets/img/icons/waiting.gif" alt="Judy-Logo" style="width: 5%;">
        </br><span class="fw-light my-2">No record found </span></div>';
    }
    ?>
    <?php include 'javascript.php'?>