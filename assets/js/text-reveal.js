(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!Element.prototype.animate || !('IntersectionObserver' in window)) return;

  const mobile = window.matchMedia('(max-width: 720px)').matches;
  if (mobile) return;
  const timing = {
    duration: 720,
    easing: 'cubic-bezier(.2,.75,.2,1)',
    fill: 'both',
  };

  const animateElement = (element, delay = 0, title = false) => {
    if (!element || element.dataset.cinematicDone === 'true') return Promise.resolve();
    element.dataset.cinematicReady = 'true';
    const distance = title ? 38 : 22;
    const startFrame = { opacity: 0, transform: `translate3d(0, ${distance}px, 0)` };
    const endFrame = { opacity: 1, transform: 'translate3d(0, 0, 0)' };
    if (!mobile) {
      startFrame.clipPath = 'inset(0 0 100% 0)';
      endFrame.clipPath = 'inset(0 0 0% 0)';
    }

    try {
      const animation = element.animate([startFrame, endFrame], { ...timing, delay });
      return animation.finished.then(() => {
        element.dataset.cinematicDone = 'true';
        delete element.dataset.cinematicReady;
        element.style.opacity = '1';
        element.style.transform = 'none';
        element.style.clipPath = 'none';
        animation.cancel();
      }).catch(() => {
        delete element.dataset.cinematicReady;
      });
    } catch (error) {
      delete element.dataset.cinematicReady;
      return Promise.resolve();
    }
  };

  const animateGroup = (group, elements) => {
    if (!group || group.dataset.cinematicPlayed === 'true') return;
    group.dataset.cinematicPlayed = 'true';
    group.dataset.cinematicGroup = 'true';
    const step = 95;
    elements.filter(Boolean).forEach((element, index) => {
      animateElement(element, index * step, element.matches('.section-title, h2, h3'));
    });
  };

  const hero = document.getElementById('hero');
  if (hero) {
    [
      hero.querySelector('.badge'),
      hero.querySelector('.hero-desc'),
      hero.querySelector('.hero-actions'),
      hero.querySelector('.hero-proof-grid'),
    ].forEach((element, index) => animateElement(element, 40 + index * 70));
  }

  const groups = [];
  document.querySelectorAll('main section:not(#hero) .section-head').forEach((group) => {
    group.dataset.cinematicGroup = 'true';
    groups.push({
      group,
      elements: [group.querySelector('.kicker'), group.querySelector('.section-title'), group.querySelector('.section-copy')],
    });
  });

  const addSpecialGroup = (selector, headingSelector) => {
    const group = document.querySelector(selector);
    if (!group) return;
    group.dataset.cinematicGroup = 'true';
    const heading = group.querySelector(headingSelector);
    const description = heading ? heading.nextElementSibling : null;
    groups.push({ group, elements: [group.querySelector('.kicker'), heading, description] });
  };
  addSpecialGroup('#simulador .roi-panel:first-child', '.section-title');
  addSpecialGroup('#about .hire-card', '.section-title');
  addSpecialGroup('#agenda .agenda-card', 'h3');
  addSpecialGroup('#contact .final-cta', 'h2');

  const groupMap = new Map(groups.map((item) => [item.group, item.elements]));
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      animateGroup(entry.target, groupMap.get(entry.target) || []);
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.2, rootMargin: '0px 0px -7% 0px' });

  groups.forEach(({ group }) => observer.observe(group));
})();
