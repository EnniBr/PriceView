<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../pv_alt1.png">
    <link rel="stylesheet" href="../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">
    <title>Seus Favoritos</title>
    <style>
    h2{
        width: 18ch;
        display: inline-block;
        animation: typing 2s steps(21), blink .5s step-end infinite alternate;
        white-space: nowrap;
        overflow: hidden;
        border-right: 3px solid;
        position: absolute;
        left: 5.5%;
        /* top: 37%; */
        font-family: 'ISOCTEUR', sans-serif;
        font-weight: 400;
        font-size: 2rem;
        color: #FFFFFF;
        margin-top: 10px;
    }
    
    /* Estilo para o nome do produto */
    .product-info h3 {
      margin: 10px 0; /* Ajuste a margem aqui */
      font-size: 1rem;
      line-height: 1.2em; /* Altura da linha */
      height: 2.4em; /* 2 linhas, cada uma com 1.2em de altura */
      overflow: hidden; /* Esconde o excesso de texto */
      display: -webkit-box;
      -webkit-line-clamp: 2; /* Limita a exibição a 2 linhas */
      -webkit-box-orient: vertical;
      text-overflow: ellipsis; /* Adiciona as reticências */
      white-space: normal; /* Permite quebra de linha */
      font-weight: 500;
      text-align: center; /* Centraliza o texto */
    }
    
    /* Estilo para os preços */
    #preco_velho {
        font-size: 0.9rem;
        text-decoration: line-through;
        color: #a9a9a9;
        margin: 5px 0;
    }
    
    #preco_jovem {
        font-size: 1rem;
        font-weight: bold;
        margin: 5px 0;
    }
    
    /* Estilo do botão */
    .product-info button {
      position: relative;
      display: inline-block;
      padding: 10px 20px;
      background-color: #5a1ea1;
      color: #ffffff;
      text-decoration: none;
      border-radius: 5px;
      font-family: 'Allerta', sans-serif;
      font-size: 14px;
      transition: background-color 0.3s;
      text-transform: uppercase;
      letter-spacing: 0.2px;
      font-weight: 500;
      box-shadow: 0px 0px 9px 1px rgba(255, 255, 255, 1);
      border: none;
      z-index: 10; /* Garante que o botão fique sobre outros elementos */
      -webkit-box-shadow: 0px 0px 9px 1px rgba(90, 30, 161, 1);
      -moz-box-shadow: 0px 0px 9px 1px rgba(90, 30, 161, 1);
      box-shadow: 0px 0px 9px 1px rgba(90, 30, 161, 1);
      margin-top: 10px; /* Adiciona margem acima do botão */
      cursor: pointer; /* Altera o cursor para mão com dedo */
    }

    .product-info p{
        font-size: 1.2rem;
        margin: 2px 0;
    }
    
    .product-info button:hover {
      background-color: #ffffff;
      color: #5a1ea1;
      box-shadow: none;
      font-weight: 600;
    }

    
    /* Estilos do exemplo */
        .product-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 200px;
            flex-shrink: 0;
            font-family: 'Alatsi', sans-serif;
        }

        .product-image-container {
            border-radius: 10px;
            overflow: hidden;
            width: 180px;
            height: 180px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .product-image-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .static-panel {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin: 20px 50px;
            margin-top: 15%;
        }
        
        /* RODAPÉ */
.new-foot {
    position: relative; /* Mantém o rodapé dentro do fluxo da página */
    height: 20vh; /* O rodapé ocupa menos de um terço da altura da tela */
    background-color: #000000; /* Fundo preto */
    color: #FFFFFF; /* Texto branco */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 20px;
    text-align: justify;
}

.new-foot p {
    margin: 10px 5%;
    font-family: 'Alatsi', sans-serif;
    font-size: 14px;
    line-height: 1.5;
}

.foot_paragraph {
    font-weight: 400;
}

.foot_warn {
    font-weight: 500;
    margin-top: 20px;
    text-align: center;
}

        </style>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
            fetch('favoritos_data.php')
                .then(response => response.json())
                .then(favoritos => {
                    const favoritosPanel = document.getElementById('favoritos-panel');
                    favoritosPanel.innerHTML = '';

                    favoritos.forEach(produto => {
                        const cardHTML = `
                            <div class="product-card">
                                <div class="product-image-container">
                                    <img src="${produto.imagem_url}" alt="${produto.nome}">
                                </div>
                                <div class="product-info">
                                    <h3>${produto.nome}</h3>
                                    <p>R$ ${produto.preco || 'N/A'}</p>
                                    <a href="../produtos/detalhes-produto.php?nome=${encodeURIComponent(produto.nome)}&id=${produto.id}">
                                        <button>Visualizar</button>
                                    </a>
                                </div>
                            </div>`;
                        favoritosPanel.innerHTML += cardHTML;
                    });

                    if (!favoritos.length) {
                        favoritosPanel.innerHTML = '<p>Você ainda não tem produtos favoritos salvos.</p>';
                    }
                })
                .catch(error => {
                    console.error('Erro ao carregar favoritos:', error);
                    document.getElementById('favoritos-panel').innerHTML = '<p>Erro ao carregar favoritos.</p>';
                });
        });

        function verProduto(produtoId) {
            window.location.href = `produto.php?id=${produtoId}`;
        }
</script>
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
        <div id="favoritos-container">
            <h2 id="Titulo">Seus Favoritos</h2>
            <div class="static-panel" id="favoritos-panel"></div>
        </div>
    </div>
    <div class="new-foot">
        <p class="foot_paragraph">O PriceView é um espaço de ajuda ao cliente online, não é uma loja e não vende produtos ou serviços para seus usuários. Seu uso é GRATUITO, fique atento à data de atualização de cada oferta, pois todos os preços estão sujeitos à disponibilidade de estoque e duração da oferta. Alterações de preço podem ocorrer a qualquer momento, sem prévio aviso. Em função disso, você concorda que as informações das lojas são as que devem ser validadas para sua decisão de compra, não responsabilizando o PriceView por eventuais divergências ou problemas com a compra.</p>
        <p class="foot_warn">Copyright     2024 - 2025 PriceView - Direitos Reservados ao TCC de Infonet PRICEVIEW</p>
    </div>
</body>
</html>
