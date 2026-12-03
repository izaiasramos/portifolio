(function () {
  'use strict';

  const bubble = document.getElementById('waSpring');
  const zones = Array.from(document.querySelectorAll('[data-wa-follow]'));
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const saveData = Boolean(navigator.connection && navigator.connection.saveData);
  if (!bubble || !zones.length || !finePointer.matches || reducedMotion.matches || saveData) return;

  const label = bubble.querySelector('.wa-spring-label');
  let activeZone = null;
  let targetX = innerWidth * .5;
  let targetY = innerHeight * .5;
  let x = targetX;
  let y = targetY;
  let velocityX = 0;
  let velocityY = 0;
  let frame = 0;
  let visible = false;
  const stiffness = .105;
  const damping = .76;

  function updateLink(zone) {
    const intent = zone.dataset.waIntent || 'geral';
    bubble.dataset.waIntent = intent;
    bubble.href = typeof window.buildWaUrl === 'function'
      ? window.buildWaUrl(intent)
      : 'https://wa.me/5511998110569';
    if (label) label.textContent = zone.dataset.waLabel || 'Falar no WhatsApp';
  }

  function clampTarget(clientX, clientY) {
    const halfWidth = Math.max(72, bubble.offsetWidth / 2);
    const halfHeight = Math.max(28, bubble.offsetHeight / 2);
    targetX = Math.max(halfWidth + 12, Math.min(innerWidth - halfWidth - 82, clientX + 22));
    targetY = Math.max(86, Math.min(innerHeight - halfHeight - 18, clientY + 26));
  }

  function render() {
    const forceX = (targetX - x) * stiffness;
    const forceY = (targetY - y) * stiffness;
    velocityX = (velocityX + forceX) * damping;
    velocityY = (velocityY + forceY) * damping;
    x += velocityX;
    y += velocityY;
    bubble.style.transform = `translate3d(${(x - bubble.offsetWidth / 2).toFixed(2)}px, ${(y - bubble.offsetHeight / 2).toFixed(2)}px, 0)`;
    if (visible && !document.hidden) frame = requestAnimationFrame(render);
    else frame = 0;
  }

  function show(zone, event) {
    activeZone = zone;
    updateLink(zone);
    clampTarget(event.clientX, event.clientY);
    x = targetX;
    y = targetY;
    visible = true;
    bubble.classList.add('is-visible');
    if (!frame) frame = requestAnimationFrame(render);
  }

  function move(event) {
    if (!activeZone) return;
    clampTarget(event.clientX, event.clientY);
  }

  function hide() {
    activeZone = null;
    visible = false;
    bubble.classList.remove('is-visible');
    if (frame) cancelAnimationFrame(frame);
    frame = 0;
  }

  zones.forEach(function (zone) {
    zone.addEventListener('pointerenter', function (event) { show(zone, event); }, { passive: true });
    zone.addEventListener('pointermove', move, { passive: true });
    zone.addEventListener('pointerleave', hide, { passive: true });
  });

  document.addEventListener('visibilitychange', function () {
    if (document.hidden) hide();
  });
  window.addEventListener('resize', hide, { passive: true });
  window.addEventListener('pagehide', hide, { once: true });
})();
