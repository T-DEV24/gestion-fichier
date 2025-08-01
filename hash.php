<?php
$password1 = "1234";

$hash1 = password_hash($password1, PASSWORD_BCRYPT);

echo "Hachage pour 1234 : $hash1\n";
?>