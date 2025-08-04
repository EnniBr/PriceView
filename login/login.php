<!DOCTYPE html>
<html lang="en">
<head>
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
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <link rel="stylesheet" href="sweetalert2.min.css">

<link href='https://code.jquery.com/jquery-3.7.1.js'>
    <title>Login</title>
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
        <h1 class="login_title"> LOGIN & <br> CADASTRO</h1> <br>
        <span class="login_span">Entre e acompanhe o preço dos seus produtos favoritos com mais facilidade. <br> Ainda não possui Cadastro? Registre-se agora mesmo.</span>
        <button  class="return" id="btn2" onclick="history.back()">Voltar</button>
    </div>
    <div class="hright">
        <div class="container">
            <!--<br><br><br>-->
			<div class="row full-height justify-content-center">
				<div class="col-12 text-center align-self-center py-5">
					<div class="section pb-5 pt-5 pt-sm-2 text-center">
						<form role="form" class="smallwidth" action="Dologin.php" method="POST">
						<h6 class="mb-0 pb-3"><span><a onclick='document.getElementById("reg-log").checked=false'>Login</a></span><span><a onclick='document.getElementById("reg-log").checked=true'>Cadastre-se</a></span></h6>
			          	<input class="checkbox" type="checkbox" id="reg-log" name="reg-log"/>
			          	<label for="reg-log"></label>
						<div class="card-3d-wrap mx-auto">
							<div class="card-3d-wrapper">
								<div class="card-front">
									<div class="center-wrap">
										<div class="section text-center">
											<h4 class="mb-4 pb-3">Login</h4>
											<div class="form-group mt-3">
												<input type="email" name="email" class="form-style" placeholder="Email" id="email" required autocomplete="off">
												<i class="input-icon uil uil-at"></i>
											</div>	
											<div class="form-group mt-3">
												<input type="password" name="senha" class="form-style" placeholder="Senha"  pattern="(?=.*\d)(?=.*[A-Z]).{8,}" 
         title="A senha deve conter pelo menos 8 caracteres, uma letra maiúscula e um número." 
         required id="senha" autocomplete="off" >
												<i class="input-icon uil uil-lock-alt"></i>
											</div>
											<input class="btn mt-4" type="submit" value="Entrar">
                            				<p class="mb-0 mt-4 text-center"><a href="../PHPMailer/pass.php" class="link">Esqueci minha senha?</a></p>
				      					</div>
			      					</div>
			      				</div>
			      				</form>
			      			
								<div class="card-back">
									<div class="center-wrap">
										<div class="section text-center">
											<h4 class="mb-3 pb-2">Cadastre-se</h4>
											<div class="form-group">
											    <form role="form" class="smallwidth" action="inserir.php" method="POST" id="cadastroForm">
											    <div class="form-group mt-3">
												<input type="text" name="nome" class="form-style" maxlength="27" placeholder="Nome do Usuário" id="logname" autocomplete="off" required>
												<i class="input-icon uil uil-user"></i>
												</div>
											</div>	
											<div class="form-group mt-3">
												<input type="email" name="email" class="form-style" placeholder="Email" id="logemail" autocomplete="off" required>
												<i class="input-icon uil uil-at"></i>
											</div>	
											<div class="form-group mt-3">
												<input type="password" name="senha" class="form-style" pattern="(?=.*\d)(?=.*[A-Z]).{8,}" 
         title="A senha deve conter pelo menos 8 caracteres, uma letra maiúscula e um número." 
         required placeholder="Senha" id="logpass" autocomplete="off">
												<i class="input-icon uil uil-lock-alt"></i>
											</div>
											<div class="form-group mt-3">
												<input type="password" name="senha2" class="form-style" pattern="(?=.*\d)(?=.*[A-Z]).{8,}" 
         title="A senha deve conter pelo menos 8 caracteres, uma letra maiúscula e um número." 
         required placeholder="Confirmar Senha" id="logpass" autocomplete="off">
												<i class="input-icon uil uil-lock-alt"></i>
											</div>
											<button href="#" class="btn mt-4" id="btnCadastrar" type="submit">Cadastrar</button>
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
    
    <div class="new-foot">
  <p class="foot_paragraph">O PriceView é um espaço de ajuda ao cliente online, não é uma loja e não vende produtos ou serviços para seus usuários. Seu uso é GRATUITO, fique atento à data de atualização de cada oferta, pois todos os preços estão sujeitos à disponibilidade de estoque e duração da oferta. Alterações de preço podem ocorrer a qualquer momento, sem prévio aviso. Em função disso, você concorda que as informações das lojas são as que devem ser validadas para sua decisão de compra, não responsabilizando o PriceView por eventuais divergências ou problemas com a compra.</p>
  <p class="foot_warn">Copyright 2024 - 2025 PriceView - Direitos Reservados ao TCC de Infonet PRICEVIEW</p>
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
  <script>
              document.getElementById('btnCadastrar').addEventListener('click', function (e) {
            e.preventDefault(); // Evita o envio automático do formulário

            Swal.fire({
                title: 'Termos e Condições',
                html: 'Você concorda com os nossos <a href="../termos/termos.html" target="_blank" style="color: #3085d6; text-decoration: underline;">Termos e Condições</a> de uso?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Concordo',
                cancelButtonText: 'Não Concordo'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Envia o formulário se o usuário concordar
                    document.getElementById('cadastroForm').submit();
                } else {
                    Swal.fire('Cadastro não efetuado', 'Você deve aceitar os Termos e Condições para continuar.', 'error');
                }
            });
        });
  </script>
</body>
</html>