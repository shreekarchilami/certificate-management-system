<?php
include "db.php";

$name = $_POST['name'];
$srn = $_POST['srn'];
$semester = $_POST['semester'];
$department = $_POST['department'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users 
(name,email,password,role,srn,semester,department)
VALUES
('$name','$email','$password','student','$srn','$semester','$department')";

if (mysqli_query($conn, $sql)) {
    header("Location: login_student.php");
} else {
    echo "Registration failed";
}