<?php include 'asside.php' ?>
<div id="body" class="active  ">
    <?php include 'header.php' ?>
    <div class="container">
        <h6 class="text-white fw-light modal-header my-input p-2 my-bg"><i class="fas fa-file"></i> CONTRACT FORM</h6>
        <div class="row p-2">
            <div class="col-md-2 mb-3">
                <a href="menu.php">
                    <li class="link  w-100 "> <i class="fas fa-list"></i> Menu</li>
                </a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="#">
                    <li class="link  w-100 "> <i class="fas fa-file"></i> Form</li>
                </a>
            </div>
            <div class="col-md-2 mb-3">
                <a href="#">
                    <li class="link  w-100 "> <i class="fas fa-file-pdf"></i> My Contract</li>
                </a>
            </div>
        </div>
        <?php
        $id = $_SESSION['id2'];
        $sql = "SELECT * FROM tbl_users WHERE id = '$id';";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        $Fname = $row['Fname'];
        $Mname = $row['Mname'];
        $Lname = $row['Lname'];
        $Uname = $row['Uname'];
        $Email = $row['Email'];
        $Phone = $row['Phone'];
        $Gender = $row['Gender'];
        $Address = $row['Address'];
        $Identity = $row['Identity'];
        $Image = $row['Image'];
        ?>
        <div class="container zero col-md-8 p-3 bg-white">
            <div class="row">
                <div class="mb-1" style="text-align: center;">
                    <img class="" src="../assets/img/logo/judy.ico" alt="profile" style="width: 60px;">
                </div>
                <span class="text-center mb-3 h5 fw-light">JUDY STATIONERY STORE</span>
                <span class="text-center mb-3 h5 fw-light">FOMU YA MKATABA WA AJIRA</span><hr>
                <div class="col-md-12 text-end">
                    <img class="mb-3" src="../Assets/img/profiles/<?php echo $Image ?>" alt="Passport Size"
                        style="width: 58px; height: 61px; ">
                </div>
                <span>Makubaliano haya yanafanywa baina ya <?php echo "$Fname ", " $Mname ", " $Lname"; ?> (mwajiri) na ndugu <?php echo "$Fname ", " $Mname ", " $Lname"; ?>
                (muajiriwa)<br>
                Umri: Miaka ### <br>
                Barua pepe: <?php echo "$Email"; ?><br>
                Jinsi: <?php if ($Gender = 'Male'){ echo 'Mwanamme';}else { echo 'Mwanamke';} ?> <br> 
                <b>1. KUANZA:</b></br>
                Makubaliano haya tataanza leo tarehe: <?php $date = date('d/m/Y'); echo $date;?><br>
                <b>2. MAHALA ALIPO AJIRIWA:</b></br>

                </span>
                <!-- <form method="POST" class="needs-validation" novalidate>

                    <div class="row">
                        <div class="col-md-5 mb-2">
                            <label for="" class="form-label">Full Name:</label>
                            <input type="text" class="form-control" placeholder="Full Name" name="Fname"
                                value="<?php echo "$Fname ", " $Mname ", " $Lname"; ?>" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="" class="form-label">Gender:</label>
                            <input type="text" class="form-control" placeholder="Gender"
                                value=" " name="Address" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label for="" class="form-label">Address:</label>
                            <input type="text" class="form-control" placeholder="Address"
                                value=" " name="Address" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="" class="form-label">Zan Id:</label>
                            <input type="text" class="form-control" placeholder="Zan Id"
                                value=" <?php echo "$Identity"; ?>" maxlength="9" oninput="restrictInput(event)"
                                name="Address" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="" class="form-label">Phone Number:</label>
                            <input type="text" class="form-control" placeholder="Phone Number" maxlength="10" oninput="restrictInput(event)"
                                value=" <?php echo "$Phone"; ?>" name="Address" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="" class="form-label">Email:</label>
                            <input type="email" class="form-control" placeholder="Email" name="Email"
                                value=" <?php echo "$Email"; ?>" required>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-check form-control form-switch shadow"
                                style="border: none; border-radius:8px;">
                                <div class="ms-4">
                                    <input class="form-check-input " type="checkbox" onclick="myFunction();"><span
                                        class=" text-white">
                                        <br>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2 ">
                            <button type="submit" name="submit" class="btn btn-success "
                                style="border: none; border-radius:8px;">
                                submit</button>
                        </div>
                        <p class="text-muted mb-2 text-sm" align="center">Copyright &copy; Judy Stationary Store </p>
                    </div>
                </form> -->
            </div>
        </div>
    </div>
</div>
    <?php include 'javascript.php' ?>