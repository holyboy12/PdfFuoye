<?php
$hashed = password_hash("12345$6789", PASSWORD_DEFAULT);
echo $hashed;
?>
