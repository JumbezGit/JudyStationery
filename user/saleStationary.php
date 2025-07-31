<?php include 'asside.php' ?>
<div id="body" class="active  ">
  <?php include 'header.php' ?>
  <!-- buttons container -->
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="StationeryStock.php"><button class="judybtn btn rounded-0 shadow-sm mb-3 w-100 "><i class="fas fa-image"></i> Judy stock</button></a>
      </div>
      <!-- <div class="col-md-2">
        <a href="saleLibrary.php"><button class="btn btn-outline-secondary rounded-0 border-0 shadow-sm mb-3 w-100">
            Library</button></a>
      </div>
      <div class="col-md-2">
        <a href="saleSnacks.php"><button class="btn btn-outline-secondary rounded-0 border-0 shadow-sm mb-3 w-100">
            Snacks</button></a>
      </div>
      <div class="col-md-2">
        <a href="saleServices.php">
          <button class="btn btn-outline-secondary rounded-0 border-0 shadow-sm mb-3 w-100"> Services</button>
        </a>
      </div> -->
    </div>
    <!-- / buttons -->
    <div class="row">
      <div class="col-md-8"> 
        <div class="my-bg4 my-input mb-3 shadow-sm p-3">
          <form method="POST" class="needs-validation" novalidate>
            <div class="row m-b-10">
              <div class="col-md-12 text-end">
                <a href="StationeryStock.php"><button type="button"
                    class='btn btn-outline-success rounded-0 btn-sm'> View
                    Stock</button></a>
              </div>
              <div class="col-md-8 mb-3">
                <label class="form-label">Stationeries:</label>
                <?php
                $sql = "select * from tbl_stationary where Quantity >=1 ";
                $result = mysqli_query($conn, $sql);
                ?>
                <select class="form-select fw-light my-input rounded-0 shadow-sm" name="Name" required="" id="imageSelector"
                  onchange="displayImage()">
                  <option disabled selected="" value=''>Choose...</option>
                  <?php
                  while ($r = mysqli_fetch_array($result)) {
                    ?>
                    <option value="<?php echo $r['Name']; ?>">
                      <?php echo ucfirst(strtolower($r['Name']));
                      echo "&emsp;[ ";
                      echo ucfirst(strtolower($r['Quantity']));
                      echo " ]";
                      echo " ------- [ Tsh- ";
                      echo $r['Net_selling_price'];
                      echo " ]" ?>
                    </option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Quantities: </label>
                <input type="text" name="Quantity" id="myInput" min="1" class="form-control shadow-sm my-input"
                  maxlength="3" oninput="restrictInput(event)" required="">
              </div>
              <div class="col-md-3 mb-3">
                <input class='btn btn-success fw-light ' type='submit' name='submit' value='Purchase'
                  style="border:none;">
              </div>
              <div class="col-md-9 mb-2">
                <span id="error" class="form-control text-center alert-danger my-input" style="display: none;">Quantity
                  must be 1 or
                  greater</span>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-body my-bg4 my-input shadow-sm mb-3 text-center">
          <label for="selectedImage" class="form-label fw-light">[ Stationery Photo ]</label>
          <div class="text-center">
            <img src="" id="selectedImage" alt="" class="my-input" style="width: 150px;">
          </div></br>
        </div>
      </div>
    </div>
  </div>
  <?php
  $id = $_SESSION['id2'];
  if (isset($_POST['submit'])) {
    $Name = $_POST['Name'];
    $Quantity = $_POST['Quantity'];
    $sql2 = mysqli_query($conn, "SELECT * FROM  tbl_Stationary WHERE Name = '$Name' ");
    if (mysqli_num_rows($sql2) > 0) {
      $data = mysqli_fetch_array($sql2);
      $Price = $data['Net_selling_price'];
      $Price2 = $Price;
      $Iterm_id = $data['Iterm_id'];
      $Income = $Price2 * $Quantity;
      $newQuantity1 = $data['Quantity'];
      if ($Quantity > $newQuantity1) {
        echo '<script type="text/javascript"> 
    $(document).ready(function(){

swal.fire({
    position:"center",
    toast: true,
		width: 350,
		type:"warning",
		title:   "' . $Name . ' is not enough",
		showConfirmButton: false,
		timer: 4000,
		timerProgressBar: true,
      }).then(function(){
       window.location.href = "saleStationary.php";
      });
    });
    </script>';
        mysqli_close($conn);
      } else {
        $date = date('d/m/Y');
        $newQuantity = $newQuantity1 - $Quantity;
        $sql = "INSERT INTO tbl_stationary_sales (Iterm_id,Sname,Quantity,price,income,id,Calender)
    VALUES ('$Iterm_id','$Name','$Quantity','$Price2','$Income','$id','$date')";
        $sql1 = "UPDATE tbl_stationary SET Quantity = '$newQuantity' where Name = '$Name'";
        if (mysqli_query($conn, $sql)) {
          if (mysqli_query($conn, $sql1)) {
            echo '<script type="text/javascript"> 
      $(document).ready(function(){
    swal.fire({
    position:"center",
    toast: true,
		width: 350,
		type:"success",
		title:  "' . ucfirst(strtolower($Name)) . ' purchased!",
		showConfirmButton: false,
		timer: 3000,
		timerProgressBar: true,
      }).then(function(){
       window.location.href = "saleStationary.php";
      });
    });
      </script>';
          } else {
            echo "<script type='text/javascript'>alert('Error!!');</script>";
            echo '<script>window.location.href = "saleStationary.php";</script>';
          }
          mysqli_close($conn);
        }
      }
    }
  }
  ?>
  <?php include 'javascript.php' ?>