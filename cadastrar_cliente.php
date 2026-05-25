<?php
// cadastrar_cliente.php - Cadastro de novos clientes
// O processamento deve vir ANTES do cabeçalho

include 'conexao.php';

// Função para validar CPF
function validarCpf($cpf) {
    $cpfLimpo = preg_replace('/[^0-9]/', '', $cpf);
    
    if (strlen($cpfLimpo) != 11) {
        return false;
    }
    
    if (preg_match('/(\d)\1{10}/', $cpfLimpo)) {
        return false;
    }
    
    return true;
}

$erros = [];
$dados = ['nome' => '', 'cpf' => '', 'email' => '', 'telefone' => '', 'endereco' => ''];

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dados['nome'] = trim($_POST['nome']);
    $dados['cpf'] = trim($_POST['cpf']);
    $dados['email'] = trim($_POST['email']);
    $dados['telefone'] = trim($_POST['telefone']);
    $dados['endereco'] = trim($_POST['endereco']);
    
    if (empty($dados['nome'])) {
        $erros[] = "Nome é obrigatório!";
    }
    if (empty($dados['cpf'])) {
        $erros[] = "CPF é obrigatório!";
    } elseif (!validarCpf($dados['cpf'])) {
        $erros[] = "CPF inválido! Use 11 dígitos.";
    }
    if (empty($dados['email'])) {
        $erros[] = "E-mail é obrigatório!";
    }
    if (empty($dados['endereco'])) {
        $erros[] = "Endereço é obrigatório!";
    }

    if (empty($erros)) {
        // Remove pontos e traço do CPF
        $cpfLimpo = preg_replace('/[^0-9]/', '', $dados['cpf']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$dados['nome'], $cpfLimpo, $dados['email'], $dados['telefone'], $dados['endereco']]);
            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erros[] = "Erro: Este CPF já está cadastrado!";
            } else {
                $erros[] = "Erro ao cadastrar: " . $e->getMessage();
            }
        }
    }
}

// Agora sim, inclui o cabeçalho (depois do processamento)
include 'cabecalho.php';
?>

<h2>Cadastrar Novo Cliente</h2>

<?php if (!empty($erros)): ?>
    <div style="color: red; margin-bottom: 15px;">
        <?php foreach ($erros as $erro): ?>
            <p> <?php echo $erro; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">
    <label>Nome:*</label><br>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($dados['nome']); ?>" required size="50"><br><br>

    <label>CPF:*</label><br>
    <input type="text" name="cpf" value="<?php echo htmlspecialchars($dados['cpf']); ?>" placeholder="000.000.000-00" required maxlength="14"><br><br>

    <label>E-mail:*</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($dados['email']); ?>" required size="50"><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?php echo htmlspecialchars($dados['telefone']); ?>" placeholder="(00) 00000-0000"><br><br>

    <label>Endereço:*</label><br>
    <textarea name="endereco" rows="3" cols="50" required><?php echo htmlspecialchars($dados['endereco']); ?></textarea><br><br>

    <button type="submit" style="background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;"> Cadastrar</button>
    <a href="clientes.php" style="background-color: #f44336; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; margin-left: 10px; display: inline-block; font-size: 14px; text-align: center;"> Cancelar</a>
</form>

<?php include 'rodape.php'; ?>