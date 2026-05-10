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

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = $conn->real_escape_string($_POST['nume']);
    $rasa = $conn->real_escape_string($_POST['rasa']);
    $varsta = intval($_POST['varsta']);
    $descriere = $conn->real_escape_string($_POST['descriere']);
    $imagine = $conn->real_escape_string($_POST['imagine']);

    $sql = "UPDATE animale SET nume='$nume', rasa='$rasa', varsta=$varsta, descriere='$descriere', imagine='$imagine' WHERE id=$id";
    $conn->query($sql);
    header("Location: admin.php");
    exit();
}

$result = $conn->query("SELECT * FROM animale WHERE id = $id");
if ($result->num_rows != 1) {
    header("Location: admin.php");
    exit();
}
$animal = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editare Animal - PawectHome</title>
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
          <a class="nav-link text-white" href="#">Bine ai venit, <?php echo $_SESSION['admin_nume']; ?>!</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
    <h2 class="text-center text-primary mb-4">Editare Animal</h2>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form method="POST" action="">
          <div class="mb-3">
            <label for="nume" class="form-label">Nume:</label>
            <input type="text" class="form-control" id="nume" name="nume" value="<?php echo $animal['nume']; ?>" required>
          </div>
          <div class="mb-3">
            <label for="rasa" class="form-label">Rasa:</label>
            <input type="text" class="form-control" id="rasa" name="rasa" value="<?php echo $animal['rasa']; ?>" required>
          </div>
          <div class="mb-3">
            <label for="varsta" class="form-label">Varsta:</label>
            <input type="number" class="form-control" id="varsta" name="varsta" value="<?php echo $animal['varsta']; ?>" required>
          </div>
          <div class="mb-3">
            <label for="descriere" class="form-label">Descriere:</label>
            <textarea class="form-control" id="descriere" name="descriere" rows="3" required><?php echo $animal['descriere']; ?></textarea>
          </div>
          <div class="mb-3">
            <label for="imagine" class="form-label">Link Imagine:</label>
            <input type="text" class="form-control" id="imagine" name="imagine" value="<?php echo $animal['imagine']; ?>" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Salvează Modificările</button>
        </form>
      </div>
    </div>
</div>

<footer class="bg-primary text-white text-center py-3 mt-5">
  &copy; 2025 PawectHome. Toate drepturile rezervate.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>