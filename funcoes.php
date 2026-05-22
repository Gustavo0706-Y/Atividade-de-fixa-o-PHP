<?php
// funcoes.php — funções reutilizáveis com banco de dados

function obterContatos(PDO $pdo): array {
    try {
        $stmt = $pdo->query("SELECT id, nome, email, telefone FROM contatos ORDER BY nome");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erro ao buscar contatos: " . $e->getMessage());
        return [];
    }
}

function exibirTabelaContatos(array $contatos): void {
    if (empty($contatos)) {
        echo "<p style='text-align: center; padding: 40px;'>📭 Nenhum contato encontrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    // Tarefa 22: Adicionada a coluna de "Ações"
    echo "    <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th style='text-align: center;'>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($contatos as $indice => $contato) {
        $num   = $indice + 1;
        $id    = (int)$contato['id'];
        $nome  = htmlspecialchars($contato['nome']);
        $email = htmlspecialchars($contato['email']);
        $fone  = htmlspecialchars($contato['telefone']);

        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$email}</td>\n";
        echo "      <td>{$fone}</td>\n";
        // Tarefa 22: Links passando o ID via parâmetro GET (?id=X) com estilização rápida
        echo "      <td style='text-align: center;'>\n";
        echo "          <a href='editar_contato.php?id={$id}' style='background-color: #ffc107; color: #212529; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em; margin-right: 5px;'>✏️ Editar</a>\n";
        echo "          <a href='excluir_contato.php?id={$id}' style='background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em;'>🗑️ Excluir</a>\n";
        echo "      </td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
    
    echo "<p style='margin-top: 20px; text-align: right;'>📊 Total de contatos: <strong>" . count($contatos) . "</strong></p>";
}
?>