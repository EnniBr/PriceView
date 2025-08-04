<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quem Somos</title>
    <link rel="icon" type="image/x-icon" href="../pv_alt1.png">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">
</head>
<body>
    
        <img id="pv" src="../pv_oficial.png" alt="PV">
        <nav>
          
    <?php
                if (isset($_SESSION['email'])) {
                // Navbar para usuário logado
                echo '<ul class="desktop">';
                echo '<li id="qs"><a href="../quemsomos/quemsomos.php">QUEM SOMOS</a></li>';
                echo '<li id="sup"><a href="../PHPMailer/suporte.php">SUPORTE</a></li>';
                echo '<li><a href="../login/dashboard.php"><img src="../login/img/layout.png"></a></li>';
                echo '<li><a  href="../login/favoritos.php"><img src="../login/img/heart.png"></a></li>';
                echo '<li><a href="../login/logout.php"><img src="../login/img/exit.png"></a></li>';
		        echo '<li><a href="../login/perfil.php"><img  src="../login/img/person.png"></a></li>';
		        echo '</ul>';
		        
		        echo '<ul class="mobile-list">';
                echo '<li id="qs"><a href="../quemsomos/quemsomos.php"><i class="fa fa-users"></a></i></li>';
                echo '<li id="sup"><a href="../PHPMailer/suporte.php"><i class="fa fa-question-circle-o"></a></i></li>';
                echo '<li id="sup"><a href="../login/dashboard.php"><i class="fa fa-bars"></a></i></li>';
                echo '<li id="sup"><a href="../login/favoritos.php"><i class="fa fa-heart"></a></i></li>';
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
            <div class="page gradient-1">
            <h1 class="aboutus_title">NOSSA MISSÃO</h1>
            <span class="aboutus_text">Nossa missão é capacitar os consumidores a fazer escolhas informadas na hora de comprar eletrônicos. Através do monitoramento contínuo de preços e da análise de tendências, fornecemos informações claras e precisas sobre o melhor momento para adquirir produtos. Buscamos promover a transparência e a confiança, ajudando nossos usuários a economizar e a tomar decisões de compra mais inteligentes e conscientes</span>
            <div class="aboutus_pv"><img id="shine_pv" src="img/list-check.png" alt="PV"></div>
    </div>
    <div class="page gradient-2">
        <h2 class="team_title">NOSSA EQUIPE</h2>
        <div class="container art">
            <img class="qs_image arthur" src="img/zarthurd.png">
            <span class="name af">Arthur Felix</span>
            <span class="role afg">Desenvolvimento do Site<span>
        </div>
           <div class="container enz">
            <img class="qs_image enzo" src="img/zenzod.png">
            <span class="name em">Enzo Marques</span>
            <span class="role ems">Desenvolvimento do Site<span>
        </div>
           <div class="container tad">
            <img class="qs_image tadeu" src="img/ztadeud.png">
            <span class="name gt">Guilherme Tadeu</span>
            <span class="role gts">Desenvolvimento do App<span>
        </div> 
           <div class="container hei">
            <img class="qs_image heitor" src="img/zheitord.png">
            <span class="name ha">Heitor Angelo</span>
            <span class="role han">Desenvolvimento do App<span>
        </div>
           <div class="container ped">
            <img class="qs_image pedro" src="img/zpedrod.png">
            <span class="name ps">Pedro Stefanin</span>
            <span class="role psa">Documentação<span>
        </div>

    </div>
    
     <div class="page gradient-1">
                <h2 class="aboutus_goals">OBJETIVOS</h2>
        <div class="square sone">
            <img class="goal_img" src="img/people-fill.png">
            <span class="goal_text">Entender a necessidade dos usuários em relação a compra de componentes eletrônicos</span>
        </div>
        <div class="square stwo">
            <img class="goal_img" src="img/bar-chart-line-fill.png">
            <span class="goal_text">Identificar os padrões de variação de preços durante períodos específicos para a informar o usuário com a maior precisão possível</span>
        </div>
        <div class="square sthree">
            <img class="goal_img" src="img/info-square.png">
            <span class="goal_text">Prover ao usuário informações sobre os diferentes tipos de componentes eletrônicos que independam do seu nível de conhecimento, em prol da melhor compreensão do assunto</span>
        </div>
        <div class="square sfour">
            <img class="goal_img" src="img/lock-fill.png">
            <span class="goal_text">Garantir ao usuário total segurança durante o uso da plataforma e também em relação aos websites de comércio eletrônico os quais o usuário será direcionado</span>
        </div>
    </div>
    
    <div class="page gradient-2">
        <h2 class="aboutus_stores">LOJAS NO PRICEVIEW</h2>
        <a href="https://pt.aliexpress.com/"><img class="stores ali" src="lojas_img/aliexpress.png" alt="AliExpress"></a>
        <a href="https://www.amazon.com.br/"><img class="stores amazon" src="lojas_img/amazon.png" alt="Amazon"></a>
        <a href="https://www.americanas.com.br/"><img class="stores americanas" src="lojas_img/americanas.png" alt="Americanas"></a>
        <a href="https://www.casasbahia.com.br/"><img class="stores cb" src="lojas_img/casasbahia.png" alt="Casas Bahia"></a>
        <a href="https://www.dell.com/"><img class="stores dell" src="lojas_img/dell.png" alt="Dell">
        <a href="https://www.kabum.com.br/"><img class="stores kabum" src="lojas_img/kabum.png" alt="Kabum"></a>
        <a href="https://www.magazineluiza.com.br/"><img class="stores magalu" src="lojas_img/magalu.png" alt="MagazineLuiza"></a>
        <a href="https://www.mercadolivre.com.br/"><img class="stores mlivre" src="lojas_img/mercadolivre.png" alt="Mercado Livre"></a>
        <a href="https://www.pichau.com.br/"><img class="stores pichau" src="lojas_img/pichau.png" alt="Pichau"></a>
        <a href="https://www.terabyteshop.com.br/"><img class="stores terabyte" src="lojas_img/terabyte.png" alt="TeraByte"></a>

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