# Licença por domínio

A trava liga quando a chave pública é gravada dentro de `app/Core/License.php`. Sem uma
chave válida para o domínio, o site inteiro fica fora do ar; só o painel abre, para colar a chave.

## Uma vez só (no seu computador ou servidor, nunca no do cliente)

    php tools/licenca.php criar-chaves

Cria a chave privada na sua pasta de usuário (`licenca-chave-privada.pem`) e grava a pública
em `app/Core/License.php`. **Faça cópia da privada**, nunca a envie a ninguém, e faça commit do
`License.php` alterado para que toda cópia já saia bloqueada.

## Para cada venda (e para o seu próprio site)

    php tools/licenca.php gerar dominiodocliente.com.br
    php tools/licenca.php gerar dominiodocliente.com.br 365

O segundo formato vence em 365 dias. Copie o código gerado e cole no painel do cliente,
em **Licença**.

## O que entregar ao cliente

O sistema com o `License.php` já gravado e **sem** a pasta `tools`.

## Limite

Quem tem acesso aos arquivos PHP consegue remover a conferência. Para uma proteção mais forte,
codifique os arquivos (ionCube, SourceGuardian) ou hospede o sistema você mesmo.
