<?php include 'asside.php' ?>
<div id="body" class="active  ">
  <?php include 'header.php' ?>
  <div class="container">
  <h6 class="text-white fw-light modal-header my-input p-2 my-bg"><i class="fas fa-user"></i>MY PROFILE</h6>
  <div class="row p-2">
      <div class="col-md-2 mb-3">
        <a href="menu.php">
          <li class="link  w-100 "> <i class="fas fa-list"></i> Menu</li>
        </a>
      </div>
      <div class="col-md-2 mb-3">
        <a href="#">
          <li class="link  w-100 "> <i class="fas fa-pen"></i> Write</li>
        </a>
      </div>
      <div class="col-md-2 mb-3">
        <a href="#">
          <li class="link  w-100 "> <i class="fas fa-check"></i> Sent</li>
        </a>
      </div>
      <div class="col-md-2 mb-3">
        <a href="#">
          <li class="link  w-100 "> <i class="fas fa-hourglass-half"></i> Pennding</li>
        </a>
      </div>
      <div class="col-md-2 mb-3">
        <a href="#">
          <li class="link  w-100 "> <i class="fas fa-exchange-alt"></i> Feedback</li>
        </a>
      </div>
    </div>
    <div class="col-md-6">
    <div class="my-bg4 p-2 shadow-sm my-input">
    <form method="POST" class="needs-validation" novalidate>
        <div class="row m-b-10">
          <div class="col-md-6 mb-3">
            <select class="form-select my-input shadow-sm fw-light" name="Section" required>
              <option value="" disabled selected>Choose...</option>
              <option value="Stationary">Stationary</option>
              <option value="Library">Library</option>
              <option value="Snacks">Snacks</option>
              <option value="Services">Services</option>
              <option value="Others">Others</option>
            </select>
          </div>
            <div class="col-md-12 mb-3">
              <textarea id="subject" class="my-input form-control shadow-sm" name="Comment" placeholder=" Write your comment here"
                style="width: 100%; height:130px" required></textarea>
            </div>
            <div class="col-md-6">
              <input class='btn btn-success' type='submit' name='submit' value='Send'>
            </div>
      </form>
    </div>
    </div>
    </div>
    <?php
    $id = $_SESSION['id2'];
    if (isset($_POST['submit'])) {
      $Section = $_POST['Section'];
      $Comment = $_POST['Comment'];

      $sql = "INSERT INTO tbl_messages (Section,Comment,Calender,id)
        VALUES ('$Section','$Comment',CURDATE(),'$id')";

      if (mysqli_query($conn, $sql)) {
        echo "<script type='text/javascript'>alert('Library Completed succsessfuly!.');</script>";
        echo '<script>window.location.href = "Comments.php";</script>';
      } else {
        echo "<script type='text/javascript'>alert('Sorry Sold incompleted');</script>";
        echo '<script>window.location.href = "Comments.php";</script>';
      }
      mysqli_close($conn);
    }

    ?>
    <?php include 'javascript.php' ?>