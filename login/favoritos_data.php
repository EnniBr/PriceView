<?php
session_start();

// Conexão com o banco de dados
$con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco') 
    or die('Erro ao conectar ao banco de dados');

header('Content-Type: application/json');

// Exibir erros para depuração
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verifica se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    echo json_encode([]);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Consulta SQL ajustada para usar a tabela `produtos_api`
$query = "
    SELECT 
        p.id, 
        p.nome, 
        pr.valor AS preco, 
        fp.link_foto AS imagem_url
    FROM favoritos f
    INNER JOIN produtos_api p ON f.id_produto = p.id
    LEFT JOIN (
        SELECT produto_id, valor 
        FROM precos_api 
        WHERE (produto_id, data) IN (
            SELECT produto_id, MAX(data) 
            FROM precos_api 
            GROUP BY produto_id
        )
    ) pr ON pr.produto_id = p.id
    LEFT JOIN (
        SELECT produto_id, MIN(id) AS id, link_foto 
        FROM fotos_api 
        GROUP BY produto_id
    ) fp ON fp.produto_id = p.id
    WHERE f.id_usuario = ?
    GROUP BY p.id
";




$stmt = $con->prepare($query);

if (!$stmt) {
    echo json_encode(["error" => "Erro ao preparar a consulta: " . $con->error]);
    exit;
}

$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    echo json_encode(["error" => "Erro ao executar a consulta: " . $stmt->error]);
    exit;
}

// Monta o array de favoritos
$favoritos = [];
while ($row = $result->fetch_assoc()) {
    $favoritos[] = $row;
}

// Retorna os favoritos em formato JSON
echo json_encode($favoritos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;
?>
