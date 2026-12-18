/**
 * Blog post index: a terminal-style table of contents built from the post's H2s.
 *
 * States: closed (small tab, the default), open (docked beside the column on
 * wide screens, floating bottom-left otherwise), min (title bar only) and max
 * (centered over the article). Phones open straight into max.
 */
(function () {
  var cfg = window.kodusToc || {};
  var body = document.querySelector('.entry-body');
  if (!body) return;
  var hs = Array.prototype.slice.call(body.querySelectorAll('h2'));
  if (hs.length < (cfg.minHeadings || 4)) return;

  var L = cfg.lang === 'pt'
    ? { nav: 'Índice do artigo', title: 'indice', cmd: 'ls ./secoes', sum: 'resumir --com', ask: 'Resuma este artigo: ', askLabel: 'Resumir com', close: 'Fechar índice', open: 'Abrir índice', tab: 'índice', min: 'Minimizar', max: 'Expandir', res: 'Restaurar' }
    : { nav: 'Article index', title: 'index', cmd: 'ls ./sections', sum: 'summarize --with', ask: 'Summarize this article: ', askLabel: 'Summarize with', close: 'Close index', open: 'Open index', tab: 'index', min: 'Minimize', max: 'Expand', res: 'Restore' };

  var pad = function (n) { return String(n).padStart(2, '0'); };
  var esc = function (s) {
    return s.replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; });
  };
  var slug = function (t) {
    return t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  };
  // IDs normally come from PHP (kodus_toc_heading_ids); this covers anything it missed.
  hs.forEach(function (h, i) { if (!h.id) h.id = slug(h.textContent) || 'section-' + (i + 1); });

  var store = {
    get: function () { try { return localStorage.getItem('kodus-toc-state'); } catch (e) { return null; } },
    set: function (v) { try { localStorage.setItem('kodus-toc-state', v); } catch (e) {} },
    del: function () { try { localStorage.removeItem('kodus-toc-state'); } catch (e) {} }
  };

  var items = hs.map(function (h, i) {
    return '<li><a href="#' + h.id + '" data-i="' + i + '"><span class="kt__n">' + pad(i + 1) + '</span><span>' + esc(h.textContent.trim()) + '</span></a></li>';
  }).join('');

  var canon = (document.querySelector('link[rel=canonical]') || {}).href || location.href.split('#')[0];
  var q = encodeURIComponent(L.ask + canon);
  var img = cfg.img || '';
  var ais = [
    ['chatgpt', 'ChatGPT', 'https://chatgpt.com/?q=' + q, img + 'chatgpt.png'],
    ['claude', 'Claude', 'https://claude.ai/new?q=' + q, img + 'claude.svg'],
    ['perplexity', 'Perplexity', 'https://www.perplexity.ai/search?q=' + q, img + 'perplexity.svg']
  ].map(function (a) {
    return '<a class="kt__ai" href="' + a[2] + '" target="_blank" rel="noopener nofollow" data-ai="' + a[0] + '" title="' + a[1] + '" aria-label="' + L.askLabel + ' ' + a[1] + '">' +
      '<i style="--ic:url(\'' + a[3] + '\')"></i></a>';
  }).join('');

  document.body.insertAdjacentHTML('beforeend',
    '<nav class="kt is-closed" aria-label="' + L.nav + '">' +
      '<div class="kt__bar">' +
        '<span class="kt__dots" aria-hidden="true"><i></i><i></i><i></i></span>' +
        '<span class="kt__name">~/' + L.title + '</span>' +
        '<button class="kt__btn" data-act="min" type="button">–</button>' +
        '<button class="kt__btn" data-act="max" type="button">□</button>' +
        '<button class="kt__btn" data-act="close" type="button" aria-label="' + L.close + '" title="' + L.close + '">×</button>' +
      '</div>' +
      '<div class="kt__body"><p class="kt__cmd"><b>$</b> ' + L.cmd + '</p><ol>' + items + '</ol></div>' +
      '<div class="kt__sum"><p class="kt__cmd"><b>$</b> ' + L.sum + '</p><div class="kt__ais">' + ais + '</div></div>' +
      '<div class="kt__foot"><span class="kt__pos">01/' + pad(hs.length) + '</span><span class="kt__track"><span class="kt__fill"></span></span><span class="kt__pct">0%</span></div>' +
    '</nav>' +
    '<div class="kt-scrim"></div>' +
    '<button class="kt-tab" type="button" aria-label="' + L.open + '" title="' + L.open + '"><b>&gt;_</b> ' + L.tab + ' <span class="kt-tab__pos"></span></button>'
  );

  var kt = document.querySelector('.kt');
  var scrim = document.querySelector('.kt-scrim');
  var tab = document.querySelector('.kt-tab');
  var tabPos = tab.querySelector('.kt-tab__pos');
  var name = kt.querySelector('.kt__name');
  var list = kt.querySelector('.kt__body');
  var links = Array.prototype.slice.call(kt.querySelectorAll('ol a'));
  var fill = kt.querySelector('.kt__fill');
  var pct = kt.querySelector('.kt__pct');
  var pos = kt.querySelector('.kt__pos');
  var bMin = kt.querySelector('[data-act=min]');
  var bMax = kt.querySelector('[data-act=max]');

  var narrow = function () { return innerWidth < 1280; };
  var mobile = function () { return innerWidth < 768; };
  // Where the window goes when it is not expanded: closed unless the reader opened it.
  var rest = function () {
    var v = store.get();
    if (!v || v === 'closed') return 'closed';
    return narrow() ? 'min' : v;
  };

  var state = rest();
  var active = -1;

  function label(b, t) { b.title = t; b.setAttribute('aria-label', t); }

  function apply() {
    kt.classList.toggle('is-min', state === 'min');
    kt.classList.toggle('is-max', state === 'max');
    kt.classList.toggle('is-closed', state === 'closed');
    scrim.classList.toggle('is-on', state === 'max');
    bMin.textContent = state === 'min' ? '+' : '–';
    label(bMin, state === 'min' ? L.res : L.min);
    bMax.textContent = state === 'max' ? '❐' : '□';
    label(bMax, state === 'max' ? L.res : L.max);
    onScroll();
  }

  function set(s) {
    state = s;
    if (s === 'closed' || (s !== 'max' && !narrow())) store.set(s);
    else if (store.get() === 'closed') store.del();
    apply();
  }

  function leave() { state = rest(); apply(); }

  function onScroll() {
    var br = body.getBoundingClientRect();
    var inArticle = br.bottom > 200;
    kt.classList.toggle('is-on', state === 'max' || inArticle);
    tab.classList.toggle('is-on', state === 'closed' && inArticle);

    var cur = 0;
    hs.forEach(function (h, i) { if (h.getBoundingClientRect().top < innerHeight * 0.35) cur = i; });
    var p = Math.min(1, Math.max(0, -br.top / Math.max(1, br.height - innerHeight)));
    fill.style.width = (p * 100).toFixed(1) + '%';
    pct.textContent = Math.round(p * 100) + '%';

    if (cur === active) return;
    active = cur;
    links.forEach(function (a, i) {
      a.classList.toggle('is-active', i === cur);
      a.classList.toggle('is-done', i < cur);
    });
    pos.textContent = pad(cur + 1) + '/' + pad(hs.length);
    tabPos.textContent = pos.textContent;
    name.innerHTML = '<span class="kt__path">~/' + L.title + '</span><span class="kt__sec"><b>&gt;</b> ' + esc(hs[cur].textContent.trim()) + '</span>';
    var al = links[cur];
    if (al.offsetTop < list.scrollTop || al.offsetTop > list.scrollTop + list.clientHeight - 30) {
      list.scrollTop = al.offsetTop - 40;
    }
  }

  kt.querySelector('[data-act=close]').addEventListener('click', function () { set('closed'); });
  tab.addEventListener('click', function () { set(mobile() ? 'max' : 'open'); });
  bMin.addEventListener('click', function () { set(state === 'min' ? 'open' : 'min'); });
  bMax.addEventListener('click', function () { if (state === 'max') leave(); else set('max'); });
  kt.querySelector('.kt__bar').addEventListener('dblclick', function (e) {
    if (!e.target.closest('button')) bMax.click();
  });
  scrim.addEventListener('click', leave);
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && state === 'max') leave(); });
  // On narrow screens the open window covers the text, so a click outside puts it away.
  document.addEventListener('click', function (e) {
    if (state === 'open' && narrow() && !kt.contains(e.target) && !tab.contains(e.target)) leave();
  }, true);

  links.forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
      e.preventDefault();
      var h = hs[+a.getAttribute('data-i')];
      if (state === 'max' || narrow()) leave();
      h.scrollIntoView({ behavior: 'smooth', block: 'start' });
      history.replaceState(null, '', location.href.split('#')[0] + '#' + h.id);
    });
  });

  addEventListener('scroll', onScroll, { passive: true, capture: true });
  addEventListener('resize', onScroll);
  apply();
})();
