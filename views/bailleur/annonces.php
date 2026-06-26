<?php
$pageTitle = 'Mes annonces';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
function formatPrix($p) { return number_format($p, 0, ',', ' ') . ' FCFA'; }
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:28px;">
      <div>
        <h1 style="font-family:var(--font-display); font-size:1.8rem;">Mes <span style="color:var(--gold);">annonces</span></h1>
        <p style="color:var(--gray);"><?= count($annonces) ?> annonce(s) au total</p>
      </div>
      <a href="<?= BASE_URL ?>bailleur/nouvelle-annonce" class="btn btn-gold"><i class="fa fa-plus"></i> Nouvelle annonce</a>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <?php $m = ['annonce_creee'=>'Annonce créée, en attente de validation.','annonce_modifiee'=>'Annonce modifiée, en attente de revalidation.','annonce_supprimee'=>'Annonce supprimée.']; ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $m[$_GET['succes']] ?? 'Opération réussie.' ?></div>
    <?php endif; ?>

    <?php if (empty($annonces)): ?>
      <div style="text-align:center; padding:60px; color:var(--gray);">
        <i class="fa fa-building" style="font-size:48px; color:rgba(201,168,76,0.2); margin-bottom:16px;"></i>
        <p>Aucune annonce publiée pour l'instant.</p>
        <a href="<?= BASE_URL ?>bailleur/nouvelle-annonce" class="btn btn-gold mt-3">Créer une annonce</a>
      </div>
    <?php else: ?>
      <div style="display:flex; flex-direction:column; gap:16px;">
        <?php foreach ($annonces as $a): ?>
          <?php $ph = !empty($a['photo_principale']) ? STATIC_URL . $a['photo_principale'] : STATIC_URL . 'images/no-photo.jpg'; ?>
          <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); display:flex; overflow:hidden; gap:0;">
            <img src="<?= htmlspecialchars($ph) ?>" alt="" style="width:150px; height:110px; object-fit:cover; flex-shrink:0;" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
            <div style="padding:16px; flex:1; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
              <div>
                <h3 style="font-family:var(--font-display); color:var(--white); margin-bottom:4px;"><?= htmlspecialchars($a['titre']) ?></h3>
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                  <span class="badge badge-<?= $a['statut'] === 'en_attente' ? 'attente' : $a['statut'] ?>"><?= ucfirst(str_replace('_',' ',$a['statut'])) ?></span>
                  <span style="color:var(--gray); font-size:13px;"><i class="fa fa-home"></i> <?= ucfirst($a['type']) ?></span>
                  <span style="color:var(--gray); font-size:13px;"><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($a['zone_geographique']) ?></span>
                </div>
                <div style="color:var(--gold); font-weight:700; margin-top:8px;"><?= formatPrix($a['prix']) ?><?= $a['option_bien'] === 'location' ? '/mois' : '' ?></div>
              </div>
              <div style="display:flex; gap:8px; flex-shrink:0;">
                <?php if ($a['statut'] === 'publiee'): ?>
                  <a href="<?= BASE_URL ?>propriete/<?= $a['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-eye"></i> Voir</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>bailleur/modifier-annonce?id=<?= $a['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i> Modifier</a>
                <form method="POST" action="<?= BASE_URL ?>bailleur/supprimer-annonce" onsubmit="return confirm('Supprimer ?')">
                  <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                  <input type="hidden" name="id" value="<?= $a['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
