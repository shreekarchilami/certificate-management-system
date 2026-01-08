<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #7c3aed, #9333ea);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: white;
            width: 380px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #1f2937;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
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
            background: #7c3aed;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #6d28d9;
        }

        .links {
            text-align: center;
            margin-top: 20px;
        }

        .links a {
            text-decoration: none;
            color: #7c3aed;
            font-weight: bold;
            font-size: 14px;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .note {
            text-align: center;
            font-size: 13px;
            color: #555;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>🧑‍💼 Admin Login</h2>

    <form method="post" action="login_process.php">

    <label>Email</label>
    <input type="email" name="email" placeholder="Enter admin email" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter password" required>

    <button class="btn" name="login">Login</button>

</form>

    <div class="links">
        <p><a href="index.php">⬅ Back to Home</a></p>
    </div>

    <div class="note">
        * Only authorized admins can log in
    </div>
</div>

</body>
</html>