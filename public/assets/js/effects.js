// Efeitos do tema: modo escuro, manchetes, faixa "Agora", surgimento ao rolar,
// barra de leitura e botão de voltar ao topo.
document.addEventListener('DOMContentLoaded', function () {
  var semMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var root = document.documentElement;

  // ---- Modo escuro ----
  var nav = document.querySelector('.site-header .container');
  if (nav) {
    var tema = document.createElement('button');
    tema.type = 'button';
    tema.className = 'theme-toggle';
    var pintar = function () {
      var escuro = root.getAttribute('data-theme') === 'dark';
      tema.textContent = escuro ? '☀' : '☾';
      tema.setAttribute('aria-label', escuro ? 'Usar tema claro' : 'Usar tema escuro');
    };
    tema.addEventListener('click', function () {
      var novo = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', novo);
      try { localStorage.setItem('tema', novo); } catch (e) {}
      pintar();
    });
    pintar();
    nav.insertBefore(tema, nav.querySelector('.nav-toggle'));
  }

  // ---- Carrossel de manchetes, com pausa ao passar o mouse e arraste no celular ----
  document.querySelectorAll('[data-slider]').forEach(function (slider) {
    var slides = slider.querySelectorAll('.p-slide');
    var dots = slider.querySelectorAll('.p-dots button');
    var atual = 0, timer = null, toqueX = null;
    if (slides.length < 2) return;

    function mostrar(i) {
      atual = (i + slides.length) % slides.length;
      slides.forEach(function (s, n) { s.classList.toggle('active', n === atual); });
      dots.forEach(function (d, n) { d.classList.toggle('active', n === atual); });
    }
    function parar() { clearInterval(timer); }
    function tocar() {
      parar();
      if (!semMovimento) timer = setInterval(function () { mostrar(atual + 1); }, 6000);
    }

    dots.forEach(function (d, n) { d.addEventListener('click', function () { mostrar(n); tocar(); }); });
    slider.addEventListener('mouseenter', parar);
    slider.addEventListener('mouseleave', tocar);
    slider.addEventListener('focusin', parar);
    slider.addEventListener('focusout', tocar);
    slider.addEventListener('touchstart', function (e) { toqueX = e.touches[0].clientX; parar(); }, { passive: true });
    slider.addEventListener('touchend', function (e) {
      var d = e.changedTouches[0].clientX - toqueX;
      if (Math.abs(d) > 40) mostrar(atual + (d < 0 ? 1 : -1));
      tocar();
    });
    tocar();
  });

  // ---- Faixa "Agora": duplica os títulos para rolar sem emenda ----
  var faixa = document.querySelector('.p-ticker-track');
  if (faixa && !semMovimento) {
    Array.prototype.slice.call(faixa.children).forEach(function (a) {
      var copia = a.cloneNode(true);
      copia.setAttribute('aria-hidden', 'true');
      copia.tabIndex = -1;
      faixa.appendChild(copia);
    });
    faixa.style.setProperty('--duration', Math.max(20, faixa.scrollWidth / 120) + 's');
    faixa.classList.add('running');
  }

  // ---- Surgimento ao rolar ----
  var alvos = document.querySelectorAll('[data-reveal], .post-card');
  if ('IntersectionObserver' in window && !semMovimento) {
    var observar = new IntersectionObserver(function (entradas) {
      entradas.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          observar.unobserve(e.target);
        }
      });
    }, { rootMargin: '0px 0px -40px 0px' });
    alvos.forEach(function (el) {
      el.setAttribute('data-reveal', '');
      observar.observe(el);
    });
    root.classList.add('reveal-ready');
  }

  // ---- Barra de leitura (só na matéria) e voltar ao topo ----
  var texto = document.querySelector('.share-bar') && document.querySelector('.prose');
  var barra = null;
  if (texto) {
    barra = document.createElement('div');
    barra.className = 'reading-bar';
    document.body.appendChild(barra);
  }
  var topo = document.createElement('button');
  topo.type = 'button';
  topo.className = 'back-top';
  topo.textContent = '↑';
  topo.setAttribute('aria-label', 'Voltar ao topo');
  topo.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: semMovimento ? 'auto' : 'smooth' });
  });
  document.body.appendChild(topo);

  function aoRolar() {
    topo.classList.toggle('show', window.scrollY > 600);
    if (barra) {
      var r = texto.getBoundingClientRect();
      var total = r.height - window.innerHeight;
      var lido = total > 0 ? -r.top / total : (r.bottom < window.innerHeight ? 1 : 0);
      barra.style.transform = 'scaleX(' + Math.min(1, Math.max(0, lido)) + ')';
    }
  }
  window.addEventListener('scroll', aoRolar, { passive: true });
  aoRolar();
});
