// WhatsApp — mensagens segmentadas por tipo de serviço (Fase 4.7)
(function () {
  const WA_PHONE = '5511998110569';
  const WA_MESSAGES = {
    site: 'Olá! Quero uma landing page ou um site profissional com a Izaias Bessa Dev. Vi que a landing page essencial parte de R$ 450 e quero entender o que está incluído no meu orçamento.',
    sistema: 'Olá Izaias! Preciso de um sistema web sob medida (dashboard, CRM ou painel). Vim pelo portfólio e quero conversar sobre escopo e prazo.',
    automacao: 'Olá Izaias! Tenho interesse em automação ou consultoria técnica (APIs, integrações, GTM). Vim pelo portfólio.',
    geral: 'Olá Izaias! Vim pelo seu portfólio e gostaria de conversar sobre um projeto.',
    faq: 'Olá Izaias! Li o FAQ do portfólio mas ainda tenho uma dúvida sobre meu projeto.',
    agenda: 'Olá Izaias! Gostaria de agendar uma conversa de 30 min sobre meu projeto.',
    blog: 'Olá Izaias! Vim pelo blog do portfólio e quero conversar sobre um projeto.',
    'blog-preco': 'Olá Izaias! Li o artigo sobre preço de site e quero um orçamento para meu negócio.',
    'blog-dev': 'Olá Izaias! Li o artigo sobre escolher desenvolvedor e gostaria de uma conversa.',
    'blog-sp': 'Olá Izaias! Li o artigo sobre preço de site em São Paulo e quero um orçamento.',
    'blog-pronto-medida': 'Olá Izaias! Li o artigo site pronto vs sob medida e quero ajuda para decidir.',
    'blog-sistema-post': 'Olá Izaias! Li o artigo sobre sistema sob medida e quero conversar sobre meu projeto.',
    'blog-gtm': 'Olá Izaias! Li o artigo sobre GTM e quero ajuda com tracking no meu site.',
    'blog-dominio': 'Olá Izaias! Li o guia de domínio e hospedagem e tenho dúvidas.',
    'case-jessica': 'Olá Izaias! Vi o case da Jéssica e quero um site parecido para meu negócio.',
    'case-bruna': 'Olá Izaias! Vi o case da Bruna e quero um site parecido para meu negócio.',
  };

  window.buildWaUrl = function (intent) {
    const text = WA_MESSAGES[intent] || WA_MESSAGES.geral;
    return `https://wa.me/${WA_PHONE}?text=${encodeURIComponent(text)}`;
  };

  window.getWaMessage = function (intent) {
    return WA_MESSAGES[intent] || WA_MESSAGES.geral;
  };

  window.detectWaIntent = function (subject, msg) {
    const t = `${subject} ${msg}`.toLowerCase();
    if (/sistema|crm|dashboard|painel|aplicativo|aplicação/.test(t)) return 'sistema';
    if (/automa|integra|api|gtm|bot|consult|script/.test(t)) return 'automacao';
    if (/site|landing|institucional|p[aá]gina|\blp\b/.test(t)) return 'site';
    return 'geral';
  };

  document.querySelectorAll('a[data-wa-intent]').forEach(function (link) {
    link.href = window.buildWaUrl(link.dataset.waIntent);
  });

  const floatingWa = document.getElementById('floatingWa');
  const floatingToggle = document.getElementById('floatingWaToggle');
  const floatingMenu = document.getElementById('floatingWaMenu');
  const heroCta = document.querySelector('#hero .hero-actions');
  if (floatingWa && floatingWa.classList.contains('is-hidden')) {
    if (heroCta && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        const heroVisible = entries[0].isIntersecting;
        floatingWa.classList.toggle('is-hidden', heroVisible);
        if (heroVisible && floatingMenu) {
          floatingMenu.hidden = true;
          if (floatingToggle) floatingToggle.setAttribute('aria-expanded', 'false');
        }
      }).observe(heroCta);
    } else {
      floatingWa.classList.remove('is-hidden');
    }
  }
  if (floatingToggle && floatingMenu) {
    floatingToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      const open = floatingMenu.hidden;
      floatingMenu.hidden = !open;
      floatingToggle.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', function (e) {
      if (!floatingWa || floatingWa.contains(e.target)) return;
      floatingMenu.hidden = true;
      floatingToggle.setAttribute('aria-expanded', 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape' || floatingMenu.hidden) return;
      floatingMenu.hidden = true;
      floatingToggle.setAttribute('aria-expanded', 'false');
      floatingToggle.focus();
    });
  }
})();

