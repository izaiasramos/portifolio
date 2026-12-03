(function () {
  'use strict';
  const section = document.getElementById('instagram');
  const shell = section?.querySelector('[data-instagram-carousel]');
  if (!section || !shell) return;
  const ring = shell.querySelector('[data-instagram-ring]');
  const cards = Array.from(shell.querySelectorAll('.instagram-card'));
  const previous = shell.querySelector('[data-instagram-prev]');
  const next = shell.querySelector('[data-instagram-next]');
  const currentOutput = shell.querySelector('[data-instagram-current]');
  const totalOutput = shell.querySelector('[data-instagram-total]');
  const live = shell.querySelector('[data-instagram-live]');
  const desktop = window.matchMedia('(min-width:981px)');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!ring || cards.length < 2) return;

  let current = 0;
  let rotation = 0;
  let targetRotation = 0;
  let velocity = 0;
  let dragging = false;
  let moved = false;
  let startX = 0;
  let lastX = 0;
  let frame = 0;
  let wheelTimer = 0;
  const step = 360 / cards.length;
  if (totalOutput) totalOutput.textContent = String(cards.length);

  function modulo(value, length) { return ((value % length) + length) % length; }

  function syncCards(announce) {
    const normalized = modulo(Math.round(-targetRotation / step), cards.length);
    current = normalized;
    cards.forEach(function (card, index) {
      const distance = Math.min(modulo(index - current, cards.length), modulo(current - index, cards.length));
      card.classList.toggle('is-active', distance === 0);
      card.classList.toggle('is-near', distance === 1);
      card.setAttribute('aria-current', distance === 0 ? 'true' : 'false');
      card.tabIndex = distance === 0 ? 0 : -1;
    });
    if (currentOutput) currentOutput.textContent = String(current + 1);
    if (announce && live) live.textContent = `Publicação ${current + 1} de ${cards.length}: ${cards[current].getAttribute('aria-label') || ''}`;
  }

  function paint() { ring.style.setProperty('--rotation', rotation.toFixed(3) + 'deg'); }

  function animate() {
    const delta = targetRotation - rotation;
    velocity = (velocity + delta * .085) * .78;
    rotation += velocity;
    paint();
    const settled = Math.abs(delta) < .015 && Math.abs(velocity) < .015;
    if (!settled) frame = requestAnimationFrame(animate);
    else { rotation = targetRotation; paint(); frame = 0; }
  }

  function startAnimation() {
    if (reducedMotion.matches) { rotation = targetRotation; paint(); return; }
    if (!frame) frame = requestAnimationFrame(animate);
  }

  function focusIndex(index, announce) {
    const target = modulo(index, cards.length);
    const rawDifference = target - current;
    const shortest = Math.abs(rawDifference) > cards.length / 2
      ? rawDifference - Math.sign(rawDifference) * cards.length
      : rawDifference;
    targetRotation -= shortest * step;
    syncCards(announce);
    startAnimation();
  }

  function scrollToCard(index) {
    const card = cards[modulo(index, cards.length)];
    ring.scrollTo({ left: card.offsetLeft - (ring.clientWidth - card.offsetWidth) / 2, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
  }

  function moveBy(direction) {
    if (!desktop.matches) { scrollToCard(current + direction); return; }
    focusIndex(current + direction, true);
  }

  // Mobile: native scroll-snap; derive current card from scroll position.
  let scrollTimer = 0;
  ring.addEventListener('scroll', function () {
    if (desktop.matches) return;
    clearTimeout(scrollTimer);
    scrollTimer = window.setTimeout(function () {
      const center = ring.scrollLeft + ring.clientWidth / 2;
      let best = 0; let bestDistance = Infinity;
      cards.forEach(function (card, index) {
        const distance = Math.abs(card.offsetLeft + card.offsetWidth / 2 - center);
        if (distance < bestDistance) { bestDistance = distance; best = index; }
      });
      targetRotation = -best * step;
      syncCards(false);
    }, 80);
  }, { passive: true });

  previous?.addEventListener('click', function () { moveBy(-1); });
  next?.addEventListener('click', function () { moveBy(1); });
  shell.addEventListener('keydown', function (event) {
    if (event.key === 'ArrowLeft') { event.preventDefault(); moveBy(-1); }
    if (event.key === 'ArrowRight') { event.preventDefault(); moveBy(1); }
    if (event.key === 'Home') { event.preventDefault(); focusIndex(0, true); }
    if (event.key === 'End') { event.preventDefault(); focusIndex(cards.length - 1, true); }
  });

  ring.addEventListener('pointerdown', function (event) {
    if (!desktop.matches || event.button !== 0) return;
    dragging = true; moved = false; startX = lastX = event.clientX; velocity = 0;
    shell.classList.add('is-dragging');
    ring.setPointerCapture(event.pointerId);
  });
  ring.addEventListener('pointermove', function (event) {
    if (!dragging) return;
    const dx = event.clientX - lastX;
    if (Math.abs(event.clientX - startX) > 5) moved = true;
    lastX = event.clientX;
    targetRotation += dx * .22;
    rotation = targetRotation;
    paint();
  });
  function release(event) {
    if (!dragging) return;
    dragging = false;
    shell.classList.remove('is-dragging');
    const projected = targetRotation + (event.clientX - lastX) * .8;
    targetRotation = Math.round(projected / step) * step;
    syncCards(true);
    startAnimation();
  }
  ring.addEventListener('pointerup', release);
  ring.addEventListener('pointercancel', release);

  cards.forEach(function (card, index) {
    card.addEventListener('click', function (event) {
      if (moved) { event.preventDefault(); moved = false; return; }
      if (index !== current && desktop.matches) { event.preventDefault(); focusIndex(index, true); }
    });
  });

  shell.addEventListener('wheel', function (event) {
    if (!desktop.matches || Math.abs(event.deltaY) < 5) return;
    event.preventDefault();
    if (wheelTimer) return;
    moveBy(event.deltaY > 0 ? 1 : -1);
    wheelTimer = window.setTimeout(function () { wheelTimer = 0; }, 420);
  }, { passive: false });

  const readyObserver = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries, observer) {
    if (!entries[0].isIntersecting) return;
    section.classList.add('is-carousel-ready');
    observer.disconnect();
  }, { threshold: .22 }) : null;
  if (readyObserver) readyObserver.observe(section); else section.classList.add('is-carousel-ready');

  // Autoplay: advances every 3s; pauses on hover, focus, drag, hidden tab or offscreen.
  const AUTOPLAY_MS = 3000;
  let autoplayTimer = 0;
  let paused = false;
  let visible = false;
  function autoplayTick() {
    if (paused || dragging || !visible || document.hidden) return;
    if (desktop.matches) { focusIndex(current + 1, false); return; }
    scrollToCard(current + 1);
  }
  function startAutoplay() {
    if (reducedMotion.matches || autoplayTimer) return;
    autoplayTimer = window.setInterval(autoplayTick, AUTOPLAY_MS);
  }
  function restartAutoplay() { if (autoplayTimer) { clearInterval(autoplayTimer); autoplayTimer = 0; } startAutoplay(); }
  shell.addEventListener('pointerenter', function (event) { if (event.pointerType === 'mouse') paused = true; });
  shell.addEventListener('pointerleave', function () { paused = false; restartAutoplay(); });
  shell.addEventListener('focusin', function (event) { if (event.target.matches(':focus-visible')) paused = true; });
  shell.addEventListener('focusout', function () { paused = false; restartAutoplay(); });
  ring.addEventListener('touchstart', function () { paused = true; }, { passive: true });
  ring.addEventListener('touchend', function () { paused = false; restartAutoplay(); }, { passive: true });
  [previous, next].forEach(function (button) { button?.addEventListener('click', restartAutoplay); });
  const visibilityObserver = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
    visible = entries[0].isIntersecting;
  }, { threshold: .35 }) : null;
  if (visibilityObserver) visibilityObserver.observe(shell); else visible = true;
  startAutoplay();

  desktop.addEventListener('change', function () { rotation = targetRotation = 0; syncCards(false); paint(); });
  window.addEventListener('pagehide', function () { if (frame) cancelAnimationFrame(frame); if (wheelTimer) clearTimeout(wheelTimer); readyObserver?.disconnect(); visibilityObserver?.disconnect(); if (autoplayTimer) clearInterval(autoplayTimer); }, { once: true });
  syncCards(false);
  paint();
})();
