<?php

namespace App\Core;

/** Histórico de versões de textos, em arquivos (não altera o banco). */
class History
{
    private const LIMIT = 20;
    private const FIELDS = ['title', 'subtitle', 'excerpt', 'content'];

    private static function dir(string $type, int $id): string
    {
        return ROOT_PATH . "/storage/versions/{$type}-{$id}";
    }

    /** Guarda como o texto está agora, antes de ser alterado. */
    public static function save(string $type, int $id, array $row, string $author): void
    {
        $dir = self::dir($type, $id);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            return; // sem permissão de escrita: salva o texto normalmente, só sem histórico
        }
        $data = array_intersect_key($row, array_flip(self::FIELDS));
        $data += ['saved_at' => date('Y-m-d H:i:s'), 'author' => $author];
        @file_put_contents($dir . '/' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.json', json_encode($data));
        foreach (array_slice(self::files($type, $id), self::LIMIT) as $old) {
            @unlink($old);
        }
    }

    private static function files(string $type, int $id): array
    {
        $files = glob(self::dir($type, $id) . '/*.json') ?: [];
        rsort($files);
        return $files;
    }

    public static function all(string $type, int $id): array
    {
        $versions = [];
        foreach (self::files($type, $id) as $file) {
            if ($data = json_decode((string) file_get_contents($file), true)) {
                $versions[basename($file, '.json')] = $data;
            }
        }
        return $versions;
    }
}
