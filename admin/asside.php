<?php session_start();
if (!$_SESSION['Uname1']) {
    echo '<script>window.location.href = "../index.php";</script>';
    exit();
}
include '../Assets/includes/connection.php';
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>JUDY-MIS</title>
    <script src="../assets/sweetalert2/jquery-3.4.1.min.js"></script>
    <script src="../assets/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="../assets/airdatepicker/dist/js/datepicker.min.js"></script>
    <script src="../assets/airdatepicker/dist/js/i18n/datepicker.en.js"></script>
    <link rel="stylesheet" type="text/css" href="../Assets/DataTables/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../Assets/bootstrap-5.0.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../Assets/Vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/airdatepicker/dist/css/datepicker.min.css">
    <link rel="stylesheet" type="text/css" href="../Assets/css/master.css">
    <style>
        body {
            background-image: url("../Assets/img/backgrounds/assideBackground.jpg");
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }
    </style>
</head>
<body>
    <div class="wraper">
        <nav id="mySidenav" class="active sidenav">
            <ul class="list-unstyled components">
                <div class="text-end p-2">
                    <a href="javascript:void(0)" onclick="closeNav()"><button
                            class=" btn btn-close-white btn-close p-0"></button></a>
                </div>
                <li>
                    <div class="" style="text-align: center;">
                        <img src="../assets/img/logo/judy.ico" alt="profile" style="width: 25%;">
                    </div>
                    <div class="text-center text-white fw-light">
                        <?php echo 'JUDY STATIONERY STORE' ?>
                    </div>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="dashboard.php"><i class="fas fa-home "></i> Home</a>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="stationery.php"><i class="fas fa-swatchbook"></i> Stationery</a>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="library.php"><i class="fas fa-film"></i> Library</a>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="snacks.php"><i class="fas fa-cookie-bite"></i> Snacks</a>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="services.php"><i class="fas fa-wrench"></i> Services</a>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="wakala.php"><i class="fas fa-money-bill"></i> Wakala</a>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="electricity.php"><i class="fas fa-bolt"></i> Electricity</a>
                </li>
                <li class="mb-1 shadow-sm">
                    <a href="#"><i class="fas fa-cog"></i> Settings</a>
                </li>
            </ul>
        </nav>
<div id="main">