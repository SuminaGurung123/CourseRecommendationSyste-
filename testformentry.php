<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Recommendations</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 100%;
            color: #333;
            background: linear-gradient(135deg, rgb(223, 232, 236));

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .recommendations {
            background-color: #f0f8ff;
            border: 1px solid #ccc;
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            font-family: Arial, sans-serif;
        }
        .recommendations h3 {
            color: #333;
        }
        .recommendations ul {
            list-style-type: none;
            padding-left: 0;
        }
        .recommendations li {
            background: #e7f1ff;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 5px;
        }
        .recommendations li b {
            font-size: 1.1em;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            padding: 12px 25px;
            font-size: 1.1em;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $o1 = $_POST['category'];
    $o2 = $_POST['level'];
    $o3 = $_POST['duration'];
    $o4 = $_POST['language'];
    $ls = $_POST['learning_style'];
    $e = $_POST['expectation'];
    $excitement = $_POST['excitement'];
    $problem = $_POST['problems'];
    $project = $_POST['project'];
    $goal = $_POST['goal'];

    $conn = new mysqli('localhost', 'root', '', 'project');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO courses (`category`, `level`, `duration`, `programming_language`, `learning_style`, `expection`, `excitement`, `problem`, `project`, `goal`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $o1, $o2, $o3, $o4, $ls, $e, $excitement, $problem, $project, $goal);

    if ($stmt->execute()) {
        echo "<h1>Thank you! Your preferences have been saved.</h1>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Fetch recommended courses
    $cat_safe = $conn->real_escape_string($o1);
    $sql = "SELECT title, instructor, price, duration, description FROM coursepage WHERE category = '$cat_safe'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<div class='recommendations'><h3>Recommended Courses for Category: " . htmlspecialchars($o1) . "</h3><ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li><b>" . htmlspecialchars($row['title']) . "</b> by " . htmlspecialchars($row['instructor']) .
                "<br>Duration: " . htmlspecialchars($row['duration']) .
                "<br>Price: NPR " . htmlspecialchars($row['price']) .
                "<br>Description: " . htmlspecialchars($row['description']) .
                "<br><br><br><a href='enroll.php?course=" . urlencode($row['title']) . "'><button>Enroll</button></a></li><br>";
        }
        echo "</ul></div>";
    } else {
        echo "<p>Sorry, no courses found matching your preferences.</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

</body>
</html>
