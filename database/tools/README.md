# Migração do site antigo pro Clique Brasil

O que está nesta pasta:

- **`import_legacy_edicao.php`** — o script que fez a conversão. Já rodei
  ele com o `edicao.sql` que você me mandou; os arquivos abaixo são o
  resultado, prontos pra usar.
- **`legacy_import.sql`** — importe isso no phpMyAdmin do site Clique
  Brasil **depois** de já ter rodado o `schema.sql` normal. Ele cria as
  categorias que faltam, cria contas de autor (sem uso de login — só pra
  manter a assinatura "Por Fulano" nas matérias) e insere as 2018 matérias.
- **`legacy_images_report.csv`** — uma planilha com uma linha por matéria
  que tinha imagem: onde ela estava no site antigo (`caminho_antigo_completo`)
  e o nome exato que o arquivo precisa ter quando você reenviar
  (`nome_do_arquivo_novo_esperado`).

## Já importei antes — preciso resetar o banco de novo?

**Depende do que mudou desde a sua última importação:**

- Se foi só a **correção do caminho da imagem** (essa rodada mais
  recente) e você **já tinha rodado a versão com os slugs certos**:
  **não precisa resetar nada.** Use o `legacy_image_paths_fix.sql` —
  ele só faz `UPDATE` no campo da imagem de cada matéria (localizando
  pelo slug, que não mudou), sem apagar ou duplicar nada. Só importar
  esse arquivo no phpMyAdmin e pronto.

- Se você ainda está numa versão **anterior à correção dos slugs**
  (import antigo, com URLs tipo `Efcs1rFN8sCS`): aí sim precisa do
  processo completo — rodar o `DELETE` (explicado mais abaixo) e
  reimportar o `legacy_import.sql` inteiro.

## Correção mais recente: caminho da imagem

Corrigi mais uma coisa: agora o campo "imagem de destaque" de cada
matéria usa **a mesma pasta e nome de arquivo exatos do site antigo**
(só troca `fotos/` por `uploads/`) — não inventa mais um nome baseado
na slug. Isso porque os nomes de arquivo do site antigo eram gerados
por um sistema (tipo token/hash), e não dava pra recriar isso na mão.

Agora, pra recuperar as fotos, é só copiar a pasta `fotos/` inteira do
site antigo pra dentro de `public/uploads/` no site novo — sem
renomear nada, sem precisar ir matéria por matéria.

Também aumentei o limite da coluna que guarda esse caminho (de 255
pra 500 caracteres) — um punhado de matérias tinha caminho mais comprido
que o limite antigo permitia. Rode `database/migration_v26.sql` (ou
importe o `legacy_image_paths_fix.sql`, que já inclui esse ajuste
automaticamente).



Descobri que **1631 das 2018 matérias** do site antigo tinham, no lugar de
uma URL descritiva, um código aleatório (tipo `Efcs1rFN8sCS`) — resultado
de como o sistema antigo gerava links pra parte das matérias. Isso fazia
o slug (e o nome do arquivo de imagem esperado) sair parecendo aleatório
também, tipo `1twkkoypbeip.jpg`.

Corrigi o script pra **detectar automaticamente** esse padrão e, só
nesses casos, gerar um slug de verdade a partir do título da matéria
(as ~380 que já tinham uma URL boa e descritiva continuam exatamente
como estavam, sem mudar nada). O CSV agora tem uma coluna a mais,
`slug_regenerado_do_titulo`, que mostra `sim` ou `não` pra cada linha,
caso você queira conferir.

Se você já tinha importado a versão anterior do `legacy_import.sql`,
**apague antes as matérias importadas** e só depois rode essa versão
nova — como o slug mudou pra 1631 matérias, rodar por cima sem apagar
vai criar posts duplicados (um com a URL antiga aleatória, outro com a
nova), já que o `INSERT IGNORE` só evita duplicar quando a slug é
exatamente igual.

Forma rápida de apagar só o que veio da migração (não mexe nos posts
de exemplo nem em nada que você criou manualmente depois): no
phpMyAdmin, vá em SQL e rode:

```sql
DELETE FROM posts WHERE id IN (
  SELECT id FROM (SELECT id FROM posts WHERE author_id IN (
    SELECT id FROM admin_users WHERE username LIKE 'legado_%'
  )) AS x
);
```

Isso apaga todo post cujo autor seja um dos "legado_..." criados pela
migração — ou seja, exatamente as 2018 matérias importadas.



- **2018 matérias**: título, resumo, texto completo (o HTML foi limpo,
  removendo o `<!DOCTYPE html><html>...` que o editor antigo salvava em
  volta de cada texto), categoria, autor, destaque, e status (as que
  estavam marcadas como "não publicar" no site antigo viraram rascunho
  aqui também, não sumiram).
- **77 categorias novas**, criadas a partir de tudo que existia no site
  antigo (política, justiça, polícia, curiosidade, etc. — bem mais que as
  4 que o Clique Brasil tinha antes). Você pode renomear, mesclar ou
  apagar qualquer uma delas depois pelo admin, é só um ponto de partida.
- **7 autores**, um pra cada assinatura diferente que existia no site
  antigo (Drronan, Xico Nery, Michel Garcia, etc.). Essas contas têm senha
  aleatória — ninguém consegue logar com elas, servem só pra aparecer o
  nome certo em "Por Fulano" nas matérias.
- **As slugs (URLs) das matérias foram mantidas iguais ao site antigo**,
  então se alguém tinha o link salvo ou se o Google já indexou essas
  páginas, elas continuam funcionando no mesmo endereço.

## O que NÃO foi migrado (de propósito)

- **As imagens em si.** O arquivo `.sql` que você me mandou só tem texto —
  as fotos ficam em arquivos separados no servidor antigo, que eu não
  tenho acesso. É por isso que existe o CSV: ele te diz exatamente qual
  arquivo buscar (via FTP ou gerenciador de arquivos do cPanel do site
  antigo) e qual nome dar pra ele quando enviar pro site novo.

## Como usar o CSV pra recuperar as imagens (versão simplificada)

Boa notícia: descobri que dá pra fazer isso **sem renomear nenhum arquivo**.

Cada matéria migrada já vem com o campo "imagem de destaque" apontando
pro **mesmo caminho exato que era no site antigo**, só trocando a pasta
`fotos/` pela `uploads/`. Por exemplo, se no site antigo a imagem estava em:

```
fotos/05OLdeOQuwmf/38af86134b65d0f10fe33d30dd76442e.jpg
```

no site novo ela precisa estar em:

```
public/uploads/05OLdeOQuwmf/38af86134b65d0f10fe33d30dd76442e.jpg
```

**Ou seja: é só copiar a pasta `fotos/` inteira do site antigo (com todas
as subpastas e nomes de arquivo exatamente como estão) pra dentro de
`public/uploads/` no site novo — via FTP ou o gerenciador de arquivos do
cPanel.** Não precisa renomear nada, não precisa ir matéria por matéria.
Assim que os arquivos estiverem lá, as 2009 fotos aparecem sozinhas.

O CSV (`legacy_images_report.csv`) continua útil como conferência — mostra
o caminho antigo e o caminho novo lado a lado, caso quiser confirmar que
bateu tudo certo depois de copiar.

## Rodando de novo (se precisar)

Se quiser reprocessar (por exemplo, se me mandar uma versão mais nova do
`edicao.sql`), o script está documentado no topo do próprio arquivo PHP.
Resumo: importe o `.sql` antigo num banco MySQL separado, ajuste as
constantes `SOURCE_*` no topo do script com o nome desse banco, e rode
`php import_legacy_edicao.php`.
