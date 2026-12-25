<?php $pageTitle = 'Notícias Automáticas'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Como funciona</h3>
  <p style="color:var(--a-muted); font-size:0.9rem;">
    O robô lê várias fontes de notícia (RSS), reescreve cada matéria com IA (Google Gemini) pra
    ficar num texto inédito e com tom jornalístico, e publica automaticamente. A cada execução ele
    continua de onde parou na lista de fontes (não repete a mesma sempre) e processa no máximo 6
    matérias por vez, pra não estourar o tempo do servidor nem a cota gratuita do Gemini.
    Matérias sem foto encontrada usam a imagem padrão (fundo verde + logo) em vez de ficar sem capa.
  </p>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Configurações</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/salvar" class="form-grid">
        <?= \App\Core\Csrf::field() ?>

    <div class="field">
      <label style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" name="auto_news_enabled" value="1" <?= !empty($settings['auto_news_enabled']) ? 'checked' : '' ?> style="width:auto;">
        Robô ativado
      </label>
      <div class="hint">Se desmarcado, o robô não publica nada — mesmo se o cron chamar o link.</div>
    </div>

    <div class="form-row">
      <div class="field">
        <label for="auto_news_gemini_key">Chave da API do Gemini</label>
        <div style="display:flex; gap:6px;">
          <input type="password" id="auto_news_gemini_key" name="auto_news_gemini_key" value="<?= htmlspecialchars($settings['auto_news_gemini_key'] ?? '') ?>" placeholder="Cole aqui a chave do Google AI Studio" autocomplete="off" style="flex:1;">
          <button type="button" class="btn btn-secondary btn-sm" onclick="var f=document.getElementById('auto_news_gemini_key'); f.type = f.type==='password' ? 'text' : 'password'; this.textContent = f.type==='password' ? 'Mostrar' : 'Ocultar';">Mostrar</button>
        </div>
        <div class="hint">Pegue em <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener">aistudio.google.com/apikey</a> (gratuito, com limite diário). Fica escondida por padrão — clique em "Mostrar" pra conferir.</div>
      </div>
      <div class="field">
        <label for="auto_news_gemini_model">Modelo do Gemini</label>
        <input type="text" id="auto_news_gemini_model" name="auto_news_gemini_model" value="<?= htmlspecialchars($settings['auto_news_gemini_model'] ?? 'gemini-3.1-flash-lite') ?>">
        <div class="hint">
          Se o Google descontinuar um modelo (já aconteceu antes), troque aqui sem precisar mexer em código.
          Nomes válidos ficam em <a href="https://ai.google.dev/gemini-api/docs/models" target="_blank" rel="noopener">ai.google.dev/gemini-api/docs/models</a>.
        </div>
      </div>
    </div>

    <div class="form-row">
      <div class="field">
        <label for="auto_news_default_category_id">Categoria padrão (se não achar nenhuma parecida)</label>
        <select id="auto_news_default_category_id" name="auto_news_default_category_id">
          <option value="">— nenhuma —</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= (int) ($settings['auto_news_default_category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="auto_news_default_author_id">Publicar como</label>
        <select id="auto_news_default_author_id" name="auto_news_default_author_id">
          <option value="">— sem autor definido —</option>
          <?php foreach ($authors as $author): ?>
            <option value="<?= $author['id'] ?>" <?= (int) ($settings['auto_news_default_author_id'] ?? 0) === (int) $author['id'] ? 'selected' : '' ?>><?= htmlspecialchars($author['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="field" style="max-width:420px;">
      <label for="auto_news_alert_email">E-mail pra avisar se o robô der problema</label>
      <input type="email" id="auto_news_alert_email" name="auto_news_alert_email" value="<?= htmlspecialchars($settings['auto_news_alert_email'] ?? '') ?>" placeholder="seuemail@exemplo.com.br">
      <div class="hint">
        Deixe em branco pra desligar o alerta. Se preenchido, você recebe um e-mail quando a
        execução falhar por erro de configuração, ou quando o robô rodar 5 vezes seguidas sem
        publicar nada — no máximo 1 alerta a cada 12h, pra não lotar sua caixa de entrada.
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Salvar configurações</button>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Rodar agora / Agendar</h3>

  <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/rodar" style="margin-bottom:20px;">
        <?= \App\Core\Csrf::field() ?>
    <button type="submit" class="btn btn-secondary" data-confirm="Isso vai consultar as fontes de notícia e chamar a IA na hora — pode levar até 1 minuto. Continuar?">
      Rodar agora
    </button>
    <div class="hint" style="margin-top:6px;">Útil pra testar. A execução automática de verdade acontece pelo link de cron abaixo.</div>
  </form>

  <label>Link pro Cron Job (agende no seu painel de hospedagem pra rodar a cada 2 horas)</label>
  <div style="display:flex; gap:8px; align-items:center; margin-top:6px;">
    <input type="text" readonly id="cron-url-field" value="<?= htmlspecialchars($cronUrl) ?>" style="flex:1; font-family:var(--font-mono); font-size:0.82rem;" onclick="this.select()">
    <button type="button" class="btn btn-secondary btn-sm" id="btn-copy-cron" data-cmd="curl -s &quot;<?= htmlspecialchars($cronUrl) ?>&quot; &gt;/dev/null 2&gt;&amp;1">
      Copiar comando
    </button>
    <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/novo-token" data-confirm="Isso troca o link — se você já tinha configurado no cron, vai precisar atualizar lá também. Continuar?">
          <?= \App\Core\Csrf::field() ?>
      <button type="submit" class="btn btn-danger btn-sm">Gerar novo link</button>
    </form>
  </div>
  <div class="hint" style="margin-top:8px;">
    No cPanel: Cron Jobs → adicione um comando pra rodar a cada 2 horas chamando essa URL
    (ex: <code>curl -s "<?= htmlspecialchars($cronUrl) ?>" >/dev/null 2>&1</code>). Clique em
    "Copiar comando" pra já pegar isso pronto, sem precisar montar na mão.
  </div>

  <script>
  (function () {
    var btn = document.getElementById('btn-copy-cron');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var texto = btn.getAttribute('data-cmd')
        .replace(/&quot;/g, '"')
        .replace(/&gt;/g, '>')
        .replace(/&amp;/g, '&');
      navigator.clipboard.writeText(texto).then(function () {
        var original = btn.textContent;
        btn.textContent = 'Copiado!';
        setTimeout(function () { btn.textContent = original; }, 1800);
      }).catch(function () {
        // Fallback pra navegador sem suporte a Clipboard API
        var campo = document.getElementById('cron-url-field');
        campo.value = texto;
        campo.select();
        document.execCommand('copy');
        campo.value = "<?= htmlspecialchars($cronUrl) ?>";
      });
    });
  })();
  </script>
  </div>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Últimas execuções</h3>
  <?php if (empty($logs)): ?>
    <div class="empty-state">Nenhuma execução registrada ainda.</div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Quando</th><th>Status</th><th>Novas matérias</th><th>Fontes percorridas</th><th>Detalhes</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($log['executado_em']))) ?></td>
            <td>
              <span class="badge badge-<?= $log['status'] === 'sucesso' ? 'published' : ($log['status'] === 'erro' ? 'draft' : 'draft') ?>">
                <?= htmlspecialchars(ucfirst($log['status'])) ?>
              </span>
            </td>
            <td><?= (int) $log['posts_inseridos'] ?></td>
            <td style="font-size:0.82rem; color:var(--a-muted); white-space:nowrap;">
              <?php if (!empty($log['fonte_inicial'])): ?>
                <?= htmlspecialchars($log['fonte_inicial']) ?><?php if (!empty($log['fonte_final']) && $log['fonte_final'] !== $log['fonte_inicial']): ?> → <?= htmlspecialchars($log['fonte_final']) ?><?php endif; ?>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
            <td style="font-size:0.85rem; color:var(--a-muted);"><?= htmlspecialchars($log['detalhes'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Fontes RSS (<?= count($fontes) ?>)</h3>
  <div class="hint" style="margin-bottom:14px;">
    Adicione, edite ou desative as fontes que o robô consulta — sem precisar mexer em código.
    A categoria é opcional: se preenchida, o robô tenta encaixar a matéria nela primeiro (se essa
    categoria já existir no site); senão, usa a categoria padrão configurada acima.
  </div>

  <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/fontes/testar" style="margin-bottom:16px;">
        <?= \App\Core\Csrf::field() ?>
    <button type="submit" class="btn btn-secondary" data-confirm="Isso vai checar cada fonte de verdade, pode levar alguns segundos. Continuar?">
      Testar fontes agora
    </button>
    <?php if (!empty($testAt)): ?>
      <span class="hint" style="margin-left:8px;">Último teste: <?= htmlspecialchars($testAt) ?></span>
    <?php endif; ?>
  </form>

  <?php if (!empty($fontes)): ?>
    <table class="admin-table" style="margin-bottom:20px;">
      <thead><tr><th>Nome</th><th>RSS</th><th>Categoria</th><th>Status</th><th>Teste</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($fontes as $fonte): ?>
          <?php $resultado = $testResults[$fonte['id']] ?? null; ?>
          <tr>
            <td><?= htmlspecialchars($fonte['name']) ?></td>
            <td style="max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:0.8rem; color:var(--a-muted);" title="<?= htmlspecialchars($fonte['rss_url']) ?>"><?= htmlspecialchars($fonte['rss_url']) ?></td>
            <td><?= htmlspecialchars($fonte['category_name'] ?: '—') ?></td>
            <td>
              <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/fontes/<?= $fonte['id'] ?>/status" style="display:inline;">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="badge badge-<?= $fonte['is_active'] ? 'published' : 'draft' ?>" style="border:none; cursor:pointer;">
                  <?= $fonte['is_active'] ? 'Ativa' : 'Inativa' ?>
                </button>
              </form>
            </td>
            <td>
              <?php if ($resultado === null): ?>
                <span class="hint">—</span>
              <?php elseif ($resultado['ok']): ?>
                <span class="badge badge-published" title="<?= (int) $resultado['tempo_ms'] ?> ms">✅ OK (<?= (int) $resultado['itens'] ?> matérias)</span>
              <?php else: ?>
                <span class="badge badge-draft" style="background:#FEE2E2; color:#B91C1C;" title="<?= htmlspecialchars($resultado['erro'] ?? '') ?>">⚠ <?= htmlspecialchars($resultado['erro'] ?? 'Falhou') ?></span>
              <?php endif; ?>
            </td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('edit-fonte-<?= $fonte['id'] ?>').classList.toggle('hidden-row')">Editar</button>
              <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/fontes/<?= $fonte['id'] ?>/excluir" style="display:inline;" data-confirm="Remover a fonte '<?= htmlspecialchars($fonte['name']) ?>'?">
                    <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
              </form>
            </td>
          </tr>
          <tr id="edit-fonte-<?= $fonte['id'] ?>" class="hidden-row">
            <td colspan="6" style="background:var(--a-panel-alt, #F7F4EE);">
              <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/fontes/<?= $fonte['id'] ?>/editar" class="form-row" style="align-items:flex-end;">
                    <?= \App\Core\Csrf::field() ?>
                <div class="field">
                  <label>Nome</label>
                  <input type="text" name="name" value="<?= htmlspecialchars($fonte['name']) ?>" required>
                </div>
                <div class="field" style="flex:2;">
                  <label>Link do RSS</label>
                  <input type="url" name="rss_url" value="<?= htmlspecialchars($fonte['rss_url']) ?>" required>
                </div>
                <div class="field">
                  <label>Categoria (opcional)</label>
                  <input type="text" name="category_name" value="<?= htmlspecialchars($fonte['category_name'] ?? '') ?>" placeholder="Ex: Saúde">
                </div>
                <div class="field">
                  <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                </div>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <h4 style="font-family:'Oswald',sans-serif; text-transform:uppercase; font-size:0.95rem;">Adicionar nova fonte</h4>
  <form method="POST" action="<?= BASE_URL ?>/admin/noticias-automaticas/fontes" class="form-row" style="align-items:flex-end;">
        <?= \App\Core\Csrf::field() ?>
    <div class="field">
      <label for="src_name">Nome</label>
      <input type="text" id="src_name" name="name" placeholder="Ex: G1 Rondônia" required>
    </div>
    <div class="field" style="flex:2;">
      <label for="src_rss_url">Link do RSS</label>
      <input type="url" id="src_rss_url" name="rss_url" placeholder="https://exemplo.com.br/rss" required>
    </div>
    <div class="field">
      <label for="src_category">Categoria (opcional)</label>
      <input type="text" id="src_category" name="category_name" placeholder="Ex: Rondônia">
    </div>
    <div class="field">
      <button type="submit" class="btn btn-primary">Adicionar</button>
    </div>
  </form>
</div>

<style>.hidden-row { display: none; }</style>
