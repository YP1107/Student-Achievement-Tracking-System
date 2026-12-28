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

// Fetch and display awards and achievements table
function displayAwardsAndAchievementsTable($conn, $rollno)
{
    // Query to fetch awards and achievements data
    $awardQuery = "SELECT * FROM awardsandachievements WHERE aarollno = '$rollno'";
    $awardResult = mysqli_query($conn, $awardQuery);

    echo "<table class='table table-striped table-hover'>
            <thead>
                <tr>
                    <th scope='col'>Type</th>
                    <th scope='col'>Description</th>
                    <th scope='col'>File Name</th>
                </tr>
            </thead>
            <tbody>";

    if (mysqli_num_rows($awardResult) > 0) {
        // Output data of each row
        while ($row = mysqli_fetch_assoc($awardResult)) {
            echo "<tr>";
            echo "<td>" . $row['type'] . "</td>";
            echo "<td>" . $row['description'] . "</td>";
            echo "<td>" . $row['filename'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No awards or achievements uploaded.</td></tr>";
    }

    echo "</tbody></table>";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if file was uploaded without errors for awards and achievements
    if (isset($_FILES["filetoupload"]) && $_FILES["filetoupload"]["error"] == 0 && !empty($_FILES["filetoupload"]["name"])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["filetoupload"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if file already exists
        if (file_exists($target_file)) {
            echo "Sorry, file already exists.";
            $uploadOk = 0;
        }

        // Check file size
        if ($_FILES["filetoupload"]["size"] > 500000) {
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
            if (move_uploaded_file($_FILES["filetoupload"]["tmp_name"], $target_file)) {
                // File uploaded successfully, now insert or update data in the database

                // Insert or update data in the awardsandachievements table
                $type = $_POST['awardType'];
                $description = $_POST['description'];

                // Assuming you have a function to escape user inputs to prevent SQL injection
                $type = mysqli_real_escape_string($conn, $type);
                $description = mysqli_real_escape_string($conn, $description);

                // Insert or update data in the database
                $sql = "INSERT INTO awardsandachievements (aarollno, type, description, filename, filepath) 
                        VALUES ('$rollno', '$type', '$description', '".basename($_FILES["filetoupload"]["name"])."', '$target_file')
                        ON DUPLICATE KEY UPDATE type='$type', description='$description', filename='".basename($_FILES["filetoupload"]["name"])."', filepath='$target_file'";
                if (mysqli_query($conn, $sql)) {
                    echo "Data inserted or updated successfully for awards and achievements.";
                } else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
                }
            } else {
                echo "Sorry, there was an error uploading your file for awards and achievements.";
            }
        }
    } else {
        echo "No file uploaded ";
    }

    // Process internship form submission
    if (isset($_POST['company'])) {
        // Extract form data
        $company = $_POST['company'];
        $startDate = $_POST['startDate'];
        $endDate = $_POST['endDate'];
        $position = $_POST['position'];
        $description = $_POST['description'];

        // Check if file was uploaded without errors for internship
        if (isset($_FILES["certificate"]) && $_FILES["certificate"]["error"] == 0 && !empty($_FILES["certificate"]["name"])) {
            $internship_target_dir = "uploads/internship/";
            $internship_target_file = $internship_target_dir . basename($_FILES["certificate"]["name"]);
            $internship_uploadOk = 1;
            $internship_imageFileType = strtolower(pathinfo($internship_target_file, PATHINFO_EXTENSION));

            // Check if file already exists
            if (file_exists($internship_target_file)) {
                echo "Sorry, file already exists.";
                $internship_uploadOk = 0;
            }

            // Check file size
            if ($_FILES["certificate"]["size"] > 500000) {
                echo "Sorry, your file is too large.";
                $internship_uploadOk = 0;
            }

            // Allow only certain file formats
            if ($internship_imageFileType != "pdf" && $internship_imageFileType != "doc" && $internship_imageFileType != "docx") {
                echo "Sorry, only PDF, DOC, DOCX files are allowed.";
                $internship_uploadOk = 0;
            }

            // Check if $internship_uploadOk is set to 0 by an error
            if ($internship_uploadOk == 0) {
                echo "Sorry, your file was not uploaded.";
            } else {
                // Upload the file
                if (move_uploaded_file($_FILES["certificate"]["tmp_name"], $internship_target_file)) {
                    // File uploaded successfully, now insert data into internship table

                    // Assuming you have a function to escape user inputs to prevent SQL injection
                    $company = mysqli_real_escape_string($conn, $company);
                    $position = mysqli_real_escape_string($conn, $position);
                    $description = mysqli_real_escape_string($conn, $description);

                    // Insert data into internship table
                    $internship_sql = "INSERT INTO internship (irollno, companyname, startdate, enddate, position, description, ifilename, ifilepath) 
                        VALUES ('$rollno', '$company', '$startDate', '$endDate', '$position', '$description', '".basename($_FILES["certificate"]["name"])."', '$internship_target_file')";

                    if (mysqli_query($conn, $internship_sql)) {
                        echo "Internship data inserted successfully.";
                    } else {
                        echo "Error: " . $internship_sql . "<br>" . mysqli_error($conn);
                    }
                } else {
                    echo "Sorry, there was an error uploading your file for internship.";
                }
            }
        } else {
            echo "No file uploaded ";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Form 2</title>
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
            <img src="img/raitWlogo.png" alt="Logo" height="100" class="d-inline-block align-text-middle" />
            <img src="img/u.png" alt="Image 2 description" height="100" class="center" style="padding: 10px 10px; ">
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
            <button class="styled-button" onclick="window.location.href='newstudentdashboard.php'">Dashboard</button>
            <button class="styled-button" onclick="window.location.href='profile.php'">Profile</button>
            <button class="styled-button" onclick="window.location.href='logout.php'">Logout</button>
        </div>
    </div>
</nav>
<main>
    <div class="bg-light p-3">
        <div class="container">
            <h2>Awards and Achievements</h2>
            <!-- Awards and achievements table -->
            <?php displayAwardsAndAchievementsTable($conn, $rollno); ?>

            <!-- Awards and achievements form -->
            <form method="POST" enctype="multipart/form-data">
                <!-- Awards and achievements form fields -->
                <fieldset class="mb-3 row awards-section">
                    <div class="form-list">
                        <div class="form-row" style="padding-top: 25px;">
                            <label for="awardType" class="col-4 col-form-label">Award/Achievement Type</label>
                            <div class="form-group mb-3 col-4">
                                <select
                                    class="form-select form-select-lg"
                                    name="awardType"
                                    id="awardType">
                                    <option value="">Select One</option>
                                    <option value="Co-Curricular">Co-Curricular</option>
                                    <option value="Extra-Curricular">Extra-Curricular</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="description" class="col-form-label">Description:</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="certificate" class="col-form-label">Certificate:</label>
                                <input type="file" class="col-4" name="filetoupload">
                            </div>
                            <div class="row">
                                <div class="form-group col-6 col-md-3">
                                    <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.form-list')">Add Award</button>
                                </div>
                                <div class="form-group col-6 col-md-3">
                                    <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <!-- Internship form fields -->
                <h2>Add Internship</h2>
                <div class="internship-form-list">
                    <!-- Internship form fields -->
                    <div class="form-row mb-3">
                        <div class="form-group col-4">
                            <label for="company" class="col-form-label">Company/Organization</label>
                            <input type="text" class="form-control" name="company[]" placeholder="Company Name"/>
                        </div>
                        <div class="form-group col-4">
                            <label for="startDate" class="col-form-label">Start Date:</label>
                            <input type="date" class="form-control" name="startDate[]" />
                        </div>
                        <div class="form-group col-4">
                            <label for="endDate" class="col-form-label">End Date:</label>
                            <input type="date" class="form-control" name="endDate[]" />
                        </div>
                        <div class="form-group mb-3 col-4">
                            <label for="position" class="col-form-label">Position:</label>
                            <input type="text" class="form-control" name="position[]" placeholder="Position" />
                        </div>
                        <div class="form-group">
                            <label for="description" class="col-form-label">Description:</label>
                            <textarea class="form-control" name="description[]" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="certificate" class="col-form-label">Certificate:</label>
                            <input type="file" class="form-control" name="certificate[]">
                        </div>
                        <div class="form-group col-6 col-md-3">
                            <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-6 col-md-3">
                        <button type="button" class="btn btn-success add-btn" onclick="addFormElements(this, '.internship-form-list')">Add Internship</button>
                    </div>
                </div>

                <!-- Display Uploaded Internships -->
                <h2>Uploaded Internships</h2>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Company/Organization</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col">Position</th>
                            <th scope="col">Description</th>
                            <th scope="col">File Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query to fetch internship data
                        $internshipQuery = "SELECT * FROM internship WHERE irollno = '$rollno'";
                        $internshipResult = mysqli_query($conn, $internshipQuery);

                        if (mysqli_num_rows($internshipResult) > 0) {
                            // Output data of each row
                            while ($row = mysqli_fetch_assoc($internshipResult)) {
                                echo "<tr>";
                                echo "<td>" . $row['companyname'] . "</td>";
                                echo "<td>" . $row['startdate'] . "</td>";
                                echo "<td>" . $row['enddate'] . "</td>";
                                echo "<td>" . $row['position'] . "</td>";
                                echo "<td>" . $row['description'] . "</td>";
                                echo "<td>" . $row['ifilename'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No internships uploaded.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div class="d-grid gap-2 col-6 mx-auto">
                    <button type="submit" class="styled-button" style="background-color: #dc3545; color: #fff; border: 2px solid #dc3545; border-radius: 5px;">Submit</button>
                    <br><br><br><br><br>
                </div>
            </form>
        </div>
    </div>
</main>
<footer>
    <!-- place footer here -->
</footer>
<!-- Bootstrap JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
<script src="formscript.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<!-- JavaScript for adding and removing form elements dynamically -->
<script>
    function addFormElements(button, containerClass) {
        var container = document.querySelector(containerClass);
        var row = document.createElement('div');
        row.classList.add('form-row');
        row.innerHTML = `
            <label for="company" class="col-4 col-form-label">Company/Organization</label>
            <div class="form-group mb-3 col-4">
                <input type="text" class="col-4 form-control" name="company[]" placeholder="Company Name"/>
            </div>
            <div class="form-group col-4">
                <input type="date" class="form-control" name="startDate[]" />
            </div>
            <div class="form-group col-4">
                <input type="date" class="form-control" name="endDate[]" />
            </div>
            <div class="form-group mb-3 col-4">
                <input type="text" class="col-4 form-control" name="position[]" placeholder="Position" />
            </div>
            <div class="form-group">
                <textarea class="form-control" name="description[]" rows="3"></textarea>
            </div>
            <div class="form-group">
                <input type="file" class="col-4" name="certificate[]">
            </div>
            <div class="form-group col-6 col-md-3">
                <button type="button" class="btn btn-danger remove-btn" onclick="removeFormRow(this)">Remove</button>
            </div>
        `;
        container.appendChild(row);
    }

    function removeFormRow(button) {
        var row = button.closest('.form-row');
        row.parentNode.removeChild(row);
    }
</script>
</body>
</html>
