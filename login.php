<?php
require "includes/db.php";
require "includes/header.php";

$message = "";

// If already logged in, redirecting to dashboard
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $_POST["student_id"] ;
    $password   = $_POST["password"];

    // Selecting student by ID 
    $sql  = "SELECT student_id, name, password FROM students WHERE student_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$student_id]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifying password hash
    if ($student && password_verify($password, $student["password"])) {
        $_SESSION["logged_in"]  = true;
        $_SESSION["student_id"] = $student["student_id"];
        $_SESSION["name"]       = $student["name"];

        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid student ID or password.";
        echo $message;
    }
}
?>

<h2>Login</h2>

<form method="post">
  Student ID: <input type="text" name="student_id" required><br><br>
  Password: <input type="password" name="password" required><br><br>
  <button type="submit">Login</button>
</form>

<p><a href="register.php">Register</a></p>

<?php require "includes/footer.php"; ?>
