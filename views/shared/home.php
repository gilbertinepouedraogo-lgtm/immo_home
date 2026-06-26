<?php
$pageTitle = 'Accueil';
require_once dirname(__DIR__) . '/shared/header.php';

function formatPrix($prix) {
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

$errorMessages = [
    'acces_refuse' => 'Accès refusé. Connectez-vous avec le bon compte.',
];
$erreur = $_GET['erreur'] ?? null;
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <span class="hero-eyebrow">🇧🇫 Burkina Faso</span>
      <h1>Trouvez votre bien <em>idéal</em> au Burkina</h1>
      <p>Location, vente de terrains, appartements, villas et locaux commerciaux — découvrez les meilleures offres immobilières en un clic.</p>
      <div class="hero-cta">
        <a href="<?= BASE_URL ?>?option=location" class="btn btn-gold btn-lg"><i class="fa fa-search"></i> Chercher un bien</a>
        <?php if (!Auth::isLoggedIn()): ?>
          <a href="<?= BASE_URL ?>register" class="btn btn-outline btn-lg"><i class="fa fa-plus"></i> Publier une annonce</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?><?= Auth::role() ?>/dashboard" class="btn btn-outline btn-lg"><i class="fa fa-th-large"></i> Mon espace</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<div class="container">
  <?php if ($erreur && isset($errorMessages[$erreur])): ?>
    <div class="alert alert-danger mt-3"><i class="fa fa-exclamation-circle"></i> <?= $errorMessages[$erreur] ?></div>
  <?php endif; ?>

  <!-- BARRE DE RECHERCHE / FILTRES -->
  <div class="search-bar">
    <form method="GET" action="<?= BASE_URL ?>">
      <div class="form-group">
        <label class="form-label">Type de bien</label>
        <select name="type" class="form-control">
          <option value="">Tous les types</option>
          <?php foreach (['terrain','batiment','appartement','villa','commerce','bureau'] as $t): ?>
            <option value="<?= $t ?>" <?= ($_GET['type'] ?? '') === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Option</label>
        <select name="option" class="form-control">
          <option value="">Location & Vente</option>
          <option value="location" <?= ($_GET['option'] ?? '') === 'location' ? 'selected' : '' ?>>Location</option>
          <option value="vente"    <?= ($_GET['option'] ?? '') === 'vente'    ? 'selected' : '' ?>>Vente</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Usage</label>
        <select name="usage" class="form-control">
          <option value="">Tous les usages</option>
          <?php foreach (['residence','bureau','commerce','agriculture'] as $u): ?>
            <option value="<?= $u ?>" <?= ($_GET['usage'] ?? '') === $u ? 'selected' : '' ?>><?= ucfirst($u) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Zone géographique</label>
        <input type="text" name="zone" class="form-control" placeholder="Ex: Ouaga 2000, Pissy..." value="<?= htmlspecialchars($_GET['zone'] ?? '') ?>">
      </div>
      <div class="form-group">
        <button type="submit" class="btn btn-gold"><i class="fa fa-search"></i> Rechercher</button>
      </div>
    </form>
  </div>

  <!-- RÉSULTATS / ANNONCES -->
  <section style="margin-bottom: 60px;">
    <div class="section-header">
      <div>
        <h2 class="section-title">Propriétés <span>disponibles</span></h2>
        <div class="section-divider"></div>
      </div>
      <span class="text-muted"><?= count($proprietes) ?> bien(s) trouvé(s)</span>
    </div>

    <?php if (empty($proprietes)): ?>
      <div style="text-align:center; padding: 60px; color: var(--gray);">
        <i class="fa fa-search" style="font-size:48px; color:rgba(201,168,76,0.2); margin-bottom:16px;"></i>
        <p style="font-size:1.1rem;">Aucun bien trouvé pour cette recherche.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-outline mt-3">Voir toutes les annonces</a>
      </div>
    <?php else: ?>
      <div class="properties-grid">
        <?php foreach ($proprietes as $p): ?>
          <?php
            $photo = !empty($p['photo_principale'])
              ? STATIC_URL . $p['photo_principale']
              : STATIC_URL . 'images/no-photo.jpg';
          ?>
          <div class="card">
            <div style="position:relative;">
              <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($p['titre']) ?>" class="card-img" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
              <div style="position:absolute; top:10px; left:10px; display:flex; gap:6px;">
                <span class="badge <?= $p['option_bien'] === 'location' ? 'badge-attente' : 'badge-publiee' ?>">
                  <?= $p['option_bien'] === 'location' ? '🔑 Location' : '🏷️ Vente' ?>
                </span>
              </div>
              <?php if (Auth::hasRole('client')): ?>
                <?php $estFavori = in_array($p['id'], $favorisIds ?? [], true); ?>
                <button type="button"
                  class="btn-favori <?= $estFavori ? 'active' : '' ?>"
                  style="position:absolute;top:10px;right:10px;background:rgba(0,0,0,0.55);border:none;border-radius:50%;width:36px;height:36px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:transform 0.15s;"
                  data-id="<?= $p['id'] ?>"
                  onclick="toggleFavori(this)">
                  <i class="fa fa-heart" style="font-size:16px;color:<?= $estFavori ? 'var(--gold)' : '#fff' ?>;pointer-events:none;"></i>
                </button>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <div class="card-price"><?= formatPrix($p['prix']) ?><?= $p['option_bien'] === 'location' ? '/mois' : '' ?></div>
              <h3 class="card-title"><?= htmlspecialchars($p['titre']) ?></h3>
              <div class="card-meta">
                <span><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($p['zone_geographique']) ?></span>
                <span><i class="fa fa-home"></i> <?= ucfirst($p['type']) ?></span>
                <?php if ($p['superficie']): ?>
                  <span><i class="fa fa-ruler-combined"></i> <?= $p['superficie'] ?> m²</span>
                <?php endif; ?>
              </div>
              <a href="<?= BASE_URL ?>propriete/<?= $p['id'] ?>" class="btn btn-gold btn-sm btn-full">
                Voir les détails <i class="fa fa-arrow-right"></i>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- DERNIÈRES ANNONCES -->
  <?php if (!empty($_GET) && !empty($dernieres)): ?>
  <section style="margin-bottom: 60px;">
    <div class="section-header">
      <div>
        <h2 class="section-title">Dernières <span>annonces</span></h2>
        <div class="section-divider"></div>
      </div>
    </div>
    <div class="properties-grid">
      <?php foreach ($dernieres as $p): ?>
        <?php $photo = !empty($p['photo_principale']) ? STATIC_URL . $p['photo_principale'] : STATIC_URL . 'images/no-photo.jpg'; ?>
        <div class="card">
          <img src="<?= htmlspecialchars($photo) ?>" alt="<?= htmlspecialchars($p['titre']) ?>" class="card-img" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
          <div class="card-body">
            <div class="card-price"><?= formatPrix($p['prix']) ?><?= $p['option_bien'] === 'location' ? '/mois' : '' ?></div>
            <h3 class="card-title"><?= htmlspecialchars($p['titre']) ?></h3>
            <div class="card-meta">
              <span><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($p['zone_geographique']) ?></span>
              <span><i class="fa fa-home"></i> <?= ucfirst($p['type']) ?></span>
            </div>
            <a href="<?= BASE_URL ?>propriete/<?= $p['id'] ?>" class="btn btn-outline btn-sm btn-full">Voir <i class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- CHIFFRES CLÉS -->
  <section style="padding: 60px 0; border-top: 1px solid rgba(201,168,76,0.1); margin-bottom:40px;">
    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:32px; text-align:center;">
      <?php
        $stats = [
          ['valeur'=>count($proprietes), 'label'=>'Biens disponibles', 'icon'=>'fa-building'],
          ['valeur'=>'100+', 'label'=>'Clients satisfaits', 'icon'=>'fa-smile'],
          ['valeur'=>'5+', 'label'=>'Agents actifs', 'icon'=>'fa-user-tie'],
          ['valeur'=>'3', 'label'=>'Villes couvertes', 'icon'=>'fa-map-marked-alt'],
        ];
        foreach ($stats as $s):
      ?>
        <div>
          <div style="font-size:2.5rem; margin-bottom:8px;"><i class="fa <?= $s['icon'] ?>" style="color:var(--gold);"></i></div>
          <div style="font-family:var(--font-display); font-size:2rem; font-weight:700; color:var(--gold);"><?= $s['valeur'] ?></div>
          <div style="color:var(--gray); font-size:13px; margin-top:4px;"><?= $s['label'] ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<script>
function toggleFavori(btn) {
  const id = btn.dataset.id;
  // Feedback immédiat (optimistic UI)
  const icon = btn.querySelector('i');
  const wasActive = btn.classList.contains('active');
  btn.disabled = true;
  btn.style.transform = 'scale(0.85)';
  setTimeout(() => { btn.style.transform = ''; }, 150);

  fetch('<?= BASE_URL ?>client/favori/toggle', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'propriete_id=' + id + '&csrf_token=<?= Auth::csrfToken() ?>'
  })
  .then(r => {
    if (!r.ok) throw new Error('Erreur serveur: ' + r.status);
    return r.json();
  })
  .then(data => {
    if (data.error) {
      console.error('Erreur favori:', data.error);
      if (data.error === 'csrf') {
        window.location.reload();
      }
      return;
    }
    btn.classList.toggle('active', data.added);
    icon.style.color = data.added ? 'var(--gold)' : '#fff';
  })
  .catch(err => {
    console.error('Erreur favori:', err);
    // Rollback visuel
    btn.classList.toggle('active', wasActive);
    icon.style.color = wasActive ? 'var(--gold)' : '#fff';
  })
  .finally(() => {
    btn.disabled = false;
  });
}
</script>

<?php require_once dirname(__DIR__) . '/shared/footer.php'; ?>
