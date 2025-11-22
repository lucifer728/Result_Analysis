<?php
require_once __DIR__ . '/vendor/autoload.php'; // Path to Composer autoload

$conn = new mysqli("localhost", "root", "", "cse_database");

if (!$conn || $conn->connect_error) {
    die("DB Connection failed");
}

if (!isset($_GET['usn'])) {
    die("USN not provided");
}

$usn = $_GET['usn'];

// Fetch student details
$stmt = $conn->prepare("SELECT * FROM student_details WHERE usn = ?");
$stmt->bind_param("s", $usn);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) die("No data found");

$courses = [
    "Computer Networks (BCS502)", "Web Tech Lab (BCSL504)", "Artificial Intelligence (BCS515B)",
    "Machine Intelligence (BCS5586)", "Research Methodology (BRMK557)", "Environmental Science (BCS508)",
    "BNSK559-BPEK559-BYO559", "SEPM (BCS501)", "Elective"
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

// Prepare PDF content
$html = "
<h2 style='text-align:center;'>Student Result</h2>
<p><strong>USN:</strong> {$usn}</p>
<p><strong>Name:</strong> {$student['name']}</p>
<p><strong>Father's Name:</strong> {$student['father_name']}</p>
<p><strong>Email:</strong> {$student['email']}</p>
<p><strong>Contact:</strong> {$student['contact_no']}</p>
<br>
<table border='1' width='100%' style='border-collapse: collapse;'>
<tr>
    <th>Subject</th><th>IA-1</th><th>IA-2</th><th>IA Total</th><th>Assignment</th><th>Lab</th><th>Total</th><th>Result</th>
</tr>";

$overall = "PASS";
for ($i = 0; $i < 9; $i++) {
    $sub = $marks[$i];
    if ($sub) {
        if ($sub['res'] === "Fail") $overall = "FAIL";
        $html .= "<tr>
            <td>{$courses[$i]}</td>
            <td>{$sub['ci_1']}</td>
            <td>{$sub['ci_2']}</td>
            <td>{$sub['IA_total']}</td>
            <td>{$sub['Assign']}</td>
            <td>{$sub['lab_marks']}</td>
            <td>{$sub['t_marks']}</td>
            <td>{$sub['res']}</td>
        </tr>";
    } else {
        $html .= "<tr><td>{$courses[$i]}</td><td colspan='7'>No Data</td></tr>";
    }
}

$html .= "</table><br><h3>Final Result: $overall</h3>";

// Generate PDF
$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output("Result_$usn.pdf", "D");
?>
