<?php
// Include the database connection
include 'db.php';


include 'tools.php';
$ini = parse_ini_file('app.ini');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$studentname = $_POST['studentname'];
$gender = $_POST['gender'];
$dateofbirth = $_POST['dateofbirth'];
$mothername = $_POST['mothername'];
$fathername = $_POST['fathername'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$unistream = $_POST['unistream'];
$uniyear = $_POST['uniyear'];
$addressstreet = $_POST['street'];
$addresshousenumber = $_POST['housenumber'];

$querystatus = TRUE;

$sql = "INSERT INTO english_students (`student_name`,
`gender`,
`dateofbirth`,
`university_stream`,
`university_year`,
`phone`,
`emailid`,
`mother_name`,
`father_name`,
`asmbigapuram_street`,
`house_number`) VALUES 
('$studentname', '$gender', '$dateofbirth', 
'$unistream','$uniyear', '$phone','$email', '$mothername','$fathername','$addressstreet','$addresshousenumber')";
try{
    $querystatus=$conn->query($sql);
}
catch(Exception $e) {
    echo "<br><br><h2>Duplicate entry not allowed<br>Name:$studentname</h2>";
    echo "<br><br><h2$e</h2>";
  }

if ($querystatus === TRUE) {
    echo "<div style='margin-left:200px; width:100%;'><br><br><br><h2>Thank you for the details</h2> </br></br>
    <br><h3>Data entered are as below</h3><br>Name: $studentname<br>
        Date of Birth:$dateofbirth<br>
        Mother's name:$mothername<br>
        Father's name:$fathername<br>
        Email:$email<br>
        Phone:$phone<br>

        <div>";
} 


if ($querystatus === FALSE)
{
    echo "Error: " . $conn->error;
}

$conn->close();


  
?>
