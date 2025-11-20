<?php
session_start();
session_destroy();
header("Location: /9b_POS/modules/auth/login.php");
exit;
?>
