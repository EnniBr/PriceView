<?php
$nome = filter_var($_POST['nome'], FILTER_SANITIZE_STRING);
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$senha = $_POST['senha'];
$senha2 = $_POST['senha2'];

$strcon = mysqli_connect("localhost", "u947683216_tcc", "@A06E13T16H17P30tcc", "u947683216_tccbanco") or die('Erro ao conectar ao banco de dados');

if ($senha == $senha2) {
    // Verificar se o e-mail já existe no banco de dados
    $stmt = $strcon->prepare("SELECT COUNT(*) FROM login WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        // E-mail já cadastrado
        echo "<script>alert('O e-mail já está cadastrado.'); window.history.back();</script>";
    } else {
        // Hashing da senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // Inserir no banco de dados
        $stmt = $strcon->prepare("INSERT INTO login (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $email, $senhaHash);
        if ($stmt->execute()) {
            echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href = 'login.php';</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar: " . $stmt->error . "'); window.history.back();</script>";
        }
        $stmt->close();
    }
} else {
    // Senhas não correspondem
    echo "<script>alert('Erro: As senhas não correspondem.'); window.history.back();</script>";
}

$strcon->close();
?>
