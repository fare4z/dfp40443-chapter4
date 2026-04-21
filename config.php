<?php

$host = "localhost";
$user = "root";
$password = "";
$db_name = "chapter4";

// create connection

$conn = new mysqli($host,$user,$password, $db_name);

if ($conn->connect_error) {
    die("DB connection error: " .$conn->connect_error);
}


