<?php
$conn = new mysqli("localhost", "root", "", "cse_database");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin = $_POST['admin_name'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM teacher_login WHERE admin_name='$admin' AND password='$pass'";
    $result = $conn->query($sql);
    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $admin;
    } else {
        echo "<h3 style='color:red;text-align:center;'>Invalid Credentials!</h3>";
        exit();
    }
}

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch student details
$search = isset($_GET['search']) ? $_GET['search'] : '';
$student_sql = "SELECT * FROM student_details WHERE usn LIKE '%$search%' OR name LIKE '%$search%' ORDER BY usn";
$students = $conn->query($student_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; background: #f8f8f8; }
        .container { width: 95%; margin: auto; padding: 20px; }
        h2 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th { background: #4CAF50; color: white; }
        input[type='text'] {
            width: 300px;
            padding: 10px;
        }
        .actions {
            margin-bottom: 20px;
            text-align: center;
        }
        .actions button {
            padding: 10px 15px;
            background: #007BFF;
            color: white;
            border: none;
            margin: 5px;
            cursor: pointer;
            border-radius: 5px;
        }
        a { text-decoration: none; color: blue; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome Admin: <?= $_SESSION['admin'] ?></h2>

        <!-- Search Student -->
        <form method="GET">
            <input type="text" name="search" placeholder="Search by USN or Name" value="<?= $search ?>">
            <button type="submit">Search</button>
        </form>

        <!-- Action Buttons -->
        <div class="actions">
            <form method="GET" action="top_ranker.php" style="display:inline;">
                <button type="submit">Top Ranker</button>
            </form>
            <form method="POST" action="logout.php" style="display:inline;">
                <button type="submit">Logout</button>
            </form>
        </div>

        <!-- Student Table -->
        <table>
            <tr>
                <th>USN</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>View All Subjects</th>
            </tr>
            <?php
            if ($students->num_rows > 0) {
                while ($row = $students->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['usn']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['father_name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['contact_no']}</td>
                            <td><a href='view_student_all.php?usn={$row['usn']}'>View</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No students found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
