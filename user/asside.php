<?php session_start();
if (!$_SESSION['Uname2']) {
    echo '<script>window.location.href = "../index.php";</script>';
    exit();
}
include '../Assets/includes/connection.php';
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>judy.com</title>
    <script src="../assets/sweetalert2/jquery-3.4.1.min.js"></script>
    <script src="../assets/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="../assets/airdatepicker/dist/js/datepicker.min.js"></script>
    <script src="../assets/airdatepicker/dist/js/i18n/datepicker.en.js"></script>
    <link rel="stylesheet" type="text/css" href="../Assets/DataTables/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../Assets/bootstrap-5.0.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../Assets/Vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../Assets/css/master.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../assets/airdatepicker/dist/css/datepicker.min.css">
</head>

<body>
    <nav id="mySidenav" class="active sidenav">
        <ul class="list-unstyled components">
            <li>
                <div class="mb-1" style="text-align: center;">
                    <img src="../assets/img/logo/judy.ico" alt="profile" style="width: 30%;">
                </div>
                <div class="text-center text-white mb-1">
                    <?php echo 'JUDY STATIONERY STORE' ?>
                </div><hr>
            </li>
            <li class="mb-1 shadow-sm">
                <a href="dashboard.php"><i class="fas fa-home"></i> Home</a>
            </li>
            <li class="mb-1 dropdown shadow-sm">
                <a href="#" class="dropdown-toggle" id="purchasesDropdown" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fas fa-shopping-cart"></i> Purchases
                </a>
                <ul class="dropdown-menu border-0 shadow-sm p-0 rounded-0" aria-labelledby="purchasesDropdown">
                    <li><a class="dropdown-item" href="saleStationary.php?category=stationery"><i class="fas fa-swatchbook"></i> Stationery</a></li>
                    <li><a class="dropdown-item" href="purchases.php?category=library"><i class="fas fa-film"></i> Library</a></li>
                    <li><a class="dropdown-item" href="purchases.php?category=snacks"><i class="fas fa-cookie-bite"></i> Snacks</a></li>
                </ul>
            </li>
            <li class="mb-1 shadow-sm">
                <a href="customers.php"><i class="fas fa-users"></i> Customers</a>
            </li>
        </ul>
    </nav>
    <div id="main">
</body>