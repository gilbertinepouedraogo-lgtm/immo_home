<?php
$pageTitle = 'Tableau de bord Manager';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
$parType = [];
foreach ($stats['parType'] as $s) { $parType[$s['type']] = $s['total']; }
$nbClients  = count(array_filter($utilisateurs, fn($u)=>$u['role']==='client'));
$nbBailleurs= count(array_filter($utilisateurs, fn($u)=>$u['role']==='bailleur'));
$nbAgents   = count(array_filter($utilisateurs, fn($u)=>$u['role']==='agent'));
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Tableau de bord <span style="color:var(--gold);">Manager</span></h1>
      <p style="color:var(--gray);">Vue d'ensemble de la plateforme Immo HOME</p>
    </div>

    <!-- Stats principales -->
    <div class="stats-grid" style="grid-template-columns: repeat(4,1fr);">
      <div class="stat-card"><div class="stat-icon">🏠</div><div class="stat-value"><?= $stats['total'] ?></div><div class="stat-label">Total propriétés</div></div>
      <div class="stat-card"><div class="stat-icon">⏳</div><div class="stat-value"><?= $stats['enAttente'] ?></div><div class="stat-label">En attente validation</div></div>
      <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-value"><?= count($utilisateurs) ?></div><div class="stat-label">Utilisateurs</div></div>
      <div class="stat-card"><div class="stat-icon">🤝</div><div class="stat-value"><?= $nbAgents ?></div><div class="stat-label">Agents</div></div>
    </div>

    <!-- Stats utilisateurs -->
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px; margin-bottom:32px;">

      <!-- Répartition biens par type -->
      <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:24px;">
        <h3 style="font-family:var(--font-display); color:var(--gold-light); margin-bottom:20px;">Biens par type</h3>
        <?php
          $types = ['terrain','batiment','appartement','villa','commerce','bureau'];
          $icons = ['⛰️','🏗️','🏢','🏡','🏪','💼'];
          $total = $stats['total'] ?: 1;
          foreach ($types as $i => $t):
            $n = $parType[$t] ?? 0;
            $pct = round($n / $total * 100);
        ?>
          <div style="margin-bottom:12px;">
            <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:4px;">
              <span><?= $icons[$i] ?> <?= ucfirst($t) ?></span>
              <span style="color:var(--gold); font-weight:600;"><?= $n ?></span>
            </div>
            <div style="background:rgba(255,255,255,0.05); border-radius:4px; height:6px;">
              <div style="background:linear-gradient(90deg,var(--gold),var(--gold-dark)); width:<?= $pct ?>%; height:100%; border-radius:4px;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Répartition utilisateurs -->
      <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:24px;">
        <h3 style="font-family:var(--font-display); color:var(--gold-light); margin-bottom:20px;">Utilisateurs par rôle</h3>
        <?php
          $roles = [['Client', $nbClients, '👤'],['Bailleur', $nbBailleurs, '🏘️'],['Agent', $nbAgents, '👔'],['Manager', count(array_filter($utilisateurs, fn($u)=>$u['role']==='manager')), '⭐']];
          $totalU = count($utilisateurs) ?: 1;
          foreach ($roles as [$label, $n, $icon]):
            $pct = round($n / $totalU * 100);
        ?>
          <div style="margin-bottom:12px;">
            <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:4px;">
              <span><?= $icon ?> <?= $label ?></span>
              <span style="color:var(--gold); font-weight:600;"><?= $n ?></span>
            </div>
            <div style="background:rgba(255,255,255,0.05); border-radius:4px; height:6px;">
              <div style="background:linear-gradient(90deg,var(--gold),var(--gold-dark)); width:<?= $pct ?>%; height:100%; border-radius:4px;"></div>
            </div>
          </div>
        <?php endforeach; ?>

        <div style="margin-top:20px; padding-top:16px; border-top:1px solid rgba(201,168,76,0.1); display:flex; gap:10px; flex-wrap:wrap;">
          <a href="<?= BASE_URL ?>manager/utilisateurs" class="btn btn-outline btn-sm"><i class="fa fa-users"></i> Gérer utilisateurs</a>
          <a href="<?= BASE_URL ?>manager/affectations" class="btn btn-outline btn-sm"><i class="fa fa-link"></i> Affectations</a>
        </div>
      </div>
    </div>

    <!-- Visites par mois -->
    <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:24px; margin-bottom:32px;">
      <h3 style="font-family:var(--font-display); color:var(--gold-light); margin-bottom:20px;">Demandes de visite par mois</h3>
      <?php if (empty($statsVisites)): ?>
        <p style="color:var(--gray);">Aucune donnée disponible.</p>
      <?php else: ?>
        <div style="display:flex; align-items:flex-end; gap:8px; height:100px;">
          <?php
            $maxV = max(array_column($statsVisites, 'total')) ?: 1;
            foreach ($statsVisites as $sv):
              $h = round($sv['total'] / $maxV * 90);
          ?>
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px;">
              <div style="font-size:11px; color:var(--gold); font-weight:600;"><?= $sv['total'] ?></div>
              <div style="width:100%; height:<?= $h ?>px; background:linear-gradient(to top, var(--gold), var(--gold-light)); border-radius:4px 4px 0 0; min-height:4px;"></div>
              <div style="font-size:10px; color:var(--gray);"><?= substr($sv['mois'], 5) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Actions rapides -->
    <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:16px;">
      <a href="<?= BASE_URL ?>manager/utilisateurs" style="background:var(--black-card); border:1px solid rgba(201,168,76,0.15); border-radius:var(--radius-lg); padding:20px; text-align:center; color:var(--white); text-decoration:none; transition:all 0.3s;" onmouseover="this.style.borderColor='var(--gold)'" onmouseout="this.style.borderColor='rgba(201,168,76,0.15)'">
        <i class="fa fa-users" style="font-size:28px; color:var(--gold); margin-bottom:10px; display:block;"></i>
        <strong>Gérer les utilisateurs</strong><br>
        <small style="color:var(--gray);">Créer, modifier, supprimer</small>
      </a>
      <a href="<?= BASE_URL ?>manager/affectations" style="background:var(--black-card); border:1px solid rgba(201,168,76,0.15); border-radius:var(--radius-lg); padding:20px; text-align:center; color:var(--white); text-decoration:none; transition:all 0.3s;" onmouseover="this.style.borderColor='var(--gold)'" onmouseout="this.style.borderColor='rgba(201,168,76,0.15)'">
        <i class="fa fa-link" style="font-size:28px; color:var(--gold); margin-bottom:10px; display:block;"></i>
        <strong>Affectations</strong><br>
        <small style="color:var(--gray);">Clients ↔ Agents</small>
      </a>
      <a href="<?= BASE_URL ?>manager/annonces" style="background:var(--black-card); border:1px solid rgba(201,168,76,0.15); border-radius:var(--radius-lg); padding:20px; text-align:center; color:var(--white); text-decoration:none; transition:all 0.3s;" onmouseover="this.style.borderColor='var(--gold)'" onmouseout="this.style.borderColor='rgba(201,168,76,0.15)'">
        <i class="fa fa-building" style="font-size:28px; color:var(--gold); margin-bottom:10px; display:block;"></i>
        <strong>Gestion annonces</strong><br>
        <small style="color:var(--gray);">Retirer des publications</small>
      </a>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
