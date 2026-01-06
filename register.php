<?php
require  "includes/db.php";
require  "includes/header.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = $_POST["student_id"];
    $name       = $_POST["name"];
    $password   = $_POST["password"];

    //Hashing the password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Inserting the data
    $sql = "INSERT INTO students (student_id, name, password)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    try {
        // Executing the insert query
        $stmt->execute([
            $student_id,
            $name,
            $hashedPassword
        ]);

        header("Location: login.php");
        exit();

    } catch (PDOException $e) {
        $message = "Registration failed ....";
    }
}
?>

<h2>Register</h2>

<p style="color:red;"><?= $message ?></p>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>

<p><a href="login.php">Login</a></p>

<?php require "includes/footer.php"; ?>
