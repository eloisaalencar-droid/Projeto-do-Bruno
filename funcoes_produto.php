<?php
// funcoes_produtos.php — funções para produtos

/**
 * Retorna o array de produtos do banco de dados.
 */
function obterProdutos(PDO $pdo): array {
    $stmt = $pdo->query('SELECT * FROM produtos ORDER BY nome');
    return $stmt->fetchAll();
}

/**
 * Formata um valor para moeda brasileira (R$)
 */
function formatarMoeda($valor): string {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

/**
 * Renderiza a tabela HTML com a lista de produtos.
 */
function exibirTabelaProdutos(array $produtos): void {
    if (empty($produtos)) {
        echo "<p>Nenhum produto encontrado.</p>";
        return;
    }

    echo "<table border='1' cellpadding='8' style='width: 100%; border-collapse: collapse;'>\n";
    echo "  <thead>\n";
    echo "    <tr>\n";
    echo "      <th>ID</th>\n";
    echo "      <th>Imagem</th>\n";
    echo "      <th>Nome</th>\n";
    echo "      <th>Descrição</th>\n";
    echo "      <th>Preço</th>\n";
    echo "      <th>Quantidade</th>\n";
    echo "      <th>Ações</th>\n";
    echo "    </tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($produtos as $produto) {
        $id         = $produto['id'];
        $nome       = htmlspecialchars($produto['nome']);
        $descricao  = htmlspecialchars($produto['descricao']);
        $preco      = formatarMoeda($produto['preco']);
        $quantidade = $produto['quantidade'];
        
        // Exibir imagem (se existir)
        $imagemHtml = '';
        if (!empty($produto['imagem']) && file_exists($produto['imagem'])) {
            $imagemHtml = "<img src='{$produto['imagem']}' alt='{$nome}' style='width: 50px; height: 50px; object-fit: cover;'>";
        } else {
            $imagemHtml = "<span style='color: gray;'>📷 Sem imagem</span>";
        }

        echo "    <tr>\n";
        echo "        <td style='text-align: center;'>{$id}</td>\n";
        echo "        <td style='text-align: center;'>{$imagemHtml}</td>\n";
        echo "        <td><strong>{$nome}</strong></td>\n";
        echo "        <td>{$descricao}</td>\n";
        echo "        <td style='color: green; font-weight: bold;'>{$preco}</td>\n";
        
        // Estilo diferente para quantidade baixa
        $quantidadeStyle = '';
        if ($quantidade <= 0) {
            $quantidadeStyle = 'style="color: red; font-weight: bold;"';
        } elseif ($quantidade <= 5) {
            $quantidadeStyle = 'style="color: orange; font-weight: bold;"';
        }
        
        echo "        <td {$quantidadeStyle}>{$quantidade}</td>\n";
        echo "        <td>\n";
        echo "            <a href='editar_produto.php?id={$id}'>✏️ Editar</a>\n";
        echo "            |\n";
        echo "            <a href='excluir_produto.php?id={$id}' onclick='return confirm(\"Tem certeza que deseja excluir este produto?\")'>🗑️ Excluir</a>\n";
        echo "        </td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}

/**
 * Função para validar e processar upload de imagem
 */
function uploadImagem($arquivo, $produtoId = null): ?string {
    if (!isset($arquivo) || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // Nenhum arquivo enviado
    }
    
    // Verifica se houve erro no upload
    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        echo "<p style='color: red;'>Erro no upload da imagem: Código " . $arquivo['error'] . "</p>";
        return null;
    }
    
    // Tipos de imagem permitidos
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $extensoes = [
        'image/jpeg' => '.jpg',
        'image/png' => '.png',
        'image/gif' => '.gif',
        'image/webp' => '.webp'
    ];
    
    $tipo = $arquivo['type'];
    if (!in_array($tipo, $tiposPermitidos)) {
        echo "<p style='color: red;'>Tipo de arquivo não permitido. Use JPG, PNG, GIF ou WEBP.</p>";
        return null;
    }
    
    // Tamanho máximo: 2MB
    if ($arquivo['size'] > 2 * 1024 * 1024) {
        echo "<p style='color: red;'>Arquivo muito grande. Máximo 2MB.</p>";
        return null;
    }
    
    // Criar diretório se não existir
    $diretorio = 'uploads/produtos/';
    if (!file_exists($diretorio)) {
        mkdir($diretorio, 0777, true);
    }
    
    // Gerar nome único para o arquivo
    $extensao = $extensoes[$tipo];
    $nomeArquivo = time() . '_' . uniqid() . $extensao;
    $caminhoCompleto = $diretorio . $nomeArquivo;
    
    // Mover o arquivo
    if (move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        return $caminhoCompleto;
    }
    
    echo "<p style='color: red;'>Erro ao salvar a imagem.</p>";
    return null;
}
?>