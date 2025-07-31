<?php session_start(); ?>
<link rel="stylesheet" href="../assets/css/auth.css">
<link rel="stylesheet" type="text/css" href="assets/bootstrap-5.0.2/css/bootstrap.min.css">

<body>
	<?php
	if (session_destroy()) {
		echo '<script src="../assets/sweetalert2/jquery-3.4.1.min.js"></script>;';
		echo '<script src="../assets/sweetalert2/sweetalert2.all.min.js"></script>;';
	echo '<script type="text/javascript"> 
	$(document).ready(function(){
	swal.fire({
    position:"center",
    toast: true,
		width: 250,
		type:"success",
		title: "Loged out successully!",
		showConfirmButton: false,
		timer: 5000,
		timerProgressBar: false,
      }).then(function(){
        window.location.href = "../index.php";
      });
    });

	</script>';
	}
	?>
</body>