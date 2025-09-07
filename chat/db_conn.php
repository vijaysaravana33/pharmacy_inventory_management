<?php
// Database connection details
$hostname = "localhost";
$username = "root";
$password = "";
$database = "pharmacy_management";
 
// Create a database connection
$conn = mysqli_connect($hostname, $username, $password, $database);
 
// Check the connection
try{
    $conn = new PDO("mysql:host=$hostname;dbname=$database",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    echo"Connection failed : ". $e->getMessage();
}

 