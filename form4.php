<?php
// Establish database connection
include("connection.php");

// Start session
session_start();

// Check if the user is not logged in or if the logged-in status is false
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    // Redirect to the login page
    header('location: loginlanding.php');
    exit(); // Stop further execution
}

// Fetch roll number from session
$rollno = $_SESSION['rollno'];

// Fetch higher studies data if exists
$sql_higher_studies = "SELECT * FROM higherstudies WHERE hrollno = ?";
$stmt_higher_studies = $conn->prepare($sql_higher_studies);
$stmt_higher_studies->bind_param("s", $rollno);
$stmt_higher_studies->execute();
$result_higher_studies = $stmt_higher_studies->get_result();
$higher_studies_row = $result_higher_studies->fetch_assoc();

// Fetch placement data if exists
$sql_placement = "SELECT * FROM placement WHERE prollno = ?";
$stmt_placement = $conn->prepare($sql_placement);
$stmt_placement->bind_param("s", $rollno);
$stmt_placement->execute();
$result_placement = $stmt_placement->get_result();
$placement_row = $result_placement->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Higher Studies Details
    $institute_name = $_POST['institutename'];
    $course_name = $_POST['coursename'];
    $duration = $_POST['duration'];

    // Placement Details
    $company_name = $_POST['companyname'];
    $job_position = $_POST['position'];
    $package = $_POST['package'];

    // Update or insert higher studies details
    // Check if the higher studies record already exists
    $sql_check_higher_studies = "SELECT * FROM higherstudies WHERE hrollno = ?";
    $stmt_check_higher_studies = $conn->prepare($sql_check_higher_studies);
    $stmt_check_higher_studies->bind_param("s", $rollno);
    $stmt_check_higher_studies->execute();
    $result_check_higher_studies = $stmt_check_higher_studies->get_result();

    if ($result_check_higher_studies->num_rows > 0) {
        // Higher studies record exists, update the record
        $sql_update_higher_studies = "UPDATE higherstudies SET institutename=?, coursename=?, duration=? WHERE hrollno = ?";
        $stmt_update_higher_studies = $conn->prepare($sql_update_higher_studies);
        $stmt_update_higher_studies->bind_param("ssss", $institute_name, $course_name, $duration, $rollno);
        $stmt_update_higher_studies->execute();
    } else {
        // Higher studies record doesn't exist, insert new record
        $sql_insert_higher_studies = "INSERT INTO higherstudies (institutename, coursename, duration, hrollno)
                        VALUES (?, ?, ?, ?)";
        $stmt_insert_higher_studies = $conn->prepare($sql_insert_higher_studies);
        $stmt_insert_higher_studies->bind_param("ssss", $institute_name, $course_name, $duration, $rollno);
        $stmt_insert_higher_studies->execute();
    }

    // Update or insert placement details
    // Check if the placement record already exists
    $sql_check_placement = "SELECT * FROM placement WHERE prollno = ?";
    $stmt_check_placement = $conn->prepare($sql_check_placement);
    $stmt_check_placement->bind_param("s", $rollno);
    $stmt_check_placement->execute();
    $result_check_placement = $stmt_check_placement->get_result();

    if ($result_check_placement->num_rows > 0) {
        // Placement record exists, update the record
        $sql_update_placement = "UPDATE placement SET companyname=?, position=?, package=? WHERE prollno = ?";
        $stmt_update_placement = $conn->prepare($sql_update_placement);
        $stmt_update_placement->bind_param("ssss", $company_name, $job_position, $package, $rollno);
        $stmt_update_placement->execute();
    } else {
        // Placement record doesn't exist, insert new record
        $sql_insert_placement = "INSERT INTO placement (companyname, position, package, prollno)
                        VALUES (?, ?, ?, ?)";
        $stmt_insert_placement = $conn->prepare($sql_insert_placement);
        $stmt_insert_placement->bind_param("ssss", $company_name, $job_position, $package, $rollno);
        $stmt_insert_placement->execute();
    }

    // Redirect to this page to prevent form resubmission on refresh
    header('location: form4.php?success=true');
    exit();
}

// Check if success parameter is set in the URL
if (isset($_GET['success']) && $_GET['success'] === 'true') {
    $success_message = "Details submitted successfully!";
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Form 4</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
          crossorigin="anonymous" />
    <link rel="stylesheet" type="text/css" href="formstyle.css">
    <style>
        /* Highlight only the message area */
        .alert-message {
            background-color: #d4edda;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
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
<main>
    <div class="bg-light p-3">
        <h1 class="text-center">Student Form</h1>
        <div class="container">
            <?php if (isset($success_message)) : ?>
                <div class="alert alert-success alert-message mb-3 text-center">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form id="studentForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <fieldset class="mb-3">
                            <h2>Higher Studies (For BE students only)</h2>
                            <div class="mb-3">
                                <label for="institutename" class="form-label">Education Institute</label>
                                <input type="text" class="form-control" id="institutename" name="institutename" placeholder="Institute Name" required value="<?php echo isset($higher_studies_row['institutename']) ? $higher_studies_row['institutename'] : ''; ?>" >
                            </div>
                            <div class="mb-3">
                                <label for="coursename" class="form-label">Course Name</label>
                                <input type="text" class="form-control" id="coursename" name="coursename" placeholder="Ex: M.Tech in xyz" required value="<?php echo isset($higher_studies_row['coursename']) ? $higher_studies_row['coursename'] : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="duration" class="form-label">Length of Course</label>
                                <input type="text" class="form-control" id="duration" name="duration" placeholder="Ex: 2 years" required value="<?php echo isset($higher_studies_row['duration']) ? $higher_studies_row['duration'] : ''; ?>">
                            </div>
                        </fieldset>
                        <fieldset class="mb-3">
                            <h2>Placement Details</h2>
                            <div class="mb-3">
                                <label for="companyname" class="form-label">Company</label>
                                <input type="text" class="form-control" id="companyname" name="companyname" placeholder="Company Name" required value="<?php echo isset($placement_row['companyname']) ? $placement_row['companyname'] : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="position" class="form-label">Job Position</label>
                                <input type="text" class="form-control" id="position" name="position" placeholder="Ex: Software Engineer" required value="<?php echo isset($placement_row['position']) ? $placement_row['position'] : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="package" class="form-label">Package</label>
                                <input type="text" class="form-control" id="package" name="package" placeholder="Ex: 5 lpa" required value="<?php echo isset($placement_row['package']) ? $placement_row['package'] : ''; ?>">
                            </div>
                        </fieldset>
                        <center><button class="styled-button" onclick="window.location.href='newstudentdashboard.php'" style="background-color: #dc3545; color: #fff; border: 2px solid #dc3545; border-radius: 5px;">Submit</button></center>
                        
                        <br><br>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<footer>
    <!-- place footer here -->
</footer>
<!-- Bootstrap JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
<script src="formscript.js"></script>
</body>
</html>
