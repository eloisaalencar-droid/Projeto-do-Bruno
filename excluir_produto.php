<?php
// excluir_produto.php - Excluir produto com confirmação

include 'conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: produtos.php');
    exit;
}

// Buscar produto para mostrar os dados e também para deletar a imagem
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    header('Location: produtos.php');
    exit;
}

// Processar exclusão via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmar'])) {
    // Deletar a imagem do servidor se existir
    if (!empty($produto['imagem']) && file_exists($produto['imagem'])) {
        unlink($produto['imagem']); // Remove o arquivo da pasta
    }
    
    // Deletar do banco de dados
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: produtos.php');
    exit;
}

include 'cabecalho.php';
?>

<style>
    .confirmar-exclusao {
        max-width: 500px;
        margin: 0 auto;
        background-color: #fff3f3;
        border: 1px solid #ffcccc;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
    }
    
    .confirmar-exclusao h2 {
        color: #c62828;
    }
    
    .produto-info {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin: 20px 0;
        text-align: left;
    }
    
    .produto-info img {
        max-width: 150px;
        display: block;
        margin: 10px auto;
        border-radius: 8px;
    }
    
    .btn-excluir {
        background-color: #c62828;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        margin-right: 10px;
    }
    
    .btn-excluir:hover {
        background-color: #b71c1c;
    }
    
    .btn-cancelar {
        background-color: #666;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        display: inline-block;
    }
    
    .btn-cancelar:hover {
        background-color: #555;
    }
</style>

<div class="confirmar-exclusao">
    <h2> Excluir Produto</h2>
    
    <p>Tem certeza que deseja excluir o produto abaixo?</p>
    
    <div class="produto-info">
        <?php if (!empty($produto['imagem']) && file_exists($produto['imagem'])): ?>
            <img src="<?php echo $produto['imagem']; ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
        <?php else: ?>
            <div style="text-align: center; font-size: 48px;"></div>
        <?php endif; ?>
        
        <p><strong>Nome:</strong> <?php echo htmlspecialchars($produto['nome']); ?></p>
        <p><strong>Descrição:</strong> <?php echo htmlspecialchars($produto['descricao']); ?></p>
        <p><strong>Preço:</strong> R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
        <p><strong>Quantidade:</strong> <?php echo $produto['estoque']; ?></p>
    </div>
    
    <form method="POST">
        <button type="submit" name="confirmar" class="btn-excluir"> Sim, excluir produto</button>
        <a href="produtos.php" class="btn-cancelar"> Cancelar</a>
    </form>
</div>

<?php include 'rodape.php'; ?>