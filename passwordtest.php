<?php
require_once 'config/database.php';

$plainPassword = 'pass123';
$hashed = password_hash($plainPassword, PASSWORD_BCRYPT);

$connection->query("UPDATE Customer SET Customer_Password = '$hashed' WHERE Customer_Email = 'hannahb123@yahoo.com'");
echo "Done!";
?>