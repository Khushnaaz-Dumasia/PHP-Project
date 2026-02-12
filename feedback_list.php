<?php
session_start();
include 'db_connect.php';


echo "<p>Logged in as: " . $_SESSION['email'] . "</p>";

$sql = "SELECT s.name, s.email, f.f_text, f.submitted_at 
        FROM feedback f 
        JOIN students s ON f.stud_id = s.stud_id 
        ORDER BY f.submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Feedback List</title>  
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class='container'>
        <h2>All Submitted Feedbacks</h2>
        <table border="1" cellpadding="8">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Feedback</th>
                <th>Submitted At</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['f_text'] ?></td>
                    <td><?= $row['submitted_at'] ?></td>
                </tr>
            <?php } ?>
        </table>
        <br>
        <a href="feedback_form.php">Go Back</a>
    </div>
</body>

</html>