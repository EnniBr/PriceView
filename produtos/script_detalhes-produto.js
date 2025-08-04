let dadosEmpresas = {};
let graficoSimplificado = null;
let graficoCompleto = null;
const apiURL = 'https://api-priceview-priceviews-projects.vercel.app/api/products'; // Substitua pelo URL da sua API

  // Mostrar o spinner e esconder o conteúdo ao iniciar o carregamento dos produtos
    function showLoading() {
      // Exibe o spinner de carregamento
      document.getElementById('loading-spinner').style.display = 'block';
    
      // Seleciona o elemento #produto e aplica a margem inferior
      document.getElementById('produto').style.marginBottom = '110vh'; // Adiciona o espaçamento durante o carregamento
    
      // Seleciona todos os elementos que precisam ser ocultados
      const elementosParaEsconder = document.querySelectorAll('body > *:not(.page):not(nav):not(#loading-spinner):not(#produto)');
      
      // Adiciona a classe 'hidden' para esconder os elementos
      elementosParaEsconder.forEach(function(elemento) {
        elemento.classList.add('hidden');
      });
    }
    
    // Esconder o spinner e mostrar o conteúdo após o carregamento dos produtos
    function hideLoading() {
      // Oculta o spinner de carregamento
      document.getElementById('loading-spinner').style.display = 'none';
    
      // Remove o estilo de margem inferior
      document.getElementById('produto').style.marginBottom = ''; // Remove o espaçamento após o carregamento
    
      // Seleciona todos os elementos que precisam ser exibidos novamente
      const elementosParaMostrar = document.querySelectorAll('body > *:not(.page):not(nav):not(#loading-spinner):not(#produto)');
      
      // Remove a classe 'hidden' para mostrar os elementos novamente
      elementosParaMostrar.forEach(function(elemento) {
        elemento.classList.remove('hidden');
      });
    }
    
    // Simulação do carregamento de produtos
    function loadProducts() {
      showLoading();
    
      // Simulando o carregamento dos produtos
      setTimeout(function() {
        hideLoading();
        // Aqui você deve colocar a lógica para carregar os produtos no lugar certo
      }, 9000); // 9 segundos de simulação
    }
    
    // Chama a função para iniciar o carregamento
    loadProducts();

// Alternar favoritos
async function toggleFavorite(button, produtoId) {
    const isActive = button.classList.toggle('active'); // Alterna a classe "active"
    
    try {
        const response = await fetch('./salvar_produtos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ produtoId, action: isActive ? 'add' : 'remove' })
        });

        if (response.status === 401) {
            // Usuário não está logado, redireciona diretamente para a página de login
            window.location.href = '../login/login.php'; // Altere o caminho conforme necessário
            return;
        }

        if (!response.ok) {
            throw new Error('Erro ao salvar favorito');
        }

        const result = await response.json();
        console.log(result); // Verificar o resultado da API

        // Trocar o SVG com base no estado ativo
        button.innerHTML = isActive
            ? `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-heart-fill" viewBox="0 0 16 16">
                 <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/>
               </svg>`
            : `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                 <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>
               </svg>`;
    } catch (error) {
        console.error(error);
        button.classList.toggle('active'); // Reverte a mudança visual em caso de erro
    }
}

// Função para alternar a imagem principal
function swapImage(thumbnail) {
    const mainImage = document.getElementById('currentImage');
    mainImage.src = thumbnail.src; // Atualiza a imagem principal com a fonte da miniatura clicada
}

function getParametroURL(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

function obterPrecoMaisRecente(precos) {
    if (!precos || precos.length === 0) return null;
    precos.sort((a, b) => new Date(b.data) - new Date(a.data));
    return precos[0];
}

// Função para carregar o logo da empresa a partir do banco de dados (busca_empresa.php)
async function carregarLogoEmpresa(empresaNome) {
    const url = `busca_empresa.php?nome=${encodeURIComponent(empresaNome)}`;
    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`Erro ao carregar logo: ${response.statusText}`);
        }
        const data = await response.json();
        return data.logo_url || null;
    } catch (error) {
        console.error('Erro ao carregar logo da empresa:', error);
        return null;
    }
}

