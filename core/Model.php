<?php
// ============================================================
// IMMO HOME - Classe Model de base
// ============================================================

require_once __DIR__ . '/Database.php';

abstract class Model {
    protected Database $db;
    protected string $table;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
    }

    public function findAll(string $where = '', array $params = [], string $order = ''): array {
        $sql = "SELECT * FROM {$this->table}";
        if ($where) $sql .= " WHERE $where";
        if ($order) $sql .= " ORDER BY $order";
        return $this->db->fetchAll($sql, $params);
    }

    public function count(string $where = '', array $params = []): int {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($where) $sql .= " WHERE $where";
        $result = $this->db->fetch($sql, $params);
        return (int)($result['total'] ?? 0);
    }

    /** Échappe les sorties HTML pour éviter XSS */
    protected function e(string $str): string {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
}
