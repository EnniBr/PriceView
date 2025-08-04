<?php
session_start();

if (!isset($_SESSION['email'])) {
    die("Erro: Sessão do usuário não está ativa.");
}

$con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco');
if (!$con) {
    die('Erro ao conectar ao banco de dados: ' . mysqli_connect_error());
}

$email = $_SESSION['email'];
echo "Email na sessão: " . $email;

$stmt = $con->prepare("DELETE FROM login WHERE EMAIL = ?");
if (!$stmt) {
    die('Erro ao preparar a query: ' . $con->error);
}

$stmt->bind_param("s", $email);
if ($stmt->execute()) {
    $stmt->close();
    $con->close();

    session_destroy();

    echo "<script>
        alert('Conta excluída com sucesso.');
        window.location.href = '../index.html';
    </script>";
} else {
    $stmt->close();
    $con->close();

    echo "<script>
        alert('Ocorreu um erro ao excluir a conta. Tente novamente.');
        window.location.href = 'perfil.php';
    </script>";
}
?>
