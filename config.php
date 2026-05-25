<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agenda');
 
try {
	$dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
	$pdo = new PDO($dsn, DB_USER, DB_PASS, [
    	PDO::ATTR_ERRMODE        	=> PDO::ERRMODE_EXCEPTION,
    	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    	PDO::ATTR_EMULATE_PREPARES   => false,
	]);
} catch (PDOException $e) {
	die('Erro de conexão: ' . $e->getMessage());
}
// A diferença entre PDO::ERRMODE_EXCEPTION e PDO::ERRMODE_SILENT

// PDO::ERRMODE_SILENT: esconde o erro, o script continua e você precisa verificar manualmente o que deu errado.
//usando errorCode() e errorInfo() para saber se algo deu errado

//PDO::ERRMODE_EXCEPTION: lança uma exceção, interrompe o script e permite tratar o erro com try-catch. É o modo mais seguro e recomendado.

