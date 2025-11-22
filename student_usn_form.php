<!-- student_usn_form.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Result Portal</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #fff3e0);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-box {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h3>Check Your Result</h3>
        <form action="student_result.php" method="get">
            <input type="text" name="usn" class="form-control mb-3" placeholder="Enter your USN" required>
            <button type="submit" class="btn btn-primary">Show Result</button>
        </form>
    </div>
</body>
</html>
