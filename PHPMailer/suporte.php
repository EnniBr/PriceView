<?php
session_start();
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
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">
    <title>Suporte</title>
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
                echo '<li><a href="../login/favoritos.php"><img src="../login/img/heart.png"></a></li>';
                echo '<li><a href="../login/logout.php"><img src="../login/img/exit.png"></a></li>';
		        echo '<li><a href="../login/perfil.php"><img src="../login/img/person.png"></a></li>';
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
                echo '<li id="qs"><a href="../quemsomos/quemsomos.php">QUEM SOMOS</a></li>';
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
            <h2 class="faq_title">PERGUNTAS FREQUENTES</h2>
            <details class="support_squares detail_one">
                    <summary class="support_summary">Como funciona o monitoramento de preço?</summary>
                    <br>
                    <label class='detail_text'>Todo mês, a equipe PriceView consulta os preços dos produtos da vitrine nas lojas disponíveis. Assim o gráfico é elaborado e o cliente tem acesso exclusivo ao histórico de preço recente.</label>
            </details>
            <details class="support_squares detail_two">
                <summary class="support_summary">Quais lojas são monitoradas?</summary>
                <br>
                <label class='detail_text'>As lojas de eletrônicos mais procuradas estão no PriceView, entre elas, Pichau, TeraByte, Amazon e Kabum. <br> Você confere a lista completa em 'Lojas no PriceView' na página <strong>Quem Somos</strong>.</label>
            </details>
            <details class="support_squares detail_three">
                <summary class="support_summary">Os preços são sempre precisos e atualizados?</summary>
                <br>
                <label class='detail_text'>Nossa equipe se empenha para levar ao usuário a informação mais correta possível, mas, em caso de inconsistência, você pode fazer sua queixa através da página <strong>Suporte</strong>.</label>
            </details>
            <details class="support_squares detail_four">
                <summary class="support_summary">O serviço é gratuito?</summary>
                <br>
                <label class='detail_text'>Sim. O PriceView é uma ferramenta com o objetivo de auxiliar o usuário a realizar compras on-line e não tem interesses lucrativos.</label>
                
            </details>
            <details class="support_squares detail_five">
                <summary class="support_summary">Como posso sugerir novas lojas para monitoramento?</summary>
                <br>
                <label class='detail_text'>As sugestões podem ser feitas através da página <strong>Suporte</strong>, basta selecionar a opção Sugestão na caixa de seleção.</label>
                
            </details>
            <details class="support_squares detail_six">
                <summary class="support_summary">Posso usar o site em dispositivos móveis?</summary>
                <br>
                <label class='detail_text'>O site ainda está em processo de adaptação para dispositivos móveis. No entanto, o usuário pode desfrutar da experiência PriceView através do aplicativo, disponível para dispositivos Android.</label>
            </details>
    </div>
    
    <div class="page gradient-2">
        <h2 class="support_message">Envie-nos uma mensagem</h2>
        <form class="form-support" method="POST" action="dosuporte.php">
            <input class="support_inputs sname" type="text" name="txtnome" placeholder="E-mail" required><br>
            <select class="support_inputs sproblem" name="prob" value="Selecione o tipo de problema" required>
                <option value="op0" disabled="disabled" selected="selected">Selecione o problema</option>
                <option value="Problema no Site">Problema no Site</option>
                <option value="Problema no App">Problema no App</option>
                <option value="Inconsistência no Preço">Inconsistência no Preço</option>
                <option value="Produto não encontrado">Produto não encontrado</option>
                <option value="Problema no Cadastro">Problema no Cadastro</option>
                <option value="Sugestão">Sugestão</option>
                <option value="Outro">Outro</option>
            </select><br>
            <textarea class="support_textarea" name="texto" cols="50" rows="10" placeholder="Descreva o problema" required></textarea><br>
            <button class="btn send" type="submit">Enviar</button>
            <button class="btn cancel" type="reset">Cancelar</button>
        </form>
    </div>
    

    <div class="page gradient-2">
        <h2 class="others_title">Outras formas de contato</h2>
        <div class="others oone">
            <img class="other_img" src="other_img/geo-alt 1.png">
            <h4 class="other_sub">Endereço</h4>
            <p class="other_text address">Escola Técnica Lauro Gomes.<br>
                Av. Pereira Barreto, 400, Baeta Neves <br>
                São Bernardo do Campo -SP</p>
        </div>
        <div class="others otwo">
            <img class="other_img" src="other_img/instagram.png">
            <h4 class="other_sub">Instagram</h4>
            <p class="other_text phone"><a href="https://www.instagram.com/price.view/profilecard/?igsh=bzJxMGJpd2E3dDI4">@price.view</a></p>
        </div>
        <div class="others othree">
            <img class="other_img" src="other_img/mail.png">
            <h4 class="other_sub">E-mail</h4>
            <p class="other_text mail">priceviewoficial@gmail.com</p>
        </div>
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