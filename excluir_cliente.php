<?php
// excluir_cliente.php - versão simples
include 'conexao.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Mostra confirmação
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmar'])) {
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: clientes.php');
        exit;
    }
 include 'cabecalho.php';
?>
    
    <h2>Excluir Cliente</h2>
    <p>Tem certeza que deseja excluir este cliente?</p>
    
    <form method="POST">
        <button type="submit" name="confirmar" style="color: red;">Sim, excluir</button>
        <a href="clientes.php">Cancelar</a>
    </form>
    
    <?php
} else {
    echo "<p>Cliente não encontrado.</p>";
}

include 'rodape.php';
?>