<?php
$servername = "localhost";
$username = "root";
$password = "";
$databasename = "Judy";
$conn = mysqli_connect( $servername, $username, $password, $databasename );
//Check connection
if ( $conn->connect_error ) {
  die( "connection failed:"
    . $conn->connect_error );
}
?>