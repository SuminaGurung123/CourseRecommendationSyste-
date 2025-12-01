<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Enrollment Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef6f9;
            padding: 30px;
        }
        .container {
            background: #fff;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #5783db;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #3b6ec3;
        }
        .message {
            text-align: center;
            margin-top: 20px;
            color: green;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Enroll in Selected Course</h2>
    <form method="post" action="enroll.php">
        <label for="student_name">Full Name:</label>
        <input type="text" name="full_name" required>

        <label for="email">Email Address:</label>
        <input type="email" name="email" required>

        <label for="contact">Contact Number:</label>
        <input type="text" name="phone" required>

        <label for="course">Selected Course:</label>
        <input type="text" name="course" value="<?php echo isset($_GET['course']) ? htmlspecialchars($_GET['course']) : ''; ?>" readonly>

        <input type="submit" name="submit" value="Enroll">
    </form>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $conn = new mysqli('localhost', 'root', '', 'project');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO enrollments (full_name, email, phone, course_title) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $course);

    if ($stmt->execute()) {
        echo "<h2>Enrollment Successful!</h2>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>



    
</div>
</body>
</html>
