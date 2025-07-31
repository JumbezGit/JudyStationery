<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
  <div class="row">
      <div class="col-md-2">
        <a href="electricity.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100  ">
            Electricity</button></a>
      </div>
      <div class="col-md-2">
        <a href="electricityCustomers.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Customers</button></a>
      </div>
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-bolt"> </i> 
ELECTRICITY
</h6>
    <div class="my-input">
      <div class="row">
        <div class="col-md-12">
          <div class="col-md-12 my-input shadow-sm my-bg4 p-3 mb-3">
            <form method="POST" class="needs-validation" novalidate>
              <div class="row m-b-10">
                <div class="col-md-2 mb-2">
                  <label class="form-label">First Name:</label>
                  <input type="text" name="custEleFname" class="form-control my-input shadow-sm" required="">
                </div>
                <div class="col-md-2 mb-2">
                  <label class="form-label">Middle Name:</label>
                  <input type="text" name="custEleMname" class="form-control my-input shadow-sm" required="">
                </div>
                <div class="col-md-2 mb-2">
                  <label class="form-label">Last Name:</label>
                  <input type="text" name="custEleLname" class="form-control my-input shadow-sm" required="">
                </div>
                <div class="col-md-2 mb-2">
                  <label class="form-label">Meter Number</label>
                  <input type="text" name="custEleMeter" id="myInput" class="form-control my-input shadow-sm"
                    required="" maxlength="11" oninput="restrictInput(event)">
                </div>
                <div class="col-md-2 mb-2">
                  <label class="form-label">Phone Number</label>
                  <input type="text" name="custElePhone" class="form-control my-input shadow-sm" min="1"
                    required="" maxlength="10" oninput="restrictInput(event)">
                </div>
                <div class="col-md-2 mb-2">
                  <label class="form-label"><br></label>
                  <input class='btn btn-success my-input w-100 fw-light' type='submit' name='submit'>
                </div>
              </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-2 text-end">
              <span id="error" class="form-control text-center alert-danger" style="display: none;">Zero and letters
                not allowed</span>
            </div>
            <div class="col-md-4 mb-2 text-end">
              <span id="error2" class="form-control text-center alert-danger" style="display: none;">Zero and letters
                not allowed</span>
            </div>
          </div>
          </form>
        </div>

      </div>
    </div>

   
  <?php

if (isset($_POST['submit'])) {
  $date = date('d/m/Y');
  $id = $_SESSION['id1'];
  $custEleFname = $_POST['custEleFname'];
  $custEleMname = $_POST['custEleMname'];
  $custEleLname = $_POST['custEleLname'];
  $custEleMeter = $_POST['custEleMeter'];
  $custElePhone = $_POST['custElePhone'];

  $sql = "INSERT INTO tbl_electricity_customers (custEleFname,custEleMname,custEleLname,custEleMeter,custElePhone,id,Calender)
    VALUES ('$custEleFname','$custEleMname','$custEleLname','$custEleMeter','$custElePhone','$id','$date')";
  if (mysqli_query($conn, $sql)) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"success",
        width: 400,
        text: "success",
        showConfirmButton: false,
        timer: 2000,
      }).then(function(){
        window.location.href = "electricityCustomers.php";
        });
    });
    </script>';
  } else {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
      toast: true,
      width: 250,
      type:"error",
      title: "Something wrong try again",
      showConfirmButton: false,
      timer: 2000,
      timerProgressBar: true,
      }).then(function(){
      window.location.href = "electricityCustomers.php";
      });
    });
    </script>';
  }
  mysqli_close($conn);
}
?>
</div>
</div>
</div>
</div>

<?php include 'javascript.php' ?>