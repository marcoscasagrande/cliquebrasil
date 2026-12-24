<div class="cookie-banner" id="cookie-banner">
  <div class="container">
    <div class="cookie-tabs">
      <button type="button" class="cookie-tab active" data-tab="consentimento">Consentimento</button>
      <button type="button" class="cookie-tab" data-tab="detalhes">Detalhes</button>
      <button type="button" class="cookie-tab" data-tab="sobre">Sobre Cookies</button>
    </div>

    <div class="cookie-panel active" data-panel="consentimento">
      <h4>Este site usa cookies</h4>
      <p>Usamos cookies para personalizar conteúdo e anúncios, fornecer recursos de mídia social e analisar
      nosso tráfego. Também compartilhamos informações sobre o uso do nosso site com nossos parceiros de
      mídia social, publicidade e análise, que podem combiná-las com outras informações que você forneceu
      a eles ou que eles coletaram do uso de seus serviços.</p>
    </div>

    <div class="cookie-panel" data-panel="detalhes">
      <h4>Detalhes dos cookies</h4>
      <div class="cookie-categories">
        <div class="cookie-category">
          <label><input type="checkbox" checked disabled> Necessários — mantêm o site funcionando corretamente</label>
        </div>
        <div class="cookie-category">
          <label><input type="checkbox" id="cookie-cat-performance" checked> Desempenho — ajudam a entender como o site é usado</label>
        </div>
        <div class="cookie-category">
          <label><input type="checkbox" id="cookie-cat-marketing" checked> Marketing — usados para anúncios mais relevantes</label>
        </div>
      </div>
    </div>

    <div class="cookie-panel" data-panel="sobre">
      <h4>Sobre cookies</h4>
      <p>Cookies são pequenos arquivos armazenados no seu navegador para lembrar suas preferências e
      melhorar sua experiência de navegação. Você pode alterar suas escolhas a qualquer momento nas
      configurações do seu navegador. Saiba mais na nossa
      <a href="<?= BASE_URL ?>/pagina/politica-de-privacidade" style="color:var(--wine-accent);">Política de Privacidade</a>.</p>
    </div>

    <div class="cookie-actions">
      <button type="button" class="btn cookie-btn-deny" id="cookie-deny">Negar</button>
      <button type="button" class="btn cookie-btn-customize" id="cookie-customize">Personalizar</button>
      <button type="button" class="btn cookie-btn-accept" id="cookie-accept">Permitir tudo</button>
    </div>
  </div>
</div>
