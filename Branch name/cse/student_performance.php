<?php
$usn = $_GET['usn'];

$conn = new mysqli("localhost", "root", "", "cse_database");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Subjects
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

$marks_data = [];
?>

<!-- Page Style -->
<style>
body {
    font-family: Arial, sans-serif;
    padding: 20px;
}
.container {
    display: flex;
    gap: 20px;
    align-items: flex-start;
}
.table-box {
    flex: 1;
}
.chart-box {
    flex: 1;
    max-width: 400px;
}
canvas {
    width: 100% !important;
    height: auto !important;
}
button.back-btn {
    margin-bottom: 15px;
    padding: 8px 16px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
button.back-btn:hover {
    background-color: #0056b3;
}
</style>

<!-- Back Button -->
<button class="back-btn" onclick="history.back()">← Back</button>

<h2>Performance Report for USN: <?php echo $usn; ?></h2>

<div class="container">
    <div class="table-box">
        <table border='1' cellpadding='8'>
            <tr>
                <th>Subject</th>
                <th>IA1</th>
                <th>IA2</th>
                <th>Assignment</th>
                <th>Lab</th>
                <th>Total Marks</th>
                <th>Result</th>
            </tr>
            <?php
            foreach ($subjects as $table => $subject_name) {
                $sql = "SELECT * FROM $table WHERE usn = '$usn'";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    echo "<tr>
                            <td>$subject_name</td>
                            <td>{$row['ci_1']}</td>
                            <td>{$row['ci_2']}</td>
                            <td>{$row['Assign']}</td>
                            <td>{$row['lab_marks']}</td>
                            <td>{$row['t_marks']}</td>
                            <td>{$row['res']}</td>
                          </tr>";
                    $marks_data[] = ["subject" => $subject_name, "marks" => $row['t_marks']];
                }
            }
            ?>
        </table>
    </div>

    <div class="chart-box">
        <canvas id="performanceChart"></canvas>
    </div>
</div>

<?php $conn->close(); ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('performanceChart').getContext('2d');

const chartData = {
    labels: <?php echo json_encode(array_column($marks_data, "subject")); ?>,
    datasets: [{
        label: 'Total Marks',
        data: <?php echo json_encode(array_column($marks_data, "marks")); ?>,
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
    }]
};

new Chart(ctx, {
    type: 'bar',
    data: chartData,
    options: {
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 50
            }
        }
    }
});
</script>
