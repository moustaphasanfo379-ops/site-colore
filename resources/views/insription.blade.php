@extends('layout')
@section('content')
@section("content")
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .btn-vert { background: #198754; border: none; color: #fff; padding: 10px; }
    .btn-vert:hover { background: #157347; color: #fff; }
    .form-control:focus { border-color: #198754; box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .25); }
  </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand" href="#">Mon Site</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Cours</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container flex-grow-1 d-flex align-items-center py-5">
    <div class="row justify-content-center w-100">
      <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">

            <h3 class="text-success fw-bold text-center mb-4">Inscription</h3>

            <form action="#" method="post" class="needs-validation" novalidate>
              <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
                <div class="invalid-feedback">Le nom est obligatoire</div>
              </div>

              <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" required>
                <div class="invalid-feedback">Le prénom est obligatoire</div>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label><br>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="invalid-feedback">Entre un email valide</div>
              </div>

              <div class="mb-4">
                <label for="mdp" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="mdp" name="mdp" minlength="6" required>
                <div class="invalid-feedback">Minimum 6 caractères</div>
              </div>

              <button type="submit" class="btn btn-vert w-100">S'inscrire</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-success text-white text-center py-3">
    <small>Copyright 2026 - Mon Site</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelector('.needs-validation').addEventListener('submit', function (e) {
      if (!this.checkValidity()) e.preventDefault();
      this.classList.add('was-validated');
    });
  </script>
</body>
</html>
@endsection



<h2>Inscription</h2>
@endsection