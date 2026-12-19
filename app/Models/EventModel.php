<?php
namespace App\Models;

use App\Core\Model;
use PDO;

class EventModel extends Model {
    protected $table = 'events';
    protected $createdAtColumn = 'created_at';
    protected $updatedAtColumn = 'updated_at';

    /**
     * Événements d'un utilisateur
     */
    public function findByUser($userId) {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE proprietaire_id = :uid ORDER BY created_at DESC");
        $stmt->bindParam(':uid', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Trouver par URL personnalisée
     */
    public function findByUrl($url) {
        return $this->findOneWhere(['url_personnalisee' => $url]);
    }

    /**
     * Vérifier si une URL est disponible
     */
    public function isUrlAvailable($url, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM events WHERE url_personnalisee = :url";
        $params = [':url' => $url];
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()->total === 0;
    }

    /**
     * Obtenir les statistiques d'un événement
     *
     * Les données RSVP sont stockées en JSON : calcul en PHP pour rester
     * compatible avec MySQL et SQLite (sans fonctions JSON SQL).
     */
    public function getStats($eventId) {
        $stats = [
            'total_invites'              => 0,
            'confirmes'                  => 0,
            'refuses'                    => 0,
            'en_attente'                 => 0,
            'peut_etre'                  => 0,
            'taux_reponse'               => 0,
            'total_personnes_confirmees' => 0,
            'allergies'                  => 0,
            'hebergement'                => 0,
            'transport'                  => 0,
            'presents'                   => 0,
        ];

        $stmt = $this->db->prepare(
            "SELECT statut_rsvp, rsvp_data_json, is_present FROM guests WHERE event_id = :eid"
        );
        $stmt->execute([':eid' => $eventId]);
        $rows = $stmt->fetchAll();

        $statutKeys = [
            'confirme'   => 'confirmes',
            'refuse'     => 'refuses',
            'en_attente' => 'en_attente',
            'peut_etre'  => 'peut_etre',
        ];

        foreach ($rows as $row) {
            $stats['total_invites']++;
            $statut = (string)$row->statut_rsvp;

            if (isset($statutKeys[$statut])) {
                $stats[$statutKeys[$statut]]++;
            }

            if (!empty($row->is_present)) {
                $stats['presents']++;
            }

            $rsvp = [];
            if (!empty($row->rsvp_data_json)) {
                $decoded = json_decode($row->rsvp_data_json, true);
                if (is_array($decoded)) {
                    $rsvp = $decoded;
                }
            }

            if ($statut === 'confirme') {
                $stats['total_personnes_confirmees'] += (int)($rsvp['nombre_personnes'] ?? 1);
            }
            if (!empty($rsvp['allergie'])) {
                $stats['allergies']++;
            }
            if (!empty($rsvp['besoin_hebergement'])) {
                $stats['hebergement']++;
            }
            if (!empty($rsvp['besoin_transport'])) {
                $stats['transport']++;
            }
        }

        $responded = $stats['confirmes'] + $stats['refuses'] + $stats['peut_etre'];
        $stats['taux_reponse'] = $stats['total_invites'] > 0
            ? round(($responded / $stats['total_invites']) * 100, 1)
            : 0;

        return $stats;
    }

    /**
     * Statistiques RSVP par jour
     */
    public function getRsvpByDay($eventId) {
        $stmt = $this->db->prepare("
            SELECT DATE(updated_at) as jour, COUNT(*) as total 
            FROM guests 
            WHERE event_id = :eid AND statut_rsvp != 'en_attente'
            GROUP BY DATE(updated_at) 
            ORDER BY jour ASC
        ");
        $stmt->execute([':eid' => $eventId]);
        return $stmt->fetchAll();
    }

    /**
     * Statistiques menus (calcul en PHP, compatible MySQL + SQLite)
     */
    public function getMenuStats($eventId) {
        $stmt = $this->db->prepare(
            "SELECT rsvp_data_json FROM guests WHERE event_id = :eid AND rsvp_data_json IS NOT NULL"
        );
        $stmt->execute([':eid' => $eventId]);

        $counts = [];
        foreach ($stmt->fetchAll() as $row) {
            $rsvp = json_decode((string)$row->rsvp_data_json, true);
            if (!is_array($rsvp) || !array_key_exists('menu', $rsvp) || $rsvp['menu'] === null) {
                continue;
            }
            $menu = (string)$rsvp['menu'];
            $counts[$menu] = ($counts[$menu] ?? 0) + 1;
        }

        $results = [];
        foreach ($counts as $menu => $total) {
            $results[] = (object)['menu' => $menu, 'total' => $total];
        }
        return $results;
    }

    /**
     * Obtenir des données JSON spécifiques
     */
    public function getJsonData($eventId, $column) {
       $stmt = $this->db->prepare("SELECT $column FROM events WHERE id = :eid");
       $stmt->execute([':eid' => $eventId]);
       $res = $stmt->fetch();
       return $res && $res->$column ? json_decode($res->$column, true) ?? [] : [];
    }

    /**
     * Sauvegarder des données JSON
     */
    public function saveJsonData($eventId, $column, $arrayData) {
       $json = json_encode($arrayData);
       $stmt = $this->db->prepare("UPDATE events SET $column = :json WHERE id = :eid");
       return $stmt->execute([':json' => $json, ':eid' => $eventId]);
    }

    /**
     * Incrémenter les visites
     */
    public function incrementVisites($eventId) {
        $this->execute("UPDATE events SET nombre_visites = nombre_visites + 1 WHERE id = :id", [':id' => $eventId]);
    }

    /**
     * Récupérer les paramètres avancés (JSON) d'un événement
     */
    public function getSettings($eventId) {
        $settings = $this->getJsonData($eventId, 'settings_json');
        return is_array($settings) ? $settings : [];
    }

    /**
     * Fusionner et sauvegarder les paramètres avancés d'un événement
     */
    public function saveSettings($eventId, $newSettings) {
        $settings = $this->getSettings($eventId);
        $settings = array_merge($settings, $newSettings);
        return $this->saveJsonData($eventId, 'settings_json', $settings);
    }

    /**
     * Vérifier si une section est visible sur la page publique
     */
    public function isSectionVisible($event, $section) {
        $column = 'is_' . $section . '_visible';
        if (is_object($event)) {
            if (!isset($event->$column) || $event->$column === null) return true;
            return (bool)$event->$column;
        }
        return true;
    }
}
