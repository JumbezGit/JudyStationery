<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="Stationery.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100  ">
            Stationary</button></a>
      </div>
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">
            Sales</button></a>
      </div>
      <div class="col-md-2">
        <a href="stationeryAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-swatchbook"> </i>
      STATIONERY </h6>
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
      $sql = "SELECT * FROM tbl_Stationary_Sales WHERE Calender  = '$sales'";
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
        <div class="table-responsive my-bg4 shadow-sm p-2 my-input mb-3">
          <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
            <thead>
              <tr class="my-bg2 w-100">
                <th class="fw-light text-center">SN</th>
                <th class="fw-light text-center">NAME</th>
                <th class="fw-light text-center">PRICE</th>
                <th class="fw-light text-center">QUANTITIES</th>
                <th class="fw-light text-center">INCOME</th>
                <th class="fw-light text-center">SELLER</th>
                <th class="fw-light text-center">DATE</th>
                <?php
                $sql9 = "SELECT * FROM tbl_stationery_balances WHERE Bday  = '$sales'";
                $result9 = mysqli_query($conn, $sql9);
                $row9 = mysqli_fetch_assoc($result9);
                if ($row9 > 1) {
                } else {
                  echo '<th class="fw-light text-center">DELETE</th>';
                } ?>
              </tr>
            </thead>
            <tbody class="text-secondary">
              <?php
              $sn = 1;
              do {
                $Sid = $row['Sid'];
                $Iterm_id = $row['Iterm_id'];
                $Sname = $row['Sname'];
                $Price = $row['Price'];
                $Quantity = $row['Quantity'];
                $income = $row['income'];
                $id = $row['id'];
                $Calender = $row['Calender'];
                $sql2 = "SELECT * FROM tbl_Users WHERE id  = '$id'";
                $result2 = mysqli_query($conn, $sql2);
                $row2 = mysqli_fetch_assoc($result2);
                do {
                  $U = $row2['Uname'];
                  echo '<tr>';
                  echo '<td>' . $sn . '</td>';
                  echo '<td>' . $Sname . '</td>';
                  echo '<td class="text-center">' . Number_format($Price) . '</td>';
                  echo '<td class="text-center">' . $Quantity . '</td>';
                  echo '<td class="text-center">' . Number_format($income) . '</td>';
                  echo '<td class="text-center">' . $U . '</td>';
                  echo '<td class="text-center">' . $Calender . '</td>';

                  $sql6 = "SELECT * FROM tbl_stationery_balances WHERE Bday  = '$sales'";
                  $result6 = mysqli_query($conn, $sql6);
                  $row6 = mysqli_fetch_assoc($result6);
                  if ($row6 > 1) {
                  } else {
                    echo "<td class='text-center'><a href='stationeryDelete.php?id=" . $row['Sid'] . "' class='text-danger'><i class='fas fa-trash'></i></a></td>";
                    echo '</tr>';
                  }
                  $sn++;
                  $sn2 = ($sn) - 1;
                  $row2 = mysqli_fetch_assoc($result2);
                  $row = mysqli_fetch_assoc($result);
                } while ($row2);
              } while ($row);
              $Pnew = date("d/m/Y", strtotime($sales));
              $sql3 = "SELECT SUM(income) FROM tbl_Stationary_Sales WHERE Calender  = '$sales'";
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
            $sql1 = "SELECT * FROM tbl_stationary_sales where Calender  = '$sales'";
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
              $sql2 = "SELECT * FROM tbl_stationery_balances WHERE Bday  = '$sales'";
              $result2 = mysqli_query($conn, $sql2);
              $row2 = mysqli_fetch_assoc($result2);
              if ($row2 > 1) {?>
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
      <?php }
    }
    if (isset($_POST['submit2'])) {
      $date = date('d/m/Y');
      $Bday = $_POST['Bday'];
      $id = $_SESSION['id1'];
      $Bquantity = $_POST['Bquantity'];
      $Bamount = $_POST['Bamount'];

      $sql = "INSERT INTO tbl_stationery_balances (Bday,Bquantity,Bamount,id,Calender)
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