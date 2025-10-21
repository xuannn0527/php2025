<?php include("auth.php"); ?>

<?php
require_once "header.php";
try {
  require_once 'db.php';
  $sql = "SELECT * FROM job";
  $result = mysqli_query($conn, $sql);
?>

<!-- 頁面內容 -->
<div class="container my-5">
  <h2 class="mb-4">求才訊息</h2>

  <!-- DataTables 表格 -->
  <table id="jobTable" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>求才廠商</th>
        <th>求才內容</th>
        <th>日期</th>
      </tr>
    </thead>
    <tbody>
      <?php
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>" . $row["company"] . "</td>
                  <td>" . $row["content"] . "</td>
                  <td>" . $row["pdate"] . "</td>
                </tr>";
        }
      ?>
    </tbody>
  </table>
</div>

<?php
  mysqli_close($conn);
}

catch(Exception $e) {
  echo 'Message: ' .$e->getMessage();
}
require_once "footer.php";
?>


    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  
    <!-- https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js -->
    <script src= "https://cdn.datatables.net/2.3.0/js/dataTables.js"></script>
    <script src= "https://cdn.datatables.net/2.3.0/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>

<script>
  $(document).ready(function() {
    $('#jobTable').DataTable();  
  });
</script>
