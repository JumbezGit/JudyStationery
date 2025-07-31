<?php include 'asside.php' ?>
<div id="body" class="active  ">
  <?php include 'header.php' ?>
  <!-- buttons container -->
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="saleStationary.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Stationery</button></a>
      </div>
      <div class="col-md-2">
        <a href="saleLibrary.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100">
            Library</button></a>
      </div>
      <div class="col-md-2">
        <a href="saleSnacks.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100">
            Snacks</button></a>
      </div>
      <div class="col-md-2">
        <a href="#">
          <button class="btn btn-secondary my-input shadow-sm mb-3 w-100"> Services</button>
        </a>
      </div>
    </div>
    <!-- / buttons -->
    <h6 class="modal-header my-input my-bg fw-light p-2" style="border:none;"><i class="fas fa-wrench"> </i> SERVICES
    </h6>
    <div class="my-input">
      <div class="row my-3">
        <div class="col-md-6">
          <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
            <form method="POST" class="needs-validation" novalidate>
            <h6 class="fw-light text-center text-uppercase"><b>Listed Services</b></h6>
              <div class="row m-b-10">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Services</label>
                  <?php
                  $sql = "select * from tbl_services";
                  $result = mysqli_query($conn, $sql); ?>
                  <select class="form-select fw-light my-input shadow-sm" name="Services" required="">
                    <option disabled selected="" value=''>Choose...</option>
                    <?php
                    while ($r = mysqli_fetch_array($result)) { ?>
                      <option value="<?php echo $r['seName']; ?>">
                        <?php echo $r['seName']; 
                         echo "&emsp;[ ";
                         echo $r['sePrice'];
                         echo " ]";
                        ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Quantity: </label>
                  <input type="text" name="Quantity" maxlength="4" id="myInput3" class="form-control my-input shadow-sm"
                    min="1" required="" oninput="restrictInput(event)">
                </div>
                <div class="col-md-2 mb-3">
                  <input class='btn btn-success fw-light ' type='submit' name='submit1' value='Purchase'>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-2 text-end">
                  <span id="error3" class="form-control text-center my-input alert-danger" style="display: none;">Quantity must
                    be 1 or greater</span>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
            <form method="POST" class="needs-validation" novalidate>
            <h6 class="fw-light text-center text-uppercase"><b>Unlisted Services</b></h6>
              <div class="row m-b-10">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Services:</label>
                  <input type="text" name="Services" class="form-control my-input shadow-sm" required="">
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label">Quantity:</label>
                  <input type="text" name="Quantity" id="myInput" class="form-control my-input shadow-sm" min="1"
                    required="" maxlength="5" oninput="restrictInput(event)">
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label">Price/Service:</label>
                  <input type="text" name="Price" id="myInput2" class="form-control my-input shadow-sm" min="1"
                    required="" maxlength="6" oninput="restrictInput(event)">
                </div>
                <div class="col-md-2 mb-3">
                  <input class='btn btn-success fw-light ' type='submit' name='submit2' value='Purchase'>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-2 text-end">
                  <span id="error" class="form-control text-center my-input alert-danger" style="display: none;">Quantity must be
                    1 or greater</span>
                </div>
                <div class="col-md-6 mb-2 text-end">
                  <span id="error2" class="form-control text-center my-input alert-danger" style="display: none;">Price
                    must be
                    1 or greater</span>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$id = $_SESSION['id2'];
if (isset($_POST['submit2'])) {
  $date = date('d/m/Y');
  $Services = $_POST['Services'];
  $Quantity = $_POST['Quantity'];
  $Price =  $_POST['Price'];
  $Income = $Quantity * $Price;

  $sql2 = "INSERT INTO tbl_services_sales (seName,sePrice,seQua,income,id,Calender)
      VALUES ('$Services','$Price','$Quantity','$Income','$id','$date')";

  if (mysqli_query($conn, $sql2)) {
    echo '<script type="text/javascript"> 
      $(document).ready(function(){
        swal.fire({
          type:"success",
          text: "'.ucfirst(strtolower($Services)).' purchased successfully",
          width:400,
          showConfirmButton: false,
          timer: 2000
        }).then(function(){
          window.location.href = "saleServices.php";
        });
      });
      </script>';
  } else {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"error",
        text: "something wrong try again",
        width:400,
        showConfirmButton: false,
        timer: 2000
      })
    });
    </script>';  }
  mysqli_close($conn);
}
?>
 
<?php

$id = $_SESSION['id2'];

if (isset($_POST['submit1'])) {
  $date = date('d/m/Y');
  $Services = $_POST['Services'];
  $Quantity = $_POST['Quantity'];
  $sql = "SELECT * FROM tbl_services where seName = '$Services';";
  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($result);
  $Price = $row['sePrice'];
  $Income = $Quantity * $Price;

  $sql2 = "INSERT INTO tbl_services_sales (seName,sePrice,seQua,income,id,Calender)
      VALUES ('$Services','$Price','$Quantity','$Income','$id','$date')";

  if (mysqli_query($conn, $sql2)) {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"success",
        text: "'.ucfirst(strtolower($Services)).' purchased successfully",
        width:400,
        showConfirmButton: false,
        timer: 2000
      }).then(function(){
        window.location.href = "saleServices.php";
      });
    });
    </script>';
  } else {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        type:"error",
        text: "something wrong try again",
        width:400,
        showConfirmButton: false,
        timer: 2000
      })
    });
    </script>'; 
  }
  mysqli_close($conn);
}
?>
<?php include 'javascript.php' ?>