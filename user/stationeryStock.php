<?php include 'asside.php' ?>
<div id="body" class="active  ">
  <?php include 'header.php' ?>
  <div class="">
    <style>
      .img {
        width: 100px;
        height: 100;
      }
    </style>
    <div class="row">
      <div class="col-md-12 mb-3 my-0 text-end">
        <a href="saleStationary.php">
          <input class='btn btn-outline-success btn-sm fw-light ' type='button' name='submit'
            value='Back to Stationery'></a>
      </div>
      <div class="row">
        <?php
        $sql = mysqli_query($conn, "SELECT * FROM tbl_stationary");
        if (mysqli_num_rows($sql) > 0) {
          while ($rows = mysqli_fetch_assoc($sql)) {
            ?>
            <div class="col-md-2">
              <div class="col-md-12">
                <div class="mb-3 text-center">
                  <center><img src="../assets/img/stationary/<?php echo $rows['Image'] ?>" class="img my-input" alt="image not found">
                  </center>
                  <div>
                    <spn class="text-secondary">
                      <?php echo ucfirst(strtolower($rows['Name'])) ?><br> [
                      <?php echo $rows['Quantity']; ?> ]</span>
                  </div>
                </div>
              </div>
            </div>
          <?php
          }
        } ?>
      </div>
    </div>
  </div>
</div>
</div>
<?php include 'javascript.php' ?>