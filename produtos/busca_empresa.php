<?php
header("Access-Control-Allow-Origin: *");

$con = mysqli_connect('localhost', 'u947683216_tcc', '@A06E13T16H17P30tcc', 'u947683216_tccbanco') or die('Erro ao conectar ao banco de dados');


if (isset($_GET['nome'])) {
    $empresaNome = mysqli_real_escape_string($con, $_GET['nome']);
    

    $sql = "SELECT nome, logo_url FROM empresas_logo WHERE nome = '$empresaNome'";
    $result = mysqli_query($con, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $empresa = mysqli_fetch_assoc($result);
        echo json_encode($empresa); 
    } else {
        echo json_encode(['error' => 'Empresa não encontrada']);
    }
}

?>
