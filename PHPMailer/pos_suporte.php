<?php
    session_start()
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../pv_alt1.png">
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">

    
    <title>Mensagem Enviada</title>
</head>
<body>
    <div class="page gradient-1">
        <img id="pv" src="../pv_oficial.png" alt="PV">
        <nav>
               <?php
                if (isset($_SESSION['email'])) {
                // Navbar para usuário logado
                echo '<ul class="desktop">';
                echo '<li id="qs"><a href="../quemsomos/quemsomos.php">QUEM SOMOS</a></li>';
                echo '<li id="sup"><a href="../PHPMailer/suporte.php">SUPORTE</a></li>';
                echo '<li><a href="../login/dashboard.php"><img src="../login/img/layout.png"></a></li>';
                echo '<li><a href="../login/favoritos.php"><img src="../login/img/heart.png"></a></li>';
                echo '<li><a href="../login/logout.php"><img src="../login/img/exit.png"></a></li>';
		        echo '<li><a href="../login/perfil.php"><img src="../login/img/person.png"></a></li>';
		        echo '</ul>';
		        
		        echo '<ul class="mobile-list">';
                echo '<li id="qs"><a href="../quemsomos/quemsomos.php"><i class="fa fa-users"></a></i></li>';
                echo '<li id="sup"><a href="../PHPMailer/suporte.php"><i class="fa fa-question-circle-o"></a></i></li>';
                echo '<li id="sup"><a href="../login/dashboard.php"><i class="fa fa-bars"></i></a></i></li>';
                echo '<li id="sup"><a href="../login/favoritos.php"><i class="fa fa-heart"></i></a></i></li>';
                echo '<li id="mais"><a href="../login/perfil.php"><i class="fa fa-user"></a></i></li>';
		        echo '</ul>';
		        
            } else {
                // Navbar para visitante (não logado)
                echo '<ul class="desktop">';
                echo '<li id="home"><a href="../index.html">HOME</a></li>';
                echo '<li id="qs"><a href="quemsomos.php">QUEM SOMOS</a></li>';
                echo '<li id="sup"><a href="../PHPMailer/suporte.php">SUPORTE</a></li>';
		        echo '<li id="mais"><a href="../login/login.php">LOGIN</a></li>';
		        echo '</ul>';
		        
		        echo '<ul class="mobile-list">';
		        echo '<li id="home"><a href="../index.html"><i class="fa fa-home"></a></i></li>';
                echo '<li id="qs"><a href="../quemsomos/quemsomos.php"><i class="fa fa-users"></a></i></li>';
                echo '<li id="sup"><a href="../PHPMailer/suporte.php"><i class="fa fa-question-circle-o"></a></i></li>';
                echo '<li id="mais"><a href="../login/login.php"><i class="fa fa-user"></a></i></li>';
		        echo '</ul>';
            }
            ?>
            </nav>
    <h1 class="support_title">MENSAGEM ENVIADA</h1>
    <span class="support_span">Sua mensagem foi enviada. Em breve, nossa equipe enviará a resposta por e-mail.
        <br><br>
        </span>
        <div class="envelope"><img src="envelope-check.png" alt="envelope"></div>
        <?php
         if (isset($_SESSION['email'])) {
            print '<a href="../login/dashboard.php"><input type="button" class="btn go_home" value="IR PARA VITRINE"></a>';
         }else{
            print '<a href="../index.html"><input type="button" class="btn go_home" value="IR PARA HOME"></a>';
         }
        ?>
        
        
    </div>
    <div class="foot">
        <p class="foot_paragraph">O PriceView é um espaço de ajuda ao cliente online, não é uma loja e não vende produtos ou serviços para seus usuários. Seu uso é GRATUITO, fique atento à data de atualização de cada oferta, pois todos os preços estão sujeitos à disponibilidade de estoque e duração da oferta. Alterações de preço podem ocorrer a qualquer momento, sem prévio aviso. Em função disso, você concorda que as informações das lojas são as que devem ser validadas para sua decisão de compra, não responsabilizando o PriceView por eventuais divergências ou problemas com a compra.</p>
        <p class="foot_warn">Copyright     2024 - 2025 PriceView - Direitos Reservados ao TCC de Infonet PRICEVIEW</p>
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