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
        <a href="commentsSend.php">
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
    <div class="mb-1 my-5" style="text-align: center;">
      <img class="shake-image" src="../assets/img/icons/message.png" alt="profile" style="width: 150px">
    </div>
  </div>
  <?php include 'javascript.php' ?>