<?php
/**
 * API Endpoint: Autenticación de Usuarios
 * Método: POST
 * Parámetros: username, password
 * Retorna: JSON con resultado de autenticación
 */

// Headers para permitir peticiones CORS y definir tipo de contenido
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Incluir archivo de conexión
require_once 'conexion.php';

// Verificar que sea método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        "success" => false,
        "message" => "Método no permitido. Use POST"
    ]);
    exit;
}

// Obtener datos del body (JSON) o de POST tradicional
$data = json_decode(file_get_contents("php://input"), true);

// Si no viene como JSON, intentar obtener de POST tradicional
if (!$data) {
    $data = $_POST;
}

// Validar que existan los campos requeridos
if (empty($data['username']) || empty($data['password'])) {
    http_response_code(400); // Bad Request
    echo json_encode([
        "success" => false,
        "message" => "Usuario y contraseña son obligatorios"
    ]);
    exit;
}

// Extraer variables
$username = trim($data['username']);
$password = trim($data['password']);

try {
    // Conectar a la base de datos
    $conexion = new Conexion();
    $db = $conexion->conectar();
    
    // Buscar usuario
    $sql = "SELECT id, username, email FROM usuarios_api WHERE username = :username AND password = :password";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password); // En producción, usar password_verify()
    $stmt->execute();
    
    // Verificar si se encontró el usuario
    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        http_response_code(200); // OK
        echo json_encode([
            "success" => true,
            "message" => "Autenticación satisfactoria",
            "data" => [
                "id" => $usuario['id'],
                "username" => $usuario['username'],
                "email" => $usuario['email']
            ]
        ]);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "success" => false,
            "message" => "Error en la autenticación: credenciales incorrectas"
        ]);
    }
    
} catch(PDOException $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        "success" => false,
        "message" => "Error en la base de datos: " . $e->getMessage()
    ]);
}
?>