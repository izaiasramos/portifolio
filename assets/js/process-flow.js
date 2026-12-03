(function () {
  'use strict';
  const section = document.getElementById('processo');
  const flow = section?.querySelector('[data-tech-flow]');
  if (!section || !flow) return;
  const progressPath = flow.querySelector('.process-journey-progress');
  const pulse = flow.querySelector('.process-journey-pulse');
  const nodes = Array.from(flow.querySelectorAll('.process-journey-node'));
  const items = Array.from(flow.querySelectorAll('.process-journey-list li'));
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let frame = 0;
  let activeIndex = -1;

  flow.classList.add('is-scroll-story');
  if (reducedMotion.matches) {
    flow.classList.add('is-story-complete');
    return;
  }

  function render() {
    frame = 0;
    const rect = section.getBoundingClientRect();
    const viewport = window.innerHeight;
    const start = viewport * .78;
    const distance = Math.max(viewport * .72, rect.height + viewport * .2);
    const progress = Math.max(0, Math.min(1, (start - rect.top) / distance));
    flow.style.setProperty('--story-progress', progress.toFixed(4));
    if (progressPath) progressPath.style.strokeDashoffset = String(1 - progress);
    if (pulse) pulse.style.opacity = progress > .02 && progress < .99 ? '1' : '0';
    const nextIndex = Math.min(items.length - 1, Math.floor(progress * items.length));
    if (nextIndex !== activeIndex) {
      activeIndex = nextIndex;
      nodes.forEach((node, index) => node.classList.toggle('is-current', index === activeIndex));
      items.forEach((item, index) => item.classList.toggle('is-current', index === activeIndex));
    }
    flow.classList.toggle('is-story-complete', progress >= .98);
  }

  function requestRender() { if (!frame) frame = requestAnimationFrame(render); }
  window.addEventListener('scroll', requestRender, { passive: true });
  window.addEventListener('resize', requestRender, { passive: true });
  document.addEventListener('visibilitychange', function () { if (!document.hidden) requestRender(); });
  requestRender();
  window.addEventListener('pagehide', function () { if (frame) cancelAnimationFrame(frame); }, { once: true });
})();
