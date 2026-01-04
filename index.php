<!DOCTYPE html>

<?php

$ini = parse_ini_file('app.ini');
$starttime = $ini['start_time'];
$maxcount = $ini['max_count'];
$closed = $ini['Closed'];

if ($closed == "1")
{
    header('Location: closed.php');
    exit;
    
}

include 'db.php';


session_start();
$_SESSION['save'] = true;

date_default_timezone_set("Asia/Tokyo");
$currtime = date("YmdHis"); 

$starttime = str_replace(' ', '', $starttime);

 if ((int)$currtime < (int)$starttime)
 {
    header('Location: wait.php');
    exit;
 }
 
 
 //waitlist automation
 $sqlout = $conn->query("SELECT count(*) FROM `english_students`");
$row = mysqli_fetch_row($sqlout);
$totalcount = $row[0] ;

$showwait = ($totalcount>=$maxcount)?1:0;
$conn->close();
?>
<html>
    <head>
        <title>English class, Entry</title>
        <?php
        // Include the header assets (CSS)
        include 'header_assets.php';
        ?>
    </head>
    <body>
        <br>
        <div class="container bg-dark"><br>
        <h1 class="text-info">English, Softskill and Personality Development (Ambigapuram)</h1>
        <h2 class="text-primary" >Please provide your details</h2>
        <hr class="text-light">
        <?php
            if ($showwait===1)
            {
            echo '<h3><span style="border: 1px solid black; padding: 10px;background-color: yellow;">We have reached the maximum limit. We are accepting entries for Waitlist. 
            Waitlist will be confirmed against cancellations.<br> </span></h3>';
            }
        ?>
            <form action="process_reservation.php" method="post">
                <label for="studentname"  class="labelleftmargin">Full name</label>
                <input type="text" id="studentname" name="studentname" minlength="3" maxlength="45" class="ss" required >
                <label class="labelinfo"></label>
                <div class="fieldlinebreak"><br></div>

                <label for="gender"  class="labelleftmargin">Gender</label>
                <input name="gender" type="radio" id="gender" value="M" checked=checked"/> <label>Male</label>&nbsp;&nbsp;&nbsp;
                <input name="gender" type="radio" id="gender" value="F" />  <label>Female</label>
                <label class="labelinfo"></label>
                <div class="fieldlinebreak"><br></div>

                <label for="dateofbirth"  class="labelleftmargin">Date of Birth</label>
                <input type="date" id="dateofbirth" name="dateofbirth" required >
                <label class="labelinfo"></label>
                <div class="fieldlinebreak"><br></div>


                <label for="unistream"  class="labelleftmargin">Enter the graduation major</label>
                <input type="text" id="unistream" name="unistream" minlength="2" maxlength="45" class="ss"  >
                <label class="labelinfo">(e.g. BA, BCom, BSc, BE etc)</label>
                <div class="fieldlinebreak"><br></div>

                <label for="uniyear"  class="labelleftmargin">Current status of Uni</label>
                <input name="uniyear" type="radio" id="uniyear" value="1" checked=checked"/> <label>First year </label>&nbsp;&nbsp;&nbsp;
                <input name="uniyear" type="radio" id="uniyear" value="2" />  <label>Second year </label>&nbsp;&nbsp;&nbsp;
                <input name="uniyear" type="radio" id="uniyear" value="3" />  <label>Third year </label>&nbsp;&nbsp;&nbsp;
                <input name="uniyear" type="radio" id="uniyear" value="4" />  <label>Fourth year </label>&nbsp;&nbsp;&nbsp;
                <input name="uniyear" type="radio" id="uniyear" value="C" />  <label>Completed</label>
                <label class="labelinfo"></label>
                <div class="fieldlinebreak"><br></div>

                <label for="phone" class="labelleftmargin">Phone number</label>
                <input type="text" id="phone" name="phone" required maxlength="20">
                <label class="labelinfo">Enter the phone number with Whatapp</label>
                <div class="fieldlinebreak"><br></div>                

                <label for="email" class="labelleftmargin">Email</label>
                <input type="email" id="email" name="email" minlength="10" maxlength="100" >
                <label class="labelinfo">Enter email id , if available</label>
                <div class="fieldlinebreak"><br></div>
                <hr>

                <br>
                <label for="mothername"  class="labelleftmargin">Mother's name</label>
                <input type="text" id="mothername" name="mothername" minlength="3" maxlength="45" required >
                <label class="labelinfo">Enter the name of your mother</label>
                <div class="fieldlinebreak"><br></div>

                <label for="fathername"  class="labelleftmargin">Father's name</label>
                <input type="text" id="fathername" name="fathername" minlength="3" maxlength="45" required >
                <label class="labelinfo">Enter the name of your father</label>
                <div class="fieldlinebreak"><br></div>

                <h3>Address details</h3>
                <label for="street"  class="labelleftmargin">Street</label>
                <input name="street" type="radio" id="street" value="N" checked=checked"/> <label>North Street</label>&nbsp;&nbsp;&nbsp;
                <input name="street" type="radio" id="street" value="S" />  <label>South Street</label>
                <label class="labelinfo"></label>
                <div class="fieldlinebreak"><br></div>

                <label for="housenumber" class="labelleftmargin">House number</label>
                <input type="text" id="housenumber" name="housenumber" required maxlength="20">
                <label class="labelinfo"></label>
                <div class="fieldlinebreak"><br></div>                

                <div class="fieldlinebreak"><br></div>
        
                <input type="hidden" name="waitlist" value="<?php echo $showwait; ?>">
                <input type="submit" onclick="return validate();" value="Save" id="btnSave" class="buttonleftmargin btn btn-primary">  
                <hr class="text-light">
                <br>
                <span class="text-light">
                    <p>
                    Dear All <br>
                    I am planning this weekly class to improve the self confidence and build softskills.
                    This will help you in speaking with connfidence in English. This will also help you to prepare for interviews and hopefully secure a good job.<br><br>
                    There will be weekly one class for an hour.
                    <h3>Timing will be every sunday 6pm.</h3>
                    </p>
                    <p>Please enter all the details and i will get in touch with you.</p>
                </span>
            </form>        
        </div>
        
    </body> 
    
    <script>
    
        function validate(){
            return true;

        }
    
 </script>
    
</html>