// Função para carregar o produto da API
async function carregarProdutoEspecifico() {
    const produtoId = getParametroURL('id');
    const produtoNome = getParametroURL('nome');
    dadosEmpresas = {};  // Reinicia o objeto global

    if (!produtoId && !produtoNome) {
        document.getElementById('produto').innerHTML = '<p>Produto não especificado.</p>';
        return;
    }

    // Inicia o carregamento, mostrando o spinner e ocultando os elementos
    showLoading(); 

    const apiURL = 'https://api-priceview-priceviews-projects.vercel.app/api/products';

    try {
        const response = await fetch(apiURL);
        if (!response.ok) {
            throw new Error(`Erro ao carregar produto: ${response.statusText}`);
        }

        const produtos = await response.json();
        const produto = produtos.find(p => p.id == produtoId || p.nome === decodeURIComponent(produtoNome));

        if (!produto) {
            document.getElementById('produto').innerHTML = '<p>Produto não encontrado.</p>';
            hideLoading(); // Esconde o spinner se o produto não for encontrado
            return;
        }

        // Preenche o objeto global `dadosEmpresas`
        for (const preco of produto.precos) {
            const empresa = preco.empresa;
            if (!dadosEmpresas[empresa]) {
                const logo_url = await carregarLogoEmpresa(empresa);
                dadosEmpresas[empresa] = { precos: [], logo_url, link: preco.link };
            }
            dadosEmpresas[empresa].precos.push({ data: preco.data, valor: preco.valor });
        }

        const empresasLogos = Object.keys(dadosEmpresas).map(empresa => {
            const precoMaisRecente = obterPrecoMaisRecente(dadosEmpresas[empresa].precos);
            return {
                nome: empresa,
                logo_url: dadosEmpresas[empresa].logo_url || 'default-logo.png',
                link: dadosEmpresas[empresa].link || '#',
                valor: precoMaisRecente.valor || 'N/A'
            };
        });

        // Insere o HTML do produto
        document.getElementById('produto').innerHTML = gerarHTMLProduto(produto, empresasLogos);
        
        // Adicionar ou atualizar a descrição detalhada
        if (produto.descricao) {
            const descricaoContainer = document.querySelector('.descricao-detalhada');
            const descricaoHTML = exibirDescricao(produto.descricao);

            if (descricaoContainer) {
                // Atualiza o conteúdo existente
                descricaoContainer.innerHTML = descricaoHTML;
            } else {
                // Adiciona a nova seção apenas se ela ainda não existir
                document.querySelector('.price-chart-section').insertAdjacentHTML('afterend', descricaoHTML);
            }
        }

        // Verifique se o gráfico simplificado já foi criado para evitar recriá-lo várias vezes
        if (!graficoSimplificado) {
            criarGraficoSimplificado(dadosEmpresas);
        }

        // Esconde o spinner e exibe o conteúdo
        hideLoading(); 

    } catch (error) {
        document.getElementById('produto').innerHTML = `<p>Erro: ${error.message}</p>`;
        hideLoading();  // Esconde o spinner em caso de erro
    }
}


// Função para abrir o modal e exibir o gráfico completo, agora passando dadosEmpresas
function abrirModal() {
    document.getElementById("myModal").style.display = "block";
    // Verifique se o gráfico completo já foi criado para evitar recriá-lo
    if (!graficoCompleto) {
        criarGraficoCompleto(dadosEmpresas); // Usa 'dadosEmpresas' global
    }
}

// Função para fechar o modal
function fecharModal() {
    document.getElementById("myModal").style.display = "none";
}

function calcularPrecoMedio(dadosEmpresas) {
    let total = 0;
    let count = 0;

    Object.keys(dadosEmpresas).forEach(empresa => {
        dadosEmpresas[empresa].precos.forEach(preco => {
            total += preco.valor;
            count++;
        });
    });

    return total / count;
}

