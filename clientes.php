<?php
// index.php — página principal com banco de dados

require_once "config.php";    
include "cabecalho.php";     
require_once "funcoes_clientes.php";   

// 21. Adicione um link em index.php para a página de cadastro
echo '<div style="margin-bottom: 20px; text-align: right;">';
echo '  <a href="cadastro_clientes.php" style="background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">➕ Novo Cliente</a>';
echo '</div>';

$clientes = obterClientes($pdo);
exibirTabelaClientes($clientes);

include "rodape.php"; 
?>