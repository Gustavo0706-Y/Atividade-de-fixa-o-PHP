<?php
// 1. PRIMEIRO processamos o formulário e o banco de dados
require_once "config.php";

$erro = ""; // Variável para armazenar mensagens de validação

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $cpf      = trim($_POST['cpf']      ?? '');
    $email    = trim($_POST['email']    ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (empty($nome) || empty($email) || empty($cpf) || empty($telefone) || empty($endereco)) {
        $erro = "❌ Todos os campos são obrigatórios!";
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$nome, $cpf, $email, $telefone, $endereco]);
            
            // Agora sim o redirecionamento vai funcionar perfeitamente, pois nenhum HTML foi enviado ainda!
            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao salvar o cliente: " . $e->getMessage();
        }
    }
}

// 2. SÓ DEPOIS de processar o PHP, nós incluímos o visual HTML
include "cabecalho.php"; 
?>

<style>
    .form-container {
        background-color: var(--card-bg);
        border: 1px solid var(--border-color);
        padding: 25px;
        border-radius: 8px;
        max-width: 500px;
        margin: 20px auto;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        background-color: var(--bg-color);
        color: var(--text-color);
        box-sizing: border-box;
    }
    .btn {
        background-color: #28a745;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1em;
        width: 100%;
    }
    .btn:hover {
        background-color: #218838;
    }
    .btn-back {
        display: inline-block;
        margin-top: 15px;
        color: var(--text-color);
        text-decoration: none;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 15px;
        border: 1px solid #f5c6cb;
    }
</style>

<div class="form-container">
    <h2>➕ Cadastrar Cliente </h2>

    <?php if (!empty($erro)): ?>
        <div class="alert-danger"><?php echo $erro; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="nome">Nome: *</label>
            <input type="text" id="nome" name="nome"  value="<?php echo isset($nome) ? htmlspecialchars($nome) : ''; ?>">
        </div>


        <div class="form-group">
            <label for="cpf">CPF: *</label>
            <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14" value="<?php echo isset($cpf) ? htmlspecialchars($cpf) : ''; ?>">
        </div>




        <div class="form-group">
            <label for="email">E-mail: *</label>
            <input type="email" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?php echo isset($telefone) ? htmlspecialchars($telefone) : ''; ?>">
        </div>


        <div class="form-group">
            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco" value="<?php echo isset($endereco) ? htmlspecialchars($endereco) : ''; ?>">
        </div>

        <button type="submit" class="btn"> Salvar</button>
    </form>

    <div style="text-align: center;">
        <a href="clientes.php" class="btn-back"> Voltar para a Agenda</a>
    </div>
</div>

<script>
document.getElementById('cpf').addEventListener('input', function (e) {
    let value = e.target.value;
    
    // Remove qualquer caractere que não seja número
    value = value.replace(/\D/g, '');
    
    // Aplica a máscara progressivamente
    if (value.length > 3) value = value.replace(/^(\d{3})(\d)/, '$1.$2');
    if (value.length > 6) value = value.replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3');
    if (value.length > 9) value = value.replace(/^(\d{3})\.(\d{3})\.(\d{3})(\d)/, '$1.$2.$3-$4');
    
    e.target.value = value;
});
</script>

<?php include "rodape.php"; ?>