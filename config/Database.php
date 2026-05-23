<?php

class Database
{
    private $host = "localhost";
    private $db_name = "blog_poo";
    private $username = "root";
    private $password = "Gra26ce10";
    private $port = "3306";
    private $connection = null;

    public function __construct()
    {
        $this->connect();
    }

    private function connect()
    {
        try {

            // DSN avec différentes configurations possibles
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8";

            // PDO corrigé
            $this->connection = new PDO(
                $dsn,
                $this->username,
                $this->password
            );

            // Gestion des erreurs
            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            // Mode FETCH_ASSOC
            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            // Connexion réussie - message de débogage désactivé pour production

        } catch (PDOException $e) {
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }

    public function getConnection()
    {
        return $this->connection;
    }
}
