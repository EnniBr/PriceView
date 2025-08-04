<?php
$con = mysqli_connect("localhost", "u947683216_tcc", "@A06E13T16H17P30tcc", "u947683216_tccbanco");

// Verifica a conexão
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Sanitização de entradas
$emailx = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);

// Preparando a consulta usando prepared statements
$stmt = $con->prepare("SELECT senha, nome FROM login WHERE email=?");
$stmt->bind_param("s", $emailx);
$stmt->execute();
$result = $stmt->get_result();

// Preparando o array de resposta
$dados = array("status" => "-");

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    
    // Se encontrou o usuário, retorna os dados
    $dados = array("status" => "ok", "nome" => $row['nome'], "senha" => $row['senha']);
} else {
    $dados['status'] = "usuario_inexistente"; // Usuário não encontrado
}

// Fechando a declaração e a conexão
$stmt->close();
mysqli_close($con);

// Retornando o resultado em formato JSON
echo json_encode($dados);
?>
