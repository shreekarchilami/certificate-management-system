<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

/* ---- ADMIN PROTECTION ---- */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}

/* DATE FILTER */
$filter_date = $_GET['filter_date'] ?? date('Y-m-d');

/* DASHBOARD COUNTS (DATE WISE) */
$total = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) t FROM certificate_requests WHERE DATE(request_date)='$filter_date'")
)['t'];

$pending = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) p FROM certificate_requests 
     WHERE status='Pending' AND DATE(request_date)='$filter_date'")
)['p'];

$approved = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) a FROM certificate_requests 
     WHERE status='Approved' AND DATE(request_date)='$filter_date'")
)['a'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6fb;
}

/* HEADER */
.header{
    background:linear-gradient(135deg,#7c3aed,#9333ea);
    color:white;
    padding:25px;
    position:relative;
    text-align:center;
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

.admin-info{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
}

.admin-info img{
    width:60px;
    height:60px;
    border-radius:50%;
    border:3px solid white;
}

/* DATE FILTER */
.date-filter{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:12px;
    margin:30px 0;
}

.date-filter label{
    font-weight:bold;
    color:#4f46e5;
}

.date-filter input[type="date"]{
    padding:8px 12px;
    border-radius:8px;
    border:2px solid #6366f1;
    font-weight:bold;
    background:#eef2ff;
    color:#1e3a8a;
}

.date-filter button{
    background:#4f46e5;
    color:white;
    border:none;
    padding:8px 16px;
    border-radius:8px;
    cursor:pointer;
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
    width:85%;
    margin:40px auto;
}

.card{
    background:linear-gradient(135deg,#6366f1,#4f46e5);
    color:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
    text-align:center;
    transition:transform 0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card h3{
    font-size:15px;
    opacity:0.9;
}

.card p{
    font-size:34px;
    font-weight:bold;
}

/* TABLE */
table{
    width:100%;
    background:white;
    border-collapse:collapse;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

th{
    background:#ede9fe;
    color:#4c1d95;
}

/* STATUS BADGES */
.badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:bold;
    text-transform:uppercase;
}

.badge.approved{ background:#dcfce7; color:#166534; }
.badge.pending{ background:#fef3c7; color:#92400e; }
.badge.rejected{ background:#fee2e2; color:#991b1b; }

/* BUTTONS */
.btn-approve{
    background:#22c55e;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
}

.btn-reject{
    background:#ef4444;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
}

input[type=text]{
    width:130px;
    padding:6px;
    border-radius:6px;
    border:1px solid #ccc;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <a href="logout.php" class="logout">Logout</a>

    <div class="admin-info">
        <img src="images/profile1.png">
        <div>
            <h2><?php echo $_SESSION['name']; ?></h2>
            <p>Admin Dashboard</p>
        </div>
    </div>
</div>

<!-- DATE FILTER -->
<form method="get">
    <div class="date-filter">
        <label>📅 Select Date</label>
        <input type="date" name="filter_date" value="<?php echo $filter_date; ?>">
        <button type="submit">View</button>
    </div>
</form>

<!-- STATS -->
<div class="stats">
    <div class="card">
        <h3>Total Requests</h3>
        <p><?php echo $total; ?></p>
    </div>

    <div class="card">
        <h3>Pending</h3>
        <p><?php echo $pending; ?></p>
    </div>

    <div class="card">
        <h3>Approved</h3>
        <p><?php echo $approved; ?></p>
    </div>
</div>

<!-- REQUEST TABLE -->
<div style="width:90%; margin:40px auto;">
<h2 style="text-align:center;">📋 Student Certificate Requests</h2>

<table>
<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>SRN</th>
    <th>Certificate</th>
    <th>Purpose</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$q = "
SELECT cr.id, cr.certificate_type, cr.purpose, cr.status,
       u.name, u.srn
FROM certificate_requests cr
JOIN users u ON cr.user_id = u.id
WHERE DATE(cr.request_date)='$filter_date'
ORDER BY cr.id DESC
";
$r = mysqli_query($conn,$q);

while($row=mysqli_fetch_assoc($r)){
    $status=strtolower($row['status']);

    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['srn']}</td>
        <td>{$row['certificate_type']}</td>
        <td>{$row['purpose']}</td>
        <td><span class='badge {$status}'>{$row['status']}</span></td>
        <td>
            <form action='update_status.php' method='post'>
                <input type='hidden' name='id' value='{$row['id']}'>
                <input type='text' name='remark' placeholder='Remark'><br><br>
                <button class='btn-approve' name='status' value='Approved'>Approve</button>
                <button class='btn-reject' name='status' value='Rejected'>Reject</button>
            </form>
        </td>
    </tr>";
}
?>
</table>
</div>

</body>
</html>