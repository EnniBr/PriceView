<?php
if (isset($_GET['erro'])) {
    if ($_GET['erro'] == "deucerto") {
        echo "<script>alert('Email enviado');</script>";
    } elseif ($_GET['erro'] == "emailnaoencontrado") {
        echo "<script>alert('Email não encontrado');</script>";
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once('src/PHPMailer.php');
require_once('src/SMTP.php');
require_once('src/Exception.php');

$mail = new PHPMailer(true);

if (!empty($_POST)) {
    $con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco') or die('Erro ao conectar ao banco de dados');

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $q = mysqli_query($con, "SELECT * FROM login WHERE email = '$email'");

    if (mysqli_num_rows($q) == 1) {



        $chave = sha1(uniqid(mt_rand(), true));

        $conf = mysqli_query($con, "INSERT INTO recuperacao(EMAIL, CHAVE) VALUES ('$email', '$chave')");

        if (mysqli_affected_rows($con) == 1) {
            $link = "https://priceview.site/PHPMailer/rec.php?email=$email&chave=$chave";

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'priceviewoficial@gmail.com';
                $mail->Password = 'iruzgpenqohyjecr';
                $mail->Port = 587;

                $mail->setFrom('priceviewoficial@gmail.com');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Redefina sua Senha';
                $mail->Body = "Clique no Link: <strong>" . $link . "</strong>";
                $mail->AltBody = 'Não responde o email';

                if ($mail->send()) {
                    header("Location: pass.php?erro=deucerto");
                } else {
                    echo "E-mail não enviado";
                }
            } catch (Exception $e) {
                echo "Erro ao enviar mensagem: {$mail->ErrorInfo}";
            }
        }
    } else {
        header("Location: pass.php?erro=emailnaoencontrado");
    }
}
?>

<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Recuperar Senha</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

<link href='https://code.jquery.com/jquery-3.7.1.js'>

</head>
<body>
    <img id="pv" src="../pv_oficial.png" alt="PV">
        <nav>
            <ul class="mobile-list">
                <li id="home"><a href="../index.html"><i class="fa fa-home"></i></a></li>
                <li id="qs"><a href="../quemsomos/quemsomos.php"><i class="fa fa-users"></a></i></li>
                <li id="sup"><a href="../PHPMailer/suporte.php"><i class="fa fa-question-circle-o"></a></i></li>
                <li id="mais"><a href="../login/login.php"><i class="fa fa-user"></a></i></li>
            </ul>
        </nav>
    
    <div class="hleft">
        <h1 class="login_title"> RECUPERAR <br> SENHA</h1> <br>
        <span class="login_span">Insira seu e-mail e lhe enviaremos um link para o registro de uma nova senha.</span>
        <button  class="return" id="btn2" onclick="history.back()">Voltar</button>
    </div>

	<div class="hright">
		<div class="container">
			<div class="row full-height justify-content-center">
				<div class="col-12 text-center align-self-center py-5">
					<div class="section pb-5 pt-5 pt-sm-2 text-center">
						<form role="form" class="smallwidth" method="POST">
			          	<label for="reg-log"></label>
						<div class="card-3d-wrap mx-auto">
							<div class="card-3d-wrapper">
								<div class="card-front">
									<div class="center-wrap">
										<div class="section text-center">
											<h4 class="mb-4 pb-3">Recuperar senha</h4>
											<div class="form-group mt-3">
												<input type="email" name="email" required class="form-style" placeholder="Email" id="email" autocomplete="off">
												<i class="input-icon uil uil-at"></i>
											</div>	
											<input class="btn mt-4" type="submit" value="Avançar">
				      					</div>
			      					</div>
			      				</div>
			      				</form>
			      			
				      					</div>
			      					</div>
			      				</div>
			      			</div>
			      		</div>
			      	</div>
		      	</div>
	      	</div>
	    </div>
	</div>
<!-- partial -->


</body>
</html>