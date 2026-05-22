<?php
// excluir_contato.php
require_once "config.php";

// (a) Receber o ID via GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: produtos.php');
    exit;
}

// Buscar dados apenas para exibir na confirmação visual
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    header('Location: produtos.php');
    exit;
}

// (b) Executar o DELETE apenas após a confirmação via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmtDelete = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $stmtDelete->execute([$id]);
        
        // (c) Redirecionar de volta para produtos.php
        header('Location: produtos.php');
        exit;
    } catch (PDOException $e) {
        $erro = "Erro ao excluir produto: " . $e->getMessage();
    }
}

include "cabecalho.php";
?>

<style>
    .confirm-container { background-color: var(--card-bg); border: 1px solid #dc3545; padding: 30px; border-radius: 8px; max-width: 500px; margin: 40px auto; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .btn-delete { background-color: #dc3545; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; font-weight: bold; width: 100%; margin-bottom: 10px; }
    .btn-delete:hover { background-color: #c82333; }
    .btn-cancel { display: inline-block; color: var(--text-color); text-decoration: none; margin-top: 10px; }
    .contact-box { background-color: var(--bg-color); border: 1px solid var(--border-color); padding: 15px; border-radius: 6px; margin: 20px 0; text-align: left; }
</style>

<div class="confirm-container">
    <h2 style="color: #dc3545; margin-top: 0;">⚠️ Confirmar Exclusão</h2>
    <p>Tem certeza de que deseja excluir permanentemente o produto abaixo?</p>
    
    <div class="contact-box">
        <strong>Nome:</strong> <?php echo htmlspecialchars($produto['nome']); ?><br>
        <strong>Descrição:</strong> <?php echo htmlspecialchars($produto['descricao']); ?><br>
        <strong>Preço:</strong> <?php echo htmlspecialchars($produto['preco']); ?><br>
        <strong>Estoque:</strong> <?php echo htmlspecialchars($produto['estoque'] ?: 'Não informado'); ?>
        <strong>Imagem:</strong> <?php echo htmlspecialchars($produto['imagem'] ?: 'Não informado'); ?>
    </div>

    <form action="" method="POST">
        <button type="submit" class="btn-delete">❌ Sim, Excluir </button>
    </form>
    
    <a href="produtos.php" class="btn-cancel"> Não, Cancelar e Voltar</a>
</div>

<?php include "rodape.php"; ?>