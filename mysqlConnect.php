<?php 
    $mysqli = new mysqli("localhost", "root", "", "paas_test_db"); 
    if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);
?>