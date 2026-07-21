<?php
session_start();
session_unset();
session_destroy(); // Hancurkan semua data session login

header("Location: login.php");
exit;
?>