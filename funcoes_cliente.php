<?php
// funcoes_clientes.php — funções para clientes

/**
 * Retorna o array de clientes do banco de dados.
 */
function obterClientes(PDO $pdo): array {
    $stmt = $pdo->query('SELECT * FROM clientes ORDER BY nome');
    return $stmt->fetchAll();
}

/**
 * Renderiza a tabela HTML com a lista de clientes.
 */
function exibirTabelaClientes(array $clientes): void {
    if (empty($clientes)) {
        echo "<p>Nenhum cliente encontrado.</p>";
        return;
    }

    echo "<table border='1' cellpadding='8'>\n";
    echo "  <thead>\n";
    echo "    <tr>\n";
    echo "      <th>#</th>\n";
    echo "      <th>Nome</th>\n";
    echo "      <th>Email</th>\n";
    echo "      <th>Telefone</th>\n";
    echo "      <th>CPF</th>\n";
    echo "      <th>Endereço</th>\n";
    echo "      <th>Editar</th>\n";
    echo "      <th>Excluir</th>\n";
    echo "    </tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($clientes as $indice => $cliente) {
        $num      = $indice + 1;
        $id       = $cliente['id'];
        $nome     = htmlspecialchars($cliente['nome']);
        $email    = htmlspecialchars($cliente['email']);
        $telefone = htmlspecialchars($cliente['telefone']);
        $cpf      = htmlspecialchars($cliente['cpf']);
        $endereco = htmlspecialchars($cliente['endereco']);

        echo "    <tr>\n";
        echo "       <td>{$num}</td>\n";
        echo "       <td>{$nome}</td>\n";
        echo "       <td>{$email}</td>\n";
        echo "       <td>{$telefone}</td>\n";
        echo "       <td>{$cpf}</td>\n";
        echo "       <td>{$endereco}</td>\n";
        echo "       <td><a href='editar_cliente.php?id={$id}'>Editar</a></td>\n";
        echo "       <td><a href='excluir_cliente.php?id={$id}'>Excluir</a></td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}
?>