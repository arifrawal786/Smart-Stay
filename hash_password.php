<?php
$password = "arif7786"; // Choose your admin password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo $hashed_password;
?>