// Função para criar o gráfico completo
function criarGraficoCompleto(dadosEmpresas) {
    const ctx = document.getElementById('modal-product-chart').getContext('2d');
    const coresEmpresas = {
        'AliExpress': '#E62E04',
        'Amazon': '#F69C06',
        'Americanas': '#F80032',
        'Casas Bahia': '#0332BC',
        'Dell': '#008DCC',
        'KaBum': '#FF6B0B',
        'Magalu': '#F2F2F2',
        'Mercado Livre': '#FFE700',
        'Nvidia': '#84BF04',
        'Pichau': '#EB0213',
        'Ponto Frio': '#FF7800',
        'Razer': '#16F20F',
        'Redragon': '#FF203B',
        'Terabyte': '#FFB001'
    };

    // Obter todas as datas e ordená-las
    let datas = [...new Set(dadosEmpresas[Object.keys(dadosEmpresas)[0]].precos
        .sort((a, b) => new Date(a.data) - new Date(b.data))
        .map(preco => new Date(preco.data).toLocaleDateString('pt-BR', {
            day: '2-digit',
            month: 'short'
        }))
    )];

    // Montar os datasets para cada empresa, ordenando os preços pela data correspondente
    const datasets = Object.keys(dadosEmpresas).map(empresa => {
        const precosOrdenados = dadosEmpresas[empresa].precos
            .sort((a, b) => new Date(a.data) - new Date(b.data))
            .map(preco => preco.valor);

        return {
            label: empresa,
            data: precosOrdenados,
            fill: false,
            borderColor: coresEmpresas[empresa] || '#000000',
            pointRadius: 4
        };
    });

    // Se o gráfico completo já existir, não o recrie
    if (graficoCompleto) {
        graficoCompleto.data.labels = datas;
        graficoCompleto.data.datasets = datasets;
        graficoCompleto.update(); // Atualiza o gráfico existente com novos dados, se necessário
    } else {
        graficoCompleto = new Chart(ctx, {
            type: 'line',
            data: {
                labels: datas,
                datasets: datasets
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#FFFFFF',
                            callback: function(value) {
                                return 'R$ ' + value;
                            }
                        },
                        grid: {
                            color: '#444444'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#FFFFFF',
                            font: {
                                size: 14
                            }
                        },
                        grid: {
                            color: '#444444'
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#FFFFFF',
                            font: {
                                size: 14
                            },
                            boxWidth: 20,
                            boxHeight: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: '#000000',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        callbacks: {
                            label: function(context) {
                                return 'R$ ' + context.raw;
                            }
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 20,
                        left: 10,
                        right: 10,
                        bottom: 20
                    }
                }
            }
        });
    }
}

// Função para criar o gráfico simplificado (sem datas nem preços)
function criarGraficoSimplificado(dadosEmpresas) {
    const chartElement = document.querySelector('.price-chart-section #product-chart');
    if (!chartElement) {
        console.error("Elemento 'product-chart' não encontrado.");
        return;
    }

    const ctx = chartElement.getContext('2d');

    if (graficoSimplificado) {
        graficoSimplificado.destroy();
    }

    const coresEmpresas = {
        'AliExpress': '#E62E04',
        'Amazon': '#F69C06',
        'Americanas': '#F80032',
        'Casas Bahia': '#0332BC',
        'Dell': '#008DCC',
        'KaBum': '#FF6B0B',
        'Magalu': '#F2F2F2',
        'Mercado Livre': '#FFE700',
        'Nvidia': '#84BF04',
        'Pichau': '#EB0213',
        'Ponto Frio': '#FF7800',
        'Razer': '#16F20F',
        'Redragon': '#FF203B',
        'Terabyte': '#FFB001'
    };

    const datasets = Object.keys(dadosEmpresas).map(empresa => ({
        label: empresa,
        data: dadosEmpresas[empresa].precos.map(preco => preco.valor).reverse(), // Inverte a ordem dos preços
        borderColor: coresEmpresas[empresa] || '#000000',
        pointRadius: 0,
        fill: false
    }));

    graficoSimplificado = new Chart(ctx, {
        type: 'line',
        data: {
            labels: Array(datasets[0].data.length).fill(''), // Remover datas
            datasets: datasets
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            },
            scales: { x: { display: false }, y: { display: false } }
        }
    });
}

