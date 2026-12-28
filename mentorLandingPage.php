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
<!-- Custom CSS -->
<style>
.red-strip {
    background: linear-gradient(to right, #b91d1d, #792424);
    color: white;
    padding: 10px 20px; 
    font-size: 20px; 
    font-weight: bold; 
    text-align: center;
    margin-top: 20px; 
    margin-bottom: 5px; 
    border-radius: 10px;
}

.column-design {
    background-color: #f3f4f6;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}

.column-design:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 12px rgba(0, 0, 0, 0.1);
}

.profile-info, .student-list {
    margin-top: 20px;
    margin-bottom: 20px;
}

.profile-photo {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    transition: transform 0.3s ease-in-out; 
    cursor: pointer; /* Add cursor pointer for interaction */
}

.profile-photo:hover {
    transform: scale(1.1); 
}

.subheading {
    font-size: 18px;
    font-weight: bold;
    padding: 10px 20px;
}

.navbar {
    background: linear-gradient(to right, #792424, #b91d1d);
}

.nav-link {
    color: #c7beb3 !important;
    font-weight: bold;
}

.nav-link.active {
    color: white !important;
}

.nav-link:hover {
    color: white !important;
}

.container {
    margin-top: 20px;
}

.btn-primary {
    background: linear-gradient(to right, #b91d1d, #792424);
    border-color: #b91d1d;
    transition: background-color 0.3s ease-in-out, border-color 0.3s ease-in-out;
}

.btn-primary:hover {
    background: linear-gradient(to right, #a61717, #6c1414);
    border-color: #a61717;
}

/* Custom scrollbar */
.student-list {
    max-height: 400px; /* Set max height to enable scrollbar */
    overflow-y: auto; /* Enable vertical scrollbar */
    scrollbar-width: thin; /* Thin scrollbar */
    scrollbar-color: #b91d1d #f3f4f6; /* Scrollbar track and thumb colors */
}

/* Track */
.student-list::-webkit-scrollbar-track {
    background: #f3f4f6; /* Scrollbar track color */
}

/* Handle */
.student-list::-webkit-scrollbar-thumb {
    background: #b91d1d; /* Scrollbar thumb color */
    border-radius: 10px; /* Rounded thumb */
}

/* Handle on hover */
.student-list::-webkit-scrollbar-thumb:hover {
    background: #792424; /* Darker thumb color on hover */
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-sm">
    <div class="container-fluid">
        <a class="navbar-brand mb-0 text-white" href="#">
            <img src="img/raitWlogo.png" alt="Logo" height="100" class="d-inline-block align-text-middle" />SATS
        </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="home.html">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.html">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">...</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid"> <!-- Changed to fluid container for edge-to-edge layout -->
    <div class="row">
        <!-- Mentor Details Column -->
        <div class="col-md-4"> <!-- Adjusted column size -->
            <div class="column-design">
                <div class="red-strip">Mentor details</div>
                <div class="profile-info">
                    <img src="plchldr.png" width="90" height="90" class="img-fluid rounded-circle img-thumbnail round-photo profile-photo" onclick="zoomPhoto('plchldr.png')">
                    <p class="contact-info">Name: John Doe</p>
                    <p class="contact-info">Contact No: +123456789</p>
                    <p class="contact-info">Email: john@example.com</p>
                </div>
            </div>
            <div class="column-design">
                <div class="subheading">Batch Details</div>
                <div class="batch-info">
                    <p class="contact-info">Batch: A</p>
                    <p class="contact-info">Section: 1</p>
                    <p id="totalStudentsSection" class="contact-info" style="display: none;">Total students: <span id="totalStudents"></span></p>
                </div>
            </div>
        </div>
        <!-- Student List Column -->
        <div class="col-md-8"> <!-- Adjusted column size -->
            <div class="column-design">
                <div class="red-strip">Student List</div>
                <div class="student-list">
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search for names, roll numbers, or serial numbers..." class="form-control mb-3">
                    <table id="studentTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Roll Number</th>
                                <th>Action</th> <!-- Added Action column -->
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add more students dynamically -->
                            <tr>
                                <td>1</td>
                                <td><img src="student1_photo.jpg" class="profile-photo" onclick="zoomPhoto('student1_photo.jpg')"> Student 1</td> <!-- Profile photo added -->
                                <td>Roll-001</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><img src="student2_photo.jpg" class="profile-photo" onclick="zoomPhoto('student2_photo.jpg')"> Student 2</td> <!-- Profile photo added -->
                                <td>Roll-002</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><img src="student3_photo.jpg" class="profile-photo" onclick="zoomPhoto('student3_photo.jpg')"> Student 3</td> <!-- Profile photo added -->
                                <td>Roll-003</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <!-- Add more students dynamically -->
                            <tr>
                                <td>4</td>
                                <td><img src="student4_photo.jpg" class="profile-photo" onclick="zoomPhoto('student4_photo.jpg')"> Student 4</td> <!-- Profile photo added -->
                                <td>Roll-004</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><img src="student5_photo.jpg" class="profile-photo" onclick="zoomPhoto('student5_photo.jpg')"> Student 5</td> <!-- Profile photo added -->
                                <td>Roll-005</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>6</td>
                                <td><img src="student6_photo.jpg" class="profile-photo" onclick="zoomPhoto('student6_photo.jpg')"> Student 6</td> <!-- Profile photo added -->
                                <td>Roll-006</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>7</td>
                                <td><img src="student7_photo.jpg" class="profile-photo" onclick="zoomPhoto('student7_photo.jpg')"> Student 7</td> <!-- Profile photo added -->
                                <td>Roll-007</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>8</td>
                                <td><img src="student8_photo.jpg" class="profile-photo" onclick="zoomPhoto('student8_photo.jpg')"> Student 8</td> <!-- Profile photo added -->
                                <td>Roll-008</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>9</td>
                                <td><img src="student9_photo.jpg" class="profile-photo" onclick="zoomPhoto('student9_photo.jpg')"> Student 9</td> <!-- Profile photo added -->
                                <td>Roll-009</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>10</td>
                                <td><img src="student10_photo.jpg" class="profile-photo" onclick="zoomPhoto('student10_photo.jpg')"> Student 10</td> <!-- Profile photo added -->
                                <td>Roll-010</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>11</td>
                                <td><img src="student11_photo.jpg" class="profile-photo" onclick="zoomPhoto('student11_photo.jpg')"> Student 11</td> <!-- Profile photo added -->
                                <td>Roll-011</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>12</td>
                                <td><img src="student12_photo.jpg" class="profile-photo" onclick="zoomPhoto('student12_photo.jpg')"> Student 12</td> <!-- Profile photo added -->
                                <td>Roll-012</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>13</td>
                                <td><img src="student13_photo.jpg" class="profile-photo" onclick="zoomPhoto('student13_photo.jpg')"> Student 13</td> <!-- Profile photo added -->
                                <td>Roll-013</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>14</td>
                                <td><img src="student14_photo.jpg" class="profile-photo" onclick="zoomPhoto('student14_photo.jpg')"> Student 14</td> <!-- Profile photo added -->
                                <td>Roll-014</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>15</td>
                                <td><img src="student15_photo.jpg" class="profile-photo" onclick="zoomPhoto('student15_photo.jpg')"> Student 15</td> <!-- Profile photo added -->
                                <td>Roll-015</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>16</td>
                                <td><img src="student16_photo.jpg" class="profile-photo" onclick="zoomPhoto('student16_photo.jpg')"> Student 16</td> <!-- Profile photo added -->
                                <td>Roll-016</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>17</td>
                                <td><img src="student17_photo.jpg" class="profile-photo" onclick="zoomPhoto('student17_photo.jpg')"> Student 17</td> <!-- Profile photo added -->
                                <td>Roll-017</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>18</td>
                                <td><img src="student18_photo.jpg" class="profile-photo" onclick="zoomPhoto('student18_photo.jpg')"> Student 18</td> <!-- Profile photo added -->
                                <td>Roll-018</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>19</td>
                                <td><img src="student19_photo.jpg" class="profile-photo" onclick="zoomPhoto('student19_photo.jpg')"> Student 19</td> <!-- Profile photo added -->
                                <td>Roll-019</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                            <tr>
                                <td>20</td>
                                <td><img src="student20_photo.jpg" class="profile-photo" onclick="zoomPhoto('student20_photo.jpg')"> Student 20</td> <!-- Profile photo added -->
                                <td>Roll-020</td>
                                <td><button class="btn btn-primary">View Details</button></td> <!-- Button added -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-Vxngwta4lAF6qyGrOWjH4wjvI0tUXpbr+WQl5fTlH4f/UjZwAcoyA+zVzttqFz2e" crossorigin="anonymous"></script>

<!-- JavaScript for search functionality -->
<script>
function searchTable() {
  // Declare variables
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("searchInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("studentTable");
  tr = table.getElementsByTagName("tr");

  // Loop through all table rows, and hide those who don't match the search query
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td");
    for (var j = 0; j < td.length; j++) {
      if (td[j]) {
        txtValue = td[j].textContent || td[j].innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
          break;
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  }

  // Update total students count in batch details
  updateTotalStudents();
}

function updateTotalStudents() {
  var totalStudents = document.getElementById("totalStudents");
  var totalStudentsSection = document.getElementById("totalStudentsSection");
  var table = document.getElementById("studentTable");
  var rowCount = table.rows.length - 1; // Exclude header row
  totalStudents.innerText = rowCount;
  totalStudentsSection.style.display = "block"; // Show the total students section
}

function zoomPhoto(photoUrl) {
    var modal = document.getElementById("photoModal");
    var modalImg = document.getElementById("zoomedPhoto");
    modal.style.display = "block";
    modalImg.src = photoUrl;
    document.body.style.overflow = "hidden"; // Prevent scrolling on the background
}

function closeModal() {
    var modal = document.getElementById("photoModal");
    modal.style.display = "none";
    document.body.style.overflow = ""; // Enable scrolling on the background
}
</script>

<!-- Modal for zoomed photo -->
<div id="photoModal" class="modal" onclick="closeModal()">
    <span class="close">&times;</span>
    <img class="modal-content" id="zoomedPhoto">
</div>

</body>
</html>