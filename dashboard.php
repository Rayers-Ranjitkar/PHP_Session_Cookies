<?php
require "includes/header.php";

// Checking if user is really logged in or not
if ($_SESSION["logged_in"] !== true) {
    header("Location: login.php");
    exit();
}

// Read theme cookie (default light)
$theme = $_COOKIE["theme"] ?? "light";

$bg   = ($theme === "dark") ? "#000" : "#fff";
$text = ($theme === "dark") ? "#fff" : "#000";
?>

<div style="background: <?= $bg ?>; color: <?= $text ?>; padding:20px;">
  <h2>Dashboard</h2>

  <p>Welcome, <b><?= htmlspecialchars($_SESSION["name"]) ?></b></p>
  <p>Student ID: <?= htmlspecialchars($_SESSION["student_id"]) ?></p>

  <hr>

  <a href="preference.php">Change Theme</a> |
  <a href="logout.php">Logout</a>
</div>

<?php require "includes/footer.php"; ?>
