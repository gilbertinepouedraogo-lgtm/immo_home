<?php
$pageTitle = 'Espace Agent';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Espace <span style="color:var(--gold);">Agent</span></h1>
      <p style="color:var(--gray);">Bienvenue, <?= htmlspecialchars(Auth::nom()) ?></p>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> Opération réussie.</div>
    <?php endif; ?>

    <div class="stats-grid">
      <div class="stat-card"><div class="stat-icon">⏳</div><div class="stat-value"><?= count($annoncesEnAttente) ?></div><div class="stat-label">Annonces à valider</div></div>
      <div class="stat-card"><div class="stat-icon">📅</div><div class="stat-value"><?= count($visites) ?></div><div class="stat-label">Demandes de visite</div></div>
      <div class="stat-card"><div class="stat-icon">✅</div><div class="stat-value"><?= count(array_filter($visites, fn($v)=>$v['statut']==='validee')) ?></div><div class="stat-label">Visites validées</div></div>
      <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-value"><?= count($clients) ?></div><div class="stat-label">Clients affectés</div></div>
    </div>

    <!-- Annonces à valider -->
    <div style="margin-bottom:32px;">
      <div class="section-header">
        <div><h2 class="section-title">Annonces à <span>valider</span></h2><div class="section-divider"></div></div>
        <a href="<?= BASE_URL ?>agent/annonces" class="btn btn-outline btn-sm">Voir tout</a>
      </div>
      <?php if (empty($annoncesEnAttente)): ?>
        <div style="padding:24px; background:var(--black-card); border-radius:var(--radius-lg); text-align:center; color:var(--gray);">
          <i class="fa fa-check-circle" style="color:var(--gold); font-size:24px;"></i>
          <p style="margin-top:8px;">Aucune annonce en attente de validation.</p>
        </div>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>Titre</th><th>Bailleur</th><th>Type</th><th>Prix</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach (array_slice($annoncesEnAttente, 0, 5) as $a): ?>
                <tr>
                  <td><strong style="color:var(--white);"><?= htmlspecialchars(mb_strimwidth($a['titre'],0,40,'...')) ?></strong></td>
                  <td style="color:var(--gray);"><?= htmlspecialchars($a['bailleur_prenom'].' '.$a['bailleur_nom']) ?></td>
                  <td><?= ucfirst($a['type']) ?></td>
                  <td style="color:var(--gold); font-weight:600;"><?= number_format($a['prix'],0,',',' ') ?> FCFA</td>
                  <td style="color:var(--gray); font-size:13px;"><?= date('d/m/Y', strtotime($a['date_creation'])) ?></td>
                  <td>
                    <div style="display:flex; gap:6px;">
                      <form method="POST" action="<?= BASE_URL ?>agent/valider-annonce">
                        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button type="submit" class="btn btn-sm" style="background:rgba(39,174,96,0.15); border:1px solid #27ae60; color:#27ae60;"><i class="fa fa-check"></i> Valider</button>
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

    <!-- Demandes de visite récentes -->
    <div>
      <div class="section-header">
        <div><h2 class="section-title">Visites <span>récentes</span></h2><div class="section-divider"></div></div>
        <a href="<?= BASE_URL ?>agent/visites" class="btn btn-outline btn-sm">Voir tout</a>
      </div>
      <?php if (empty($visites)): ?>
        <div style="padding:24px; background:var(--black-card); border-radius:var(--radius-lg); text-align:center; color:var(--gray);">Aucune demande de visite.</div>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>Client</th><th>Propriété</th><th>Date souhaitée</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach (array_slice($visites, 0, 5) as $v): ?>
                <tr>
                  <td><?= htmlspecialchars($v['client_prenom'].' '.$v['client_nom']) ?><br><small style="color:var(--gray);"><?= htmlspecialchars($v['client_tel'] ?? '') ?></small></td>
                  <td style="color:var(--gray-light);"><?= htmlspecialchars(mb_strimwidth($v['propriete_titre'],0,35,'...')) ?></td>
                  <td><?= date('d/m/Y', strtotime($v['date_souhaitee'])) ?></td>
                  <td><span class="badge badge-<?= $v['statut'] === 'en_attente' ? 'attente' : $v['statut'] ?>"><?= ucfirst($v['statut']) ?></span></td>
                  <td>
                    <?php if ($v['statut'] === 'en_attente'): ?>
                      <div style="display:flex; gap:6px;">
                        <form method="POST" action="<?= BASE_URL ?>agent/traiter-visite">
                          <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                          <input type="hidden" name="id" value="<?= $v['id'] ?>">
                          <input type="hidden" name="statut" value="validee">
                          <button type="submit" class="btn btn-sm" style="background:rgba(39,174,96,0.15); border:1px solid #27ae60; color:#27ae60;"><i class="fa fa-check"></i></button>
                        </form>
                        <form method="POST" action="<?= BASE_URL ?>agent/traiter-visite">
                          <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                          <input type="hidden" name="id" value="<?= $v['id'] ?>">
                          <input type="hidden" name="statut" value="refusee">
                          <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                        </form>
                      </div>
                    <?php else: ?>—<?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<!-- Modal refus -->
<div id="refusModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.3); border-radius:var(--radius-lg); padding:28px; width:400px; max-width:90vw;">
    <h3 style="font-family:var(--font-display); margin-bottom:16px;">Motif de refus</h3>
    <form method="POST" action="<?= BASE_URL ?>agent/refuser-annonce">
      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
      <input type="hidden" name="id" id="refusId">
      <div class="form-group">
        <label class="form-label">Expliquez le motif du refus (optionnel)</label>
        <textarea name="motif" class="form-control" rows="3" placeholder="Ex: Photos manquantes, informations incomplètes..."></textarea>
      </div>
      <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-danger"><i class="fa fa-times"></i> Confirmer le refus</button>
        <button type="button" onclick="closeModal()" class="btn btn-outline">Annuler</button>
      </div>
    </form>
  </div>
</div>
<script>
function showRefusModal(id) {
  document.getElementById('refusId').value = id;
  document.getElementById('refusModal').style.display = 'flex';
}
function closeModal() { document.getElementById('refusModal').style.display = 'none'; }
</script>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
