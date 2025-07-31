<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100">
            Stationeries</button></a>
      </div>
      <div class="col-md-2">
        <a href="stationerySales.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Sales</button></a>
      </div>
      <div class="col-md-2">
        <a href="stationeryAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-swatchbook"> </i>
      STATIONERY
    </h6>
    <?php
    $sql2 = "SELECT * FROM tbl_Stationary";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);
    if ($row2 >= 1) {
      ?>
      <div class="table-responsive my-bg4 shadow-sm p-2 my-input">
        <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
          <thead>
            <tr class="my-bg2 text-uppercase ">
              <th class="fw-light">S.n</th>
              <th class="fw-light">Name</th>
              <th class="fw-light">Brand</th>
              <th class="fw-light text-center">Quantities</th>
              <th class="fw-light text-center">Selling Price</th>
              <th class="fw-light text-center">Total Gain</th>
              <th class="fw-light text-center">More...</th>
            </tr>
          </thead>
          <tbody class="text-muted table-responsive">
            <?php
            $sql = "SELECT * FROM tbl_Stationary";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            $sn = 1;
            do {
              $Iterm_id = $row['Iterm_id'];
              $Name = $row['Name'];
              $Brand = $row['Brand'];
              $Quantity = $row['Quantity'];
              $wholesale = $row['wholesale'];
              $Selling_price = $row['Selling_price'];
              $Net_selling_price = $row['Net_selling_price'];
              $Gain_Loss = $row['Gain_Loss'];
              $Iterm_profit = $row['Iterm_profit'];
              $Total_profit = $row['Total_profit'];
              $Stock = $row['Stock'];
              $Batch = $row['Batch'];
              $Calender = $row['Calender'];
              echo '<tr>';
              echo '<td class="text-center">' . $sn . '</td>';
              echo '<td class="text-start">' . $Name . '</td>';
              echo '<td class="text-start">' . $Brand . '</td>';
              echo '<td class="text-center">' . $Quantity . '</td>';
              echo '<td class="text-center">' . Number_format($Net_selling_price) . '</td>';
              echo '<td class="text-center">' . Number_format($Total_profit) . '</td>';
              echo "<td class = 'text-center '><a href='StationeryUpdate.php?id=" . $row['Iterm_id'] . "' class='btn'><i class='fas fa-th-list'></i> </a></td>";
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
      echo '
      <div class="row p-3">
      <div class="col-md-12 mb-3">
      <div class="text-center h5" role="alert">
      <img class="brand" src="../Assets/img/icons/waiting.gif" alt="Judy-Logo" style="width: 70px;">
      </div>
      </div>
      <div class="col-md-12 text-center">
      <span class="fw-light h5">No records found</span></div>
      </div>
      </div>';
    }
    ?>
  </div>
  <?php include 'javascript.php' ?>