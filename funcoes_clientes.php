<?php

function validarFormatoCPF(string $cpf): bool {
    // Verifica se tem exatamente 14 caracteres
    if (strlen($cpf) !== 14) {
        return false;
    }

    // Expressão regular para validar o formato 000.000.000-00
    $padrao = '/^\d{3}\.\d{3}\.\d{3}-\d{2}$/';

    return (bool) preg_match($padrao, $cpf);
}

/**
 * Valida se o telefone está no formato (XX) XXXXX-XXXX ou (XX) XXXX-XXXX
 */
function validarFormatoTelefone(string $telefone): bool {
    // Esta expressão aceita:
    // (XX) 9XXXX-XXXX (Celular) ou (XX) XXXX-XXXX (Fixo)
    // O espaço depois do parêntese é opcional, e o hífen é obrigatório.
    $padrao = '/^\(\d{2}\)\s?\d{4,5}-\d{4}$/';

    return (bool) preg_match($padrao, $telefone);
}

// --- Exemplo de uso no processamento do formulário ---
// (Você deve usar essa lógica de validação dentro do seu arquivo 'cadastro_cliente.php' ou 'editar_cliente.php')
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cpf = $_POST['cpf'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $erro = "";

    if (!validarFormatoCPF($cpf)) {
        $erro = "❌ Por favor, insira o CPF no formato correto (000.000.000-00).";
    } elseif (!empty($telefone) && !validarFormatoTelefone($telefone)) {
        // Deixei a validação passar caso o telefone esteja vazio (se ele for opcional)
        // Se for obrigatório, remova o "!empty($telefone) &&"
        $erro = "❌ Por favor, insira o Telefone no formato correto (00) 90000-0000 ou (00) 0000-0000.";
    } else {
        // Sucesso: Prossegue com a inserção/edição no banco de dados
    }
}

function obterClientes(PDO $pdo): array {
    try {
        $stmt = $pdo->query("SELECT id, nome, cpf, email, telefone, endereco FROM clientes ORDER BY nome");
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Boa prática usar FETCH_ASSOC
    } catch (PDOException $e) {
        error_log("Erro ao buscar clientes: " . $e->getMessage());
        return [];
    }
}

function exibirTabelaClientes(array $clientes): void {
    if (empty($clientes)) {
        echo "<p style='text-align: center; padding: 40px;'>📭 Nenhum cliente encontrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr><th>#</th><th>Nome</th><th>CPF</th><th>E-mail</th><th>Telefone</th><th>Endereço</th><th style='text-align: center;'>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($clientes as $indice => $cliente) {
        $num   = $indice + 1;
        $id    = (int)$cliente['id'];
        $nome  = htmlspecialchars($cliente['nome']);
        $cpf   = htmlspecialchars($cliente['cpf']); 
        $email = htmlspecialchars($cliente['email']);
        $fone  = htmlspecialchars($cliente['telefone']);
        $end   = htmlspecialchars($cliente['endereco']);

        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$cpf}</td>\n";
        echo "      <td>{$email}</td>\n";
        echo "      <td>{$fone}</td>\n";
        echo "      <td>{$end}</td>\n";

        // Links passando o ID via parâmetro GET (?id=X)
        echo "      <td style='text-align: center;'>\n";
        echo "          <a href='editar_cliente.php?id={$id}' style='background-color: #ffc107; color: #212529; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em; margin-right: 5px;'>✏️ Editar</a>\n";
        echo "          <a href='excluir_cliente.php?id={$id}' style='background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em;' onclick='return confirm(\"Deseja realmente excluir este cliente?\")'>🗑️ Excluir</a>\n";
        echo "      </td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
    
    echo "<p style='margin-top: 20px; text-align: right;'>📊 Total de clientes: <strong>" . count($clientes) . "</strong></p>";
}
?>