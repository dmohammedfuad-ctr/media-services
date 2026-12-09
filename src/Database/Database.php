<?php
/**
 * Database.php
 * Package: Database
 *
 * Singleton class: the only object that holds the connection to MySQL.
 * Every other class gets the connection by calling Database::getInstance().
 */
class Database
{
    /** the single object of this class */
    private static ?Database $instance = null;

    private PDO $pdo;
    private string $host;
    private string $dbName;
    private string $username;

    /** Private constructor: nobody outside can write "new Database()". */
    private function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';
        $this->host     = $config['db_host'];
        $this->dbName   = $config['db_name'];
        $this->username = $config['db_user'];

        $dsn = "mysql:host={$this->host};port={$config['db_port']};dbname={$this->dbName};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $this->username, $config['db_pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    private function __clone() {}

    /** Creates the object the first time, and returns the same object every time. */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    /** Runs a SELECT with prepared parameters and returns all rows. */
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Runs INSERT / UPDATE / DELETE and returns the number of affected rows. */
    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    public function beginTransaction(): void { $this->pdo->beginTransaction(); }
    public function commit(): void           { $this->pdo->commit(); }
    public function rollback(): void         { $this->pdo->rollBack(); }
}