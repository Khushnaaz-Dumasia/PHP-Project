<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['student_id']) || !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id']; 
$email = $_SESSION['email']; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    //$email = strtolower(trim($_POST['email']));
    $feedback = trim($_POST['feedback']);
    $category = trim($_POST['category']);

    // Sanitize input
    $name = htmlspecialchars($name);
    //$email = htmlspecialchars($email);
    $feedback = htmlspecialchars($feedback);

    // Insert student if not exists
    // $sql = "INSERT INTO students (name, email) VALUES ('$name', '$email')";
    // if ($conn->query($sql) === TRUE) {
    //     $student_id = $conn->insert_id;
    // } else {
    //     // If already exists, fetch ID
    //     $result = $conn->query("SELECT stud_id FROM students WHERE email='$email'");
    //     $row = $result->fetch_assoc();
    //     $student_id = $row['stud_id'];
    // }

    // Insert feedback
    $date = date("Y-m-d H:i:s");
    $sql = "INSERT INTO feedback (stud_id, f_text, category, submitted_at) 
            VALUES ('$student_id', '$feedback', '$category', '$date')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Feedback submitted successfully!";
    }
    header("Location: feedback_form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Feedback Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class='container'>
        <h2>Submit Your Feedback</h2>
        <p>Logged in as: <?= $_SESSION['email'] ?></p> 
        <?php
        if (isset($_SESSION['message'])) {
            echo "<p style='color:green'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
        }
        ?>
        <form method="post" action="">
            Name: <input type="text" name="name" required><br><br>
            <label for="category">Category:</label>
            <select name="category" id="category" required>
                <option value="Academics">Academics</option>
                <option value="Facilities">Facilities</option>
                <option value="Faculty">Faculty</option>
                <option value="Other">Other</option>
            </select><br><br>
            Feedback: <textarea name="feedback" required></textarea><br><br>
            <input type="submit" value="Submit">
        </form>
        <br>
        <a href="feedback_list.php">View Feedbacks</a>
    </div>
</body>

</html>