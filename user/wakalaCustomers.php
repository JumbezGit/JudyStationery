<?php include 'asside.php' ?>
<div id="body">
    <?php include 'header.php' ?>
    <div class="container">
    <div class="row mb-3">
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100  ">
            Wakala</button></a>
      </div>
      <div class="col-md-2">
        <a href="electricityCustomer.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Electricity </button></a>
      </div>
    </div>
        <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-money-bill">
            </i> WAKALA CUSTOMERS
        </h6>
        <?php
        $sql2 = "SELECT * FROM tbl_wakala_customers";
        $result2 = mysqli_query($conn, $sql2);
        $row2 = mysqli_fetch_assoc($result2);
        if ($row2 >= 1) {
            ?>
            <div class="table-responsive my-bg4 shadow-sm p-2 my-input">
                <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
                    <thead>
                        <tr class="my-bg2 text-uppercase">
                            <th class="fw-light">S/N</th>
                            <th class="fw-light">First Name</th>
                            <th class="fw-light">Last Name</th>
                            <th class="fw-light">Network</th>
                            <th class="fw-light">Phone Number</th>
                        </tr>
                    </thead>
                    <tbody class="text-secondary text-uppercase table-responsive">
                        <?php
                        $sql = "SELECT * FROM tbl_wakala_customers";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $sn = 1;
                        do {
                            $custFname = $row['custFname'];
                            $custLname = $row['custLname'];
                            $custNetwork = $row['custNetwork'];
                            $custPhone = $row['custPhone'];
                            echo '<tr>';
                            echo '<td>' . $sn . '</td>';
                            echo '<td>' . $custFname . '</td>';
                            echo '<td>' . $custLname . '</td>';
                            echo '<td>' . $custNetwork . '</td>';
                            echo '<td>' . $custPhone . '</td>';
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
            echo' <div class="row p-3">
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