<?php
// loginlogic.php
session_start();
include("connection.php");

if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Prepare and execute the SQL query
    $sql = "SELECT * FROM login WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    // Check if any row is returned
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $role = $row['role'];

        // Set session variables
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['rollno'] = $row['rollno'];

        // Redirect based on the user's role
        if ($role == 'mentor') {
            header("Location: mentorlandingpage.php");
            exit();
        } elseif ($role == 'student') {
            header("Location: newstudentdashboard.php");
            exit();
        }
    } else {
        // Redirect back to the login page if login fails

        header("Location: loginlanding.php");
        exit();
    }
}
?>
