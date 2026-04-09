<?php
$host     = 'localhost';
$db_user  = 'root';
$db_pass  = '';        // renamed: was $password (conflicted with login form)
$database = 'mydb';

$conn = mysqli_connect($host, $db_user, $db_pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>