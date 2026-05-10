<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "animale_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexiunea a eșuat: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $conn->real_escape_string($_POST['nume']);
    $email = $conn->real_escape_string($_POST['email']);
    $parola = $conn->real_escape_string($_POST['parola']);

    $sql = "INSERT INTO admins (nume, email, parola) VALUES ('$nume', '$email', '$parola')";
    if ($conn->query($sql) === TRUE) {
        $succes = "Admin adăugat cu succes!";
    } else {
        $eroare = "Eroare: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Adaugă Admin - PawectHome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="admin.php">
      <img src="img/logo.png" alt="PawectHome Logo" width="40" height="40" class="d-inline-block align-text-top">
      PawectHome - Admin
    </a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="#">
            Bine ai venit, <?php echo $_SESSION['admin_nume']; ?>!
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
    <h2 class="text-center text-primary mb-4">Adaugă admin nou</h2>

    <?php if (isset($succes)): ?>
        <div class="alert alert-success text-center"><?php echo $succes; ?></div>
    <?php elseif (isset($eroare)): ?>
        <div class="alert alert-danger text-center"><?php echo $eroare; ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
      <div class="col-md-6">
        <form method="POST" action="adauga_admin.php">
          <div class="mb-3">
            <label for="nume" class="form-label">Nume:</label>
            <input type="text" class="form-control" id="nume" name="nume" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="parola" class="form-label">Parolă:</label>
            <input type="text" class="form-control" id="parola" name="parola" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Adaugă Admin</button>
        </form>
      </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>