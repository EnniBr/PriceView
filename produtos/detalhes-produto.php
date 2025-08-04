<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.2.0/css/font-awesome.min.css" type='text/css'>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/charts.css/dist/charts.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Allerta&display=swap" rel="stylesheet">
    
    <link rel="icon" type="image/x-icon" href="../pv_alt1.png">
    <link rel="stylesheet" href="style_detalhes-produto.css" type="text/css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.2.0/css/font-awesome.min.css">

  <title>Detalhes do Produto</title>
</head>
<body>
  <div class="page gradient-1">
    <img id="pv" src="pv_oficial.png" alt="PV">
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

    <div id="produto" class="produto-container" id="products">
      
    </div>

    <div id="loading-spinner" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 9999;">
      <svg width="50" height="50" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <style>
          .spinner_aj0A {
            transform-origin: center;
            animation: spinner_KYSC .75s infinite linear;
          }
          @keyframes spinner_KYSC {
            100% {
              transform: rotate(360deg);
            }
          }
        </style>
        <!-- Mudando a cor do path para branco -->
        <path d="M12,4a8,8,0,0,1,7.89,6.7A1.53,1.53,0,0,0,21.38,12h0a1.5,1.5,0,0,0,1.48-1.75,11,11,0,0,0-21.72,0A1.5,1.5,0,0,0,2.62,12h0a1.53,1.53,0,0,0,1.49-1.3A8,8,0,0,1,12,4Z" class="spinner_aj0A" fill="white"/>
      </svg>
    </div>

    <!-- Sessão de Gráfico de Preço -->
    <div class="price-chart-section" id="products">
        <div class="grafico-explicacao">
      <div class="price-chart-text">
        <h2>Gráfico de Preço</h2>
        <p>Este é o gráfico gerado a partir das informações dos preços que coletamos anteriormente deste produto. Nele você pode acompanhar os preços de seus produtos com o passar do tempo. Para mais informações, clique no botão.</p>
      </div>
      <div class="price-chart-container" id="products">
        <canvas id="product-chart" width="400" height="300" id="products"></canvas>
        <button id="viewMoreBtn" onclick="abrirModal()">Mostrar Mais</button>
      </div>
      </div>
      <div class="descricao-detalhada">
    </div>
    </div>

    <!-- Modal do Gráfico Completo -->
    <div id="myModal" class="modal" id="products">
      <div class="modal-content">
        <span class="close" onclick="fecharModal()">&times;</span>
        <canvas id="modal-product-chart" width="600" height="400"></canvas> 
      </div>
    </div>
  </div>

  <div class="new-foot" id="products">
    <p class="foot_paragraph">O PriceView é um espaço de ajuda ao cliente online, não é uma loja e não vende produtos ou serviços para seus usuários. Seu uso é GRATUITO, fique atento à data de atualização de cada oferta, pois todos os preços estão sujeitos à disponibilidade de estoque e duração da oferta. Alterações de preço podem ocorrer a qualquer momento, sem prévio aviso. Em função disso, você concorda que as informações das lojas são as que devem ser validadas para sua decisão de compra, não responsabilizando o PriceView por eventuais divergências ou problemas com a compra.</p>
    <p class="foot_warn">Copyright 2024 - 2025 PriceView - Direitos Reservados ao TCC de Infonet PRICEVIEW</p>
  </div>

  <script type="text/javascript" src="script_detalhes-produto.js"></script>
  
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
