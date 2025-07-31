<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="snacks.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100">
            Snacks</button></a>
      </div>
      <div class="col-md-2">
        <a href="snacksSales.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Sales</button></a>
      </div>
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-swatchbook"> </i>
      SNACKS </h6>
    <div class="my-bg4 p-3 shadow-sm mb-3 my-input">
      <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="row m-b-10">
          <div class="col-md-3 mb-3">
            <label class="form-label">Snack Name:</label>
            <input type="text" name="Sname" class="form-control my-input shadow-sm" required="">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Owner:</label>
            <input type="text" name="Sowner" class="form-control my-input shadow-sm" required="">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Phone:</label>
            <input type="text" name="Phone" oninput="restrictInput(event)" maxlength="10" class="form-control my-input shadow-sm" required="">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Quantity:</label>
            <input type="text" name="Quantity" id="myInput" maxlength="4" oninput="restrictInput(event)" class="form-control my-input shadow-sm" required="">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Price:</label>
            <input type="text" name="Sprice" id="myInput2" maxlength="4" oninput="restrictInput(event)" class="form-control my-input shadow-sm" required="">
          </div>
          <!-- <div class="col-md-3 mb-3">
            <label class="form-label">Charge:</label>
            <input type="text" name="charge" maxlength="5" oninput="restrictInput(event)" class="form-control my-input shadow-sm" required="">
          </div> -->
          <div class="col-md-6 mb-3">
            <label class="form-label">Image:</label>
            <input type="file" class='form-control my-input shadow-sm' accept="image/jpeg" name='file' required="">
          </div>
          <div class="row">
            <div class="col-md-3">
              <input class='btn btn-success' type='submit' name='submit' value='Publish'>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
if (isset($_POST['submit'])) {
  $id = $_SESSION['id1'];
  $Sname = $_POST['Sname'];
  $Sprice = $_POST['Sprice'];
  $Sowner = $_POST['Sowner'];
  $Quantity = $_POST['Quantity'];
  $charge = ($Sprice * $Quantity)*0.1;
  $Phone = $_POST['Phone'];
  $Store = $_POST['Quantity'];
  $Batch = 1;
  $Calender = date('d/m/Y');
  $Income = $Sprice * $Quantity;
  if ($_FILES['file']['name'] != "") {
    $path = $_FILES['file']['name'];
    $pathto = "../Assets/img/snacks/" . $path;
    move_uploaded_file($_FILES['file']['tmp_name'], $pathto)
      or die("Image fail to upload!");
  }
  $sql = "INSERT INTO tbl_Snacks (Sname,Sprice,Sowner,Phone,Quantity,Store,Income,charge,Batch,Image,Calender,id)
  VALUES ('$Sname','$Sprice','$Sowner','$Phone','$Quantity','$Store','$Income','$charge','$Batch','$path','$Calender','$id')";
  if (mysqli_query($conn, $sql)) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"success",
        width: 400,
        text: "New iterm added.",
        showConfirmButton: false,
        timerProgressBar: true,
        timer: 1500,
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
        window.location.href = "stationeryAdd.php";
      });
    });
    </script>';
  }
  mysqli_close($conn);
}
?>
<?php include 'javascript.php' ?>