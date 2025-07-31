<?php include 'asside.php' ?>
<div id="body">
    <?php include 'header.php' ?>
    <div class="container">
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
                <a href="serviceAdd.php"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">Add</button></a>
            </div>
        </div>
        <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-wrench"> </i>
      SERVICES</h6>
        <div class="col-md-6">
            <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
                <form method="POST" action="" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Services:</label>
                            <input type="text" name="Services" class="form-control my-input shadow-sm" required="">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price:</label>
                            <input type="text" name="Price" id="myInput" class="form-control my-input shadow-sm"
                                min="1" required="" maxlength="5" oninput="restrictInput(event)">
                        </div>
                        <div class="col-md-12 mb-3 text-end">
                            <span id="error" class="form-control my-input text-center alert-danger"
                                style="display: none;">Price must be 1 or greater</span>
                        </div>
                        <div class="col-md-2 mb-3">
                            <input class='btn btn-success fw-light ' type='submit' name='submit'
                                value='Purchase'>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
    $id = $_SESSION['id1'];
    if (isset($_POST['submit'])) {
    $Calender = date('d/m/Y');
    $Services = $_POST['Services'];
    $Price = $_POST['Price'];

    $sql2 = "INSERT INTO tbl_services (seName,sePrice,id,Calender)
    VALUES ('$Services','$Price','$id','$Calender')";
      if (mysqli_query($conn, $sql2)) {
        echo '<script type="text/javascript"> 
        $(document).ready(function(){
          swal.fire({
            type:"success",
            width: 400,
            text: "service added successfully",
            showConfirmButton: false,
            timer: 1500
          })
        });
        </script>';
     } else {
        if (mysqli_query($conn, $sql2)) {
            echo '<script type="text/javascript"> 
            $(document).ready(function(){
              swal.fire({
                type:"error",
                width: 400,
                text: "Something wrong please try again",
                showConfirmButton: false,
                timer: 1500
              })
            });
            </script>';
    }
  mysqli_close($conn);
}
    }
?>

    <?php include 'javascript.php' ?>

    