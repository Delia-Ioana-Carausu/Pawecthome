<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "animale_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexiunea a eșuat: " . $conn->connect_error);
}

$sql = "SELECT * FROM animale";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Adopții - PawectHome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .animal-img {
      max-height: 200px;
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
          <li class="nav-item"><a class="nav-link active" href="adoptii.php">Adopții</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-5">
    <h2 class="text-center text-primary mb-4">Animale disponibile pentru adopție</h2>
    <p class="text-center">Alege un prieten necuvântător și oferă-i un cămin iubitor!</p>

    <div class="row">
      <?php
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              ?>
              <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                  <img src="<?php echo $row['imagine']; ?>" class="card-img-top img-fluid animal-img" alt="<?php echo $row['nume']; ?>">
                  <div class="card-body text-center">
                    <h5 class="card-title"><?php echo $row['nume']; ?></h5>
                    <p class="card-text">Rasa: <?php echo $row['rasa']; ?></p>
                    <p class="card-text">Varsta: <?php echo $row['varsta']; ?> ani</p>
                    <p class="card-text"><?php echo $row['descriere']; ?></p>
                    <a href="detalii.php?id=<?php echo $row['id']; ?>" class="btn btn-primary mt-2">Detalii</a>
                  </div>
                </div>
              </div>
              <?php
          }
      } else {
          echo '<p class="text-center">Niciun animal disponibil momentan.</p>';
      }
      $conn->close();
      ?>
    </div>
  </main>

  <footer class="bg-primary text-white text-center py-3 mt-5">
    &copy; 2025 PawectHome. Toate drepturile rezervate.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>