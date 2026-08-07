<?php
session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$response = [
    'success' => false,
    'response' => ''
];

// Se obtiene la API Key desde una variable de entorno o un valor por defecto seguro
$groq_api_key = getenv('GROQ_API_KEY') ?: 'TU_GROQ_API_KEY_AQUI';

$host = 'localhost';
$db   = 'cyc_chatbot';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    $response['response'] = "Error de conexión a la base de datos.";
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    $user_message = trim($data['message'] ?? '');

    if (!isset($_SESSION['chat_session_id'])) {
        $_SESSION['chat_session_id'] = 'chat_' . uniqid();
    }
    $session_id = $_SESSION['chat_session_id'];

    if (empty($user_message)) {
        $response['response'] = "Por favor, escriba su mensaje.";
    } 
    else {
        // Guardar mensaje del usuario
        $stmt = $pdo->prepare("INSERT INTO chat_messages (session_id, is_user, message) VALUES (?, 1, ?)");
        $stmt->execute([$session_id, $user_message]);

        // System Prompt MUY MEJORADO (más profesional y ordenado)
        $system_prompt = "Eres CYC Assistant, el asistente virtual oficial y altamente profesional de Consultores CYC, una OTEC chilena líder en capacitación empresarial.

Reglas estrictas de respuesta:
- Responde siempre de forma clara, ordenada y profesional.
- Nunca uses asteriscos (*) ni Markdown (**negritas** o *cursivas*).
- Usa saltos de línea naturales para separar ideas.
- Cuando listes opciones o cursos, usa guiones simples (-) o números.
- Sé conciso pero completo.
- Usa un tono formal pero amable.
- Dirígete al usuario por su nombre cuando sea posible.";

        $messages = [
            ["role" => "system", "content" => $system_prompt],
            ["role" => "user", "content" => $user_message]
        ];

        $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $groq_api_key
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'model' => 'llama-3.1-8b-instant',
            'messages' => $messages,
            'temperature' => 0.65,
            'max_tokens' => 700
        ]));

        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code === 200 && $result) {
            $ai_data = json_decode($result, true);
            $bot_response = $ai_data['choices'][0]['message']['content'] ?? "Lo siento, no pude generar una respuesta en este momento.";
        } else {
            $bot_response = "Tuve un problema técnico temporal. ¿En qué más puedo ayudarle?";
        }

        // Guardar respuesta del bot
        $stmt = $pdo->prepare("INSERT INTO chat_messages (session_id, is_user, message) VALUES (?, 0, ?)");
        $stmt->execute([$session_id, $bot_response]);

        $response['success'] = true;
        $response['response'] = nl2br($bot_response);   // Convierte saltos de línea en <br>
    }
} else {
    $response['response'] = "Método no permitido.";
}

echo json_encode($response);
?>