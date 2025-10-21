<?php
session_start();
include('db.php'); // 這裡會載入你剛寫的連線程式

$account = $_POST["account"] ?? "";
$password = $_POST["password"] ?? "";

// 防止 SQL Injection
$account = mysqli_real_escape_string($conn, $account);
$password = mysqli_real_escape_string($conn, $password);

// 查詢資料庫
$sql = "select * from user where account = '$account' and password ='$password'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
  $_SESSION["account"] = $row["account"];
  $_SESSION["name"] = $row["name"];
  $_SESSION["role"] = $row["role"];
  header("Location: index.php");
  exit;
} else {
  header("Location: login.php?msg=帳號或密碼錯誤");
  exit;
}
?>
