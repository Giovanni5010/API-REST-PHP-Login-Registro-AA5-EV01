<?php
/**
 * API Endpoint: Registro de Usuarios
 * Método: POST
 * Parámetros: username, password, email
 * Retorna: JSON con resultado de la operación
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
$email = isset($data['email']) ? trim($data['email']) : null;

try {
    // Conectar a la base de datos
    $conexion = new Conexion();
    $db = $conexion->conectar();
    
    // Verificar si el usuario ya existe
    $sqlCheck = "SELECT id FROM usuarios_api WHERE username = :username";
    $stmtCheck = $db->prepare($sqlCheck);
    $stmtCheck->bindParam(':username', $username);
    $stmtCheck->execute();
    
    if ($stmtCheck->rowCount() > 0) {
        http_response_code(409); // Conflict
        echo json_encode([
            "success" => false,
            "message" => "El usuario ya existe"
        ]);
        exit;
    }
    
    // Insertar nuevo usuario
    $sql = "INSERT INTO usuarios_api (username, password, email) VALUES (:username, :password, :email)";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password); // En producción, usar password_hash()
    $stmt->bindParam(':email', $email);
    
    if ($stmt->execute()) {
        http_response_code(201); // Created
        echo json_encode([
            "success" => true,
            "message" => "Usuario registrado exitosamente",
            "data" => [
                "id" => $db->lastInsertId(),
                "username" => $username
            ]
        ]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode([
            "success" => false,
            "message" => "Error al registrar usuario"
        ]);
    }
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error en la base de datos: " . $e->getMessage()
    ]);
}
?>