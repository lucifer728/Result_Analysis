<?php
$conn = new mysqli("localhost", "root", "", "cse_database");
$usn = $_GET['usn'];

$student = $conn->query("SELECT * FROM student_details WHERE usn='$usn'")->fetch_assoc();

// Fetch marks for graph
$subjects = [];
$tmarks = [];
for ($i = 1; $i <= 9; $i++) {
    $sub_table = "first_sub_$i";
    $q = $conn->query("SELECT * FROM $sub_table WHERE usn='$usn'");
    if ($q->num_rows > 0) {
        $row = $q->fetch_assoc();
        $subjects[] = "Subject $i";
        $tmarks[] = $row['t_marks'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Full Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial; padding: 30px; background: #f5f5f5; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 20px; box-shadow: 0 0 10px gray; }
        h2 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #007BFF; color: white; }
        canvas {
            margin: 40px auto;
            display: block;
            max-width: 700px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2><?= $student['name'] ?> (<?= $student['usn'] ?>)</h2>
    <p><strong>Father's Name:</strong> <?= $student['father_name'] ?></p>
    <p><strong>Email:</strong> <?= $student['email'] ?></p>
    <p><strong>Contact:</strong> <?= $student['contact_no'] ?></p>

    <h3>Subject-wise Marks</h3>
    <table>
        <tr>
            <th>Subject</th>
            <th>CI 1</th>
            <th>CI 2</th>
            <th>IA Total</th>
            <th>Assignment</th>
            <th>Lab Marks</th>
            <th>Total Marks (out of 50)</th>
            <th>Result</th>
        </tr>
        <?php
        for ($i = 1; $i <= 9; $i++) {
            $sub_table = "first_sub_$i";
            $q = $conn->query("SELECT * FROM $sub_table WHERE usn='$usn'");
            if ($q->num_rows > 0) {
                $row = $q->fetch_assoc();
                echo "<tr>
                        <td>Subject $i</td>
                        <td>{$row['ci_1']}</td>
                        <td>{$row['ci_2']}</td>
                        <td>{$row['IA_total']}</td>
                        <td>{$row['Assign']}</td>
                        <td>{$row['lab_marks']}</td>
                        <td>{$row['t_marks']}</td>
                        <td>{$row['res']}</td>
                    </tr>";
            }
        }
        ?>
    </table>

    <h3 style="text-align:center;">📊 Performance Graph (Total Marks out of 50)</h3>
    <canvas id="performanceChart"></canvas>
</div>

<script>
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($subjects) ?>,
            datasets: [{
                label: 'Total Marks (out of 50)',
                data: <?= json_encode($tmarks) ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                hoverBackgroundColor: 'rgba(75, 192, 192, 0.9)'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 50 // 👈 fixed to 50
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
</body>
</html>
