<?php $pageTitle = 'Configurações'; ?>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Dados gerais e contato</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/configuracoes" enctype="multipart/form-data" class="form-grid">
        <?= \App\Core\Csrf::field() ?>

    <div class="form-row">
      <div class="field">
        <label for="site_name">Nome do site</label>
        <input type="text" id="site_name" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" required>
      </div>
      <div class="field">
        <label for="tagline">Frase de efeito (tagline)</label>
        <input type="text" id="tagline" name="tagline" value="<?= htmlspecialchars($settings['tagline'] ?? '') ?>">
      </div>
    </div>

    <div class="field">
      <label for="logo_path">Logo</label>
      <?php if (!empty($settings['logo_path'])): ?>
        <img class="preview" id="logo-preview" src="<?= htmlspecialchars(bh_image_url($settings['logo_path'])) ?>" alt="">
      <?php endif; ?>
      <input type="file" id="logo_path" name="logo_path" accept="image/*" data-preview="#logo-preview">
    </div>

    <div class="field">
      <label for="favicon_path">Favicon (ícone da aba do navegador)</label>
      <?php if (!empty($settings['favicon_path'])): ?>
        <img class="preview" id="favicon-preview" src="<?= htmlspecialchars(bh_image_url($settings['favicon_path'])) ?>" alt="" style="width:32px; height:32px; object-fit:contain;">
      <?php endif; ?>
      <input type="file" id="favicon_path" name="favicon_path" accept="image/*" data-preview="#favicon-preview">
      <div class="hint">
        Use uma imagem <strong>quadrada</strong> (ex: 512x512px), de preferência PNG com fundo
        transparente. Se deixar em branco, o site usa a logo — mas como a logo geralmente não é
        quadrada, o favicon costuma ficar cortado/esquisito na aba do navegador. Preencher este
        campo resolve isso.
      </div>
    </div>

    <div class="field">
      <label>O que aparece no cabeçalho do site?</label>
      <div class="hint" style="margin-bottom:6px;">Escolha se o topo do site mostra a logo, o nome do site em texto, ou os dois juntos.</div>
      <?php $headerDisplay = $settings['header_display'] ?? 'both'; ?>
      <label style="display:flex; align-items:center; gap:8px; font-size:0.9rem; margin-bottom:4px;">
        <input type="radio" name="header_display" value="both" <?= $headerDisplay === 'both' ? 'checked' : '' ?>>
        Logo + nome do site
      </label>
      <label style="display:flex; align-items:center; gap:8px; font-size:0.9rem; margin-bottom:4px;">
        <input type="radio" name="header_display" value="logo_only" <?= $headerDisplay === 'logo_only' ? 'checked' : '' ?>>
        Só a logo
      </label>
      <label style="display:flex; align-items:center; gap:8px; font-size:0.9rem;">
        <input type="radio" name="header_display" value="name_only" <?= $headerDisplay === 'name_only' ? 'checked' : '' ?>>
        Só o nome do site (texto)
      </label>
    </div>

    <div class="form-row">
      <div class="field">
        <label for="phone">Telefone</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($settings['phone'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="whatsapp">WhatsApp</label>
        <input type="text" id="whatsapp" name="whatsapp" value="<?= htmlspecialchars($settings['whatsapp'] ?? '') ?>">
      </div>
    </div>

    <div class="field">
      <label for="address">Endereço (usado na página de Contato)</label>
      <input type="text" id="address" name="address" value="<?= htmlspecialchars($settings['address'] ?? '') ?>">
    </div>

    <div class="form-row">
      <div class="field">
        <label for="instagram_url">Instagram (link)</label>
        <input type="text" id="instagram_url" name="instagram_url" value="<?= htmlspecialchars($settings['instagram_url'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="facebook_url">Facebook (link)</label>
        <input type="text" id="facebook_url" name="facebook_url" value="<?= htmlspecialchars($settings['facebook_url'] ?? '') ?>">
      </div>
    </div>

    <div class="field">
      <label for="cardapio_url">Link do cardápio digital</label>
      <input type="text" id="cardapio_url" name="cardapio_url" value="<?= htmlspecialchars($settings['cardapio_url'] ?? '') ?>">
      <div class="hint">Aparece nos botões "Ver cardápio" da home e do menu.</div>
    </div>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:8px 0;">

    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Cores do site</h3>
    <div class="hint" style="margin-bottom:8px;">
      Personalize a paleta de cores do site clicando em cada quadrinho. As mudanças aparecem em todo o site
      (botões, títulos, fundo escuro, destaques) assim que você salvar.
    </div>
    <div class="field">
      <label for="color_menu">Cor do menu (topo do site)</label>
      <input type="color" id="color_menu" name="color_menu" value="<?= htmlspecialchars($settings['color_menu'] ?? $settings['color_dark'] ?? '#2B0805') ?>" style="height:44px; padding:4px; cursor:pointer; max-width:220px;">
      <div class="hint">O texto, a busca e o botão da lua ficam claros ou escuros sozinhos, conforme a cor. Se a sua logo for branca, use uma cor escura.</div>
    </div>
    <div class="form-row">
      <div class="field">
        <label for="color_dark">Fundo escuro (header, rodapé)</label>
        <input type="color" id="color_dark" name="color_dark" value="<?= htmlspecialchars($settings['color_dark'] ?? '#2B0805') ?>" style="height:44px; padding:4px; cursor:pointer;">
      </div>
      <div class="field">
        <label for="color_primary">Cor principal (botões, destaques)</label>
        <input type="color" id="color_primary" name="color_primary" value="<?= htmlspecialchars($settings['color_primary'] ?? '#B98D42') ?>" style="height:44px; padding:4px; cursor:pointer;">
      </div>
      <div class="field">
        <label for="color_secondary">Cor secundária (detalhes claros)</label>
        <input type="color" id="color_secondary" name="color_secondary" value="<?= htmlspecialchars($settings['color_secondary'] ?? '#E3C685') ?>" style="height:44px; padding:4px; cursor:pointer;">
      </div>
      <div class="field">
        <label for="color_light">Fundo claro (páginas)</label>
        <input type="color" id="color_light" name="color_light" value="<?= htmlspecialchars($settings['color_light'] ?? '#F2EEE3') ?>" style="height:44px; padding:4px; cursor:pointer;">
      </div>
    </div>

    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:1.2rem 0 0;">Fontes do site</h3>
    <div class="hint" style="margin-bottom:8px;">Fontes carregadas direto do Google Fonts.</div>
    <div class="form-row">
      <div class="field">
        <label for="font_display">Fonte dos títulos</label>
        <select id="font_display" name="font_display">
          <?php foreach ($fontOptions as $font): ?>
            <option value="<?= htmlspecialchars($font) ?>" <?= (($settings['font_display'] ?? 'Oswald') === $font) ? 'selected' : '' ?>><?= htmlspecialchars($font) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="font_body">Fonte do texto</label>
        <select id="font_body" name="font_body">
          <?php foreach ($fontOptions as $font): ?>
            <option value="<?= htmlspecialchars($font) ?>" <?= (($settings['font_body'] ?? 'Work Sans') === $font) ? 'selected' : '' ?>><?= htmlspecialchars($font) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:8px 0;">

    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Rastreamento de visitas</h3>
    <div class="hint" style="margin-bottom:8px;">
      Preencha se quiser medir visitas e conversões com o Meta Pixel (Facebook/Instagram Ads) e/ou
      o Google Analytics. Deixe em branco se não usa nenhum dos dois.
    </div>
    <div class="form-row">
      <div class="field">
        <label for="fb_pixel_id">ID do Pixel do Meta</label>
        <input type="text" id="fb_pixel_id" name="fb_pixel_id" value="<?= htmlspecialchars($settings['fb_pixel_id'] ?? '') ?>" placeholder="Ex: 123456789012345">
      </div>
      <div class="field">
        <label for="ga_id">ID do Google Analytics (GA4)</label>
        <input type="text" id="ga_id" name="ga_id" value="<?= htmlspecialchars($settings['ga_id'] ?? '') ?>" placeholder="Ex: G-XXXXXXXXXX">
      </div>
    </div>

    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:1.2rem 0 0;">Google AdSense</h3>
    <div class="hint" style="margin-bottom:8px;">
      Preencha o ID do seu site aprovado no AdSense para ativar os anúncios automáticos
      (o Google escolhe onde encaixar os anúncios pela página). Se quiser um anúncio fixo
      no meio de cada matéria (posição que costuma render mais), cole o código do bloco de
      anúncio no segundo campo. Deixe os dois em branco se ainda não usa AdSense.
    </div>
    <div class="form-row">
      <div class="field">
        <label for="adsense_client_id">ID do editor AdSense</label>
        <input type="text" id="adsense_client_id" name="adsense_client_id" value="<?= htmlspecialchars($settings['adsense_client_id'] ?? '') ?>" placeholder="Ex: ca-pub-1234567890123456">
        <div class="hint">Você encontra esse código em AdSense → Anúncios → Visão geral → Código do site.</div>
      </div>
    </div>
    <div class="field">
      <label for="adsense_in_article_code">Bloco de anúncio no meio da matéria (opcional)</label>
      <textarea id="adsense_in_article_code" name="adsense_in_article_code" rows="4" style="font-family:monospace; font-size:0.85rem;" placeholder="&lt;ins class=&quot;adsbygoogle&quot;...&gt;&lt;/ins&gt;"><?= htmlspecialchars($settings['adsense_in_article_code'] ?? '') ?></textarea>
      <div class="hint">
        No AdSense, crie um "Anúncio no conteúdo" (in-article), copie o bloco de código gerado
        (começa com <code>&lt;ins class="adsbygoogle"&gt;</code>) e cole aqui. Ele aparece
        automaticamente no meio do texto de cada matéria do blog.
      </div>
    </div>

    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:1.2rem 0 0;">Verificação de propriedade do site</h3>
    <div class="hint" style="margin-bottom:8px;">
      Usado pelo Google Search Console e pelo Bing Webmaster Tools para confirmar que o site é seu —
      necessário para acompanhar como o site aparece nas buscas. Nessas ferramentas, escolha o método
      "Tag HTML" (não o de arquivo) e cole aqui só o código que vier depois de <code>content=</code>.
    </div>
    <div class="form-row">
      <div class="field">
        <label for="google_site_verification">Código do Google Search Console</label>
        <input type="text" id="google_site_verification" name="google_site_verification" value="<?= htmlspecialchars($settings['google_site_verification'] ?? '') ?>" placeholder="Ex: AbCdEf123...">
      </div>
      <div class="field">
        <label for="bing_site_verification">Código do Bing Webmaster Tools</label>
        <input type="text" id="bing_site_verification" name="bing_site_verification" value="<?= htmlspecialchars($settings['bing_site_verification'] ?? '') ?>" placeholder="Ex: 1234ABCD...">
      </div>
    </div>

    <div class="field">
      <label for="custom_head_code">Código personalizado (avançado)</label>
      <textarea id="custom_head_code" name="custom_head_code" rows="4" style="font-family:monospace; font-size:0.85rem;" placeholder="&lt;meta name=&quot;...&quot; content=&quot;...&quot;&gt;&#10;&lt;script&gt;...&lt;/script&gt;"><?= htmlspecialchars($settings['custom_head_code'] ?? '') ?></textarea>
      <div class="hint">
        Para qualquer outra integração ou verificação que apareça (LinkedIn, Pinterest, TikTok, uma nova
        ferramenta do Google, etc.) — cole aqui o código completo (a tag <code>&lt;meta&gt;</code> ou
        <code>&lt;script&gt;</code> inteira, do jeito que a ferramenta te der) que ele entra automaticamente
        no <code>&lt;head&gt;</code> de todas as páginas do site, sem precisar de mim pra criar um campo
        novo toda vez.
      </div>
    </div>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:8px 0;">

    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">E-mail do formulário de contato</h3>

    <div class="field">
      <label for="contact_email_to">Enviar mensagens do site para</label>
      <input type="email" id="contact_email_to" name="contact_email_to" value="<?= htmlspecialchars($settings['contact_email_to'] ?? '') ?>">
    </div>

    <div class="hint" style="margin-bottom:8px;">
      Os campos de SMTP abaixo são opcionais — se ficarem em branco, o site tenta enviar pelo servidor
      da própria hospedagem. Preencha se quiser usar um e-mail específico (ex: Gmail, Titan, Zoho).
    </div>

    <div class="form-row">
      <div class="field">
        <label for="smtp_host">Servidor SMTP</label>
        <input type="text" id="smtp_host" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="smtp_port">Porta</label>
        <input type="text" id="smtp_port" name="smtp_port" value="<?= htmlspecialchars($settings['smtp_port'] ?? '587') ?>">
      </div>
      <div class="field">
        <label for="smtp_secure">Segurança</label>
        <select id="smtp_secure" name="smtp_secure">
          <option value="tls" <?= (($settings['smtp_secure'] ?? '') === 'tls') ? 'selected' : '' ?>>TLS</option>
          <option value="ssl" <?= (($settings['smtp_secure'] ?? '') === 'ssl') ? 'selected' : '' ?>>SSL</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="field">
        <label for="smtp_user">Usuário SMTP</label>
        <input type="text" id="smtp_user" name="smtp_user" value="<?= htmlspecialchars($settings['smtp_user'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="smtp_pass">Senha SMTP</label>
        <input type="password" id="smtp_pass" name="smtp_pass" placeholder="Deixe em branco para manter a atual">
      </div>
    </div>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:8px 0;">

    <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin:0;">Modelo da Home</h3>
    <div class="hint" style="margin-bottom:10px;">
      Escolha o layout da página inicial. Todos usam o mesmo conteúdo (posts, categorias,
      destaques) — só muda a organização visual. Layouts novos que você adicionar em
      <code>app/Views/layouts/</code> aparecem aqui automaticamente.
    </div>
    <div class="template-picker">
      <?php
      // Nome/descrição amigável pros layouts que já vêm prontos no site.
      // Um layout novo que você adicionar aparece com um nome genérico
      // (dá pra editar aqui depois, é só um array).
      $layoutInfo = [
        'portal'     => ['Portal de Notícias', 'Visual moderno: manchetes em carrossel, faixa de últimas, editorias e mais lidas.'],
        'classico'   => ['Clássico', 'Post principal em destaque + grade de posts recentes abaixo.'],
        'revista'    => ['Revista', 'Destaque em duas colunas + lista lateral de mais lidas.'],
        'colunas'    => ['3 Colunas', 'Uma coluna por categoria, lado a lado.'],
        'carrossel'  => ['Carrossel + Abas', 'Carrossel de destaques no topo, com abas por categoria abaixo.'],
        'compacto'   => ['Lista Compacta', 'Layout denso, tipo mural de notícias — bom pra publicar muito.'],
        'mosaico'    => ['Mosaico', 'Grade de destaque estilo revista + Weekend Top + mais lidas, com espaços de anúncio.'],
      ];
      $layoutsDir = ROOT_PATH . '/app/Views/layouts';
      $availableLayouts = array_values(array_filter(scandir($layoutsDir) ?: [], function ($item) use ($layoutsDir) {
        return $item !== '.' && $item !== '..' && is_dir($layoutsDir . '/' . $item) && file_exists($layoutsDir . '/' . $item . '/home.php');
      }));
      sort($availableLayouts);
      $currentLayout = $settings['home_layout'] ?? 'classico';
      ?>
      <?php foreach ($availableLayouts as $slug): ?>
        <?php [$name, $desc] = $layoutInfo[$slug] ?? [ucfirst($slug), 'Layout adicionado manualmente na pasta app/Views/layouts/' . $slug . '.']; ?>
        <label class="template-option <?= $currentLayout === $slug ? 'selected' : '' ?>">
          <input type="radio" name="home_layout" value="<?= htmlspecialchars($slug) ?>" <?= $currentLayout === $slug ? 'checked' : '' ?>>
          <strong><?= htmlspecialchars($name) ?></strong>
          <span><?= htmlspecialchars($desc) ?></span>
        </label>
      <?php endforeach; ?>
    </div>

    <script>
    document.querySelectorAll('.template-option input').forEach(function (input) {
      input.addEventListener('change', function () {
        document.querySelectorAll('.template-option').forEach(function (opt) { opt.classList.remove('selected'); });
        input.closest('.template-option').classList.add('selected');
      });
    });
    </script>

    <label style="display:flex; align-items:center; gap:8px; margin-top:14px; font-size:0.9rem;">
      <input type="checkbox" name="show_categories_in_menu" value="1" <?= !empty($settings['show_categories_in_menu']) ? 'checked' : '' ?>>
      Mostrar as categorias do blog no menu principal do site
    </label>

    <hr style="border:none; border-top:1px solid var(--a-border); margin:8px 0;">

    <div>
      <button type="submit" class="btn btn-primary">Salvar configurações</button>
    </div>
  </form>
</div>

<div class="panel">
  <h3 style="font-family:'Oswald',sans-serif; text-transform:uppercase; margin-top:0;">Trocar minha senha</h3>
  <form method="POST" action="<?= BASE_URL ?>/admin/configuracoes/senha" class="form-grid">
        <?= \App\Core\Csrf::field() ?>
    <div class="form-row">
      <div class="field">
        <label for="new_password">Nova senha</label>
        <input type="password" id="new_password" name="new_password" minlength="8" required>
      </div>
      <div class="field">
        <label for="confirm_password">Confirmar nova senha</label>
        <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
      </div>
    </div>
    <div>
      <button type="submit" class="btn btn-secondary">Atualizar senha</button>
    </div>
  </form>
</div>
