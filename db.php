<?php
$servername = "sql100.infinityfree.com";  // DB host
$username   = "if0_40644895";              // DB username
$password   = "YQMFsWJK4qZFqh1";     // replace with your actual vPanel password
$dbname = "if0_40644895_login";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
