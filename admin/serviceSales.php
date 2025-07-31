<?php include 'asside.php' ?>
<div id="body">
    <?php include 'header.php' ?>
    <div class="container">
        <!-- button section -->
        <div class="row">
            <div class="col-md-2 mb-3">
                <a href="services.php"><button class="btn btn-outline-secondary my-input shadow-sm w-100">
                        Services</button></a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="#"><button class="btn btn-secondary my-input shadow-sm w-100 ">
                        Sales</button></a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="serviceAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm w-100 ">
                        Add</button></a>
            </div>
        </div>
        <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-wrench"> </i>
      SERVICES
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
                        <button class='btn btn-secondary' type='submit' name='submit'><i class="fas fa-search"></i>
                            Search</button>
                    </div>
                </div>
            </div>
        </form>
        <!-- search_query section-->
        <?php
        if (isset($_POST["submit"])) {
            $sales = $_POST['sales'];
            //     
            $sql = "SELECT * FROM tbl_services_sales WHERE Calender  = '$sales'";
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
                                $sql9 = "SELECT * FROM tbl_services_balances WHERE Bday  = '$sales'";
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
                                $seName = $row['seName'];
                                $sePrice = $row['sePrice'];
                                $seQua = $row['seQua'];
                                $income = $row['income'];
                                $Calender = $row['Calender'];
                                echo '<tr>';
                                echo '<td>' . $sn . '</td>';
                                echo '<td>' . $seName . '</td>';
                                echo '<td>' . $sePrice . '</td>';
                                echo '<td>' . $seQua . '</td>';
                                echo '<td>' . Number_format($income) . '/=</td>';
                                echo '<td>' . $Calender . '</td>';
                                $sql9 = "SELECT * FROM tbl_services_balances WHERE Bday  = '$sales'";
                                $result9 = mysqli_query($conn, $sql9);
                                $row9 = mysqli_fetch_assoc($result9);
                                if ($row9 > 1) {
                                } else {
                                    echo "<td class='text-center'><a href='serviceDelete.php?id=" . $row['seId'] . "' class='text-danger'><i class='fas fa-trash'></i></a></td>";
                                    echo '</tr>';
                                }
                                $sn++;
                                $sn2 = ($sn) - 1;
                                $row = mysqli_fetch_assoc($result);
                            } while ($row);
                            $Pnew = date("d/m/Y");
                            $sql3 = "SELECT SUM(income) FROM tbl_services_sales WHERE Calender  = '$sales'";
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
                        <div class="row">
                            <div class="col-md-2 ">
                                <label>Date:</label>
                                <input type="text" class="form-control my-input shadow-sm bg-white"
                                    value="<?php echo "" . $Pnew . ""; ?>" readonly>
                            </div>
                            <div class="col-md-2 ">
                                <label>Total Sales:</label>
                                <input type="text" class="form-control my-input shadow-sm bg-white"
                                    value="<?php echo "" . $sn2 . ""; ?>" readonly>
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
                            $sql2 = "SELECT * FROM tbl_services_balances WHERE Bday  = '$sales'";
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
                                        <button type="submit" name="submit2" class="btn btn-success"><i class="fas fa-lock"></i>
                                            Close account</button>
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

            $sql = "INSERT INTO tbl_services_balances (Bday,Bquantity,Bamount,id,Calender)
      VALUES ('$Bday','$Bquantity','$Bamount','$id', '$date')";

            if (mysqli_query($conn, $sql)) {
                echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "Iterm updated successfully",
      showConfirmButton: false,
      timer: 1500,
    }).then(function(){
      window.location.href = "serviceSales.php";
    });
  });
  </script>';
            } else {
                echo '<script type="text/javascript"> 
                $(document).ready(function(){
                  swal.fire({
                    type:"error",
                    width: 400,
                    text: "something wrong",
                    showConfirmButton: false,
                    timer: 1500,
                  }).then(function(){
                    window.location.href = "serviceSales.php";
                  });
                });
                </script>';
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