// Scroll reveal
const revealElements = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add('visible');
      observer.unobserve(e.target);
    });
  }, { threshold: 0.1 });
  revealElements.forEach(el => observer.observe(el));
} else {
  revealElements.forEach(el => el.classList.add('visible'));
}

// Scroll progress + nav state + scroll-to-top (single rAF loop)
(function () {
  const scrollProgress = document.getElementById('scrollProgress');
  const scrollTopBtn = document.getElementById('scrollTop');
  const nav = document.querySelector('nav');
  let ticking = false;

  function onScroll() {
    const scrollY = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    if (scrollProgress && docHeight > 0) {
      scrollProgress.style.transform = `scaleX(${scrollY / docHeight})`;
    }
    if (nav) nav.classList.toggle('nav-scrolled', scrollY > 60);
    if (scrollTopBtn) scrollTopBtn.classList.toggle('visible', scrollY > 400);
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      requestAnimationFrame(onScroll);
      ticking = true;
    }
  }, { passive: true });
  onScroll();

  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
})();

// Contador animado — stats e proof bar (1x ao entrar na viewport)
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  function animateCount(el) {
    const target = parseFloat(el.dataset.value);
    const suffix = el.dataset.suffix || '';
    const prefix = el.dataset.prefix || '';
    if (Number.isNaN(target)) return;
    const duration = 1200;
    const start = performance.now();
    function step(now) {
      const t = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - t, 3);
      el.textContent = prefix + Math.round(target * eased) + suffix;
      if (t < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  const countObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      animateCount(e.target);
      countObserver.unobserve(e.target);
    });
  }, { threshold: 0.5 });

  document.querySelectorAll('.count-up').forEach(el => countObserver.observe(el));
})();

// Spotlight nos cards — só desktop com mouse fino
(function () {
  if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const cards = document.querySelectorAll(
    '.project-card, #projects .case-card, .service-card, .testimonial-card, .trust-client-card, .stat-card, .trust-li-card'
  );
  if (!cards.length) return;

  cards.forEach(function (card) { card.classList.add('card-spotlight'); });

  let active = null;
  let activeRect = null;
  let raf = null;

  function paint(event) {
    raf = null;
    if (!active || !activeRect) return;
    active.style.setProperty('--spot-x', (event.clientX - activeRect.left) + 'px');
    active.style.setProperty('--spot-y', (event.clientY - activeRect.top) + 'px');
    if (active.matches('#projects .case-card')) {
      const normalizedX = (event.clientX - activeRect.left) / activeRect.width - 0.5;
      const normalizedY = (event.clientY - activeRect.top) / activeRect.height - 0.5;
      active.style.setProperty('--tilt-x', `${(-normalizedY * 5).toFixed(2)}deg`);
      active.style.setProperty('--tilt-y', `${(normalizedX * 5).toFixed(2)}deg`);
    }
  }

  function onPointerMove(event) {
    if (raf) cancelAnimationFrame(raf);
    raf = requestAnimationFrame(function () { paint(event); });
  }

  cards.forEach(function (card) {
    card.addEventListener('pointerenter', function () {
      active = card;
      activeRect = card.getBoundingClientRect();
      if (card.matches('#projects .case-card')) card.classList.add('is-tilting');
      card.addEventListener('pointermove', onPointerMove, { passive: true });
    });
    card.addEventListener('pointerleave', function () {
      card.removeEventListener('pointermove', onPointerMove);
      if (card.matches('#projects .case-card')) {
        card.classList.remove('is-tilting');
        card.style.removeProperty('--tilt-x');
        card.style.removeProperty('--tilt-y');
      }
      if (raf) cancelAnimationFrame(raf);
      raf = null;
      if (active === card) {
        active = null;
        activeRect = null;
      }
    });
  });
})();

// Lazy play/pause de vídeos — toca somente o vídeo mais visível e pausa em aba oculta
const projectVideos = Array.from(document.querySelectorAll('.project-video'));
const visibleVideos = new Map();

