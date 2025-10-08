<?php
$testsuly = $_GET['testsuly'] ?? '';
$magassag = $_GET['magassag'] ?? '';

$bmi = null;
$kategoria = '';

if ($testsuly !== '' && $magassag !== '') {
    $magassagMeterben = $magassag / 100;
    $bmi = round($testsuly / ($magassagMeterben * $magassagMeterben), 1);

    if ($bmi < 18.5) {
        $kategoria = 'Alultápláltság (soványság)';
    } elseif ($bmi < 25) {
        $kategoria = 'Normál testsúly';
    } elseif ($bmi < 30) {
        $kategoria = 'Túlsúlyos';
    } elseif ($bmi < 35) {
        $kategoria = 'Elhízás I. fokozat';
    } elseif ($bmi < 40) {
        $kategoria = 'Elhízás II. fokozat';
    } else {
        $kategoria = 'Elhízás III. (súlyos elhízás)';
    }
}
?>
<!doctype html>
<html lang="hu">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BMI számológép</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-3 text-center">Testtömeg-index (BMI) számoló</h3>

          <form method="get">
            <div class="mb-3 text-center">
              <label for="testsuly" class="form-label">Testsúly (kg)</label>
              <input type="number" class="form-control" id="testsuly" name="testsuly" value="<?php echo $testsuly; ?>" style="text-align: center;">
            </div>

            <div class="mb-3 text-center">
              <label for="magassag" class="form-label">Magasság (cm)</label>
              <input type="number" class="form-control" id="magassag" name="magassag" value="<?php echo $magassag; ?>" style="text-align: center;">
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-danger">Számol</button>
            </div>
          </form>

          <?php  ?>
          <div class="text-center">
              <p class="mb-0"><strong>BMI:</strong> <?php echo $bmi; ?></p>
              <p class="mb-0"><strong>Kategória:</strong> <?php echo $kategoria; ?></p>
            </div>
          <?php ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
