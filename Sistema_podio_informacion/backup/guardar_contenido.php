<?php
session_start();

// Verificar si el usuario es administrador
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

// Leer el cuerpo de la solicitud (JSON)
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos inválidos']);
    exit;
}

// Leer el contenido actual
$archivoContenido = 'contenido.json';
if (file_exists($archivoContenido)) {
    $contenidoActual = json_decode(file_get_contents($archivoContenido), true);
} else {
    $contenidoActual = [];
}

// Actualizar el contenido
// Esperamos una estructura como { "seccion": "inicio", "campo": "titulo", "valor": "Nuevo Título" }
if (isset($data['seccion']) && isset($data['campo']) && isset($data['valor'])) {
    $seccion = $data['seccion'];
    $campo = $data['campo'];
    $valor = $data['valor'];

    if (!isset($contenidoActual[$seccion])) {
        $contenidoActual[$seccion] = [];
    }
    
    $contenidoActual[$seccion][$campo] = $valor;

    // Guardar en el archivo
    if (file_put_contents($archivoContenido, json_encode($contenidoActual, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al guardar el archivo']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan datos requeridos']);
}
?>
