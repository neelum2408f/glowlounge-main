<?php
session_start();
session_unset();
session_destroy();

// Optional: agar tum cookie use karti ho
// setcookie(session_name(), '', time() - 3600);

header("Location: login.php");
exit();
?>
