<?php

declare(strict_types=1);

namespace common\components\db;

use yii\db\Connection;

/**
 * Turns integer key columns into BIGINT and adds missing indexes, for migrations.
 * Foreign keys that touch a widened column are dropped first and re-created afterwards with the same rules.
 * Tables, columns and indexes that do not exist (yet) are skipped, so one definition works on a fresh and on an old database.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class KeyWidener
{
    public function __construct(private readonly Connection $db)
    {
    }

    /**
     * @param array<string, string[]> $columns table name without prefix => column names
     */
    public function widen(array $columns): void
    {
        $targets = $this->existingTargets($columns);
        $keys = $this->affectedForeignKeys($targets);
        foreach ($keys as $key) {
            $this->exec(sprintf('ALTER TABLE `%s` DROP FOREIGN KEY `%s`', $key['table'], $key['name']));
        }
        foreach ($targets as [$table, $column]) {
            $this->modify($table, $column);
        }
        foreach ($keys as $key) {
            $this->exec(sprintf(
                'ALTER TABLE `%s` ADD CONSTRAINT `%s` FOREIGN KEY (%s) REFERENCES `%s` (%s) ON DELETE %s ON UPDATE %s',
                $key['table'], $key['name'], $this->list($key['columns']), $key['ref_table'], $this->list($key['ref_columns']), $key['delete'], $key['update']
            ));
        }
    }

    /**
     * @param array<string, string[]> $indexes table name without prefix => [index name => column names]
     */
    public function index(array $indexes): void
    {
        foreach ($indexes as $table => $definitions) {
            $full = $this->db->tablePrefix . $table;
            foreach ($definitions as $name => $columns) {
                if ($this->tableHas($full, $columns) && !$this->indexExists($full, $name)) {
                    $this->exec(sprintf('ALTER TABLE `%s` ADD INDEX `%s` (%s)', $full, $name, $this->list($columns)));
                }
            }
        }
    }

    /**
     * @return array<string, array{0:string,1:string}> "table.column" => [table, column]
     */
    private function existingTargets(array $columns): array
    {
        $targets = [];
        foreach ($columns as $table => $names) {
            $full = $this->db->tablePrefix . $table;
            foreach ($names as $name) {
                $this->tableHas($full, [$name]) && $targets["$full.$name"] = [$full, $name];
            }
        }
        return $targets;
    }

    /**
     * @return list<array{name:string,table:string,columns:string[],ref_table:string,ref_columns:string[],update:string,delete:string}>
     */
    private function affectedForeignKeys(array $targets): array
    {
        $rows = $this->db->createCommand(
            'SELECT k.CONSTRAINT_NAME n, k.TABLE_NAME t, k.COLUMN_NAME c, k.REFERENCED_TABLE_NAME rt, k.REFERENCED_COLUMN_NAME rc, r.UPDATE_RULE ur, r.DELETE_RULE dr'
            . ' FROM information_schema.KEY_COLUMN_USAGE k'
            . ' JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND r.TABLE_NAME = k.TABLE_NAME'
            . ' WHERE k.TABLE_SCHEMA = DATABASE() AND k.REFERENCED_TABLE_NAME IS NOT NULL ORDER BY k.TABLE_NAME, k.CONSTRAINT_NAME, k.ORDINAL_POSITION'
        )->queryAll();
        $keys = [];
        foreach ($rows as $row) {
            $id = $row['t'] . '.' . $row['n'];
            $keys[$id] ??= ['name' => $row['n'], 'table' => $row['t'], 'columns' => [], 'ref_table' => $row['rt'], 'ref_columns' => [], 'update' => $row['ur'], 'delete' => $row['dr'], 'touched' => false];
            $keys[$id]['columns'][] = $row['c'];
            $keys[$id]['ref_columns'][] = $row['rc'];
            $keys[$id]['touched'] = $keys[$id]['touched'] || isset($targets[$row['t'] . '.' . $row['c']]) || isset($targets[$row['rt'] . '.' . $row['rc']]);
        }
        return array_values(array_filter($keys, static fn (array $key): bool => $key['touched']));
    }

    private function modify(string $table, string $column): void
    {
        $row = $this->db->createCommand(
            'SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, COLUMN_COMMENT FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c',
            [':t' => $table, ':c' => $column]
        )->queryOne();
        if (!$row || str_starts_with(strtolower((string)$row['COLUMN_TYPE']), 'bigint')) {
            return;
        }
        $sql = sprintf('ALTER TABLE `%s` MODIFY `%s` BIGINT%s %s', $table, $column, str_contains(strtolower((string)$row['COLUMN_TYPE']), 'unsigned') ? ' UNSIGNED' : '', $row['IS_NULLABLE'] === 'YES' ? 'NULL' : 'NOT NULL');
        # 12072026 Keep the default, auto increment and comment of the old definition.
        $row['COLUMN_DEFAULT'] !== null && $sql .= ' DEFAULT ' . $this->db->quoteValue($row['COLUMN_DEFAULT']);
        str_contains(strtolower((string)$row['EXTRA']), 'auto_increment') && $sql .= ' AUTO_INCREMENT';
        $row['COLUMN_COMMENT'] !== '' && $sql .= ' COMMENT ' . $this->db->quoteValue($row['COLUMN_COMMENT']);
        $this->exec($sql);
    }

    private function tableHas(string $table, array $columns): bool
    {
        $found = $this->db->createCommand(
            'SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME IN (' . implode(',', array_map([$this->db, 'quoteValue'], $columns)) . ')',
            [':t' => $table]
        )->queryScalar();
        return (int)$found === count($columns);
    }

    private function indexExists(string $table, string $name): bool
    {
        return (bool)$this->db->createCommand(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND INDEX_NAME = :i LIMIT 1',
            [':t' => $table, ':i' => $name]
        )->queryScalar();
    }

    private function list(array $columns): string
    {
        return implode(', ', array_map(static fn (string $c): string => "`$c`", $columns));
    }

    private function exec(string $sql): void
    {
        $this->db->createCommand($sql)->execute();
    }
}
