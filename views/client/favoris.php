<?php
$pageTitle = 'Mes favoris';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
function formatPrix($p) { return number_format($p, 0, ',', ' ') . ' FCFA'; }
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Mes <span style="color:var(--gold);">favoris</span></h1>
      <p style="color:var(--gray);"><?= count($favoris) ?> bien(s) sauvegardé(s)</p>
    </div>

    <?php if (empty($favoris)): ?>
      <div style="text-align:center; padding:60px; color:var(--gray);">
        <i class="fa fa-heart" style="font-size:48px; color:rgba(201,168,76,0.2); margin-bottom:16px;"></i>
        <p>Vous n'avez pas encore de favoris.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-gold mt-3">Découvrir les annonces</a>
      </div>
    <?php else: ?>
      <div class="properties-grid">
        <?php foreach ($favoris as $p): ?>
          <?php $ph = !empty($p['photo_principale']) ? STATIC_URL . $p['photo_principale'] : STATIC_URL . 'images/no-photo.jpg'; ?>
          <div class="card">
            <div style="position:relative;">
              <img src="<?= htmlspecialchars($ph) ?>" class="card-img" alt="" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
              <span class="badge badge-<?= $p['option_bien'] === 'location' ? 'attente' : 'publiee' ?>" style="position:absolute; top:10px; left:10px;">
                <?= $p['option_bien'] === 'location' ? '🔑 Location' : '🏷️ Vente' ?>
              </span>
            </div>
            <div class="card-body">
              <div class="card-price"><?= formatPrix($p['prix']) ?><?= $p['option_bien'] === 'location' ? '/mois' : '' ?></div>
              <h3 class="card-title"><?= htmlspecialchars($p['titre']) ?></h3>
              <div class="card-meta">
                <span><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($p['zone_geographique']) ?></span>
                <span><i class="fa fa-home"></i> <?= ucfirst($p['type']) ?></span>
              </div>
              <a href="<?= BASE_URL ?>propriete/<?= $p['id'] ?>" class="btn btn-gold btn-sm btn-full">Voir les détails</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
