<?php
if (empty($_GET['email']) || empty($_GET['chave'])) {
    die('<p>Não é possível alterar a senha: dados em falta</p>');
}

$con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco');
if (!$con) {
    die('<p>Não foi possível conectar ao banco de dados: ' . mysqli_connect_error() . '</p>');
}


$email = mysqli_real_escape_string($con, $_GET['email']);
$hash = mysqli_real_escape_string($con, $_GET['chave']);

$stmt = $con->prepare("SELECT COUNT(*) FROM recuperacao WHERE email = ? AND chave = ?");
$stmt->bind_param("ss", $email, $hash);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

if ($count == 1) {
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Alterar senha</title>
          <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css'>
    <link rel='stylesheet' href='https://unicons.iconscout.com/release/v2.1.9/css/unicons.css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="../pv_alt1.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">
    <script src="sweetalert2.min.js"></script>
    <link rel="stylesheet" href="sweetalert2.min.css">
    </head>
    <body>
         <img id="pv" src="../pv_oficial.png" alt="PV">
        <nav>
            <ul class="mobile-list">
                <li id="home"><a href="../index.html"><i class="fa fa-home"></a></i></li>
                <li id="qs"><a href="../quemsomos/quemsomos.php"><i class="fa fa-users"></a></i></li>
                <li id="sup"><a href="../PHPMailer/suporte.php"><i class="fa fa-question-circle-o"></a></i></li>
                <li id="mais"><a href="../login/login.php"><i class="fa fa-user"></a></i></li>
            </ul>
        </nav>
        
        <div class="hleft">
        <h1 class="login_title"> NOVA <br> SENHA</h1> <br>
        <span class="login_span">Insira sua nova senha e retorne à página de Login</span>
    </div>
        <div class="hright">
            <div class="container">
                <div class="row full-height justify-content-center">
                    <div class="col-12 text-center align-self-center py-5">
                        <div class="section pb-5 pt-5 pt-sm-2 text-center">
                            <form role="form" class="smallwidth" method="post" action="">
                                <div class="card-3d-wrap mx-auto">
                                    <div class="card-3d-wrapper">
                                        <div class="card-front">
                                            <div class="center-wrap">
                                                <div class="section text-center">
                                                    <h4 class="mb-4 pb-3">Alterar Senha:</h4>
                                                    <div class="form-group mt-3">
                                                        <input type="password" name="senhav" class="form-style" placeholder="Nova senha" id="senhav" pattern="(?=.*\d)(?=.*[A-Z]).{8,}" 
         title="A senha deve conter pelo menos 8 caracteres, uma letra maiúscula e um número." 
         autocomplete="off" required>
                                                        <i class="input-icon uil uil-lock-alt"></i>
                                                    </div>
                                                    <div class="form-group mt-3">
                                                        <input type="password" name="senha" class="form-style" pattern="(?=.*\d)(?=.*[A-Z]).{8,}" 
         title="A senha deve conter pelo menos 8 caracteres, uma letra maiúscula e um número." 
         required placeholder="Confirmar senha" id="senha" autocomplete="off" required>
                                                        <i class="input-icon uil uil-lock-alt"></i>
                                                    </div>
                                                    <input class="btn mt-4" type="submit" value="Avançar">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <?php
                            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                $senhav = $_POST['senhav'];
                                $senha = $_POST['senha'];
                                
                                if ($senhav == $senha) {
                                    $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
                                    
                                    $stmt = $con->prepare("UPDATE login SET SENHA = ? WHERE EMAIL = ?");
                                    $stmt->bind_param("ss", $hashed_password, $email);
                                    if ($stmt->execute()) {
                                        echo "<script>alert('Senha alterada com sucesso');
                                         window.location.href = '//www.priceview.site/login/login.php';
                                        </script>";
                
                                    } else {
                                        echo "<script>alert('Erro ao alterar a senha');</script>";
                                    }
                                    $stmt->close();
                                    
                                    // Optionally delete the recovery record
                                    // $stmt = $con->prepare("DELETE FROM recuperacao WHERE email = ? AND chave = ?");
                                    // $stmt->bind_param("ss", $email, $hash);
                                    // $stmt->execute();
                                    // $stmt->close();
                                } else {
                                    echo "<script>alert('Divergência na senha');</script>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
      <div class="vw-plugin-top-wrapper"></div>
    </div>
  </div>
  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script>
    new window.VLibras.Widget('https://vlibras.gov.br/app');
  </script>
        
    </body>
    </html>

    <?php
} else {
    echo '<p>Não foi possível alterar a senha: dados incorretos</p>';
}

mysqli_close($con);
?>
