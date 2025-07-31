<?php include 'asside.php' ?>
<div id="body">
  <?php include 'header.php' ?>
  <div class="container">
    <div class="row">
      <div class="col-md-2">
        <a href="#"><button class="btn btn-secondary my-input shadow-sm mb-3 w-100">
            Snacks</button></a>
      </div>
      <div class="col-md-2">
        <a href="snacksSales.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Sales</button></a>
      </div>
      <div class="col-md-2">
        <a href="SnacksAdd.php"><button class="btn btn-outline-secondary my-input shadow-sm mb-3 w-100 ">
            Add</button></a>
      </div>
    </div>
  <h6 class="modal-header my-input my-bg mb-3 fw-light p-2" style="border:none;"><i class="fas fa-cookie-bite"> </i> SNACKS
  </h6>
  <?php
    $sql2 = "SELECT * FROM tbl_snacks";
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result2);
    if ($row2 >= 1) {
      ?>
  <div class="table-responsive my-bg4 p-3 shadow-sm my-input">
      <table class="table table-borderless table-hover table-sm table-striped" id="dataTable">
          <thead class="">
          <tr class="my-bg2 text-uppercase">
          <th class="fw-light">S/N</th>
          <th class="fw-light">Name</th>
          <th class="fw-light">Quantity</th>
          <th class="fw-light">Price</th>
          <th class="fw-light">Income</th>
          <th class="fw-light">Owner</th>
          <th class="fw-light">Phone</th>
          <th class="fw-light">Date</th>
          <th class="fw-light">More...</th>
        </tr>
      </thead>
      <tbody class="text-secondary">
        <?php
          $sql = "SELECT * FROM tbl_Snacks";
          $result = mysqli_query($conn, $sql);
          $row = mysqli_fetch_assoc($result);
          $sn = 1;
          do{
          	$Sid = $row['Sid'];
            $Sname = $row['Sname'];
            $Sprice = $row['Sprice'];
            $Income = $row['Income'];
            $Quantity = $row['Quantity'];
            $Sowner = $row['Sowner'];
            $Phone = $row['Phone'];
            $Calender = $row['Calender'];
              echo '<tr>';
              echo '<td>'.$sn.'</td>';
              echo '<td>'.$Sname.'</td>';
              echo '<td>'.$Quantity.'</td>';
              echo '<td>'.$Sprice.'</td>';
              echo '<td>'.Number_format($Income).'/=</td>';
              echo '<td>'.$Sowner.'</td>';
              echo '<td>'.$Phone.'</td>';
              echo '<td>'.$Calender.'</td>';
              echo "<td class = ''><a href='SnacksUpdate.php?id=".$row['Sid']."' class=''><i class='fas fa-th-list'></i></a></td>";
              echo '</tr>';
            $sn++;
            $row = mysqli_fetch_assoc($result);
          }while ($row);
          ?>
      </tbody>
    </table>
  </div>
  <?php
    } else {
      echo '
      <div class="row p-3">
      <div class="col-md-12 mb-3">
      <div class="text-center h5" role="alert">
      <img class="brand" src="../Assets/img/icons/waiting.gif" alt="Judy-Logo" style="width: 70px;">
      </div>
      </div>
      <div class="col-md-12 text-center">
      <span class="fw-light h5">No records found</span></div>
      </div>
      </div>';
    }
    ?>
</div>
<?php include 'javascript.php' ?>