function syncProjectVideos() {
  if (document.hidden || navigator.connection?.saveData) {
    projectVideos.forEach(video => video.pause());
    return;
  }
  let selected = null;
  let bestRatio = 0;
  visibleVideos.forEach((ratio, video) => {
    if (ratio > bestRatio) {
      selected = video;
      bestRatio = ratio;
    }
  });
  projectVideos.forEach(video => {
    if (video === selected) video.play().catch(() => {});
    else video.pause();
  });
}

if (projectVideos.length && 'IntersectionObserver' in window) {
  const videoObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) visibleVideos.set(entry.target, entry.intersectionRatio);
      else visibleVideos.delete(entry.target);
    });
    syncProjectVideos();
  }, { threshold: [0, 0.25, 0.5, 0.75] });
  projectVideos.forEach(video => videoObserver.observe(video));
  document.addEventListener('visibilitychange', syncProjectVideos);
}

// Mobile menu
const hamburger = document.getElementById('navHamburger');
const mobileNav = document.getElementById('mobileNav');
if (hamburger && mobileNav) {
  function setMobileNavOpen(isOpen, restoreFocus = false) {
    mobileNav.classList.toggle('open', isOpen);
    hamburger.classList.toggle('open', isOpen);
    hamburger.setAttribute('aria-expanded', String(isOpen));
    hamburger.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');
    if (isOpen) {
      mobileNav.removeAttribute('aria-hidden');
      mobileNav.removeAttribute('inert');
      const firstLink = mobileNav.querySelector('a');
      if (firstLink) window.requestAnimationFrame(() => firstLink.focus());
    } else {
      mobileNav.setAttribute('aria-hidden', 'true');
      mobileNav.setAttribute('inert', '');
      if (restoreFocus) hamburger.focus();
    }
  }

  hamburger.addEventListener('click', function () {
    setMobileNavOpen(!mobileNav.classList.contains('open'));
  });
  document.querySelectorAll('.mobile-nav-link, .mobile-nav-cta').forEach(link => {
    link.addEventListener('click', function () {
      setMobileNavOpen(false);
    });
  });
  document.addEventListener('click', function (e) {
    if (!mobileNav.contains(e.target) && !hamburger.contains(e.target)) {
      setMobileNavOpen(false);
    }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape' || !mobileNav.classList.contains('open')) return;
    setMobileNavOpen(false, true);
  });
}

// Active nav link
const sections = document.querySelectorAll('section[id]');
const navAnchors = document.querySelectorAll('.nav-links a[href^="#"]');
if (sections.length && navAnchors.length && 'IntersectionObserver' in window) {
  const navObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        navAnchors.forEach(a => a.classList.remove('active'));
        const active = document.querySelector(`.nav-links a[href="#${e.target.id}"]`);
        if (active) active.classList.add('active');
      }
    });
  }, { rootMargin: '-40% 0px -55% 0px' });
  sections.forEach(s => navObserver.observe(s));
}

