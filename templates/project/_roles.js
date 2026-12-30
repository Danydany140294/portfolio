/* Fiche projet : un onglet par rôle (cartes), interrupteur Ordinateur / Mobile, galeries de captures.
   Sans ce script, tout reste visible (rôles et captures les uns sous les autres).
   - Le choix Ordinateur / Mobile est gardé d'un rôle à l'autre ; au départ, chaque rôle a sa vue (data-defaut),
     et sur téléphone (< 768 px) on montre toujours le mobile.
   - La hauteur la plus grande est réservée : la page ne saute pas quand on change de rôle ou de vue.
   - Galeries : flèches, compteur « 2 / 4 » lu par les lecteurs d'écran, glisser au doigt (défilement natif). */
(function () {
  var root = document.querySelector('[data-roles]'); if (!root) return;
  root.classList.add('r-js');
  var tabs = [].slice.call(root.querySelectorAll('[role="tab"]'));
  var panels = tabs.map(function (t) { return document.getElementById(t.getAttribute('aria-controls')); });
  var telephone = window.matchMedia('(max-width: 767.98px)');
  var choix = null; // vue choisie par le visiteur, gardée d'un rôle à l'autre
  var reduit = window.matchMedia('(prefers-reduced-motion: reduce)');
  var scene = root.querySelector('.r-scene');

  function vueDe(p) { return choix || (telephone.matches ? 'mobile' : p.getAttribute('data-defaut')); }
  function montrerVue(p, vue) {
    [].forEach.call(p.querySelectorAll('.r-galerie'), function (g) { g.hidden = g.getAttribute('data-vue') !== vue; });
    [].forEach.call(p.querySelectorAll('[data-vue-btn]'), function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-vue-btn') === vue)); });
  }
  function afficher(i) {
    tabs.forEach(function (t, j) { var on = i === j; t.setAttribute('aria-selected', String(on)); t.tabIndex = on ? 0 : -1; panels[j].hidden = !on; });
    montrerVue(panels[i], vueDe(panels[i]));
  }
  // Réserve la hauteur la plus grande : la page ne saute pas quand on change de rôle ou de vue.
  function reserver() {
    var actif = tabs.findIndex(function (t) { return t.getAttribute('aria-selected') === 'true'; });
    scene.style.minHeight = '';
    var max = 0;
    panels.forEach(function (x) { x.hidden = true; });
    panels.forEach(function (p) {
      ['ordinateur', 'mobile'].forEach(function (v) {
        var cachee = p.hidden; p.hidden = false; var avant = vueDe(p); montrerVue(p, v);
        max = Math.max(max, scene.getBoundingClientRect().height);
        montrerVue(p, avant); p.hidden = cachee;
      });
    });
    afficher(actif < 0 ? 0 : actif);
    scene.style.minHeight = Math.ceil(max) + 'px';
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { afficher(i); });
    t.addEventListener('keydown', function (e) {
      var k = e.key, j = null;
      if (k === 'ArrowRight' || k === 'ArrowDown') j = i + 1; else if (k === 'ArrowLeft' || k === 'ArrowUp') j = i - 1; else if (k === 'Home') j = 0; else if (k === 'End') j = tabs.length - 1;
      if (j === null) return; e.preventDefault(); j = (j + tabs.length) % tabs.length; afficher(j); tabs[j].focus();
    });
  });
  panels.forEach(function (p) {
    [].forEach.call(p.querySelectorAll('[data-vue-btn]'), function (b) {
      b.addEventListener('click', function () { choix = b.getAttribute('data-vue-btn'); montrerVue(p, choix); });
    });
  });
  // Galeries : flèches, compteur « 2 / 4 », glisser au doigt (défilement natif)
  [].forEach.call(root.querySelectorAll('.r-galerie'), function (g) {
    var piste = g.querySelector('.r-piste'), n = g.querySelector('[data-n]');
    var prec = g.querySelector('[data-prec]'), suiv = g.querySelector('[data-suiv]');
    var total = piste.children.length, courant = 0;
    function maj() {
      var w = piste.clientWidth || 1; var i = Math.round(piste.scrollLeft / w); i = Math.max(0, Math.min(total - 1, i));
      if (i !== courant || n.textContent !== String(i + 1)) { courant = i; n.textContent = String(i + 1); }
      prec.setAttribute('aria-disabled', String(i === 0)); suiv.setAttribute('aria-disabled', String(i === total - 1));
    }
    function aller(i) { i = Math.max(0, Math.min(total - 1, i)); piste.scrollTo({ left: i * piste.clientWidth, behavior: reduit.matches ? 'auto' : 'smooth' }); }
    prec.addEventListener('click', function () { aller(courant - 1); });
    suiv.addEventListener('click', function () { aller(courant + 1); });
    var attente; piste.addEventListener('scroll', function () { clearTimeout(attente); attente = setTimeout(maj, 60); }, { passive: true });
    piste.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') { e.preventDefault(); aller(courant + 1); } else if (e.key === 'ArrowLeft') { e.preventDefault(); aller(courant - 1); } });
    maj();
  });
  afficher(0); reserver();
  var tr; window.addEventListener('resize', function () { clearTimeout(tr); tr = setTimeout(reserver, 150); });
  if (telephone.addEventListener) telephone.addEventListener('change', function () { if (!choix) reserver(); });
  // Les textes changent de longueur avec la langue et la police : on remesure après chaque changement.
  document.addEventListener('DOMContentLoaded', reserver);
  var langue = document.getElementById('langToggle');
  if (langue) langue.addEventListener('click', function () { setTimeout(reserver, 0); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(reserver);
})();
