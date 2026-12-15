/* =========================================================
   Cuidar.me — app.js
   Alteração 7: animação fade-up via IntersectionObserver
   ========================================================= */
(function () {
  'use strict';

  // Respeita usuários que preferem menos movimento
  var prefersReduced = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var elements = document.querySelectorAll('.fade-up');
  if (!elements.length) return;

  // Fallback: sem suporte a IntersectionObserver ou movimento reduzido
  if (prefersReduced || !('IntersectionObserver' in window)) {
    elements.forEach(function (el) { el.classList.add('is-visible'); });
    return;
  }

  var observer = new IntersectionObserver(function (entries, obs) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        obs.unobserve(entry.target); // anima uma vez só
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -40px 0px'
  });

  elements.forEach(function (el) { observer.observe(el); });
})();