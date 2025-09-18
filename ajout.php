<?php require_once __DIR__ . '/config.php'; ?>
<?php
// Connexion à la base de données
$conn = connexion_bd();

// Traitement de l'ajout d'un nouveau sport (bouton dédié)
if (isset($_POST['add_sport'])) {
    $newSport = trim($_POST['new_sport'] ?? '');
    if ($newSport !== '') {
        $stmt = $conn->prepare("INSERT IGNORE INTO sport(nom) VALUES (?)");
        $stmt->bind_param('s', $newSport);
        $stmt->execute();
        // redirect back to ajout.php to refresh list with new sport
        header('Location: ajout.php?added_sport=1');
        exit;
    }
}

// Soumission du formulaire d'inscription
$msg = '';
$generatedId = null;
if (isset($_POST['register'])) {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $date_naissance = trim($_POST['date_naissance'] ?? '');
    $region = trim($_POST['region'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sport_id = intval($_POST['sport_id'] ?? 0);
    $niveau = $_POST['niveau'] ?? '';

    if ($prenom && $nom && $date_naissance && $region && $email && $sport_id && $niveau) {
        // If user exists, reuse and only attach sport if new
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("SELECT id FROM personne WHERE email=?");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $person_id = (int)$row['id'];
                // Update info to auto-fill convenience
                $up = $conn->prepare("UPDATE personne SET prenom=?, nom=?, date_naissance=?, region=? WHERE id=?");
                $up->bind_param('ssssi', $prenom, $nom, $date_naissance, $region, $person_id);
                $up->execute();
            } else {
                $ins = $conn->prepare("INSERT INTO personne(prenom,nom,date_naissance,region,email) VALUES (?,?,?,?,?)");
                $ins->bind_param('sssss', $prenom, $nom, $date_naissance, $region, $email);
                $ins->execute();
                $person_id = $conn->insert_id;
            }
            // attach sport with niveau (ignore duplicate)
            $ps = $conn->prepare("INSERT INTO personne_sport(personne_id,sport_id,niveau) VALUES (?,?,?) ON DUPLICATE KEY UPDATE niveau=VALUES(niveau)");
            $ps->bind_param('iis', $person_id, $sport_id, $niveau);
            $ps->execute();

            $conn->commit();
            $generatedId = $person_id;
            // Set cookies for access
            setcookie('user_id', (string)$person_id, time()+86400*30, '/');
            setcookie('user_email', $email, time()+86400*30, '/');
            $msg = 'Inscription/MAJ réussie. Votre identifiant: ' . $person_id;
        } catch (Throwable $e) {
            $conn->rollback();
            $msg = 'Erreur: ' . $e->getMessage();
        }
    } else {
        $msg = 'Veuillez remplir toutes les zones et sélections.';
    }
}

// Prefill values if known (from cookie or query param email)
$prefill = [
    'prenom' => '', 'nom' => '', 'date_naissance' => '', 'region' => '', 'email' => ''
];
$prefillEmail = $_GET['email'] ?? ($_COOKIE['user_email'] ?? '');
if ($prefillEmail) {
    $stmt = $conn->prepare("SELECT prenom,nom,date_naissance,region,email FROM personne WHERE email=?");
    $stmt->bind_param('s', $prefillEmail);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row=$res->fetch_assoc()) {
        $prefill = $row;
    } else {
        $prefill['email'] = $prefillEmail;
    }
}

// Sports for select
$sports = $conn->query("SELECT id, nom FROM sport ORDER BY nom");

$levels = ['débutant','confirmé','professionnelle','supporter'];
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<h1 class="mb-3">Inscription</h1>
<?php if($msg){ echo '<div class="alert alert-info">'.htmlspecialchars($msg).'</div>'; } ?>

<form method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Prénom</label>
    <input type="text" name="prenom" class="form-control" value="<?php echo htmlspecialchars($prefill['prenom']); ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Nom</label>
    <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($prefill['nom']); ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Date de naissance</label>
    <input type="date" name="date_naissance" class="form-control" value="<?php echo htmlspecialchars($prefill['date_naissance']); ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Région</label>
    <input type="text" name="region" class="form-control" value="<?php echo htmlspecialchars($prefill['region']); ?>" required>
  </div>
  <div class="col-md-12">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($prefill['email']); ?>" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Sport</label>
    <select name="sport_id" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php if($sports){ while($s=$sports->fetch_assoc()){ ?>
        <option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars($s['nom']); ?></option>
      <?php } } ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Niveau</label>
    <select name="niveau" class="form-select" required>
      <option value="">-- Choisir --</option>
      <?php foreach($levels as $lv){ echo '<option value="'.htmlspecialchars($lv).'">'.htmlspecialchars($lv).'</option>'; } ?>
    </select>
  </div>

  <div class="col-md-8">
    <input type="text" name="new_sport" class="form-control" placeholder="Ajouter un nouveau sport (si absent)">
  </div>
  <div class="col-md-4 d-grid">
    <button class="btn btn-secondary" type="submit" name="add_sport" value="1">Enregistrer le nouveau sport</button>
  </div>

  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary" type="submit" name="register" value="1">Envoyer</button>
    <button class="btn btn-outline-secondary" type="reset">Réinitialiser</button>
    <a class="btn btn-link" href="/leandra/accueil.php">Accueil</a>
  </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
