# Layouts da página inicial

Cada pasta aqui dentro é um layout completo e independente da home. O admin
escolhe qual layout usar em **Configurações → Modelo da Home** — a lista lá
é gerada automaticamente a partir das pastas que existem aqui, então não
precisa mexer em código pra "ativar" um layout novo depois de criado.

Layouts que já vêm prontos:

| Pasta        | Nome no admin      | Ideia                                            |
|--------------|---------------------|---------------------------------------------------|
| `classico/`  | Clássico             | Post em destaque + grade de posts recentes        |
| `revista/`   | Revista              | Destaque grande + lista lateral de mais lidas      |
| `colunas/`   | 3 Colunas            | Uma coluna por categoria, lado a lado              |
| `carrossel/` | Carrossel + Abas     | Carrossel de destaques no topo + abas por categoria|
| `compacto/`  | Lista Compacta       | Mural denso de notícias                            |

## Estrutura de cada pasta

Cada layout tem só dois arquivos:

```
app/Views/layouts/{seu-layout}/
  hero.php   <- o "topo" da home: banner, chamada principal, destaque de abertura
  home.php   <- o resto do conteúdo da home (o que vem depois do topo)
```

- **`hero.php` é opcional.** Se o layout já abre com algo visualmente forte
  (o `revista` e o `carrossel` fazem isso — veja como exemplo), o `hero.php`
  pode ficar vazio ou nem existir. O dispatcher (`app/Views/home.php`) só
  inclui esse arquivo se ele existir.
- **`home.php` é obrigatório.** É o arquivo que sempre roda.

O que **não** fica dentro da pasta do layout, porque é compartilhado pelo
site inteiro (home, blog, contato, todas as páginas):

- `app/Views/partials/header.php` — menu/topo do site (nav, logo, busca)
- `app/Views/partials/footer.php` — rodapé do site
- `public/assets/css/style.css` — CSS do site inteiro
- `public/assets/js/main.js` — JS do site inteiro

Isso é proposital: se o header/footer mudassem por layout, o menu ficaria
inconsistente dependendo de qual modelo de home tá ativo. Se um layout que
você baixar tiver um header/footer com visual bem diferente, o caminho é
trazer esses estilos pro `style.css` global (ou criar classes novas lá) em
vez de duplicar o header/footer por dentro do layout.

## Variáveis disponíveis dentro de `hero.php` e `home.php`

Essas variáveis já chegam prontas (vêm do `HomeController`):

- `$page` — array com os dados da página "index" (title, subtitle, content, hero_image, image_alt)
- `$settings` — array com as configurações do site (site_name, tagline, colors, etc.)
- `$banners` — array de banners ativos cadastrados em `/admin/banners` (pode vir vazio)
- `$featured` — destaques cadastrados (FeaturedItem)
- `$testimonials` — depoimentos cadastrados
- `$latestPosts` — últimos posts publicados (só vem preenchido se o layout não for "classico")
- `$categories` — todas as categorias do blog (idem)
- `$categoryPosts` — array `[id_da_categoria => posts]` com os posts mais recentes de cada categoria (idem)

Se o seu layout precisar de algum dado que não está nessa lista, é só
adicionar no `HomeController::index()` (`app/Controllers/HomeController.php`).

## Como adicionar um layout pronto que você baixou (ex: "News", "Classificados")

Você programa, então o processo é direto:

1. **Crie a pasta**: `app/Views/layouts/news/` (o nome da pasta é o "slug"
   que vai aparecer salvo no banco quando esse layout for escolhido).

2. **Separe o HTML baixado em duas partes**:
   - Tudo que for o **topo/banner/chamada principal** → vira `news/hero.php`
   - Tudo que vier **depois disso** (grade de posts, seções, etc.) → vira `news/home.php`
   - Se o template baixado já tiver um header/footer embutido, **não** copie
     eles pra cá — aproveite só o CSS/estrutura visual e aplique no
     `partials/header.php` / `partials/footer.php` globais, ou peça ajuda
     pra separar isso se preferir.

3. **Troque os caminhos estáticos** do HTML original pelos caminhos do projeto:
   - `<img src="images/foto.jpg">` → `<img src="<?= BASE_URL ?>/uploads/foto.jpg">` (ou use `$post['featured_image']`, `$page['hero_image']`, etc.)
   - Links internos (`href="index.html"`) → `<?= BASE_URL ?>/`
   - CSS/JS do template baixado: extraia as classes/regras que quiser manter
     e cole no fim de `public/assets/css/style.css` (dá pra colocar um
     comentário tipo `/* ---- Layout: News ---- */` pra separar visualmente).

4. **Troque o conteúdo estático (texto fixo do template) pelas variáveis do PHP**
   — por exemplo, onde o HTML baixado tinha um título fixo tipo
   `<h1>Breaking News</h1>`, troque por `<h1><?= htmlspecialchars($page['title']) ?></h1>`,
   e onde tinha uma lista de posts fixa no HTML, troque pelo `foreach ($latestPosts as $post)`
   (dá uma olhada em `revista/home.php` ou `compacto/home.php` pra copiar o padrão
   de como cada post é montado — título, link, imagem, data, resumo).

5. **Teste**: acesse `/admin/configuracoes`, o layout "news" já vai aparecer
   sozinho na lista (com um nome genérico) porque a pasta existe e tem
   `home.php`. Selecione, salve, e veja a home.

6. (Opcional) Dê um nome bonito pro layout no seletor do admin: edite o
   array `$layoutInfo` em `app/Views/admin/settings/index.php` e adicione
   `'news' => ['News', 'Descrição curta do layout.'],`.

Se travar em alguma parte específica (ex: replicar um efeito visual do
template baixado), me chama com o trecho de HTML/CSS que quer usar que eu
te ajudo a adaptar pro padrão do projeto.
