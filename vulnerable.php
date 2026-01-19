<?php

// ❌ 1. SQL Injection
$conn = new mysqli("localhost", "root", "password", "testdb");

$id = $_GET['id']; // user-controlled input
$query = "SELECT * FROM users WHERE id = $id";
$result = $conn->query($query);


// ❌ 2. Command Injection
$cmd = $_GET['cmd'];
$output = shell_exec("ls " . $cmd);
echo $output;


// ❌ 3. Cross-Site Scripting (XSS)
$name = $_GET['name'];
echo "Hello " . $name;


// ❌ 4. Hardcoded credentials
$apiKey = "1234567890-secret-key";

?>
