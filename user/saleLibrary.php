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
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100"> LIBRARY</button></a>
      </div>
      <div class="col-md-2">
        <a href="saleSnacks.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100">
            Snacks</button></a>
      </div>
      <div class="col-md-2">
        <a href="saleServices.php">
          <button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100"> Services</button>
        </a>
      </div>
    </div>
    <!-- / buttons -->
    <h6 class="modal-header my-input my-bg fw-light p-2 mb-3" style="border:none;"><i class="sea fas fa-film"> </i> LIBRARY
    </h6>
    <div class="my-bg4 my-input mb-3 shadow-sm p-2">
    <form action="" method="POST" class="needs-validation" novalidate>
      <div class="row ">
        <div class="col-md-3 mb-3 ">
          <label class="form-label">Language:</label>
          <select class="form-select fw-light my-input shadow-sm" name="lang" required>
            <option value="" disabled selected>Choose...</option>
            <option value="Swahili">Swahili</option>
            <option value="Indian"> Indian</option>
            <option value="Indian"> Arabic</option>
            <option value="English">English</option>
            <option value="China"> China</option>
            <option value="Korea">Korea</option>
            <option value="Nigeria">Nigeria</option>
            <option value="Philipine">Philipine</option>
            <option value="Japan">Japan</option>
            <option value="Turkish">Turkish</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Category:</label>
          <select class="form-select fw-light my-input shadow-sm" name="category" required>
            <option value="" disabled selected>Choose...</option>
            <option value="Movie">Movie</option>
            <option value="Catoon">Catoon</option>
            <option value="Qur-an">Qur-an</option>
            <option value="Mawaidha">Mawaidha</option>
            <option value="Nasheed">Nasheed / Qaswda</option>
            <option value="Songs">Songs</option>
          </select>
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Content:</label>
          <select class="form-select fw-light my-input shadow-sm" name="content" required>
            <option value="" disabled selected>Choose...</option>
            <option value="Single">Single</option>
            <option value="Season">Searies</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Storage:</label>
          <select class="form-select fw-light my-input shadow-sm" name="storage" required>
            <option value="" disabled selected>Choose...</option>
            <option value="CD">CD</option>
            <option value="Flash">USB Flash</option>
            <option value="Disk">Disk</option>
            <option value="Phone">Phone</option>
            <option value="Memory">Memory Card</option>
          </select>
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Media:</label>
          <select class="form-select fw-light my-input shadow-sm" name="media" required>
            <option value="" disabled selected>Choose...</option>
            <option value="Video">Video</option>
            <option value="Audio">Audio</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Count: </label>
          <input type="text" maxlength="3" name="num" id="myInput" class="form-control my-input shadow-sm" min="1"
            required="">
        </div>
        <div class="col-md-3">
          <label class="form-label"><br></label>
          <span id="error" class="form-control  text-center alert-danger" style="display: none;">Number must be 1 or
            greater</span>
        </div>
        <div class="col-md-4">
          <input class='btn btn-success fw-light ' type='submit' name='submit' value='Purchase'>
        </div>
      </div>
    </form>
  </div>
  <?php
  $id = $_SESSION['id2'];
  if (isset($_POST['submit'])) {
    $lang = $_POST['lang'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $storage = $_POST['storage'];
    $media = $_POST['media'];
    $Num = $_POST['num'];
    $date = date('d/m/Y');
    if ($storage=='CD'){
      $Income = 1000;
    }else{
      $Income = 500;
    }
    $newIncome = $Num*$Income;
    $sql = "INSERT INTO tbl_library_sales (lang,category,content,storage,media,Num,Income,id,Calender)
    VALUES ('$lang','$category','$content','$storage','$media','$Num','$newIncome','$id','$date')";
    if (mysqli_query($conn, $sql)) {

      echo '<script type="text/javascript">
      $(document).ready(function(){
        swal.fire({
          type:"success",
          text: "' . ucfirst(strtolower($category)) . ' purchased successfully",
          width:400,
          showConfirmButton: false,
          timer: 2000
        }).then(function(){
          window.location.href = "saleLibrary.php";
        });
      });
      </script>';
    } else {
      echo '<script type="text/javascript"> 
      $(document).ready(function(){
        swal.fire({
          type:"error",
          width: 400,
          text: "Something wrong please try again.",
          showConfirmButton: false,
          timer: 1500,
        }).then(function(){
          window.location.href = "saleLibrary.php";
        });
      });
      </script>';
    }
    mysqli_close($conn);
  }
  ?>
  <?php include 'javascript.php' ?>