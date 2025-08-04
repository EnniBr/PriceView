<?php
    session_start();
    if(empty($_SESSION)){
        print "<script>location.href='login.php'</script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../pv_alt1.png">
    <link rel="stylesheet" href="dstyle.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abel&display=swap" rel="stylesheet">
    <title>Vitrine</title>
    
    <style>
    .search-results {
    position: absolute;
    background-color: #fff;
    border: 1px solid #ccc;
    max-height: 300px;
    overflow-y: auto;
    width: 800px;
    z-index: 10;
    display: none;
    margin-left: 10%;
    margin-top: 3%;
    font-family: 'Abel';
    }
    .search-results div {
        padding: 10px;
        cursor: pointer;
    }
    .search-results div:hover {
        background-color: #f0f0f0;
    }

    
    /* Estilo para as seções dos carrosséis */
   .carousel-section1 {
        display: block; /* Garante que os carrosséis fiquem empilhados */
        width: 100%; /* Faz as seções ocuparem toda a largura disponível */
        margin-bottom: 40px; /* Espaçamento entre as seções */
        text-align: center; /* Centraliza os títulos dos carrosséis */
        margin-top: 20%;
    }
    
    .carousel-section2 {
        display: block; /* Garante que os carrosséis fiquem empilhados */
        width: 100%; /* Faz as seções ocuparem toda a largura disponível */
        margin-bottom: 40px; /* Espaçamento entre as seções */
        text-align: center; /* Centraliza os títulos dos carrosséis */
        margin-top: -20%;
    }
    
    /* Adicionando margem entre as seções de carrosséis */
    .carousel-container {
        display: flex;
        align-items: center;
        justify-content: center;
        max-width: 80%; /* Ajuste da largura do carrossel */
        margin: 0 auto; /* Centraliza os carrosséis na página */
        margin-bottom: 20px; /* Espaço abaixo de cada carrossel */
    }
    
    .carousel-section1 h2 {
        position: relative; /* Garante que o título fique no fluxo natural */
        z-index: 10; /* Prioriza o título acima de outros elementos */
        font-family: 'ISOCTEUR', sans-serif;
        font-weight: 400;
        font-size: 2rem;
        color: #FFFFFF;
        margin: 25px 150px 25px; /* Ajuste para alinhamento */
        text-align: left;
        padding: 5px; /* Dá espaço interno ao fundo */
    }
    
    .carousel-section2 h2 {
        position: relative; /* Garante que o título fique no fluxo natural */
        z-index: 10; /* Prioriza o título acima de outros elementos */
        font-family: 'ISOCTEUR', sans-serif;
        font-weight: 400;
        font-size: 2rem;
        color: #FFFFFF;
        margin: 25px 150px 25px; /* Ajuste para alinhamento */
        text-align: left;
        padding: 5px; /* Dá espaço interno ao fundo */
    }
    
    .page {
        min-height: 200vh; /* A página ocupa 100% da altura da tela */
    }
    </style>
    
    <script>
     async function buscarProdutos(query) {
        const resultsContainer = document.getElementById('search-results');
        if (!query.trim()) {
            resultsContainer.style.display = 'none';
            return;
        }
    
        try {
            const response = await fetch(`https://api-priceview-priceviews-projects.vercel.app/api/products?search=${encodeURIComponent(query)}`);
            if (!response.ok) throw new Error('Erro ao acessar a API');
            const produtos = await response.json();
    
            resultsContainer.innerHTML = ''; // Limpa resultados anteriores
            if (produtos.length === 0) {
                resultsContainer.innerHTML = '<div>Nenhum produto encontrado</div>';
            } else {
                produtos.forEach(produto => {
                    const item = document.createElement('div');
                    item.textContent = produto.nome;
                    item.onclick = () => {
                        window.location.href = `../produtos/detalhes-produto.php?nome=${encodeURIComponent(produto.nome)}&id=${produto.id}`;
                    };
                    resultsContainer.appendChild(item);
                });
            }
            resultsContainer.style.display = 'block';
        } catch (error) {
            console.error('Erro ao buscar produtos:', error);
            resultsContainer.innerHTML = '<div>Erro ao buscar produtos</div>';
            resultsContainer.style.display = 'block';
        }
    }
 
        document.addEventListener('DOMContentLoaded', () => {
            carregarCarrosseis();
        });

        async function carregarProdutos(apiURL) {
            try {
                const response = await fetch(apiURL);
                if (!response.ok) throw new Error('Erro ao acessar API');
                return await response.json();
            } catch (error) {
                console.error('Erro ao carregar produtos:', error);
                return [];
            }
        }

        function inserirProdutos(carouselId, produtos) {
            const carousel = document.getElementById(carouselId);
            if (!carousel) {
                console.error(`Elemento com ID "${carouselId}" não encontrado.`);
                return;
            }

            carousel.innerHTML = ''; // Limpa o conteúdo existente

            produtos.forEach(produto => {
                if (!produto || !produto.nome || !produto.precos || !produto.fotos || produto.fotos.length === 0) return;

                const precoMaisRecente = obterPrecoMaisRecente(produto.precos);
                const precoMaisAntigo = obterPrecoMaisAntigo(produto.precos);
                const corPrecoRecente = precoMaisRecente && precoMaisAntigo && precoMaisRecente.valor > precoMaisAntigo.valor ? 'red' : 'green';

                const item = document.createElement('div');
                item.classList.add('product-card');
                item.innerHTML = `
                    <div class="product-image-container">
                        <img src="${produto.fotos[0]}" alt="${produto.nome}">
                    </div>
                    <div class="product-info">
                        <h3>${produto.nome}</h3>
                        <p id="categoria">${produto.categoria || 'Não especificada'}</p>
                        <p id="preco_velho">R$ ${precoMaisAntigo ? precoMaisAntigo.valor : 'N/A'}</p>
                        <p id="preco_jovem" style="color: ${corPrecoRecente};">R$ ${precoMaisRecente ? precoMaisRecente.valor : 'N/A'}</p>
                        <a href="../produtos/detalhes-produto.php?nome=${encodeURIComponent(produto.nome)}&id=${produto.id}">
                            <button>Visualizar</button>
                        </a>
                    </div>
                `;
                carousel.appendChild(item);
            });
        }

        function obterPrecoMaisRecente(precos) {
            return precos.reduce((maisRecente, preco) => {
                return !maisRecente || new Date(preco.data) > new Date(maisRecente.data) ? preco : maisRecente;
            }, null);
        }

        function obterPrecoMaisAntigo(precos) {
            return precos.reduce((maisAntigo, preco) => {
                return !maisAntigo || new Date(preco.data) < new Date(maisAntigo.data) ? preco : maisAntigo;
            }, null);
        }

        async function carregarCarrosseis() {
            const apiURL = 'https://api-priceview-priceviews-projects.vercel.app/api/products';
            const produtos = await carregarProdutos(apiURL);

            inserirProdutos('carrossel-produtos-1', produtos);

            const produtosComponentes = produtos.filter(produto => produto.categoria?.toLowerCase() === 'componentes');
            inserirProdutos('carrossel-produtos-2', produtosComponentes);

            const produtosMaisCaros = [...produtos]
                .sort((a, b) => (obterPrecoMaisRecente(b.precos)?.valor || 0) - (obterPrecoMaisRecente(a.precos)?.valor || 0))
                .slice(0, 10);
            inserirProdutos('carrossel-produtos-3', produtosMaisCaros);

            // Carrossel 4: Produtos com preços mais baratos (preço recente < preço antigo)
            const produtosBaratos = produtos.filter(produto => {
                const precoMaisRecente = obterPrecoMaisRecente(produto.precos);
                const precoMaisAntigo = obterPrecoMaisAntigo(produto.precos);
                return precoMaisRecente && precoMaisAntigo && precoMaisRecente.valor < precoMaisAntigo.valor;
            });
            inserirProdutos('carrossel-produtos-baratos', produtosBaratos);
        }

        function rolarCarrossel(direction, carouselId) {
            const carousel = document.getElementById(carouselId);
            const scrollAmount = 300;
            carousel.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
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
            print "<li><a href='favoritos.php'><img src='img/heart.png'></a></li>";
            print "<li><a href='logout.php'><img src='img/exit.png'></a></li>";
            print "<li><a href='perfil.php'><img src='img/person.png'></a></li>"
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
            <div class="search-container">
                <input type="text" id="search-bar" placeholder="Pesquisar..." oninput="buscarProdutos(this.value)">
                <button type="submit" class="search-button"><i class="fa fa-search"></i></button>
                
                <div id="search-results" class="search-results"></div>
            </div>
    
    <div class="carousel-section1">
    <h2>Produtos em Destaque</h2>
    <div class="carousel-container">
                    <button class="arrow left" onclick="rolarCarrossel(-1, 'carrossel-produtos-1')">
               <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-left" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M9.224 1.553a.5.5 0 0 1 .223.67L6.56 8l2.888 5.776a.5.5 0 1 1-.894.448l-3-6a.5.5 0 0 1 .67-.223"/>
              </svg>
            </button>
            <div class="carousel" id="carrossel-produtos-1"></div>
            <button class="arrow right" onclick="rolarCarrossel(1, 'carrossel-produtos-1')">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-right" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M6.776 1.553a.5.5 0 0 1 .671.223l3 6a.5.5 0 0 1 0 .448l-3 6a.5.5 0 1 1-.894-.448L9.44 8 6.553 2.224a.5.5 0 0 1 .223-.671"/>
              </svg>
    </div>

    <h2>Ofertas Especiais</h2>
    <div class="carousel-container">
        <button class="arrow left" onclick="rolarCarrossel(-1, 'carrossel-produtos-2')">
               <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-left" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M9.224 1.553a.5.5 0 0 1 .223.67L6.56 8l2.888 5.776a.5.5 0 1 1-.894.448l-3-6a.5.5 0 0 1 .67-.223"/>
              </svg>
            </button>
            <div class="carousel" id="carrossel-produtos-2"></div>
            <button class="arrow right" onclick="rolarCarrossel(1, 'carrossel-produtos-2')">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-right" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M6.776 1.553a.5.5 0 0 1 .671.223l3 6a.5.5 0 0 1 0 .448l-3 6a.5.5 0 1 1-.894-.448L9.44 8 6.553 2.224a.5.5 0 0 1 .223-.671"/>
              </svg>
            </button>
    </div>
    </div>
    </div>

    <div class="page gradient-2">
    <div class="carousel-section2">
        <h2>Produtos com Preços Altos</h2>
    <div class="carousel-container">
        <button class="arrow left" onclick="rolarCarrossel(-1, 'carrossel-produtos-3')">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M9.224 1.553a.5.5 0 0 1 .223.67L6.56 8l2.888 5.776a.5.5 0 1 1-.894.448l-3-6a.5.5 0 0 1 .67-.223"/>
            </svg>
        </button>
        <div class="carousel" id="carrossel-produtos-3"></div>
        <button class="arrow right" onclick="rolarCarrossel(1, 'carrossel-produtos-3')">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-right" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6.776 1.553a.5.5 0 0 1 .671.223l3 6a.5.5 0 0 1 0 .448l-3 6a.5.5 0 1 1-.894-.448L9.44 8 6.553 2.224a.5.5 0 0 1 .223-.671"/>
            </svg>
        </button>
    </div>
    
    <h2>Produtos com Preços Baixos</h2>
    <div class="carousel-container">
        <button class="arrow left" onclick="rolarCarrossel(-1, 'carrossel-produtos-baratos')">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M9.224 1.553a.5.5 0 0 1 .223.67L6.56 8l2.888 5.776a.5.5 0 1 1-.894.448l-3-6a.5.5 0 0 1 .67-.223"/>
            </svg>
        </button>
        <div class="carousel" id="carrossel-produtos-baratos"></div>
        <button class="arrow right" onclick="rolarCarrossel(1, 'carrossel-produtos-baratos')">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-chevron-compact-right" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6.776 1.553a.5.5 0 0 1 .671.223l3 6a.5.5 0 0 1 0 .448l-3 6a.5.5 0 1 1-.894-.448L9.44 8 6.553 2.224a.5.5 0 0 1 .223-.671"/>
            </svg>
        </button>
    </div>
</div>
    </div>
      <div class="new-foot">
        <p class="foot_paragraph">O PriceView é um espaço de ajuda ao cliente online, não é uma loja e não vende produtos ou serviços para seus usuários. Seu uso é GRATUITO, fique atento à data de atualização de cada oferta, pois todos os preços estão sujeitos à disponibilidade de estoque e duração da oferta. Alterações de preço podem ocorrer a qualquer momento, sem prévio aviso. Em função disso, você concorda que as informações das lojas são as que devem ser validadas para sua decisão de compra, não responsabilizando o PriceView por eventuais divergências ou problemas com a compra.</p>
        <p class="foot_warn">Copyright     2024 - 2025 PriceView - Direitos Reservados ao TCC de Infonet PRICEVIEW</p>
    </div>
    
    <!--<script src="../login/dasboard.js"></script>-->
    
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