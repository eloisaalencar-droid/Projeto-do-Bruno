<?php
include 'cabecalho.php';
include 'conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Contato não encontrado.</p>";
    include 'rodape.php';
    exit;
}

// Buscar dados do contato (sintaxe PDO)
$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
$stmt->execute([$id]);
$contato = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contato) {
    echo "<p>Contato não encontrado.</p>";
    include 'rodape.php';
    exit;
}

// Se confirmou a exclusão
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>

<h2>Excluir Contato</h2>
<p>Tem certeza que deseja excluir esse contato ?</p>


<form method="POST">
    <button type="submit" style="color: red;"> excluir</button>
    <button href="index.php" type="submit" style="color:blue;">Cancelar</button>
</form>

<?php include 'rodape.php'; ?>