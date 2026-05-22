<?php


function obterProdutos(PDO $pdo): array {
    try {
        $stmt = $pdo->query("SELECT id, nome, descricao, preco, estoque, imagem FROM produtos ORDER BY nome");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erro ao buscar produtos: " . $e->getMessage());
        return [];
    }
}

function exibirTabelaProdutos(array $produtos): void {
    if (empty($produtos)) {
        echo "<p style='text-align: center; padding: 40px;'>📭 Nenhum produto encontrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr><th>#</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Estoque</th><th>Imagem</th><th style='text-align: center;'>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($produtos as $indice => $produto) {
        $num   = $indice + 1;
        $id    = (int)$produto['id'];
        $nome  = htmlspecialchars($produto['nome']);
        $descricao   = htmlspecialchars($produto['descricao']); 
        $precoFormatado = "R$ " . number_format((float)$produto['preco'], 2, ',', '.');
        $estoque  = htmlspecialchars($produto['estoque']);
        $foto = !empty($produto['imagem']) ? $produto['imagem'] : 'sem-foto.png';
        $imagemTag = "<img src='uploads/{$foto}' alt='{$nome}' style='width:50px; height:50px; object-fit:cover; border-radius:4px;'>";
  

        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$descricao}</td>\n";
        echo "      <td>{$precoFormatado}</td>\n";
        echo "      <td>{$estoque}</td>\n";
        echo "      <td>{$imagemTag}</td>\n";

        
        // Tarefa 22: Links passando o ID via parâmetro GET (?id=X) com estilização rápida
        echo "      <td style='text-align: center;'>\n";
        echo "          <a href='editar_produto.php?id={$id}' style='background-color: #ffc107; color: #212529; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em; margin-right: 5px;'>✏️ Editar</a>\n";
        echo "          <a href='excluir_produto.php?id={$id}' style='background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em;'>🗑️ Excluir</a>\n";
        echo "      </td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
    
    echo "<p style='margin-top: 20px; text-align: right;'>📊 Total de produtos: <strong>" . count($produtos) . "</strong></p>";
}

?>