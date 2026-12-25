document.addEventListener('DOMContentLoaded', function () {
  // ---- Envio de imagens para a biblioteca ----
  var status = document.getElementById('media-status');
  var zone = document.getElementById('media-drop');
  var token = (document.querySelector('input[name=csrf_token]') || {}).value || (status && status.dataset.token);
  var base = (document.querySelector('script[data-base]') || {}).dataset;
  base = base ? base.base : '';

  function send(files) {
    var data = new FormData();
    data.append('csrf_token', token);
    Array.prototype.forEach.call(files, function (f) { data.append('media[]', f); });
    return fetch(base + '/admin/midia/enviar', { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (j) { if (!j.paths || !j.paths.length) throw new Error(); return j.paths; });
  }

  if (zone) {
    var upload = function (files) {
      if (!files.length) return;
      status.textContent = 'Enviando…';
      send(files).then(function () { location.reload(); })
        .catch(function () { status.textContent = 'Não foi possível enviar. Use JPG, PNG, WEBP ou GIF.'; });
    };
    zone.querySelector('input').addEventListener('change', function () { upload(this.files); });
    zone.addEventListener('dragover', function (e) { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', function () { zone.classList.remove('dragover'); });
    zone.addEventListener('drop', function (e) { e.preventDefault(); upload(e.dataTransfer.files); });
  }

  document.querySelectorAll('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      navigator.clipboard.writeText(b.dataset.copy).then(function () { b.textContent = 'Copiado'; });
    });
  });

  // ---- Demais campos de arquivo com arrastar e soltar (data-solta) ----
  document.querySelectorAll('[data-solta]').forEach(function (area) {
    var input = area.querySelector('input[type=file]');
    var nome = area.querySelector('.dz-filename');
    var mostrar = function () { nome.textContent = input.files[0] ? input.files[0].name : ''; };
    area.addEventListener('click', function (e) { if (e.target !== input) input.click(); });
    input.addEventListener('change', mostrar);
    area.addEventListener('dragover', function (e) { e.preventDefault(); area.classList.add('dragover'); });
    area.addEventListener('dragleave', function () { area.classList.remove('dragover'); });
    area.addEventListener('drop', function (e) {
      e.preventDefault();
      area.classList.remove('dragover');
      if (!e.dataTransfer.files.length) return;
      var um = new DataTransfer();
      um.items.add(e.dataTransfer.files[0]);
      input.files = um.files;
      mostrar();
    });
  });

  // ---- Prévia de como aparece no Google ----
  var metaTitle = document.getElementById('meta_title');
  var metaDesc = document.getElementById('meta_description');
  if (metaTitle && metaDesc) {
    var box = document.createElement('div');
    box.className = 'google-previa';
    box.innerHTML = '<small></small><b></b><span></span>';
    metaDesc.closest('.field').after(box);
    var paint = function () {
      var title = metaTitle.value || (document.getElementById('title') || {}).value || 'Título da página';
      var desc = metaDesc.value || (document.getElementById('excerpt') || document.getElementById('subtitle') || {}).value || 'A descrição aparece aqui.';
      box.children[0].textContent = location.host;
      box.children[1].textContent = title.length > 60 ? title.slice(0, 57) + '…' : title;
      box.children[2].textContent = desc.length > 160 ? desc.slice(0, 157) + '…' : desc;
    };
    document.addEventListener('input', paint);
    paint();
  }

  // ---- Construtor de páginas em blocos ----
  var builder = document.getElementById('blocos');
  if (!builder) return;
  var output = document.getElementById('blocks_json');
  var list = builder.querySelector('.blocos-lista');
  var blocks = JSON.parse(output.value || '[]');
  var labels = { title: 'Título', text: 'Texto', image: 'Imagem', button: 'Texto do botão', link: 'Link do botão', items: 'Itens (um por linha)' };
  var types = {
    destaque: ['Banner de destaque', ['title', 'text', 'image', 'button', 'link']],
    texto: ['Texto', ['title', 'text']],
    imagem_texto: ['Imagem + texto', ['title', 'text', 'image', 'button', 'link']],
    cartoes: ['Serviços (cartões)', ['title', 'items']],
    depoimento: ['Depoimento', ['text', 'title']],
    chamada: ['Chamada para contato', ['title', 'text', 'button', 'link']],
    galeria: ['Galeria', ['title', 'items']]
  };

  function save() { output.value = blocks.length ? JSON.stringify(blocks) : '[]'; }

  function el(tag, props) { return Object.assign(document.createElement(tag), props || {}); }

  function draw() {
    list.innerHTML = '';
    blocks.forEach(function (block, i) {
      var card = el('div', { className: 'bloco-editor' });
      var head = el('header', { title: 'Arraste para mudar de lugar' });
      head.appendChild(el('span', { className: 'bloco-alca', textContent: '⠿' }));
      head.appendChild(el('strong', { textContent: types[block.type][0] }));
      // Só o cabeçalho arrasta, para continuar dando para selecionar texto nos campos
      head.addEventListener('pointerdown', function (e) { card.draggable = !e.target.closest('button'); });
      card.addEventListener('dragstart', function (e) {
        arrasto = { de: i };
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', 'bloco');
        card.classList.add('arrastando');
      });
      card.addEventListener('dragend', function () { card.draggable = false; card.classList.remove('arrastando'); limparMarca(); });
      [['↑', -1], ['↓', 1], ['✕', 0]].forEach(function (a) {
        var b = el('button', { type: 'button', className: 'btn btn-secondary btn-sm', textContent: a[0] });
        b.onclick = function () {
          if (!a[1]) blocks.splice(i, 1);
          else if (blocks[i + a[1]]) blocks.splice(i + a[1], 0, blocks.splice(i, 1)[0]);
          save(); draw();
        };
        head.appendChild(b);
      });
      card.appendChild(head);
      types[block.type][1].forEach(function (key) {
        var long = key === 'text' || key === 'items';
        var field = el('div', { className: 'field' });
        var hint = block.type === 'cartoes' && key === 'items' ? ' — Título | descrição' : '';
        if (block.type === 'depoimento' && key === 'title') hint = ' — nome de quem falou';
        field.appendChild(el('label', { textContent: labels[key] + hint }));
        var input = el(long ? 'textarea' : 'input', { value: block[key] || '' });
        if (!long) input.type = 'text';
        input.addEventListener('input', function () { block[key] = input.value; save(); });
        field.appendChild(input);
        if (key === 'image' || (block.type === 'galeria' && key === 'items')) {
          var file = el('input', { type: 'file', accept: 'image/*', multiple: block.type === 'galeria' });
          var enviarNoCampo = function (files) {
            var fotos = Array.prototype.slice.call(files);
            if (key !== 'items') fotos = fotos.slice(0, 1);
            var aviso = el('div', { className: 'hint' });
            field.appendChild(aviso);
            var falhas = 0;
            // Uma por vez, para várias fotos grandes não estourarem o limite do servidor
            fotos.reduce(function (fila, foto, n) {
              return fila.then(function () {
                aviso.textContent = 'Enviando ' + (n + 1) + ' de ' + fotos.length + '…';
                return send([foto]).then(function (paths) {
                  block[key] = key === 'items' ? linhas(block[key]).concat(paths).join('\n') : paths[0];
                  save();
                }).catch(function () { falhas++; });
              });
            }, Promise.resolve()).then(function () {
              draw();
              if (falhas) alert(falhas + ' imagem(ns) não puderam ser enviadas. Use JPG, PNG, WEBP ou GIF.');
            });
          };
          file.onchange = function () { enviarNoCampo(file.files); };
          if (key === 'image') {
            var zona = el('div', { className: 'dropzone', textContent: 'Arraste uma foto, cole com Ctrl+V ou clique para escolher' });
            file.className = 'dz-hidden-input';
            file.onclick = function (e) { e.stopPropagation(); };
            zona.onclick = function () { file.click(); };
            zona.appendChild(file);
            field.appendChild(zona);
          } else {
            field.appendChild(file);
          }
          // Também aceita soltar a foto direto em cima do campo
          field.addEventListener('dragover', function (e) {
            if (!arrasto) { e.preventDefault(); field.classList.add('dragover'); }
          });
          field.addEventListener('dragleave', function () { field.classList.remove('dragover'); });
          field.addEventListener('drop', function (e) {
            if (arrasto || !e.dataTransfer.files.length) return;
            e.preventDefault();
            field.classList.remove('dragover');
            enviarNoCampo(e.dataTransfer.files);
          });
        }
        if (key === 'image') mostrarCapa(field, block, input);
        if (block.type === 'galeria' && key === 'items') montarGaleria(field, block, input, file);
        card.appendChild(field);
      });
      list.appendChild(card);
    });
  }

  // ---- Miniaturas das fotos ----
  function linhas(texto) {
    return (texto || '').split('\n').map(function (l) { return l.trim(); }).filter(Boolean);
  }

  function endereco(caminho) {
    return /^(https?:)?\/\//.test(caminho) ? caminho : base + '/' + caminho.replace(/^\//, '');
  }

  function mostrarCapa(field, block, input) {
    var img = el('img', { className: 'bloco-capa', alt: '' });
    var pintar = function () {
      img.hidden = !input.value;
      if (input.value) img.src = endereco(input.value);
    };
    input.addEventListener('input', pintar);
    pintar();
    field.appendChild(img);
  }

  var fotoArrastada = null;

  function montarGaleria(field, block, input, file) {
    input.hidden = true;
    field.querySelector('label').textContent = 'Fotos';
    var fotos = linhas(block.items);
    var grade = el('div', { className: 'galeria-grade' });
    var gravar = function () { block.items = fotos.join('\n'); save(); draw(); };

    fotos.forEach(function (caminho, n) {
      var item = el('figure', { draggable: true, title: 'Arraste para mudar a ordem' });
      item.appendChild(el('img', { src: endereco(caminho), alt: '', draggable: false }));
      var tirar = el('button', { type: 'button', textContent: '✕', title: 'Tirar da galeria' });
      tirar.onclick = function () { fotos.splice(n, 1); gravar(); };
      item.appendChild(tirar);
      item.addEventListener('dragstart', function (e) {
        e.stopPropagation();
        fotoArrastada = { grade: grade, de: n };
        e.dataTransfer.setData('text/plain', 'foto');
      });
      item.addEventListener('dragend', function (e) { e.stopPropagation(); fotoArrastada = null; });
      item.addEventListener('dragover', function (e) {
        if (fotoArrastada && fotoArrastada.grade === grade) e.preventDefault();
      });
      item.addEventListener('drop', function (e) {
        if (!fotoArrastada || fotoArrastada.grade !== grade) return;
        e.preventDefault();
        e.stopPropagation();
        fotos.splice(n, 0, fotos.splice(fotoArrastada.de, 1)[0]);
        fotoArrastada = null;
        gravar();
      });
      grade.appendChild(item);
    });

    var mais = el('button', { type: 'button', className: 'galeria-mais', textContent: '+ Solte as fotos aqui ou clique' });
    mais.onclick = function () { file.click(); };
    grade.appendChild(mais);
    file.hidden = true;
    field.appendChild(grade);
  }

  // ---- Arrastar e soltar: reordenar blocos ou trazer um novo da barra ----
  var arrasto = null;

  function limparMarca() {
    arrasto = null;
    list.classList.remove('soltando');
    list.querySelectorAll('.antes, .depois').forEach(function (c) { c.classList.remove('antes', 'depois'); });
  }

  // Posição (índice) em que o bloco cairia, de acordo com a altura do mouse
  function posicao(y) {
    var cards = list.children;
    for (var i = 0; i < cards.length; i++) {
      var r = cards[i].getBoundingClientRect();
      if (y < r.top + r.height / 2) return i;
    }
    return cards.length;
  }

  list.addEventListener('dragover', function (e) {
    if (!arrasto) return;
    e.preventDefault();
    var p = posicao(e.clientY), cards = list.children;
    list.classList.add('soltando');
    Array.prototype.forEach.call(cards, function (c, i) {
      c.classList.toggle('antes', i === p);
      c.classList.toggle('depois', p === cards.length && i === p - 1);
    });
  });

  list.addEventListener('drop', function (e) {
    if (!arrasto) return;
    e.preventDefault();
    var p = posicao(e.clientY);
    if (arrasto.tipo) {
      blocks.splice(p, 0, { type: arrasto.tipo });
    } else {
      var movido = blocks.splice(arrasto.de, 1)[0];
      blocks.splice(p > arrasto.de ? p - 1 : p, 0, movido);
    }
    limparMarca();
    save(); draw();
  });

  Object.keys(types).forEach(function (type) {
    var b = el('button', { type: 'button', className: 'btn btn-secondary btn-sm', textContent: '+ ' + types[type][0] });
    b.onclick = function () { blocks.push({ type: type }); save(); draw(); };
    b.draggable = true;
    b.addEventListener('dragstart', function (e) {
      arrasto = { tipo: type };
      e.dataTransfer.effectAllowed = 'copy';
      e.dataTransfer.setData('text/plain', 'bloco');
    });
    b.addEventListener('dragend', limparMarca);
    builder.querySelector('.blocos-barra').appendChild(b);
  });
  save();
  draw();
});
