<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION["account"])) {
  $_SESSION["redirect_to"] = $_SERVER["REQUEST_URI"]; // 記錄原本要去的頁面
  header("Location: login.php");
  exit;
}
?>
