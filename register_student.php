<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-box {
            background: white;
            width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #1f2937;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .btn {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #15803d;
        }

        .links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .links a {
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="register-box">
    <h2>🆕 Student Registration</h2>

    <form method="post" action="register_process.php">

    <label>Full Name</label>
    <input type="text" name="name" placeholder="Enter full name" required>

    <label>SRN</label>
    <input type="text" name="srn" placeholder="Enter SRN" required>

    <label>Semester</label>
    <input type="text" name="semester" placeholder="Enter semester" required>

    <label>Department</label>
    <input type="text" name="department" placeholder="Enter department" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="Enter email" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Create password" required>

    <button type="submit" class="btn">Register</button>

</form>

    <div class="links">
        <p>Already registered? <a href="login_student.php">Login here</a></p>
        <p><a href="index.php">⬅ Back to Home</a></p>
    </div>
</div>

</body>
</html>