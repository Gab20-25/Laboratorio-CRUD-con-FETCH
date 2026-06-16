<?php
/**
 * Clase DB - Conexión segura a MySQL usando PDO
 */
class DB {
    private static $instancia = null;
    private $conexion;

    private $host     = 'localhost';
    private $dbname   = 'productosdb';
    private $usuario  = 'root';
    private $password = '';
    private $charset  = 'utf8';

    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $this->conexion = new PDO($dsn, $this->usuario, $this->password, $opciones);
        } catch (PDOException $e) {
            header("Content-Type: application/json");
            echo json_encode(["success" => false, "message" => "Error de conexión: " . $e->getMessage()]);
            exit;
        }
    }

    public static function getInstance(): DB {
        if (self::$instancia === null) {
            self::$instancia = new DB();
        }
        return self::$instancia;
    }

    public function insertSeguro(string $sql, array $params = []): int {
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return (int) $this->conexion->lastInsertId();
    }

    public function updateSeguro(string $sql, array $params = []): int {
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function query(string $sql, array $params = []): array {
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
?>