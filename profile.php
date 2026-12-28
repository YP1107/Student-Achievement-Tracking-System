<?php
session_start();

// Check if the user is not logged in or if the logged-in status is false
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    // Redirect to the login page
    header('location: loginlanding.php');
    exit(); // Stop further execution
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="profile.css">
<title>User Profile</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
    <h1>FORMS</h1>
</div>

<div class="forms-section">
    
    <div class="form-buttons">
        <button class="styled-button" onclick="window.location.href='form1.php'">Form 1</button>
        <button class="styled-button" onclick="window.location.href='form2.php'">Form 2</button>
        <button class="styled-button" onclick="window.location.href='form3.php'">Form 3</button>
        <button class="styled-button" onclick="window.location.href='form4.php'">Form 4</button>
    </div>
</div>

</body>
</html>
