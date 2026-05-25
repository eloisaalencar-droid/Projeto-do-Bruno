<?php
include 'cabecalho.php';
include 'conexao.php';

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    
    if ($nome && $email) {
    	$stmt = $pdo->prepare(
        	'INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)'
    	);
    	$stmt->execute([$nome, $email, $telefone]);
    	header('Location: index.php');
    	exit;
	}
}
?>

<div style="max-width: 500px; margin: 50px auto; padding: 20px;">
    <h2> Adicionar Novo Contato</h2>
    
    <?php if ($mensagem): ?>
        <div style="padding: 10px; margin-bottom: 20px; border-radius: 5px; 
                    background: <?php echo $tipo_mensagem == 'sucesso' ? '#d4edda' : '#f8d7da'; ?>; 
                    color: <?php echo $tipo_mensagem == 'sucesso' ? '#155724' : '#721c24'; ?>;">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div style="margin-bottom: 15px;">
            <label>Nome *</label><br>
            <input type="text" name="nome" style="width: 100%; padding: 8px;" required>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Email *</label><br>
            <input type="email" name="email" style="width: 100%; padding: 8px;" required>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Telefone *</label><br>
            <input type="text" name="telefone" style="width: 100%; padding: 8px;" required>
        </div>
        
        <button type="submit" style="background: orange; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;">
             Salvar Contato
        </button>
    </form>
    
</div>

</body>
</html>

