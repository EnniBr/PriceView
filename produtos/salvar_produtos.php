<?php
session_start();
if (!isset($_SESSION['email'])) {
    echo json_encode(['error' => 'not_logged_in']);
    http_response_code(401); // Código HTTP para não autorizado
    exit;
}

$con = new mysqli('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco');
if ($con->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Erro ao conectar ao banco"]);
    exit;
}


$data = json_decode(file_get_contents('php://input'), true);
$produtoId = $data['produtoId'];
$action = $data['action'];
$idUsuario = $_SESSION['id_usuario']; 

if ($action === 'add') {
    $stmt = $con->prepare("INSERT INTO favoritos (id_usuario, id_produto) VALUES (?, ?) ON DUPLICATE KEY UPDATE id_produto = id_produto");
    $stmt->bind_param("ii", $idUsuario, $produtoId);
} else if ($action === 'remove') {
    $stmt = $con->prepare("DELETE FROM favoritos WHERE id_usuario = ? AND id_produto = ?");
    $stmt->bind_param("ii", $idUsuario, $produtoId);
}

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Erro ao salvar favorito"]);
}

$stmt->close();
$con->close();
?>