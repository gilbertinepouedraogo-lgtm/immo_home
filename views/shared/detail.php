<?php
$pageTitle = htmlspecialchars($propriete['titre']);
require_once dirname(__DIR__) . '/shared/header.php';
function formatPrix($p) { return number_format($p, 0, ',', ' ') . ' FCFA'; }
$photos = $propriete['photos'] ?? [];
$mainPhoto = !empty($photos[0]['chemin_fichier']) ? STATIC_URL . $photos[0]['chemin_fichier'] : STATIC_URL . 'images/no-photo.jpg';
?>

<div class="container" style="padding-top:32px; padding-bottom:60px;">

  <!-- Fil d'Ariane -->
  <nav style="font-size:13px; color:var(--gray); margin-bottom:24px;">
    <a href="<?= BASE_URL ?>">Accueil</a>
    <span style="margin:0 8px;">›</span>
    <a href="<?= BASE_URL ?>?type=<?= $propriete['type'] ?>"><?= ucfirst($propriete['type']) ?></a>
    <span style="margin:0 8px;">›</span>
    <span style="color:var(--gold-light);"><?= htmlspecialchars($propriete['titre']) ?></span>
  </nav>

  <!-- Galerie photos -->
  <div class="detail-gallery">
    <img src="<?= htmlspecialchars($mainPhoto) ?>" alt="Photo principale"
         onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'"
         onclick="openLightbox(this.src)"
         style="cursor:zoom-in; width:100%; height:100%; object-fit:cover; object-position:center; display:block;">
    <div style="display:grid; grid-template-rows: repeat(2, 1fr); gap:8px;">
      <?php for ($i = 1; $i <= 2; $i++): ?>
        <?php $ph = !empty($photos[$i]) ? STATIC_URL . $photos[$i]['chemin_fichier'] : STATIC_URL . 'images/no-photo.jpg'; ?>
        <img src="<?= htmlspecialchars($ph) ?>" alt="Photo <?= $i+1 ?>"
             style="width:100%; height:100%; object-fit:cover; object-position:center; display:block; cursor:zoom-in;"
             onclick="openLightbox(this.src)"
             onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
      <?php endfor; ?>
    </div>
  </div>

  <!-- Lightbox -->
  <div id="immolightbox" onclick="closeLightbox()" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.92); align-items:center; justify-content:center; cursor:pointer;">
    <img id="lbImg" src="" alt="" style="max-width:95vw; max-height:95vh; object-fit:contain; border-radius:6px;">
    <button onclick="closeLightbox()" style="position:fixed; top:16px; right:16px; background:rgba(0,0,0,0.5); border:1px solid rgba(201,168,76,0.4); color:#c9a84c; width:38px; height:38px; border-radius:50%; font-size:20px; cursor:pointer; display:flex; align-items:center; justify-content:center;">✕</button>
  </div>

  <!-- Contenu principal -->
  <div class="detail-content">
    <div class="detail-info">
      <div class="detail-tags">
        <span class="detail-tag"><i class="fa fa-home"></i> <?= ucfirst($propriete['type']) ?></span>
        <span class="detail-tag"><i class="fa fa-tag"></i> <?= ucfirst($propriete['option_bien']) ?></span>
        <?php foreach (explode(',', $propriete['usage_bien']) as $u): ?>
          <span class="detail-tag"><i class="fa fa-check"></i> <?= ucfirst(trim($u)) ?></span>
        <?php endforeach; ?>
        <?php if ($propriete['superficie']): ?>
          <span class="detail-tag"><i class="fa fa-ruler-combined"></i> <?= $propriete['superficie'] ?> m²</span>
        <?php endif; ?>
      </div>

      <h1 class="title"><?= htmlspecialchars($propriete['titre']) ?></h1>

      <div style="display:flex; align-items:center; gap:8px; color:var(--gray); font-size:14px; margin-bottom:16px;">
        <i class="fa fa-map-marker-alt" style="color:var(--gold);"></i>
        <?= htmlspecialchars($propriete['zone_geographique']) ?>
      </div>

      <div class="detail-price">
        <?= formatPrix($propriete['prix']) ?>
        <?= $propriete['option_bien'] === 'location' ? '<span style="font-size:1rem;color:var(--gray);">/mois</span>' : '' ?>
      </div>

      <?php if ($propriete['description']): ?>
        <h3 style="font-family:var(--font-display); margin-bottom:10px; color:var(--gold-light);">Description</h3>
        <p class="detail-desc"><?= nl2br(htmlspecialchars($propriete['description'])) ?></p>
      <?php endif; ?>

      <!-- Caractéristiques -->
      <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:24px; margin-bottom:24px;">
        <h3 style="font-family:var(--font-display); margin-bottom:16px; color:var(--gold-light);">Caractéristiques</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
          <?php
            $specs = [
              ['label'=>'Type', 'val'=>ucfirst($propriete['type']), 'icon'=>'fa-home'],
              ['label'=>'Option', 'val'=>ucfirst($propriete['option_bien']), 'icon'=>'fa-tag'],
              ['label'=>'Superficie', 'val'=>$propriete['superficie'] ? $propriete['superficie'].' m²' : 'N/A', 'icon'=>'fa-ruler-combined'],
              ['label'=>'Zone', 'val'=>$propriete['zone_geographique'], 'icon'=>'fa-map-marker-alt'],
              ['label'=>'Usage', 'val'=>str_replace(',', ', ', $propriete['usage_bien']), 'icon'=>'fa-check-circle'],
              ['label'=>'Publié le', 'val'=>date('d/m/Y', strtotime($propriete['date_creation'])), 'icon'=>'fa-calendar'],
            ];
            foreach ($specs as $sp):
          ?>
            <div style="display:flex; align-items:start; gap:10px;">
              <i class="fa <?= $sp['icon'] ?>" style="color:var(--gold); margin-top:2px; width:16px;"></i>
              <div>
                <div style="font-size:11px; color:var(--gray); text-transform:uppercase; letter-spacing:0.5px;"><?= $sp['label'] ?></div>
                <div style="font-size:14px; color:var(--white);"><?= htmlspecialchars($sp['val']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Propriétés similaires -->
      <?php if (!empty($similaires)): ?>
        <div>
          <h3 style="font-family:var(--font-display); margin-bottom:16px;">Biens <span style="color:var(--gold);">similaires</span></h3>
          <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:16px;">
            <?php foreach ($similaires as $s): ?>
              <?php $sp = !empty($s['photo_principale']) ? STATIC_URL . $s['photo_principale'] : STATIC_URL . 'images/no-photo.jpg'; ?>
              <a href="<?= BASE_URL ?>propriete/<?= $s['id'] ?>" class="card" style="text-decoration:none;">
                <img src="<?= htmlspecialchars($sp) ?>" alt="" class="card-img" style="height:120px;" onerror="this.src='<?= STATIC_URL ?>images/no-photo.jpg'">
                <div class="card-body" style="padding:12px;">
                  <div class="card-price" style="font-size:0.95rem;"><?= formatPrix($s['prix']) ?></div>
                  <p style="font-size:13px; color:var(--gray-light);"><?= htmlspecialchars(mb_strimwidth($s['titre'], 0, 40, '...')) ?></p>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Carte de contact / action -->
    <div>
      <div class="contact-card">
        <h3><i class="fa fa-handshake"></i> Intéressé(e) ?</h3>

        <?php if (!Auth::isLoggedIn()): ?>
          <p style="color:var(--gray); font-size:14px; margin-bottom:16px;">Connectez-vous pour demander une visite ou contacter l'agence.</p>
          <a href="<?= BASE_URL ?>login" class="btn btn-gold btn-full"><i class="fa fa-sign-in-alt"></i> Se connecter</a>
          <a href="<?= BASE_URL ?>register" class="btn btn-outline btn-full mt-2"><i class="fa fa-user-plus"></i> Créer un compte</a>

        <?php elseif (Auth::hasRole('client')): ?>
          <p style="color:var(--gray); font-size:13px; margin-bottom:16px;">Demandez une visite et un agent vous contactera rapidement.</p>
          <form method="POST" action="<?= BASE_URL ?>client/demande-visite">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <input type="hidden" name="propriete_id" value="<?= $propriete['id'] ?>">
            <div class="form-group">
              <label class="form-label">Date souhaitée</label>
              <input type="date" name="date_souhaitee" class="form-control" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Heure (optionnel)</label>
              <input type="time" name="heure_souhaitee" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Message</label>
              <textarea name="message" class="form-control" rows="3" placeholder="Précisez vos questions..."></textarea>
            </div>
            <button type="submit" class="btn btn-gold btn-full"><i class="fa fa-calendar-plus"></i> Demander une visite</button>
          </form>
          <hr style="border-color:rgba(201,168,76,0.1); margin:16px 0;">
          <button onclick="toggleFavoriDetail(<?= $propriete['id'] ?>)" class="btn btn-outline btn-full" id="favBtn">
            <i class="fa fa-heart"></i> Ajouter aux favoris
          </button>

        <?php else: ?>
          <div style="color:var(--gray); font-size:14px;">
            <i class="fa fa-info-circle" style="color:var(--gold);"></i>
            Connectez-vous en tant que client pour demander une visite.
          </div>
        <?php endif; ?>

        <div style="border-top:1px solid rgba(201,168,76,0.1); margin-top:20px; padding-top:16px;">
          <p style="font-size:12px; color:#555; margin-bottom:8px;">Agence Immo HOME</p>
          <p style="font-size:13px; color:var(--gray-light);"><i class="fa fa-phone" style="color:var(--gold);"></i> +226 00 00 00 00</p>
          <p style="font-size:13px; color:var(--gray-light); margin-top:4px;"><i class="fa fa-envelope" style="color:var(--gold);"></i> contact@immohome.bf</p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// ---- Favori ----
function toggleFavoriDetail(id) {
  fetch('<?= BASE_URL ?>client/favori/toggle', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body: 'propriete_id='+id+'&csrf_token=<?= Auth::csrfToken() ?>'
  })
  .then(r=>r.json())
  .then(data=>{
    const btn = document.getElementById('favBtn');
    btn.innerHTML = data.added
      ? '<i class="fa fa-heart" style="color:var(--gold)"></i> Retiré des favoris'
      : '<i class="fa fa-heart"></i> Ajouter aux favoris';
  });
}

// ---- Lightbox simple ----
window.openLightbox = function(src) {
  var lb = document.getElementById('immolightbox');
  var img = document.getElementById('lbImg');
  img.src = src;
  lb.style.display = 'flex';
  document.body.style.overflow = 'hidden';
};
window.closeLightbox = function() {
  document.getElementById('immolightbox').style.display = 'none';
  document.body.style.overflow = '';
};
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeLightbox();
});
</script>

<?php require_once dirname(__DIR__) . '/shared/footer.php'; ?>
