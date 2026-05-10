<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "animale_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexiunea a eșuat: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $parola = $conn->real_escape_string($_POST['parola']);

    $sql = "SELECT * FROM admins WHERE email = '$email' AND parola = '$parola'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nume'] = $admin['nume'];
        header("Location: admin.php");
        exit();
    } else {
        $eroare = "Email sau parolă incorecte!";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin - PawectHome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h2 class="text-center text-primary mb-4">Autentificare Admin</h2>

    <?php if (isset($eroare)): ?>
      <div class="alert alert-danger text-center"><?php echo $eroare; ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
      <div class="col-md-4">
        <form method="POST" action="login.php">
          <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="parola" class="form-label">Parolă:</label>
            <input type="password" class="form-control" id="parola" name="parola" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Autentificare</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>