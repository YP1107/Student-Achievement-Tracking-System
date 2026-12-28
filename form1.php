<?php
session_start();
include("connection.php");

// Check if the user is not logged in or if the logged-in status is false
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    // Redirect to the login page
    header('location: loginlanding.php');
    exit(); // Stop further execution
}

// Fetch data if exists
$rollno = $_SESSION['rollno'];
$sql = "SELECT * FROM studentdetails WHERE rollno = '$rollno'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Data exists, fetch and store in session variables
    $row = $result->fetch_assoc();
    foreach ($row as $key => $value) {
        $_SESSION[$key] = $value;
    }
}
// Fetch data if exists
$rollno = $_SESSION['rollno'];
$sql = "SELECT * FROM fatherdetails WHERE fatherrollno = '$rollno'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Data exists, fetch and store in session variables
    $row = $result->fetch_assoc();
    foreach ($row as $key => $value) {
        $_SESSION[$key] = $value;
    }
}
// Fetch data if exists
$rollno = $_SESSION['rollno'];
$sql = "SELECT * FROM motherdetails WHERE motherrollno = '$rollno'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Data exists, fetch and store in session variables
    $row = $result->fetch_assoc();
    foreach ($row as $key => $value) {
        $_SESSION[$key] = $value;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update session variables with form data
    foreach ($_POST as $key => $value) {
        $_SESSION[$key] = $value;
    }

    // Student Details
    $fname = $_POST['studentfname'];
    $lname = $_POST['studentlname'];
    $rollno = $_POST['rollno'];
    $gender = $_POST['studentgender'];
    $dob = $_POST['studentdob'];
    $permadd = $_POST['studentpermadd'];
    $postadd = $_POST['studentpostadd'];
    $email = $_POST['studentemail'];
    $contactno = $_POST['studentcontactno'];

    // Parents' Details
    $father_fname = $_POST['fatherfname'];
    $father_lname = $_POST['fatherlname'];
    $father_occupation = $_POST['fatheroccupation'];
    $father_permadd = $_POST['fatherpermadd'];
    $father_postadd = $_POST['fatherpostadd'];
    $father_email = $_POST['fatheremail'];
    $father_contactno = $_POST['fathercontactno'];

    $mother_fname = $_POST['motherfname'];
    $mother_lname = $_POST['motherlname'];
    $mother_occupation = $_POST['motheroccupation'];
    $mother_permadd = $_POST['motherpermadd'];
    $mother_postadd = $_POST['motherpostadd'];
    $mother_email = $_POST['motheremail'];
    $mother_contactno = $_POST['mothercontactno'];

    // Check if the father record already exists
    $sql_check_father = "SELECT * FROM fatherdetails WHERE fatherrollno = ?";
    $stmt_check_father = $conn->prepare($sql_check_father);
    $stmt_check_father->bind_param("s", $rollno);
    $stmt_check_father->execute();
    $result_check_father = $stmt_check_father->get_result();

    if ($result_check_father->num_rows > 0) {
        // Father exists, update the record
        $sql_update_father = "UPDATE fatherdetails SET fatherfname=?, fatherlname=?, fatheroccupation=?, fatherpermadd=?, fatherpostadd=?, fatheremail=?, fathercontactno=? WHERE fatherrollno = ?";
        $stmt_update_father = $conn->prepare($sql_update_father);
        $stmt_update_father->bind_param("ssssssss", $father_fname, $father_lname, $father_occupation, $father_permadd, $father_postadd, $father_email, $father_contactno, $rollno);
        if ($stmt_update_father->execute()) {
            $father_success_message = "Father records updated successfully.";
        } else {
            $father_error_message = "Error updating father records: " . $stmt_update_father->error;
        }
    } else {
        // Father doesn't exist, insert new record
        $sql_insert_father = "INSERT INTO fatherdetails (fatherfname, fatherlname, fatherrollno, fatheroccupation, fatherpermadd, fatherpostadd, fatheremail, fathercontactno)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert_father = $conn->prepare($sql_insert_father);
        $stmt_insert_father->bind_param("ssssssss", $father_fname, $father_lname, $rollno, $father_occupation, $father_permadd, $father_postadd, $father_email, $father_contactno);
        if ($stmt_insert_father->execute()) {
            $father_success_message = "NEW Father records inserted successfully.";
        } else {
            $father_error_message = "Error inserting father records: " . $stmt_insert_father->error;
        }
    }

    // Check if the student record already exists
    $sql_check_student = "SELECT * FROM studentdetails WHERE rollno = ?";
    $stmt_check_student = $conn->prepare($sql_check_student);
    $stmt_check_student->bind_param("s", $rollno);
    $stmt_check_student->execute();
    $result_check_student = $stmt_check_student->get_result();

    if ($result_check_student->num_rows > 0) {
        // Student exists, update the record
        $sql_update_student = "UPDATE studentdetails SET studentfname=?, studentlname=?, studentgender=?, studentdob=?, studentpermadd=?, studentpostadd=?, studentemail=?, studentcontactno=? WHERE rollno = ?";
        $stmt_update_student = $conn->prepare($sql_update_student);
        $stmt_update_student->bind_param("sssssssss", $fname, $lname, $gender, $dob, $permadd, $postadd, $email, $contactno, $rollno);
        if ($stmt_update_student->execute()) {
            $student_success_message = "Student records updated successfully.";
        } else {
            $student_error_message = "Error updating student records: " . $stmt_update_student->error;
        }
    } else {
        // Student doesn't exist, insert new record
        $sql_insert_student = "INSERT INTO studentdetails (studentfname, studentlname, rollno, studentgender, studentdob, studentpermadd, studentpostadd, studentemail, studentcontactno)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert_student = $conn->prepare($sql_insert_student);
        $stmt_insert_student->bind_param("sssssssss", $fname, $lname, $rollno, $gender, $dob, $permadd, $postadd, $email, $contactno);
        if ($stmt_insert_student->execute()) {
            $student_success_message = "NEW Student records inserted successfully.";
        } else {
            $student_error_message = "Error inserting student records: " . $stmt_insert_student->error;
        }
    }

    // Check if the mother record already exists
    $sql_check_mother = "SELECT * FROM motherdetails WHERE motherrollno = ?";
    $stmt_check_mother = $conn->prepare($sql_check_mother);
    $stmt_check_mother->bind_param("s", $rollno);
    $stmt_check_mother->execute();
    $result_check_mother = $stmt_check_mother->get_result();

    if ($result_check_mother->num_rows > 0) {
        // Mother exists, update the record
        $sql_update_mother = "UPDATE motherdetails SET motherfname=?, motherlname=?, motheroccupation=?, motherpermadd=?, motherpostadd=?, motheremail=?, mothercontactno=? WHERE motherrollno = ?";
        $stmt_update_mother = $conn->prepare($sql_update_mother);
        $stmt_update_mother->bind_param("ssssssss", $mother_fname, $mother_lname, $mother_occupation, $mother_permadd, $mother_postadd, $mother_email, $mother_contactno, $rollno);
        if ($stmt_update_mother->execute()) {
            $mother_success_message = "Mother records updated successfully.";
        } else {
            $mother_error_message = "Error updating mother records: " . $stmt_update_mother->error;
        }
    } else {
        // Mother doesn't exist, insert new record
        $sql_insert_mother = "INSERT INTO motherdetails (motherfname, motherlname, motherrollno, motheroccupation, motherpermadd, motherpostadd, motheremail, mothercontactno)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert_mother = $conn->prepare($sql_insert_mother);
        $stmt_insert_mother->bind_param("ssssssss", $mother_fname, $mother_lname, $rollno, $mother_occupation, $mother_permadd, $mother_postadd, $mother_email, $mother_contactno);
        if ($stmt_insert_mother->execute()) {
            $mother_success_message = "NEW Mother records inserted successfully.";
        } else {
            $mother_error_message = "Error inserting mother records: " . $stmt_insert_mother->error;
        }
    }
}

