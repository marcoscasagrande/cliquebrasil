# Clique Brasil

## Novidades: alerta por e-mail + imagens baixadas + revisão de IA + filtro de data corrigido

1. Rode `database/migration_v32.sql` no phpMyAdmin (campo de e-mail de
   alerta — não apaga nada).
2. Suba `app/` inteira.

- **Alerta por e-mail**: se preencher o campo em Notícias Automáticas →
  Configurações, você recebe um e-mail se o robô falhar por erro de
  configuração, ou se rodar 5 vezes seguidas sem publicar nada. No
  máximo 1 alerta a cada 12h. Testado com banco real, incluindo o
  cooldown (confirmei que não manda de novo antes de 12h).
- **Imagens baixadas, não mais só linkadas**: quando o robô acha uma
  foto pra matéria, agora baixa e guarda no seu próprio servidor (com
  a mesma otimização/WebP do resto do site) em vez de só linkar pro
  site de origem — se a fonte original apagar ou trocar a imagem
  depois, a sua continua funcionando. Se o download falhar por algum
  motivo, cai no link externo como plano B. Testado com download real
  e os 3 casos de erro (URL inválida, conteúdo que não é imagem, link
  fora do ar) — todos seguros.
- **Selo "🤖 IA"** nos posts gerados automaticamente na listagem do
  admin, + filtro **"Só geradas por IA"** — facilita revisar o que o
  robô publicou.
- **Bug corrigido**: o filtro de data (De/Até) usava a data de criação
  da linha no banco, não a data de publicação da matéria — por isso
  parecia não achar nada em alguns casos. Agora usa a data de
  publicação de verdade, igual ao que a coluna "Data" mostra na tela.

## Novidades: testador de fontes RSS

Não precisa rodar migração — só suba `app/`, `public/index.php`.

- Botão **"Testar fontes agora"** na tela de Notícias Automáticas: checa
  cada fonte RSS de verdade (sem publicar nada) e mostra na tabela se
  está OK, quantas matérias tem agora, ou o erro exato se falhou
  (link fora do ar, formato mudou, erro HTTP, etc).
- Isso resolve o problema de fontes "mortas" sem eu precisar adivinhar
  quais — o próprio sistema testa e te avisa.

## Novidades: fontes RSS cadastráveis pelo admin

1. Rode `database/migration_v30.sql` no phpMyAdmin (cria a tabela de
   fontes e já popula com as 18 que estavam fixas no código — nada se
   perde na troca).
2. Suba `app/` inteira e `public/index.php`.

- Em **Admin → Notícias Automáticas**, agora tem uma seção "Fontes
  RSS" — dá pra adicionar, editar, ativar/desativar e excluir fontes
  direto pela tela, sem precisar me chamar pra editar código.
- O rodízio entre fontes (qual roda em cada execução) agora é
  guardado por identificador, não por posição na lista — assim, se
  você adicionar ou remover uma fonte, o rodízio não fica bagunçado.
- Testei tudo com banco real: criar fonte, editar, desativar,
  excluir, e o robô rodando de ponta a ponta lendo as fontes do banco.

## Novidades: robô de notícias com IA + correção de bugs importantes

