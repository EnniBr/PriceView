<?php
session_start();

// Verifique se o usuário está logado
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Conexão com o banco de dados
$con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco') or die('Erro ao conectar ao banco de dados');

// Recuperando os dados da sessão
$emailDb = $_SESSION['email'];

// Verifique se o formulário de upload foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto_perfil'])) {
    $foto = $_FILES['foto_perfil'];

    // Validações básicas de tamanho e tipo do arquivo
    if ($foto['size'] > 2000000) { // Limite de 2 MB
        echo "<script>alert('Erro: O arquivo é muito grande.');</script>";
    } elseif (!in_array($foto['type'], ['image/jpeg', 'image/png', 'image/gif'])) {
        echo "<script>alert('Erro: O arquivo deve ser uma imagem (JPEG, PNG ou GIF).');</script>";
    } else {
        // Nome único para o arquivo
        $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $nome_arquivo = "perfil_" . md5($emailDb) . "." . $ext;

        // Caminho para salvar a foto
        $caminho_foto = "uploads/" . $nome_arquivo;

        // Mover o arquivo para o servidor
        if (move_uploaded_file($foto['tmp_name'], $caminho_foto)) {
            // Atualizar o caminho da foto no banco de dados
            $stmt = $con->prepare("UPDATE login SET foto_perfil = ? WHERE EMAIL = ?");
            $stmt->bind_param("ss", $caminho_foto, $emailDb);
            $stmt->execute();
            $stmt->close();
            echo "<script>alert('Foto de perfil atualizada com sucesso!');</script>";
        } else {
            echo "<script>alert('Erro ao salvar o arquivo.');</script>";
        }
    }
}

// Buscar os dados do usuário
$stmt = $con->prepare("SELECT NOME, EMAIL, foto_perfil FROM login WHERE EMAIL=?");
$stmt->bind_param("s", $emailDb);
$stmt->execute();
$stmt->bind_result($nome, $email, $foto_perfil);
$stmt->fetch();
$stmt->close();
$con->close();

// Foto padrão caso o usuário não tenha enviado uma
if (!$foto_perfil) {
    $foto_perfil = "img/default_profile.png";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../pv_alt1.png">
    <link rel="stylesheet" href="pstyle.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Perfil</title>
</head>

<body>
<div class="page gradient-1">
    <img id="pv" src="../pv_oficial.png" alt="PV">
    <nav>
        <ul class="desktop">
            <li id="qs"><a href="../quemsomos/quemsomos.php">QUEM SOMOS</a></li>
            <li id="sup"><a href="../PHPMailer/suporte.php">SUPORTE</a></li>
            <?php
            print "<li><a href='dashboard.php'><img src='img/layout.png'></a></li>";
            print "<li><a href='../login/favoritos.php'><img src='img/heart.png'></a></li>";
            print "<li><a href='logout.php'><img src='img/exit.png'></a></li>";
            print "<li><a href='perfil.php'><img src='img/person.png'></a></li>";
            ?>
        </ul>
        <ul class="mobile-list">
                <li id="qs"><a href="../quemsomos/quemsomos.php"><i class="fa fa-users"></a></i></li>
                <li id="sup"><a href="../PHPMailer/suporte.php"><i class="fa fa-question-circle-o"></a></i></li>
                <li id="sup"><a href="../login/dashboard.php"><i class="fa fa-bars"></i></a></i></li>
                <li id="sup"><a href="../login/favoritos.php"><i class="fa fa-heart"></i></a></i></li>
                <li id="mais"><a href="../login/perfil.php"><i class="fa fa-user"></a></i></li>
        </ul>
    </nav>
    <h1 class="title_profile">Meu Perfil</h1>

    <div class="photo_card">
        <form method="POST" enctype="multipart/form-data">
            <img class="photo_example" src="<?php echo htmlspecialchars($foto_perfil); ?>" alt="Foto de Perfil">
            <input type="file" class="photo_change" name="foto_perfil"  id="perfil_foto" accept="image/*" required>
            <label class="btn labelfile" for="perfil_foto"><i class="fa-solid fa-upload"></i>&nbsp&nbspEscolha uma foto</label>
            <button type="submit" class="btn change">Atualizar Foto</button>
        </form>
    </div>

    <div class="form_group">
        <form action="atualizar_perfil.php" method="POST">
            <label for="nome" class="label one">Nome:</label>
            <input class="input_profile" type="text" maxlength="27" id="nome" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required><br>

            <label for="email" class="label two">Email:</label>
            <input class="input_profile" type="email" id="email" name="email" value="<?php echo htmlspecialchars($emailDb); ?>" required><br>

            <div class="button_group">
                <input class="btn" type="submit" value="Salvar">
                <button class="btn cancel" type="button" onclick="window.location.href='perfil.php'">Cancelar</button>
            </div>
        </form>
        <br>
        <hr>
            <button class="btn ppass" onclick="window.location.href='alterar_senha.php'">Alterar Senha</button>
    <button class="btn pexit" onclick="location.href='logout.php'">Sair</button>
    <button class="btn delete_btn" onclick="confirmDelete()">Excluir Conta</button>
    </div>
</div>
          <div class="new-foot">
        <p class="foot_paragraph">O PriceView é um espaço de ajuda ao cliente online, não é uma loja e não vende produtos ou serviços para seus usuários. Seu uso é GRATUITO, fique atento à data de atualização de cada oferta, pois todos os preços estão sujeitos à disponibilidade de estoque e duração da oferta. Alterações de preço podem ocorrer a qualquer momento, sem prévio aviso. Em função disso, você concorda que as informações das lojas são as que devem ser validadas para sua decisão de compra, não responsabilizando o PriceView por eventuais divergências ou problemas com a compra.</p>
        <p class="foot_warn">Copyright     2024 - 2025 PriceView - Direitos Reservados ao TCC de Infonet PRICEVIEW</p>
    </div>
<script>
function confirmDelete() {
    Swal.fire({
        title: 'Tem certeza?',
        text: "Essa ação não pode ser desfeita!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'excluir_conta.php';
        }
    });
}
</script>
</body>
</html>
