<?php
$pageTitle = 'Tableau de bord Client';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
function formatPrix($p) { return number_format($p, 0, ',', ' ') . ' FCFA'; }
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Bonjour, <span style="color:var(--gold);"><?= htmlspecialchars(Auth::nom()) ?></span> 👋</h1>
      <p style="color:var(--gray);">Bienvenue sur votre espace client Immo HOME</p>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i>
        <?= $_GET['succes'] === 'demande_envoyee' ? 'Votre demande de visite a bien été envoyée !' : 'Opération réussie.' ?>
      </div>
    <?php endif; ?>

    <!-- Stats rapides -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">❤️</div>
        <div class="stat-value"><?= count($favoris) ?></div>
        <div class="stat-label">Favoris</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-value"><?= count($visites) ?></div>
        <div class="stat-label">Demandes de visite</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-value"><?= count(array_filter($visites, fn($v) => $v['statut'] === 'validee')) ?></div>
        <div class="stat-label">Visites validées</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div class="stat-value"><?= count($dernieres) ?></div>
        <div class="stat-label">Nouvelles annonces</div>
      </div>
    </div>

    <!-- Dernières visites -->
    <div style="margin-bottom:32px;">
      <div class="section-header">
        <div>
          <h2 class="section-title">Mes <span>visites récentes</span></h2>
          <div class="section-divider"></div>
        </div>
        <a href="<?= BASE_URL ?>client/visites" class="btn btn-outline btn-sm">Tout voir</a>
      </div>
      <?php if (empty($visites)): ?>
        <div style="text-align:center; padding:40px; color:var(--gray);">
          <i class="fa fa-calendar" style="font-size:32px; color:rgba(201,168,76,0.2);"></i>
          <p style="margin-top:10px;">Aucune demande de visite pour le moment.</p>
          <a href="<?= BASE_URL ?>" class="btn btn-outline btn-sm mt-2">Parcourir les annonces</a>
        </div>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead><tr>
              <th>Propriété</th><th>Date souhaitée</th><th>Statut</th><th>Action</th>
            </tr></thead>
            <tbody>
              <?php foreach (array_slice($visites, 0, 5) as $v): ?>
                <tr>
                  <td><strong style="color:var(--white);"><?= htmlspecialchars($v['propriete_titre']) ?></strong></td>
                  <td><?= date('d/m/Y', strtotime($v['date_souhaitee'])) ?></td>
                  <td><span class="badge badge-<?= $v['statut'] === 'en_attente' ? 'attente' : $v['statut'] ?>"><?= ucfirst($v['statut']) ?></span></td>
                  <td><a href="<?= BASE_URL ?>propriete/<?= $v['propriete_id'] ?>" class="btn btn-outline btn-sm">Voir</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- Nouvelles annonces -->
    <div>
      <div class="section-header">
        <div>
          <h2 class="section-title">Dernières <span>annonces</span></h2>
          <div class="section-divider"></div>
        </div>
        <a href="<?= BASE_URL ?>" class="btn btn-outline btn-sm">Tout voir</a>
      </div>
      <div class="properties-grid">
        <?php foreach ($dernieres as $p): ?>
          <?php $ph = !empty($p['photo_principale']) ? STATIC_URL . $p['photo_principale'] : STATIC_URL . 'images/no-photo.jpg'; ?>
          <div class="card">
            <img src="<?= htmlspecialchars($ph) ?>" class="card-img" alt="" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
            <div class="card-body">
              <div class="card-price"><?= formatPrix($p['prix']) ?><?= $p['option_bien'] === 'location' ? '/mois' : '' ?></div>
              <h3 class="card-title"><?= htmlspecialchars(mb_strimwidth($p['titre'], 0, 50, '...')) ?></h3>
              <div class="card-meta">
                <span><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($p['zone_geographique']) ?></span>
              </div>
              <a href="<?= BASE_URL ?>propriete/<?= $p['id'] ?>" class="btn btn-gold btn-sm btn-full">Voir détails</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
