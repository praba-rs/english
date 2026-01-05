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
    <body class="bg-light">

        <div class="container mt-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">English, Softskill and Personality Development (Ambigapuram)</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-12 align-items-center">

                        <?php
                            if ($showwait===1)
                            {
                            echo '<h3><span style="border: 1px solid black; padding: 10px;background-color: yellow;">We have reached the maximum limit. We are accepting entries for Waitlist. 
                            Waitlist will be confirmed against cancellations.<br> </span></h3>';
                            }
                        ?>
                    </div>

                    <form action="process_reservation.php" method="post">

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="studentname" >Name</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Enter your name"  id="studentname" name="studentname" minlength="3" maxlength="45" required>
                            </div>
                        </div>            
                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="gender" >Gender</label>
                            <div class="col-md-9">
                                <input name="gender" type="radio" id="gender" value="M" checked=checked"/> <label>Male</label>&nbsp;&nbsp;&nbsp;
                                <input name="gender" type="radio" id="gender" value="F" />  <label>Female</label>
                            </div>
                        </div>            
                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="dateofbirth" >Date of Birth</label>
                            <div class="col-md-3">
                                <input type="date" class="form-control" id="dateofbirth" name="dateofbirth" >
                            </div>
                        </div>            
                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="unistream" >Enter the graduation major</label>
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="unistream" name="unistream" minlength="2" maxlength="45" placeholder="e.g BA, BCom, BSc, BE etc" required>
                            </div>
                        </div>            

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="uniyear" >Current status of Uni</label>
                            <div class="col-md-9">
                                <input name="uniyear" type="radio" id="uniyear" value="1" checked=checked"/> <label>First year </label>&nbsp;&nbsp;&nbsp;
                                <input name="uniyear" type="radio" id="uniyear" value="2" />  <label>Second year </label>&nbsp;&nbsp;&nbsp;
                                <input name="uniyear" type="radio" id="uniyear" value="3" />  <label>Third year </label>&nbsp;&nbsp;&nbsp;
                                <input name="uniyear" type="radio" id="uniyear" value="4" />  <label>Fourth year </label>&nbsp;&nbsp;&nbsp;
                                <input name="uniyear" type="radio" id="uniyear" value="C" />  <label>Completed</label>
                            </div>
                        </div>  

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="phone" >Phone number</label>
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="phone" name="phone" minlength="10" maxlength="20" placeholder="Enter the phone number with Whatapp" required>
                            </div>
                        </div>     

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="email" >Email</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" id="email" name="email" maxlength="100" placeholder="Enter email id , if available">
                            </div>
                        </div>     

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="mothername" >Mother's name</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" id="mothername" name="mothername" minlength="3" maxlength="45" placeholder="Enter the name of your mother">
                            </div>
                        </div>     

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="fathername" >Father's name</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" id="fathername" name="fathername" minlength="3" maxlength="45" placeholder="Enter the name of your father">
                            </div>
                        </div>     

                        <div class="row mb-12 align-items-center">
                            <h4>Address details</h4>
                        </div>   

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="street" >Street</label>
                            <div class="col-md-9">
                                <input name="street" type="radio" id="street" value="N" checked=checked"/> <label>North Street</label>&nbsp;&nbsp;&nbsp;
                                <input name="street" type="radio" id="street" value="S" />  <label>South Street</label>
                            </div>
                        </div>     

                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-bold" for="housenumber" >House number</label>
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="housenumber" name="housenumber" required maxlength="20 placeholder="Enter House number">
                            </div>
                        </div>     

                
                        <input type="hidden" name="waitlist" value="<?php echo $showwait; ?>">
                        <div class="row mb-3 align-items-center">
                            <div class="col-md-3">
                            </div> 
                            <div class="col-md-6">
                                <input type="submit" onclick="return validate();" value="Save" id="btnSave" class="btn btn-primary  w-100"> 
                            </div> 
                        </div>
                        <hr class="text-light">
                        <br>
                        <div class="row mb-12 align-items-center bg-info fs-4">
                                <p>
                                Dear All <br>
                                I am planning this weekly class to improve the self confidence and build softskills.
                                This will help you in speaking with connfidence in English. This will also help you to prepare for interviews and hopefully secure a good job.<br><br>
                                The class will be held once a week. Duration of class will be around an hour.
                                <h3>Timing will be every sunday 6pm.</h3>
                                </p>
                                <p>Please enter all the details and i will get in touch with you.</p>
                        </div>                 

                    </form>       

                </div>

            </div>
        </div>
        
    </body> 
    
    <script>
    
        function validate(){
            return true;

        }
    
 </script>
    
</html>