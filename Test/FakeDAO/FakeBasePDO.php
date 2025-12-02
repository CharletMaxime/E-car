<?php

namespace Test\FakeDAO;

use PDO;
use PDOException;
use RuntimeException;

abstract class FakeBasePDO
{
    private ?PDO $db = null;
    public function getDb(): PDO
    {
        if ($this->db === null) {
            if (!extension_loaded('pdo_sqlite')) {
                throw new RuntimeException('L’extension PDO_SQLite est nécessaire pour utiliser FakeBasePDO.');
            }

            try {
                $this->db = new PDO('sqlite:' . __DIR__ . '/db/FakeDB.db');
                $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                throw new PDOException("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }

        return $this->db;
    }
}
