<?php
// Certifique-se de ativar erros durante o desenvolvimento para facilitar a depuração
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['search'])) {
    // Obtem o termo de pesquisa enviado pela requisição GET
    $query = $_GET['search'];
    
    // URL da API que retorna os produtos
    $api_url = "URL_DA_SUA_API"; // Substitua por sua URL da API
    
    // Fazendo a requisição à API para obter os produtos
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // Converte a resposta JSON em um array PHP
    $products = json_decode($response, true);
    $filtered_products = [];

    // Verifica se a API retornou dados válidos
    if (is_array($products)) {
        // Filtra os produtos que contêm o termo de pesquisa no nome
        foreach ($products as $product) {
            if (stripos($product['name'], $query) !== false) {
                $filtered_products[] = $product;
            }
        }
    }

    // Define o cabeçalho para JSON e retorna os resultados
    header('Content-Type: application/json');
    echo json_encode($filtered_products);
    exit;
}
?>
