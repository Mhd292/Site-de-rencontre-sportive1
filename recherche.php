<?php require_once __DIR__ . '/config.php'; ?>
<?php exiger_connexion_ou_rediriger(); ?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php
// Connexion BD
$conn = connexion_bd();

// Construire les listes de filtres
$sports = $conn->query("SELECT id, nom FROM sport ORDER BY nom");
$levels = ['débutant','confirmé','professionnelle','supporter'];
$regions = $conn->query("SELECT DISTINCT region FROM personne WHERE region<>'' ORDER BY region");

// Valeurs par défaut depuis POST (persistance des sélections)
$flt_sport = isset($_POST['sport_id']) ? (int)$_POST['sport_id'] : 0;
$flt_level = $_POST['niveau'] ?? '';
$flt_region = $_POST['region'] ?? '';

$results = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "SELECT p.prenom, p.nom, p.email, p.region, s.nom AS sport, ps.niveau
            FROM personne p
            JOIN personne_sport ps ON ps.personne_id = p.id
            JOIN sport s ON s.id = ps.sport_id
            WHERE 1=1";
    $params = [];
    $types = '';
    if ($flt_sport) { $sql .= " AND s.id=?"; $types.='i'; $params[]=$flt_sport; }
    if ($flt_level) { $sql .= " AND ps.niveau=?"; $types.='s'; $params[]=$flt_level; }
    if ($flt_region) { $sql .= " AND p.region=?"; $types.='s'; $params[]=$flt_region; }
    $sql .= " ORDER BY p.nom, p.prenom";

    $stmt = $conn->prepare($sql);
    if ($params) { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<h1 class="mb-3">Recherche</h1>
<form method="post" class="row g-3 mb-4">
  <div class="col-md-4">
    <label class="form-label">Sport</label>
    <select name="sport_id" class="form-select">
      <option value="">-- Tous --</option>
      <?php if($sports){ while($s=$sports->fetch_assoc()){ $sel = ($flt_sport==(int)$s['id'])?'selected':''; ?>
        <option value="<?php echo (int)$s['id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($s['nom']); ?></option>
      <?php } } ?>
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label">Niveau</label>
    <select name="niveau" class="form-select">
      <option value="">-- Tous --</option>
      <?php foreach($levels as $lv){ $sel = ($flt_level===$lv)?'selected':''; echo '<option '.$sel.' value="'.htmlspecialchars($lv).'">'.htmlspecialchars($lv).'</option>'; } ?>
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label">Région</label>
    <select name="region" class="form-select">
      <option value="">-- Toutes --</option>
      <?php if($regions){ while($r=$regions->fetch_assoc()){ $reg = $r['region']; $sel= ($flt_region===$reg)?'selected':''; ?>
        <option value="<?php echo htmlspecialchars($reg); ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($reg); ?></option>
      <?php } } ?>
    </select>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Rechercher</button>
    <a class="btn btn-link" href="/leandra/accueil.php">Accueil</a>
    <a class="btn btn-link" href="/leandra/ajout.php">Inscription</a>
  </div>
</form>

<?php if($results!==null){ ?>
  <h2 class="h6">Résultats</h2>
  <?php if($results->num_rows===0){ echo '<div class="alert alert-warning">Aucun résultat.</div>'; } else { ?>
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr><th>Prénom</th><th>Nom</th><th>Email</th><th>Région</th><th>Sport</th><th>Niveau</th></tr></thead>
      <tbody>
        <?php while($row=$results->fetch_assoc()){ ?>
          <tr>
            <td><?php echo htmlspecialchars($row['prenom']); ?></td>
            <td><?php echo htmlspecialchars($row['nom']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['region']); ?></td>
            <td><?php echo htmlspecialchars($row['sport']); ?></td>
            <td><?php echo htmlspecialchars($row['niveau']); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } ?>
<?php } ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
