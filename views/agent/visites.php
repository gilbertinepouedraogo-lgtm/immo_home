<?php
$pageTitle = 'Demandes de visite';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Demandes de <span style="color:var(--gold);">visite</span></h1>
      <p style="color:var(--gray);"><?= count($visites) ?> demande(s) au total</p>
    </div>
    <?php if (!empty($_GET['succes'])): ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> Visite traitée avec succès.</div>
    <?php endif; ?>
    <?php if (empty($visites)): ?>
      <div style="text-align:center; padding:60px; color:var(--gray);"><i class="fa fa-calendar-times" style="font-size:48px; color:rgba(201,168,76,0.2);"></i><p style="margin-top:12px;">Aucune demande de visite.</p></div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead><tr><th>Client</th><th>Téléphone</th><th>Propriété</th><th>Date</th><th>Message</th><th>Statut</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach ($visites as $v): ?>
              <tr>
                <td><strong style="color:var(--white);"><?= htmlspecialchars($v['client_prenom'].' '.$v['client_nom']) ?></strong></td>
                <td style="color:var(--gray); font-size:13px;"><?= htmlspecialchars($v['client_tel'] ?? '—') ?></td>
                <td style="color:var(--gray-light);"><?= htmlspecialchars(mb_strimwidth($v['propriete_titre'],0,35,'...')) ?></td>
                <td><?= date('d/m/Y', strtotime($v['date_souhaitee'])) ?></td>
                <td style="max-width:160px; font-size:13px; color:var(--gray);"><?= $v['message'] ? htmlspecialchars(mb_strimwidth($v['message'],0,50,'...')) : '—' ?></td>
                <td><span class="badge badge-<?= $v['statut'] === 'en_attente' ? 'attente' : $v['statut'] ?>"><?= ucfirst($v['statut']) ?></span></td>
                <td>
                  <?php if ($v['statut'] === 'en_attente'): ?>
                    <div style="display:flex; gap:6px;">
                      <form method="POST" action="<?= BASE_URL ?>agent/traiter-visite">
                        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                        <input type="hidden" name="id" value="<?= $v['id'] ?>">
                        <input type="hidden" name="statut" value="validee">
                        <button class="btn btn-sm" style="background:rgba(39,174,96,0.15); border:1px solid #27ae60; color:#27ae60;"><i class="fa fa-check"></i></button>
                      </form>
                      <form method="POST" action="<?= BASE_URL ?>agent/traiter-visite">
                        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                        <input type="hidden" name="id" value="<?= $v['id'] ?>">
                        <input type="hidden" name="statut" value="refusee">
                        <button class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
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
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
