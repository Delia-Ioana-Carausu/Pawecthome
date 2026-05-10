<?php
if (!isset($_GET['id'])) {
    die("ID animal lipsă.");
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "animale_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexiunea a eșuat: " . $conn->connect_error);
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM animale WHERE id = $id";
$result = $conn->query($sql);

if (!$result) {
    die("Eroare la interogare: " . $conn->error);
}

if ($result->num_rows == 0) {
    die("Animalul nu a fost găsit.");
}

$animal = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $animal['nume']; ?> - PawectHome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .animal-img {
      max-height: 300px;
      width: auto;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="img/logo.png" alt="PawectHome Logo" width="40" height="40" class="d-inline-block align-text-top">
        PawectHome
      </a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Acasă</a></li>
          <li class="nav-item"><a class="nav-link" href="adoptii.php">Adopții</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-5">
    <h2 class="text-center text-primary mb-4">Detalii despre <?php echo $animal['nume']; ?></h2>

    <div class="card mx-auto shadow-sm" style="max-width: 500px;">
      <img src="<?php echo $animal['imagine']; ?>" alt="<?php echo $animal['nume']; ?>" class="animal-img mt-3">
      <div class="card-body text-center">
        <h5 class="card-title"><?php echo $animal['nume']; ?></h5>
        <p class="card-text"><strong>Rasa:</strong> <?php echo $animal['rasa']; ?></p>
        <p class="card-text"><strong>Varsta:</strong> <?php echo $animal['varsta']; ?> ani</p>
        <p class="card-text"><?php echo $animal['descriere']; ?></p>
        <a href="adoptii.php" class="btn btn-primary mt-3">Înapoi la lista de adopții</a>
      </div>
    </div>
  </main>

  <footer class="bg-primary text-white text-center py-3 mt-5">
    &copy; 2025 PawectHome. Toate drepturile rezervate.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>