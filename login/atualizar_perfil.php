<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco') or die('Erro ao conectar ao banco de dados');

$nome = $_POST['nome'];
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);


$emailDb = $_SESSION['email'];
$stmt = $con->prepare("UPDATE login SET NOME=?, EMAIL=? WHERE EMAIL=?");
$stmt->bind_param("sss", $nome, $email, $emailDb);
$stmt->execute();

// Atualizando a sessão
$_SESSION['email'] = $email;
$_SESSION['nome'] = $nome;

echo "<script>alert('Perfil atualizado com sucesso!'); window.location.href='perfil.php';</script>";

$con->close();
?>
