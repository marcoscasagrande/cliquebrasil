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
            send(files).then(function (paths) {
              block[key] = key === 'items' ? (input.value ? input.value + '\n' : '') + paths.join('\n') : paths[0];
              save(); draw();
            }).catch(function () { alert('Não foi possível enviar a imagem.'); });
          };
          file.onchange = function () { enviarNoCampo(file.files); };
          field.appendChild(file);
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
        card.appendChild(field);
      });
      list.appendChild(card);
    });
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
