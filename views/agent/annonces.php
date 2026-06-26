<?php
// views/agent/annonces.php
$pageTitle = 'Gestion des annonces';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
function formatPrix($p) { return number_format($p, 0, ',', ' ') . ' FCFA'; }
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Gestion des <span style="color:var(--gold);">annonces</span></h1>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <?php $m = ['annonce_validee'=>'Annonce validée et publiée !','annonce_refusee'=>'Annonce refusée.']; ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $m[$_GET['succes']] ?? 'OK.' ?></div>
    <?php endif; ?>

    <!-- En attente -->
    <div style="margin-bottom:32px;">
      <div class="section-header">
        <div><h2 class="section-title">En <span>attente</span> de validation</h2><div class="section-divider"></div></div>
        <span class="badge badge-attente"><?= count($enAttente) ?></span>
      </div>

      <?php if (empty($enAttente)): ?>
        <div style="background:var(--black-card); border-radius:var(--radius-lg); padding:24px; text-align:center; color:var(--gray);">
          <i class="fa fa-check-circle" style="color:var(--gold);"></i> Aucune annonce en attente.
        </div>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>Photo</th><th>Titre</th><th>Bailleur</th><th>Type / Option</th><th>Prix</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($enAttente as $a): ?>
                <?php $ph = !empty($a['photo_principale']) ? STATIC_URL . $a['photo_principale'] : STATIC_URL . 'images/no-photo.jpg'; ?>
                <tr>
                  <td><img src="<?= htmlspecialchars($ph) ?>" style="width:60px; height:45px; object-fit:cover; border-radius:6px;" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'"></td>
                  <td><strong style="color:var(--white);"><?= htmlspecialchars($a['titre']) ?></strong></td>
                  <td style="color:var(--gray);"><?= htmlspecialchars($a['bailleur_prenom'].' '.$a['bailleur_nom']) ?></td>
                  <td><?= ucfirst($a['type']) ?> / <?= ucfirst($a['option_bien']) ?></td>
                  <td style="color:var(--gold); font-weight:600;"><?= formatPrix($a['prix']) ?></td>
                  <td style="font-size:13px; color:var(--gray);"><?= date('d/m/Y', strtotime($a['date_creation'])) ?></td>
                  <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                      <form method="POST" action="<?= BASE_URL ?>agent/valider-annonce">
                        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button class="btn btn-sm" style="background:rgba(39,174,96,0.15); border:1px solid #27ae60; color:#27ae60;"><i class="fa fa-check"></i> Valider</button>
                      </form>
                      <button onclick="showRefusModal(<?= $a['id'] ?>)" class="btn btn-danger btn-sm"><i class="fa fa-times"></i> Refuser</button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- Toutes les annonces -->
    <div>
      <div class="section-header">
        <div><h2 class="section-title">Toutes les <span>annonces</span></h2><div class="section-divider"></div></div>
        <span style="color:var(--gray); font-size:14px;"><?= count($toutes) ?> au total</span>
      </div>
      <div class="table-wrapper">
        <table class="table">
          <thead><tr><th>Titre</th><th>Type</th><th>Option</th><th>Prix</th><th>Statut</th><th>Bailleur</th></tr></thead>
          <tbody>
            <?php foreach ($toutes as $a): ?>
              <tr>
                <td><a href="<?= $a['statut']==='publiee' ? BASE_URL.'propriete/'.$a['id'] : '#' ?>" style="color:var(--gold-light);"><?= htmlspecialchars(mb_strimwidth($a['titre'],0,45,'...')) ?></a></td>
                <td><?= ucfirst($a['type']) ?></td>
                <td><?= ucfirst($a['option_bien']) ?></td>
                <td style="color:var(--gold); font-weight:600;"><?= formatPrix($a['prix']) ?></td>
                <td><span class="badge badge-<?= $a['statut'] === 'en_attente' ? 'attente' : $a['statut'] ?>"><?= ucfirst(str_replace('_',' ',$a['statut'])) ?></span></td>
                <td style="color:var(--gray); font-size:13px;"><?= htmlspecialchars($a['bailleur_prenom'].' '.$a['bailleur_nom']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<div id="refusModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.3); border-radius:var(--radius-lg); padding:28px; width:400px; max-width:90vw;">
    <h3 style="font-family:var(--font-display); margin-bottom:16px;">Motif de refus</h3>
    <form method="POST" action="<?= BASE_URL ?>agent/refuser-annonce">
      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
      <input type="hidden" name="id" id="refusId">
      <div class="form-group">
        <textarea name="motif" class="form-control" rows="3" placeholder="Motif du refus (optionnel)..."></textarea>
      </div>
      <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-danger"><i class="fa fa-times"></i> Refuser</button>
        <button type="button" onclick="document.getElementById('refusModal').style.display='none'" class="btn btn-outline">Annuler</button>
      </div>
    </form>
  </div>
</div>
<script>
function showRefusModal(id) {
  document.getElementById('refusId').value = id;
  document.getElementById('refusModal').style.display = 'flex';
}
</script>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
