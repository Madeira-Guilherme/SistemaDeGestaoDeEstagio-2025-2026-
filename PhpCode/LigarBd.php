<?php
$servername = "localhost";
$username = "root";
$password = "mysql";
$dbname = "ge";

// Create connection
$ligarBD = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$ligarBD) {
    die("Connection failed: " . mysqli_connect_error());
}
?>