?>

<!doctype html>
<html lang="en">
<head>
    <title>Form 1</title>
    <!-- Required meta tags -->
    <meta charset="utf-8"/>
    <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />

    <!-- Bootstrap CSS v5.2.1 -->
    <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
    />
    <link rel="stylesheet" type="text/css" href="formstyle.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-sm">
    <div class="container-fluid">
        <a class="navbar-brand mb-0 fs-2" href="#">
            <img src="img/raitWlogo.png" alt="Logo" height="100" class="d-inline-block align-text-middle"/>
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
        <h1>Student Form</h1>
        <div class="container">
                <?php if (isset($student_success_message)) : ?>
                <div class="alert alert-success mt-3" role="alert">
                    <?php echo $student_success_message; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($student_error_message)) : ?>
                <div class="alert alert-danger mt-3" role="alert">
                    <?php echo $student_error_message; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($father_success_message)) : ?>
                <div class="alert alert-success mt-3" role="alert">
                    <?php echo $father_success_message; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($father_error_message)) : ?>
                <div class="alert alert-danger mt-3" role="alert">
                    <?php echo $father_error_message; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($mother_success_message)) : ?>
                <div class="alert alert-success mt-3" role="alert">
                    <?php echo $mother_success_message; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($mother_error_message)) : ?>
                <div class="alert alert-danger mt-3" role="alert">
                    <?php echo $mother_error_message; ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <fieldset class="mb-3 row">
                    <legend><h2>Your Details</h2></legend>
                    <label for="studentfname" class="col-4 col-form-label">First Name:</label>
                    <div class="col-6">
                        <input type="text" class="form-control" id="studentfname" name="studentfname"
                               placeholder="First Name" value="<?php echo isset($_SESSION['studentfname']) ? $_SESSION['studentfname'] : ''; ?>" required>
                    </div>


                    <label for="studentlname" class="col-4 col-form-label">Last Name:</label>
                    <div class="col-6">
                        <input type="text" class="form-control" id="studentlname" name="studentlname"
                               placeholder="Last Name" value="<?php echo isset($_SESSION['studentlname']) ? $_SESSION['studentlname'] : ''; ?>" required>
                    </div>


                    <label for="rollno" class="col-4 col-form-label" readonly="readonly">Roll Number:</label>
                    <div class="col-6">
                        <input type="text" class="form-control" id="srollno" name="rollno" placeholder="22CE1234"
                               value="<?php echo isset($_SESSION['rollno']) ? $_SESSION['rollno'] : ''; ?>" required>
                    </div>


                    <label for="studentgender" class="col-4 col-form-label">Gender: </label>
                    <div class="col-6 mb-3">
                        <input type="radio" class="form-check-input" name="studentgender" id="male" value="Male" <?php echo (isset($_SESSION['studentgender']) && $_SESSION['studentgender'] == 'Male') ? 'checked' : ''; ?> required>
                        <label class="form-check-label" for="male">Male</label>
                        <br>
                        <input type="radio" class="form-check-input" name="studentgender" id="female" value="Female" <?php echo (isset($_SESSION['studentgender']) && $_SESSION['studentgender'] == 'Female') ? 'checked' : ''; ?> required>
                        <label class="form-check-label" for="female">Female</label>
                        <br>
                        <input type="radio" class="form-check-input" name="studentgender" id="others" value="Other" <?php echo (isset($_SESSION['studentgender']) && $_SESSION['studentgender'] == 'Other') ? 'checked' : ''; ?> required>
                        <label class="form-check-label" for="others">Other</label>
                    </div>

                    <label for="studentdob" class="col-4 col-form-label">Date Of Birth:</label>
                    <div class="col-6">
                        <input type="date" class="form-control" name="studentdob" id="studentdob"
                               value="<?php echo isset($_SESSION['studentdob']) ? $_SESSION['studentdob'] : ''; ?>" required>
                    </div>


                    <label for="studentpermadd" class="col-4 col-form-label">Permanent Address:</label>
                    <div class="col-6 mb-3">
                        <textarea class="form-control" name="studentpermadd" id="studentpermadd" rows="3"
                                  required><?php echo isset($_SESSION['studentpermadd']) ? $_SESSION['studentpermadd'] : ''; ?></textarea>
                    </div>
                    <label for="studentpostadd" class="col-4 col-form-label">Postal Address:</label>
                    <div class="col-6 mb-3">
                        <textarea class="form-control" name="studentpostadd" id="studentpostadd" rows="3"
                                  required><?php echo isset($_SESSION['studentpostadd']) ? $_SESSION['studentpostadd'] : ''; ?></textarea>
                    </div>


                    <label for="studentemail" class="col-4 col-form-label">Email:</label>
                    <div class="col-6">
                        <input type="email" class="form-control" name="studentemail" id="studentemail"
                               placeholder="abc.xyz@email.com" value="<?php echo isset($_SESSION['studentemail']) ? $_SESSION['studentemail'] : ''; ?>" required>
                    </div>

                    <label for="studentcontactno" class="col-4 col-form-label">Phone Number:</label>
                    <div class="col-6">
                        <input type="number" class="form-control" name="studentcontactno" id="studentcontactno"
                               placeholder="0987654321" value="<?php echo isset($_SESSION['studentcontactno']) ? $_SESSION['studentcontactno'] : ''; ?>" required>
                    </div>

                </fieldset>
                <hr>
                <fieldset class="mb-3 row">
                    <legend><h2>Parents' Details</h2></legend>
                    <fieldset class="mb-3 row">
                        <legend><h3>Father's Details</h3></legend>
                        <label for="fatherfname" class="col-4 col-form-label">First Name:</label>
                        <div class="col-6">
                            <input type="text" class="form-control" id="fatherfname" name="fatherfname"
                                   placeholder="First Name" value="<?php echo isset($_SESSION['fatherfname']) ? $_SESSION['fatherfname'] : ''; ?>" required>
                        </div>

                        <label for="fatherlname" class="col-4 col-form-label">Last Name:</label>
                        <div class="col-6">
                            <input type="text" class="form-control" id="fatherlname" name="fatherlname"
                                   placeholder="Last Name" value="<?php echo isset($_SESSION['fatherlname']) ? $_SESSION['fatherlname'] : ''; ?>" required>
                        </div>

                        <label for="fatheroccupation" class="col-4 col-form-label">Occupation:</label>
                        <div class="col-6">
                            <input type="text" class="form-control" id="fatheroccupation" name="fatheroccupation"
                                   placeholder="occupation" value="<?php echo isset($_SESSION['fatheroccupation']) ? $_SESSION['fatheroccupation'] : ''; ?>" required>
                        </div>

                        <label for="fatherpermadd" class="col-4 col-form-label">Permanent Address:</label>
                        <div class="col-6 mb-3">
                            <textarea class="form-control" id="fatherpermadd" name="fatherpermadd" rows="3"
                                      required><?php echo isset($_SESSION['fatherpermadd']) ? $_SESSION['fatherpermadd'] : ''; ?></textarea>
                        </div>

                        <label for="fatherpostadd" class="col-4 col-form-label">Postal Address:</label>
                        <div class="col-6 mb-3">
                            <textarea class="form-control" id="fatherpostadd" name="fatherpostadd" rows="3"
                                      required><?php echo isset($_SESSION['fatherpostadd']) ? $_SESSION['fatherpostadd'] : ''; ?></textarea>
                        </div>

                        <label for="fatheremail" class="col-4 col-form-label">Email:</label>
                        <div class="col-6">
                            <input type="email" class="form-control" id="fatheremail" name="fatheremail"
                                   placeholder="abc.xyz@email.com" value="<?php echo isset($_SESSION['fatheremail']) ? $_SESSION['fatheremail'] : ''; ?>" required>
                        </div>

                        <label for="fathercontactno" class="col-4 col-form-label">Phone Number:</label>
                        <div class="col-6">
                            <input type="number" class="form-control" id="fathercontactno" name="fathercontactno"
                                   placeholder="0987654321" value="<?php echo isset($_SESSION['fathercontactno']) ? $_SESSION['fathercontactno'] : ''; ?>" required>
                        </div>
                    </fieldset>
                    <hr>
                    <fieldset class="mb-3 row">
                        <legend><h3>Mother's Details</h3></legend>
                        <label for="motherfname" class="col-4 col-form-label">First Name:</label>
                        <div class="col-6">
                            <input type="text" class="form-control" id="motherfname" name="motherfname"
                                   placeholder="First Name" value="<?php echo isset($_SESSION['motherfname']) ? $_SESSION['motherfname'] : ''; ?>" required>
                        </div>

                        <label for="motherlname" class="col-4 col-form-label">Last Name:</label>
                        <div class="col-6">
                            <input type="text" class="form-control" id="motherlname" name="motherlname"
                                   placeholder="Last Name" value="<?php echo isset($_SESSION['motherlname']) ? $_SESSION['motherlname'] : ''; ?>" required>
                        </div>

                        <label for="motheroccupation" class="col-4 col-form-label">Occupation:</label>
                        <div class="col-6">
                            <input type="text" class="form-control" id="motheroccupation" name="motheroccupation"
                                   placeholder="occupation" value="<?php echo isset($_SESSION['motheroccupation']) ? $_SESSION['motheroccupation'] : ''; ?>" required>
                        </div>

                        <label for="motherpermadd" class="col-4 col-form-label">Permanent Address:</label>
                        <div class="col-6 mb-3">
                            <textarea class="form-control" id="motherpermadd" name="motherpermadd" rows="3"
                                      required><?php echo isset($_SESSION['motherpermadd']) ? $_SESSION['motherpermadd'] : ''; ?></textarea>
                        </div>

                        <label for="motherpostadd" class="col-4 col-form-label">Postal Address:</label>
                        <div class="col-6 mb-3">
                            <textarea class="form-control" id="motherpostadd" name="motherpostadd" rows="3"
                                      required><?php echo isset($_SESSION['motherpostadd']) ? $_SESSION['motherpostadd'] : ''; ?></textarea>
                        </div>

                        <label for="motheremail" class="col-4 col-form-label">Email:</label>
                        <div class="col-6">
                            <input type="email" class="form-control" id="motheremail" name="motheremail"
                                   placeholder="abc.xyz@email.com" value="<?php echo isset($_SESSION['motheremail']) ? $_SESSION['motheremail'] : ''; ?>" required>
                        </div>

                        <label for="mothercontactno" class="col-4 col-form-label">Phone Number:</label>
                        <div class="col-6">
                            <input type="number" class="form-control" id="mothercontactno" name="mothercontactno"
                                   placeholder="0987654321" value="<?php echo isset($_SESSION['mothercontactno']) ? $_SESSION['mothercontactno'] : ''; ?>" required>
                        </div>
                    </fieldset>
                </fieldset>

                <div class="text-center">
                <button class="styled-button" onclick="window.location.href='newstudentdashboard.php'" style="background-color: #dc3545; color: #fff; border: 2px solid #dc3545; border-radius: 5px;">Submit</button>

                <br><br><br>
                </div>
            </form>

            

        </div>
    </div>
</main>

<footer class="footer mt-auto py-3 bg-light">
    <div class="container">
        <span class="text-muted"></span>
    </div>
</footer>

<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: Bootstrap Bundle with Popper -->
<script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-..."
        crossorigin="anonymous"
></script>

<!-- Option 2: Separate Popper and Bootstrap JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
    -->
</body>
</html>
