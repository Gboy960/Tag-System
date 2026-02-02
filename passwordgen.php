<?php
$password = "jcf13merci"; // change this to your desired password
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Your password hash: " . $hash;
?>