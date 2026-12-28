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

// Fetch and display academic details
function displayAcademicDetails($conn, $rollno)
{
    // Query to fetch academic details data
    $query = "SELECT * FROM academicdetails WHERE arollno = '$rollno'";
    $result = mysqli_query($conn, $query);

    echo "<table class='table table-striped table-hover'>
            <thead>
                <tr>
                    <th scope='col'>10th Percentage</th>
                    <th scope='col'>10th Board</th>
                    <th scope='col'>10th File Name</th>
                    <th scope='col'>12th Percentage</th>
                    <th scope='col'>12th Board</th>
                    <th scope='col'>12th File Name</th>
                </tr>
            </thead>
            <tbody>";

    if (mysqli_num_rows($result) > 0) {
        // Output data of each row
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['10percentage'] . "</td>";
            echo "<td>" . $row['10thboard'] . "</td>";
            echo "<td>" . $row['10filepdf'] . "</td>";
            echo "<td>" . $row['12percentage'] . "</td>";
            echo "<td>" . $row['12thboard'] . "</td>";
            echo "<td>" . $row['12filepdf'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No academic details found.</td></tr>";
    }

    echo "</tbody></table>";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if file was uploaded without errors for 10th certificate
    if (isset($_FILES["10certificate"]) && $_FILES["10certificate"]["error"] == 0 && !empty($_FILES["10certificate"]["name"])) {
        $target_dir = "uploads/academic/10th/";
        $target_file = $target_dir . basename($_FILES["10certificate"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file already exists
        if (file_exists($target_file)) {
            echo "Sorry, file already exists.";
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES["10certificate"]["size"] > 500000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow only certain file formats
        if ($imageFileType != "pdf" && $imageFileType != "doc" && $imageFileType != "docx") {
            echo "Sorry, only PDF, DOC, DOCX files are allowed.";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            // Upload the file
            if (move_uploaded_file($_FILES["10certificate"]["tmp_name"], $target_file)) {
                // File uploaded successfully, now insert or update data in the database
                $percentage10 = $_POST['10percentage'];
                $board10 = $_POST['10thboard'];

                // Insert or update data in the database
                $sql = "INSERT INTO academicdetails (arollno, 10percentage, 10thboard, 10filepdf, 10filefath) 
                        VALUES ('$rollno', '$percentage10', '$board10', '".basename($_FILES["10certificate"]["name"])."', '$target_file')
                        ON DUPLICATE KEY UPDATE 10percentage='$percentage10', 10thboard='$board10', 10filepdf='".basename($_FILES["10certificate"]["name"])."', 10filefath='$target_file'";
                if (mysqli_query($conn, $sql)) {
                    echo "Data inserted or updated successfully for 10th details.";
                } else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
                }
            } else {
                echo "Sorry, there was an error uploading your file for 10th certificate.";
            }
        }
    } else {
        echo "No file uploaded for 10th certificate.";
    }

// Process 12th certificate form submission
if (isset($_POST['12percentage'])) {
    // Extract form data
    $percentage12 = $_POST['12percentage'];
    $board12 = $_POST['12thboard'];

    // Check if file was uploaded without errors for 12th certificate
    if (isset($_FILES["12certificate"]) && $_FILES["12certificate"]["error"] == 0 && !empty($_FILES["12certificate"]["name"])) {
        $target_dir = "uploads/academic/12th/";
        $target_file = $target_dir . basename($_FILES["12certificate"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check file size
        if ($_FILES["12certificate"]["size"] > 500000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow only certain file formats
        if ($imageFileType != "pdf" && $imageFileType != "doc" && $imageFileType != "docx") {
            echo "Sorry, only PDF, DOC, DOCX files are allowed.";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            // Upload the file
            if (move_uploaded_file($_FILES["12certificate"]["tmp_name"], $target_file)) {
                // File uploaded successfully, now insert or update data in the database

                // Insert or update data in the database
                $sql = "INSERT INTO academicdetails (arollno, 12percentage, 12thboard, 12filepdf, 12filepath) 
                        VALUES ('$rollno', '$percentage12', '$board12', '".basename($_FILES["12certificate"]["name"])."', '$target_file')
                        ON DUPLICATE KEY UPDATE 12percentage='$percentage12', 12thboard='$board12', 12filepdf='".basename($_FILES["12certificate"]["name"])."', 12filepath='$target_file'";
                if (mysqli_query($conn, $sql)) {
                    echo "Data inserted or updated successfully for 12th details.";
                } else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
                }
            } else {
                echo "Sorry, there was an error uploading your file for 12th certificate.";
            }
        }
    } else {
        echo "No file uploaded for 12th certificate.";
    }
}
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Form 3</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
    <link rel="stylesheet" type="text/css" href="formstyle.css">
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-sm">
        <div class="container-fluid">
            <a class="navbar-brand mb-0 fs-2" href="#">
                <img src="img/raitWlogo.png" alt="Logo" height="100"
                    class="d-inline-block align-text-middle" />
                <img src="img/u.png" alt="Image 2 description" height="100" class="center"
                    style="padding: 10px 10px; ">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page"></a>
                    </li>
                </ul>
            </div>

            <!-- Profile and Logout Buttons -->
            <div class="profile-btns">
                <button class="styled-button"
                    onclick="window.location.href='newstudentdashboard.php'">Dashboard</button>
                <button class="styled-button"
                    onclick="window.location.href='profile.php'">Profile</button>
                <button class="styled-button"
                    onclick="window.location.href='logout.php'">Logout</button>
            </div>
        </div>
    </nav>
    <main>
        <div class="bg-light p-3">
            <div class="container">
                <h2>Academic Details</h2>
                <!-- Academic details table -->
                <?php displayAcademicDetails($conn, $rollno); ?>

                <!-- Academic details form -->
                <form method="POST" enctype="multipart/form-data">
                    <!-- 10th academic details form fields -->
                    <fieldset class="mb-3 row academic-section">
                        <div class="form-list">
                            <div class="form-row" style="padding-top: 25px;">
                                <label for="10percentage" class="col-4 col-form-label">10th Percentage</label>
                                <div class="form-group mb-3 col-4">
                                    <input type="text" class="form-control" name="10percentage"
                                        placeholder="Percentage"/>
                                </div>
                                <div class="form-group mb-3 col-4">
                                    <input type="text" class="form-control" name="10thboard"
                                        placeholder="10th Board"/>
                                </div>
                                <div class="form-group">
                                    <label for="10certificate" class="col-form-label">10th Certificate:</label>
                                    <input type="file" class="col-4" name="10certificate">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <!-- 12th academic details form fields -->
                    <fieldset class="mb-3 row academic-section">
                        <div class="form-list">
                            <div class="form-row" style="padding-top: 25px;">
                                <label for="12percentage" class="col-4 col-form-label">12th Percentage</label>
                                <div class="form-group mb-3 col-4">
                                    <input type="text" class="form-control" name="12percentage"
                                        placeholder="Percentage"/>
                                </div>
                                <div class="form-group mb-3 col-4">
                                    <input type="text" class="form-control" name="12thboard"
                                        placeholder="12th Board"/>
                                </div>
                                <div class="form-group">
                                    <label for="12certificate" class="col-form-label">12th Certificate:</label>
                                    <input type="file" class="col-4" name="12certificate">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button type="submit" class="styled-button"
                            style="background-color: #dc3545; color: #fff; border: 2px solid #dc3545; border-radius: 5px;">Submit</button>
                    </div>
                </form>
            </div>
        </div>
                        <hr>
                        <h3>University Progress</h3>
                        <div class="row">
                            <!-- Semester 1 -->
                            <fieldset class="mb-3 col-sm-6 sem-1-section">
                                <h4>Semester 1</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="certificate1" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="certificate1">
                                </div>
                                <div class="sem-1-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode1" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-8 form-control" id="courseCode1" placeholder="FEC101">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle1" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle1" placeholder="Engineering Mathematics-1">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints1" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints1" placeholder="10.0" max="10">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail1" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail1">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-1-list')">Add Course</button>
                                            </div>
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        
                            <!-- Semester 2 -->
                            <fieldset class="mb-3 col-sm-6 sem-2-section">
                                <h4>Semester 2</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="certificate2" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="certificate2">
                                </div>
                                <div class="sem-2-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="FEC201">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle2" placeholder="Engineering Mathematics-2">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail2">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-2-list')">Add Course</button>
                                            </div>
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        
                        <div class="row">
                            <!-- Semester 3 -->
                            <fieldset class="mb-3 col-sm-6 sem-3-section">
                                <h4>Semester 3</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="certificate2" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="certificate2">
                                </div>
                                <div class="sem-3-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC301">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle2" placeholder="Engineering Mathematics-3">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail2">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-3-list')">Add Course</button>
                                            </div>
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        
                            <!-- Semester 4 -->
                            <fieldset class="mb-3 col-sm-6 sem-4-section">
                                <h4>Semester 4</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="certificate2" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="certificate2">
                                </div>
                                <div class="sem-4-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC401">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle2" placeholder="Discrete Mathematics">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail2">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-4-list')">Add Course</button>
                                            </div>
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        
                        <div class="row">
                            <!-- Semester 5 -->
                            <fieldset class="mb-3 col-sm-6 sem-5-section">
                                <h4>Semester 5</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="">
                                </div>
                                <div class="sem-5-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC501">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle2" placeholder="Software Engineering">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail2">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-5-list')">Add Course</button>
                                            </div>
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        
                            <!-- Semester 6 -->
                            <fieldset class="mb-3 col-sm-6 sem-6-section">
                                <h4>Semester 6</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="certificate2" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="certificate2">
                                </div>
                                <div class="sem-6-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC601">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle2" placeholder="Machine Learning">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail2">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-6-list')">Add Course</button>
                                            </div>
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="row">
                            <!-- Semester 7 -->
                            <fieldset class="mb-3 col-sm-6 sem-7-section">
                                <h4>Semester 7</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="">
                                </div>
                                <div class="sem-7-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC701">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle2" placeholder="Distributed Computing">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail2">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-7-list')">Add Course</button>
                                            </div>
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        
                            <!-- Semester 8 -->
                            <fieldset class="mb-3 col-sm-6 sem-6-section">
                                <h4>Semester 8</h4>
                                <div class="form-group">
                                    <label for="" class="col-form-label">S.G.P.A:</label>
                                    <input type="number" class="col-3" id="" placeholder="9.50"><br>
                                    <label for="certificate2" class="col-form-label">Result Certificate:</label>
                                    <input type="file" class="col-6" id="certificate2">
                                </div>
                                <div class="sem-8-list">
                                    <div class="form-row" style="padding-top: 25px;">
                                        <div class="form-group mb-3 col-6">
                                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEP801">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                                            <input type="text" class="form-control" id="courseTitle2" placeholder="Major Project/Internship">
                                        </div>
                                        <div class="form-group col-6">
                                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                                        </div>
                                        <div class="form-group mb-3 col-6">
                                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                                            <select class="form-select form-select-lg" id="passFail2">
                                                <option selected value="">Pass</option>
                                                <option value="">Fail</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-6 col-md-3">
                                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </fieldset>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="form-group col-3">
                                <h4>Live KTs</h4>
                                <input type="number" class="form-control" id="ktCount" placeholder="0" required>
                                <h4>Dead KTs</h4>
                                <input type="number" class="form-control" id="ktCount" placeholder="0" required>
                                <h4>Total Number of KTs</h4>
                                <input type="number" class="form-control" id="ktCount" placeholder="0" required>
                                <h4>C.G.P.A</h4>
                                <input type="number" class="form-control" id="ktCount" placeholder="9.00" max="10" required>
                            </div>
                        </div>
                        <hr>
                        <fieldset class="mb-3 row exams-section">
                            <h2>Competitive Exams</h2>
                            <div class="Exam-form-list">
                                <div class="form-row" style="padding-top: 25px;">
                                    <div class="form-group mb-3 col-4">
                                        <label for="ExamName" class="col-4 col-form-label">Exam</label>
                                        <input type="text" class="col-4 form-control" placeholder="Exam Name"/>
                                    </div>
                                    <div class="form-group mb-3 col-4">
                                        <label for="ExamName" class="col-4 col-form-label">Percentile</label>
                                        <input type="number" class="col-4 form-control" placeholder="%"/>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-6 col-md-3">
                                            <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.Exam-form-list')">Add Exam</button>
                                        </div>
                                        <div class="form-group col-6 col-md-3">
                                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <br>
                        <div class="d-grid gap-2 col-6 mx-auto">
                            <div class="offset-sm-4 col-sm-8">
                                <button type="submit" class="btn btn-primary" style="font-size: x-large;">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Templates -->
            <!-- Sem 1 -->
            <div id="sem-1-template" style="display: none;">
                <div class="form-row" style="padding-top: 25px;">
                    <div class="form-group mb-3 col-6">
                        <label for="" class="col-6 col-form-label">Course Code</label>
                        <input type="text" class="col-6 form-control" placeholder="FEC101" />
                    </div>
                    <div class="form-group col-6">
                        <label for="" class="col-form-label">Course Title</label>
                        <input type="text" class="form-control" id="" placeholder="Engineering Mathematics-1"/>
                    </div>
                    <div class="form-group col-6">
                        <label for="" class="col-form-label">Grade Points (G.P)</label>
                        <input type="number" class="form-control" id="" placeholder="10.0" max="10"/>
                    </div>
                    <div class="form-group mb-3 col-6">
                        <label for="" class="col-form-label">Pass/Fail</label>
                        <select
                            class="form-select form-select-lg"
                            name=""
                            id=""
                            placeholder="Select One"
                        >
                            <option selected value="">Pass</option>
                            <option value="">Fail</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-1-list')">Add Course</button>
                        </div>
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sem 2 -->
            <div id="sem-2-template" style="display: none;">
                <div class="form-row" style="padding-top: 25px;">
                    <div class="form-group mb-3 col-6">
                        <label for="" class="col-6 col-form-label">Course Code</label>
                        <input type="text" class="col-6 form-control" placeholder="FEC201" />
                    </div>
                    <div class="form-group col-6">
                        <label for="" class="col-form-label">Course Title</label>
                        <input type="text" class="form-control" id="" placeholder="Engineering Mathematics-2"/>
                    </div>
                    <div class="form-group col-6">
                        <label for="" class="col-form-label">Grade Points (G.P)</label>
                        <input type="number" class="form-control" id="" placeholder="10.0" max="10"/>
                    </div>
                    <div class="form-group mb-3 col-6">
                        <label for="" class="col-form-label">Pass/Fail</label>
                        <select
                            class="form-select form-select-lg"
                            name=""
                            id=""
                            placeholder="Select One"
                        >
                            <option selected value="">Pass</option>
                            <option value="">Fail</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-2-list')">Add Course</button>
                        </div>
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sem 3 -->
            <div id="sem-3-template" style="display: none;">
                <div class="form-row" style="padding-top: 25px;">
                    <div class="form-group mb-3 col-6">
                        <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                        <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC301">
                    </div>
                    <div class="form-group col-6">
                        <label for="courseTitle2" class="col-form-label">Course Title</label>
                        <input type="text" class="form-control" id="courseTitle2" placeholder="Engineering Mathematics-3">
                    </div>
                    <div class="form-group col-6">
                        <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                        <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                    </div>
                    <div class="form-group mb-3 col-6">
                        <label for="passFail2" class="col-form-label">Pass/Fail</label>
                        <select class="form-select form-select-lg" id="passFail2" >
                            <option selected value="">Pass</option>
                            <option value="">Fail</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-3-list')">Add Course</button>
                        </div>
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sem 4 -->
            <div id="sem-4-template" style="display: none;">
                <div class="form-row" style="padding-top: 25px;">
                    <div class="form-group mb-3 col-6">
                        <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                        <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC401">
                    </div>
                    <div class="form-group col-6">
                        <label for="courseTitle2" class="col-form-label">Course Title</label>
                        <input type="text" class="form-control" id="courseTitle2" placeholder="Discrete Mathematics">
                    </div>
                    <div class="form-group col-6">
                        <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                        <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                    </div>
                    <div class="form-group mb-3 col-6">
                        <label for="passFail2" class="col-form-label">Pass/Fail</label>
                        <select class="form-select form-select-lg" id="passFail2">
                            <option selected value="">Pass</option>
                            <option value="">Fail</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-4-list')">Add Course</button>
                        </div>
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sem 5 -->
            <div id="sem-5-template" style="display: none;">
                <div class="sem-5-list">
                    <div class="form-row" style="padding-top: 25px;">
                        <div class="form-group mb-3 col-6">
                            <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                            <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC501">
                        </div>
                        <div class="form-group col-6">
                            <label for="courseTitle2" class="col-form-label">Course Title</label>
                            <input type="text" class="form-control" id="courseTitle2" placeholder="Software Engineering">
                        </div>
                        <div class="form-group col-6">
                            <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                            <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                        </div>
                        <div class="form-group mb-3 col-6">
                            <label for="passFail2" class="col-form-label">Pass/Fail</label>
                            <select class="form-select form-select-lg" id="passFail2">
                                <option selected value="">Pass</option>
                                <option value="">Fail</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="form-group col-6 col-md-3">
                                <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-5-list')">Add Course</button>
                            </div>
                            <div class="form-group col-6 col-md-3">
                                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sem 6 -->
            <div id="sem-6-template" style="display: none;">
                <div class="form-row" style="padding-top: 25px;">
                    <div class="form-group mb-3 col-6">
                        <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                        <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC601">
                    </div>
                    <div class="form-group col-6">
                        <label for="courseTitle2" class="col-form-label">Course Title</label>
                        <input type="text" class="form-control" id="courseTitle2" placeholder="Machine Learning">
                    </div>
                    <div class="form-group col-6">
                        <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                        <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                    </div>
                    <div class="form-group mb-3 col-6">
                        <label for="passFail2" class="col-form-label">Pass/Fail</label>
                        <select class="form-select form-select-lg" id="passFail2">
                            <option selected value="">Pass</option>
                            <option value="">Fail</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-6-list')">Add Course</button>
                        </div>
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sem 7 -->
            <div id="sem-7-template" style="display: none;">
                <div class="form-row" style="padding-top: 25px;">
                    <div class="form-group mb-3 col-6">
                        <label for="courseCode2" class="col-6 col-form-label">Course Code</label>
                        <input type="text" class="col-6 form-control" id="courseCode2" placeholder="CEC701">
                    </div>
                    <div class="form-group col-6">
                        <label for="courseTitle2" class="col-form-label">Course Title</label>
                        <input type="text" class="form-control" id="courseTitle2" placeholder="Distributed Computing">
                    </div>
                    <div class="form-group col-6">
                        <label for="gradePoints2" class="col-form-label">Grade Points (G.P)</label>
                        <input type="number" class="form-control" id="gradePoints2" placeholder="10.0" max="10.0">
                    </div>
                    <div class="form-group mb-3 col-6">
                        <label for="passFail2" class="col-form-label">Pass/Fail</label>
                        <select class="form-select form-select-lg" id="passFail2">
                            <option selected value="">Pass</option>
                            <option value="">Fail</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.sem-7-list')">Add Course</button>
                        </div>
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
                    <!-- Comp. Exam Template -->
                    <div id="exam-template" style="display: none;">
                        <div class="form-row" style="padding-top: 25px;">
                            <div class="form-group mb-3 col-4">
                                <label for="ExamName" class="col-4 col-form-label">Exam</label>
                                <input type="text" class="col-4 form-control" placeholder="Exam Name"/>
                            </div>
                            <div class="form-group mb-3 col-4">
                                <label for="ExamName" class="col-4 col-form-label">Percentile</label>
                                <input type="number" class="col-4 form-control" placeholder="%"/>
                            </div>
                            <div class="row">
                                <div class="form-group col-6 col-md-3">
                                    <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.Exam-form-list')">Add Exam</button>
                                </div>
                                <div class="form-group col-6 col-md-3">
                                    <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
                <!-- Bootstrap JavaScript Libraries -->
                <script
                src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
                integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
                crossorigin="anonymous"
            ></script>
            <script src="formscript.js"></script>
            <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
            <script
                src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
                integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
                crossorigin="anonymous"
            ></script>
    </body>
</html>
