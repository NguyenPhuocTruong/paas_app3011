<?php 
    $mysqli = new mysqli("localhost", "root", "", "paas_test_db"); 
    if ($mysqli->connect_errno) die("Connection failed: " . $mysqli->connect_error);
?>