// Função para gerar o HTML do produto e exibir as Company Boxes com o preço mais recente
function gerarHTMLProduto(produto, empresasLogos) {
    let produtoHTML = `<h3 class="product-name">${produto.nome}</h3>`;
    produtoHTML += `<p id="caminho">Home > ${produto.categoria} > ${produto.nome}</p>`;
    produtoHTML += `<div class="product-container">`;

    // Galeria de imagens
    produtoHTML += `
        <div class="image-gallery">
            <div class="main-image">
                <img id="currentImage" src="${produto.fotos[0]}" alt="Imagem principal">
                <button class="favorite-btn" id="saveProductBtn" onclick="toggleFavorite(this, ${produto.id})">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                        <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15"/>
                    </svg>
                </button>
            </div>
            <div class="thumbnails">`;

    // Adiciona as miniaturas das imagens
    produto.fotos.forEach((foto, index) => {
        produtoHTML += `
            <img class="thumbnail" src="${foto}" alt="Miniatura ${index + 1}" onclick="swapImage(this)">`;
    });

    produtoHTML += `
            </div>
        </div>`;

    // Detalhes do produto e empresas
    produtoHTML += `
        <div class="product-details">
            <div class="empresas-box">`;
    empresasLogos.forEach(empresa => {
        produtoHTML += `
                <div class="empresa-container">
                    <div class="company-box">
                        <img src="${empresa.logo_url}" alt="Logo da ${empresa.nome}">
                    </div>
                    <div class="company-shop">
                        <a class="shop-button" href="${empresa.link}" target="_blank">Ver na loja 
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                            </svg>
                        </a>
                        <span class="recent-price">R$ ${empresa.valor}</span>
                    </div>
                </div>`;
    });
    produtoHTML += `
            </div>
        </div>
    </div>`;

    return produtoHTML;
}

// Função para fechar o modal
function closeModal() {
    document.getElementById("myModal").style.display = "none";
}
window.onclick = function(event) {
    const modal = document.getElementById("myModal");
    if (event.target === modal) {
        fecharModal();  // Chama a função para fechar o modal
    }
};

// Carrega o produto e configura a página ao carregar o DOM
document.addEventListener('DOMContentLoaded', function() {
    carregarProdutoEspecifico();
});

function exibirDescricao(descricaoJSON) {
    const descricao = JSON.parse(descricaoJSON); // Parse do JSON para objeto

    // Construir o HTML dinamicamente
    let htmlDescricao = `<div class="descricao-detalhada">`;
    htmlDescricao += `<h2>Descrição</h2>`; // Título principal

    Object.keys(descricao).forEach((titulo) => {
        htmlDescricao += `
            <div class="secao-descricao">
                <h3 class="titulo-secao">${titulo}</h3> <!-- Título menor -->
                <p class="corpo-secao">${descricao[titulo].join(" ")}</p> <!-- Texto associado -->
            </div>`;
    });

    htmlDescricao += `</div>`;
    return htmlDescricao;
}

function criarTabelaEspecificacoes(especificacoesJson) {
    const especificacoes = JSON.parse(especificacoesJson);
    const tabela = document.createElement("table");

    for (const chave in especificacoes) {
        if (especificacoes.hasOwnProperty(chave)) {
            const linha = document.createElement("tr");

            // Coluna 1: Nome da especificação
            const colunaNome = document.createElement("td");
            colunaNome.textContent = chave;
            linha.appendChild(colunaNome);

            // Coluna 2: Valor da especificação
            const colunaValor = document.createElement("td");
            colunaValor.textContent = especificacoes[chave][0]; // Obtém o valor do array
            linha.appendChild(colunaValor);

            tabela.appendChild(linha);
        }
    }

    return tabela;
}


