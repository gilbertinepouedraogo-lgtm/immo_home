<?php
require_once dirname(__DIR__) . '/core/Model.php';

class FavoriModel extends Model {
    protected string $table = 'favoris';

    public function toggle(int $clientId, int $proprieteId): bool {
        $exists = $this->db->fetch(
            "SELECT id FROM favoris WHERE client_id = ? AND propriete_id = ?",
            [$clientId, $proprieteId]
        );
        if ($exists) {
            $this->db->query(
                "DELETE FROM favoris WHERE client_id = ? AND propriete_id = ?",
                [$clientId, $proprieteId]
            );
            return false; // retiré
        } else {
            $this->db->query(
                "INSERT INTO favoris (client_id, propriete_id) VALUES (?, ?)",
                [$clientId, $proprieteId]
            );
            return true; // ajouté
        }
    }

    public function isFavori(int $clientId, int $proprieteId): bool {
        return $this->db->fetch(
            "SELECT id FROM favoris WHERE client_id = ? AND propriete_id = ?",
            [$clientId, $proprieteId]
        ) !== null;
    }

    public function getByClient(int $clientId): array {
        return $this->db->fetchAll(
            "SELECT p.*, ph.chemin_fichier AS photo_principale
             FROM favoris f
             JOIN proprietes p ON p.id = f.propriete_id
             LEFT JOIN photos_proprietes ph ON ph.propriete_id = p.id AND ph.est_principale = 1
             WHERE f.client_id = ? AND p.statut = 'publiee'
             ORDER BY f.date_ajout DESC",
            [$clientId]
        );
    }
}
