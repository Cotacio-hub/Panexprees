<?php
// Configuración de la base de datos
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_de_datos = "panexpress";

// Crear conexión
$conexion = new mysqli($host, $usuario, $contrasena, $base_de_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar charset para evitar problemas con caracteres especiales
$conexion->set_charset("utf8");
?>
<?php
class Database {
    private static $instance = null;
    private $connection;
    
    // Configuración centralizada (idealmente en variables de entorno)
    private const DB_HOST = "localhost";
    private const DB_USER = "root";
    private const DB_PASS = "";
    private const DB_NAME = "panexpress";
    private const DB_CHARSET = "utf8mb4"; // Mejor que utf8 para soportar todos los caracteres

    private function __construct() {
        try {
            $this->connection = new mysqli(
                self::DB_HOST,
                self::DB_USER,
                self::DB_PASS,
                self::DB_NAME
            );
            
            if ($this->connection->connect_errno) {
                throw new Exception("Error de conexión: " . $this->connection->connect_error);
            }
            
            $this->connection->set_charset(self::DB_CHARSET);
            
        } catch (Exception $e) {
            // Loggear error (en producción) y mostrar mensaje genérico
            error_log($e->getMessage());
            die("Error al conectar con la base de datos. Por favor intente más tarde.");
        }
    }

    public static function getConnection() {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance->connection;
    }
    
    // Evita la clonación del singleton
    private function __clone() {}
}
