<?php
// Database connection configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "cse_database";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add/Update/Delete operations
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usn = $_POST['usn'];
    $ia1 = isset($_POST['ia1']) ? $_POST['ia1'] : 0;
    $ia2 = isset($_POST['ia2']) ? $_POST['ia2'] : 0;
    $assignment = isset($_POST['assignment']) ? $_POST['assignment'] : 0;
    $lab = isset($_POST['lab']) ? $_POST['lab'] : 0;

    $ia_total = ($ia1 + $ia2) / 2;
    $t_marks = $ia_total + $assignment + $lab;
    $res = ($t_marks >= 18) ? "Pass" : "Fail";

    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == "add") {
            $check_sql = "SELECT * FROM first_sub_7 WHERE usn = '$usn'";
            $result = $conn->query($check_sql);

            if ($result->num_rows > 0) {
                $sql = "UPDATE first_sub_7 
                        SET ci_1 = '$ia1', ci_2 = '$ia2', IA_total = '$ia_total', 
                            Assign = '$assignment', lab_marks = '$lab', t_marks = '$t_marks', res = '$res' 
                        WHERE usn = '$usn'";
                $conn->query($sql);
            } else {
                $sql = "INSERT INTO first_sub_7 (usn, ci_1, ci_2, IA_total, Assign, lab_marks, t_marks, res) 
                        VALUES ('$usn', '$ia1', '$ia2', '$ia_total', '$assignment', '$lab', '$t_marks', '$res')";
                $conn->query($sql);
            }
        } elseif ($action == "delete") {
            $sql = "DELETE FROM first_sub_7 WHERE usn = '$usn'";
            $conn->query($sql);
        }
    }
}

$sql = "SELECT * FROM first_sub_7";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CN-BCS502</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        h1, h2 { text-align: center; color: #333; }
        .container { margin: 20px auto; max-width: 1200px; background: #fff; padding: 20px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table th, table td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        table th { background-color: #6c5ce7; color: white; }
        .action-btn { padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; color: white; }
        .add-btn { background-color: #0984e3; }
        .delete-btn { background-color: #d63031; }
        input { margin: 5px; padding: 8px; }
        .back-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px 20px;
            background-color: #00b894;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .back-btn:hover {
            background-color: #019875;
        }
    </style>
</head>
<body>
    <h1>Student Marks Table</h1>
    <h2>Enviromental Studies & E-Waste Management(BCS508)</h2>
    <div class="container">
        <a href="/college%20project/teachers_login/cse%20teacher/cse_teacher_login.html" class="back-btn">⬅ Back</a>
        <form method="POST">
            <input type="hidden" name="action" value="add" />
            <input type="text" name="usn" placeholder="USN" required />
            <input type="number" name="ia1" placeholder="IA-1 Marks" />
            <input type="number" name="ia2" placeholder="IA-2 Marks" />
            <input type="number" name="assignment" placeholder="Assignment Marks" />
            <input type="number" name="lab" placeholder="Lab Marks" />
            <button class="action-btn add-btn" type="submit">Add/Update Student</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>USN</th>
                    <th>IA-1</th>
                    <th>IA-2</th>
                    <th>IA Total</th>
                    <th>Assignment</th>
                    <th>Lab</th>
                    <th>Total</th>
                    <th>Result</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Remarks</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php
                            $percentage = number_format(($row['t_marks'] / 50) * 100, 2);
                            if ($percentage >= 85) {
                                $grade = "A";
                                $remark = "Excellent";
                            } elseif ($percentage >= 70) {
                                $grade = "B";
                                $remark = "Good";
                            } elseif ($percentage >= 50) {
                                $grade = "C";
                                $remark = "Average";
                            } else {
                                $grade = "F";
                                $remark = "Poor";
                            }
                        ?>
                        <tr>
                            <td><?php echo $row['usn']; ?></td>
                            <td><?php echo $row['ci_1']; ?></td>
                            <td><?php echo $row['ci_2']; ?></td>
                            <td><?php echo $row['IA_total']; ?></td>
                            <td><?php echo $row['Assign']; ?></td>
                            <td><?php echo $row['lab_marks']; ?></td>
                            <td><?php echo $row['t_marks']; ?></td>
                            <td><?php echo $row['res']; ?></td>
                            <td><?php echo $percentage; ?>%</td>
                            <td><?php echo $grade; ?></td>
                            <td><?php echo $remark; ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete" />
                                    <input type="hidden" name="usn" value="<?php echo $row['usn']; ?>" />
                                    <button class="action-btn delete-btn" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="12">No records found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>
