<?php
    session_start(); // Start the session

    // Check if the user is not logged in or if the logged-in status is false
    if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true){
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
    <title>Student Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

    <title>Sliding Sidebar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .sidebar {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            right: 0;
            background-color: #fcfcfc;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
        }
        .sidebar a {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 25px;
            color: #100e0e;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: #f81212;
        }
        .openbtn {
            font-size: 20px;
            cursor: pointer;
            background-color: #632020;
            color: #efe4e4;
            border: none;
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 1000;
        }
        .openbtn:hover {
            background-color: #555;
        }
    </style>


</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-sm fs-2" style="background-color: rgb(121, 36, 36)">
        <div class="container-fluid">
            <a class="navbar-brand mb-0 text-white fs-2" href="#">
              <img src="raitWlogo.png" alt="Logo" height="100" class="d-inline-block align-text-middle" />SATS
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: rgb(199, 190, 179);" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: rgb(199, 190, 179);" href="about.html">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color: rgb(199, 190, 179);" href="#">...</a>
                    </li>
                </ul>

                <div>
                    <div id="mySidebar" class="sidebar">
                        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
                        <a href="index.html">Home</a>
                        <a href="profile.html">Profile</a>
                        <a href="myclasses.html">My Classes</a>
                        <a href="#">Prefernce</a>
                        <a href="#">Calender</a>
                        <a href="#">Private files</a>
                        <a href="#">Discussion</a>
                        <a href="login.html">Log out</a>
                        <a href="result.html">Result</a>
                        <a href="payment.html">Fee payment</a>
                        <a href="#">Syllabus</a>
                        <a href="exam.html">Exam</a>
                        <a href="#">Settings</a>
                        <a href="#">News</a>
                        <a href="help.html">Help</a>
                        
                      </div>
                      
                      <button class="openbtn" onclick="openNav()">☰ </button>
                      
                      <script>
                          function openNav() {
                            document.getElementById("mySidebar").style.width = "250px";
                          }
                          
                          function closeNav() {
                            document.getElementById("mySidebar").style.width = "0";
                          }
                      </script>
                </div>
            </div>
        </div>
    </nav>
    <!-- HEADER -->
    <div class="row bg-light">
        <div class="col">
            <h4 class="pt-4 px-5 py-3 display-6 fw-bold text-dark">Your Details</h4>
            <img src="plchldr.png" width="90" height="90" class="img-fluid float-start mx-5 rounded-circle img-thumbnail">
            <p style="font-size: large;">
                Name:<br>
                Roll:<br>
                Div:<br>
                Year:<br>
            </p>
        </div>
        <div class="col">
                <h4 class="pt-4 px-5 py-3 display-6 fw-bold text-dark">Mentor's Details</h4>
                <img src="plchldr.png" width="90" height="90" class="img-fluid float-start mx-5 rounded-circle img-thumbnail">
                <p style="font-size: large;">
                    Name:<br>
                    Designation:<br>
                    Contact No:<br>
                    Email ID:<br>
                </p>
        </div>
        <div class="col">
            <h4 class="pt-4 px-0 py-3 display-6 fw-bold text-dark">Semester progress</h4>
            <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:40%">40%</div>
              </div>
        </div>
    </div>
    <!-- CONTENTS -->
    <div class="row bg-light px-5 py-3">
        <h4 class="pt-4 py-3 display-6 fw-bold text-dark">Semester progress</h4>
        <div class="col">
            <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

            <script>
            const xValues = [1,2,3,4,5,6,7,8];
            const yValues = [10,9.5,8,9.6,9.9,9.2,9,9.4];
            
            new Chart("myChart", {
              type: "line",
              data: {
                labels: xValues,
                datasets: [{
                  fill: false,
                  lineTension: 0,
                  backgroundColor: "rgba(0,0,255,1.0)",
                  borderColor: "rgba(0,0,255,0.1)",
                  data: yValues
                }]
              },
              options: {
                legend: {display: false},
                scales: {
                  yAxes: [{ticks: {min: 0, max:10},
                            scaleLabel: {display: true, labelString:'Avg CGPA'}}],
                  xAxes:  [ {scaleLabel: {display: true, labelString: 'Semesters'}}],
                }
              }
            });
            </script>
        </div>
        <div class="col">
            <canvas id="chart2" style="width:100%;max-width:600px"></canvas>

                <script>
                var xVal = ["comp1", "course1", "internship1", "course2", "course3"];
                var yVal = [55, 49, 44, 24, 15];
                var barColors = [
                "#b91d47",
                "#00aba9",
                "#2b5797",
                "#e8c3b9",
                "#1e7145"
                ];

                new Chart("chart2", {
                type: "doughnut",
                data: {
                    labels: xVal,
                    datasets: [{
                    backgroundColor: barColors,
                    data: yVal
                    }]
                },
                options: {
                    title: {
                    display: true,
                    text: "Internships and courses"
                    }
                }
                });
                </script>
        </div>
    </div>
    <div class="row bg-light px-5 py-5">
        <h4 class="pt-4 py-3 display-6 fw-bold text-dark text-center">Forms and Certificates</h4>
        <div class="col mt-2">
            <h2>Form Status: Submitted</h2>
            <button type="button" class="btn btn-primary disabled">Enter Form</button>
        </div>
        <div class="col mt-2">
            <h2>Certificates:</h2>
            <ul>
                <li>Certificate 1</li>
                <li>Certificate 2</li>
                <li>Certificate 3</li>
                <li>Certificate 4</li>
            </ul>
            
            <h3>Upload Certificates:</h3>
            <form action="/action_page.php">
                <label for="myfile">Select files:</label>
                <input type="file" id="myfile" name="myfile" multiple><br><br>
                <button type="submit" class="btn btn-primary active">Upload Certificate</button>
            </form>

        </div>
    </div>
    
</body>
</html>

