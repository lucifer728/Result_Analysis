<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'cse_database';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $teacher_name = $_POST['teacher_name'];
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];

    // Optional: Hash the password
    // $new_password = password_hash($new_password, PASSWORD_DEFAULT);

    $sql = "SELECT * FROM teacher_login WHERE admin_name = ? AND email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ss", $teacher_name, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $update_sql = "UPDATE teacher_login SET password = ? WHERE admin_name = ? AND email = ?";
            $update_stmt = $conn->prepare($update_sql);

            if ($update_stmt) {
                $update_stmt->bind_param("sss", $new_password, $teacher_name, $email);
                if ($update_stmt->execute()) {
                    // Try to send email (might fail in localhost)
                    $to = $email;
                    $subject = "Password Reset Notification";
                    $message = "Dear $teacher_name,\n\nYour password has been successfully updated.";
                    $headers = "From: noreply@college.com";

                    if (mail($to, $subject, $message, $headers)) {
                        echo "<script>alert('Password updated successfully. Email sent.'); window.location.href = '/college project/teachers_login/cse teacher/cse_teacher_login.html';</script>";
                    } else {
                        echo "<script>alert('Password updated successfully. But email not sent (mail server issue).'); window.location.href = '/college project/teachers_login/cse teacher/cse_teacher_login.html';</script>";
                    }
                } else {
                    echo "<script>alert('Failed to update password. Try again.'); window.location.href = '/college project/teachers_login/cse teacher/cse_reset_password.html';</script>";
                }
                $update_stmt->close();
            } else {
                echo "<script>alert('Database error during update.'); window.location.href = '/college project/teachers_login/cse teacher/cse_reset_password.html';</script>";
            }
        } else {
            echo "<script>alert('No matching teacher found.'); window.location.href = '/college project/teachers_login/cse teacher/cse_reset_password.html';</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Database error.'); window.location.href = '/college project/teachers_login/cse teacher/cse_reset_password.html';</script>";
    }
}

$conn->close();
?>
