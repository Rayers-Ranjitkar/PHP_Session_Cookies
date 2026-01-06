<?php
require "includes/header.php";

// Clearing all session data
$_SESSION = [];
session_destroy();


header("Location: login.php");
exit();
