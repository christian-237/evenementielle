<?php
namespace App\Core;

use App\Config\Database;
use PDO;

class Model {
    protected $db;
    protected $table;

    /**
     * Colonnes d'horodatage gérées automatiquement (null = désactivé).
     * MySQL le faisait via DEFAULT / ON UPDATE ; on le fait en PHP pour
     * garantir le même comportement avec SQLite et le bon fuseau horaire.
     */
    protected $createdAtColumn = null;
    protected $updatedAtColumn = null;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Date/heure locale au format SQL (fuseau défini par l'application).
     */
    protected function now(): string {
        return date('Y-m-d H:i:s');
    }

    /**
     * Attache une valeur avec le type PDO adapté (NULL, entier, booléen, texte).
     */
    protected function bindValue($stmt, string $placeholder, $value): void {
        if ($value === null) {
            $stmt->bindValue($placeholder, null, PDO::PARAM_NULL);
        } elseif (is_bool($value)) {
            $stmt->bindValue($placeholder, $value ? 1 : 0, PDO::PARAM_INT);
        } elseif (is_int($value)) {
            $stmt->bindValue($placeholder, $value, PDO::PARAM_INT);
        } else {
            $stmt->bindValue($placeholder, (string)$value);
        }
    }

    /**
     * Obtenir tous les enregistrements
     */
    public function findAll($orderBy = 'id DESC') {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY {$orderBy}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtenir par ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Rechercher par condition
     */
    public function findWhere($conditions, $orderBy = 'id DESC', $limit = null) {
        $where = [];
        $params = [];
        foreach ($conditions as $key => $value) {
            $where[] = "{$key} = :{$key}";
            $params[":{$key}"] = $value;
        }
        $sql = "SELECT * FROM {$this->table} WHERE " . implode(' AND ', $where) . " ORDER BY {$orderBy}";
        if ($limit) $sql .= " LIMIT {$limit}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Trouver un seul enregistrement
     */
    public function findOneWhere($conditions) {
        $results = $this->findWhere($conditions, 'id DESC', 1);
        return $results ? $results[0] : null;
    }

    /**
     * Compter les enregistrements
     */
    public function count($conditions = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "{$key} = :{$key}";
                $params[":{$key}"] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()->total;
    }

    /**
     * Insérer un enregistrement
     */
    public function create($data) {
        if ($this->createdAtColumn !== null && !array_key_exists($this->createdAtColumn, $data)) {
            $data[$this->createdAtColumn] = $this->now();
        }
        if ($this->updatedAtColumn !== null && !array_key_exists($this->updatedAtColumn, $data)) {
            $data[$this->updatedAtColumn] = $this->now();
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        
        $stmt = $this->db->prepare($sql);
        foreach ($data as $key => $value) {
            $this->bindValue($stmt, ":{$key}", $value);
        }
        $stmt->execute();
        return $this->db->lastInsertId();
    }

    /**
     * Mettre à jour un enregistrement
     */
    public function update($id, $data) {
        if ($this->updatedAtColumn !== null && !array_key_exists($this->updatedAtColumn, $data)) {
            $data[$this->updatedAtColumn] = $this->now();
        }

        if (empty($data)) {
            return true;
        }

        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = :{$key}";
        }
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        foreach ($data as $key => $value) {
            $this->bindValue($stmt, ":{$key}", $value);
        }
        return $stmt->execute();
    }

    /**
     * Supprimer un enregistrement
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Paginer les résultats
     */
    public function paginate($page = 1, $perPage = 20, $conditions = [], $orderBy = 'id DESC') {
        $offset = ($page - 1) * $perPage;
        $total = $this->count($conditions);
        
        $sql = "SELECT * FROM {$this->table}";
        $params = [];
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "{$key} = :{$key}";
                $params[":{$key}"] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $sql .= " ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return [
            'data'        => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }

    /**
     * Exécuter une requête SQL brute
     */
    public function raw($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Exécuter une requête SQL sans retour (INSERT, UPDATE, DELETE)
     */
    public function execute($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
