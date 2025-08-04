<?php
$con = mysqli_connect("localhost", "u947683216_tcc", "@A06E13T16H17P30tcc", "u947683216_tccbanco");

// Sanitização de entradas
$loginx = filter_var($_POST["nome"], FILTER_SANITIZE_STRING);
$emailx = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
$senhax = $_POST["senha"];

// Verificação se o e-mail já existe
$stmt = $con->prepare("SELECT * FROM login WHERE email=?");
$stmt->bind_param("s", $emailx);
$stmt->execute();
$resultCheck = $stmt->get_result();

if (mysqli_num_rows($resultCheck) > 0) {
    echo json_encode(array("status" => "email_exists"));
    exit();
}

// Hashing da senha
$senhaHash = password_hash($senhax, PASSWORD_DEFAULT);

// Inserindo dados no banco de dados
$stmt = $con->prepare("INSERT INTO login (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $loginx, $emailx, $senhaHash);

if ($stmt->execute()) {
    echo json_encode(array("status" => "ok"));
} else {
    echo json_encode(array("status" => "error"));
}

// Fechando a declaração e a conexão
$stmt->close();
mysqli_close($con);
?>
