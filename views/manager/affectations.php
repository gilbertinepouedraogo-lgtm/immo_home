<?php
$pageTitle = 'Affectations clients-agents';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Affectations <span style="color:var(--gold);">clients ↔ agents</span></h1>
      <p style="color:var(--gray);">Associez chaque client à un agent responsable.</p>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> Affectation enregistrée avec succès !</div>
    <?php endif; ?>
    <?php if (!empty($_GET['erreur'])): ?>
      <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Erreur lors de l'affectation.</div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:28px;">

      <!-- Formulaire d'affectation -->
      <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.15); border-radius:var(--radius-lg); padding:28px;">
        <h3 style="font-family:var(--font-display); color:var(--gold-light); margin-bottom:20px;"><i class="fa fa-link"></i> Nouvelle affectation</h3>
        <form method="POST" action="<?= BASE_URL ?>manager/affecter">
          <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
          <div class="form-group">
            <label class="form-label">Client *</label>
            <select name="client_id" class="form-control" required>
              <option value="">-- Choisir un client --</option>
              <?php foreach ($clients as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?> — <?= htmlspecialchars($c['email']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Agent *</label>
            <select name="agent_id" class="form-control" required>
              <option value="">-- Choisir un agent --</option>
              <?php foreach ($agents as $a): ?>
                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['prenom'].' '.$a['nom']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-gold"><i class="fa fa-save"></i> Affecter</button>
        </form>
        <div style="margin-top:16px; padding:12px; background:rgba(201,168,76,0.05); border:1px solid rgba(201,168,76,0.1); border-radius:8px; font-size:13px; color:var(--gray);">
          <i class="fa fa-info-circle" style="color:var(--gold);"></i> Si le client est déjà affecté à un agent, l'ancienne affectation sera désactivée automatiquement.
        </div>
      </div>

      <!-- Liste des agents et leurs clients -->
      <div>
        <h3 style="font-family:var(--font-display); color:var(--gold-light); margin-bottom:16px;"><i class="fa fa-users"></i> Agents disponibles</h3>
        <?php if (empty($agents)): ?>
          <div style="color:var(--gray); padding:20px;">Aucun agent enregistré.</div>
        <?php else: ?>
          <div style="display:flex; flex-direction:column; gap:12px;">
            <?php foreach ($agents as $a): ?>
              <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:16px;">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
                  <div style="width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg,var(--gold),var(--gold-dark)); display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--black); font-size:14px;">
                    <?= strtoupper(substr($a['prenom'],0,1).substr($a['nom'],0,1)) ?>
                  </div>
                  <div>
                    <div style="font-weight:600; color:var(--white);"><?= htmlspecialchars($a['prenom'].' '.$a['nom']) ?></div>
                    <div style="font-size:12px; color:var(--gray);"><?= htmlspecialchars($a['email']) ?></div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Tableau des clients et leurs affectations -->
    <div style="margin-top:32px;">
      <h3 style="font-family:var(--font-display); margin-bottom:16px;">Liste des <span style="color:var(--gold);">clients</span></h3>
      <?php if (empty($clients)): ?>
        <div style="color:var(--gray);">Aucun client enregistré.</div>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead><tr><th>Client</th><th>Email</th><th>Téléphone</th><th>Statut</th></tr></thead>
            <tbody>
              <?php foreach ($clients as $c): ?>
                <tr>
                  <td><strong style="color:var(--white);"><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></strong></td>
                  <td style="color:var(--gray); font-size:13px;"><?= htmlspecialchars($c['email']) ?></td>
                  <td style="color:var(--gray); font-size:13px;"><?= htmlspecialchars($c['telephone'] ?? '—') ?></td>
                  <td><span class="badge <?= $c['statut']==='actif'?'badge-publiee':'badge-refusee' ?>"><?= ucfirst($c['statut']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
