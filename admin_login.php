<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
            text-align: center;
            padding-top: 100px;
        }
        form {
            background: white;
            padding: 30px;
            display: inline-block;
            box-shadow: 0 0 10px gray;
            border-radius: 10px;
        }
        input {
            padding: 10px;
            margin: 10px;
            width: 250px;
        }
        button {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <form action="admin_dashboard.php" method="POST">
        <h2>Admin Login</h2>
        <input type="text" name="admin_name" placeholder="Admin Name" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
