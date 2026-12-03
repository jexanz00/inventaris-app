<?php

declare(strict_types=1);

namespace App\Modules\Users\Models;

use App\Config\Database as DbConfig;
use App\Core\Database;
use PDO;

final class DatabaseBackupModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getDatabaseSummary(): array
    {
        $stmt = $this->db->prepare(
            'SELECT TABLE_NAME AS table_name,
                    TABLE_ROWS AS approx_rows,
                    ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024, 2) AS size_kb
             FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = :schema
             ORDER BY TABLE_NAME ASC'
        );
        $stmt->execute(['schema' => DbConfig::NAME]);

        return $stmt->fetchAll();
    }

    /**
     * Menulis dump SQL seluruh tabel dan isinya langsung ke stream resource.
     *
     * @param resource $stream
     */
    public function streamSqlDump($stream): void
    {
        $dbName = DbConfig::NAME;
        $generatedAt = date('Y-m-d H:i:s');

        $header = <<<SQL
-- ==========================================================
-- Backup Database: {$dbName}
-- Waktu Ekspor   : {$generatedAt} WIB
-- Generator      : InventarisPro Pure PHP 8.5 PDO Dumper
-- ==========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET FOREIGN_KEY_CHECKS = 0;


SQL;
        fwrite($stream, $header);

        // Urutan eksplisit untuk menjaga hierarki relasi Foreign Key
        $orderedTables = ['users', 'kategori', 'barang', 'transaksi_stok'];
        $existingTables = $this->db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

        // Gabungkan tabel berurutan dengan tabel tambahan lain jika ada di masa depan
        $tables = array_values(array_unique(array_merge(
            array_intersect($orderedTables, $existingTables),
            $existingTables
        )));

        foreach ($tables as $table) {
            $safeTable = str_replace('`', '``', (string) $table);

            fwrite($stream, "-- ----------------------------------------------------------\n");
            fwrite($stream, "-- Struktur tabel `{$safeTable}`\n");
            fwrite($stream, "-- ----------------------------------------------------------\n\n");
            fwrite($stream, "DROP TABLE IF EXISTS `{$safeTable}`;\n");

            $createStmt = $this->db->query("SHOW CREATE TABLE `{$safeTable}`")->fetch(PDO::FETCH_ASSOC);
            $createSql = $createStmt['Create Table'] ?? '';
            fwrite($stream, $createSql . ";\n\n");

            $dataStmt = $this->db->query("SELECT * FROM `{$safeTable}`");
            $firstRow = $dataStmt->fetch(PDO::FETCH_ASSOC);

            if ($firstRow === false) {
                fwrite($stream, "-- Tidak ada data pada tabel `{$safeTable}`\n\n");
                continue;
            }

            $columns = array_keys($firstRow);
            $escapedCols = array_map(
                static fn(string $col): string => '`' . str_replace('`', '``', $col) . '`',
                $columns
            );
            $columnList = implode(', ', $escapedCols);

            fwrite($stream, "-- Data untuk tabel `{$safeTable}`\n");

            $batch = [];
            $batchSize = 100;
            $row = $firstRow;

            do {
                $values = [];
                foreach ($columns as $col) {
                    $val = $row[$col];
                    if ($val === null) {
                        $values[] = 'NULL';
                    } elseif (is_int($val) || is_float($val)) {
                        $values[] = (string) $val;
                    } else {
                        $values[] = $this->db->quote((string) $val);
                    }
                }
                $batch[] = '(' . implode(', ', $values) . ')';

                if (count($batch) >= $batchSize) {
                    fwrite(
                        $stream,
                        "INSERT INTO `{$safeTable}` ({$columnList}) VALUES\n" . implode(",\n", $batch) . ";\n"
                    );
                    $batch = [];
                }
            } while (($row = $dataStmt->fetch(PDO::FETCH_ASSOC)) !== false);

            if (!empty($batch)) {
                fwrite(
                    $stream,
                    "INSERT INTO `{$safeTable}` ({$columnList}) VALUES\n" . implode(",\n", $batch) . ";\n"
                );
            }

            fwrite($stream, "\n");
        }

        fwrite($stream, "SET FOREIGN_KEY_CHECKS = 1;\n");
    }
}