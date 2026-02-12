<?php
session_start();
include("db_connect.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);
    $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $student = $res->fetch_assoc();
        if (password_verify($password, $student['password'])) {
            //var_dump("Password correct, redirecting...");
            $_SESSION['student_id'] = $student['stud_id'];
            $_SESSION['name'] = $student['name'];
            $_SESSION['email'] = $student['email'];
            header("Location: feedback_form.php");
            exit();
        } else {
            $_SESSION['message'] = "Incorrect password.";
        }
    } else {
        $_SESSION['message'] = "No student found with that email.";
    }
}
?>
<!-- Login Form: add email and password fields -->
<!DOCTYPE html>
<html>

<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class='container'>
        <h2>Login</h2>
        <?php
        if (isset($_SESSION['message'])) {
            echo "<p style='color:green'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
        }
        ?>
        <form method="post" action="">
            Email: <input type="email" name="email" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            <input type="submit" value="Login">
        </form>
        <br>
        <a href="register.php">Go to Registration</a>
    </div>
</body>

</html>