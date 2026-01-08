<?php
session_start();
include "db.php";

/* Student protection */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login_student.php");
    exit();
}

/* WHEN FORM IS SUBMITTED */
if (isset($_POST['submit'])) {

    $user_id = $_SESSION['user_id'];
    $certificate_type = $_POST['certificate_type'];
    $purpose = $_POST['purpose'];

    mysqli_query($conn,
        "INSERT INTO certificate_requests (user_id, certificate_type, purpose, status)
         VALUES ('$user_id','$certificate_type','$purpose','Pending')"
    );

    header("Location: view_status.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Certificate</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .box {
            background: white;
            width: 420px;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            margin-top: 15px;
            display: block;
            color: #374151;
        }

        select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea {
            resize: none;
        }

        .btn {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>📄 Request Certificate</h2>

    <form method="post">

        <label>Certificate Type</label>
        <select name="certificate_type" required>
            <option value="">-- Select Certificate --</option>
            <option>Degree Certificate</option>
            <option>Provisional Certificate</option>
            <option>Consolidated Marks Memo</option>
            <option>Transfer Certificate</option>
            <option>Internship Certificate</option>
        </select>

        <label>Purpose</label>
        <textarea name="purpose" rows="4" placeholder="Enter purpose" required></textarea>

        <button type="submit" name="submit" class="btn">Submit Request</button>
    </form>

    <div class="back">
        <a href="student_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>