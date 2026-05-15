<?php
$hostname = "localhost";
$user = "root";
$password = "";
$database_name = "web_salma";

$db = new mysqli($hostname, $user, $password, $database_name);
//OOP

if($db->connect_error) {
    echo "database tidak terkoneksi";
    die("error: ". $db->connect_error);
}
?>