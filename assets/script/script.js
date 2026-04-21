// ──────────────────────────────────────────
//  Validation formulaire étudiant
// ──────────────────────────────────────────

function validateStudentForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return;

  form.addEventListener('submit', function (e) {
    let valid = true;

    const nom    = form.querySelector('#nom');
    const prenom = form.querySelector('#prenom');

    // Reset
    clearError(nom);
    clearError(prenom);

    // Nom
    if (!nom || nom.value.trim() === '') {
      showError(nom, 'Le nom est obligatoire.');
      valid = false;
    }

    // Prénom
    if (!prenom || prenom.value.trim() === '') {
      showError(prenom, 'Le prénom est obligatoire.');
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
    }
  });
}

function showError(input, message) {
  if (!input) return;
  input.classList.add('error');
  const msg = input.parentElement.querySelector('.error-msg');
  if (msg) {
    msg.textContent = message;
    msg.style.display = 'block';
  }
}

function clearError(input) {
  if (!input) return;
  input.classList.remove('error');
  const msg = input.parentElement.querySelector('.error-msg');
  if (msg) {
    msg.style.display = 'none';
    msg.textContent = '';
  }
}

// ──────────────────────────────────────────
//  Confirmation suppression
// ──────────────────────────────────────────

function confirmDelete(nom, prenom, href) {
  const ok = confirm(`⚠️ Supprimer l'étudiant "${prenom} ${nom}" ?\n\nCette action est irréversible.`);
  if (ok) window.location.href = href;
}

// ──────────────────────────────────────────
//  Init
// ──────────────────────────────────────────

document.addEventListener('DOMContentLoaded', function () {
  // Activer la validation sur les deux forms
  validateStudentForm('form-add');
  validateStudentForm('form-edit');

  // Auto-dismiss alerts after 4s
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity 0.5s';
      el.style.opacity = '0';
      setTimeout(function () { el.remove(); }, 500);
    }, 4000);
  });
});
