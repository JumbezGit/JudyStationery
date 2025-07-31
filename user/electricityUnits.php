<?php include 'asside.php' ?>
<div id="body" class="active  ">
  <?php include 'header.php' ?>
  <div class="container">
    <h6 class="fw-light my-bg my-input p-2 modal-header mb-3"><i class='fas fa-bolt'></i> Electricity</h6>
    <div class="container">
      <div class="row">
        <div class="col-md-2 mb-3">
          <a href="menu.php">
            <li class="link  w-100 "> <i class="fas fa-list"></i> Menu</li>
          </a>
        </div>
        <div class="col-md-2 mb-3">
          <a href="#">
            <li class="link  w-100 "> <i class="fas fa-bolt"></i> Records</li>
          </a>
        </div>
      </div>
      <div class="row">
      <div class="col-md-7">
        <div class="col-md-12 my-input my-bg4 shadow-sm p-2 mb-3">
          <form method="POST" class="needs-validation" novalidate>
            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">Total Units: </label>
                <input type="text" name="Unit" class="form-control shadow-sm my-input" maxlength="6" required="">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Amount:</label>
                <input type="text" name="Amount" id="myInput" class="form-control shadow-sm my-input" maxlength="5"
                  oninput="restrictInput(event)" required="">
              </div>
              <div class="col-md-5 mb-3">
                <label class="form-label" for="cost">Receipt No:</label>
                <input type="text" name="Receipt" class="form-control shadow-sm my-input" maxlength="14" required="">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="cost">Token No:</label>
                <input type="text" name="Token" class="form-control shadow-sm my-input" maxlength="24" id="inputField"
                  required="">
              </div>
              <div class="row">
              <div class="col-md-3">
                  <input class='btn btn-success btn-sm fw-light w-100' type='submit' name='submit' value='Save'>
                </div>
              </div>
                
            </div>
          </form>
        </div>
      </div>
      <div class="col-md-5">
        <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
          <div class="row mb-3 my-2">
            <div class="col-md-12 mb-3">
              <span class="">Meter No: <b>14402018528</b></span>
            </div>
            <div class="col-md-12 mb-3">
              <span class="">Meter Name: <b>KHAMIS FAKI ALI</b></span>
            </div>
          </div>
        </div>
      </div>
      </div>

    </div>
  </div>
</div>
<?php
$id = $_SESSION['id2'];
if (isset($_POST['submit'])) {
  $Amount = $_POST['Amount'];
  $Unit = $_POST['Unit'];
  $Token = $_POST['Token'];
  $Receipt = $_POST['Receipt'];
  $date = date('d/m/Y');
  $MeterNo = 14402018528;
  $sql = "INSERT INTO tbl_electricity (Amount,Unit,Token,Receipt,MeterNo,id,Calender)
        VALUES ('$Amount','$Unit','$Token','$Receipt','$MeterNo','$id','$date')";
  if (mysqli_query($conn, $sql)) {
    echo '<script type="text/javascript"> 
      $(document).ready(function(){
        swal.fire({
          type:"success",
          width: 400,
          text: "success",
          showConfirmButton: false,
          timer: 1500,
        })
      });
      </script>';
  } else {
    echo '<script type="text/javascript"> 
      $(document).ready(function(){
        swal.fire({
          type:"error",
          width: 400,
          text: "something wrong try again",
          showConfirmButton: false,
          timer: 1500,
        })
      });
      </script>';
  }
  mysqli_close($conn);
}
?>
</div>

<?php include 'javascript.php' ?>