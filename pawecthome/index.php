<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PawectHome - Acasă</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <li class="nav-item"><a class="nav-link active" href="index.php">Acasă</a></li>
        <li class="nav-item"><a class="nav-link" href="adoptii.php">Adopții</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="bg-light text-center text-dark py-5">
  <div class="container">
    <h1 class="display-4 fw-bold">Bine ai venit la PawectHome!</h1>
    <p class="lead">Sprijinim animalele fără adăpost să-și găsească o familie iubitoare.</p>
    <a href="adoptii.php" class="btn btn-success btn-lg mt-3">Vezi animalele</a>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="text-center text-primary mb-4">De ce să adopți?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Salvezi o viață</h5>
            <p class="card-text">Oferi o a doua șansă unui animal abandonat și îi schimbi viața pentru totdeauna.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Prieten pe viață</h5>
            <p class="card-text">Animalele adoptate devin cei mai devotați și iubitori companioni.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Sprijini comunitatea</h5>
            <p class="card-text">Prin adopție, contribui la reducerea suprapopulării adăposturilor locale.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="bg-primary text-white text-center py-3">
  &copy; 2025 PawectHome. Toate drepturile rezervate.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>