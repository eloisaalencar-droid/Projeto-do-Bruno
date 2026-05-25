<?php
require_once "conexao.php";
include "cabecalho.php";
include_once "funcoes.php";

echo '<a href="cadastrar_produto.php"><button type="button" style="background-color: #FF9800; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; margin-right: 10px;"> Cadastrar Produto</button></a>';

$contatos = obterContatos($pdo);
exibirTabelaContatos($contatos);  // ← Aqui já mostra os botões Editar e Excluir

include_once "rodape.php";
?>    