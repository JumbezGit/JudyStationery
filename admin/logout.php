<?php  	session_start(); ?>
<body style="background-image: url('../../assets/img/backgrounds/authBackground.jpg');
    background-color: #f4f4f4;
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: cover;">
	<?php
if (session_destroy()) {
	echo'<script src="../assets/sweetalert2/jquery-3.4.1.min.js"></script>;';
	echo'<script src="../assets/sweetalert2/sweetalert2.all.min.js"></script>;';
	echo '<script type="text/javascript"> 
	$(document).ready(function(){
	  swal.fire({
		toast: true,
		width: 250,
		type:"success",
		title: " Good bye",
		showConfirmButton: false,
		timer: 2000,
		timerProgressBar: true,
	  }).then(function(){
		window.location.href = "../index.php";
	  });
	});
	</script>';
}
?>
</body>
	
 