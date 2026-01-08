<?php
session_start();
include "db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

$id = $_POST['id'];
$status = $_POST['status'];
$remark = $_POST['remark'];

/* Prevent re-approval or re-reject */
$check = mysqli_query($conn,
    "SELECT status FROM certificate_requests WHERE id='$id'"
);
$row = mysqli_fetch_assoc($check);

if ($row['status'] !== 'Pending') {
    die("Already decided");
}

/* Update only once */
mysqli_query($conn,
    "UPDATE certificate_requests 
     SET status='$status',
         admin_remark='$remark',
         decision_at=NOW(),
         action_date=CURDATE()
     WHERE id='$id'"
);

header("Location: admin_dashboard.php");
exit();