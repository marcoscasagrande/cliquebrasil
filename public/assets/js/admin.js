document.addEventListener('DOMContentLoaded', function () {
  // Inicializa editores de texto rico (Quill) em qualquer textarea com data-rich-editor
  document.querySelectorAll('[data-rich-editor]').forEach(function (textarea) {
    var wrap = document.createElement('div');
    wrap.className = 'editor-wrap';
    var editorDiv = document.createElement('div');
    textarea.style.display = 'none';
    textarea.parentNode.insertBefore(wrap, textarea);
    wrap.appendChild(editorDiv);
    wrap.appendChild(textarea);

    var quill = new Quill(editorDiv, {
      theme: 'snow',
      placeholder: textarea.getAttribute('placeholder') || '',
      modules: {
        toolbar: [
          [{ header: [2, 3, false] }],
          ['bold', 'italic', 'underline'],
          ['link', 'image'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['clean'],
        ],
      },
    });

    quill.root.innerHTML = textarea.value;
    quill.on('text-change', function () {
      textarea.value = quill.root.innerHTML;
    });

    var form = textarea.closest('form');
    if (form) {
      form.addEventListener('submit', function () {
        textarea.value = quill.root.innerHTML;
      });
    }
  });

  // Confirmação de exclusão
  document.querySelectorAll('[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!confirm(form.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    });
  });

  // ---- Upload de imagem com arrastar/soltar + corte (Cropper.js) ----
  document.querySelectorAll('input[type=file][accept*="image"]:not([multiple])').forEach(function (input) {
    setupImageDropzone(input);
  });

  function setupImageDropzone(input) {
    var wrapper = document.createElement('div');
    wrapper.className = 'dropzone';
    wrapper.innerHTML =
      '<span class="dz-icon">📷</span>' +
      'Arraste uma imagem, cole com Ctrl+V ou clique para escolher<br>' +
      '<small>JPG, PNG ou WEBP — a imagem é otimizada automaticamente</small>' +
      '<div class="dz-filename"></div>';

    input.classList.add('dz-hidden-input');
    input.parentNode.insertBefore(wrapper, input);
    wrapper.appendChild(input);

    var filenameEl = wrapper.querySelector('.dz-filename');

    wrapper.addEventListener('click', function (e) {
      if (e.target !== input) {
        input.click();
      }
    });

    ['dragover', 'dragenter'].forEach(function (evt) {
      wrapper.addEventListener(evt, function (e) {
        e.preventDefault();
        wrapper.classList.add('dragover');
      });
    });
    ['dragleave', 'drop'].forEach(function (evt) {
      wrapper.addEventListener(evt, function (e) {
        e.preventDefault();
        wrapper.classList.remove('dragover');
      });
    });
    wrapper.addEventListener('drop', function (e) {
      var files = e.dataTransfer.files;
      if (files && files[0]) {
        openCropModal(files[0], input, filenameEl);
      }
    });

    input.addEventListener('change', function () {
      if (input.files && input.files[0]) {
        openCropModal(input.files[0], input, filenameEl);
      }
    });
  }

  // ---- Colar (Ctrl+V) e arrastar imagens para as zonas de envio ----
  var ultimaZona = null;
  function zonaDeImagem(el) {
    var zona = el && el.closest ? el.closest('.dropzone') : null;
    return zona && zona.querySelector('input[accept*="image"]') ? zona : null;
  }
  document.addEventListener('mouseover', function (e) {
    ultimaZona = zonaDeImagem(e.target) || ultimaZona;
  });
  document.addEventListener('paste', function (e) {
    if (document.querySelector('.crop-modal-backdrop') || !e.clipboardData) return;
    if (e.target.closest && e.target.closest('.ql-editor')) return;
    var imagens = Array.prototype.filter.call(e.clipboardData.files, function (f) {
      return f.type.indexOf('image/') === 0;
    });
    var campo = document.querySelector('.dropzone input[accept*="image"]');
    var zona = ultimaZona || (campo && campo.closest('.dropzone'));
    if (!imagens.length || !zona) return;
    e.preventDefault();
    var dt = new DataTransfer();
    imagens.forEach(function (f) { dt.items.add(f); });
    zona.dispatchEvent(new DragEvent('drop', { dataTransfer: dt, bubbles: true, cancelable: true }));
    zona.scrollIntoView({ block: 'center', behavior: 'smooth' });
  });

  // Destaca as zonas enquanto um arquivo é arrastado e evita que o navegador o abra se cair fora
  var temArquivo = function (e) {
    return e.dataTransfer && Array.prototype.indexOf.call(e.dataTransfer.types, 'Files') >= 0;
  };
  window.addEventListener('dragover', function (e) {
    if (!temArquivo(e)) return;
    e.preventDefault();
    document.body.classList.add('arrastando');
  });
  window.addEventListener('dragleave', function (e) {
    if (!e.relatedTarget) document.body.classList.remove('arrastando');
  });
  window.addEventListener('drop', function (e) {
    if (temArquivo(e)) e.preventDefault();
    document.body.classList.remove('arrastando');
  });

  // Contadores do painel sobem até o valor
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('.stat-card .num').forEach(function (el) {
      var texto = el.textContent.trim();
      if (!/^\d+$/.test(texto)) return;
      var fim = Number(texto), inicio = performance.now();
      requestAnimationFrame(function passo(agora) {
        var p = Math.min(1, Math.max(0, (agora - inicio) / 700));
        el.textContent = Math.round(fim * p);
        if (p < 1) requestAnimationFrame(passo);
      });
    });
  }

  function openCropModal(file, input, filenameEl) {
    if (!file.type || file.type.indexOf('image/') !== 0) {
      return;
    }
    var reader = new FileReader();
    reader.onload = function (e) {
      buildCropModal(e.target.result, file, input, filenameEl);
    };
    reader.readAsDataURL(file);
  }

  function buildCropModal(dataUrl, originalFile, input, filenameEl) {
    var backdrop = document.createElement('div');
    backdrop.className = 'crop-modal-backdrop';
    backdrop.innerHTML =
      '<div class="crop-modal">' +
      '  <div class="crop-modal-header">Ajustar imagem</div>' +
      '  <div class="crop-modal-ratios">' +
      '    <button type="button" data-ratio="free" class="active">Livre</button>' +
      '    <button type="button" data-ratio="1">Quadrado 1:1</button>' +
      '    <button type="button" data-ratio="1.3333">4:3</button>' +
      '    <button type="button" data-ratio="1.7778">16:9</button>' +
      '  </div>' +
      '  <div class="crop-modal-body"><img id="crop-target-img" src="' + dataUrl + '" alt=""></div>' +
      '  <div class="crop-modal-actions">' +
      '    <button type="button" class="btn btn-secondary" data-action="skip">Usar sem cortar</button>' +
      '    <button type="button" class="btn btn-secondary" data-action="cancel">Cancelar</button>' +
      '    <button type="button" class="btn btn-primary" data-action="apply">Aplicar corte</button>' +
      '  </div>' +
      '</div>';
    document.body.appendChild(backdrop);

    var imgEl = backdrop.querySelector('#crop-target-img');
    var cropper = new Cropper(imgEl, {
      viewMode: 1,
      autoCropArea: 1,
      aspectRatio: NaN,
      background: false,
    });

    backdrop.querySelectorAll('.crop-modal-ratios button').forEach(function (btn) {
      btn.addEventListener('click', function () {
        backdrop.querySelectorAll('.crop-modal-ratios button').forEach(function (b) {
          b.classList.remove('active');
        });
        btn.classList.add('active');
        var r = btn.getAttribute('data-ratio');
        cropper.setAspectRatio(r === 'free' ? NaN : parseFloat(r));
      });
    });

    function closeModal() {
      cropper.destroy();
      backdrop.remove();
    }

    backdrop.querySelector('[data-action="cancel"]').addEventListener('click', function () {
      input.value = '';
      closeModal();
    });

    backdrop.querySelector('[data-action="skip"]').addEventListener('click', function () {
      assignFileToInput(originalFile, input, filenameEl, dataUrl);
      closeModal();
    });

    backdrop.querySelector('[data-action="apply"]').addEventListener('click', function () {
      var outType = originalFile.type === 'image/png' ? 'image/png' : 'image/jpeg';
      var outExt = outType === 'image/png' ? '.png' : '.jpg';

      cropper.getCroppedCanvas({ imageSmoothingQuality: 'high' }).toBlob(function (blob) {
        var newName = originalFile.name.replace(/\.[^.]+$/, '') + outExt;
        var croppedFile = new File([blob], newName, { type: outType });
        assignFileToInput(croppedFile, input, filenameEl, URL.createObjectURL(blob));
        closeModal();
      }, outType, outType === 'image/jpeg' ? 0.9 : undefined);
    });
  }

  function assignFileToInput(file, input, filenameEl, previewUrl) {
    var dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;

    if (filenameEl) {
      filenameEl.textContent = file.name;
      var zona = filenameEl.parentNode;
      var mini = zona.querySelector('.dz-preview');
      if (!mini) {
        mini = document.createElement('img');
        mini.className = 'dz-preview';
        mini.alt = '';
        zona.appendChild(mini);
      }
      mini.src = previewUrl;
    }

    var previewSelector = input.getAttribute('data-preview');
    if (previewSelector) {
      var target = document.querySelector(previewSelector);
      if (target) {
        target.src = previewUrl;
        target.style.display = 'block';
      }
    }
  }
});
