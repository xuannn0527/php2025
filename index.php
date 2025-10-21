<?php 
include('header.php');


$servername = "localhost"; 
$username = "root";        
$password = "";           
$dbname = "practice";      


$conn = new mysqli($servername, $username, $password, $dbname);

// 檢查連線是否成功
if ($conn->connect_error) {
    die("資料庫連線失敗: " . $conn->connect_error);
}

// 查詢活動資料
$sql = "SELECT `name`, `description` FROM `event`";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" type="text/css" href="my.css" />
  <title>活動報名系統</title>
</head>

<body>
  <div class="container my-5">
    <div class="row mb-4">
    
    <?php
    // 檢查是否有資料
    if ($result->num_rows > 0) {
        // 輸出每一行的活動資料
        while($row = $result->fetch_assoc()) {
            echo '<div class="col-md-6">
                    <div class="card h-100 bg-white text-dark">
                        <div class="card-body d-flex flex-column">
                            <h3 class="card-title">' . $row["name"] . '</h3>
                            <p class="card-text">' . $row["description"] . '</p>
                            <div class="mt-auto text-end">
                                <a href="status.php" class="btn btn-primary">報名去</a>
                            </div>
                        </div>
                    </div>
                  </div>';
        }
    } else {
        echo "沒有活動資料";
    }

    // 關閉資料庫連線
    $conn->close();
    ?>
    
    </div>
  </div>
</body>
</html>

<?php include('footer.php'); ?>