// Form — persiste via Vercel API, dispara eventos GTM, abre WhatsApp no clique (evita bloqueio de pop-up)
document.querySelectorAll('.contact-form').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const name     = form.querySelector('[name="name"]')?.value.trim() || '';
    const email    = form.querySelector('[name="email"]')?.value.trim() || '';
    let subject    = form.querySelector('[name="subject"]')?.value.trim() || '';
    const msg      = form.querySelector('[name="message"]')?.value.trim() || '';
    const honeypot = form.querySelector('[name="website"]')?.value || '';
    const status   = form.querySelector('.form-status');
    const btn      = form.querySelector('button[type="submit"]');
    const section  = form.dataset.section || 'contato';
    const buttonId = btn?.dataset.button || 'Submit Formulario';

    const projectType = form.querySelector('[name="project-type"]:checked')?.value;
    const typeLabels = {
      site: 'Site profissional',
      sistema: 'Sistema sob medida',
      automacao: 'Automação e consultoria',
    };
    if (!subject && projectType) subject = typeLabels[projectType] || projectType;

    const intent = projectType || (typeof detectWaIntent === 'function' ? detectWaIntent(subject, msg) : 'geral');
    const opener = typeof getWaMessage === 'function' ? getWaMessage(intent) : 'Olá Izaias! Vim pelo seu portfólio.';
    const text = `${opener}\n\nNome: ${name}\nEmail: ${email}\nAssunto: ${subject}\n\n${msg}`;
    const waUrl = `https://wa.me/5511998110569?text=${encodeURIComponent(text)}`;

    btn.disabled = true;
    const feedback = status.closest('[data-form-feedback]');
    if (feedback) feedback.classList.remove('is-success');
    status.textContent = 'Enviando...';
    status.style.color = 'var(--muted)';

    // Abrir no mesmo tick do clique — pop-up blockers permitem isso
    const waWin = window.open(waUrl, '_blank', 'noopener,noreferrer');

    if (waWin) {
      status.textContent = 'WhatsApp aberto em nova aba. Salvando seu contato...';
    } else {
      status.textContent = '';
      status.appendChild(document.createTextNode('Preparando seu contato. '));
      const fallback = document.createElement('a');
      fallback.href = waUrl;
      fallback.target = '_blank';
      fallback.rel = 'noopener noreferrer';
      fallback.className = 'form-status-link';
      fallback.textContent = 'Clique aqui para abrir o WhatsApp';
      status.appendChild(fallback);
    }
    status.style.color = 'var(--muted)';

    fetch('https://portifolio-api-iota.vercel.app/api/contact', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name, email, subject, message: msg, honeypot }),
    }).then(function (response) {
      if (!response.ok) throw new Error('Falha ao salvar contato');

      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'contact_form_submitted_to_whatsapp',
        event_name: 'contact_form_submitted_to_whatsapp',
        'data-section': section,
        'data-button': buttonId,
        landing_page: window.location.pathname || '/',
        wa_intent: intent
      });

      if (waWin) {
        status.textContent = '✓ Contato salvo! WhatsApp aberto em nova aba.';
      } else {
        status.textContent = '';
        status.appendChild(document.createTextNode('✓ Contato salvo! '));
        const fallback = document.createElement('a');
        fallback.href = waUrl;
        fallback.target = '_blank';
        fallback.rel = 'noopener noreferrer';
        fallback.className = 'form-status-link';
        fallback.textContent = 'Abrir o WhatsApp';
        status.appendChild(fallback);
      }
      status.style.color = '#5eead4';
      if (feedback) {
        feedback.classList.remove('is-success');
        void feedback.offsetWidth;
        feedback.classList.add('is-success');
      }
    }).catch(function () {
      status.textContent = '';
      status.appendChild(document.createTextNode(
        waWin
          ? 'WhatsApp aberto, mas não consegui salvar seu contato. '
          : 'Não consegui salvar seu contato. '
      ));
      if (!waWin) {
        const fallback = document.createElement('a');
        fallback.href = waUrl;
        fallback.target = '_blank';
        fallback.rel = 'noopener noreferrer';
        fallback.className = 'form-status-link';
        fallback.textContent = 'Abrir o WhatsApp mesmo assim';
        status.appendChild(fallback);
      }
      status.style.color = '#fbbf24';
    }).finally(function () {
      btn.disabled = false;
    });
  });
});

// Hero conversion panel — sempre aberto no desktop
const heroConversionDetails = document.querySelector('.hero-conversion-details');
if (heroConversionDetails) {
  const desktopMq = window.matchMedia('(min-width: 961px)');
  const syncHeroPanel = function () {
    heroConversionDetails.open = desktopMq.matches;
  };
  syncHeroPanel();
  desktopMq.addEventListener('change', syncHeroPanel);
}

// Tracking de cliques via dataLayer (mesmo padrão do datalayer-clicks.js da LP da Jéssica)
(function () {
  const landingPage = window.location.pathname.replace(/index\.html$/, '') || '/';
  window.dataLayer = window.dataLayer || [];

  function isWhatsAppLink(href) {
    return /wa\.me|api\.whatsapp\.com|whatsapp\.com/i.test(href || '');
  }

  document.addEventListener('click', function (event) {
    const el = event.target.closest('a[data-section][data-button], button[data-section][data-button]');
    if (!el) return;

    const dataSection = el.getAttribute('data-section');
    const dataButton  = el.getAttribute('data-button');
    if (!dataSection || !dataButton) return;

    const href = el.getAttribute('href');
    const eventName = isWhatsAppLink(href) ? 'cta_whatsapp_clicked' : 'interaction';
    const waIntent = el.getAttribute('data-wa-intent');

    window.dataLayer.push({
      event: eventName,
      event_name: eventName,
      'data-section': dataSection,
      'data-button': dataButton,
      element_type: el.tagName.toLowerCase(),
      landing_page: landingPage,
      ...(waIntent ? { wa_intent: waIntent } : {})
    });
  }, true);
})();

