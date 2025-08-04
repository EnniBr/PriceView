<?php
if (empty($_GET['email']) || empty($_GET['chave'])) {
    die('<p>Não é possível alterar a password: dados em falta</p>');
}

$con = mysqli_connect('localhost', 'id22105233_tcc', '@A06E13T16H17P30tcc', 'id22105233_cadastro'); // ligar à base de dados
if (!$con) {
    die('<p>Não foi possível conectar ao banco de dados: ' . mysqli_connect_error() . '</p>');
}

$email = mysqli_real_escape_string($con, $_GET['email']);
$hash = mysqli_real_escape_string($con, $_GET['chave']);

$q = mysqli_query($con, "SELECT COUNT(*) FROM recuperacao WHERE email = '$email' AND chave = '$hash'");
if (!$q) {
    die('<p>Erro na consulta: ' . mysqli_error($con) . '</p>');
}

$row = mysqli_fetch_row($q);
if ($row[0] == "1") {
    // os dados estão corretos: eliminar o pedido e permitir alterar a password
    mysqli_query($con, "DELETE FROM recuperacao WHERE email = '$email' AND chave = '$hash'");

    ?>
    
    <!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Alterar senha</title>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css'>
<link rel='stylesheet' href='https://unicons.iconscout.com/release/v2.1.9/css/unicons.css'>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="./style.css">

<link href='https://code.jquery.com/jquery-3.7.1.js'>

</head>
<body>

	<div class="section">
		<div class="container">
			<div class="row full-height justify-content-center">
				<div class="col-12 text-center align-self-center py-5">
					<div class="section pb-5 pt-5 pt-sm-2 text-center">
						<form role="form" class="smallwidth" method="post">
						<div class="card-3d-wrap mx-auto">
							<div class="card-3d-wrapper">
								<div class="card-front">
									<div class="center-wrap">
										<div class="section text-center">
											<h4 class="mb-4 pb-3">Alterar Senha:</h4>
											<div class="form-group mt-3">
												<input type="password" name="senhav" class="form-style" placeholder="Nova senha" id="email" autocomplete="off">
												<i class="input-icon uil uil-lock-alt"></i>
											</div>
											
											<div class="form-group mt-3">
												<input type="password" name="senha" class="form-style" placeholder="Confirmar senha" id="email" autocomplete="off">
												<i class="input-icon uil uil-lock-alt"></i>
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
    $senhav = $_POST['senhav'];
    $senha = $_POST['senha'];
	
	if($senhav == $senha){
	$sql = "UPDATE login SET SENHA = '$senha' WHERE EMAIL = '$email'"; 
	mysqli_query($con,$sql);
	mysqli_close($con);
	
	echo"<script>alert('Senha alterada com sucesso');</script>";

	}
	else{
	   echo"<script>alert('Divergência na senha');</script>";
	}
    
} else {
    echo '<p>Não foi possível alterar a senha</p>';
    }

    // mysqli_close($con);
    ?>
