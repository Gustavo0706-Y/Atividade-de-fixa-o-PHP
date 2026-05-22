<?php
// config.php — Configurações de conexão com o banco de dados

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); 


define('DB_NAME', 'atividade2'); 

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em caso de erro
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna arrays associativos
        PDO::ATTR_EMULATE_PREPARES   => false                  // Desativa a emulação de prepared statements
    ]);
} catch (PDOException $e) {
    // Captura o erro de forma controlada para não expor dados sensíveis na tela
    die("Erro de conexão com o banco de dados: " . $e->getMessage());
}

/* ----------------------------------------------------------------------------
   RESPOSTA DA TAREFA 11: Diferença entre ERRMODE_EXCEPTION e ERRMODE_SILENT
   
   - PDO::ERRMODE_SILENT (Padrão): Se ocorrer um erro em uma consulta, o PHP não 
     avisa nada na tela e o script continua rodando. Para descobrir o erro, você 
     é obrigado a checar manualmente usando métodos como $pdo->errorInfo(). 
     É perigoso porque erros graves podem passar batidos.
     
   - PDO::ERRMODE_EXCEPTION: É o modo mais seguro e moderno. Se qualquer erro 
     acontecer, o PDO interrompe a execução e lança uma exceção (PDOException). 
     Isso nos permite capturar o erro em um bloco try-catch (como fizemos acima) 
     e tratá-lo adequadamente, impedindo que a aplicação continue rodando com falhas.
   ---------------------------------------------------------------------------- */
?>