// script.js - sitne UI interakcije (mobilni izbornik, potvrde brisanja)

document.addEventListener('DOMContentLoaded', function () {
  // Mobilni izbornik
  var toggle = document.getElementById('menuToggle');
  var header = document.getElementById('siteHeader');
  if (toggle && header) {
    toggle.addEventListener('click', function () {
      header.classList.toggle('nav-open');
    });
  }

  // Potvrda prije brisanja (admin / košarica)
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('submit', function (e) {
      var msg = el.getAttribute('data-confirm') || 'Jeste li sigurni?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // Automatsko zatvaranje flash poruka nakon 6 sekundi
  document.querySelectorAll('.flash').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .4s ease';
      el.style.opacity = '0';
    }, 6000);
  });
});
