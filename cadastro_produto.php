<?php
// cadastro_produto.php
require_once "config.php";

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    
    // Tratando o preço (substituindo vírgula por ponto para o banco de dados)
    $precoRaw  = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $preco     = filter_var($precoRaw, FILTER_VALIDATE_FLOAT);
    
    $estoque   = filter_input(INPUT_POST, 'estoque', FILTER_VALIDATE_INT);
    $nomeArquivo = null; // Caso não envie foto, salva como NULL

    // Validações básicas
    if (empty($nome) || $preco === false || $estoque === false) {
        $erro = " Por favor, preencha os campos obrigatórios com dados válidos.";
    } 
    // Tarefa 38: Validação de preço positivo e estoque não negativo
    elseif ($preco <= 0) {
        $erro = " O preço deve ser um número maior que zero.";
    } 
    elseif ($estoque < 0) {
        $erro = " O estoque não pode ser um número negativo.";
    } 
    else {
        // Tarefa 36: Processamento seguro do Upload da Imagem
        if (!empty($_FILES['imagem']['name']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            
            $extensao  = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
            
            //  Segurança: Validando extensão E o tipo MIME real do arquivo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeReal = finfo_file($finfo, $_FILES['imagem']['tmp_name']);
            finfo_close($finfo);

            $mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array(strtolower($extensao), $permitidos) || !in_array($mimeReal, $mimesPermitidos)) {
                $erro = ' Tipo de imagem inválido ou não permitido (Apenas JPG, PNG e WEBP).';
            } else {
                // Nome único gerado pelo servidor para evitar colisões e brechas de segurança
                $nomeArquivo = uniqid('prod_') . '.' . $extensao;
                
                if (!move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo)) {
                    $erro = ' Falha ao mover o arquivo para a pasta de destino.';
                    $nomeArquivo = null;
                }
            }
        }

        // Se não houver erros de imagem, salva no banco
        if (empty($erro)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nome, $descricao, $preco, $estoque, $nomeArquivo]);
                
                header('Location: produtos.php');
                exit;
            } catch (PDOException $e) {
                $erro = "Erro ao cadastrar produto: " . $e->getMessage();
            }
        }
    }
}

include "cabecalho.php";
?>

<style>
    .form-container { background-color: var(--card-bg, #fff); padding: 25px; border-radius: 8px; max-width: 500px; margin: 20px auto; border: 1px solid #ddd; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
    .btn { background-color: #ffc107; color: #212529; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; width: 100%; font-weight: bold; }
    .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>

<div class="form-container">
    <h2>📦 Novo Produto</h2>

    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nome">Nome do Produto: *</label>
            <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($nome ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="3"><?php echo htmlspecialchars($descricao ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <label for="preco">Preço (Ex: 29,90): *</label>
            <input type="text" id="preco" name="preco" placeholder="0,00" required value="<?php echo htmlspecialchars($_POST['preco'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="estoque">Quantidade em Estoque: *</label>
            <input type="number" id="estoque" name="estoque" min="0" required value="<?php echo htmlspecialchars($_POST['estoque'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="imagem">Imagem do Produto:</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
        </div>

        <button type="submit" class="btn">Cadastrar Produto</button>
    </form>
    
    <div style="text-align: center; margin-top: 15px;">
        <a href="produtos.php" style="color: #666; text-decoration: none;">Voltar para listagem</a>
    </div>
</div>

<?php include "rodape.php"; ?>