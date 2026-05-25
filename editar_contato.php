<?php
include 'cabecalho.php';
include 'conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Contato não encontrado.</p>";
    include 'rodape.php';
    exit;
}

// Buscar contato (PDO)
$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
$stmt->execute([$id]);
$contato = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contato) {
    echo "<p>Contato não encontrado.</p>";
    include 'rodape.php';
    exit;
}

// ATUALIZAR - só entra aqui se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);

    if (!empty($nome) && !empty($email)) {
        $stmt = $pdo->prepare("UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $telefone, $id]);
        header('Location: index.php');
        exit;
    } else {
        echo "<p style='color: red;'>Nome e Email são obrigatórios!</p>";
    }
}
?>

<h2>Editar Contato</h2>

<form method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($contato['nome']); ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($contato['email']); ?>" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?php echo htmlspecialchars($contato['telefone']); ?>"><br><br>

    <button type="submit" name="editar">Salvar Alterações</button>
    <button href="index.php"> Voltar</button>
</form>

<?php include 'rodape.php'; ?>