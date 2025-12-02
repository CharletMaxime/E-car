<?php

namespace Database;

use Config\Config;
use Exception;
use PDO;

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    /**
     * Constructor
     * Connection to our database
     * @throws Exception
     * @author Maxime Charlet
     */
    private function __construct()
    {
        try {
            // There, the address to access to our database
            $this->pdo = new PDO(Config::get('dsn'), Config::get('user'), Config::get('pass'));
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Instance of database
     * @return self
     * @author Maxime CHARLET
     */
    public static function getInstance(): Database
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Request for the database
     * @param $stmt
     * @return bool
     * @author Maxime CHARLET
     */
    public function query($stmt): bool
    {
        $request = $this->pdo->query($stmt);
        $datas = $request->fetchAll(PDO::FETCH_ASSOC);
        return $datas;
    }

    /**
     * Request prepared
     * @param $stmt // request
     * @param array $attributes value of a parameter in the database that we want to search
     * @param bool $hasOne get one value if true or all values if false
     * @return array|false
     * @author Maxime CHARLET
     */
    public function prepare($stmt, array $attributes, bool $hasOne = false): false|array
    {
        // Prepare the request
        $statement = $this->pdo->prepare($stmt);
        // Execute the request with attributes
        $statement->execute($attributes);

        //Decide of the fetch mode
        $statement->setFetchMode(PDO::FETCH_ASSOC);
        if ($hasOne) {
            $datas = $statement->fetch(PDO::FETCH_ASSOC);
        } else {
            $datas = $statement->fetchAll(PDO::FETCH_ASSOC);
        }
        return $datas;
    }

    /**
     * getter of $pdo
     * @return PDO
     * @author Maxime CHARLET
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * setter of $pdo
     * @param $pdo
     * @return void
     * @author Maxime CHARLET
     */
    public function setPdo($pdo): void
    {
        $this->pdo = $pdo;
    }

    /**
     * Retrieve the last ID insert in database
     * @return false|string
     * @author Maxime CHARLET
     */
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
}