// Lead magnet form (blog posts)
document.querySelectorAll('.lead-magnet-form').forEach(form => {
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    const name = this.querySelector('input[name="name"]').value.trim();
    const email = this.querySelector('input[name="email"]').value.trim();
    const whatsapp = this.querySelector('input[name="whatsapp"]')?.value.trim() || '';
    const honeypot = this.querySelector('input[name="website"]').value;
    const pdfType = this.dataset.pdfType;
    const sourcePage = window.location.href;
    const status = this.parentElement.querySelector('.lead-magnet-status');
    const btn = this.querySelector('button[type="submit"]');

    btn.disabled = true;
    status.textContent = 'Gerando PDF...';
    status.style.color = 'var(--muted)';

    try {
      const res = await fetch('https://portifolio-api-iota.vercel.app/api/lead-magnet', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, email, whatsapp, honeypot, pdfType, sourcePage }),
      });

      if (!res.ok) throw new Error();

      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'blog_pdf_form_submitted_success',
        event_name: 'blog_pdf_form_submitted_success',
        'data-section': btn.dataset.section,
        'data-button': btn.dataset.button,
        pdf_type: pdfType,
        landing_page: sourcePage
      });

      status.textContent = '✓ PDF enviado! Confira seu e-mail (inclusive spam/promoções).';
      status.style.color = '#5eead4';
      this.reset();
    } catch {
      status.textContent = '✗ Erro ao enviar. Tente novamente ou me chame no WhatsApp.';
      status.style.color = '#f87171';
    } finally {
      btn.disabled = false;
    }
  });
});

// Newsletter form (blog index)
const newsletterForm = document.querySelector('.newsletter-form');
if (newsletterForm) {
  newsletterForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value.trim();
    const honeypot = this.querySelector('input[name="website"]').value;
    const status = this.parentElement.querySelector('.newsletter-status');
    const btn = this.querySelector('button[type="submit"]');

    btn.disabled = true;
    status.textContent = 'Processando...';
    status.style.color = 'var(--muted)';

    try {
      await fetch('https://portifolio-api-iota.vercel.app/api/lead-magnet', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email,
          honeypot,
          pdfType: 'newsletter',
          sourcePage: window.location.href
        }),
      });

      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'blog_index_newsletter_form_submitted',
        event_name: 'blog_index_newsletter_form_submitted',
        'data-section': 'blog-index-newsletter',
        'data-button': 'Assinar Newsletter',
        landing_page: window.location.href
      });

      status.textContent = '✓ Inscrito! Confira seu e-mail.';
      status.style.color = '#5eead4';
      this.reset();
    } catch {
      status.textContent = '✗ Erro. Tente novamente.';
      status.style.color = '#f87171';
    } finally {
      btn.disabled = false;
    }
  });
}

// Trust block — preview do GitHub via API pública (só quando visível)
const trustGithubPreview = document.getElementById('trustGithubPreview');
if (trustGithubPreview) {
  function loadGithubPreview() {
    fetch('https://api.github.com/users/izaiasramos')
      .then(res => res.ok ? res.json() : Promise.reject())
      .then(data => {
        const avatarSrc = data.avatar_url.includes('?')
          ? `${data.avatar_url}&s=96`
          : `${data.avatar_url}?s=96`;
        trustGithubPreview.innerHTML =
          `<img src="${avatarSrc}" alt="Avatar de Izaias Ramos no GitHub" width="48" height="48" loading="lazy" decoding="async">` +
          `<div class="trust-github-info">` +
          `<span class="trust-github-login">@${data.login}</span>` +
          `<span class="trust-github-stat">${data.public_repos} repositórios públicos</span>` +
          `</div>`;
        trustGithubPreview.removeAttribute('aria-hidden');
      })
      .catch(() => {
        trustGithubPreview.innerHTML =
          '<span class="trust-github-fallback">@izaiasramos — ver perfil no GitHub</span>';
      });
  }
  const githubObserver = new IntersectionObserver((entries) => {
    if (entries.some(e => e.isIntersecting)) {
      githubObserver.disconnect();
      loadGithubPreview();
    }
  }, { rootMargin: '200px' });
  githubObserver.observe(trustGithubPreview);
}
