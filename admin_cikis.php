<?php
session_start();
session_destroy();
header("Location: admin.php");
exit;
?>
<!-- admin çıkış yapma işlemi -->