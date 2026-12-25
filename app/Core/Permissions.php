<?php

namespace App\Core;

/**
 * Controle de acesso por seção do menu lateral do admin.
 *
 * - "master" (só um por site) sempre tem acesso a tudo, e é o único
 *   que gerencia usuários e configura as permissões de cada um.
 * - Sem nenhuma permissão customizada configurada, um usuário segue o
 *   comportamento padrão de sempre: "admin" acessa tudo (exceto
 *   Usuários, que é exclusivo do master), "editor" acessa só conteúdo.
 * - Quando o master configura permissões pra alguém, esse usuário passa
 *   a enxergar SÓ as seções marcadas — nada além disso.
 */
class Permissions
{
    public const SECTIONS = [
        'visitas'       => 'Visitas',
        'paginas'       => 'Páginas',
        'blog'          => 'Postagens',
        'categorias'    => 'Categorias',
        'destaques'     => 'Destaques da Home',
        'equipe'        => 'Equipe',
        'fornecedores'  => 'Fornecedores',
        'banners'       => 'Banners',
        'depoimentos'   => 'Depoimentos',
        'mensagens'     => 'Mensagens',
        'newsletter'    => 'Newsletter',
        'backups'       => 'Backups',
        'logs'          => 'Log de Ações',
        'configuracoes' => 'Configurações',
        'auto_news'     => 'Notícias Automáticas',
        'diagnostico'   => 'Diagnóstico do Site',
        'midia'         => 'Biblioteca de mídia',
        'somente_rascunho' => 'Redator: só salva rascunho (marque junto com Postagens/Páginas)',
    ];

    /** Seções que, sem permissão customizada, só "admin" (e "master") acessam por padrão */
    private const DEFAULT_ADMIN_ONLY = ['visitas', 'newsletter', 'backups', 'logs', 'configuracoes', 'auto_news', 'diagnostico'];

    public static function hasCustom(int $userId): bool
    {
        $stmt = Database::pdo()->prepare('SELECT 1 FROM user_section_permissions WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        return (bool) $stmt->fetch();
    }

    public static function getUserSections(int $userId): array
    {
        $stmt = Database::pdo()->prepare('SELECT section_key FROM user_section_permissions WHERE user_id = ?');
        $stmt->execute([$userId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function setUserSections(int $userId, array $sections): void
    {
        $pdo = Database::pdo();
        $pdo->prepare('DELETE FROM user_section_permissions WHERE user_id = ?')->execute([$userId]);

        $stmt = $pdo->prepare('INSERT INTO user_section_permissions (user_id, section_key) VALUES (?, ?)');
        foreach ($sections as $section) {
            if (array_key_exists($section, self::SECTIONS)) {
                $stmt->execute([$userId, $section]);
            }
        }
    }

    /** Redator: escreve, mas quem publica é outra pessoa. O master nunca é limitado. */
    public static function draftOnly(?array $user): bool
    {
        if (!$user || ($user['role'] ?? '') === 'master') {
            return false;
        }
        return in_array('somente_rascunho', self::getUserSections((int) $user['id']), true);
    }

    public static function can(?array $user, string $section): bool
    {
        if (!$user) {
            return false;
        }

        if (($user['role'] ?? '') === 'master') {
            return true;
        }

        $userId = (int) ($user['id'] ?? 0);

        if (self::hasCustom($userId)) {
            return in_array($section, self::getUserSections($userId), true);
        }

        if (($user['role'] ?? '') === 'admin') {
            return true;
        }

        // editor sem permissão customizada: acessa tudo, exceto o que é admin-only por padrão
        return !in_array($section, self::DEFAULT_ADMIN_ONLY, true);
    }
}
