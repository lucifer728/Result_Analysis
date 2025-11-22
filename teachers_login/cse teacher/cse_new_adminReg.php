<?php
// Database connection configuration
$host = 'localhost';
$user = 'root'; // Database username
$pass = '';     // Database password
$dbname = 'cse_database'; // Database name

// Create a connection to the database
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process the registration form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $admin_name = $_POST['admin_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email already exists
    $check_email_sql = "SELECT * FROM admin_reg WHERE email_id = ?";
    $stmt = $conn->prepare($check_email_sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Email already exists
            echo "<script>alert('Email already registered! Please use a different email.'); window.location.href='admin_login.html';</script>";
        } else {
            // Insert the new admin record
            $insert_sql = "INSERT INTO admin_reg (user_name, email_id, password) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);

            if ($insert_stmt) {
                $insert_stmt->bind_param("sss", $admin_name, $email, $password);
                if ($insert_stmt->execute()) {
                    echo "<script>alert('Registration successful! You can now log in.'); window.location.href='dashboard.html';</script>";
                } else {
                    echo "<script>alert('Registration failed! Please try again.'); window.location.href='new_adminReg.php';</script>";
                }
                $insert_stmt->close();
            } else {
                echo "Error preparing query: " . $conn->error;
            }
        }
        $stmt->close();
    } else {
        echo "Error preparing query: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
