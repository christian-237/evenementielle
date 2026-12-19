<?php
namespace App\Models;

use App\Core\Model;

class GuestbookModel extends Model {
    protected $table = 'guestbook';
    protected $createdAtColumn = 'created_at';

    /**
     * Messages d'un événement (publics ou tous pour l'administration)
     */
    public function findByEvent($eventId, $onlyPublic = true) {
        $sql = "SELECT gb.*, g.prenom AS guest_prenom, g.nom AS guest_nom
                FROM guestbook gb
                LEFT JOIN guests g ON g.id = gb.guest_id
                WHERE gb.event_id = :eid";
        if ($onlyPublic) {
            $sql .= " AND gb.is_public = 1";
        }
        $sql .= " ORDER BY gb.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':eid' => $eventId]);
        return $stmt->fetchAll();
    }

    /**
     * Compter les messages d'un événement
     */
    public function countByEvent($eventId) {
        return (int)$this->count(['event_id' => $eventId]);
    }

    /**
     * Basculer la visibilité publique d'un message
     */
    public function toggleVisibility($id) {
        $entry = $this->findById($id);
        if (!$entry) return false;
        return $this->update($id, ['is_public' => $entry->is_public ? 0 : 1]);
    }
}
