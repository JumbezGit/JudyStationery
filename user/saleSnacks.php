<?php include'asside.php' ?>
<div id="body" class="active  ">
  <?php  include'header.php' ?>
    <!-- buttons container -->
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="saleStationary.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 "> Stationery</button></a> 
      </div>
      <div class="col-md-2">
        <a href="saleLibrary.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100"> Library</button></a>
      </div>
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100"> Snacks</button></a>
      </div>
      <div class="col-md-2">
        <a href="saleServices.php">
          <button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100"> Services</button>
        </a>
      </div>
  </div>
    <h6 class="modal-header my-input my-bg fw-light p-2 mb-3" style="border:none;"><i class="fas fa-cookie-bite"> </i> SNACKS</h6>
    <div class="row">
      <div class="col-md-8"> 
        <div class="my-bg4 my-input mb-3 shadow-sm p-2">
         <form method="POST" action="" class="needs-validation" novalidate>
          <div class="row m-b-10">
            <div class="col-md-6 mb-3"> 
            <label class="form-label">Snacks:</label>
            <?php
            $sql = "select * from tbl_snacks where Quantity >=1";
            $result = mysqli_query( $conn, $sql );?>
            <select class="form-select fw-light my-input shadow-sm" name="Snacks" required="" id="imageSelector" onchange="displayImage2()">
            <option disabled selected="" class="fw-light" value=''>Choose...</option>
             <?php
            while ($r = mysqli_fetch_array($result))
            { ?>
           <option class="fw-light" value="<?php echo $r['Sname']; ?>"><?php echo ucfirst(strtolower($r[ 'Sname'])); echo "&emsp;[";
                echo $r[ 'Quantity' ]; echo "]"; echo" ------- [ Tsh- "; echo $r['Sprice']; echo" ]" ?></option>
            <?php } ?>
             </select>
           </div>
            <div class="col-md-3 mb-3">
            <label class="form-label">Quantity: </label>
              <input type="text" name="Num" id="myInput"  class="form-control my-input shadow-sm fw-light" maxlength="4" oninput="restrictInput(event)" required="">
            </div>
            <div class="col-md-6 mb-3">
            <span id="error" class="form-control text-center alert-danger my-input" style="display: none;">Quantity must be 1 or
              greater</span>
          </div>
          <div class="row">
          <div class="col-md-4 mb-3">
              <input type="submit" class="btn btn-success fw-light"  name="submit" value='Purchase'>
            </div>
          </div>
          </div>
         </form>
         </div>
      </div>
      <div class="col-md-4">
        <div class="card-body my-bg4 my-input shadow-sm mb-3 text-center">
          <label for="selectedImage" class="form-label fw-light">[ image ]</label>
          <div class="text-center">
          <img src="" id="selectedImage" alt="" class="shadow my-input shadow-sm" style="width: 150px;">
          </div><br>
      </div>
    </div>
  </div>
  <?php
$id = $_SESSION['id2'];
if ( isset($_POST[ 'submit' ] ) ) {
  $Snacks = $_POST[ 'Snacks' ];
  $Num = $_POST[ 'Num' ];
  $date = date('d/m/Y');
   $sql2 = mysqli_query( $conn, "SELECT * FROM  tbl_snacks WHERE Sname = '$Snacks'" );
    if ( mysqli_num_rows( $sql2 ) > 0 ) {
        $data = mysqli_fetch_array( $sql2 );
        $Sid = $data[ 'Sid' ];
        $Price = $data[ 'Sprice' ];
        $Quantity = $data['Quantity'];
        $Income = $Price * $Num;
        $newQuantity = $Quantity - $Num; 
        if ( $Num > $Quantity ) {
          echo '<script type="text/javascript"> 
          $(document).ready(function(){
            swal.fire({
              position: "top-center",
              type:"warning",
              text: "'.ucfirst(strtolower($Snacks)).' is not enough",
              width:400,
              height:200,
              showConfirmButton: false,
              timer: 1500
            });
          });
          </script>';
        } else{   
    $sql = "INSERT INTO tbl_snacks_sales (Snacks,Sid,Price,Num,Income,id,Calender)
         VALUES ('$Snacks','$Sid','$Price','$Num','$Income','$id','$date')";
     $sql1 = "UPDATE tbl_snacks SET Quantity = '$newQuantity' where Sname = '$Snacks'";
   if ( mysqli_query( $conn, $sql ) ) {
   if ( mysqli_query( $conn, $sql1 ) ) {
     echo '<script type="text/javascript"> 
     $(document).ready(function(){
       swal.fire({
         type:"success",
         text: "'.ucfirst(strtolower($Snacks)).' purchased successfully",
         width:400,
         showConfirmButton: false,
         timer: 2000
       }).then(function(){
        window.location.href = "saleSnacks.php";
      });
     });
     </script>';
   } 
   else {
    echo '<script type="text/javascript"> 
    $(document).ready(function(){
      swal.fire({
        position: "top-center",
        type:"error",
        text: "Error",
        width:400,
        height:200,
        showConfirmButton: false,
        timer: 2000
      });
    });
    </script>';
  }
  mysqli_close( $conn );
}
}
    }
}
?>
<?php include 'javascript.php' ?>