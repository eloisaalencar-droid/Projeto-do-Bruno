<?php
// produtos.php — página principal de produtos

require_once "conexao.php";
include "cabecalho.php";
?>

<h2> Lista de Produtos</h2>



<?php
// Buscar produtos do banco
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($produtos)):
?>
    <p>Nenhum produto encontrado.</p>
<?php else: ?>
    <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
        <thead style="background-color: #333; color: white;">
            <tr>
                <th>ID</th>
                <th>Imagem</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $produto): ?>
                <?php
                // Formatar preço para moeda brasileira
                $precoFormatado = 'R$ ' . number_format($produto['preco'], 2, ',', '.');
                
                // Verificar estoque baixo
                $estoqueStyle = '';
                if ($produto['estoque'] <= 0) {
                    $estoqueStyle = 'style="color: red; font-weight: bold;"';
                } elseif ($produto['estoque'] <= 5) {
                    $estoqueStyle = 'style="color: orange; font-weight: bold;"';
                }
                
                // Processar imagem
                $imagemHtml = '';
                if (!empty($produto['imagem']) && file_exists($produto['imagem'])) {
                    $imagemHtml = "<img src='{$produto['imagem']}' alt='{$produto['nome']}' style='width: 50px; height: 50px; object-fit: cover; border-radius: 5px;'>";
                } else {
                    $imagemHtml = "<span style='color: gray; font-size: 24px;'></span><br><small>Sem imagem</small>";
                }
                ?>
                <tr>
                    <td style="text-align: center;"><?php echo $produto['id']; ?></td>
                    <td style="text-align: center;"><?php echo $imagemHtml; ?></td>
                    <td><strong><?php echo htmlspecialchars($produto['nome']); ?></strong></td>
                    <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                    <td style="color: green; font-weight: bold;"><?php echo $precoFormatado; ?></td>
                    <td <?php echo $estoqueStyle; ?>><?php echo $produto['estoque']; ?></td>
                    <td>
                        |
                        <a href="excluir_produto.php?id=<?php echo $produto['id']; ?>" 
                           onclick="return confirm('Tem certeza que deseja excluir este produto?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<br>
<a href="cadastrar_produto.php" style="background-color: #4CAF50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
     Novo Produto
</a>

<?php include "rodape.php"; ?>