<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'cse_database';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query for Section C (141+ records)
$sql = "SELECT * FROM student_details LIMIT 70 OFFSET 70";
$student_result = $conn->query($sql);


// Function to fetch subject results
function fetchSubjectResults($conn, $usn, $subject_table) {
    $query = "SELECT ci_1, ci_2, IA_total, Assign, lab_marks, t_marks, res 
              FROM $subject_table WHERE usn = '$usn'";
    $result = $conn->query($query);
    return $result->fetch_assoc();
}

// Subject table names and their display names
$subject_names = [
    'sub_1' => 'BCS501',
    'sub_2' => 'BCS502',
    'sub_3' => 'BCS503',
    'sub_4' => 'BCSL504',
    'sub_5' => 'BCS515B',
    'sub_6' => 'BCS586',
    'sub_7' => 'BRMK557',
    'sub_8' => 'BCS508',
    'sub_9' => 'BNSK/BPEK/BYO-559'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Section C - Student Results</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: center; }
        th { background: #6c5ce7; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        h1 { text-align: center; color: #333; }
        .subject-separator td { border-right: 4px solid #333; }
    </style>
</head>
<body>
    <h1>Section C: Student Results</h1>
    <table>
        <thead>
            <tr>
                <th rowspan="2">USN</th>
                <th rowspan="2">Name</th>
                
                <?php foreach ($subject_names as $subject) { ?>
                    <th colspan="7"><?php echo $subject; ?></th>
                <?php } ?>
            </tr>
            <tr>
                <?php foreach ($subject_names as $subject) { ?>
                    <th>CI-1</th>
                    <th>CI-2</th>
                    <th>IA Total</th>
                    <th>Assignment</th>
                    <th>Lab</th>
                    <th>Total</th>
                    <th>Result</th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($student = $student_result->fetch_assoc()) {
                $usn = $student['usn'];
                echo "<tr>";
                echo "<td>{$usn}</td>";
                echo "<td>{$student['name']}</td>";
               
                // Fetch and display subject results
                foreach (array_keys($subject_names) as $subject_table) {
                    $subject_result = fetchSubjectResults($conn, $usn, $subject_table);

                    if ($subject_result) {
                        echo "<td>{$subject_result['ci_1']}</td>";
                        echo "<td>{$subject_result['ci_2']}</td>";
                        echo "<td>{$subject_result['IA_total']}</td>";
                        echo "<td>{$subject_result['Assign']}</td>";
                        echo "<td>{$subject_result['lab_marks']}</td>";
                        echo "<td>{$subject_result['t_marks']}</td>";
                        echo "<td>{$subject_result['res']}</td>";
                    } else {
                        echo "<td colspan='7'>N/A</td>"; // If no data found
                    }

                    // Add vertical separator after each subject except the last
                    if ($subject_table !== 'sub_9') {
                        echo "<td class='subject-separator'>&nbsp;</td>";
                    }
                }

                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>

<?php
$conn->close();
?>
