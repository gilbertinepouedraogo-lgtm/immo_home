<?php
require_once dirname(__DIR__) . '/core/Model.php';

class ProprieteModel extends Model {
    protected string $table = 'proprietes';

    /** Liste publique avec filtres */
    public function getPubliees(array $filtres = []): array {
        $sql = "SELECT p.*, u.nom AS bailleur_nom, u.prenom AS bailleur_prenom,
                       ph.chemin_fichier AS photo_principale
                FROM proprietes p
                JOIN utilisateurs u ON u.id = p.bailleur_id
                LEFT JOIN photos_proprietes ph ON ph.propriete_id = p.id AND ph.est_principale = 1
                WHERE p.statut = 'publiee'";
        $params = [];

        if (!empty($filtres['type'])) {
            $sql .= " AND p.type = ?";
            $params[] = $filtres['type'];
        }
        if (!empty($filtres['option_bien'])) {
            $sql .= " AND p.option_bien = ?";
            $params[] = $filtres['option_bien'];
        }
        if (!empty($filtres['usage_bien'])) {
            $sql .= " AND FIND_IN_SET(?, p.usage_bien) > 0";
            $params[] = $filtres['usage_bien'];
        }
        if (!empty($filtres['zone'])) {
            $sql .= " AND p.zone_geographique LIKE ?";
            $params[] = '%' . $filtres['zone'] . '%';
        }
        if (!empty($filtres['prix_max'])) {
            $sql .= " AND p.prix <= ?";
            $params[] = $filtres['prix_max'];
        }

        $sql .= " ORDER BY p.date_creation DESC";
        return $this->db->fetchAll($sql, $params);
    }

    /** Détail complet d'une propriété */
    public function getDetail(int $id): ?array {
        $propriete = $this->db->fetch(
            "SELECT p.*, u.nom AS bailleur_nom, u.prenom AS bailleur_prenom,
                    u.telephone AS bailleur_tel, u.email AS bailleur_email,
                    a.nom AS agent_nom, a.prenom AS agent_prenom
             FROM proprietes p
             JOIN utilisateurs u ON u.id = p.bailleur_id
             LEFT JOIN utilisateurs a ON a.id = p.agent_id
             WHERE p.id = ?",
            [$id]
        );
        if ($propriete) {
            $propriete['photos'] = $this->db->fetchAll(
                "SELECT * FROM photos_proprietes WHERE propriete_id = ? ORDER BY est_principale DESC",
                [$id]
            );
        }
        return $propriete;
    }

    /** Annonces d'un bailleur */
    public function getByBailleur(int $bailleurId): array {
        return $this->db->fetchAll(
            "SELECT p.*, ph.chemin_fichier AS photo_principale
             FROM proprietes p
             LEFT JOIN photos_proprietes ph ON ph.propriete_id = p.id AND ph.est_principale = 1
             WHERE p.bailleur_id = ?
             ORDER BY p.date_creation DESC",
            [$bailleurId]
        );
    }

    /** Annonces en attente (pour agent) */
    public function getEnAttente(): array {
        return $this->db->fetchAll(
            "SELECT p.*, u.nom AS bailleur_nom, u.prenom AS bailleur_prenom,
                    ph.chemin_fichier AS photo_principale
             FROM proprietes p
             JOIN utilisateurs u ON u.id = p.bailleur_id
             LEFT JOIN photos_proprietes ph ON ph.propriete_id = p.id AND ph.est_principale = 1
             WHERE p.statut = 'en_attente'
             ORDER BY p.date_creation ASC"
        );
    }

    /** Toutes les annonces (manager) */
    public function getTout(): array {
        return $this->db->fetchAll(
            "SELECT p.*, u.nom AS bailleur_nom, u.prenom AS bailleur_prenom,
                    ph.chemin_fichier AS photo_principale
             FROM proprietes p
             JOIN utilisateurs u ON u.id = p.bailleur_id
             LEFT JOIN photos_proprietes ph ON ph.propriete_id = p.id AND ph.est_principale = 1
             ORDER BY p.date_creation DESC"
        );
    }

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO proprietes (bailleur_id, titre, description, type, usage_bien, option_bien,
              zone_geographique, superficie, prix, statut)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['bailleur_id'], $data['titre'], $data['description'],
                $data['type'], $data['usage_bien'], $data['option_bien'],
                $data['zone_geographique'], $data['superficie'] ?? null,
                $data['prix'], $data['statut'] ?? 'en_attente'
            ]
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
        $this->db->query("UPDATE proprietes SET " . implode(', ', $fields) . " WHERE id = ?", $values);
    }

    public function delete(int $id): void {
        $this->db->query("DELETE FROM proprietes WHERE id = ?", [$id]);
    }

    public function addPhoto(int $proprieteId, string $chemin, bool $principale = false): void {
        if ($principale) {
            $this->db->query(
                "UPDATE photos_proprietes SET est_principale = 0 WHERE propriete_id = ?",
                [$proprieteId]
            );
        }
        $this->db->query(
            "INSERT INTO photos_proprietes (propriete_id, chemin_fichier, est_principale) VALUES (?, ?, ?)",
            [$proprieteId, $chemin, $principale ? 1 : 0]
        );
    }

    /** Stats pour dashboard manager */
    public function getStats(): array {
        $parType = $this->db->fetchAll(
            "SELECT type, COUNT(*) as total FROM proprietes WHERE statut = 'publiee' GROUP BY type"
        );
        $enAttente = $this->count("statut = 'en_attente'");
        $total = $this->count();
        return compact('parType', 'enAttente', 'total');
    }

    /** Dernières annonces publiées */
    public function getDernieres(int $limite = 6): array {
        return $this->db->fetchAll(
            "SELECT p.*, ph.chemin_fichier AS photo_principale
             FROM proprietes p
             LEFT JOIN photos_proprietes ph ON ph.propriete_id = p.id AND ph.est_principale = 1
             WHERE p.statut = 'publiee'
             ORDER BY p.date_creation DESC
             LIMIT ?",
            [$limite]
        );
    }
}
