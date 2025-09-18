<?php require_once __DIR__ . '/config.php'; ?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php
$conn = connexion_bd();
// Récupérer du contenu dynamique : sports et produits récents pour le carrousel/cartes
$sports = $conn->query("SELECT id, nom FROM sport ORDER BY nom LIMIT 5");
$products = $conn->query("SELECT id, nom, image_url, prix FROM produit ORDER BY id DESC LIMIT 6");
?>

<h1 class="mb-4">Bienvenue sur Rencontre Sportive</h1>
<p>Entrez en contact avec des sportifs et supporters par sport et par région, et achetez vos équipements.</p>

<!-- Carrousel Bootstrap utilisant les produits comme diapositives -->
<div id="homeCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php
      $hasProducts = ($products && $products->num_rows > 0);
      if ($hasProducts) {
        $active = true;
        while($p = $products->fetch_assoc()) { ?>
          <div class="carousel-item <?php echo $active?'active':''; $active=false; ?>">
            <img src="<?php echo htmlspecialchars($p['image_url']); ?>" class="d-block w-100" style="max-height:360px; object-fit:cover;" alt="slide">
            <div class="carousel-caption d-none d-md-block">
              <h5><?php echo htmlspecialchars($p['nom']); ?></h5>
              <p><?php echo number_format($p['prix'],2,',',' ') . ' €'; ?></p>
            </div>
          </div>
    <?php }
      } else { ?>
        <div class="carousel-item active">
          <img src="/leandra/assets/img/slide1.svg" class="d-block w-100" style="max-height:360px; object-fit:cover;" alt="slide1">
        </div>
        <div class="carousel-item">
          <img src="/leandra/assets/img/slide2.svg" class="d-block w-100" style="max-height:360px; object-fit:cover;" alt="slide2">
        </div>
        <div class="carousel-item">
          <img src="/leandra/assets/img/slide3.svg" class="d-block w-100" style="max-height:360px; object-fit:cover;" alt="slide3">
        </div>
    <?php } ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Précédent</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Suivant</span>
  </button>
</div>

<h2 class="h5">Sports populaires</h2>
<ul>
  <?php if($sports) { while($s = $sports->fetch_assoc()) { ?>
    <li><?php echo htmlspecialchars($s['nom']); ?></li>
  <?php } } ?>
</ul>

<p>
  <a href="/leandra/index.php" class="btn btn-info text-white">Accéder à l'index</a>
  <a href="/leandra/ajout.php" class="btn btn-pink">Créer un compte</a>
</p>

<?php include __DIR__ . '/includes/footer.php'; ?>
