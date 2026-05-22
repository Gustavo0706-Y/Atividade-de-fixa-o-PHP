<?php
// index.php — página principal com banco de dados

require_once "config.php";    
include "cabecalho.php";     
require_once "funcoes_produto.php";   

// 21. Adicione um link em index.php para a página de cadastro
echo '<div style="margin-bottom: 20px; text-align: right;">';
echo '  <a href="cadastro_produto.php" style="background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">➕ Novo Produto</a>';
echo '</div>';

$produtos = obterProdutos($pdo);
exibirTabelaProdutos($produtos);

include "rodape.php"; 
?>