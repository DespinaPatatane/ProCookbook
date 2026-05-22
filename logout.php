<?php
session_start();
session_unset();
session_destroy();

header("Location: index.php"); // 👈 αντί για login
exit();
?>