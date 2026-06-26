<?php
// views/agent/clients.php
$pageTitle = 'Mes clients';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Mes <span style="color:var(--gold);">clients</span></h1>
      <p style="color:var(--gray);"><?= count($clients) ?> client(s) affecté(s)</p>
    </div>
    <?php if (empty($clients)): ?>
      <div style="text-align:center; padding:60px; color:var(--gray);">
        <i class="fa fa-users" style="font-size:48px; color:rgba(201,168,76,0.2); margin-bottom:16px;"></i>
        <p>Aucun client ne vous est affecté pour le moment.</p>
      </div>
    <?php else: ?>
      <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap:20px;">
        <?php foreach ($clients as $c): ?>
          <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:20px;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
              <div style="width:46px; height:46px; border-radius:50%; background:linear-gradient(135deg,var(--gold),var(--gold-dark)); display:flex; align-items:center; justify-content:center; font-weight:700; color:var(--black);">
                <?= strtoupper(substr($c['prenom'],0,1).substr($c['nom'],0,1)) ?>
              </div>
              <div>
                <div style="font-weight:600; color:var(--white);"><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></div>
                <div style="font-size:12px; color:var(--gray);">Client</div>
              </div>
            </div>
            <div style="font-size:13px; color:var(--gray);">
              <div style="margin-bottom:4px;"><i class="fa fa-envelope" style="color:var(--gold); width:14px;"></i> <?= htmlspecialchars($c['email']) ?></div>
              <?php if ($c['telephone']): ?>
                <div><i class="fa fa-phone" style="color:var(--gold); width:14px;"></i> <?= htmlspecialchars($c['telephone']) ?></div>
              <?php endif; ?>
            </div>
            <div style="margin-top:12px; font-size:12px; color:#555;">Membre depuis <?= date('M Y', strtotime($c['date_creation'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
