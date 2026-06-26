// ============================================================
// IMMO HOME - JavaScript principal
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

  // ---- Menu hamburger (mobile) ----
  const hamburger = document.getElementById('hamburger');
  const sidebar   = document.getElementById('sidebar');
  const navLinks  = document.getElementById('navLinks');

  if (hamburger) {
    hamburger.addEventListener('click', function () {
      if (sidebar) sidebar.classList.toggle('open');
      if (navLinks) navLinks.classList.toggle('open');
    });

    // Fermer en cliquant en dehors
    document.addEventListener('click', function (e) {
      if (sidebar && sidebar.classList.contains('open')) {
        if (!sidebar.contains(e.target) && !hamburger.contains(e.target)) {
          sidebar.classList.remove('open');
        }
      }
    });
  }

  // ---- Alertes auto-disparaissantes ----
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(function () { alert.remove(); }, 500);
    }, 5000);
  });

  // ---- Confirmation suppression ----
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // ---- Preview photo upload ----
  const photoInputs = document.querySelectorAll('input[type="file"][name="photos[]"]');
  photoInputs.forEach(function (input) {
    input.addEventListener('change', function () {
      const preview = document.getElementById('photoPreview');
      if (!preview) return;
      preview.innerHTML = '';
      Array.from(input.files).forEach(function (file) {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function (e) {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.style.cssText = 'width:80px; height:60px; object-fit:cover; border-radius:6px; border:1px solid rgba(201,168,76,0.3);';
          preview.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  });

  // ---- Sidebar active link ----
  const currentPath = window.location.pathname;
  document.querySelectorAll('.sidebar a').forEach(function (link) {
    if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href').replace(window.location.origin, ''))) {
      link.classList.add('active');
    }
  });

  // ---- Formatage prix en live ----
  const prixInputs = document.querySelectorAll('input[name="prix"]');
  prixInputs.forEach(function (input) {
    const display = document.createElement('div');
    display.style.cssText = 'font-size:12px; color:var(--gold); margin-top:4px;';
    input.parentNode.appendChild(display);
    function updateDisplay() {
      const v = parseInt(input.value);
      if (v) display.textContent = '≈ ' + v.toLocaleString('fr-FR') + ' FCFA';
      else display.textContent = '';
    }
    input.addEventListener('input', updateDisplay);
    updateDisplay();
  });

  // ---- Fermer modals en cliquant sur overlay ----
  document.querySelectorAll('[id$="Modal"]').forEach(function (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) modal.style.display = 'none';
    });
  });

  // ---- Touche Echap pour fermer modals ----
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('[id$="Modal"]').forEach(function (modal) {
        modal.style.display = 'none';
      });
    }
  });

  // ---- Smooth scroll pour ancres ----
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ---- Tooltip simple sur badges ----
  document.querySelectorAll('.badge[title]').forEach(function (badge) {
    badge.style.cursor = 'help';
  });

});

// ---- Fonction toggle favori globale ----
window.toggleFavori = function (btn) {
  const id = btn.dataset.id;
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrf = csrfMeta ? csrfMeta.content : '';

  fetch(window.BASE_URL + 'client/favori/toggle', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'propriete_id=' + id + '&csrf_token=' + csrf
  })
    .then(function (r) { return r.json(); })
    .then(function (data) {
      btn.classList.toggle('active', data.added);
      const icon = btn.querySelector('i');
      if (icon) {
        icon.style.color = data.added ? 'var(--gold)' : '';
      }
      // Petit feedback visuel
      btn.style.transform = 'scale(1.3)';
      setTimeout(function () { btn.style.transform = ''; }, 200);
    })
    .catch(function () {
      console.warn('Favori: erreur réseau');
    });
};
