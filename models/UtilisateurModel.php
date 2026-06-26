<?php
require_once dirname(__DIR__) . '/core/Model.php';

class UtilisateurModel extends Model {
    protected string $table = 'utilisateurs';

    public function findByEmail(string $email): ?array {
        return $this->db->fetch("SELECT * FROM utilisateurs WHERE email = ?", [$email]);
    }

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$data['nom'], $data['prenom'], $data['email'],
             $data['telephone'] ?? null, $data['mot_de_passe'], $data['role']]
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void {
        $fields = [];
        $values = [];
        foreach ($data as $key => $val) {
            $fields[] = "$key = ?";
            $values[] = $val;
        }
        $values[] = $id;
        $this->db->query("UPDATE utilisateurs SET " . implode(', ', $fields) . " WHERE id = ?", $values);
    }

    public function delete(int $id): void {
        $this->db->query("DELETE FROM utilisateurs WHERE id = ?", [$id]);
    }

    public function getByRole(string $role): array {
        return $this->db->fetchAll("SELECT * FROM utilisateurs WHERE role = ? ORDER BY nom", [$role]);
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT id, nom, prenom, email, telephone, role, statut, date_creation
             FROM utilisateurs ORDER BY role, nom"
        );
    }

    public function emailExists(string $email, int $excludeId = 0): bool {
        $result = $this->db->fetch(
            "SELECT id FROM utilisateurs WHERE email = ? AND id != ?",
            [$email, $excludeId]
        );
        return $result !== null;
    }

    /** Affectation client-agent */
    public function affecter(int $clientId, int $agentId, int $managerId): void {
        // Désactiver ancienne affectation
        $this->db->query(
            "UPDATE affectations SET est_active = 0 WHERE client_id = ?",
            [$clientId]
        );
        // Nouvelle affectation
        $this->db->query(
            "INSERT INTO affectations (client_id, agent_id, manager_id) VALUES (?, ?, ?)",
            [$clientId, $agentId, $managerId]
        );
    }

    public function getAgentDuClient(int $clientId): ?array {
        return $this->db->fetch(
            "SELECT u.* FROM utilisateurs u
             JOIN affectations a ON a.agent_id = u.id
             WHERE a.client_id = ? AND a.est_active = 1",
            [$clientId]
        );
    }

    public function getClientsDeAgent(int $agentId): array {
        return $this->db->fetchAll(
            "SELECT u.* FROM utilisateurs u
             JOIN affectations a ON a.client_id = u.id
             WHERE a.agent_id = ? AND a.est_active = 1
             ORDER BY u.nom",
            [$agentId]
        );
    }
}
