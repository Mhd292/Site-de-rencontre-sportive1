<?php require_once __DIR__ . '/config.php'; ?>
<?php
// Connexion à la base de données
$conn = connexion_bd();

// Récupérer la liste des sports
$lstSports = $conn->query("SELECT id, nom FROM sport ORDER BY nom");

$welcome = '';
$linksVisible = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if ($email !== '') {
        $stmt = $conn->prepare("SELECT id, prenom, nom FROM personne WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            // Email trouvé -> poser les cookies et afficher les liens
            setcookie('user_id', (string)$row['id'], time()+86400*30, '/');
            setcookie('user_email', $email, time()+86400*30, '/');
            $welcome = 'Bienvenue ' . htmlspecialchars($row['prenom'] . ' ' . $row['nom']) . ' !';
            $linksVisible = true;
        } else {
            // Email inconnu -> redirection vers l'inscription
            header('Location: ajout.php?email=' . urlencode($email));
            exit;
        }
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<h1 class="mb-3">Index</h1>
<p>Identifiez-vous avec votre email et découvrez les sportifs par sport et région.</p>

<div class="row g-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Sports existants</div>
      <ul class="list-group list-group-flush">
        <?php if($lstSports) { while($s=$lstSports->fetch_assoc()) { ?>
          <li class="list-group-item"><?php echo htmlspecialchars($s['nom']); ?></li>
        <?php } } ?>
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Identification</div>
      <div class="card-body">
        <?php if($welcome) { echo '<div class="alert alert-success">'.$welcome.'</div>'; } ?>
        <form method="post">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <button class="btn btn-primary" type="submit">S'identifier</button>
          <a href="/leandra/ajout.php" class="btn btn-link">Pas encore inscrit ?</a>
        </form>
        <?php if ($linksVisible) { ?>
          <hr>
          <a class="btn btn-success" href="/leandra/recherche.php">Aller à la recherche</a>
          <a class="btn btn-secondary" href="/leandra/ajout.php">S'enregistrer pour un nouveau sport</a>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
