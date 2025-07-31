<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="stationery.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100  ">
            Stationary</button></a>
      </div>
      <div class="col-md-2">
        <a href="stationerySales.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Sales</button></a>
      </div>
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-swatchbook"> </i>
      SNACKS
    </h6>
    <div class="row">
      <div class="col-md-7">
        <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
          <h6 class="fw-light text-secondary mb-3 "><b>ADD NEW STATIONERY</b></h6>
          <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="row m-b-10 my-input">
              <div class="col-md-4 mb-3">
                <label class="form-label"> Name: </label>
                <input type="text" name="Name" class="form-control my-input shadow-sm" required="">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label"> Brand: </label>
                <input type="text" name="Brand" class="form-control my-input shadow-sm" required="">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Quantity:</label>
                <input type="text" oninput="restrictInput(event)" id="myInput"  maxlength="5" name="Quantity" min="1" class="form-control my-input shadow-sm"
                  required="">
              </div>
              <div class="col-md-12">
              <span id="error" class="form-control text-center alert-danger my-input" style="display: none;">
              Quantity must be 1 or greater</span>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Buyying Price:</label>
                <input type="text" oninput="restrictInput(event)" id="myInput2" name="Capital" min="1" class="form-control my-input shadow-sm" required="">
              </div>
              
              <div class="col-md-4 mb-3">
                <label class="form-label">Selling Price:</label>
                <input type="text" oninput="restrictInput(event)" id="myInput3"  name="Net_selling_price" min="1" class="form-control my-input shadow-sm"
                  required="">
              </div>
              <div class="col-md-6 mb-1">
              <span id="error2" class="form-control text-center alert-danger my-input" style="display: none;">
              Buyying Price must be 1 or greater</span>
              </div>

              <div class="col-md-6 mb-1">
              <span id="error3" class="form-control text-center alert-danger my-input" style="display: none;">
              Selling Price must be 1 or greater</span>
              </div>
              
              <div class="col-md-8 mb-3">
                <label class="form-label">Stationery Image:</label>
                <input type="file" class='form-control my-input shadow-sm' accept="image/jpeg" name='file' required="">
              </div>
              <div class="row">
                <div class="col-md-6">
                  <input class='btn btn-success fw-light' type='submit' name='submit' value='Publish'>
                </div>
              </div>
            </div>
        </div>
        </form>
      </div>
      <div class="col-md-5">
        <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
          <h6 class="fw-light text-secondary mb-3"><b>CHECK SELLING PRICE</b></h6>
          <form method="POST" action="">
            <div class="row m-b-10">
              <div class="col-md-6 mb-3">
                <label class="form-label">Buyying Price </label>
                <input type="number" name="P" class="form-control my-input shadow-sm" required="">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label ">Quantity</label>
                <input type="number" class="form-control my-input shadow-sm " min="1" name="Q" required="">
              </div>
              <div class="col-md-6 mb-3">
                <?php
                if (!isset($_POST['check'])) {
                  echo "<label class='form-label'>Selling Price:</label>";
                  echo '<input type="text" readonly="" class="form-control my-input shadow-sm bg-white " value="">';
                } else
                  if (isset($_POST['check'])) {
                    $Q = $_POST['Q'];
                    $P = $_POST['P'];
                    $result = ($P * 2) / $Q;
                    echo "<label class='form-label'>Selling Price:</label>";
                    echo '<input type="text" readonly="" class="form-control my-input shadow-sm bg-white" value="' . $result . '">';
                  }
                ?>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <input type="submit" class="btn btn-success fw-light" name="check" value="Check">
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
$id = $_SESSION['id1'];
if (isset($_POST['submit'])) {
  $Name = $_POST['Name'];
  $Brand = $_POST['Brand'];
  $Quantity = $_POST['Quantity'];
  $Capital = $_POST['Capital'];
  $Wholesale = $Capital / $Quantity;
  $Selling_price = ($Capital * 2) / $Quantity;
  $Net_selling_price = $_POST['Net_selling_price'];
  $Gain_Loss = $Net_selling_price - $Selling_price;
  $Iterm_profit = $Quantity * $Gain_Loss;
  $Total_profit = ($Capital * 2) + $Iterm_profit;
  $Stock = $Quantity;
  $Batch = 1;
 
  if ($_FILES['file']['name'] != "") {
    $path = $_FILES['file']['name'];
    $pathto = "../Assets/img/Stationary/" . $path;
    move_uploaded_file($_FILES['file']['tmp_name'], $pathto)
      or die("Image fail to upload!");
  }
  $query3 = "SELECT * FROM tbl_Stationary WHERE Name = '$Name'";
  $rs = mysqli_query($conn, $query3);
  if (mysqli_num_rows($rs) == 1) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"warning",
        width: 400,
        text: "Sorry! Product is already exist.",
        showConfirmButton: false,
        timerProgressBar: true,
        timer: 1500,
      });
    });
    </script>';
  } else {
    $sql = "INSERT INTO tbl_Stationary (Name,Brand,Quantity,Capital,Wholesale,Selling_price,
    Net_selling_price,Gain_Loss,Iterm_profit,Total_profit,Stock,Batch,Calender,Image,id)
    VALUES ('$Name','$Brand','$Quantity','$Capital','$Wholesale','$Selling_price','$Net_selling_price',
    '$Gain_Loss','$Iterm_profit','$Total_profit','$Stock','$Batch',CURDATE(),'$path','$id')";
    if (mysqli_query($conn, $sql)) {
      echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"success",
        width: 400,
        text: "New Product Added succsessfuly",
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
}
?>
<?php include 'javascript.php' ?>