<?php
$servername = "localhost:3302";
$username = "prabha";  
$password = "yat9045";  
$dbname = "common_booking";

// $servername = "localhost:3306";
// $username = "tabehbss_ambenglish";  
// $password = "goFattall63!";  
// $dbname = "tabehbss_ambigapuram_english";


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
