<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100  ">
            Services</button></a>
      </div>
      <div class="col-md-2">
        <a href="serviceSales.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Sales</button></a>
      </div>
      <div class="col-md-2">
        <a href="serviceAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-wrench"> </i>
      SERVICES
    </h6>
    <div class="table-responsive my-bg4 p-2 my-input shadow-sm">
    <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
      <thead>
            <tr  class="my-bg2 text-uppercase text-center">
              <th class="fw-light">S/N</th>
              <th class="fw-light">Services</th>
              <th class="fw-light">Price</th>
              <th class="fw-light">Date</th>
              <th class="fw-light text-center">More...</th>
            </tr>
          </thead>
          <tbody class="text-secondary text-uppercase">
            <?php
            $sql2 = "SELECT * FROM tbl_services";
            $result2 = mysqli_query($conn, $sql2);
            $row2 = mysqli_fetch_assoc($result2);
            if ($row2 <= 0) {
              // echo"<span style='color: red;'>Alert</span>";
            } else {
              $sql = "SELECT * FROM tbl_services";
              $result = mysqli_query($conn, $sql);
              $row = mysqli_fetch_assoc($result);
              $sn = 1;
              do {
                $seName = $row['seName'];
                $sePrice = $row['sePrice'];
                $Calender = $row['Calender'];
                echo '<tr>';
                echo '<td>' . $sn . '</td>';
                echo '<td>' . $seName . '</td>';
                echo '<td>' . $sePrice . '</td>';
                echo '<td>' . $Calender . '</td>';
                echo "<td class='text-center'><a href='servicesUpdate.php?id=" . $row['seId'] . "'><i class='fas fa-th-list'></i></a></td>";
                echo '</tr>';

                $sn++;
                $row = mysqli_fetch_assoc($result);

              } while ($row);
            }
            ?>
          </tbody>
      </div>
      </table>
    </div>
  </div>
</div>

<?php include 'javascript.php' ?>