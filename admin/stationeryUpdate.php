<?php include 'asside.php'; ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <?php
    $id2 = $_GET['id'];
    $sql = "SELECT * FROM tbl_Stationary WHERE iterm_id = '$id2'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $Iterm_id = $row['Iterm_id'];
    $Name2 = $row['Name'];
    $Brand2 = $row['Brand'];
    $wholesale = $row['wholesale'];
    $Selling_price = $row['Selling_price'];
    $Gain_Loss = $row['Gain_Loss'];
    $Quantity2 = $row['Quantity'];
    $Iterm_profit = $row['Iterm_profit'];
    $Calender = $row['Calender'];
    $Capital2 = $row['Capital'];
    $Total_profit = $row['Total_profit'];
    $Net_selling_price2 = $row['Net_selling_price'];
    $Image2 = $row['Image'];
    $Stock2 = $row['Stock'];
    $Batch = $row['Batch'];
    ?>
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
        <a href="stationeryAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
      <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-swatchbook"> </i>
        STATIONERY </h6>
      <div class="row">
        
        <div class="col-md-6">
          <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
          <div class="mb-1">
            <img src="../assets/img/stationary/<?php echo "$Image2"; ?>" alt="" class="my-input" style="width: 80px;">
          </div>
            <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
              <div class="row m-b-10 my-input">
                <div class="col-md-6 mb-3">
                  <label class="form-label mb-0"> Name: </label>
                  <input type="text" name="Name" value="<?php echo "$Name2"; ?>"
                    class="form-control my-input shadow-sm ">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label mb-0"> Brand: </label>
                  <input type="text" name="Brand" value="<?php echo "$Brand2"; ?>"
                    class="form-control my-input shadow-sm ">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label mb-0">Quantity:</label>
                  <input type="number" name="Quantity" class="form-control my-input shadow-sm "
                    placeholder="<?php echo "$Quantity2" ?> " required="">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label mb-0">Buyying Price:</label>
                  <input type="number" name="Capital" placeholder="<?php echo number_format($Capital2) ?>"
                    class="form-control my-input shadow-sm " required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label mb-0">Selling Price:</label>
                  <input type="number" name="Net_selling_price" value="<?php echo "$Net_selling_price2" ?>" min="1"
                    class="form-control my-input shadow-sm " required="">
                </div>
                <div class="row">
                <div class="col-md-6">
                  <input class='btn btn-success fw-light ' type='submit' name='Update' value='Update'>
                </div>
                </div>
                
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="col-md-12 my-input my-bg4 shadow-sm p-3 mb-3">
            <form method="POST" action="">
            <input type="text" name="delete_id" hidden="" value='<?php echo "$Iterm_id"; ?>'>
              <div class="row m-b-10">
                <div class="col-md-6 mb-2">
                  <span>Name : <span class="badge bg-success  shadow w-100"> <?php echo "$Name2"; ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Brand : <span class="badge bg-success  shadow w-100"> <?php echo "$Brand2"; ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Quantity : <span class="badge bg-success  shadow w-100"> <?php echo "$Quantity2"; ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Capital : <span class="badge bg-primary  shadow w-100"> <?php echo number_format($Capital2); ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Wholesale : <span class="badge bg-success  shadow w-100"> <?php echo number_format($wholesale); ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Selling price : <span class="badge bg-success  shadow w-100"> <?php echo number_format($Selling_price); ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Net selling price : <span class="badge bg-danger  shadow w-100"> <?php echo number_format($Net_selling_price2); ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Gain/Loss per Iterm : <span class="badge bg-success  shadow w-100"> <?php echo number_format($Gain_Loss); ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Total Gain/Loss: <span class="badge bg-success  shadow w-100"> <?php echo number_format($Iterm_profit); ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Total profit : <span class="badge bg-success w  shadow w-100"> <?php echo number_format($Total_profit); ?></span></span>
                </div>
                <div class="col-md-6 mb-2">
                  <span>Iterm Counter : <span class="badge bg-success  shadow w-100"> <?php echo "$Stock2"; ?></span></span>
                </div>
                <div class="col-md-6 mb-3">
                  <span>Modified : </span>
                  <?php 
                  $timestamp = strtotime($Calender);
                  $date = date('d-m-Y',$timestamp) ;?>
                  <span class="badge bg-dark  shadow w-100"> <?php echo $date; ?></span>
                </div>
                <div class="col-md-12">
                  <div class="text-end">
                <button class="btn btn-outline-danger" type="submit" name="delete" ><i class='fas fa-trash'></i></button>
                  </div>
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
$id = $_SESSION['id1'];
if (isset($_POST['Update'])) {
  $Name     = $_POST['Name'];
  $Brand    = $_POST['Brand'];
  $Quantity = $_POST['Quantity'] + $Quantity2;
  $Capital  = $_POST['Capital'] + $Capital2;
  $Stock    = $Stock2 + $_POST['Quantity'];
  $Wholesale = $Capital / $Stock;
  $Selling_price = ($Capital * 2) / $Stock;
  $Net_selling_price = $_POST['Net_selling_price'];
  $Gain_Loss = $Net_selling_price - $Selling_price;
  $Iterm_profit = $Stock * $Gain_Loss;
  $Total_profit = ($Capital * 2) + $Iterm_profit;
  $NBatch = $Batch + 1;
  $sql2 = "UPDATE tbl_Stationary SET Name = '$Name', Brand = '$Brand', Quantity = '$Quantity', Capital = '$Capital',
           Wholesale = '$Wholesale', Selling_price = '$Selling_price',Net_selling_price = '$Net_selling_price',
           Gain_Loss = '$Gain_Loss', Iterm_profit = '$Iterm_profit', Total_profit = '$Total_profit',
           Stock = '$Stock', Batch ='$NBatch', Calender = CURDATE(), id = '$id' WHERE iterm_id = '$id2'";
  if (mysqli_query($conn, $sql2)) {
    echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "slaes closed successfully!",
      showConfirmButton: false,
      timerProgressBar: true,
      timer: 1500,
    }).then(function(){
      window.location.href = "stationery.php";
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
      window.location.href = "stationery.php";
    });
  });
  </script>';
  }
}

include '../Assets/includes/connection.php';
if(isset($_POST['delete'])){
	$id = $_POST['delete_id'];
	$sql = "DELETE FROM tbl_Stationary WHERE iterm_id = '$id'";
if ( mysqli_query( $conn, $sql ) ) {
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
      window.location.href = "stationery.php";
    });
  });
  </script>';
}else{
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
      window.location.href = "stationery.php";
    });
  });
  </script>';
}
}
?>
<?php include 'javascript.php' ?>