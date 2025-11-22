<?php
session_start();

// DB connection
$conn = new mysqli("localhost", "root", "", "cse_database");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get login credentials
$admin_name = $_POST['username'];
$password = $_POST['password'];

// Authenticate mentor
$sql = "SELECT * FROM teacher_login WHERE admin_name = '$admin_name' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $mentor = $result->fetch_assoc();
    $semester = $mentor['semester'];
    $course = $mentor['course_name'];

    echo "<h2>Welcome, Mentor $admin_name</h2>";
    echo "<h3>Course: $course | Semester: $semester</h3>";
    echo "<h3>All Students' Results</h3>";

    // SUBJECT TABLES
    $subjects = [
        "first_sub_1" => "Subject 1",
        "first_sub_2" => "Subject 2",
        "first_sub_3" => "Subject 3",
        "first_sub_4" => "Subject 4",
        "first_sub_5" => "Subject 5",
        "first_sub_6" => "Subject 6",
        "first_sub_7" => "Subject 7",
        "first_sub_8" => "Subject 8",
        "first_sub_9" => "Subject 9"
    ];

    foreach ($subjects as $table => $name) {
        $sql_sub = "SELECT * FROM $table";
        $res_sub = $conn->query($sql_sub);

        echo "<h4>$name</h4>";
        if ($res_sub && $res_sub->num_rows > 0) {
            echo "<table border='1' cellpadding='8'>
                    <tr>
                        <th>USN</th>
                        <th>IA1</th>
                        <th>IA2</th>
                        <th>Assignment</th>
                        <th>Lab</th>
                        <th>Total</th>
                        <th>Result</th>
                        <th>Percentage</th>
                        <th>Grade</th>
                        <th>Remark</th>
                    </tr>";
            while ($row = $res_sub->fetch_assoc()) {
                $percent = number_format(($row['t_marks'] / 50) * 100, 2);
                $grade = ($percent >= 85) ? "A" : (($percent >= 70) ? "B" : (($percent >= 50) ? "C" : "F"));
                $remark = ($grade == "A") ? "Excellent" : (($grade == "B") ? "Good" : (($grade == "C") ? "Average" : "Poor"));

                // Link to student performance page (open in new tab)
                $usn_link = "http://localhost/college%20project/Branch%20name/cse/student_performance.php?usn={$row['usn']}";

                echo "<tr>
                        <td><a href='$usn_link' target='_blank'>{$row['usn']}</a></td>
                        <td>{$row['ci_1']}</td>
                        <td>{$row['ci_2']}</td>
                        <td>{$row['Assign']}</td>
                        <td>{$row['lab_marks']}</td>
                        <td>{$row['t_marks']}</td>
                        <td>{$row['res']}</td>
                        <td>{$percent}%</td>
                        <td>$grade</td>
                        <td>$remark</td>
                    </tr>";
            }
            echo "</table><br>";
        } else {
            echo "<p>No records found for $name</p>";
        }
    }
} else {
    echo "<p>Invalid mentor credentials.</p>";
}

$conn->close();
?>
