<?php
$pageTitle = 'Gestion des utilisateurs';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:28px;">
      <div>
        <h1 style="font-family:var(--font-display); font-size:1.8rem;">Gestion des <span style="color:var(--gold);">utilisateurs</span></h1>
        <p style="color:var(--gray);"><?= count($utilisateurs) ?> utilisateur(s) enregistré(s)</p>
      </div>
      <button onclick="document.getElementById('modalCreate').style.display='flex'" class="btn btn-gold">
        <i class="fa fa-user-plus"></i> Créer un utilisateur
      </button>
    </div>

    <?php if (!empty($_GET['succes'])): ?>
      <?php $m=['utilisateur_cree'=>'Utilisateur créé.','utilisateur_supprime'=>'Utilisateur supprimé.','statut_modifie'=>'Statut modifié.']; ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $m[$_GET['succes']] ?? 'OK.' ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['erreur'])): ?>
      <?php $e=['email_existe'=>'Email déjà utilisé.','csrf'=>'Erreur sécurité.']; ?>
      <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= $e[$_GET['erreur']] ?? 'Erreur.' ?></div>
    <?php endif; ?>

    <div class="table-wrapper">
      <table class="table">
        <thead><tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Statut</th><th>Inscription</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($utilisateurs as $u): ?>
            <tr>
              <td><strong style="color:var(--white);"><?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?></strong></td>
              <td style="color:var(--gray); font-size:13px;"><?= htmlspecialchars($u['email']) ?></td>
              <td style="color:var(--gray); font-size:13px;"><?= htmlspecialchars($u['telephone'] ?? '—') ?></td>
              <td>
                <span class="badge" style="background:rgba(201,168,76,0.1); color:var(--gold); border:1px solid rgba(201,168,76,0.3);">
                  <?= ucfirst($u['role']) ?>
                </span>
              </td>
              <td>
                <span class="badge <?= $u['statut']==='actif' ? 'badge-publiee' : 'badge-refusee' ?>">
                  <?= ucfirst($u['statut']) ?>
                </span>
              </td>
              <td style="font-size:13px; color:var(--gray);"><?= date('d/m/Y', strtotime($u['date_creation'])) ?></td>
              <td>
                <?php if ($u['id'] !== Auth::id()): ?>
                  <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <!-- Changer statut -->
                    <form method="POST" action="<?= BASE_URL ?>manager/modifier-statut-utilisateur">
                      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                      <input type="hidden" name="id" value="<?= $u['id'] ?>">
                      <select name="statut" onchange="this.form.submit()" class="form-control" style="padding:4px 8px; font-size:12px; width:auto;">
                        <?php foreach (['actif','inactif','suspendu'] as $s): ?>
                          <option value="<?= $s ?>" <?= $u['statut']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </form>
                    <form method="POST" action="<?= BASE_URL ?>manager/supprimer-utilisateur" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                      <input type="hidden" name="id" value="<?= $u['id'] ?>">
                      <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                    </form>
                  </div>
                <?php else: ?>
                  <span style="color:#555; font-size:12px;">Vous-même</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Modal Créer Utilisateur -->
<div id="modalCreate" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.3); border-radius:var(--radius-lg); padding:32px; width:480px; max-width:90vw; max-height:90vh; overflow-y:auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <h3 style="font-family:var(--font-display); color:var(--gold-light);">Créer un utilisateur</h3>
      <button onclick="document.getElementById('modalCreate').style.display='none'" style="background:none; border:none; color:var(--gray); font-size:20px; cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>manager/creer-utilisateur">
      <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
        <div class="form-group">
          <label class="form-label">Nom *</label>
          <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Prénom *</label>
          <input type="text" name="prenom" class="form-control" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input type="tel" name="telephone" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Rôle *</label>
        <select name="role" class="form-control" required>
          <option value="client">Client</option>
          <option value="bailleur">Bailleur</option>
          <option value="agent">Agent</option>
          <option value="manager">Manager</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Mot de passe *</label>
        <input type="password" name="password" class="form-control" placeholder="Min. 8 caractères" minlength="8" required>
      </div>
      <div style="display:flex; gap:10px; margin-top:8px;">
        <button type="submit" class="btn btn-gold"><i class="fa fa-user-plus"></i> Créer</button>
        <button type="button" onclick="document.getElementById('modalCreate').style.display='none'" class="btn btn-outline">Annuler</button>
      </div>
    </form>
  </div>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
