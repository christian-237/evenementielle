<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Helpers;
use PDO;

class GuestModel extends Model {
    protected $table = 'guests';
    protected $createdAtColumn = 'created_at';
    protected $updatedAtColumn = 'updated_at';

    /**
     * Invités d'un événement
     *
     * Les champs RSVP/table sont extraits du JSON en PHP pour rester
     * compatible avec MySQL et SQLite.
     */
    public function findByEvent($eventId, $filters = []) {
        $sql = "SELECT g.* FROM guests g WHERE g.event_id = :eid";
        $params = [':eid' => $eventId];

        if (!empty($filters['statut_rsvp'])) {
            $sql .= " AND g.statut_rsvp = :statut";
            $params[':statut'] = $filters['statut_rsvp'];
        }
        if (!empty($filters['categorie'])) {
            $sql .= " AND g.categorie = :cat";
            $params[':cat'] = $filters['categorie'];
        }
        if (!empty($filters['cote'])) {
            $sql .= " AND g.cote = :cote";
            $params[':cote'] = $filters['cote'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (g.nom LIKE :search OR g.prenom LIKE :search OR g.email LIKE :search OR g.telephone LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY g.nom ASC, g.prenom ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            $rsvp = [];
            if (!empty($row->rsvp_data_json)) {
                $decoded = json_decode($row->rsvp_data_json, true);
                if (is_array($decoded)) {
                    $rsvp = $decoded;
                }
            }

            $table = [];
            if (!empty($row->table_assignment)) {
                $decoded = json_decode($row->table_assignment, true);
                if (is_array($decoded)) {
                    $table = $decoded;
                }
            }

            $row->rsvp_reponse  = $rsvp['reponse'] ?? null;
            $row->rsvp_personnes = $rsvp['nombre_personnes'] ?? null;
            $row->rsvp_menu     = $rsvp['menu'] ?? null;
            $row->rsvp_allergie = $rsvp['allergie'] ?? null;
            $row->table_id      = $table['table_id'] ?? null;
            $row->table_nom     = $table['table_nom'] ?? null;
        }

        return $rows;
    }

    /**
     * Trouver par code d'invitation
     */
    public function findByCode($code) {
        $stmt = $this->db->prepare("
            SELECT g.*, e.nom as event_nom, e.type as event_type, e.date_debut, e.lieu as event_lieu,
                   e.theme, e.couleur_primaire, e.couleur_secondaire, e.photo_couverture,
                   e.url_personnalisee, e.date_limite_rsvp, e.statut as event_statut
            FROM guests g
            JOIN events e ON g.event_id = e.id
            WHERE g.code_invitation = :code
        ");
        $stmt->execute([':code' => $code]);
        return $stmt->fetch();
    }

    /**
     * Générer un code unique
     */
    public function generateUniqueCode() {
        do {
            $code = Helpers::generateInvitationCode();
            $existing = $this->findOneWhere(['code_invitation' => $code]);
        } while ($existing);
        return $code;
    }

    /**
     * Import CSV
     */
    public function importCsv($eventId, $filePath) {
        $handle = fopen($filePath, 'r');
        if (!$handle) return ['success' => false, 'message' => 'Impossible d\'ouvrir le fichier'];

        $headers = fgetcsv($handle, 0, ';');
        if (!$headers) {
            fclose($handle);
            return ['success' => false, 'message' => 'Fichier vide'];
        }

        // Nettoyer les headers (BOM, espaces)
        $headers = array_map(function($h) {
            return strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $h)));
        }, $headers);

        $imported = 0;
        $errors = [];
        $row = 1;

        while (($data = fgetcsv($handle, 0, ';')) !== false) {
            $row++;
            $record = array_combine($headers, $data);
            
            if (empty($record['nom']) || empty($record['prenom'])) {
                $errors[] = "Ligne {$row}: Nom ou prénom manquant";
                continue;
            }

            try {
                $this->create([
                    'event_id'        => $eventId,
                    'nom'             => trim($record['nom'] ?? ''),
                    'prenom'          => trim($record['prenom'] ?? ''),
                    'telephone'       => trim($record['telephone'] ?? ''),
                    'email'           => trim($record['email'] ?? ''),
                    'categorie'       => trim($record['categorie'] ?? 'ami'),
                    'cote'            => in_array($record['cote'] ?? '', ['marie', 'mariee', 'neutre']) ? $record['cote'] : 'neutre',
                    'nombre_places'   => (int)($record['nombre_places'] ?? 1),
                    'code_invitation' => $this->generateUniqueCode(),
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Ligne {$row}: " . $e->getMessage();
            }
        }

        fclose($handle);
        return ['success' => true, 'imported' => $imported, 'errors' => $errors];
    }

    /**
     * Catégories par événement
     */
    public function getCategories($eventId) {
        $stmt = $this->db->prepare("SELECT DISTINCT categorie FROM guests WHERE event_id = :eid ORDER BY categorie");
        $stmt->execute([':eid' => $eventId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
