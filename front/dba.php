<?php
$host = "127.0.0.1";
$username = "elit_admin";
$password = "#EliteWorldPro#1234";
$dbname = "elit_eliteworld_trial";
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
 

?>