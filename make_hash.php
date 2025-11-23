<?php
$newPassword = "Bcagroup@104"; // put the password you want
$hash = password_hash($newPassword, PASSWORD_DEFAULT);
echo $hash;
?>
