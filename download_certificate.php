<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

/* ---------------- STUDENT PROTECTION ---------------- */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    die("Unauthorized access");
}

/* ---------------- TCPDF ---------------- */
require_once __DIR__ . '/tcpdf/tcpdf.php';

/* ---------------- VALIDATE INPUT ---------------- */
if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

/* ---------------- FETCH APPROVED & NOT DOWNLOADED CERTIFICATE ---------------- */
$query = "
SELECT 
    cr.id,
    cr.certificate_type,
    cr.purpose,
    cr.downloaded,
    u.name,
    u.srn,
    u.semester
FROM certificate_requests cr
JOIN users u ON cr.user_id = u.id
WHERE cr.id = '$id'
  AND cr.user_id = '$user_id'
  AND cr.status = 'Approved'
  AND cr.downloaded = 0
LIMIT 1
";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Certificate already downloaded or not approved.");
}

$row = mysqli_fetch_assoc($result);

/* ---------------- CREATE PDF ---------------- */
$pdf = new TCPDF();
$pdf->SetCreator('Certificate System');
$pdf->SetAuthor('KLE Institute of Technology');
$pdf->SetTitle('Student Certificate');
$pdf->AddPage();
$pdf->SetFont('times', '', 14);

$html = '
<style>
.certificate {
    border: 6px solid #c9a227;
    padding: 30px;
    text-align: center;
    font-family: times;
}
.header {
    font-size: 26px;
    font-weight: bold;
}
.sub {
    font-size: 14px;
}
.title {
    font-size: 22px;
    margin: 20px 0;
    text-decoration: underline;
}
.content {
    font-size: 16px;
    line-height: 1.8;
}
</style>

<div class="certificate">
    <div class="header">K.L.E Institute of Technology</div>
    <div class="sub">Hubballi – 580027</div>
    <br>

    <div class="title">CERTIFICATE</div>

    <div class="content">
        This is to certify that <b>'.$row['name'].'</b><br><br>

        bearing SRN <b>'.$row['srn'].'</b>, currently studying in  
        <b>Semester '.$row['semester'].'</b>,<br><br>

        has been issued a <b>'.$row['certificate_type'].'</b><br><br>

        for the purpose of <b>'.$row['purpose'].'</b>.
    </div>

    <br><br>
    <b>Date:</b> '.date("d-m-Y").'

    <br><br><br>

    <table width="100%">
        <tr>
            <td align="left">
                ___________________<br>
                Coordinator
            </td>
            <td align="right">
                ___________________<br>
                Principal
            </td>
        </tr>
    </table>
</div>
';

$pdf->writeHTML($html, true, false, true, false, '');

/* ---------------- MARK AS DOWNLOADED (ONCE) ---------------- */
mysqli_query(
    $conn,
    "UPDATE certificate_requests 
     SET downloaded = 1,
         downloaded = NOW()
     WHERE id = '$id' AND user_id = '$user_id'"
);

/* ---------------- FORCE DOWNLOAD ---------------- */
$pdf->Output('certificate_'.$row['srn'].'.pdf', 'D');
exit();