<?php include('header.php'); ?>

<?php include("auth.php"); ?>

<!DOCTYPE html>
<html lang="zh-Hant">



<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
<?php
if ($_POST) {
  $program_price = array("am" => 150, "pm" => 100, "lunch" => 60, "N/A" => 0);
  $programlist = $_POST["program"] ?? ["N/A"];
  $name = $_SESSION["name"] ?? "訪客";
  $role = $_SESSION["role"] ?? "S";
  $price = 0;


  if ($role === "T") {
    $price = 0;
    echo "$name ，您是教職員，費用全免！<br/>";
  } else {

    foreach ($programlist as $program) {
      $price += $program_price[$program];
    }
    echo "$name ，您要繳交 $price 元 <br/>";
  }
} else {
?>

  <div class="container my-5">
    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card h-100 bg-white text-dark">
          <div class="card-body">
            <form action="conference.php" method="post">
            
      <div class="row">
      <div class="col">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="am" name="program[]" id="program_1" checked="checked">
          <label class="form-check-label" for="program_1">
            上午場 ($150)
          </label>
        </div>
      </div>
      <div class="col">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="pm" name="program[]" id="program_2">
          <label class="form-check-label" for="program_2">
            下午場 ($100)
          </label>
        </div>
      </div>
      <div class="col">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="lunch" name="program[]" id="program_3" checked="checked">
          <label class="form-check-label" for="program_3">
            午餐 ($60)
          </label>
        </div>
      </div>
    </div>
    <div class="mt-3">
              </div>
    <input class="btn btn-primary" type="submit" value="提交" />
   </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php
}
?>

</body>

</html>




<?php include('footer.php'); ?>




