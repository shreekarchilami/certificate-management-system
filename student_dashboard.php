<?php
session_start();
include "db.php";

/* ---- STUDENT PROTECTION ---- */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login_student.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH STUDENT DETAILS */
$student = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6fb;
}

/* HEADER */
.header{
    background:linear-gradient(135deg,#2563eb,#0ea5e9);
    color:white;
    padding:25px;
    position:relative;
}

.logout{
    position:absolute;
    right:20px;
    top:20px;
    background:#ef4444;
    color:white;
    padding:8px 18px;
    border-radius:20px;
    text-decoration:none;
}

.header-content{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:15px;
}

.header-content img{
    width:60px;
    height:60px;
    border-radius:50%;
    border:3px solid white;
}

/* PROFILE CARD */
.profile{
    width:80%;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
}

.profile h3{
    margin-bottom:15px;
    color:#1f2937;
}

.profile-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:15px;
}

.profile-box{
    background:#eef2ff;
    padding:15px;
    border-radius:12px;
    font-weight:bold;
    color:#1e40af;
}

/* DASHBOARD CARDS */
.cards{
    width:80%;
    margin:40px auto;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.2);
    text-align:center;
    transition:transform 0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card h3{
    margin-bottom:10px;
    color:#1f2937;
}

.card p{
    color:#6b7280;
    font-size:14px;
}

.card a{
    display:inline-block;
    margin-top:15px;
    padding:10px 20px;
    background:#2563eb;
    color:white;
    border-radius:20px;
    text-decoration:none;
}

.card a:hover{
    background:#1d4ed8;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <a href="logout.php" class="logout">Logout</a>

    <div class="header-content">
        <img src="images/profile.png">
        <div>
            <h2><?php echo $_SESSION['name']; ?></h2>
            <p>Student Dashboard</p>
        </div>
    </div>
</div>

<!-- PROFILE -->
<div class="profile">
    <h3>👤 My Profile</h3>

    <div class="profile-grid">
        <div class="profile-box">SRN: <?php echo $student['srn']; ?></div>
        <div class="profile-box">Semester: <?php echo $student['semester']; ?></div>
        <div class="profile-box">Department: <?php echo $student['department']; ?></div>
        <div class="profile-box">Email: <?php echo $student['email']; ?></div>
    </div>
</div>

<!-- ACTION CARDS -->
<div class="cards">

    <div class="card">
        <h3>📄 Request Certificate</h3>
        <p>Apply for a new certificate request</p>
        <a href="request_certificate.php">Request</a>
    </div>

    <div class="card">
        <h3>📋 View Status</h3>
        <p>Check approval or rejection status</p>
        <a href="view_status.php">View</a>
    </div>

    <div class="card">
        <h3>📂 My Certificates</h3>
        <p>Download approved certificates</p>
        <a href="my_certificates.php">Open</a>
    </div>

</div>

</body>
</html>