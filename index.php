<!DOCTYPE html>
<html>
<head>
    <title>Certificate Request System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background: white;
            width: 360px;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 30px;
            color: #1f2937;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 16px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .admin {
            background: #7c3aed;
        }

        .admin:hover {
            background: #6d28d9;
        }

        p {
            margin-top: 25px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Certificate Request System</h2>

    <a href="login_student.php" class="btn">👨‍🎓 Student Login</a>
    <a href="login_admin.php" class="btn admin">🧑‍💼 Admin Login</a>

    <p>College Office & Student Portal</p>
</div>

</body>
</html>