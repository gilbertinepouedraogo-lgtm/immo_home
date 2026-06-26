<?php
$pageTitle = 'Modifier l\'annonce';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
$usages = explode(',', $annonce['usage_bien']);
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Modifier <span style="color:var(--gold);">l'annonce</span></h1>
      <p style="color:var(--gray);">Toute modification soumet l'annonce à une revalidation.</p>
    </div>

    <div style="max-width:680px;">
      <form method="POST" action="<?= BASE_URL ?>bailleur/update-annonce">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
        <input type="hidden" name="id" value="<?= $annonce['id'] ?>">

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <h3 style="color:var(--gold-light); margin-bottom:20px; font-family:var(--font-display);">ℹ️ Informations générales</h3>

          <div class="form-group">
            <label class="form-label">Titre *</label>
            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($annonce['titre']) ?>" required>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
              <label class="form-label">Type *</label>
              <select name="type" class="form-control" required>
                <?php foreach (['terrain','batiment','appartement','villa','commerce','bureau'] as $t): ?>
                  <option value="<?= $t ?>" <?= $annonce['type'] === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Option *</label>
              <select name="option_bien" class="form-control" required>
                <option value="location" <?= $annonce['option_bien'] === 'location' ? 'selected' : '' ?>>Location</option>
                <option value="vente"    <?= $annonce['option_bien'] === 'vente' ? 'selected' : '' ?>>Vente</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Usage(s) *</label>
            <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:8px;">
              <?php foreach (['residence'=>'🏡 Résidence','bureau'=>'🏢 Bureau','commerce'=>'🏪 Commerce','agriculture'=>'🌾 Agriculture'] as $val => $label): ?>
                <label class="form-check" style="background:rgba(255,255,255,0.03); border:1px solid rgba(201,168,76,0.15); border-radius:8px; padding:10px; cursor:pointer;">
                  <input type="checkbox" name="usage_bien[]" value="<?= $val ?>" <?= in_array(trim($val), array_map('trim', $usages)) ? 'checked' : '' ?>> <?= $label ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <h3 style="color:var(--gold-light); margin-bottom:20px; font-family:var(--font-display);">📍 Localisation & Prix</h3>
          <div class="form-group">
            <label class="form-label">Zone géographique *</label>
            <input type="text" name="zone_geographique" class="form-control" value="<?= htmlspecialchars($annonce['zone_geographique']) ?>" required>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
              <label class="form-label">Superficie (m²)</label>
              <input type="number" name="superficie" class="form-control" value="<?= $annonce['superficie'] ?>" step="0.01">
            </div>
            <div class="form-group">
              <label class="form-label">Prix (FCFA) *</label>
              <input type="number" name="prix" class="form-control" value="<?= $annonce['prix'] ?>" required>
            </div>
          </div>
        </div>

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($annonce['description']) ?></textarea>
          </div>
        </div>

        <div style="display:flex; gap:12px;">
          <button type="submit" class="btn btn-gold"><i class="fa fa-save"></i> Enregistrer les modifications</button>
          <a href="<?= BASE_URL ?>bailleur/annonces" class="btn btn-outline">Annuler</a>
        </div>
      </form>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
