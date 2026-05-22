<?php
// editar_cliente.php
require_once "config.php";

// (a) Receber e validar o ID via GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: clientes.php');
    exit;
}

$erro = "";

// (b) Buscar o cliente no banco para pré-preencher o formulário
$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

// Se o ID não existir no banco, volta para a clientes.php
if (!$cliente) {
    header('Location: clientes.php');
    exit;
}

// (d) Ao enviar via POST, executa o UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $cpf      = trim($_POST['cpf']      ?? '');
    $email    = trim($_POST['email']    ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (empty($nome) || empty($email) || empty($cpf) || empty($telefone) || empty($endereco)) {
        $erro = "❌ Os campos Nome e E-mail são obrigatórios!";
    } else {
        try {
            $stmtUpdate = $pdo->prepare("UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
            $stmtUpdate->execute([$nome, $cpf, $email, $telefone, $endereco, $id]);
            
            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao atualizar cliente: " . $e->getMessage();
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
    <h2> Editar Cliente</h2>

    <?php if (!empty($erro)): ?>
        <div class="alert-danger"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="nome">Nome: *</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>">
        </div>

        <div class="form-group">
            <label for="cpf">CPF: *</label>
            <input type="text" id="cpf" name="cpf" value="<?php echo htmlspecialchars($cliente['cpf']); ?>">

        </div>

        <div class="form-group">
            <label for="email">E-mail: *</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>">
        </div>

        <div class="form-group">
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($cliente['telefone']); ?>">
        </div>

        <div class="form-group">
            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco" value="<?php echo htmlspecialchars($cliente['endereco']); ?>">
        </div>

        <button type="submit" class="btn">✏️ Salvar Alterações</button>
    </form>

    <div style="text-align: center;">
        <a href="clientes.php" class="btn-back"> Cancelar</a>
    </div>
</div>

<?php include "rodape.php"; ?>