<?php
// editar_cliente.php - Editar dados do cliente

include 'cabecalho.php';
include 'conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Cliente não encontrado.</p>";
    include 'rodape.php';
    exit;
}

// Buscar cliente (PDO)
$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    echo "<p>Cliente não encontrado.</p>";
    include 'rodape.php';
    exit;
}

// Função para validar formato do CPF
function validarCpf($cpf) {
    $cpfLimpo = preg_replace('/[^0-9]/', '', $cpf);
    
    if (strlen($cpfLimpo) != 11) {
        return false;
    }
    
    if (preg_match('/(\d)\1{10}/', $cpfLimpo)) {
        return false;
    }
    
    $soma = 0;
    for ($i = 0; $i < 9; $i++) {
        $soma += intval($cpfLimpo[$i]) * (10 - $i);
    }
    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : 11 - $resto;
    
    $soma = 0;
    for ($i = 0; $i < 10; $i++) {
        $soma += intval($cpfLimpo[$i]) * (11 - $i);
    }
    $resto = $soma % 11;
    $digito2 = ($resto < 2) ? 0 : 11 - $resto;
    
    return ($cpfLimpo[9] == $digito1 && $cpfLimpo[10] == $digito2);
}

// Processar edição
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar'])) {
    $nome = trim($_POST['nome']);
    $cpf = trim($_POST['cpf']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $endereco = trim($_POST['endereco']);
    
    $erros = [];
    
    if (empty($nome)) {
        $erros[] = "Nome é obrigatório!";
    }
    
    if (empty($cpf)) {
        $erros[] = "CPF é obrigatório!";
    } elseif (!validarCpf($cpf)) {
        $erros[] = "CPF inválido!";
    }
    
    if (empty($email)) {
        $erros[] = "E-mail é obrigatório!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "E-mail inválido!";
    }
    
    if (empty($endereco)) {
        $erros[] = "Endereço é obrigatório!";
    }
    
    if (empty($erros)) {
        // Formata o CPF
        $cpfLimpo = preg_replace('/[^0-9]/', '', $cpf);
        $cpfFormatado = substr($cpfLimpo, 0, 3) . '.' . 
                       substr($cpfLimpo, 3, 3) . '.' . 
                       substr($cpfLimpo, 6, 3) . '-' . 
                       substr($cpfLimpo, 9, 2);
        
        try {
            $stmt = $pdo->prepare("UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
            $stmt->execute([$nome, $cpfFormatado, $email, $telefone, $endereco, $id]);
            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo "<p style='color: red;'>Erro: Este CPF já está cadastrado para outro cliente!</p>";
            } else {
                echo "<p style='color: red;'>Erro ao atualizar: " . $e->getMessage() . "</p>";
            }
        }
    } else {
        foreach ($erros as $erro) {
            echo "<p style='color: red;'>⚠️ $erro</p>";
        }
    }
}
?>

<h2>Editar Cliente</h2>

<form method="POST">
    <label>Nome:*</label><br>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>" required size="50"><br><br>

    <label>CPF:*</label><br>
    <input type="text" name="cpf" id="cpf" value="<?php echo htmlspecialchars($cliente['cpf']); ?>" required maxlength="14" onkeyup="mascararCpf(this)"><br>
    <small>Formato: 000.000.000-00</small><br><br>

    <label>E-mail:*</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>" required size="50"><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" id="telefone" value="<?php echo htmlspecialchars($cliente['telefone']); ?>" placeholder="(00) 00000-0000" maxlength="15" onkeyup="mascararTelefone(this)"><br><br>

    <label>Endereço:*</label><br>
    <textarea name="endereco" rows="3" cols="50" required><?php echo htmlspecialchars($cliente['endereco']); ?></textarea><br><br>

    <button type="submit" name="editar">💾 Salvar Alterações</button>
    <a href="clientes.php">← Voltar</a>
</form>

<script>
function mascararCpf(input) {
    let valor = input.value.replace(/\D/g, '');
    if (valor.length <= 11) {
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        input.value = valor;
    }
}

function mascararTelefone(input) {
    let valor = input.value.replace(/\D/g, '');
    if (valor.length <= 11) {
        valor = valor.replace(/^(\d{2})(\d)/g, '($1) $2');
        valor = valor.replace(/(\d{5})(\d)/, '$1-$2');
        input.value = valor;
    }
}
</script>

<?php include 'rodape.php'; ?>