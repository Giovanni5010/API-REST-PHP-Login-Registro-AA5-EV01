<?php
/**
 * Clase de conexión a base de datos MySQL
 * Configuración para el proyecto de API
 */
class Conexion {
    private $host = "localhost";
    private $port = "3307"; // Tu puerto personalizado
    private $db = "seguritech_v1";
    private $user = "seguri_user";
    private $pass = "SeguriTech123!";
    private $conexion;

    /**
     * Establece la conexión con la base de datos
     * @return PDO conexión a la base de datos
     */
    public function conectar() {
        try {
            $this->conexion = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->db};charset=utf8",
                $this->user,
                $this->pass
            );
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conexion;
        } catch(PDOException $e) {
            die(json_encode([
                "success" => false,
                "message" => "Error de conexión: " . $e->getMessage()
            ]));
        }
    }
}
?>