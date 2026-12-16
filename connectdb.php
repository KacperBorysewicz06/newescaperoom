<?php
    $db = new PDO("mysql:host=localhost;dbname=escaperoom", "root", "");


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "escaperoom";
try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Connected successfully";
} 
catch(PDOException $e) 
{
  echo "Connection failed: " . $e->getMessage();
}
?>

