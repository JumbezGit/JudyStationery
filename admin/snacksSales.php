<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <!-- button section -->
    <div class="row">
      <div class="col-md-2 mb-3">
        <a href="snacks.php"><button class="btn btn-outline-secondary my-input shadow-sm w-100">
            Snacks</button></a>
      </div>
      <div class="col-md-2 mb-3">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm w-100 ">
            Sales</button></a>
      </div>
      <div class="col-md-2 mb-3">
        <a href="SnacksAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-swatchbook"> </i>
      SNACKS
    </h6>
    <!-- search section -->
    <form method="POST" action="">
      <div class="my-bg4 shadow-sm p-3 my-input mb-3">
        <div class="row">
          <div class="col-md-3 mb-2">
            <input type="text" class="form-control shadow-sm my-input" name="sales" id="datepicker"
              placeholder="Search Sales" required="">
          </div>
          <div class="col-md-3">
            <button class='btn btn-secondary' type='submit' name='submit'><i class="fas fa-search"></i> Search</button>
          </div>
        </div>
      </div>
    </form>
    <!-- search_query section-->
    <?php
    if (isset($_POST["submit"])) {
      $sales = $_POST['sales'];
      //     
      $sql = "SELECT * FROM tbl_snacks_sales WHERE Calender  = '$sales'";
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
        <!-- snacks_sales table section -->
        <div class="table-responsive my-bg4 shadow-sm p-2 my-input mb-3">
          <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
            <thead>
              <tr class="my-bg2 w-100 text-uppercase">
                <td class='fw-light'>SN</td>
                <td class='fw-light'>Name</td>
                <td class='fw-light'>Price</td>
                <td class='fw-light'>Quantity</td>
                <td class='fw-light'>Income</td>
                <td class='fw-light'>Date</td>
                <?php
                $sql9 = "SELECT * FROM tbl_snacks_balances WHERE Bday  = '$sales'";
                $result9 = mysqli_query($conn, $sql9);
                $row9 = mysqli_fetch_assoc($result9);
                if ($row9 > 1) {
                } else {
                  echo '<th class="fw-light text-center">DELETE</th>';
                } ?>
              </tr>
            </thead>
            <tbody>
              <?php
              $sn = 1;
              do {
                $Snacks = $row['Snacks'];
                $income = $row['income'];
                $Price = $row['Price'];
                $Quantity = $row['Num'];
                $id = $row['Sid'];
                $Calender = $row['Calender'];
                $Pnew = date("dd/mm/YY", strtotime($Calender));
                $sql2 = "SELECT * FROM tbl_users WHERE id  = '$id'";
                $result2 = mysqli_query($conn, $sql2);
                $row2 = mysqli_fetch_assoc($result2);
                do {
                  $Fname = $row2['Fname'];
                  echo '<tr>';
                  echo '<td>' . $sn . '</td>';
                  echo '<td>' . $Snacks . '</td>';
                  echo '<td>' . $Price . '</td>';
                  echo '<td>' . $Quantity . '</td>';
                  echo '<td>' . Number_format($income) . '/=</td>';
                  echo '<td>' . $Calender . '</td>';

                  $sql6 = "SELECT * FROM tbl_snacks_balances WHERE Bday  = '$sales'";
                  $result6 = mysqli_query($conn, $sql6);
                  $row6 = mysqli_fetch_assoc($result6);
                  if ($row6 > 1) {
                  } else {
                    echo "<td class='text-center'><a href='snacksDelete.php?id=" . $row['Sid'] . "' class='text-danger'><i class='fas fa-trash'></i></a></td>";
                    echo '</tr>';
                  }
                  $sn++;
                  $sn2 = ($sn) - 1;
                  $row2 = mysqli_fetch_assoc($result2);
                  $row = mysqli_fetch_assoc($result);
                } while ($row2);
              } while ($row);
              $Pnew = date("d/m/Y");
              $sql3 = "SELECT SUM(income) FROM tbl_snacks_sales WHERE Calender  = '$sales'";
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
        <!-- snacks summary section -->
        <div class="my-bg4 shadow-sm my-input p-2">
          <form method="POST" action="">
            <?php
            $sql1 = "SELECT * FROM tbl_snacks_sales where Calender  = '$sales'";
            $result1 = mysqli_query($conn, $sql1);
            ?>
            <div class="row">
              <div class="col-md-2 ">
                <label>Date:</label>
                <input type="text" class="form-control my-input shadow-sm bg-white" value="<?php echo "" . $Pnew . ""; ?>"
                  readonly>
              </div>
              <div class="col-md-2 ">
                <label>Total Sales:</label>
                <input type="text" class="form-control my-input shadow-sm bg-white" value="<?php echo "" . $sn2 . ""; ?>"
                  readonly>
              </div>
              <div class="col-md-2 mb-3">
                <label>Total Income:</label>
                <input type="text" class="form-control my-input shadow-sm bg-white"
                  value="<?php echo "Tsh. " . number_format($total3) . "/=" ?>" readonly>
              </div>
              <input type="hidden" name="Bamount" class="form-control" value="<?php echo "" . $total3 . ""; ?>">
              <input type="hidden" name="Bday" class="form-control" value="<?php echo "" . $sales . ""; ?>">
              <input type="hidden" name="Bquantity" class="form-control"
                value="<?php echo "" . mysqli_num_rows($result1) . "" ?>">
              <?php
              $sql2 = "SELECT * FROM tbl_snacks_balances WHERE Bday  = '$sales'";
              $result2 = mysqli_query($conn, $sql2);
              $row2 = mysqli_fetch_assoc($result2);
              if ($row2 > 1) { ?>
                <div class="col-md-3"><br>
                  <span class="form-control text-center alert-success">
                    Account is already closed <i class="fas fa-lock"></i></span>
                </div>
                <?php
              } else { ?>
                <div class="row">
                  <div class="col-md-3">
                    <button type="submit" name="submit2" class="btn btn-success"><i class="fas fa-lock"></i> Close account</button>
                  </div>
                </div>
              <?php } ?>
            </div>
          </form>
        </div><br>
      </div>
    </div>
    </div>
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

      $sql = "INSERT INTO tbl_snacks_balances (Bday,Bquantity,Bamount,id,Calender)
      VALUES ('$Bday','$Bquantity','$Bamount','$id', '$date')";

      if (mysqli_query($conn, $sql)) {
        echo "<script type='text/javascript'>alert('Hongera! umefanikiwa Kufunga mauzo ya VITAFUNIO');</script>";
        // echo '<script>window.location.href = "snacksSales.php";</script>';
      } else {
        echo "<script type='text/javascript'>alert('Samahani Kunatatizo!');</script>";
        // echo '<script>window.location.href = "snacksSales.php";</script>';
        mysqli_close($conn);
      }
    }
    ?>

<script>
  $('#datepicker').datepicker({
    dateFormat: 'dd/mm/yyyy',
    language: 'en',
    startDate: new Date(),
    enDate: '+1w',
  });
</script>
<?php include 'javascript.php' ?>