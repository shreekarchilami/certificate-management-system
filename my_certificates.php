<?php
session_start();
include "db.php";

/* Student protection */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login_student.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Certificates</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 90%;
            margin: auto;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .btn {
            padding: 8px 14px;
            background: #22c55e;
            color: white;
            border-radius: 20px;
            text-decoration: none;
        }

        .downloaded {
            color: green;
            font-weight: bold;
        }

        .back {
            display: block;
            width: 200px;
            margin: 30px auto;
            text-align: center;
            background: #ef4444;
            color: white;
            padding: 10px;
            border-radius: 20px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<h2>📂 My Approved Certificates</h2>

<table>
<tr>
    <th>ID</th>
    <th>Certificate Type</th>
    <th>Purpose</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query(
    $conn,
    "SELECT * FROM certificate_requests 
     WHERE user_id='$user_id' AND status='Approved'"
);

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['certificate_type']; ?></td>
    <td><?php echo $row['purpose']; ?></td>

    <td>
        <?php if ($row['downloaded'] == 0) { ?>
            <a class="btn" href="download_certificate.php?id=<?php echo $row['id']; ?>">
                Download
            </a>
        <?php } else { ?>
            <span class="downloaded">Downloaded</span>
        <?php } ?>
    </td>
</tr>
<?php
}
?>

</table>

<a href="student_dashboard.php" class="back">⬅ Back to Dashboard</a>

</body>
</html>