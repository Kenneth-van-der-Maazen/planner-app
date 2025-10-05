<?php
session_start();
session_unset();
session_destroy();
echo "User logged out.";
header("Location:../index.php");
exit;
?>
