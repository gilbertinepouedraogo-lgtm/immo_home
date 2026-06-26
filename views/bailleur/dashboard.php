<?php
$pageTitle = 'Espace Bailleur';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
function formatPrix($p) { return number_format($p, 0, ',', ' ') . ' FCFA'; }
$stats = [
  'total'     => count($annonces),
  'publiees'  => count(array_filter($annonces, fn($a) => $a['statut'] === 'publiee')),
  'attente'   => count(array_filter($annonces, fn($a) => $a['statut'] === 'en_attente')),
  'retirees'  => count(array_filter($annonces, fn($a) => in_array($a['statut'], ['retiree','refusee']))),
];
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:28px;">
      <div>
        <h1 style="font-family:var(--font-display); font-size:1.8rem;">Espace <span style="color:var(--gold);">Bailleur</span></h1>
        <p style="color:var(--gray);">Gérez vos propriétés et annonces</p>
      </div>
      <a href="<?= BASE_URL ?>bailleur/nouvelle-annonce" class="btn btn-gold"><i class="fa fa-plus"></i> Nouvelle annonce</a>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <?php $succes_msgs = ['annonce_creee'=>'Annonce créée ! En attente de validation.','annonce_modifiee'=>'Annonce modifiée.','annonce_supprimee'=>'Annonce supprimée.']; ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $succes_msgs[$_GET['succes']] ?? 'Opération réussie.' ?></div>
    <?php endif; ?>

    <div class="stats-grid">
      <div class="stat-card"><div class="stat-icon">🏠</div><div class="stat-value"><?= $stats['total'] ?></div><div class="stat-label">Total annonces</div></div>
      <div class="stat-card"><div class="stat-icon">✅</div><div class="stat-value"><?= $stats['publiees'] ?></div><div class="stat-label">Publiées</div></div>
      <div class="stat-card"><div class="stat-icon">⏳</div><div class="stat-value"><?= $stats['attente'] ?></div><div class="stat-label">En attente</div></div>
      <div class="stat-card"><div class="stat-icon">❌</div><div class="stat-value"><?= $stats['retirees'] ?></div><div class="stat-label">Retirées/Refusées</div></div>
    </div>

    <div class="section-header">
      <div><h2 class="section-title">Mes <span>annonces</span></h2><div class="section-divider"></div></div>
      <a href="<?= BASE_URL ?>bailleur/annonces" class="btn btn-outline btn-sm">Voir tout</a>
    </div>

    <?php if (empty($annonces)): ?>
      <div style="text-align:center; padding:60px; color:var(--gray);">
        <i class="fa fa-building" style="font-size:48px; color:rgba(201,168,76,0.2); margin-bottom:16px;"></i>
        <p>Vous n'avez pas encore d'annonces.</p>
        <a href="<?= BASE_URL ?>bailleur/nouvelle-annonce" class="btn btn-gold mt-3"><i class="fa fa-plus"></i> Créer ma première annonce</a>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead><tr><th>Titre</th><th>Type</th><th>Option</th><th>Prix</th><th>Statut</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach (array_slice($annonces, 0, 8) as $a): ?>
              <tr>
                <td><strong style="color:var(--white);"><?= htmlspecialchars(mb_strimwidth($a['titre'], 0, 40, '...')) ?></strong></td>
                <td><?= ucfirst($a['type']) ?></td>
                <td><?= ucfirst($a['option_bien']) ?></td>
                <td style="color:var(--gold); font-weight:600;"><?= formatPrix($a['prix']) ?></td>
                <td><span class="badge badge-<?= $a['statut'] === 'en_attente' ? 'attente' : $a['statut'] ?>"><?= ucfirst(str_replace('_',' ',$a['statut'])) ?></span></td>
                <td style="display:flex; gap:6px;">
                  <?php if ($a['statut'] === 'publiee'): ?>
                    <a href="<?= BASE_URL ?>propriete/<?= $a['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-eye"></i></a>
                  <?php endif; ?>
                  <a href="<?= BASE_URL ?>bailleur/modifier-annonce?id=<?= $a['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                  <form method="POST" action="<?= BASE_URL ?>bailleur/supprimer-annonce" style="display:inline;" onsubmit="return confirm('Supprimer cette annonce ?')">
                    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                  </form>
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
