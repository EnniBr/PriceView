<?php
// Conexão
$con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco') or die('Erro ao conectar ao banco de dados');

// Recuperando valores e sanitizando entradas
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$senha = $_POST['senha'];

// Query do SQL usando prepared statements
$stmt = $con->prepare("SELECT id, SENHA, NOME FROM login WHERE EMAIL=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

// Verificando se o usuário existe
if ($stmt->num_rows == 1) {
    $stmt->bind_result($id, $senhaHash, $nome); // Atualizado para corresponder à query
    $stmt->fetch();
    
    // Verificando a senha
    if (password_verify($senha, $senhaHash)) {
        // Criando sessão
        session_start();
        $_SESSION['email'] = $email;
        $_SESSION['senha'] = $senha;
        $_SESSION['nome'] = $nome; // Armazenando o nome na sessão
        $_SESSION['id_usuario'] = $id; // Adicionando o ID do usuário à sessão
        header("Location: dashboard.php");
        exit(); // Garante que o script não continue após o redirecionamento
    } else {
        echo "<script>alert('Senha inválida! Tente novamente');history.back();</script>";
    }
} else {
    echo "<script>alert('Usuário não encontrado!');history.back();</script>";
}

// Fechando a declaração e a conexão
$stmt->close();
$con->close();
?>
