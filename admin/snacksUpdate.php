<?php include 'asside.php' ?>
<div id="body">
    <?php include 'header.php' ?>
    <div class="container">
        <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM tbl_snacks WHERE Sid = '$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $Sname = $row['Sname'];
        $Sprice = $row['Sprice'];
        $Sowner = $row['Sowner'];
        $Phone = $row['Phone'];
        $Quantity = $row['Quantity'];
        $Income = $row['Income'];
        $charge = $row['charge'];
        $Store = $row['Store'];
        $Batch = $row['Batch'];
        $Image = $row['Image'];
        ?>
        <div class="row">
            <div class="col-md-2 mb-3">
                <a href="snacks.php"><button class="btn btn-outline-secondary my-input shadow-sm w-100">
                        Snacks</button></a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="snacksSales.php"><button class="btn btn-outline-secondary my-input shadow-sm w-100 ">
                        Sales</button></a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="SnacksAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm w-100 ">
                        Add</button></a>
            </div>
        </div>

        <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-swatchbook">
            </i>
            STATIONERY </h6>
        <div class="row">
            <div class="col-md-8">
                <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
                    <h6 class="fw-light text-secondary mb-3 text-uppercase"><b>Update
                            <?php echo "$Sname"; ?>
                        </b></h6>
                    <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="row m-b-10 my-input">

                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0"> Name: </label>
                                <input type="text" name="Name" readonly value="<?php echo "$Sname"; ?>"
                                    class="form-control my-input bg-white shadow-sm ">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Quantity:</label>
                                <input type="text" name="Qua" class="form-control my-input shadow-sm "
                                    placeholder="<?php echo "$Quantity" ?> " required="">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Selling price: </label>
                                <input type="text" name="Brand" readonly VALUE="<?php echo "$Sprice"; ?>"
                                    class="form-control my-input shadow-sm bg-white" required="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label mb-0">Store:</label>
                                <input type="text" name="Quantity" readonly
                                    class="form-control my-input shadow-sm bg-white" value="<?php echo "$Store" ?>"
                                    required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Owner:</label>
                                <input type="text" name="Capital" readonly value="<?php echo "$Sowner" ?>"
                                    class="form-control my-input shadow-sm bg-white" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Batch:</label>
                                <input type="text" name="Quantity" readonly
                                    class="form-control my-input shadow-sm bg-white"
                                    placeholder="<?php echo "$Batch" ?> " required="">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Income:</label>
                                <input type="text" name="Quantity" readonly
                                    class="form-control my-input shadow-sm bg-white"
                                    value="<?php echo Number_format($Income); ?> /=" required="">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Charge:</label>
                                <input type="text" name="Quantity" readonly
                                    class="form-control my-input shadow-sm bg-white"
                                    value="<?php echo Number_format($charge); ?> /=" required="">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Phone:</label>
                                <input type="text" name="Net_selling_price" readonly value="<?php echo "$Phone" ?>"
                                    min="1" class="form-control my-input shadow-sm bg-white" required="">
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <input class='btn btn-success fw-light' type='submit' name='Update' value='Upload'>
                                </div>
                            </div>
                        </div>
                </div>
                </form>
            </div>
            <div class="col-md-4">
                <div class="col-md-12 my-input my-bg4 shadow-sm p-3">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-12 text-center mb-3">
                                <img src="../assets/img/snacks/<?php echo "$Image"; ?>" alt="" class="my-input"
                                    style="width: 150px;">
                            </div>
                            <div class="row p-0">
                                <div class="col-md-12 text-end">
                                    <button class="btn btn-outline-danger fw-light" type="submit" name="delete"><i
                                            class='fas fa-trash'></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
if (isset($_POST['Update'])) {
    $Quantity2 = $_POST['Qua'] + $Quantity;
    $newBatch = $Batch + 1;
    $newIncome = ($Sprice * $_POST['Qua']) + $Income;
    $newStore = $Store + $_POST['Qua'];

    $sql2 = "UPDATE tbl_snacks SET Quantity = '$Quantity2', Batch = '$newBatch', Store = '$newStore', Income = '$newIncome' WHERE Sid = '$id'";
    if (mysqli_query($conn, $sql2)) {
        echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "Iterm updated successfully",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "snacks.php";
    });
  });
  </script>';
    } else {
        echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "Iterm updated successfully",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "snacks.php";
    });
  });
  </script>';
    }
}
if (isset($_POST['delete'])) {
    $sql = "DELETE FROM tbl_snacks WHERE Sid = '$id'";
    if (mysqli_query($conn, $sql)) {
        echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "Iterm deleted successfully",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "snacks.php";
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
    }).then(function(){
      window.location.href = "snacks.php";
    });
  });
  </script>';
    }
}
?>
<?php include 'javascript.php' ?>