<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB Connection
$conn = new mysqli("localhost", "root", "", "cse_database");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check USN from GET
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['usn'])) {
    $usn = $_GET['usn'];

    // Verify student exists
    $stmt = $conn->prepare("SELECT * FROM student_details WHERE usn = ?");
    $stmt->bind_param("s", $usn);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if (!$student) {
        echo "<h3 style='color:red; text-align:center; margin-top:100px;'>❌ No result found for USN: <b>$usn</b></h3>";
        echo "<div style='text-align:center; margin-top:20px;'><a href='student_usn_form.php' class='btn btn-secondary'>🔙 Go Back</a></div>";
        exit;
    }

    // Subjects
    $courses = [
        "Computer Networks (BCS502)",
        "Web Tech Lab (BCSL504)",
        "Artificial Intelligence (BCS515B)",
        "Machine Intelligence (BCS5586)",
        "Research Methodology (BRMK557)",
        "Environmental Science (BCS508)",
        "BNSK559-BPEK559-BYO559",
        "SEPM (BCS501)",
        "Elective"
    ];

    // Fetch subject marks
    $marks = [];
    for ($i = 1; $i <= 9; $i++) {
        $table = "first_sub_$i";
        $q = $conn->prepare("SELECT * FROM $table WHERE usn = ?");
        $q->bind_param("s", $usn);
        $q->execute();
        $r = $q->get_result();
        $marks[] = $r->fetch_assoc();
    }
} else {
    header("Location: student_usn_form.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Result</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f0f8ff;
        }
        .container {
            margin-top: 40px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .marks-table th {
            background: #007bff;
            color: white;
        }
        .result-pass { background-color: #d4edda; color: green; }
        .result-fail { background-color: #f8d7da; color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h3 class="text-center text-primary mb-4">Result for USN: <?php echo htmlspecialchars($usn); ?></h3>
        
        <h5>Student Details</h5>
        <table class="table table-bordered">
            <tr><th>Name</th><td><?php echo $student['name']; ?></td></tr>
            <tr><th>Father's Name</th><td><?php echo $student['father_name']; ?></td></tr>
            <tr><th>Email</th><td><?php echo $student['email']; ?></td></tr>
            <tr><th>Contact</th><td><?php echo $student['contact_no']; ?></td></tr>
        </table>

        <h5 class="mt-4">Subject-wise Marks</h5>
        <table class="table table-bordered marks-table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>IA-1</th>
                    <th>IA-2</th>
                    <th>IA Total</th>
                    <th>Assignment</th>
                    <th>Lab</th>
                    <th>Total</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $overall = "PASS";
                for ($i = 0; $i < 9; $i++) {
                    $sub = $marks[$i];
                    if ($sub) {
                        $cls = ($sub['res'] === "Fail") ? "result-fail" : "result-pass";
                        if ($sub['res'] === "Fail") $overall = "FAIL";
                        echo "<tr class='$cls'>";
                        echo "<td>{$courses[$i]}</td>";
                        echo "<td>{$sub['ci_1']}</td>";
                        echo "<td>{$sub['ci_2']}</td>";
                        echo "<td>{$sub['IA_total']}</td>";
                        echo "<td>{$sub['Assign']}</td>";
                        echo "<td>{$sub['lab_marks']}</td>";
                        echo "<td>{$sub['t_marks']}</td>";
                        echo "<td>{$sub['res']}</td>";
                        echo "</tr>";
                    } else {
                        echo "<tr><td>{$courses[$i]}</td><td colspan='7'>No Data</td></tr>";
                    }
                }
                ?>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <h5>Final Result:
                <span class="<?php echo ($overall == "PASS") ? 'text-success' : 'text-danger'; ?>">
                    <?php echo $overall; ?>
                </span>
            </h5>
            <a href="student_usn_form.php" class="btn btn-secondary mt-3">🔙 Check Another USN</a>
        </div>
    </div>
</body>
</html>
