-- Estrutura usada pelo instalador (app/install.php). Sem usuários nem matérias.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    failed_attempts INT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME DEFAULT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin',
    email VARCHAR(150) DEFAULT NULL,
    avatar_path VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_token_expires_at DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS action_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED DEFAULT NULL,
    admin_name VARCHAR(120) NOT NULL,
    action VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(160) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(255) DEFAULT NULL,
    content MEDIUMTEXT,
    hero_image VARCHAR(255) DEFAULT NULL,
    image_alt VARCHAR(200) DEFAULT NULL,
    meta_title VARCHAR(200) DEFAULT NULL,
    meta_description VARCHAR(300) DEFAULT NULL,
    is_system TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('published','draft') NOT NULL DEFAULT 'published',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(180) NOT NULL UNIQUE,
    title VARCHAR(220) NOT NULL,
    excerpt VARCHAR(300) DEFAULT NULL,
    content MEDIUMTEXT,
    featured_image VARCHAR(500) DEFAULT NULL,
    image_alt VARCHAR(200) DEFAULT NULL,
    meta_title VARCHAR(200) DEFAULT NULL,
    meta_description VARCHAR(300) DEFAULT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    category_id INT UNSIGNED DEFAULT NULL,
    author_id INT UNSIGNED DEFAULT NULL,
    youtube_id VARCHAR(20) DEFAULT NULL,
    status ENUM('published','draft') NOT NULL DEFAULT 'draft',
    published_at DATETIME DEFAULT NULL,
    original_title VARCHAR(255) DEFAULT NULL,
    original_url VARCHAR(500) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_original_url (original_url(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auto_news_log (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    status VARCHAR(30) NOT NULL,
    posts_inseridos INT UNSIGNED NOT NULL DEFAULT 0,
    fonte_inicial VARCHAR(120) DEFAULT NULL,
    fonte_final VARCHAR(120) DEFAULT NULL,
    detalhes TEXT,
    executado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auto_news_sources (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    rss_url VARCHAR(500) NOT NULL,
    category_name VARCHAR(100) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_rss_url (rss_url(255))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS site_diagnostics_log (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    http_code INT UNSIGNED DEFAULT NULL,
    ttfb_ms INT UNSIGNED DEFAULT NULL,
    tempo_total_ms INT UNSIGNED DEFAULT NULL,
    tamanho_resposta_kb DECIMAL(10,1) DEFAULT NULL,
    db_conexao_ms DECIMAL(10,2) DEFAULT NULL,
    total_posts INT UNSIGNED DEFAULT NULL,
    tamanho_tabela_mb DECIMAL(10,2) DEFAULT NULL,
    conexoes_ativas INT UNSIGNED DEFAULT NULL,
    load_avg_1min DECIMAL(6,2) DEFAULT NULL,
    disco_livre_percent DECIMAL(5,1) DEFAULT NULL,
    php_version VARCHAR(20) DEFAULT NULL,
    opcache_ativo TINYINT(1) DEFAULT NULL,
    alertas TEXT,
    executado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tags (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS post_tags (
    post_id INT UNSIGNED NOT NULL,
    tag_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (post_id, tag_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS attachments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_type VARCHAR(20) NOT NULL,
    entity_id INT UNSIGNED NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    label VARCHAR(150) DEFAULT NULL,
    file_size INT UNSIGNED DEFAULT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_entity (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS user_section_permissions (
    user_id INT UNSIGNED NOT NULL,
    section_key VARCHAR(30) NOT NULL,
    PRIMARY KEY (user_id, section_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS team_members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    role VARCHAR(150) DEFAULT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    bio TEXT,
    link_url VARCHAR(255) DEFAULT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS banners (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    title VARCHAR(150) DEFAULT NULL,
    subtitle VARCHAR(255) DEFAULT NULL,
    link_url VARCHAR(255) DEFAULT NULL,
    zone VARCHAR(30) NOT NULL DEFAULT 'hero',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS suppliers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    logo VARCHAR(255) DEFAULT NULL,
    description TEXT,
    website_url VARCHAR(255) DEFAULT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS post_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    image VARCHAR(255) NOT NULL,
    image_alt VARCHAR(200) DEFAULT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_post (post_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS featured_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    price VARCHAR(30) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    image_alt VARCHAR(200) DEFAULT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED PRIMARY KEY DEFAULT 1,
    site_name VARCHAR(150) NOT NULL DEFAULT 'Meu Site',
    tagline VARCHAR(255) DEFAULT NULL,
    logo_path VARCHAR(255) DEFAULT NULL,
    favicon_path VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    whatsapp VARCHAR(30) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    instagram_url VARCHAR(255) DEFAULT NULL,
    facebook_url VARCHAR(255) DEFAULT NULL,
    cardapio_url VARCHAR(255) DEFAULT NULL,
    header_display VARCHAR(20) NOT NULL DEFAULT 'both',
    home_layout VARCHAR(50) NOT NULL DEFAULT 'classico',
    show_categories_in_menu TINYINT(1) NOT NULL DEFAULT 0,
    contact_email_to VARCHAR(150) DEFAULT NULL,
    fb_pixel_id VARCHAR(60) DEFAULT NULL,
    ga_id VARCHAR(60) DEFAULT NULL,
    adsense_client_id VARCHAR(40) DEFAULT NULL,
    adsense_in_article_code TEXT DEFAULT NULL,
    auto_news_enabled TINYINT(1) NOT NULL DEFAULT 0,
    auto_news_gemini_key VARCHAR(255) DEFAULT NULL,
    auto_news_gemini_model VARCHAR(80) NOT NULL DEFAULT 'gemini-3.1-flash-lite',
    auto_news_default_category_id INT UNSIGNED DEFAULT NULL,
    auto_news_default_author_id INT UNSIGNED DEFAULT NULL,
    auto_news_cron_token VARCHAR(64) DEFAULT NULL,
    auto_news_last_source_index INT UNSIGNED NOT NULL DEFAULT 0,
    auto_news_last_source_id INT UNSIGNED DEFAULT NULL,
    auto_news_alert_email VARCHAR(150) DEFAULT NULL,
    auto_news_last_alert_at DATETIME DEFAULT NULL,
    diagnostics_cron_token VARCHAR(64) DEFAULT NULL,
    google_site_verification VARCHAR(150) DEFAULT NULL,
    bing_site_verification VARCHAR(150) DEFAULT NULL,
    custom_head_code TEXT DEFAULT NULL,
    color_dark VARCHAR(7) DEFAULT '#2B0805',
    color_primary VARCHAR(7) DEFAULT '#B98D42',
    color_secondary VARCHAR(7) DEFAULT '#E3C685',
    color_light VARCHAR(7) DEFAULT '#F2EEE3',
    font_display VARCHAR(60) DEFAULT 'Oswald',
    font_body VARCHAR(60) DEFAULT 'Work Sans',
    color_menu VARCHAR(7) DEFAULT NULL,
    theme VARCHAR(40) DEFAULT NULL,
    smtp_host VARCHAR(150) DEFAULT NULL,
    smtp_port VARCHAR(10) DEFAULT '587',
    smtp_user VARCHAR(150) DEFAULT NULL,
    smtp_pass VARCHAR(255) DEFAULT NULL,
    smtp_secure VARCHAR(10) DEFAULT 'tls',
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    message TEXT NOT NULL,
    source VARCHAR(30) NOT NULL DEFAULT 'contato',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    reply_text TEXT DEFAULT NULL,
    replied_at DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS testimonials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    comment VARCHAR(400) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(180) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS page_views (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    path VARCHAR(255) NOT NULL,
    visitor_id CHAR(32) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at),
    INDEX idx_visitor (visitor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pages (slug, title, subtitle, content, meta_description, is_system, status) VALUES
('politica-de-privacidade', 'Política de Privacidade', 'Como tratamos os seus dados',
'<h2>1. Quem somos</h2>
<p>Esta Política de Privacidade explica como o {SITE} coleta, usa e protege os dados pessoais dos visitantes deste site, em conformidade com a Lei Geral de Proteção de Dados (LGPD — Lei nº 13.709/2018).</p>

<h2>2. Quais dados coletamos</h2>
<p>Coletamos dados que você mesmo nos fornece, ao usar os formulários do site:</p>
<ul>
<li><strong>Formulário de Contato:</strong> nome, e-mail, telefone e a mensagem enviada.</li>
<li><strong>Newsletter:</strong> apenas o e-mail, para envio de resumos e novidades.</li>
</ul>
<p>Também podemos coletar automaticamente dados de navegação (como páginas visitadas e tipo de dispositivo) através de cookies e ferramentas de análise, conforme detalhado abaixo.</p>

<h2>3. Cookies</h2>
<p>Usamos cookies para personalizar conteúdo, lembrar suas preferências e analisar como o site é usado. Você pode gerenciar suas preferências de cookies a qualquer momento através do banner exibido na primeira visita, ou limpando os cookies do seu navegador.</p>

<h2>4. Para que usamos seus dados</h2>
<ul>
<li>Responder às suas mensagens de contato;</li>
<li>Enviar comunicações, apenas para quem se inscreveu na newsletter;</li>
<li>Entender como o site é utilizado, para melhorá-lo continuamente;</li>
<li>Cumprir obrigações legais, quando aplicável.</li>
</ul>

<h2>5. Com quem compartilhamos seus dados</h2>
<p>Não vendemos seus dados a terceiros. Podemos compartilhar dados com prestadores de serviço que nos ajudam a operar o site, como provedores de e-mail e ferramentas de análise de tráfego, que possuem suas próprias políticas de privacidade.</p>

<h2>6. Seus direitos</h2>
<p>De acordo com a LGPD, você tem direito a solicitar, a qualquer momento:</p>
<ul>
<li>Confirmação da existência de tratamento dos seus dados;</li>
<li>Acesso, correção ou atualização dos seus dados;</li>
<li>Exclusão dos seus dados (por exemplo, remoção da lista da newsletter);</li>
<li>Informações sobre com quem compartilhamos seus dados.</li>
</ul>
<p>Para exercer qualquer um desses direitos, entre em contato pelo nosso <a href="/contato">formulário de contato</a>.</p>

<h2>7. Segurança</h2>
<p>Adotamos medidas técnicas razoáveis para proteger seus dados contra acessos não autorizados, perda ou uso indevido.</p>

<h2>8. Alterações nesta política</h2>
<p>Esta política pode ser atualizada periodicamente. Recomendamos revisá-la de tempos em tempos.</p>',
'Como o {SITE} coleta, usa e protege seus dados pessoais, em conformidade com a LGPD.',
0, 'published')
ON DUPLICATE KEY UPDATE slug = slug;

INSERT INTO categories (name, slug) VALUES
('Política', 'politica'),
('Economia', 'economia'),
('Esportes', 'esportes'),
('Entretenimento', 'entretenimento')
ON DUPLICATE KEY UPDATE name = name;
