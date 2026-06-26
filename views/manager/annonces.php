<?php
$pageTitle = 'Gestion des annonces';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
function formatPrix($p) { return number_format($p, 0, ',', ' ') . ' FCFA'; }
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Gestion des <span style="color:var(--gold);">annonces</span></h1>
      <p style="color:var(--gray);"><?= count($annonces) ?> annonce(s) au total</p>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> Annonce retirée avec succès.</div>
    <?php endif; ?>

    <!-- Filtres rapides -->
    <div style="display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap;">
      <?php
        $filtres = ['Toutes', 'publiee', 'en_attente', 'retiree', 'refusee'];
        $actif = $_GET['filtre'] ?? '';
      ?>
      <?php foreach ($filtres as $f): ?>
        <a href="?filtre=<?= $f === 'Toutes' ? '' : $f ?>"
           class="btn btn-sm <?= ($actif === ($f === 'Toutes' ? '' : $f)) ? 'btn-gold' : 'btn-outline' ?>">
          <?= $f === 'Toutes' ? 'Toutes' : ucfirst(str_replace('_',' ',$f)) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php
      $filtreActif = $_GET['filtre'] ?? '';
      $filtered = $filtreActif
        ? array_filter($annonces, fn($a) => $a['statut'] === $filtreActif)
        : $annonces;
    ?>

    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Photo</th><th>Titre</th><th>Bailleur</th><th>Type</th>
            <th>Prix</th><th>Statut</th><th>Date</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filtered as $a): ?>
            <?php $ph = !empty($a['photo_principale']) ? STATIC_URL . $a['photo_principale'] : STATIC_URL . 'images/no-photo.jpg'; ?>
            <tr>
              <td>
                <img src="<?= htmlspecialchars($ph) ?>" style="width:55px; height:40px; object-fit:cover; border-radius:6px;" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
              </td>
              <td>
                <strong style="color:var(--white);"><?= htmlspecialchars(mb_strimwidth($a['titre'], 0, 38, '...')) ?></strong>
                <br><small style="color:var(--gray);"><?= htmlspecialchars($a['zone_geographique']) ?></small>
              </td>
              <td style="color:var(--gray); font-size:13px;"><?= htmlspecialchars($a['bailleur_prenom'].' '.$a['bailleur_nom']) ?></td>
              <td><?= ucfirst($a['type']) ?> / <?= ucfirst($a['option_bien']) ?></td>
              <td style="color:var(--gold); font-weight:600; white-space:nowrap;"><?= formatPrix($a['prix']) ?></td>
              <td>
                <span class="badge badge-<?= $a['statut'] === 'en_attente' ? 'attente' : $a['statut'] ?>">
                  <?= ucfirst(str_replace('_', ' ', $a['statut'])) ?>
                </span>
              </td>
              <td style="font-size:13px; color:var(--gray); white-space:nowrap;"><?= date('d/m/Y', strtotime($a['date_creation'])) ?></td>
              <td>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                  <?php if ($a['statut'] === 'publiee'): ?>
                    <a href="<?= BASE_URL ?>propriete/<?= $a['id'] ?>" class="btn btn-outline btn-sm" target="_blank"><i class="fa fa-eye"></i></a>
                    <form method="POST" action="<?= BASE_URL ?>manager/retirer-annonce" onsubmit="return confirm('Retirer cette annonce ?')">
                      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                      <input type="hidden" name="id" value="<?= $a['id'] ?>">
                      <button class="btn btn-danger btn-sm"><i class="fa fa-ban"></i> Retirer</button>
                    </form>
                  <?php else: ?>
                    <span style="color:#555; font-size:12px;">—</span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($filtered)): ?>
            <tr><td colspan="8" style="text-align:center; color:var(--gray); padding:32px;">Aucune annonce dans cette catégorie.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
