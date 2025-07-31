<?php include 'asside.php' ?>
<div id="body">
    <?php include 'header.php' ?>
    <div class="container">
        <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM tbl_services WHERE seId = '$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $seName = $row['seName'];
        $sePrice = $row['sePrice'];
        ?>
         <div class="row">
      <div class="col-md-2">
        <a href="services.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100  ">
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
        <div class="row">
            <div class="col-md-8">
                <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
                    <h6 class="fw-light text-secondary mb-3 text-uppercase"><b>Update
                            <?php echo "$seName"; ?>
                        </b></h6>
                    <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="row m-b-10 my-input">
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0"> Name: </label>
                                <input type="text" name="Name" value="<?php echo "$seName"; ?>"
                                    class="form-control my-input bg-white shadow-sm ">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label mb-0">Price:</label>
                                <input type="text" name="Qua" class="form-control my-input shadow-sm "
                                    value="<?php echo "$sePrice"?>" required="">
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
                                <img src="../assets/img/icons/shopping.png" alt="" class="my-input"
                                    style="width: 118px;">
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
    $Name = $_POST['Name'];
    $Qua = $_POST['Qua'];

    $sql2 = "UPDATE tbl_services SET seName = '$Name', sePrice = '$Qua' WHERE seId = '$id'";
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
      window.location.href = "services.php";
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
      window.location.href = "services.php";
    });
  });
  </script>';
    }
}
if (isset($_POST['delete'])) {
    $sql = "DELETE FROM tbl_services WHERE seId = '$id'";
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
      window.location.href = "services.php";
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
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "services.php";
    });
  });
  </script>';
    }
}
?>
<?php include 'javascript.php' ?>