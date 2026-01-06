<?php
require "includes/header.php";

// Checking if user is really logged in
if ($_SESSION["logged_in"] !== true) {
    header("Location: login.php");
    exit();
}

$current = $_COOKIE["theme"] ?? "light";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $theme = ($_POST["theme"] === "dark") ? "dark" : "light";

    setcookie("theme", $theme, time() + (86400 * 30), "/");

    // Redirecting so the cookie applies immediately as redirect triggers a new request causing cookie to be available and applied in the next request
    header("Location: dashboard.php");
    exit();
}
?>

<h2>Theme Preference</h2>

<form method="post">
  <label>Select Theme:</label>
  <select name="theme">
    <option value="light" <?echo ($current === "light") ? "selected" : "" ?>Light</option> <!-- <option value="dark" selected> Dark </option>   //for browser to know which is selected-->
    <option value="dark"  <?echo ($current === "dark")  ? "selected" : "" ?>Dark</option>
  </select>
  <button type="submit">Save</button>
</form>

<p><a href="dashboard.php">Back to Dashboard</a></p>

<?php require "includes/footer.php"; ?>