1. Rode `database/migration_v28.sql` no phpMyAdmin (prepara o banco pro
   robô de notícias — detecta sozinho se você já tinha criado
   `original_title`/`original_url` manualmente, não duplica nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/img/sem-foto.jpg`.

### Robô de notícias automáticas (IA) — agora dentro do admin
- Nova tela em **Admin → Notícias Automáticas**: liga/desliga o robô,
  chave e modelo do Gemini configuráveis pela tela (sem precisar mexer
  em código), categoria/autor padrão pras matérias geradas, botão
  "Rodar agora", e histórico das últimas execuções.
- Link de cron com token secreto — gerado sozinho na primeira vez que
  você abre a tela. Agende no cPanel (Cron Jobs) pra rodar a cada 2h,
  chamando esse link com `curl`.
- **Corrigido um bug de fuso horário real**: o robô agora usa a mesma
  conexão de banco que o resto do site (que já ajusta o fuso
  automaticamente) — antes, se o robô gravasse por uma conexão
  separada, o horário do post podia ficar dessincronizado com o "agora"
  do site, fazendo a matéria sumir da listagem por um tempo até o
  relógio "alcançar" a diferença. Pode ter sido a causa raiz do
  problema de "notícias não atualizam" que você reportou.
- Nome de coluna padronizado pro que você já tinha criado
  (`original_url`, não `original_link`).

### Bug corrigido: imagens externas não apareciam
Achei a causa: em 13 lugares do site, a foto era sempre montada como
`seusite.com + caminho`, mesmo quando a imagem já era um link completo
de outro site (como as que o robô traz do RSS). Corrigido com uma
função nova (`bh_image_url()`) que reconhece os dois casos.

### Bug corrigido: notícias não respeitavam a data
As duas listagens principais (home e por categoria) colocavam matérias
marcadas como "destaque" sempre no topo, não importa a data — uma
matéria de anos atrás marcada assim ficava grudada na frente pra
sempre. Agora é sempre por data mais recente, com o ID como
desempate.

### Imagem de fallback (fundo verde + logo)
Quando uma matéria não tem foto, o site agora mostra automaticamente
uma imagem padrão com fundo verde bandeira e a logo do Clique Brasil,
em vez de ficar sem capa nenhuma.

## Novidades (rodada anterior): API JSON pro app Android

Não precisa rodar migração — só suba `app/Controllers/ApiController.php`
e adicione as novas rotas em `public/index.php` (veja o final do arquivo,
seção "API JSON (pro app Android)").

- Rotas novas, todas públicas e em JSON: `/api/posts`, `/api/posts/{slug}`,
  `/api/categories`, `/api/destaques`, `/api/config`. Testei todas com
  banco real (listagem, filtro por categoria, busca, matéria com
  relacionadas) antes de entregar.
- Reaproveita os mesmos Models que o site já usa — não duplica lógica,
  não precisa de banco separado.
- O app Android que consome essa API está no projeto separado
  `clique-brasil-android/` (veja o README dele pra instruções de como
  abrir no Android Studio e publicar na Play Store).

## Novidades: campo de favicon

1. Rode `database/migration_v27.sql` no phpMyAdmin (adiciona o favicon —
   não apaga nada).
2. Suba `app/` e `public/index.php`.

- **Campo de favicon**: em Configurações, agora dá pra enviar uma imagem
  separada só pro ícone da aba do navegador. Antes o favicon usava a
  logo direto — como a logo do Clique Brasil não é quadrada, ficava
  cortada/esquisita na aba. Use uma imagem quadrada (ex: 512x512px).

## Melhorias: categorias organizadas + destaque com banner rotativo

Não precisa rodar migração — só suba `app/`, `public/assets/css/style.css`
e `public/assets/js/main.js`.

- **Categorias sem "parede"**: menu, home, listagem do blog e páginas de
  categoria agora mostram só as 6 categorias mais ativas direto (as que
  têm posts mais recentes), com um botão "+ N categorias" pra ver o
  resto. Antes, com as 77 categorias vindas da migração, ficava tudo
  espremido numa parede de etiquetas.
- **Layout Carrossel reconstruído**: banner grande rotativo com 3
  matérias em destaque + 2 cards fixos ao lado (no estilo de referência
  que você mandou), com selo de categoria em cada card. A seção de baixo
  ganhou título "Mais notícias" e os cards das abas também ganharam selo
  de categoria.
- Corrigi um bug de SQL (erro de referência de alias com MariaDB) que
  aparecia ao tentar ordenar categorias pelas mais ativas — testado e
  confirmado funcionando.

## Correções: menu preso aberto + gradiente feio + contraste automático de cores

Não precisa rodar nenhuma migração — só suba `public/assets/css/style.css`
e `app/Core/helpers.php`.

- **Bug corrigido: menu "+ Notícias" ficava sempre aberto**, mesmo sem
  passar o mouse. Era uma regra CSS antiga com prioridade maior que a que
  deveria esconder o menu. Testado com navegador real: agora fecha sozinho
  e só abre no hover, como devia.
- **Bug corrigido: gradiente do cabeçalho ficava "sem graça"** quando
  "cor principal" e "cor secundária" eram parecidas (ex: duas cores verdes).
  Agora o gradiente nasce sozinho a partir de uma cor só, então sempre
  fica bonito, não importa a cor escolhida.
- **Contraste automático de texto**: implementei uma função
  (`bh_contrast_text` em `app/Core/helpers.php`) que calcula se o texto
  deve ser claro ou escuro baseado em quão clara/escura é a cor de fundo
  escolhida — usando a fórmula de luminância do WCAG. Apliquei isso no
  cabeçalho, rodapé, menu mobile, dropdown de categorias e na faixa de
  título das páginas (blog/categoria) — os lugares que quebravam quando
  você trocava as cores pra combinações não previstas. Testei com as
  cores que você usou (fundo quase branco + verde escuro) e também com
  as cores padrão originais, pra garantir que não quebrou nada que já
  funcionava.

## Novidades: cabeçalho/rodapé no padrão do modelo + zonas de anúncio + layout Mosaico

1. Rode `database/migration_v25.sql` no phpMyAdmin (adiciona a zona do
   banner — banners que já existem continuam funcionando, viram zona
   "hero" automaticamente).
2. Suba `app/`, `public/index.php`, `public/assets/css/style.css` e
   `public/assets/js/main.js`.

- **Cabeçalho e rodapé agora são padronizados pro site inteiro**,
  no estilo do modelo que você mandou: faixa superior com data +
  destaque "Últimas" + espaço de anúncio fixo (1110x180), menu em
  gradiente que **encolhe e a faixa superior some quando você rola a
  página** (testado com navegador real: confirmei a transição de
  opacidade/altura). O rodapé ganhou barra de newsletter em destaque +
  colunas de Sobre / Mais Lidas (com dados reais) / Navegação + zona
  de anúncio lateral.
- **Sistema de zonas de anúncio**: em Banners, agora dá pra escolher
  onde cada imagem aparece — Topo rotativo (hero), Cabeçalho fixo
  (1110x180), Meio do conteúdo (970x180) ou Lateral/rodapé (330x305).
  Testei cadastrando um anúncio em cada zona e confirmando que aparece
  no lugar certo.
- **Layout novo: Mosaico** — grade de destaque estilo revista (post
  principal grande + 5 menores), seção "Weekend Top", lista "O que há
  de novo" com resumo, e "Mais lidas" numerada — tudo com espaço pro
  anúncio no meio do conteúdo. Baseado no modelo que você mandou, mas
  mais enxuto (sem a seção de comentários, que fica pra depois).

## Novidades: mais lidas de verdade + botões de compartilhar

Não precisa rodar nenhuma migração desta vez — só suba `app/`,
`public/assets/css/style.css` e `public/assets/js/main.js`.

- **"Mais lidas" agora é de verdade**: o widget que já existia no
  layout Revista mostrava só os posts mais recentes (o nome enganava).
  Agora ele usa as visualizações reais dos últimos 7 dias (a tabela
  `page_views`, que já existia, é a fonte). Testei simulando visitas
  numa matéria e confirmando que ela subiu pro topo da lista.
- **Botões de compartilhar** em cada matéria: WhatsApp, Facebook, X
  e "copiar link" — logo abaixo do título. Testei os links gerados
  (o do WhatsApp já vem com o título da matéria + o link certo).
- **Matérias relacionadas** e **tags** já existiam prontas no site
  (só não tinham sido usadas em nenhuma conversa anterior) — seguem
  funcionando normalmente, sem mudança.
- **Sitemap.xml e robots.txt** já eram gerados automaticamente a
  partir dos posts/páginas publicados — conferi e está tudo certo,
  não precisou de ajuste.

## Novidades: campo do Google AdSense

1. Rode `database/migration_v24.sql` no phpMyAdmin (adiciona os campos
   do AdSense — não apaga nada).
2. Suba `app/`, `public/index.php` e `public/assets/css/style.css`.

- **Configurações → Google AdSense**: cole o ID do seu site aprovado
  (`ca-pub-...`) pra ativar os anúncios automáticos do Google em
  qualquer lugar da página.
- **Anúncio no meio da matéria (opcional)**: se você criar um bloco
  "Anúncio no conteúdo" no painel do AdSense, cole o código gerado no
  segundo campo — ele entra automaticamente no meio do texto de cada
  matéria (depois do 2º/3º parágrafo, ajustado pelo tamanho do texto),
  com a etiqueta "Publicidade" acima, como exige a política do Google.
- Testei com valores reais preenchidos: confirmei o script do AdSense
  aparecendo no `<head>` e o bloco de anúncio caindo certinho no meio
  de uma matéria de verdade.

## Novidades: menu de categorias + layouts organizados em pastas + SEO corrigido

1. Rode `database/migration_v23.sql` no phpMyAdmin (troca o campo do
   modelo da home de número pra nome — não apaga nada, é seguro rodar
   mesmo se você já tiver conteúdo).
2. Suba `app/` inteira e `public/index.php`.
3. **A pasta `app/Views/home-templates/` não existe mais** — foi
   substituída por `app/Views/layouts/` (veja abaixo). Se você tinha
   algum arquivo customizado lá, ele precisa ser recriado na pasta nova.

- **Menu sem resquício do Big Haus**: tirei "A Casa"/"Franquia"/
  "Cardápio" do menu. Agora mostra até 4 categorias principais direto,
  e as demais (se houver) ficam num item "+ Notícias ▾" que expande.
  Testei com 4 e com 5 categorias pra confirmar os dois casos.
- **Layouts organizados em pastas de verdade**: cada modelo de home
  agora mora em `app/Views/layouts/{nome}/` (classico, revista,
  colunas, carrossel, compacto), com um `hero.php` (o topo) e um
  `home.php` (o resto) separados. Tem um guia completo em
  `app/Views/layouts/README.md` explicando como adicionar um layout
  novo que você baixar pronto — onde separar header/topo/rodapé, quais
  variáveis PHP usar, tudo documentado pra você mexer direto pela IDE.
- **Bug de SEO corrigido**: o site ainda carregava dados estruturados
  (schema.org) marcados como `"Restaurant"` com `"servesCuisine":
  "Hambúrguer artesanal"` — resquício do Big Haus que ia direto pro
  Google. Troquei para `"NewsMediaOrganization"`, correto pra um site
  de notícias.

Testei tudo com banco de dados real: os 5 layouts carregando (HTTP 200
cada um), sem nenhum resquício de texto do Big Haus, e o menu com
overflow de categorias funcionando.

Site de notícias construído a partir do **site base** (mesmo sistema
usado no Big Hau's Bistrô e na Ferronato Representações).

## Conteúdo já pronto

- **4 categorias**: Política, Economia, Esportes e Entretenimento
  (me avisa se quiser outras).
- **20 matérias de exemplo** (5 por categoria), com texto original e
  imagem ilustrativa cada uma.
- **Modelo de home**: já configurado no modelo "Revista" (destaque +
  "Mais lidas" + seções por categoria), com o menu de categorias ativo.

## ⚠️ Sobre as fotos das matérias

As imagens são **ilustrações geradas por mim**, não fotos de banco de
imagens — usei cores/textos simples só pra cada matéria não ficar sem
foto nenhuma, sem nenhum problema de direito autoral, já que são só
minhas mesmo.

Quando você tiver a foto real de cada matéria, é só trocar direto no
admin (editar a postagem → campo de imagem, arrastar e soltar). Se a
foto vier de um banco de imagens, **lembre de creditar o
fotógrafo/fonte** na legenda ou no rodapé da matéria, conforme a
licença da imagem exigir.

⚠️ **Atenção**: o resto do conteúdo institucional (texto da página
"Sobre o Clique Brasil", endereço, telefone, redes sociais) ainda está
em branco/genérico — preencha em Configurações e na página Empresa
quando tiver essas informações.

Site institucional + blog com painel administrativo próprio, em PHP puro
(MVC + PDO), pensado para hospedagem compartilhada (cPanel).

## O que tem pronto

- **Site público**: Início, A Casa (empresa), Franquia, Blog e Contato —
  já com o conteúdo real preenchido (textos, fotos, hambúrgueres em
  destaque, depoimentos e posts de blog).
- **Painel admin** em `/admin`: páginas fixas, páginas novas ilimitadas,
  posts de blog com editor de texto rico, destaques da home, depoimentos
  de clientes, configurações gerais e caixa de mensagens de contato
  (com identificação de quem veio do formulário de Franquia).
- **Banner de cookies (LGPD)**, com abas Consentimento / Detalhes / Sobre
  Cookies e os botões Negar / Personalizar / Permitir tudo.
- **Newsletter** no rodapé (captura de e-mail para promoções).
- **Menu fixo com efeito ao rolar a página** (fica mais compacto) e menu
  hambúrguer (☰) no celular.
- **Página de Franquia** com estatísticas e formulário próprio "Fale com
  o chef".
- Estrutura editável nos arquivos raiz: `app/Views/partials/header.php`
  (topo), `footer.php` (rodapé), `public/assets/css/style.css` (visual do
  site), `public/assets/js/main.js`, `config/config.php`.

## ⚠️ Importante sobre onde publicar

Publique **direto na raiz do domínio** (ex: `https://bighausbistro.com.br`),
apontando o *document root* do domínio para a pasta `public/`. **Não
funciona publicar dentro de uma subpasta** (ex: `bighausbistro.com.br/site`)
sem ajustes — as rotas foram construídas assumindo que o site vive na raiz.
Se seu cPanel só permitir usar `public_html` diretamente (sem apontar para
subpasta), use a Opção B abaixo.

## Novidades (v3): responder mensagens, antispam, bloqueio de login, Pixel/GA e SEO

Se seu site **já está no ar** (você importou o `schema.sql` antes), **não reimporte o
schema.sql de novo** — ele recriaria tudo do zero. Em vez disso:

1. No phpMyAdmin, abra a aba **SQL** do seu banco e cole o conteúdo de
   `database/migration_v3.sql`, depois execute. Ele só **adiciona** colunas
   novas, sem apagar nada do que você já tem.
2. Suba a pasta **`app/`** inteira e o **`public/index.php`** por cima dos
   atuais (pode substituir sem medo — o conteúdo do site fica no banco, não
   nesses arquivos).
3. **Não substitua** `config/config.php` nem `public/uploads/`.

O que veio de novo:

- **Responder mensagens pelo admin** (`/admin/mensagens`): cada mensagem tem
  um botão "Responder por e-mail" — a resposta é enviada pro cliente e fica
  registrada ali mesmo.
- **Antispam nos formulários** (contato, franquia, newsletter): proteção
  automática contra robôs (campo invisível + tempo mínimo de preenchimento),
  sem precisar de captcha visível pro visitante.
- **Bloqueio de login**: 3 tentativas erradas de senha travam o acesso ao
  admin por 10 minutos.
- **Pixel do Meta e Google Analytics**: em Configurações, preencha o ID do
  Pixel e/ou do GA4 para começar a registrar visitas — os scripts só entram
  no site se você preencher os campos.
- **SEO por página**: cada página e post agora tem campos de "Título para
  buscadores" e "Descrição para buscadores" no admin, usados no Google e na
  aba do navegador.



1. **Banco de dados**: no cPanel, crie um banco MySQL, um usuário e dê
   todas as permissões a ele. Depois, no phpMyAdmin, importe o arquivo
   `database/schema.sql` (ele já vem com todo o conteúdo do site).

2. **Configuração**: edite `config/config.php` com os dados do banco que
   você criou, o `BASE_URL` do seu domínio **raiz** (ex:
   `https://bighausbistro.com.br`, sem barra no final e sem subpasta), e
   troque `APP_ENV` para `production` quando o site estiver publicado.

3. **Upload dos arquivos** — duas opções:
   - **Opção A (recomendada)**: aponte o *document root* do domínio
     direto para a pasta `public/`. As demais pastas (`app`, `config`,
     `database`) ficam fora do ar, mais seguras.
   - **Opção B**: se só existir `public_html`, envie **tudo** (`app`,
     `config`, `database`, `public`) para dentro de `public_html`. Já
     deixamos um `.htaccess` na raiz do projeto que redireciona para a
     pasta `public/` e bloqueia acesso direto às pastas de código.

4. **Permissão de escrita**: a pasta `public/uploads/` precisa ter
   permissão de escrita (geralmente 755 já funciona; se der erro ao
   enviar imagem, tente 775).

5. **Primeiro acesso ao admin**: acesse `seusite.com.br/admin/login`.
   - Usuário: `admin`
   - Senha: `troque-esta-senha`

   **Troque essa senha imediatamente** em Configurações → "Trocar minha
   senha".

## Novidades (v28): 5 modelos de home + categorias no menu

1. Rode `database/migration_v21.sql` no phpMyAdmin (adiciona a escolha
   de modelo e o toggle de categorias no menu — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/style.css`.

O que veio de novo — pensando no site de notícias (Clique Brasil), mas
disponível em qualquer site que usar essa base:

- **Configurações → "Modelo da Home"**: escolha entre 5 layouts pra
  página inicial, todos usando o mesmo conteúdo (posts, categorias,
  destaques) — só muda a organização visual:
  1. **Clássico** — o visual original do site (post em destaque + grade).
  2. **Revista** — destaque grande em duas colunas + "Mais lidas" na lateral.
  3. **3 Colunas** — uma coluna por categoria, lado a lado.
  4. **Carrossel + Abas** — carrossel de destaques no topo, com abas
     por categoria abaixo (clique pra filtrar sem recarregar a página).
  5. **Lista Compacta** — layout denso tipo mural de notícias, bom pra
     quem publica muito conteúdo.
- **Categorias no menu**: um checkbox em Configurações ativa um menu
  suspenso "Categorias" no cabeçalho, com link direto pra cada uma.
- Testei os 5 modelos com posts e categorias reais, confirmando que
  cada um mostra os elementos certos, e testei salvando a escolha pelo
  admin de verdade (não só direto no banco) — tudo funcionando.

## Novidades (v27): admin master e permissões granulares por seção

1. Rode `database/migration_v20.sql` no phpMyAdmin. **Importante**: essa
   migração já promove automaticamente o seu usuário admin atual pra
   "master" (o primeiro que encontrar com papel "admin"). Se quiser que
   seja outra pessoa, edite o `WHERE` do arquivo antes de rodar, ou troque
   depois em Usuários → "Tornar master".
2. Suba `app/` inteira e `public/index.php`.

O que veio de novo:

- **Papel "master"** (só uma pessoa por site): acesso total, e é o
  único que consegue abrir a tela de Usuários. Aparece com um selo
  👑 na listagem.
- **Permissões por seção**: em Usuários, o master pode marcar exatamente
  quais itens do menu lateral cada Administrador ou Editor enxerga —
  útil pra sites que não precisam liberar tudo pra todo mundo. Sem
  marcar nada, a pessoa segue o comportamento padrão de sempre
  (Administrador vê tudo, Editor só vê conteúdo). Tem um botão "Voltar
  ao padrão do papel" pra desfazer a customização a qualquer momento.
- **Transferir master**: dá pra passar a posição de master pra outro
  administrador quando precisar (o master atual vira administrador
  comum automaticamente).
- Testei o sistema inteiro de ponta a ponta: master vendo tudo, editor
  no padrão (sem Visitas/Usuários), editor customizado pra só ver
  Postagens (perdeu acesso a Páginas na hora), proteção contra excluir o
  master, e a transferência de master funcionando de verdade (login
  como o ex-master confirmou que perdeu acesso a Usuários, e o novo
  master confirmou que ganhou).

## Novidades (v26): Equipe (opcional, mesmo padrão dos Fornecedores)

1. Rode `database/migration_v19.sql` no phpMyAdmin (não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/style.css`.

O que veio de novo:

- **Equipe** (`/admin/equipe`, opcional): foto, nome, cargo, bio curta e
  link social opcional pra cada pessoa. No site, aparece como uma grade
  de fotos circulares — clicar abre a bio completa. O menu só mostra
  "Equipe" quando existe pelo menos uma pessoa cadastrada, seguindo o
  mesmo padrão dos Fornecedores. Testei com banco de dados real: sem
  ninguém cadastrado o menu não aparece, depois de cadastrar aparece
  certinho, e a página pública funciona sem erros.

## Novidades (v25): busca em janela, vídeo do YouTube, Fornecedores, Banners rotativos

1. Rode `database/migration_v16.sql`, `migration_v17.sql` e `migration_v18.sql`
   no phpMyAdmin, nessa ordem (nenhum apaga dados existentes).
2. Suba `app/` inteira, `public/index.php`, `public/assets/css/style.css` e
   `public/assets/js/main.js`.

O que veio de novo:

- **Correção do menu**: o campo de busca estava quebrando a linha do menu
  (bug real de CSS) — corrigido.
- **Busca discreta**: em vez do campo sempre visível, agora é só um ícone
  de lupa que abre uma janela ao clicar — mais adequado pra um site de
  hamburgueria do que pra um portal de notícias.
- **"Blog" virou "Postagem"** em todo o admin (as URLs continuam as
  mesmas, só o texto mudou).
- **Vídeo do YouTube nas postagens**: cole a URL completa ou só o ID —
  o sistema extrai sozinho. Aparece responsivo, ajustando a proporção em
  qualquer tamanho de tela.
- **Fornecedores** (`/admin/fornecedores`, opcional): logo, descrição e
  PDFs anexados. No site, aparece como uma grade de logos — clicar abre
  uma janela com a descrição e o botão de download do PDF. O menu só
  mostra "Fornecedores" quando existe pelo menos um cadastrado — em
  sites que não precisarem, o menu nem aparece.
- **Banners rotativos** (`/admin/banners`, opcional): cadastre um ou mais
  banners com imagem, título/subtítulo sobre a imagem, e link ao clicar.
  Com pelo menos um banner ativo, ele substitui o topo padrão da home por
  um carrossel giratório; sem nenhum, a home continua com o visual de
  sempre — nenhum site é afetado sem querer.

Tudo testado com banco de dados real antes de entregar: confirmei que o
menu de Fornecedores só aparece com cadastro, que o carrossel de banners
só substitui a home quando ativado, e que o vídeo do YouTube extrai o ID
certo tanto de uma URL colada quanto do ID puro.

## Novidades (v24): esqueci a senha, foto do admin, log de ações + correção importante de fuso horário

1. Rode `database/migration_v15.sql` no phpMyAdmin (adiciona e-mail/foto/
   recuperação de senha nos usuários, e a tabela de log — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `app/Views/admin/layout.php`.

**⚠️ Correção importante, mesmo que você não tenha pedido**: encontrei e
corrigi um bug real de fuso horário durante o teste — o MySQL e o PHP
podiam estar com horários diferentes entre si (no meu teste, 3-4 horas de
diferença), o que fazia o agendamento de posts e a recuperação de senha
ficarem imprecisos por algumas horas. Corrigido sincronizando o fuso do
banco com o do site automaticamente. Testei agendando um post pra 2 horas
no futuro (ficou escondido certinho) e outro pra 2 minutos atrás (já
apareceu) — funcionando com precisão de minutos agora.

O que veio de novo:

- **Esqueci minha senha**: link na tela de login → informa o e-mail
  cadastrado → recebe um link por e-mail (válido por 1 hora) → escolhe
  nova senha. Cada usuário agora pode ter um e-mail cadastrado em
  `/admin/usuarios`. Testei o fluxo inteiro de ponta a ponta: pedido,
  geração do link, troca de senha, e login com a senha nova — tudo
  funcionando.
- **Foto de perfil**: em `/admin/usuarios`, clique na foto de qualquer
  usuário pra trocar. Sem foto, mostra a inicial do nome num círculo.
  Aparece no cabeçalho do admin e também junto do nome do autor nos
  posts do blog.
- **Log de ações** (`/admin/logs`, só administradores): mostra quem fez
  o quê e quando — login/logout, criar/editar/excluir posts e páginas,
  ativar/destacar post, criar/excluir usuário, trocar papel, salvar
  Configurações, trocar senha. Testei criando um post e confirmei que
  apareceu no log na hora.

## Correção (v23): gráfico de Visitas não aparecia

1. Suba só o arquivo `app/Views/admin/analytics/index.php`. Sem banco,
   sem mais nada.

**O que estava errado**: o script que desenha o gráfico rodava antes da
biblioteca do gráfico (Chart.js) terminar de carregar — um problema de
ordem no carregamento da página, então o gráfico ficava sempre em branco
(o resto da tela, com os números nos cartões, funcionava normal).

Corrigido fazendo o script esperar a página terminar de carregar antes de
desenhar o gráfico. Dessa vez testei com um **navegador de verdade**
(Chromium automatizado), não só simulando requisições — confirmei que o
gráfico realmente desenha pixels na tela depois da correção, coisa que meu
teste anterior não tinha pego porque só validava a resposta do servidor,
não o JavaScript rodando no navegador.

## Novidades (v22): busca, tags e agendamento de publicação

1. Rode `database/migration_v14.sql` no phpMyAdmin (cria as tabelas de
   tags — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/style.css`.

O que veio de novo:

- **Busca** (`/busca`): caixinha no cabeçalho de todo o site, busca por
  título, resumo e conteúdo dos posts. Testei buscando "blend" (achou 1
  resultado certo) e "maionese" (achou os 4 posts da série).
- **Tags**: campo "Tags" no formulário de posts (separe por vírgula —
  tags novas são criadas sozinhas). Aparecem como pílulas clicáveis no
  final do post, e cada uma tem sua própria página de listagem
  (`/blog/tag/receita`, por exemplo). Testei criando 3 tags de uma vez e
  confirmei que apareceram certinho.
- **Agendamento de publicação**: no formulário de posts, campo "Publicar
  em" — deixe em branco pra publicar na hora, ou escolha uma data futura
  pra agendar. O post fica pronto no admin mas **só aparece no site
  quando a hora chegar** — testei criando um post agendado pra 2027 e
  confirmei que ele não aparece em lugar nenhum (nem link direto, nem
  listagem, nem busca) até a data. A listagem do admin mostra um selo
  "⏰ Agendado p/ [data]" nesses casos.

## Novidades (v21): upload de PDF em posts e páginas (catálogos, cardápios, tabelas)

1. Rode `database/migration_v13.sql` no phpMyAdmin (cria a tabela de
   anexos — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/style.css`.

O que veio de novo:

- Ao editar um **post do blog** ou uma **página** (inclusive A Casa e
  Contato), aparece um painel **"Arquivos em PDF"** com arrastar-e-soltar,
  igual o da galeria de fotos — pode escolher 1, 2, 3 ou quantos PDFs
  quiser de uma vez, com um nome de exibição editável pra cada um antes
  de enviar.
- No site, os PDFs aparecem numa seção com uma linha divisória e o
  título **"Veja aqui os arquivos"**, com um botão estilizado (ícone de
  PDF + nome do arquivo + "Baixe aqui arquivo em PDF") pra cada um —
  clicar já baixa o arquivo direto.
- Testei de ponta a ponta: subi 2 PDFs de uma vez num post, confirmei
  que apareceram certinho no site, baixei um e confirmei que o arquivo
  é um PDF válido (mesmo tamanho do original), removi um pelo admin e
  testei também numa página do sistema (Contato) — tudo funcionando.

Sobre o PDF "folheável" como livro que você perguntou: continua possível,
mas fica pra uma etapa futura separada, se fizer sentido pra algum caso
específico (tipo um catálogo de vitrine) — é bem mais trabalho que o
botão de download que construímos agora.

## Novidades (v20): bloqueio de varredura maliciosa (WordPress, shells conhecidos)

1. Suba os dois `.htaccess` (raiz e `public/`) e `app/Core/Analytics.php`.
   Sem migração de banco.

O que veio de novo — motivado por um print que você mandou mostrando
tentativas de acesso a `/wp-admin/install.php` e `/alfacgiapi/*.alfa`
(varredura automática comum na internet, não uma invasão — seu site já
retornava 404 pra tudo isso, mas dava pra reforçar):

- **Bloqueio no servidor**: caminhos típicos de ataque (`wp-admin`,
  `wp-login.php`, `xmlrpc.php`, `alfacgiapi`, arquivos `.alfa`, etc.)
  agora retornam erro 403 direto no Apache, antes mesmo de chegar no
  PHP — mais rápido e mais seguro.
- **Relatório de Visitas mais limpo**: esses mesmos caminhos (e também
  `/llms.txt`, que só recebe curiosidade de robôs) não entram mais na
  contagem de visitas — testei os 8 casos (incluindo os do seu print) e
  todos bateram certinho.

## Novidades (v19): código personalizado para integrações e verificações

1. Rode `database/migration_v12.sql` no phpMyAdmin (adiciona o campo —
   não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `app/Views/layout.php`.

O que veio de novo:

- Em Configurações → "Código personalizado (avançado)": cole ali
  **qualquer** tag `<meta>` ou `<script>` que uma ferramenta te pedir —
  LinkedIn, Pinterest, TikTok, uma verificação nova do Google, o que
  aparecer — e ela entra automaticamente no `<head>` de todo o site,
  sem precisar de mim pra criar um campo novo cada vez. Testei colando
  um exemplo de verificação do Pinterest e confirmei que apareceu
  certinho no código do site.
- Isso complementa os campos específicos que já existem (Pixel do Meta,
  Google Analytics, verificação Google/Bing) — use os campos dedicados
  quando fizer sentido, e esse aqui pra tudo o mais.

## Novidades (v18): nome editável, botão de visualizar, verificação de site, galeria com arrastar

1. Rode `database/migration_v11.sql` no phpMyAdmin (adiciona campos de
   verificação de site — não apaga nada).
2. Suba `app/` inteira e `public/index.php`.

O que veio de novo:

- **Nome editável em `/admin/usuarios`**: agora dá pra trocar o "Nome"
  de qualquer usuário, do mesmo jeito que já dava pra trocar o "Usuário"
  (clique em "(alterar)" do lado do nome).
- **Botão "👁 Visualizar" na edição de posts**: abre uma pré-visualização
  em nova aba, mostrando como o título e o conteúdo vão ficar no site —
  sem precisar salvar nem publicar antes.
- **Verificação de propriedade do site** (Google Search Console e Bing
  Webmaster Tools), em Configurações → "Verificação de propriedade do
  site". Cole o código que essas ferramentas pedem, e o site já inclui a
  tag certa no `<head>` sozinho — sem precisar instalar nenhum plugin ou
  subir arquivo manualmente.
- **Galeria de fotos com arrastar e soltar + miniaturas**: agora, ao
  escolher várias fotos pra galeria de um post, aparece uma prévia de
  cada uma antes de enviar, com botão pra remover alguma da lista antes
  de confirmar (só não tem o corte, porque não faz sentido cortar várias
  fotos de uma vez — pra isso, ainda dá pra cortar a imagem de capa
  normalmente).

## Novidades (v17): autor da matéria, contador de leituras, matérias relacionadas

1. Rode `database/migration_v10.sql` no phpMyAdmin (adiciona campo de
   autor — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/style.css`.

O que veio de novo (pensando no site de notícias):

- **Autor da matéria**: cada post agora pode ter um autor, escolhido entre
  os usuários do admin (Configurações → Usuários). Aparece como "Por
  Fulano" logo abaixo do título no site. Testei salvando e conferindo que
  aparece certinho.
- **Contador de leituras**: usa o próprio sistema de Visitas que já
  existe — cada post mostra quantas vezes foi lido, sem precisar de
  nenhuma tabela nova.
- **"Leia também"**: no final de cada matéria, aparecem 3 posts
  relacionados — prioriza a mesma categoria, e completa com os mais
  recentes se não tiver posts suficientes na categoria. Testei e confirmei
  os 3 cards aparecendo.

## Novidades (v16): categorias e galeria de fotos nos posts

1. Rode `database/migration_v9.sql` no phpMyAdmin (cria categorias e
   galeria, e já organiza os posts que você já tem em "Receitas" e
   "Novidades" — não apaga nada).
2. Suba `app/` inteira, `public/index.php`, `public/assets/css/style.css`
   e `public/assets/js/main.js`.

O que veio de novo:

- **Categorias** (`/admin/categorias`): crie categorias como "Receitas",
  "Notícias", "Esporte" — o que fizer sentido pro site. Cada post pode
  ter uma categoria, escolhida no formulário de edição. No site, aparece
  um filtro por categoria na listagem do blog (`/blog/categoria/receitas`),
  e uma tag da categoria em cada post. Já veio com 3 categorias prontas
  (Receitas, Novidades, Bastidores) e os posts que já existiam foram
  organizados automaticamente.
- **Galeria de fotos** por post, separada da imagem de capa: no formulário
  de edição de um post já salvo, tem uma seção "Galeria de fotos" onde
  você escolhe várias imagens de uma vez (testei com 3 simultâneas) — elas
  aparecem em grade no final do post, com um visualizador em tela cheia
  (clique numa foto para abrir, com setas pra navegar entre elas).
- Isso já deixa a base pronta pra quando você quiser fazer o site de
  notícias — categorias e galeria são exatamente o tipo de estrutura que
  um site de notícias precisa.

## Novidades (v15): troca de usuário movida para a página de Usuários

1. Suba `app/` inteira e `public/index.php` (sem migração de banco).

O que mudou:

- A troca de nome de usuário **saiu de Configurações** e agora fica em
  **`/admin/usuarios`** — clique no nome de usuário de qualquer pessoa na
  lista (aparece "(alterar)" do lado) para editar. Testei e confirmou que
  sumiu de Configurações e funciona certinho na nova localização.

## Novidades (v14): múltiplos usuários, paginação do blog, ativar/desativar e destacar posts

1. Rode `database/migration_v8.sql` no phpMyAdmin (adiciona papel de
   usuário e campo de destaque — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/admin.css`.

O que veio de novo:

- **Múltiplos usuários no admin** (`/admin/usuarios`, exclusivo pra
  administradores): crie quantos usuários quiser, cada um com um papel:
  - **Administrador**: acesso total, igual você tem hoje.
  - **Editor**: acesso a Páginas, Blog, Destaques, Depoimentos e
    Mensagens — mas **não** vê Configurações, Backups, Usuários nem
    Visitas. Ideal pra quem só vai escrever conteúdo (pensando já no
    site de notícias que você quer fazer depois).
  - Testei as proteções: não dá pra excluir o próprio usuário logado,
    nem rebaixar/excluir o último administrador do sistema (pra nunca
    ficar sem acesso).
- **Paginação no Blog do admin**: agora lista 10 posts por página, com
  a mesma paginação com reticências do site público.
- **Ativar / Desativar post** com um clique, sem precisar abrir o post
  pra editar — útil pra tirar algo do ar temporariamente sem apagar.
- **Destacar post**: marque um post como destaque e ele passa a
  aparecer primeiro na prévia de posts da Home, na frente dos mais
  recentes (testei e confirmou).

## Novidades (v13): relatório de visitas com gráficos e visitantes ao vivo

1. Rode `database/migration_v7.sql` no phpMyAdmin (cria a tabela de
   visitas — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/admin.css`.

O que veio de novo:

- **`/admin/analytics` ("Visitas" no menu)**: gráfico de visualizações
  de página com filtro por **Dia / Semana / Mês / Ano**, cartões com
  visualizações de hoje, visitantes únicos de hoje, total dos últimos 7
  dias, e a lista das páginas mais visitadas na semana.
- **Visitantes ao vivo**: contador que atualiza sozinho a cada 15
  segundos, mostrando quantas pessoas estão navegando pelo site agora
  (baseado em atividade nos últimos 5 minutos).
- Sistema **100% próprio**, sem depender do Google Analytics nem de
  nenhum serviço externo — os dados ficam só no seu banco. Um cookie
  simples (sem nenhum dado pessoal, só um identificador aleatório)
  diferencia visitantes únicos.
- **Filtra robôs automaticamente** (Google, Bing, ferramentas de SEO
  etc.) para não inflar os números — testei visitando como navegador
  real e como robô, e só o navegador real foi contado.
- Como esse sistema é novo, ele só passa a contar visitas a partir de
  quando você atualizar o site — não existem dados de antes disso.

## Novidades (v12): Política de Privacidade + paginação inteligente do blog

1. Rode `database/migration_v6.sql` no phpMyAdmin (cria a página de
   privacidade — não apaga nada).
2. Suba `app/` inteira, `public/index.php` e `public/assets/css/style.css`.

O que veio de novo:

- **Página de Política de Privacidade** (`/pagina/politica-de-privacidade`),
  já linkada no rodapé do site e na aba "Sobre Cookies" do banner de
  cookies. Cobre LGPD: quais dados coletamos, cookies, para que usamos,
  com quem compartilhamos, e os direitos do visitante. Você pode editar o
  texto normalmente pelo admin, como qualquer outra página.
- **Paginação do blog com reticências**: em vez de listar todo número de
  página (o que ficaria enorme com muitos posts), agora mostra algo como
  `1 … 7 8 [9] 10 11 … 18` — testei com 18 páginas simuladas e confirmei
  que o padrão aparece certinho.

## Novidades (v11): trocar o nome de usuário do admin

1. Suba `app/` inteira e `public/index.php` (sem migração de banco).

O que veio de novo:

- Em **Configurações**, nova seção **"Nome de usuário"** — troque o
  "admin" padrão por outro nome à sua escolha (só letras, números, ponto
  e underline). Testei de ponta a ponta: depois de trocar, o login antigo
  ("admin") para de funcionar e só o novo nome funciona.
- Isso dificulta ataques automáticos de login, que já sabem de antemão
  que "admin" costuma ser o usuário certo — combinado com o bloqueio
  de 3 tentativas que já existia, fica bem mais difícil de forçar entrada.

## Novidades (v10): conversão automática para WebP

1. Suba só o arquivo `app/Core/Uploader.php` e `app/Views/layout.php`
   (nada de banco, nada de outros arquivos).

O que veio de novo:

- Toda imagem enviada pelo admin agora é **convertida automaticamente
  para WebP** — um formato mais leve que JPEG/PNG, com qualidade visual
  bem parecida, mas 25-85% menor dependendo da imagem (testei com uma
  foto real: 696KB → 103KB).
- **Transparência preservada**: se você subir um PNG com fundo
  transparente (tipo a logo), o WebP final continua transparente —
  testei e confirmei isso especificamente.
- Se a hospedagem não tiver suporte a WebP na extensão GD do PHP (raro
  hoje em dia), o site simplesmente mantém o formato original — nada
  quebra.

## Novidades (v9): proteção CSRF e otimização de imagem com corte

1. Suba `app/` inteira, `public/index.php`, os `.htaccess` (raiz e
   `public/`) e `public/assets/` (CSS e JS).
2. Suba também o arquivo novo **`public/.user.ini`** (arquivo oculto —
   lembre de ativar "mostrar arquivos ocultos" no FileZilla/cPanel, igual
   fizemos com os `.htaccess`).

O que veio de novo:

- **Proteção CSRF**: todos os formulários do painel admin agora carregam
  um "código de segurança" invisível que impede que outro site induza,
  sem você saber, uma ação no seu admin. Testei bloqueando envios sem esse
  código (erro claro) e confirmando que o uso normal continua funcionando
  igual antes.
- **Otimização automática de imagem**: toda foto enviada agora é
  redimensionada (máximo 1600px no lado maior) e recomprimida
  automaticamente, além de corrigir a rotação de fotos tiradas direto do
  celular. Testei com uma imagem de 13,4MB e ela saiu do upload com 742KB
  — sem você precisar editar nada antes de enviar.
- **Arrastar e soltar + corte de imagem**: todo campo de foto do admin
  agora tem uma área de "arraste ou clique" e, ao escolher uma imagem,
  abre uma tela de corte (Livre, 1:1, 4:3 ou 16:9) antes de confirmar o
  upload — ou você pode pular o corte e usar a imagem inteira.
- **Limite de upload aumentado**: subimos o limite de tamanho de arquivo
  aceito pelo servidor para 20MB (antes, muitas hospedagens vêm
  configuradas com limites bem baixos, tipo 2MB, que rejeitariam fotos
  de celular antes mesmo de chegar no site).

## Novidades (v8): RSS feed do blog e backup automático do banco

1. Suba `app/` inteira, `public/index.php` e a pasta `scripts/` (nova).
2. Suba também a pasta `storage/` (nova — é onde os backups ficam salvos,
   protegida por `.htaccess` para ninguém acessar pelo navegador).

O que veio de novo:

- **RSS feed** em `/blog/feed.xml` — atualiza sozinho com os posts mais
  recentes, sempre que você publicar algo novo. Tem um link "📡 Assinar
  por RSS" na página do blog.
- **Backup automático do banco de dados**, de duas formas:
  - **Manual, pelo admin**: vá em **Backups** no menu, clique em "Gerar
    backup agora" e depois baixe o arquivo `.sql` gerado. Testei e
    confirmei que o backup é restaurável de verdade (fiz o teste completo
    de gerar → restaurar em outro banco → comparar os dados, bateu tudo).
  - **Automático, todo dia**: no cPanel, vá em **Cron Jobs** e adicione
    uma tarefa diária rodando:
    ```
    php /home/SEU_USUARIO/public_html/scripts/backup.php
    ```
    (o cPanel te mostra o caminho completo do seu usuário quando você
    cria o Cron Job). Os backups automáticos ficam guardados por 14 dias
    e depois são apagados sozinhos, pra não acumular espaço.

## Novidades (v7): HTTPS forçado + texto alternativo (alt) editável

1. Rode `database/migration_v5.sql` no phpMyAdmin (adiciona campo de alt).
2. Suba `app/` inteira e `public/index.php`.
3. Suba os dois `.htaccess` (raiz e `public/`) — ganharam o redirecionamento
   forçado para HTTPS.

O que veio de novo:

- **HTTPS forçado**: qualquer acesso via `http://` agora redireciona
  automaticamente para `https://`. Isso só funciona se seu domínio já tiver
  certificado SSL ativo (a maioria dos cPanel já vem com Let's Encrypt
  grátis e automático — se não tiver certeza, veja em SSL/TLS no cPanel).
- **Texto alternativo (alt) editável**: ao lado de cada foto (nos
  Destaques, Posts e Páginas), agora tem um campo opcional de "Texto
  alternativo da imagem" — útil para SEO de imagens e para quem usa leitor
  de tela. Se deixar em branco, o site continua usando o título/nome como
  antes, então nada quebra se você não preencher.

## Novidades (v6): painel de newsletter e favicon dinâmico

1. Suba `app/` inteira e `public/index.php` de novo (sem migração de banco
   — a tabela `newsletter_subscribers` já existia desde antes).

O que veio de novo:

- **Painel de newsletter** (`/admin/newsletter`): agora dá pra ver todos os
  e-mails inscritos direto no admin, com data de inscrição, opção de
  remover algum e um botão de **Exportar CSV** (pra importar num serviço de
  e-mail marketing depois, tipo Mailchimp ou RD Station).
- **Contador de assinantes** no Painel principal do admin.
- **Favicon dinâmico**: agora usa automaticamente a logo cadastrada em
  Configurações, em vez de um arquivo fixo — troque a logo e o favicon
  muda junto.

## Novidades (v5): WhatsApp flutuante, Open Graph, Schema.org, sitemap dinâmico e mapa

1. Suba `app/` inteira e `public/index.php` de novo (sem migração de banco
   dessa vez — nada de coluna nova).
2. Suba também `public/assets/css/style.css` (ganhou o estilo do botão do
   WhatsApp).

O que veio de novo:

- **Botão flutuante de WhatsApp**: aparece em todas as páginas se você
  preencher o campo WhatsApp em Configurações. Já vem com uma mensagem
  pronta ("Olá! Vim pelo site... e queria fazer um pedido.").
- **Open Graph + Twitter Card**: quando alguém compartilha o link do site
  no WhatsApp, Instagram ou Twitter/X, agora aparece título, descrição e
  imagem — em vez do link cru.
- **Dados estruturados (Schema.org)**: informação invisível no código que
  ajuda o Google a entender que o site é de um restaurante, com nome,
  endereço e telefone — pode ajudar a aparecer melhor nos resultados de
  busca com o tempo.
- **`/sitemap.xml` e `/robots.txt` dinâmicos**: geram-se sozinhos toda vez
  que alguém acessa — sempre que você publica uma página ou post novo, ele
  já entra automaticamente no sitemap, sem precisar gerar nada manualmente.
  Cadastre o sitemap no Google Search Console em
  `https://seudominio.com.br/sitemap.xml`.
- **Mapa do Google** na página de Contato, usando o endereço cadastrado em
  Configurações (não precisa de chave de API, é o modo de incorporação
  simples do Google Maps).

## Novidades (v4): favicon, cores e fontes personalizáveis pelo admin

Mesma lógica de sempre pra quem já está no ar:

1. Rode `database/migration_v4.sql` no phpMyAdmin (só adiciona colunas).
2. Suba `app/` inteira e `public/index.php` de novo.
3. Suba também os arquivos **`public/favicon.ico`**, **`public/favicon-32x32.png`**
   e **`public/apple-touch-icon.png`** (novos, ficam soltos dentro de `public/`,
   junto com o `index.php`) — são o ícone do site baseado na sua logo.
4. Suba **`public/assets/css/style.css`** também (não muda nada essencial,
   mas garante que está tudo sincronizado).

O que veio de novo:

- **Favicon**: o ícone do site (aba do navegador, favoritos, atalho no
  celular) já sai pronto, gerado a partir da sua logo.
- **Cores personalizáveis pelo admin**: em Configurações → "Cores do site",
  4 seletores de cor (clique e escolha visualmente) controlam a paleta
  inteira do site — fundo escuro, cor principal dos botões/destaques, cor
  secundária e fundo claro das páginas.
- **Fontes personalizáveis pelo admin**: em Configurações → "Fontes do
  site", escolha a fonte dos títulos e a fonte do texto entre 15 opções
  populares do Google Fonts — o site troca sozinho, sem precisar editar
  nenhum CSS.

## Sobre os nomes e preços dos hambúrgueres

Os 6 hambúrgueres em destaque na home (Big Turbinado, Big Musa, Big Duplo,
Big Trend, Big Monster Bacon, Smash One) estão com nomes, descrições e
preços de exemplo, usando as fotos que você enviou. Você pode editar tudo
isso a qualquer momento em **Destaques da Home**, no admin.

## Sobre o e-mail do formulário de contato

**Se as respostas/mensagens não estiverem chegando no e-mail do destinatário,
é quase sempre porque a função `mail()` nativa do PHP está sendo bloqueada ou
filtrada como spam pela hospedagem** — isso é muito comum em cPanel.

A solução é preencher os campos de **SMTP em Configurações** com um e-mail de
verdade da sua hospedagem (ex: `contato@bighausbistro.com.br`, criado em
Contas de E-mail no cPanel):
- **Servidor SMTP**: geralmente `mail.seudominio.com.br` (confirme em Contas
  de E-mail → Configurar Cliente de E-mail, no cPanel)
- **Porta**: `587` (com Segurança = TLS) ou `465` (com Segurança = SSL)
- **Usuário**: o e-mail completo (ex: `contato@bighausbistro.com.br`)
- **Senha**: a senha dessa caixa de e-mail

Assim que esses campos estiverem preenchidos, o site passa a enviar
autenticado por esse e-mail — muito mais confiável do que o `mail()` puro.
Se o SMTP falhar por qualquer motivo, o site tenta o `mail()` nativo como
último recurso, então nada quebra.

Todas as mensagens (inclusive as de interesse em franquia) ficam salvas em
**Mensagens** no admin, mesmo que o e-mail falhe.

## Testes realizados neste ambiente

Desta vez consegui rodar o site de ponta a ponta com um banco de dados
real (MariaDB) e um servidor PHP local, e testei:

- Todas as páginas públicas carregando sem erro (Início, A Casa, Franquia,
  Blog, post de blog, Contato).
- Login do admin (senha certa e errada), sessão protegendo o painel.
- Envio dos formulários de Contato, Franquia ("Fale com o chef") e
  Newsletter — com gravação correta no banco.
- Criação de página, post e depoimento pelo admin, e a página nova
  aparecendo corretamente no site.
- Sintaxe de todos os arquivos PHP validada com `php -l`.

Ainda assim, sempre vale testar o fluxo completo assim que subir para a
hospedagem de verdade — configurações de PHP e MySQL variam entre
provedores. Qualquer erro, é só me mandar a mensagem que ajudo a resolver.

## Próximos passos que você pode querer

- Trocar a senha do admin no primeiro acesso.
- Revisar/ajustar nomes e preços dos hambúrgueres em Destaques da Home.
- Conferir o link do cardápio digital (iFood) em Configurações.
- Trocar as fotos por fotos profissionais suas quando tiver.
- Publicar novos posts do blog quando quiser.
