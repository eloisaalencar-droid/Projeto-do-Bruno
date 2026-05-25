<!-- cabecalho.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Listar Contatos</title>
    <style>
        /* === MODO CLARO (padrão) === */
        :root {
            --bg-color: #ffffff;
            --text-color: #333333;
            --table-header-bg: #333333;
            --table-header-text:rgb(255, 255, 255);
            --table-border:rgb(80, 39, 39);
        }
        
        /* === MODO ESCURO === */
        [data-tema="escuro"] {
            --bg-color: #1a1a1a;
            --text-color:rgb(255, 255, 255);
            --table-header-bg:rgb(15, 164, 190);
            --table-header-text: #000000;
            --table-border: #444444;
        }
        
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
        }
        
        /* Navbar */
        .menu {
            background-color: orange;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .menu-esquerda {
            display: flex;
            align-items: center;
        }
        
        .menu h1 {
            color: white;
            margin: 0;
            font-size: 20px;
            margin-right: 20px;
        }
        
        .menu a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
        }
        
        .menu a:hover {
            background-color: Chocolate;
        }
        
        /* Botão modo escuro */
        .btn-tema {
            background-color: transparent;
            border: 2px solid white;
            color: white;
            padding: 8px 15px;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-tema:hover {
            background-color: DarkOrange ;
           
        }
        
        /* Conteúdo */
        .conteudo {
            margin: 20px;
        }
        
        /* Tabela */
        table { 
            border-collapse: collapse; 
            width: 100%; 
        }
        
        th, td { 
            border: 1px solid var(--table-border); 
            padding: 8px; 
            text-align: left; 
        }
        
        th { 
            background-color: var(--table-header-bg); 
            color: var(--table-header-text);
        }
        
        td {
            background-color: var(--bg-color);
        }
        
        /* Links no modo escuro */
        a {
            color: var(--text-color);
        }
        
        /* Inputs e formulários */
        input, button {
            background-color: var(--bg-color);
            color: var(--text-color);
            border: 1px solid var(--table-border);
        }
    </style>
</head>
<body>

    <div class="menu">
        <div class="menu-esquerda">
            <h1>Listar Contatos</h1>
            <a href="index.php"> Contatos</a>
            <a href="clientes.php"> Clientes</a>
            <a href="produtos.php"> Produtos</a>
        </div>
        <button class="btn-tema" onclick="alternarTema()" id="btnTema">
             Modo Escuro
        </button>
    </div>
    
    <div class="conteudo">

<script>
    // Verifica se já tem tema salvo
    if (localStorage.getItem('tema') === 'escuro') {
        document.documentElement.setAttribute('data-tema', 'escuro');
        document.getElementById('btnTema').innerHTML = ' Modo Claro';
    }
    
    function alternarTema() {
        const html = document.documentElement;
        const btn = document.getElementById('btnTema');
        
        if (html.getAttribute('data-tema') === 'escuro') {
            html.removeAttribute('data-tema');
            btn.innerHTML = ' Modo Escuro';
            localStorage.setItem('tema', 'claro');
        } else {
            html.setAttribute('data-tema', 'escuro');
            btn.innerHTML = ' Modo Claro';
            localStorage.setItem('tema', 'escuro');
        }
    }
</script>