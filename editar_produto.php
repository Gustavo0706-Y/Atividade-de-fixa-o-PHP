<?php
// editar_produto.php (Lembre-se de salvar com este nome se preferir)
require_once "config.php";

// (a) Receber e validar o ID via GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: produtos.php');
    exit;
}

$erro = "";

// (b) Buscar o produto no banco para pré-preencher o formulário
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

// Se o ID não existir no banco, volta para a produtos.php
if (!$produto) {
    header('Location: produtos.php');
    exit;
}

// (d) Ao enviar via POST, executa o UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    
    // Tratando o preço (trocando vírgula por ponto para validar corretamente)
    $precoRaw  = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $preco     = filter_var($precoRaw, FILTER_VALIDATE_FLOAT);
    
    $estoque   = filter_input(INPUT_POST, 'estoque', FILTER_VALIDATE_INT);
    
    // CORREÇÃO: Por padrão, mantém o nome da imagem que já está salva no banco
    $nomeArquivo = $produto['imagem']; 

    // Validações obrigatórias e numéricas (Tarefa 38)
    if (empty($nome) || $preco === false || $estoque === false) {
        $erro = "❌ Por favor, preencha os campos obrigatórios com dados válidos.";
    } elseif ($preco <= 0) {
        $erro = "❌ O preço deve ser um número positivo maior que zero.";
    } elseif ($estoque < 0) {
        $erro = "❌ O estoque não pode ser um número negativo.";
    } else {
        
        // CORREÇÃO - Tarefa 36: Processamento do Upload da Nova Imagem (usando $_FILES)
        if (!empty($_FILES['imagem']['name']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $extensao   = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
            
            // Segurança extra: verificando o tipo real do arquivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeReal = finfo_file($finfo, $_FILES['imagem']['tmp_name']);
            finfo_close($finfo);
            $mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array(strtolower($extensao), $permitidos) || !in_array($mimeReal, $mimesPermitidos)) {
                $erro = '❌ Tipo de imagem não permitido (Apenas JPG, PNG e WEBP).';
            } else {
                // Se o produto já tinha uma imagem velha na pasta, apaga ela para não acumular lixo
                if (!empty($produto['imagem']) && file_exists('uploads/' . $produto['imagem'])) {
                    unlink('uploads/' . $produto['imagem']);
                }
                
                // Gera o nome único pedido na atividade
                $nomeArquivo = uniqid('prod_') . '.' . $extensao;
                move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
            }
        }

        // Se não houver erros de imagem, executa a atualização no banco
        if (empty($erro)) {
            try {
                $stmtUpdate = $pdo->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?");
                $stmtUpdate->execute([$nome, $descricao, $preco, $estoque, $nomeArquivo, $id]);
                
                header('Location: produtos.php');
                exit;
            } catch (PDOException $e) {
                $erro = "Erro ao atualizar produto: " . $e->getMessage();
            }
        }
    }
}

include "cabecalho.php";
?>

<style>
    .form-container { background-color: var(--card-bg); border: 1px solid var(--border-color); padding: 25px; border-radius: 8px; max-width: 500px; margin: 20px auto; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px; background-color: var(--bg-color); color: var(--text-color); box-sizing: border-box; }
    .btn { background-color: #ffc107; color: #212529; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; width: 100%; font-weight: bold; }
    .btn:hover { background-color: #e0a800; }
    .btn-back { display: inline-block; margin-top: 15px; color: var(--text-color); text-decoration: none; }
    .alert-danger { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #f5c6cb; }
</style>

<div class="form-container">
    <h2>✏️ Editar Produto</h2>

    <?php if (!empty($erro)): ?>
        <div class="alert-danger"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nome">Nome: *</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição: *</label>
            <input type="text" id="descricao" name="descricao" value="<?php echo htmlspecialchars($produto['descricao'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="preco">Preço: *</label>
            <input type="text" inputmode="decimal" id="preco" name="preco" value="<?php echo htmlspecialchars($produto['preco']); ?>" required>
        </div>

        <div class="form-group">
            <label for="estoque">Estoque: *</label>
            <input type="number" id="estoque" name="estoque" min="0" value="<?php echo htmlspecialchars($produto['estoque']); ?>" required>
        </div>

        <div class="form-group">
            <label for="imagem">Imagem do Produto:</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
    
            <?php if (!empty($produto['imagem'])): ?>
                <p style="font-size: 0.85em; margin-top: 5px; margin-bottom: 2px;">Imagem atual:</p>
                <img src="uploads/<?php echo htmlspecialchars($produto['imagem']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;" alt="Imagem atual">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn">✏️ Salvar Alterações</button>
    </form>

    <div style="text-align: center;">
        <a href="produtos.php" class="btn-back">Cancelar</a>
    </div>
</div>

<?php include "rodape.php"; ?>