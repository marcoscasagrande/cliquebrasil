# Licença por domínio

A trava só liga quando existe `app/Core/license_public.pem`. Ela fecha o painel e o robô;
o site público continua no ar.

## Uma vez só (no seu computador ou servidor, nunca no do cliente)

    php tools/licenca.php criar-chaves

Cria a chave privada na sua pasta de usuário (`licenca-chave-privada.pem`) e a pública em
`app/Core/license_public.pem`. **Faça cópia da privada** e nunca a envie a ninguém.

## Para cada venda (e para o seu próprio site)

    php tools/licenca.php gerar dominiodocliente.com.br
    php tools/licenca.php gerar dominiodocliente.com.br 365

O segundo formato vence em 365 dias. Copie o código gerado e cole no painel do cliente,
em **Licença**.

## O que entregar ao cliente

O sistema com o `license_public.pem` dentro e **sem** a pasta `tools`.

## Limite

Quem tem acesso aos arquivos PHP consegue remover a conferência. Para uma proteção mais forte,
codifique os arquivos (ionCube, SourceGuardian) ou hospede o sistema você mesmo.
