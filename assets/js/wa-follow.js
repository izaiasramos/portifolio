(function () {
  'use strict';

  const wrapper = document.getElementById('floatingWa');
  const button = document.getElementById('floatingWaToggle');
  const menu = document.getElementById('floatingWaMenu');
  const zones = Array.from(document.querySelectorAll('[data-wa-follow]'));
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const saveData = Boolean(navigator.connection && navigator.connection.saveData);
  if (!wrapper || !button || !zones.length || !finePointer.matches || reducedMotion.matches || saveData) return;

  let mode = 'home';
  let targetX = 0;
  let targetY = 0;
  let x = 0;
  let y = 0;
  let velocityX = 0;
  let velocityY = 0;
  let frame = 0;
  let currentZone = null;
  const stiffness = .092;
  const damping = .78;

  const edgeGap = 30;
  const bottomGap = 21;

  function homePosition() {
    return { x: innerWidth - wrapper.offsetWidth - edgeGap, y: innerHeight - wrapper.offsetHeight - bottomGap };
  }

  function setTarget(clientX, clientY) {
    const width = wrapper.offsetWidth;
    const height = wrapper.offsetHeight;
    targetX = Math.max(12, Math.min(innerWidth - width - 12, clientX + 20));
    targetY = Math.max(86, Math.min(innerHeight - height - 14, clientY + 24));
  }

  function animate() {
    const forceX = (targetX - x) * stiffness;
    const forceY = (targetY - y) * stiffness;
    velocityX = (velocityX + forceX) * damping;
    velocityY = (velocityY + forceY) * damping;
    x += velocityX;
    y += velocityY;
    wrapper.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0)`;
    const settled = Math.abs(targetX - x) < .08 && Math.abs(targetY - y) < .08 && Math.abs(velocityX) < .08 && Math.abs(velocityY) < .08;
    if (!settled && !document.hidden) frame = requestAnimationFrame(animate);
    else { x = targetX; y = targetY; wrapper.style.transform = `translate3d(${x}px, ${y}px, 0)`; frame = 0; }
  }

  function start() { if (!frame) frame = requestAnimationFrame(animate); }

  function beginFollow(zone, event) {
    currentZone = zone;
    mode = 'follow';
    if (menu) menu.hidden = true;
    button.setAttribute('aria-expanded', 'false');
    wrapper.classList.add('is-following');
    setTarget(event.clientX, event.clientY);
    start();
  }

  function move(event) {
    if (mode !== 'follow' || !currentZone) return;
    setTarget(event.clientX, event.clientY);
    start();
  }

  function returnHome() {
    currentZone = null;
    mode = 'home';
    wrapper.classList.remove('is-following');
    const home = homePosition();
    targetX = home.x;
    targetY = home.y;
    start();
  }

  function initialize() {
    const home = homePosition();
    x = targetX = home.x;
    y = targetY = home.y;
    wrapper.classList.add('is-spring-ready');
    wrapper.style.transform = `translate3d(${x}px, ${y}px, 0)`;
  }

  zones.forEach(function (zone) {
    zone.addEventListener('pointerenter', function (event) { beginFollow(zone, event); }, { passive: true });
    zone.addEventListener('pointermove', move, { passive: true });
    zone.addEventListener('pointerleave', returnHome, { passive: true });
  });
  window.addEventListener('resize', function () { if (mode === 'home') returnHome(); }, { passive: true });
  document.addEventListener('visibilitychange', function () { if (!document.hidden && mode === 'home') returnHome(); });
  window.addEventListener('pagehide', function () { if (frame) cancelAnimationFrame(frame); }, { once: true });
  initialize();
})();
