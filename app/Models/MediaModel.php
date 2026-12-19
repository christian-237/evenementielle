<?php
namespace App\Models;

use App\Core\Model;

class MediaModel extends Model {
    protected $table = 'media';
    protected $createdAtColumn = 'created_at';

    public function findByEvent($eventId, $album = null) {
        $sql = "SELECT * FROM media WHERE event_id = :eid";
        $params = [':eid' => $eventId];
        if ($album) {
            $sql .= " AND album_nom = :album";
            $params[':album'] = $album;
        }
        $sql .= " AND statut = 'approuve' ORDER BY ordre ASC, created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAlbums($eventId) {
        $stmt = $this->db->prepare("SELECT album_nom, COUNT(*) as total FROM media WHERE event_id = :eid GROUP BY album_nom ORDER BY album_nom");
        $stmt->execute([':eid' => $eventId]);
        return $stmt->fetchAll();
    }

    public function findPendingByEvent($eventId) {
        return $this->findWhere(['event_id' => $eventId, 'statut' => 'en_attente'], 'created_at DESC');
    }
}
