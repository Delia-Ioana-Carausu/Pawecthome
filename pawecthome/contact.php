<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';
date_default_timezone_set('Europe/Bucharest');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "animale_db";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Conexiunea a eșuat: " . $conn->connect_error);
    }

    $nume  = $conn->real_escape_string($_POST["nume"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $mesaj = $conn->real_escape_string($_POST["mesaj"]);

    $sql = "INSERT INTO contacte (nume, email, mesaj) VALUES ('$nume', '$email', '$mesaj')";
    if ($conn->query($sql) === TRUE) {
        $success = "Mesajul a fost trimis cu succes!";
        $mail = new PHPMailer(true);
        $mail->CharSet  = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'EMAIL_AICI';
        $mail->Password   = 'PAROLA_AICI';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('noreply@pawecthome.ro', 'PawectHome');
        $mail->addAddress('DESTINATAR_1@email.com');
        $mail->addAddress('DESTINATAR_2@email.com');
        $mail->addReplyTo($email, $nume);
        $mail->addEmbeddedImage(__DIR__ . '/img/logo.png', 'logo_cid');
        $mail->isHTML(true);
        $mail->Subject = '📬 Mesaj nou de contact – PawectHome';

        $data = date('d-m-Y H:i:s');
        $mail->Body = <<<EOD
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title>Mesaj Contact PawectHome</title>
</head>
<body style="margin:0;padding:0;background:#f2f3f5;font-family:'Segoe UI',sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td align="center" style="padding:30px 0;">
        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
          <tr>
            <td style="background:#007bff;padding:30px;text-align:center;color:#ffffff;">
              <img src="cid:logo_cid" alt="PawectHome" width="60" style="display:block;margin:0 auto 10px;">
              <h1 style="margin:0;font-size:24px;">PawectHome</h1>
              <p style="margin:5px 0 0;font-size:16px;">Ai un mesaj nou de contact</p>
            </td>
          </tr>
          <tr>
            <td style="padding:30px;color:#333333;">
              <p style="font-size:16px;line-height:1.5;"><strong>Nume:</strong> {$nume}</p>
              <p style="font-size:16px;line-height:1.5;"><strong>Email:</strong> <a href="mailto:{$email}" style="color:#007bff;text-decoration:none;">{$email}</a></p>
              <p style="font-size:16px;line-height:1.5;"><strong>Data trimiterii:</strong> {$data}</p>
              <hr style="border:none;border-top:1px solid #e0e0e0;margin:20px 0;">
              <p style="font-size:16px;line-height:1.5;"><strong>Mesaj:</strong></p>
              <p style="font-size:16px;line-height:1.5;white-space:pre-wrap;color:#555555;">{$mesaj}</p>
              <p style="text-align:center;margin:30px 0;">
                <a href="http://localhost/pawecthome/admin.php" style="background:#28a745;color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:4px;display:inline-block;font-weight:bold;">Vezi în panoul de administrare</a>
              </p>
            </td>
          </tr>
          <tr>
            <td style="background:#f9f9f9;padding:20px;text-align:center;font-size:12px;color:#888888;">
              <p style="margin:0;">Acest mesaj a fost trimis automat de pe site-ul <a href="https://pawecthome.ro" style="color:#007bff;text-decoration:none;">pawecthome.ro</a>.</p>
              <p style="margin:5px 0 0;">&copy; 2025 PawectHome. Toate drepturile rezervate.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
EOD;
        $mail->send();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contact - PawectHome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="img/logo.png" width="40" height="40" class="d-inline-block align-text-top" alt="">
        PawectHome
      </a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Acasă</a></li>
          <li class="nav-item"><a class="nav-link" href="adoptii.php">Adopții</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <main class="container my-5">
    <h2 class="text-center text-primary mb-4">Contactează-ne</h2>
    <p class="text-center">Ai întrebări sau vrei să ajuți? Trimite-ne un mesaj!</p>
    <?php if (isset($success)): ?>
      <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php endif; ?>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form method="POST" action="contact.php">
          <div class="mb-3">
            <label for="nume" class="form-label">Nume:</label>
            <input type="text" class="form-control" id="nume" name="nume" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="mesaj" class="form-label">Mesaj:</label>
            <textarea class="form-control" id="mesaj" name="mesaj" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Trimite</button>
        </form>
      </div>
    </div>
  </main>
  <footer class="bg-primary text-white text-center py-3 mt-5">
    &copy; 2025 PawectHome. Toate drepturile rezervate.
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
