<?php
session_start();        // mulai session
session_destroy();      // hapus semua session

header("Location: login.php"); // balik ke login
exit;
?>