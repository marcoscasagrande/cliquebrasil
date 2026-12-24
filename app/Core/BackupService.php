<?php

namespace App\Core;

/**
 * Gera um backup (.sql) do banco de dados usando apenas PDO — funciona
 * em qualquer hospedagem, mesmo quando o comando mysqldump não está
 * disponível para o PHP (comum em hospedagem compartilhada).
 */
class BackupService
{
    public static function dump(): string
    {
        $pdo = Database::pdo();
        $sql = "-- Backup gerado automaticamente em " . date('Y-m-d H:i:s') . "\n";
        $sql .= "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";

        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $sql .= "-- Estrutura da tabela `{$table}`\n";
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";

            $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch();
            $sql .= $createRow['Create Table'] . ";\n\n";

            $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(\PDO::FETCH_ASSOC);

            if ($rows) {
                $sql .= "-- Dados da tabela `{$table}`\n";
                $columns = array_keys($rows[0]);
                $columnList = '`' . implode('`, `', $columns) . '`';

                foreach ($rows as $row) {
                    $values = array_map(function ($value) use ($pdo) {
                        return $value === null ? 'NULL' : $pdo->quote((string) $value);
                    }, $row);

                    $sql .= "INSERT INTO `{$table}` ({$columnList}) VALUES (" . implode(', ', $values) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $sql;
    }

    /** Salva o dump em disco e apaga backups mais antigos que $keepDays dias */
    public static function saveToFile(string $dir, int $keepDays = 14): string
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $dir . '/backup-' . date('Y-m-d-His') . '.sql';
        file_put_contents($filename, self::dump());

        self::cleanupOldBackups($dir, $keepDays);

        return $filename;
    }

    private static function cleanupOldBackups(string $dir, int $keepDays): void
    {
        $cutoff = time() - ($keepDays * 86400);

        foreach (glob($dir . '/backup-*.sql') ?: [] as $file) {
            if (filemtime($file) < $cutoff) {
                @unlink($file);
            }
        }
    }
}
