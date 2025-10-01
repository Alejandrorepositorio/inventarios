<?php
require_once __DIR__ . "/../conexion.php";
// Configurar headers para API REST
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight requests (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Iniciar sesión PHP
session_start();

/**
 * Función para enviar respuesta JSON
 * @param array $data Datos a enviar
 * @param int $status_code Código de estado HTTP
 */
function sendResponse($data, $status_code = 200) {
    http_response_code($status_code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Función para validar email
 * @param string $email Email a validar
 * @return bool True si es válido, false si no
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Función para validar contraseña
 * @param string $clave Contraseña a validar
 * @return array ['valida' => bool, 'mensaje' => string]
 */
function validarClave($clave) {
    if (strlen($clave) < 6) {
        return [
            'valida' => false,
            'mensaje' => 'La contraseña debe tener al menos 6 caracteres'
        ];
    }
    return ['valida' => true, 'mensaje' => ''];
}

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse([
        'success' => false,
        'error' => 'Método no permitido. Use POST'
    ], 405);
}

// Obtener datos JSON del cuerpo de la petición
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validar que se recibieron datos JSON válidos
if (json_last_error() !== JSON_ERROR_NONE) {
    sendResponse([
        'success' => false,
        'error' => 'JSON inválido: ' . json_last_error_msg()
    ], 400);
}

// Obtener acción desde parámetro GET
$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch ($action) {
        
        // ============================================
        // ENDPOINT: REGISTRO DE USUARIO
        // ============================================
        case 'register':
            // Validar campos requeridos
            if (empty($data['nombre']) || empty($data['email']) || empty($data['clave'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'Campos requeridos: nombre, email, clave'
                ], 400);
            }
            
            // Extraer y sanitizar datos
            $nombre = trim($data['nombre']);
            $email = trim(strtolower($data['email']));
            $clave = $data['clave'];
            $rol = isset($data['rol']) ? $data['rol'] : 'empleado';
            
            // Validar formato de email
            if (!validarEmail($email)) {
                sendResponse([
                    'success' => false,
                    'error' => 'Formato de email inválido'
                ], 400);
            }
            
            // Validar contraseña
            $validacionClave = validarClave($clave);
            if (!$validacionClave['valida']) {
                sendResponse([
                    'success' => false,
                    'error' => $validacionClave['mensaje']
                ], 400);
            }
            
            // Validar rol
            if (!in_array($rol, ['admin', 'empleado'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'Rol inválido. Debe ser "admin" o "empleado"'
                ], 400);
            }
            
            // Verificar si el email ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                sendResponse([
                    'success' => false,
                    'error' => 'El email ya está registrado'
                ], 409);
            }
            
            // Hash de la contraseña con bcrypt (seguro)
            $claveHash = password_hash($clave, PASSWORD_DEFAULT);
            
            // Insertar nuevo usuario en la base de datos
            $stmt = $pdo->prepare("
                INSERT INTO usuarios (nombre, email, clave, rol) 
                VALUES (?, ?, ?, ?)
            ");
            
            $stmt->execute([$nombre, $email, $claveHash, $rol]);
            
            // Obtener ID del usuario recién creado
            $userId = $pdo->lastInsertId();
            
            // Enviar respuesta exitosa
            sendResponse([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'user_id' => $userId,
                'user' => [
                    'id' => $userId,
                    'nombre' => $nombre,
                    'email' => $email,
                    'rol' => $rol
                ]
            ], 200);
            break;
        
        // ============================================
        // ENDPOINT: INICIO DE SESIÓN
        // ============================================
        case 'login':
            // Validar campos requeridos
            if (empty($data['email']) || empty($data['clave'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'Campos requeridos: email, clave'
                ], 400);
            }
            
            // Extraer y sanitizar datos
            $email = trim(strtolower($data['email']));
            $clave = $data['clave'];
            
            // Validar formato de email
            if (!validarEmail($email)) {
                sendResponse([
                    'success' => false,
                    'error' => 'Formato de email inválido'
                ], 400);
            }
            
            // Buscar usuario por email con prepared statement (seguridad)
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar si el usuario existe y la contraseña es correcta
            if (!$user || !password_verify($clave, $user['clave'])) {
                sendResponse([
                    'success' => false,
                    'error' => 'Error en la autenticación. Email o contraseña incorrectos'
                ], 401);
            }
            
            // Generar token de sesión simple (timestamp + user_id)
            $token = base64_encode($user['id'] . ':' . time() . ':' . bin2hex(random_bytes(16)));
            
            // Guardar usuario en sesión PHP
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email'],
                'rol' => $user['rol']
            ];
            $_SESSION['token'] = $token;
            
            // Enviar respuesta exitosa con datos del usuario (sin la contraseña)
            sendResponse([
                'success' => true,
                'message' => 'Autenticación satisfactoria',
                'user' => [
                    'id' => $user['id'],
                    'nombre' => $user['nombre'],
                    'email' => $user['email'],
                    'rol' => $user['rol'],
                    'fecha_registro' => $user['fecha_registro']
                ],
                'token' => $token
            ], 200);
            break;
        
        // ============================================
        // ACCIÓN NO VÁLIDA
        // ============================================
        default:
            sendResponse([
                'success' => false,
                'error' => 'Acción no válida. Use action=register o action=login'
            ], 400);
            break;
    }
    
} catch (PDOException $e) {
    // Error de base de datos
    sendResponse([
        'success' => false,
        'error' => 'Error de base de datos',
        'details' => $e->getMessage()
    ], 500);
    
} catch (Exception $e) {
    // Error general
    sendResponse([
        'success' => false,
        'error' => 'Error del servidor',
        'details' => $e->getMessage()
    ], 500);
}