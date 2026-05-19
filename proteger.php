<?php
ob_start();
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    ob_end_clean();
    header("Location: login.php");
    exit;
}
ob_end_clean();
?> 