<?php
session_start();
session_destroy(); // session verisini siliyor
header("Location: giris.php"); // tekrar girş yerine atıyor
exit;
?>