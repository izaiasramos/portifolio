(function () {
  const flow = document.querySelector('[data-tech-flow]');
  if (!flow) return;

  // Sem JavaScript de animação, o conteúdo continua visível; apenas o movimento é opcional.
  flow.classList.add('is-static');

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
    return;
  }

  const observer = new IntersectionObserver((entries, currentObserver) => {
    const entry = entries[0];
    if (!entry.isIntersecting) return;
    flow.classList.remove('is-static');
    flow.classList.add('is-active');
    currentObserver.unobserve(flow);
  }, { threshold: 0.32, rootMargin: '0px 0px -8% 0px' });

  observer.observe(flow);
})();
