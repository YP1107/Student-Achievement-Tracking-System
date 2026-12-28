<?php
include 'connection.php'; 

session_start(); // Start the session

// Check if the user is not logged in or if the logged-in status is false
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    // Redirect to the login page
    header('location: loginlanding.php');
    exit(); // Stop further execution
}

// Get the username of the logged-in user
$loggedInUsername = $_SESSION['username'];

// Retrieve rollno from the login table based on the username
$rollnoQuery = "SELECT rollno FROM login WHERE username = '$loggedInUsername'";
$rollnoResult = mysqli_query($conn, $rollnoQuery);

// Initialize variables to store student details
$fullName = "Please fill the forms.";
$rollNo = "Please fill the forms.";
$year = "Please fill the forms.";
$batch = "Please fill the forms.";
$section = "Please fill the forms.";
$contactNo = "Please fill the forms.";
$email = "Please fill the forms.";

// Check if the rollno exists in both tables
if ($rollnoResult && mysqli_num_rows($rollnoResult) > 0) {
    // Fetch the rollno
    $row = mysqli_fetch_assoc($rollnoResult);
    $rollno = $row['rollno'];
    
    // Retrieve data from the studentdashy table based on the rollno
    $studentQuery = "SELECT * FROM studentdashy WHERE rollno = '$rollno'";
    $studentResult = mysqli_query($conn, $studentQuery);
    // Check if data exists in the studentdashy table
    if ($studentResult && mysqli_num_rows($studentResult) > 0) {
        // Data exists in the studentdashy table, fetch and display student details
        $row = mysqli_fetch_assoc($studentResult);
        // Access each column data
        $fullName = $row['firstname'] . ' ' . $row['lastname'];
        $rollNo = $row['rollno'];
        $year = $row['year'];
        $batch = $row['batch'];
        $section = $row['section'];
        $contactNo = $row['contactno'];
        $email = $row['email'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="newstudentdashboard.css">
<title>Student Dashboard</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Custom CSS -->
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-sm">
    <div class="container-fluid">
        <a class="navbar-brand mb-0 fs-2" href="#">
            <img src="img/raitWlogo.png" alt="Logo" height="100" class="d-inline-block align-text-middle" />
            <img src="img/u.png" alt="Image 2 description" height="100" class="center" style="padding: 10px 10px; ">
        </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page"></a>
                </li>
                
        </div>

        <!-- Profile and Logout Buttons -->
        <div class="profile-btns">
            
            <button class="styled-button" onclick="window.location.href='newstudentdashboard.php'">Dashboard</button>
            <button class="styled-button" onclick="window.location.href='profile.php'">Profile</button>
            <button class="styled-button" onclick="window.location.href='logout.php'">Logout</button>

        </div>
    </div>
</nav>
<div class="dashboardstu">
    <h1>Student Dashboard</h1>
        
</div>
<div class="container">
    <div class="row">
        <!-- Student Details Column -->
        <div class="col-md-4">
            <div class="column-design">
                <div class="red-strip">Student Details</div>
                <div class="profile-info">
                    <img src="plchldr.png" width="90" height="90" class="img-fluid rounded-circle img-thumbnail round-photo profile-photo">
                    <p class ="<?php echo 'contact-info">Name: ' . $fullName; ?></p>
                    <p class="contact-info">Roll no: <?php echo $rollNo; ?></p>
                    <p class="contact-info">Year: <?php echo $year; ?></p>
                    <p class="contact-info">Batch: <?php echo $batch; ?></p>
                    <p class="contact-info">Section: <?php echo $section; ?></p>
                </div>
            </div>
            <div class="column-design">
                <div class="subheading">Contact Information</div>
                <div class="batch-info">
                    <p class="contact-info">Contact No: <?php echo $contactNo; ?></p>
                    <p class="contact-info">Email: <?php echo $email; ?></p>
                </div>
            </div>
        </div>
        <!-- Academic Details Column -->
        <div class="col-md-8 academic-details-column">
            <div class="column-design">
                <div class="red-strip">Academic Details</div>
                <!-- Add your academic details content here -->
                <div class="cgpa-container">
                    <p><strong>Current CGPA: 8.79</strong></p>
                </div>
                <canvas id="semesterPerformanceChart" width="400" height="200"></canvas>
            </div>
            <div class="column-design">
                <div class="subheading mt-4">Certificates</div>
                <div class="certificate">
                    <h4 class="certificate-heading">Python Certificate</h4>
                    <p class="certificate-details">Issued by Python Institute</p>
                    <p class="certificate-date">Date of Issue: March 2024</p>
                </div>
                <div class="certificate">
                    <h4 class="certificate-heading">Java Certificate</h4>
                    <p class="certificate-details">Issued by Java Institute</p>
                    <p class="certificate-date">Date of Issue: April 2024</p>
                </div>
            </div>
            <div class="column-design">
                <div class="subheading mt-4">Internship</div>
                <div class="internship">
                    <h4 class="internship-heading">Software Engineering Intern</h4>
                    <p class="internship-details">Company: ABC Tech Solutions</p>
                    <p class="internship-date">Duration: June 2023 - August 2023</p>
                </div>
                <div class="internship">
                    <h4 class="internship-heading">Data Analyst Intern</h4>
                    <p class="internship-details">Company: XYZ Analytics</p>
                    <p class="internship-date">Duration: May 2023 - July 2023</p>
                </div>
            </div>
            <div class="column-design">
                <div class="subheading mt-4">Higher studies</div>
                <div class="internship">
                    <h4 class="internship-heading">MBA in Finance</h4>
                    <p class="internship-details">College: ABC Tech intitute</p>
                    <p class="internship-date">Duration: June 2021 - August 2023</p>
                </div>
                <div class="internship">
                    <h4 class="internship-heading">MS</h4>
                    <p class="internship-details">College: XYZ INstitute</p>
                    <p class="internship-date">Duration: May 2021- July 2023</p>
                </div>
        </div>
    </div>
</div>

    </div>
</div>



        

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-kpG2ZckstBTVHf6CzP6p89gQ0t/3ySRVbRjq4vE+oG+SrK5tza3zrSN6U5Tk2ScD" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-mz/gpVYkZQ3z6oa3et75OU9J0o9kwy4SygYhpgrZ4R1XxRmygBGtJ0W/JmZq6+Xw" crossorigin="anonymous"></script>

<script>
// Dummy data for semester performance
const semesterLabels = ['Semester 1', 'Semester 2', 'Semester 3', 'Semester 4', 'Semester 5', 'Semester 6', 'Semester 7', 'Semester 8'];
const performanceData = [8.5, 8.7, 8.9, 9.0, 8.8, 8.6, 8.7, 8.9];
const colors = ['#FF5733', '#36A2EB', '#4BC0C0']; // Red, Blue, Orange

// Create bar chart
var ctx = document.getElementById('semesterPerformanceChart').getContext('2d');
var semesterPerformanceChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: semesterLabels,
        datasets: [{
            label: 'CGPA',
            data: performanceData,
            backgroundColor: colors, // Bar color
            borderColor: 'rgba(0, 0, 0, 0.2)', // Border color
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        },
        animation: {
            duration: 2000 // Transition duration in milliseconds
        }
    }
});
</script>

</body>
</html>