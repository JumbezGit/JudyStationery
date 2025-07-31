<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="wakala.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100  ">
            Wakala</button></a>
      </div>
      <div class="col-md-2">
        <a href="wakalaCustomers.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Customers</button></a>
      </div>
      <div class="col-md-2">
        <a href="wakalaAdd.php"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
    <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-money-bill"> </i>
      WAKALA
    </h6>
    <div class="col-md-12 my-input my-bg4 shadow-sm p-3">
      <h6 class="fw-light text-secondary mb-3 text-uppercase">Add Wakala Customer</h6>
      <form method="POST" class="needs-validation" novalidate>
        <div class="row">
          <div class="col-md-3 mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first" class="form-control my-input shadow-sm" required="">
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last" class="form-control my-input shadow-sm" required="">
          </div>
          <div class="col-md-2 mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control my-input shadow-sm" required="" maxlength="10"
              oninput="restrictInput(event)">
          </div>
          <div class="col-md-2 mb-2 ">
            <label class="form-label">Network</label>
            <select name="network" id="" class="form-control shadow-sm text-muted" required=""
              style="border: none; border-radius:8px">
              <option value="" selected disabled hidden></option>
              <option value="Tigo">Tigo</option>
              <option value="Zantel">Zantel</option>
              <option value="Halotel">Halotel</option>
              <option value="Airtel">Airtel</option>
              <option value="Vodacom">Vodacom</option>
            </select>
          </div>
          <div class="col-md-2 mb-2">
            <label class="form-label"><br></label>
            <input class='btn btn-success w-100 fw-light ' type='submit' name='submit2' value='Save'>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
$id = $_SESSION['id1'];
if (isset($_POST['submit2'])) {
  $first = $_POST['first'];
  $last = $_POST['last'];
  $phone = $_POST['phone'];
  $network = $_POST['network'];
  $date = date('d/m/Y');
  $sql = "INSERT INTO tbl_wakala_customers (custFname,custLname,custPhone,custNetwork,id,Calender)
    VALUES ('$first','$last','$phone','$network','$id','$date')";
  if (mysqli_query($conn, $sql)) {
    echo '<script type="text/javascript"> 
  $(document).ready(function(){
    swal.fire({
      type:"success",
      width: 400,
      text: "success",
      showConfirmButton: false,
      timer: 2000,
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
        timer: 2000,
      });
    });
    </script>';
  }
  mysqli_close($conn);
}
?>
<?php include 'javascript.php' ?>