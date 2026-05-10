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

if (isset($_POST['adauga'])) {
    $nume = $conn->real_escape_string($_POST['nume']);
    $rasa = $conn->real_escape_string($_POST['rasa']);
    $varsta = intval($_POST['varsta']);
    $descriere = $conn->real_escape_string($_POST['descriere']);
    $imagine = $conn->real_escape_string($_POST['imagine']);

    $sql = "INSERT INTO animale (nume, rasa, varsta, descriere, imagine) VALUES ('$nume', '$rasa', $varsta, '$descriere', '$imagine')";
    $conn->query($sql);
}

if (isset($_GET['sterge'])) {
    $id = intval($_GET['sterge']);
    $conn->query("DELETE FROM animale WHERE id = $id");
}

if (isset($_GET['sterge_mesaj'])) {
    $id_mesaj = intval($_GET['sterge_mesaj']);
    $conn->query("DELETE FROM contacte WHERE id = $id_mesaj");
}

$mesaje = $conn->query("SELECT * FROM contacte ORDER BY data_trimitere DESC");
$animale = $conn->query("SELECT * FROM animale");
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - PawectHome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">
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
          <a class="nav-link" href="adauga_admin.php">Adaugă admin nou</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <h2 class="text-primary mb-4">Mesaje primite</h2>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Nume</th>
          <th>Email</th>
          <th>Mesaj</th>
          <th>Data</th>
          <th>Acțiuni</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($msg = $mesaje->fetch_assoc()): ?>
          <tr>
            <td><?php echo $msg['id']; ?></td>
            <td><?php echo $msg['nume']; ?></td>
            <td><?php echo $msg['email']; ?></td>
            <td><?php echo $msg['mesaj']; ?></td>
            <td><?php echo $msg['data_trimitere']; ?></td>
            <td>
              <a href="admin.php?sterge_mesaj=<?php echo $msg['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Sigur dorești să ștergi acest mesaj?')">Șterge</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <h2 class="text-primary mt-5 mb-4">Animale existente</h2>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead class="table-success">
        <tr>
          <th>ID</th>
          <th>Nume</th>
          <th>Rasa</th>
          <th>Varsta</th>
          <th>Descriere</th>
          <th>Imagine</th>
          <th>Acțiuni</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($animal = $animale->fetch_assoc()): ?>
          <tr>
            <td><?php echo $animal['id']; ?></td>
            <td><?php echo $animal['nume']; ?></td>
            <td><?php echo $animal['rasa']; ?></td>
            <td><?php echo $animal['varsta']; ?> ani</td>
            <td><?php echo $animal['descriere']; ?></td>
            <td><img src="<?php echo $animal['imagine']; ?>" width="60"></td>
            <td>
              <a href="edit_animal.php?id=<?php echo $animal['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="admin.php?sterge=<?php echo $animal['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Sigur dorești să ștergi acest animal?')">Șterge</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <h2 class="text-primary mt-5 mb-4">Adaugă animal nou</h2>
  <form method="POST" action="admin.php">
    <div class="mb-3">
      <label for="nume" class="form-label">Nume</label>
      <input type="text" class="form-control" id="nume" name="nume" required>
    </div>
    <div class="mb-3">
      <label for="rasa" class="form-label">Rasa</label>
      <input type="text" class="form-control" id="rasa" name="rasa" required>
    </div>
    <div class="mb-3">
      <label for="varsta" class="form-label">Varsta</label>
      <input type="number" class="form-control" id="varsta" name="varsta" required>
    </div>
    <div class="mb-3">
      <label for="descriere" class="form-label">Descriere</label>
      <textarea class="form-control" id="descriere" name="descriere" rows="3" required></textarea>
    </div>
    <div class="mb-3">
      <label for="imagine" class="form-label">Link Imagine (ex: img/luna.jpg)</label>
      <input type="text" class="form-control" id="imagine" name="imagine" required>
    </div>
    <button type="submit" name="adauga" class="btn btn-success">Adaugă Animal</button>
  </form>
</div>

<footer class="bg-primary text-white text-center py-3 mt-5">
  &copy; 2025 PawectHome. Toate drepturile rezervate.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>