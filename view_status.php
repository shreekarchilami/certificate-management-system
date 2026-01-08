<?php
session_start();
include "db.php";

/* ---- STUDENT PROTECTION ---- */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login_student.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Certificate Status</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
        }

        table {
            width: 90%;
            margin: 30px auto;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #bfdbfe;
        }

        .pending {
            color: orange;
            font-weight: bold;
        }

        .approved {
            color: green;
            font-weight: bold;
        }

        .rejected {
            color: red;
            font-weight: bold;
        }

        .back {
            display: block;
            width: 200px;
            margin: 30px auto;
            text-align: center;
            background: #2563eb;
            color: white;
            padding: 10px;
            border-radius: 20px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<h2>📋 My Certificate Requests</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Certificate Type</th>
        <th>Purpose</th>
        <th>Status</th>
        <th>Admin Remark</th>
        <th>Date</th>
    </tr>

<?php
$query = "
SELECT 
    certificate_type,
    purpose,
    status,
    admin_remark,
    created_at,
    id
FROM certificate_requests
WHERE user_id = '$user_id'
ORDER BY id DESC
";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {

    $statusClass = strtolower($row['status']);

    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['certificate_type']}</td>";
    echo "<td>{$row['purpose']}</td>";
    echo "<td class='{$statusClass}'>{$row['status']}</td>";
    echo "<td>".($row['admin_remark'] ?? '-')."</td>";
    echo "<td>{$row['created_at']}</td>";
    echo "</tr>";
}
?>

</table>

<a href="student_dashboard.php" class="back">⬅ Back to Dashboard</a>

</body>
</html>