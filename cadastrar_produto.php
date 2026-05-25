<?php
// cadastrar_produto.php - Cadastro de produtos

// CRIA A PASTA AUTOMATICAMENTE
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}
if (!is_dir('uploads/produtos')) {
    mkdir('uploads/produtos', 0777, true);
}

include 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = str_replace(',', '.', str_replace('R$', '', trim($_POST['preco'])));
    $preco = floatval($preco);
    $quantidade = intval($_POST['estoque']);
    $caminhoImagem = '';
    
    if (empty($nome)) {
        $erro = "Nome é obrigatório!";
    } elseif (empty($descricao)) {
        $erro = "Descrição é obrigatória!";
    } elseif ($preco <= 0) {
        $erro = "Preço inválido!";
    }
    
    // Upload da imagem
    if (empty($erro) && !empty($_FILES['imagem']['name'])) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array(strtolower($extensao), $permitidos)) {
            $erro = 'Tipo de imagem não permitido. Use JPG, PNG ou WEBP.';
        } else {
            $nomeArquivo = uniqid('prod_') . '.' . $extensao;
            move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
            $caminhoImagem = 'uploads/' . $nomeArquivo;
        }
    }
    
    if (empty($erro)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $descricao, $preco, $quantidade, $caminhoImagem]);
            header('Location: produtos.php');
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao cadastrar: " . $e->getMessage();
        }
    }
}

include 'cabecalho.php';
?>

<h2> Cadastrar Novo Produto</h2>

<?php if ($erro): ?>
    <p style="color: red;"> <?php echo $erro; ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Nome do Produto:</label><br>
    <input type="text" name="nome" required size="50"><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao" rows="4" cols="50" required></textarea><br><br>

    <label>Preço:</label><br>
    <input type="text" name="preco" placeholder="R$ 0,00" required><br><br>

    <label>estoque:</label><br>
    <input type="number" name="estoque" min="0" value="0"><br><br>

   
    <label class="btn-imagem">
        Escolher Imagem
        <input type="file" name="imagem" accept="image/*" style="display: none;">
    </label>
    <br><br>
    <small>Formatos: JPG, PNG, WEBP. Máximo 2MB.</small><br><br>

    <button type="submit" style="background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;"> Cadastrar</button>
    <a href="produtos.php" style="background-color: #f44336; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; margin-left: 10px; display: inline-block; font-size: 14px; text-align: center;"> Cancelar</a>
</form>

<style>
    .btn-imagem {
        background-color:rgb(179, 97, 4);
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        display: inline-block;
    }
    .btn-imagem:hover {
        background-color:rgba(218, 94, 11, 0.82);
    }
</style>


<?php include 'rodape.php'; ?>