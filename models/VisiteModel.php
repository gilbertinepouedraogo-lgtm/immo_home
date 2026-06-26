<?php
require_once dirname(__DIR__) . '/core/Model.php';

class VisiteModel extends Model {
    protected string $table = 'demandes_visite';

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO demandes_visite (client_id, propriete_id, agent_id, date_souhaitee, heure_souhaitee, message)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['client_id'], $data['propriete_id'], $data['agent_id'] ?? null,
                $data['date_souhaitee'], $data['heure_souhaitee'] ?? null, $data['message'] ?? null
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function getByClient(int $clientId): array {
        return $this->db->fetchAll(
            "SELECT dv.*, p.titre AS propriete_titre, p.type AS propriete_type,
                    ph.chemin_fichier AS photo_principale
             FROM demandes_visite dv
             JOIN proprietes p ON p.id = dv.propriete_id
             LEFT JOIN photos_proprietes ph ON ph.propriete_id = p.id AND ph.est_principale = 1
             WHERE dv.client_id = ?
             ORDER BY dv.date_creation DESC",
            [$clientId]
        );
    }

    public function getByAgent(int $agentId): array {
        return $this->db->fetchAll(
            "SELECT dv.*, p.titre AS propriete_titre,
                    u.nom AS client_nom, u.prenom AS client_prenom, u.telephone AS client_tel
             FROM demandes_visite dv
             JOIN proprietes p ON p.id = dv.propriete_id
             JOIN utilisateurs u ON u.id = dv.client_id
             WHERE dv.agent_id = ?
             ORDER BY dv.date_creation DESC",
            [$agentId]
        );
    }

    public function updateStatut(int $id, string $statut, string $motif = ''): void {
        $this->db->query(
            "UPDATE demandes_visite SET statut = ?, motif_refus = ?, date_modification = NOW() WHERE id = ?",
            [$statut, $motif, $id]
        );
    }

    public function getStatsParMois(): array {
        return $this->db->fetchAll(
            "SELECT DATE_FORMAT(date_creation, '%Y-%m') AS mois, COUNT(*) AS total
             FROM demandes_visite
             WHERE date_creation >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY mois
             ORDER BY mois"
        );
    }
}
