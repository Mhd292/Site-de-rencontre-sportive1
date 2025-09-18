<?php
// Common header with two-part nav (info bar + main bar)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rencontre Sportive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/leandra/assets/styles.css" rel="stylesheet">
</head>
<body>
  <div class="top-info-bar text-white">
    <div class="container d-flex gap-4 py-1 small">
      <div>📍 Nous sommes ici.</div>
      <div>📞 Tél: 99 99 99 99</div>
      <div>✉️ Email: email@gmail.com</div>
    </div>
  </div>

  <nav class="navbar navbar-light bg-white border-bottom">
    <div class="container d-flex justify-content-between align-items-center py-2">
      <a class="navbar-brand d-flex align-items-center gap-2" href="/leandra/accueil.php">
        <img src="/leandra/assets/img/logo.svg" alt="logo" style="width:40px;height:40px;" class="rounded">
        <span class="fw-bold">rencontre sportive</span>
      </a>
      <div class="d-flex gap-2">
        <a href="/leandra/index.php" class="btn btn-info text-white">Connectez-vous</a>
        <a href="/leandra/ajout.php" class="btn btn-pink">Créez un compte GRATUITEMENT</a>
      </div>
    </div>
  </nav>

  <div class="container my-4">
