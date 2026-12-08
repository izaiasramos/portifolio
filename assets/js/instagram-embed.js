/* Posts do Instagram incorporados: o embed.js do Instagram só carrega quando a pessoa clica.
   Perto da tela, apenas aquece a conexão (preconnect), sem baixar script de terceiros. */
(function () {
  'use strict';
  var EMBED_SRC = 'https://www.instagram.com/embed.js';
  var scriptPromise = null;

  function loadEmbedScript() {
    if (scriptPromise) return scriptPromise;
    scriptPromise = new Promise(function (resolve, reject) {
      if (window.instgrm && window.instgrm.Embeds) return resolve();
      var s = document.createElement('script');
      s.async = true;
      s.src = EMBED_SRC;
      s.onload = function () { resolve(); };
      s.onerror = function () { scriptPromise = null; reject(new Error('embed.js indisponível')); };
      document.body.appendChild(s);
    });
    return scriptPromise;
  }

  function track(name, id) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: name,
      event_name: name,
      ig_embed: id,
      landing_page: window.location.pathname.replace(/index\.html$/, '') || '/'
    });
  }

  function activate(root) {
    var frame = root.querySelector('.ig-embed-frame');
    var permalink = root.getAttribute('data-ig-permalink');
    if (!frame || !permalink || frame.classList.contains('is-embedded')) return;
    var id = root.getAttribute('data-ig-embed');
    track('ig_embed_play', id);

    var quote = document.createElement('blockquote');
    quote.className = 'instagram-media';
    quote.setAttribute('data-instgrm-permalink', permalink); // permalink limpo, sem UTM
    quote.setAttribute('data-instgrm-version', '14');
    quote.style.cssText = 'background:#fff;border:0;border-radius:3px;box-shadow:0 0 1px 0 rgba(0,0,0,.5),0 1px 10px 0 rgba(0,0,0,.15);margin:1px auto;max-width:540px;min-width:260px;padding:0;width:calc(100% - 2px)';
    var link = document.createElement('a');
    link.href = permalink;
    link.target = '_blank';
    link.rel = 'noopener';
    link.textContent = 'Carregando o post do Instagram…';
    quote.appendChild(link);

    frame.classList.add('is-embedded');
    frame.replaceChildren(quote);

    loadEmbedScript().then(function () {
      window.instgrm.Embeds.process(frame);
    }).catch(function () {
      frame.classList.remove('is-embedded');
      var note = document.createElement('p');
      note.className = 'ig-embed-fallback';
      var a = document.createElement('a');
      a.href = permalink; a.target = '_blank'; a.rel = 'noopener';
      a.textContent = 'Não foi possível carregar aqui. Abrir no Instagram ↗';
      note.appendChild(a);
      frame.replaceChildren(note);
    });
  }

  function warmUp() {
    if (document.querySelector('link[data-ig-preconnect]')) return;
    ['https://www.instagram.com', 'https://static.cdninstagram.com'].forEach(function (href) {
      var l = document.createElement('link');
      l.rel = 'preconnect';
      l.href = href;
      l.crossOrigin = '';
      l.setAttribute('data-ig-preconnect', '');
      document.head.appendChild(l);
    });
  }

  function init() {
    var items = document.querySelectorAll('[data-ig-embed]');
    if (!items.length) return;
    items.forEach(function (root) {
      var btn = root.querySelector('.ig-embed-play');
      if (btn) btn.addEventListener('click', function () { activate(root); });
    });
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        if (entries.some(function (e) { return e.isIntersecting; })) { warmUp(); io.disconnect(); }
      }, { rootMargin: '400px 0px' });
      items.forEach(function (root) { io.observe(root); });
    }
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
