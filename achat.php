<?php require_once __DIR__ . '/config.php'; ?>
<?php
// Connexion BD et récupération de l'utilisateur via cookies
$conn = connexion_bd();
$user = utilisateur_connecte();

// Panier basique en session
session_start();
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

// Ajouter au panier (réservé aux connectés)
if ($user && isset($_POST['add_to_cart'])) {
    $pid = (int)($_POST['product_id'] ?? 0);
    if ($pid) {
        $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
    }
}

// Passage en caisse (simulation) : vide le panier
$checkoutMsg = '';
if ($user && isset($_POST['checkout'])) {
    $_SESSION['cart'] = [];
    $checkoutMsg = 'Merci pour votre commande. (Simulation)';
}

// Produits à afficher
$products = $conn->query("SELECT id, nom, description, prix, image_url FROM produit ORDER BY id DESC");

// Calculer le total du panier
function total_panier($conn) {
    $total = 0.0;
    foreach(($_SESSION['cart'] ?? []) as $pid=>$qty){
        $pid = (int)$pid; $qty=(int)$qty;
        $res = $conn->query("SELECT prix FROM produit WHERE id=".$pid);
        if ($row=$res->fetch_assoc()) { $total += (float)$row['prix'] * $qty; }
    }
    return $total;
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<h1 class="mb-3">Achat</h1>
<?php if($checkoutMsg){ echo '<div class="alert alert-success">'.htmlspecialchars($checkoutMsg).'</div>'; } ?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="row g-3">
      <?php if($products){ while($p=$products->fetch_assoc()){ ?>
        <div class="col-md-6">
          <div class="card card-product h-100">
            <img src="<?php echo htmlspecialchars($p['image_url'] ?: '/leandra/assets/img/product-default.svg'); ?>" class="card-img-top" alt="Image produit">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo htmlspecialchars($p['nom']); ?></h5>
              <p class="card-text small flex-grow-1"><?php echo htmlspecialchars($p['description']); ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <strong><?php echo number_format($p['prix'],2,',',' '); ?> €</strong>
                <?php if($user){ ?>
                  <form method="post" class="m-0">
                    <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                    <button class="btn btn-sm btn-primary" name="add_to_cart" value="1">Ajouter au panier</button>
                  </form>
                <?php } else { ?>
                  <span class="text-muted small">Veuillez-vous inscrire ou vous connecter pour pouvoir effectuer un achat</span>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      <?php } } ?>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">Panier</div>
      <div class="card-body">
        <?php if(empty($_SESSION['cart'])){ echo '<p class="text-muted">Panier vide.</p>'; } else { ?>
          <ul class="list-group mb-3">
            <?php foreach($_SESSION['cart'] as $pid=>$qty){
                $pid=(int)$pid; $qty=(int)$qty; $r=$conn->query("SELECT nom, prix FROM produit WHERE id=".$pid); $row=$r->fetch_assoc(); ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <?php echo htmlspecialchars($row['nom']); ?>
                <span class="badge bg-secondary rounded-pill"><?php echo $qty; ?></span>
                <span><?php echo number_format($row['prix']*$qty,2,',',' '); ?> €</span>
              </li>
            <?php } ?>
          </ul>
          <p><strong>Total: <?php echo number_format(total_panier($conn),2,',',' '); ?> €</strong></p>
          <?php if($user){ ?>
            <form method="post">
              <button class="btn btn-success" name="checkout" value="1">Passer commande</button>
            </form>
          <?php } ?>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
