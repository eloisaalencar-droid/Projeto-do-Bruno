<?php
// clientes.php — página principal de clientes

require_once "conexao.php";
include "cabecalho.php";
include_once "funcoes_cliente.php";
?>

<h2>Lista de Clientes</h2>

<button onclick="window.location.href='cadastrar_cliente.php'" style="background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">
     Cadastrar novo cliente
</button>

<?php
$clientes = obterClientes($pdo);
exibirTabelaClientes($clientes);

include_once "rodape.php";
?>