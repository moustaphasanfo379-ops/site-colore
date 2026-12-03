/* Kolora Studio — scripts */
(function () {
  'use strict';

  /* Année du footer */
  document.getElementById('annee').textContent = new Date().getFullYear();

  /* Menu burger */
  var burger = document.getElementById('burger');
  var menu = document.getElementById('menu');
  burger.addEventListener('click', function () {
    var ouvert = menu.classList.toggle('ouvert');
    burger.classList.toggle('ouvert', ouvert);
    burger.setAttribute('aria-expanded', ouvert);
  });
  menu.querySelectorAll('a').forEach(function (lien) {
    lien.addEventListener('click', function () {
      menu.classList.remove('ouvert');
      burger.classList.remove('ouvert');
      burger.setAttribute('aria-expanded', 'false');
    });
  });

  /* Apparition au défilement */
  var elements = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var obs = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.12 });
    elements.forEach(function (el) { obs.observe(el); });
  } else {
    elements.forEach(function (el) { el.classList.add('visible'); });
  }

  /* Compteurs animés */
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var cible = parseInt(el.dataset.count, 10);
    var duree = 1500;
    var debut = null;
    function pas(t) {
      if (!debut) debut = t;
      var p = Math.min((t - debut) / duree, 1);
      el.textContent = Math.floor(p * cible) + (p === 1 ? '+' : '');
      if (p < 1) requestAnimationFrame(pas);
    }
    requestAnimationFrame(pas);
  });

  /* Filtres des réalisations */
  var boutons = document.querySelectorAll('.filtre');
  var projets = document.querySelectorAll('.projet');
  boutons.forEach(function (b) {
    b.addEventListener('click', function () {
      boutons.forEach(function (x) { x.classList.remove('actif'); });
      b.classList.add('actif');
      var f = b.dataset.filtre;
      projets.forEach(function (p) {
        p.classList.toggle('cache', f !== 'tous' && p.dataset.cat !== f);
      });
    });
  });

  /* Formulaire de contact (validation côté navigateur) */
  var form = document.getElementById('formulaire');
  var msg = document.getElementById('formMsg');
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var champs = [form.nom, form.email, form.message];
    var valide = true;
    champs.forEach(function (c) {
      var vide = !c.value.trim();
      var mauvaisEmail = c.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(c.value);
      var erreur = vide || mauvaisEmail;
      c.classList.toggle('erreur', erreur);
      if (erreur) valide = false;
    });
    msg.className = 'form-msg ' + (valide ? 'ok' : 'ko');
    if (valide) {
      msg.textContent = 'Merci ' + form.nom.value.trim() + ' ! Votre message a bien été envoyé 🎉';
      form.reset();
    } else {
      msg.textContent = 'Merci de remplir correctement tous les champs.';
    }
  });
})();
