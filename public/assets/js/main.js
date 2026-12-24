document.addEventListener('DOMContentLoaded', function () {
  // ---- Menu mobile ----
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.main-nav');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      nav.classList.toggle('open');
      var expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
    });
  }

  // ---- Header com efeito ao rolar a página ----
  var header = document.querySelector('.site-header');
  var topBar = document.querySelector('#site-top-bar');
  if (header) {
    var onScroll = function () {
      var scrolled = window.scrollY > 12;
      header.classList.toggle('scrolled', scrolled);
      if (topBar) {
        topBar.classList.toggle('top-bar-hidden', scrolled);
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ---- Botão de expandir a lista de categorias (blog/categoria) ----
  var catToggle = document.getElementById('category-filters-toggle');
  if (catToggle) {
    catToggle.addEventListener('click', function () {
      var wrap = document.getElementById('category-filters');
      var expanded = wrap.classList.toggle('expanded');
      catToggle.setAttribute('aria-expanded', String(expanded));
      catToggle.style.display = expanded ? 'none' : '';
    });
  }

  document.querySelectorAll('.mini-carousel').forEach(function (carousel) {
    var images = carousel.querySelectorAll('.mini-carousel-track img');
    var dotsWrap = carousel.querySelector('.mini-carousel-dots');
    if (!images.length || !dotsWrap) return;

    var current = 0;
    images.forEach(function (img, i) {
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.setAttribute('aria-label', 'Ver imagem ' + (i + 1));
      if (i === 0) dot.classList.add('active');
      dot.addEventListener('click', function () { show(i); });
      dotsWrap.appendChild(dot);
    });

    function show(index) {
      images.forEach(function (img, i) { img.classList.toggle('active', i === index); });
      dotsWrap.querySelectorAll('button').forEach(function (d, i) { d.classList.toggle('active', i === index); });
      current = index;
    }

    setInterval(function () {
      show((current + 1) % images.length);
    }, 4500);
  });

  // ---- Banner de cookies (LGPD) ----
  var COOKIE_NAME = 'bighaus_cookie_consent';

  function getCookie(name) {
    var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
    return match ? decodeURIComponent(match[2]) : null;
  }

  function setCookie(name, value, days) {
    var expires = new Date();
    expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
    document.cookie = name + '=' + encodeURIComponent(value) + ';expires=' + expires.toUTCString() + ';path=/;SameSite=Lax';
  }

  var banner = document.getElementById('cookie-banner');
  if (banner) {
    if (!getCookie(COOKIE_NAME)) {
      banner.classList.add('visible');
    }

    banner.querySelectorAll('.cookie-tab').forEach(function (tab) {
      tab.addEventListener('click', function () {
        banner.querySelectorAll('.cookie-tab').forEach(function (t) { t.classList.remove('active'); });
        banner.querySelectorAll('.cookie-panel').forEach(function (p) { p.classList.remove('active'); });
        tab.classList.add('active');
        banner.querySelector('[data-panel="' + tab.dataset.tab + '"]').classList.add('active');
      });
    });

    function closeBanner() { banner.classList.remove('visible'); }

    var denyBtn = document.getElementById('cookie-deny');
    var acceptBtn = document.getElementById('cookie-accept');
    var customizeBtn = document.getElementById('cookie-customize');

    if (denyBtn) denyBtn.addEventListener('click', function () {
      setCookie(COOKIE_NAME, 'denied', 180);
      closeBanner();
    });

    if (acceptBtn) acceptBtn.addEventListener('click', function () {
      setCookie(COOKIE_NAME, 'accepted-all', 180);
      closeBanner();
    });

    if (customizeBtn) customizeBtn.addEventListener('click', function () {
      var performance = document.getElementById('cookie-cat-performance');
      var marketing = document.getElementById('cookie-cat-marketing');
      var prefs = {
        performance: performance ? performance.checked : false,
        marketing: marketing ? marketing.checked : false,
      };
      setCookie(COOKIE_NAME, JSON.stringify(prefs), 180);
      closeBanner();
    });
  }

  // ---- Carrossel de banners da home ----
  var bannerCarousel = document.getElementById('banner-carousel');
  if (bannerCarousel) {
    var slides = bannerCarousel.querySelectorAll('.banner-slide');
    var dots = bannerCarousel.querySelectorAll('.banner-dots button');
    var current = 0;

    function showSlide(index) {
      slides.forEach(function (s, i) { s.classList.toggle('active', i === index); });
      dots.forEach(function (d, i) { d.classList.toggle('active', i === index); });
      current = index;
    }

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { showSlide(i); });
    });

    if (slides.length > 1) {
      setInterval(function () {
        showSlide((current + 1) % slides.length);
      }, 6000);
    }
  }

  // ---- Modal de detalhes do fornecedor ----
  document.querySelectorAll('.supplier-card').forEach(function (card) {
    card.addEventListener('click', function () {
      var modal = document.getElementById('supplier-modal-' + card.getAttribute('data-supplier-id'));
      if (modal) modal.classList.add('open');
    });
  });
  document.querySelectorAll('.supplier-modal-backdrop').forEach(function (backdrop) {
    backdrop.addEventListener('click', function (e) {
      if (e.target === backdrop) backdrop.classList.remove('open');
    });
    var closeBtn = backdrop.querySelector('.supplier-modal-close');
    if (closeBtn) {
      closeBtn.addEventListener('click', function () { backdrop.classList.remove('open'); });
    }
  });

  // ---- Janela de busca (ícone de lupa) ----
  var searchToggle = document.getElementById('search-toggle');
  var searchModal = document.getElementById('search-modal');
  var searchClose = document.getElementById('search-close');
  var searchInput = document.getElementById('search-modal-input');

  if (searchToggle && searchModal) {
    searchToggle.addEventListener('click', function () {
      searchModal.classList.add('open');
      setTimeout(function () { if (searchInput) searchInput.focus(); }, 50);
    });
    if (searchClose) {
      searchClose.addEventListener('click', function () { searchModal.classList.remove('open'); });
    }
    searchModal.addEventListener('click', function (e) {
      if (e.target === searchModal) searchModal.classList.remove('open');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') searchModal.classList.remove('open');
    });
  }

  // ---- Lightbox simples para a galeria de fotos do post ----
  var gallery = document.getElementById('post-gallery');
  if (gallery) {
    var images = Array.prototype.slice.call(gallery.querySelectorAll('img'));

    function openLightbox(index) {
      var backdrop = document.createElement('div');
      backdrop.className = 'lightbox-backdrop';
      backdrop.innerHTML =
        '<button type="button" class="lightbox-close" aria-label="Fechar">&times;</button>' +
        '<button type="button" class="lightbox-nav lightbox-prev" aria-label="Anterior">‹</button>' +
        '<img src="' + images[index].src + '" alt="">' +
        '<button type="button" class="lightbox-nav lightbox-next" aria-label="Próxima">›</button>';
      document.body.appendChild(backdrop);

      var imgEl = backdrop.querySelector('img');

      function show(i) {
        index = (i + images.length) % images.length;
        imgEl.src = images[index].src;
      }

      backdrop.querySelector('.lightbox-close').addEventListener('click', function () { backdrop.remove(); });
      backdrop.addEventListener('click', function (e) { if (e.target === backdrop) backdrop.remove(); });
      backdrop.querySelector('.lightbox-prev').addEventListener('click', function () { show(index - 1); });
      backdrop.querySelector('.lightbox-next').addEventListener('click', function () { show(index + 1); });
    }

    images.forEach(function (img, i) {
      img.addEventListener('click', function () { openLightbox(i); });
    });
  }

  // ---- Botão "copiar link" da barra de compartilhar ----
  var copyBtn = document.getElementById('share-copy-link');
  if (copyBtn) {
    copyBtn.addEventListener('click', function () {
      var bar = copyBtn.closest('.share-bar');
      var url = bar ? bar.getAttribute('data-share-url') : window.location.href;
      var originalHtml = copyBtn.innerHTML;

      function markCopied() {
        copyBtn.classList.add('copied');
        copyBtn.innerHTML = 'Link copiado!';
        setTimeout(function () {
          copyBtn.classList.remove('copied');
          copyBtn.innerHTML = originalHtml;
        }, 1800);
      }

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(markCopied).catch(function () {
          window.prompt('Copie o link:', url);
        });
      } else {
        window.prompt('Copie o link:', url);
      }
    });
  }
});
