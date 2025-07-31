<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">
            Sales</button></a>
      </div>
    </div>
    <div class="my-2">
      <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-film"> </i>
        LIBRARY </h6>
      <!-- search section -->
      <form method="POST" action="">
        <div class="my-bg4 shadow-sm p-3 my-input mb-3">
          <div class="row">
            <div class="col-md-3 mb-2">
              <input type="text" class="form-control shadow-sm my-input" name="sales" id="datepicker"
                placeholder="Search Sales" required="">
            </div>
            <div class="col-md-3">
              <input class='btn btn-secondary' type='submit' name='submit' value='Search'>
            </div>
          </div>
        </div>
      </form>
      <!-- search_query section-->
      <?php
      if (isset($_POST["submit"])) {
        $sales = $_POST['sales'];
        $sql = "SELECT * FROM tbl_library_sales WHERE Calender  = '$sales'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row <= 0) {
          echo '
        <div class="row p-3">
        <div class="col-md-12 mb-3">
        <div class="text-center h5" role="alert">
        <img class="brand" src="../Assets/img/icons/waiting.gif" alt="Judy-Logo" style="width: 70px;">
        </div>
        </div>
        <div class="col-md-12 text-center">
        <span class="fw-light h5">No sales found on ' . $sales . '</span></div>
        </div>
        </div>';
        } else {
          ?>
          <div class="table-responsive my-bg4 p-3 shadow-sm my-input mb-3">
            <table class="table table-borderLESS table-hover table-sm table-striped" id="dataTable" width="100%"
              cellspacing="0">
              <thead class="table-active text-white mybg2">
                <tr class="my-bg2 w-100 text-uppercase">
                  <th>S/N</th>
                  <th class="fw-light text-center">Language</th>
                  <th class="fw-light text-center">Category</th>
                  <th class="fw-light text-center">Content</th>
                  <th class="fw-light text-center">Storage</th>
                  <th class="fw-light text-center">Media</th>
                  <th class="fw-light text-center">Count</th>
                  <th class="fw-light text-center">Income</th>
                  <th class="fw-light text-center">Date</th>
                  <?php
                  $sql9 = "SELECT * FROM tbl_library_balances WHERE Bday  = '$sales'";
                  $result9 = mysqli_query($conn, $sql9);
                  $row9 = mysqli_fetch_assoc($result9);
                  if ($row9 > 1) {
                  } else {
                    echo '<th class="fw-light text-center">Delete</th>';
                  } ?>
                </tr>
              </thead>
              <tbody class="h6 text-secondary">
                <?php
                $sql = "SELECT * FROM tbl_library_sales WHERE Calender  = '$sales'";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                $sn = 1;
                do {
                  $Cid = $row['Lid'];
                  $lang = $row['lang'];
                  $category = $row['category'];
                  $content = $row['content'];
                  $storage = $row['storage'];
                  $media = $row['media'];
                  $Income = $row['Income'];
                  $NewIncome = Number_format($Income);
                  $Num = $row['Num'];
                  $Calender = $row['Calender'];
                  echo '<tr>';
                  echo '<td>' . $sn . '</td>';
                  echo '<td>' . $lang . '</td>';
                  echo '<td>' . $category . '</td>';
                  echo '<td>' . $content . '</td>';
                  echo '<td>' . $storage . '</td>';
                  echo '<td>' . $media . '</td>';
                  echo '<td>' . $Num . '</td>';
                  echo '<td>' . $NewIncome . '</td>';
                  echo '<td>' . $Calender . '</td>';
                  $sql6 = "SELECT * FROM tbl_library_balances WHERE Bday  = '$sales'";
                  $result6 = mysqli_query($conn, $sql6);
                  $row6 = mysqli_fetch_assoc($result6);
                  if ($row6 > 1) {
                  } else {
                    echo "<td class='text-center'><a href='libraryDelete.php?id=" . $row['Lid'] . "' class='text-danger'><i class='fas fa-trash'></i></a></td>";
                    echo '</tr>';
                  }
                  $sn++;
                  $sn2 = $sn - 1;
                  $row = mysqli_fetch_assoc($result);
                } while ($row);
                $sql3 = "SELECT SUM(income) FROM tbl_library_sales WHERE Calender  = '$sales'";
                $result3 = mysqli_query($conn, $sql3);
                $row3 = mysqli_fetch_assoc($result3);
                do {
                  $total3 = $row3['SUM(income)'];
                  $row3 = mysqli_fetch_assoc($result3);
                } while ($row3);
                ?>
              </tbody>
            </table>
          </div>
          <!-- stationery summary section -->
          <div class="my-bg4 shadow-sm my-input p-2">
            <form method="POST" action="">
              <?php
              $sql1 = "SELECT * FROM tbl_library_sales where Calender  = '$sales'";
              $result1 = mysqli_query($conn, $sql1);
              ?>
              <div class="row">
                <div class="col-md-2">
                  <label>Date:</label>
                  <input type="text" class="form-control my-input shadow-sm bg-white"
                    value="<?php echo "" . $Calender . ""; ?>" readonly>
                </div>
                <div class="col-md-2">
                  <label>Total Sales:</label>
                  <input type="text" class="form-control my-input shadow-sm bg-white" value="<?php echo "" . $sn2 . ""; ?>"
                    readonly>
                </div>
                <div class="col-md-2">
                  <label>Total Income:</label>
                  <input type="text" class="form-control my-input shadow-sm bg-white"
                    value="<?php echo "Tsh. " . number_format($total3) . "/=" ?>" readonly>
                </div>
                <input type="hidden" name="Bamount" value="<?php echo "" . $total3 . ""; ?>">
                <input type="hidden" name="Bday" value="<?php echo "" . $sales . ""; ?>">
                <input type="hidden" name="Bquantity" value="<?php echo "" . mysqli_num_rows($result1) . "" ?>">
                <?php
                $sql2 = "SELECT * FROM tbl_library_balances WHERE Bday  = '$sales'";
                $result2 = mysqli_query($conn, $sql2);
                $row2 = mysqli_fetch_assoc($result2);
                if ($row2 > 1) { ?>
                  <div class="col-md-3"><br>
                    <span class="form-control text-center alert-success " style="border-radius: 8px;">
                      Account is already closed <i class="fas fa-check"></i></span>
                  </div>
                  <?php

                } else { ?>
                  <div class="col-md-2">
                    <br>
                    <input type="submit" name="submit2" class="btn btn-success fw-light my-input" value="Close account">
                  </div>
                </div>
              <?php } ?>
            </form>
          </div>

          <?php
        }
      }
      if (isset($_POST['submit2'])) {
        $date = date('d/m/Y');
        $Bday = $_POST['Bday'];
        $id = $_SESSION['id1'];
        $Bquantity = $_POST['Bquantity'];
        $Bamount = $_POST['Bamount'];

        $sql = "INSERT INTO tbl_library_balances (Bday,Bquantity,Bamount,id,Calender)
                VALUES ('$Bday','$Bquantity','$Bamount','$id','$date')";

        if (mysqli_query($conn, $sql)) {
          echo '<script type="text/javascript"> 
          $(document).ready(function(){
            swal.fire({
              type:"success",
              width: 400,
              text: "Account closed succsessfuly",
              showConfirmButton: false,
              timerProgressBar: true,
              timer: 2000,
            });
          });
          </script>';
        } else {
          echo '<script type="text/javascript"> 
          $(document).ready(function(){
            swal.fire({
              type:"error",
              width: 400,
              text: "Something wrong",
              showConfirmButton: false,
              timerProgressBar: true,
              timer: 1500,
            });
          });
          </script>';
          mysqli_close($conn);
        }
      }
      ?>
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
  <?php include 'javascript.php' ?>