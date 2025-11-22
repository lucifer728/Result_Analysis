<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cse_database";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['username'];
    $input_password = $_POST['password'];
    $course = $_POST['course'];

    $stmt = $conn->prepare("SELECT admin_name, password FROM teacher_login WHERE admin_name = ?");
    $stmt->bind_param("s", $user_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_password = $row['password'];

        if ($input_password === $stored_password) {
            $allowed_courses = [
                "sub_1", "sub_2", "sub_3", "sub_4", "sub_5",
                "sub_6", "sub_7", "sub_8", "sub_9"
            ];

            if (in_array($course, $allowed_courses)) {
                // ✅ Redirect to subject page using proper URL-encoded path
                header("Location: /college%20project/Branch%20name/cse/cse_sem6/cse_subject/{$course}.php");
                exit();
            } else {
                echo "<script>alert('Invalid subject.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Incorrect password.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('User not found.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
