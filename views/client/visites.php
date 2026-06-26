<?php
$pageTitle = 'Mes demandes de visite';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Mes <span style="color:var(--gold);">visites</span></h1>
      <p style="color:var(--gray);">Historique de vos demandes de visite</p>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> Demande de visite envoyée avec succès !</div>
    <?php endif; ?>
    <?php if (!empty($_GET['erreur'])): ?>
      <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Une erreur est survenue. Réessayez.</div>
    <?php endif; ?>

    <?php if (empty($visites)): ?>
      <div style="text-align:center; padding:60px; color:var(--gray);">
        <i class="fa fa-calendar-times" style="font-size:48px; color:rgba(201,168,76,0.2); margin-bottom:16px;"></i>
        <p>Aucune demande de visite pour le moment.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-gold mt-3">Parcourir les annonces</a>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead><tr>
            <th>Propriété</th>
            <th>Date souhaitée</th>
            <th>Heure</th>
            <th>Message</th>
            <th>Statut</th>
            <th>Motif refus</th>
          </tr></thead>
          <tbody>
            <?php foreach ($visites as $v): ?>
              <tr>
                <td>
                  <a href="<?= BASE_URL ?>propriete/<?= $v['propriete_id'] ?>" style="color:var(--gold-light); font-weight:500;">
                    <?= htmlspecialchars($v['propriete_titre']) ?>
                  </a><br>
                  <small style="color:var(--gray);"><?= ucfirst($v['propriete_type']) ?></small>
                </td>
                <td><?= date('d/m/Y', strtotime($v['date_souhaitee'])) ?></td>
                <td><?= $v['heure_souhaitee'] ? date('H:i', strtotime($v['heure_souhaitee'])) : '—' ?></td>
                <td style="max-width:180px; font-size:13px; color:var(--gray);"><?= $v['message'] ? htmlspecialchars(mb_strimwidth($v['message'], 0, 60, '...')) : '—' ?></td>
                <td>
                  <span class="badge badge-<?= $v['statut'] === 'en_attente' ? 'attente' : ($v['statut'] === 'validee' ? 'validee' : 'refusee') ?>">
                    <?= $v['statut'] === 'en_attente' ? '⏳ En attente' : ($v['statut'] === 'validee' ? '✅ Validée' : '❌ Refusée') ?>
                  </span>
                </td>
                <td style="font-size:13px; color:var(--gray);"><?= $v['motif_refus'] ? htmlspecialchars($v['motif_refus']) : '—' ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
