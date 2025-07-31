<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="wakala.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100  ">
        Wakala</button></a>
      </div>
      <div class="col-md-2">
        <a href=""><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">
            Customers</button></a>
      </div>
      <div class="col-md-2">
        <a href="wakalaAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-money-bill"> </i>
      WAKALA
    </h6>
    <?php
    $sql2 = "SELECT * FROM tbl_wakala_customers";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);
    if ($row2 >= 1) {
      ?>
      <div class="table-responsive my-bg4 shadow-sm p-3 my-input">
        <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
          <thead>
            <tr class="my-bg2 text-uppercase">
              <th class="fw-light">S/N</th>
              <th class="fw-light">First Name</th>
              <th class="fw-light">Last Name</th>
              <th class="fw-light">Phone</th>
              <th class="fw-light">Network</th>
              <th class="fw-light">Delete</th>
            </tr>
          </thead>
          <tbody class="text-secondary table-responsive">
            <?php
            $sql = "SELECT * FROM tbl_wakala_customers";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            $sn = 1;
            do {
              $custFname = $row['custFname'];
              $custLname = $row['custLname'];
              $custPhone = $row['custPhone'];
              $custNetwork = $row['custNetwork'];
              echo '<tr>';
              echo '<td>' . $sn . '</td>';
              echo '<td class="text-start">' . $custFname . '</td>';
              echo '<td>' . $custLname . '</td>';
              echo '<td>' . $custPhone . '</td>';
              echo '<td>' . $custNetwork . '</td>';
              echo "<td class = 'text-center'><a href='wakalaDelete.php?id=" . $row['custID'] . "' class=''><i class='text-danger fas fa-trash'></i> </a></td>";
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
  </div>
    </div>
  </div>
</div>

<?php include 'javascript.php' ?>