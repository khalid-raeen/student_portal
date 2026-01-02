<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
$message = "";

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check duplicate student ID
    $check = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $check->bind_param("s", $student_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Student ID already exists. Please use a different ID.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $student_id, $name, $password);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $message = "Registration failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Student Registration</h2>

<?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>

<form method="POST">
    <label>Student ID:</label><br>
    <input type="text" name="student_id" required><br><br>

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>

</body>
</html>
